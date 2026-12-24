<?php
/**
 * Quick view: choose a variation and add it to the cart from a product card.
 *
 * A feature rather than a block: it takes over the "Select options" button
 * WooCommerce already prints on the cards of variable products, so there is
 * nothing to place and every product grid gets it. The button stays a link to
 * the product page, which is what happens without JavaScript, on a modified
 * click, or when the request fails.
 *
 * On by default for the themes in `aludra_store_block_hooks_themes`; switched
 * per theme under Settings → Aludra → Store.
 *
 * @package Aludra
 */

namespace Aludra;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a product can be bought from the quick view.
 *
 * @param mixed $product Product, or false.
 * @return bool
 */
function aludra_quick_view_supports( $product ) {
	if ( ! $product instanceof \WC_Product || ! $product->is_type( 'variable' ) ) {
		return false;
	}

	if ( 'publish' !== $product->get_status() || post_password_required( $product->get_id() ) ) {
		return false;
	}

	/**
	 * Filters how many variations a product may have to get a quick view. All
	 * of them are sent at once, so a larger product keeps its plain link.
	 *
	 * @param int         $limit   Number of variations. Default 100.
	 * @param \WC_Product $product Product.
	 */
	$limit    = (int) apply_filters( 'aludra_quick_view_variation_limit', 100, $product );
	$supports = $product->is_purchasable() && $product->is_in_stock() && count( $product->get_children() ) <= $limit;

	/**
	 * Filters whether a product's card button opens the quick view.
	 *
	 * @param bool        $supports Whether it does.
	 * @param \WC_Product $product  Product.
	 */
	return (bool) apply_filters( 'aludra_quick_view_supports', $supports, $product );
}

/**
 * Mark the card buttons that open the quick view, and load its assets.
 *
 * The assets load with any product card, not only a variable one: a grid can
 * page to variable products without a full page load.
 *
 * @param string    $content Rendered block.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string
 */
