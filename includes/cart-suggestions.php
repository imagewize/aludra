<?php
/**
 * Cart suggestions: products to go with what is in the mini cart.
 *
 * The page only carries an empty element inside the mini cart's list of items;
 * the script fills it when the visitor reaches for the cart. That keeps pages
 * cacheable and costs nothing for visitors who never open the cart.
 *
 * @package Aludra
 */

namespace Aludra;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the empty element after the items in the mini cart, and load the assets.
 *
 * @param string $content Rendered block.
 * @return string
 */
function aludra_cart_suggestions_block( $content ) {
	if ( ! is_string( $content ) || ! aludra_store_feature_enabled( 'cart-suggestions' ) ) {
		return $content;
	}

	$end = strrpos( $content, '</div>' );

	if ( false === $end ) {
		return $content;
	}

	aludra_enqueue_store_feature(
		'cart-suggestions',
		array( 'endpoint' => \WC_AJAX::get_endpoint( 'aludra_cart_suggestions' ) )
	);

	return substr_replace( $content, '<div class="aludra-cart-suggestions"></div>', $end, 0 );
}
add_filter( 'render_block_woocommerce/mini-cart-items-block', __NAMESPACE__ . '\aludra_cart_suggestions_block' );

/**
 * Products to suggest: the cart's cross-sells, then products from the same
 * categories and tags, then best sellers. Only what can be bought right away.
 *
 * @param \WC_Cart $cart Cart.
 * @return \WC_Product[]
 */
function aludra_cart_suggestions( $cart ) {
	$in_cart = array_values( array_unique( wp_list_pluck( $cart->get_cart(), 'product_id' ) ) );

	if ( ! $in_cart ) {
		return array();
	}

	/**
	 * Filters how many products the mini cart suggests.
	 *
	 * @param int $limit Number of products. Default 4.
	 */
	$limit = max( 0, (int) apply_filters( 'aludra_cart_suggestions_limit', 4 ) );
	$ids   = array_map( 'absint', $cart->get_cross_sells() );

	// Unshuffled, so the cards that stay keep their place when the cart changes.
	add_filter( 'woocommerce_product_related_posts_shuffle', '__return_false', 99 );

	// The latest additions first; a few are enough to fill the row.
	foreach ( array_slice( array_reverse( $in_cart ), 0, 3 ) as $product_id ) {
		$ids = array_merge( $ids, wc_get_related_products( $product_id, $limit * 2, $in_cart ) );
	}

	remove_filter( 'woocommerce_product_related_posts_shuffle', '__return_false', 99 );

	// Best sellers fill the row in a small category.
	if ( count( array_unique( $ids ) ) < $limit * 2 ) {
		$ids = array_merge(
			$ids,
			wc_get_products(
				array(
					'status'       => 'publish',
					'type'         => array( 'simple', 'variable' ),
					'stock_status' => 'instock',
					'visibility'   => 'catalog',
					'exclude'      => $in_cart,
					'limit'        => $limit * 2,
					'orderby'      => 'meta_value_num',
					'meta_key'     => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- WooCommerce's own best seller order.
					'order'        => 'DESC',
					'return'       => 'ids',
				)
			)
		);
	}

	/**
	 * Filters the products the mini cart suggests, best first.
	 *
	 * @param int[]    $ids  Product IDs, more than are shown.
	 * @param \WC_Cart $cart Cart.
	 */
	$ids      = (array) apply_filters( 'aludra_cart_suggestions', array_values( array_unique( $ids ) ), $cart );
	$products = array();

	foreach ( array_diff( $ids, $in_cart ) as $id ) {
		if ( count( $products ) >= $limit ) {
			break;
		}

		$product = wc_get_product( $id );

		if ( ! $product || ! $product->is_visible() || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			continue;
		}

		if ( $product->is_type( 'simple' ) || $product->is_type( 'variable' ) ) {
			$products[] = $product;
		}
	}

	return $products;
}

/**
 * Send the suggestions for the visitor's cart. Read-only, so without a nonce.
 */
function aludra_ajax_cart_suggestions() {
	if ( ! aludra_store_feature_enabled( 'cart-suggestions' ) || ! WC()->cart ) {
		wp_send_json_error( null, 404 );
	}

	$products = aludra_cart_suggestions( WC()->cart );

	wp_send_json_success( array( 'html' => $products ? aludra_cart_suggestions_html( $products ) : '' ) );
}
add_action( 'wc_ajax_aludra_cart_suggestions', __NAMESPACE__ . '\aludra_ajax_cart_suggestions' );

/**
 * The row of suggestions.
 *
 * @param \WC_Product[] $products Products.
 * @return string
 */
function aludra_cart_suggestions_html( $products ) {
	$quick_view = aludra_store_feature_enabled( 'quick-view' );

	ob_start();
	?>
	<h3 class="aludra-cart-suggestions__heading" tabindex="-1"><?php esc_html_e( 'You may also like', 'aludra' ); ?></h3>
	<ul class="aludra-cart-suggestions__list">
		<?php foreach ( $products as $product ) : ?>
			<li class="aludra-cart-suggestions__item">
				<?php echo aludra_store_product_image( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image markup from WooCommerce. ?>
				<div class="aludra-cart-suggestions__text">
					<a class="aludra-cart-suggestions__name" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
					<span class="aludra-cart-suggestions__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				</div>
				<?php if ( $product->is_type( 'simple' ) ) : ?>
					<?php /* translators: %s: product name. */ ?>
					<button type="button" class="aludra-cart-suggestions__add" data-product-id="<?php echo esc_attr( (string) $product->get_id() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'aludra' ), $product->get_name() ) ); ?>"><?php esc_html_e( '+ Add', 'aludra' ); ?></button>
				<?php else : ?>
					<?php /* translators: %s: product name. */ ?>
					<a class="aludra-cart-suggestions__add" href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Choose options for %s', 'aludra' ), $product->get_name() ) ); ?>"<?php echo $quick_view && aludra_quick_view_supports( $product ) ? ' data-aludra-quick-view="' . esc_attr( (string) $product->get_id() ) . '" aria-haspopup="dialog"' : ''; ?>><?php esc_html_e( 'Options', 'aludra' ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return (string) ob_get_clean();
}
