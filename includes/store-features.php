<?php
/**
 * Store features that are not blocks: quick view, live search and cart
 * suggestions.
 *
 * They extend what WooCommerce and WordPress already render, so there is
 * nothing to place or insert. Like the hooked store blocks they are on by
 * default for the themes in `aludra_store_block_hooks_themes`, and are switched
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
 * The store features, keyed in the same form as the hooked block names, with
 * which they share an option.
 *
 * @return array<string, array{label: string, description: string}>
 */
function aludra_store_features() {
	return array(
		'aludra/quick-view'       => array(
			'label'       => __( 'Quick View', 'aludra' ),
			'description' => __( 'Select options on a product card opens a panel to choose a variation and add it to the cart, without leaving the page.', 'aludra' ),
		),
		'aludra/live-search'      => array(
			'label'       => __( 'Live Search', 'aludra' ),
			'description' => __( 'The product search icon in the header opens a panel that shows matching products while typing.', 'aludra' ),
		),
		'aludra/cart-suggestions' => array(
			'label'       => __( 'Cart Suggestions', 'aludra' ),
			'description' => __( 'The mini cart suggests products to go with its contents: cross-sells first, then products from the same categories and best sellers.', 'aludra' ),
		),
	);
}

/**
 * Whether a store feature is on for the active theme.
 *
 * @param string $feature Feature slug, without the `aludra/` prefix.
 * @return bool
 */
function aludra_store_feature_enabled( $feature ) {
	return class_exists( 'WooCommerce' ) && aludra_store_block_hook_enabled( 'aludra/' . $feature );
}

/**
 * Cache-busting version for a file in assets/.
 *
 * @param string $file Path inside assets/.
 * @return string
 */
function aludra_store_asset_version( $file ) {
	return ALUDRA_VERSION . '.' . filemtime( ALUDRA_PLUGIN_DIR . 'assets/' . $file );
}

/**
 * Enqueue a feature's script and stylesheet, with what the features share.
 *
 * @param string $feature Feature slug, also the name of its files.
 * @param array  $config  Data for the script, added to `window.aludraStoreConfig`.
 */
function aludra_enqueue_store_feature( $feature, $config ) {
	$handle = 'aludra-' . $feature;

	if ( wp_script_is( $handle, 'enqueued' ) ) {
		return;
	}

	$script_args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);

	if ( ! wp_script_is( 'aludra-store', 'registered' ) ) {
		wp_register_style( 'aludra-store', ALUDRA_PLUGIN_URL . 'assets/css/store.css', array(), aludra_store_asset_version( 'css/store.css' ) );
		wp_register_script( 'aludra-store', ALUDRA_PLUGIN_URL . 'assets/js/store.js', array(), aludra_store_asset_version( 'js/store.js' ), $script_args );

		$shared = array(
			'cart' => rest_url( 'wc/store/v1/cart' ),
			'i18n' => array(
				'close' => __( 'Close', 'aludra' ),
				'added' => __( 'Added to cart', 'aludra' ),
				'error' => __( 'This could not be added to the cart. Please try again.', 'aludra' ),
			),
		);

		wp_add_inline_script( 'aludra-store', 'window.aludraStoreConfig = ' . wp_json_encode( $shared ) . ';', 'before' );
	}

	wp_enqueue_style( $handle, ALUDRA_PLUGIN_URL . "assets/css/$feature.css", array( 'aludra-store' ), aludra_store_asset_version( "css/$feature.css" ) );
	wp_enqueue_script( $handle, ALUDRA_PLUGIN_URL . "assets/js/$feature.js", array( 'aludra-store' ), aludra_store_asset_version( "js/$feature.js" ), $script_args );
	wp_add_inline_script( $handle, 'window.aludraStoreConfig[' . wp_json_encode( $feature ) . '] = ' . wp_json_encode( $config ) . ';', 'before' );
}

/**
 * Product or variation photo. Decorative: the name stands next to it.
 *
 * @param \WC_Product $product Product or variation; a variation without a photo uses its parent's.
 * @return string Image markup.
 */
function aludra_store_product_image( $product ) {
	return $product->get_image(
		'woocommerce_thumbnail',
		array(
			'alt'     => '',
			'loading' => 'eager',
		)
	);
}