function aludra_quick_view_button( $content, $parsed, $block ) {
	if (
		! is_string( $content ) || '' === trim( $content )
		|| empty( $parsed['attrs']['isDescendentOfQueryLoop'] )
		|| empty( $block->context['postId'] )
		|| ! aludra_store_feature_enabled( 'quick-view' )
	) {
		return $content;
	}

	aludra_enqueue_quick_view();

	$product = wc_get_product( $block->context['postId'] );

	if ( ! aludra_quick_view_supports( $product ) ) {
		return $content;
	}

	$tags = new \WP_HTML_Tag_Processor( $content );

	if ( $tags->next_tag( array( 'class_name' => 'wc-block-components-product-button__button' ) ) && 'A' === $tags->get_tag() ) {
		$tags->set_attribute( 'data-aludra-quick-view', (string) $product->get_id() );
		$tags->set_attribute( 'aria-haspopup', 'dialog' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-button', __NAMESPACE__ . '\aludra_quick_view_button', 10, 3 );

/**
 * Enqueue the quick view script and stylesheet.
 */
function aludra_enqueue_quick_view() {
	aludra_enqueue_store_feature(
		'quick-view',
		array(
			'endpoint' => \WC_AJAX::get_endpoint( 'aludra_quick_view' ),
			'redirect' => 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ? wc_get_cart_url() : '',
			'i18n'     => array(
				'add'         => __( 'Add to cart', 'aludra' ),
				'adding'      => __( 'Adding…', 'aludra' ),
				'soldOut'     => __( 'Sold out', 'aludra' ),
				'unavailable' => __( 'Unavailable', 'aludra' ),
			),
		)
	);
}

/**
 * Send the quick view of one product.
 *
 * A `wc-ajax` request rather than a REST route, so that the visitor's session,
 * tax location and login apply to the prices as they do on the page itself. It
 * only reads public product data, so it takes no nonce: one printed in a cached
 * page would expire there.
 */
function aludra_ajax_quick_view() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only and public, see above.
	$product = wc_get_product( isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0 );

	if ( ! aludra_store_feature_enabled( 'quick-view' ) || ! aludra_quick_view_supports( $product ) ) {
		wp_send_json_error( null, 404 );
	}

	$variations = aludra_quick_view_variations( $product );

	if ( ! $variations ) {
		wp_send_json_error( null, 404 );
	}

	wp_send_json_success(
		array(
			'html'       => aludra_quick_view_html( $product ),
			'variations' => $variations,
			'defaults'   => (object) aludra_quick_view_defaults( $product ),
		)
	);
}
add_action( 'wc_ajax_aludra_quick_view', __NAMESPACE__ . '\aludra_ajax_quick_view' );

/**
 * The visible variations of a product.
 *
 * @param \WC_Product $product Variable product.
 * @return array[] List of arrays with id, attributes, price, image and available.
 */
function aludra_quick_view_variations( $product ) {
	$variations = array();

	foreach ( $product->get_visible_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );

		if ( ! $variation instanceof \WC_Product_Variation || ! $variation->variation_is_visible() ) {
			continue;
		}

		$variations[] = array(
			'id'         => $variation->get_id(),
			// Keyed `attribute_pa_color`; an empty value stands for "any".
			'attributes' => (object) $variation->get_variation_attributes(),
			'price'      => $variation->get_price_html(),
			'image'      => aludra_store_product_image( $variation ),
			'available'  => $variation->is_purchasable() && $variation->is_in_stock(),
		);
	}

	return $variations;
}

/**
 * The default choices of a product, keyed like the form fields.
 *
 * @param \WC_Product $product Variable product.
 * @return array<string, string>
 */
function aludra_quick_view_defaults( $product ) {
	$defaults = array();

	foreach ( $product->get_default_attributes() as $name => $value ) {
		$defaults[ wc_variation_attribute_name( $name ) ] = $value;
	}

	return $defaults;
}

/**
 * The options of one attribute, in the order set in WooCommerce.
 *
 * The color comes from WooCommerce's "Color swatches for attributes" feature.
 *
 * @param \WC_Product $product Variable product.
 * @param string      $name    Attribute name.
 * @param string[]    $values  Values used by the variations.
 * @return array[] List of arrays with value, label and color.
 */
function aludra_quick_view_options( $product, $name, $values ) {
	$options = array();

	if ( taxonomy_exists( $name ) ) {
		foreach ( wc_get_product_terms( $product->get_id(), $name, array( 'fields' => 'all' ) ) as $term ) {
			if ( in_array( $term->slug, $values, true ) ) {
				$options[] = array(
					'value' => $term->slug,
					'label' => $term->name,
					'color' => (string) sanitize_hex_color( (string) get_term_meta( $term->term_id, 'color', true ) ),
				);
			}
		}

		return $options;
	}

	foreach ( $values as $value ) {
		$options[] = array(
			'value' => $value,
			'label' => $value,
			'color' => '',
		);
	}

	return $options;
}

/**
 * The quick view form.
 *
 * @param \WC_Product $product Variable product.
 * @return string
 */
function aludra_quick_view_html( $product ) {
	ob_start();
	?>
	<form class="aludra-quick-view__form">
		<div class="aludra-quick-view__product">
			<div class="aludra-quick-view__image"><?php echo aludra_store_product_image( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image markup from WooCommerce. ?></div>
			<div>
				<h2 class="aludra-quick-view__title" id="aludra-quick-view-title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
				<div class="aludra-quick-view__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			</div>
		</div>
		<?php foreach ( $product->get_variation_attributes() as $name => $values ) : ?>
			<fieldset class="aludra-quick-view__attribute">
				<legend><?php echo esc_html( wc_attribute_label( $name, $product ) ); ?>: <span class="aludra-quick-view__current"></span></legend>
				<div class="aludra-quick-view__options">
					<?php foreach ( aludra_quick_view_options( $product, $name, $values ) as $option ) : ?>
						<label class="aludra-quick-view__option<?php echo $option['color'] ? ' aludra-quick-view__option--color' : ''; ?>"<?php echo $option['color'] ? ' title="' . esc_attr( $option['label'] ) . '"' : ''; ?>>
							<input type="radio" name="<?php echo esc_attr( wc_variation_attribute_name( $name ) ); ?>" value="<?php echo esc_attr( $option['value'] ); ?>" data-label="<?php echo esc_attr( $option['label'] ); ?>" required>
							<?php if ( $option['color'] ) : ?>
								<span class="aludra-quick-view__swatch" style="background-color:<?php echo esc_attr( $option['color'] ); ?>"></span>
								<span class="screen-reader-text"><?php echo esc_html( $option['label'] ); ?></span>
							<?php else : ?>
								<span class="aludra-quick-view__chip"><?php echo esc_html( $option['label'] ); ?></span>
							<?php endif; ?>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		<?php endforeach; ?>
		<button type="submit" class="wp-element-button aludra-quick-view__submit"><?php esc_html_e( 'Add to cart', 'aludra' ); ?></button>
		<p class="aludra-quick-view__message" role="status"></p>
	</form>
	<?php
	return (string) ob_get_clean();
}
