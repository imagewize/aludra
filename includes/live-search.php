<?php
/**
 * Live search: products while you type, from the product search icon.
 *
 * Takes over WordPress's own Search block when it is limited to products and
 * shows only a button. Without JavaScript the block works as before, and
 * pressing Enter in the panel goes to the same results page.
 *
 * @package Aludra
 */

namespace Aludra;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mark the search blocks that open the panel, and load its assets.
 *
 * @param string $content Rendered block.
 * @param array  $parsed  Parsed block.
 * @return string
 */
function aludra_live_search_block( $content, $parsed ) {
	$attrs = $parsed['attrs'] ?? array();

	if (
		! is_string( $content ) || '' === trim( $content )
		|| 'product' !== ( $attrs['query']['post_type'] ?? '' )
		|| 'button-only' !== ( $attrs['buttonPosition'] ?? '' )
		|| ! aludra_store_feature_enabled( 'live-search' )
	) {
		return $content;
	}

	$tags = new \WP_HTML_Tag_Processor( $content );

	if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-search__button' ) ) ) {
		return $content;
	}

	$tags->set_attribute( 'data-aludra-live-search', '' );
	$tags->set_attribute( 'aria-haspopup', 'dialog' );

	aludra_enqueue_store_feature(
		'live-search',
		array(
			'endpoint' => \WC_AJAX::get_endpoint( 'aludra_live_search' ),
			'html'     => aludra_live_search_panel(),
			'i18n'     => array(
				'label'   => __( 'Search products', 'aludra' ),
				'loading' => __( 'Searching…', 'aludra' ),
				'error'   => __( 'Search is not available right now. Press Enter to see the results page.', 'aludra' ),
			),
		)
	);

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/search', __NAMESPACE__ . '\aludra_live_search_block', 10, 2 );

/**
 * The panel before anything is typed: the form and the main categories.
 *
 * @return string
 */
function aludra_live_search_panel() {
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'number'     => 6,
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);

	ob_start();
	?>
	<form class="aludra-live-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<input type="hidden" name="post_type" value="product">
		<input class="aludra-live-search__input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search for…', 'aludra' ); ?>" aria-label="<?php esc_attr_e( 'Search products', 'aludra' ); ?>" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search" required>
		<button class="aludra-live-search__clear" type="reset"><?php esc_html_e( 'Clear', 'aludra' ); ?></button>
	</form>
	<p class="aludra-live-search__status" role="status"></p>
	<div class="aludra-live-search__results"></div>
	<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
		<div class="aludra-live-search__idle">
			<h2 class="aludra-live-search__heading"><?php esc_html_e( 'Shop by category', 'aludra' ); ?></h2>
			<ul class="aludra-live-search__categories">
				<?php foreach ( $categories as $category ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
	<?php
	return (string) ob_get_clean();
}

/**
 * Send the matches for a search.
 *
 * Read-only and public, like the results page itself, so it takes no nonce. A
 * `wc-ajax` request, so that prices follow the visitor's session.
 */
function aludra_ajax_live_search() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only and public, see above.
	$search = isset( $_GET['term'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['term'] ) ) ) : '';
	$search = mb_substr( $search, 0, 100 );

	if ( ! aludra_store_feature_enabled( 'live-search' ) || 2 > mb_strlen( $search ) ) {
		wp_send_json_error( null, 400 );
	}

	$terms  = wc_get_product_visibility_term_ids();
	$hidden = array( $terms['exclude-from-search'] );

	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$hidden[] = $terms['outofstock'];
	}

	$hidden = array_filter( $hidden );
	$args   = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'has_password'        => false,
		's'                   => $search,
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
	);

	if ( $hidden ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- The results page has the same condition.
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'term_taxonomy_id',
				'terms'    => array_values( $hidden ),
				'operator' => 'NOT IN',
			),
		);
	}

	/**
	 * Filters the query behind the live search results.
	 *
	 * @param array  $args   WP_Query arguments.
	 * @param string $search What the visitor typed.
	 */
	$query    = new \WP_Query( apply_filters( 'aludra_live_search_query', $args, $search ) );
	$products = array_filter( array_map( 'wc_get_product', $query->posts ) );
	$count    = (int) $query->found_posts;

	wp_send_json_success(
		array(
			'html'   => $products ? aludra_live_search_results( $products, $count, $search ) : '',
			'status' => $products
				/* translators: %s: number of products. */
				? sprintf( _n( '%s product found', '%s products found', $count, 'aludra' ), number_format_i18n( $count ) )
				/* translators: %s: what the visitor searched for. */
				: sprintf( __( 'No products found for “%s”', 'aludra' ), $search ),
			'found'  => $count,
		)
	);
}
add_action( 'wc_ajax_aludra_live_search', __NAMESPACE__ . '\aludra_ajax_live_search' );

/**
 * The list of matches.
 *
 * @param \WC_Product[] $products Products to show.
 * @param int           $count    Number of matches in total.
 * @param string        $search   What the visitor typed.
 * @return string
 */
function aludra_live_search_results( $products, $count, $search ) {
	$url = add_query_arg(
		array(
			's'         => rawurlencode( $search ),
			'post_type' => 'product',
		),
		home_url( '/' )
	);

	ob_start();
	?>
	<h2 class="aludra-live-search__heading"><?php esc_html_e( 'Products', 'aludra' ); ?></h2>
	<ul class="aludra-live-search__list">
		<?php foreach ( $products as $product ) : ?>
			<li>
				<a class="aludra-live-search__product" href="<?php echo esc_url( $product->get_permalink() ); ?>">
					<?php echo aludra_store_product_image( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Image markup from WooCommerce. ?>
					<span>
						<span class="aludra-live-search__name"><?php echo esc_html( $product->get_name() ); ?></span>
						<span class="aludra-live-search__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $count > count( $products ) ) : ?>
		<a class="wp-element-button aludra-live-search__all" href="<?php echo esc_url( $url ); ?>">
			<?php
			/* translators: %s: number of products. */
			echo esc_html( sprintf( __( 'View all %s results', 'aludra' ), number_format_i18n( $count ) ) );
			?>
		</a>
	<?php endif; ?>
	<?php
	return (string) ob_get_clean();
}
