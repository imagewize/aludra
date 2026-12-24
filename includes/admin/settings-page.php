<?php
/**
 * Admin Settings Page for Aludra
 *
 * Provides an admin interface to selectively enable/disable individual blocks,
 * rendered as a categorized grid of block cards.
 *
 * @package Aludra
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the settings page in WordPress admin.
 */
function aludra_add_settings_page() {
	add_options_page(
		__( 'Aludra Settings', 'aludra' ),
		__( 'Aludra', 'aludra' ),
		'manage_options',
		'aludra',
		'aludra_settings_page_html'
	);
}
add_action( 'admin_menu', 'aludra_add_settings_page' );

/**
 * Register the setting with the WordPress Settings API.
 *
 * The page renders its own fields (see aludra_settings_page_html), so only the
 * option itself is registered here — that is what allows options.php to accept
 * and sanitize the submitted `aludra_enabled` array.
 */
function aludra_register_settings() {
	register_setting(
		'aludra_settings',
		'aludra_enabled',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aludra_sanitize_settings',
			'default'           => aludra_get_default_settings(),
		)
	);

	// Its own group: options.php saves every option in the submitted group, so
	// sharing `aludra_settings` would let each tab's form wipe the other's.
	register_setting(
		'aludra_store_settings',
		\Aludra\ALUDRA_STORE_HOOKS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aludra_sanitize_store_hooks',
			'default'           => array(),
		)
	);

	register_setting(
		'aludra_brand_settings',
		ALUDRA_BRAND_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aludra_sanitize_brand_color',
			'default'           => array(),
		)
	);
}
add_action( 'admin_init', 'aludra_register_settings' );

/**
 * Sanitize the Start tab's brand colour: merge the active theme's choice into
 * the option, accepting only a slug from the theme's own palette.
 *
 * @param mixed $input Raw input from the Start tab, or an already stored value.
 * @return array Per-theme brand colour slugs.
 */
function aludra_sanitize_brand_color( $input ) {
	$palettes = aludra_palette_site_palettes();

	return aludra_merge_brand_choice(
		get_option( ALUDRA_BRAND_OPTION, array() ),
		$input,
		get_stylesheet(),
		wp_list_pluck( $palettes['own'], 'slug' )
	);
}

/**
 * Sanitize the Store tab: merge the active theme's choices into the option.
 *
 * @param mixed $input Raw input from the Store tab, or an already stored value.
 * @return array Per-theme store block choices.
 */
function aludra_sanitize_store_hooks( $input ) {
	return \Aludra\aludra_merge_store_block_hooks(
		get_option( \Aludra\ALUDRA_STORE_HOOKS_OPTION, array() ),
		$input,
		get_stylesheet(),
		array_merge( array_keys( \Aludra\aludra_store_block_hooks() ), array_keys( \Aludra\aludra_store_features() ) )
	);
}

/**
 * Get default settings (all blocks enabled).
 *
 * @return array Default settings with all blocks enabled.
 */
function aludra_get_default_settings() {
	return array(
		'carousel'               => true,
		'slide'                  => true,
		'mega-menu'              => true,
		'faq-tabs'               => true,
		'faq-tab-answer'         => true,
		'search-overlay-trigger' => true,
		'feature-cards'          => true,
		'icon-grid'              => true,
		'trust-bar'              => true,
		'pricing-tiers'          => true,
		'testimonial-grid'       => true,
		'cta-columns'            => true,
		'feature-list-grid'      => true,
		'contact-section'        => true,
		'hero-banner'            => true,
		'hero-photo'             => true,
		'cta-banner'             => true,
		'about'                  => true,
		'services-block'         => true,
		'review-profiles'        => true,
		'hero-split'             => true,
		'service-intro'          => true,
		'service-blocks'         => true,
		'load-waterfall'         => true,
		'stat-rail'              => true,
		'stat-item'              => true,
		'spine-section'          => true,
		'split-section'          => true,
		'svg'                    => true,
		'comparison-table'       => true,
		'comparison-row'         => true,
		'comparison-cell'        => true,
		'photo-grid'             => true,
		'instagram-embed'        => true,
		'free-shipping-bar'      => true,
		'sticky-add-to-cart'     => true,
		'product-gallery'        => true,
	);
}

/**
 * Get the ordered list of block categories.
 *
 * @return array Category slug => label.
 */
function aludra_get_block_categories() {
	return array(
		'aludra-hero'       => __( 'Heroes', 'aludra' ),
		'aludra-proof'      => __( 'Proof', 'aludra' ),
		'aludra-features'   => __( 'Features & Services', 'aludra' ),
		'aludra-layout'     => __( 'Layout', 'aludra' ),
		'aludra-convert'    => __( 'Convert', 'aludra' ),
		'aludra-navigation' => __( 'Navigation', 'aludra' ),
	);
}

/**
 * Get available blocks with metadata.
 *
 * @return array Block configuration data keyed by block slug.
 */
function aludra_get_available_blocks() {
	return array(
		'carousel'               => array(
			'label'       => __( 'Carousel', 'aludra' ),
			'description' => __( 'A no-JavaScript scroll rail, or a Slick slider with arrows, dots and autoplay.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'slide'                  => array(
			'label'       => __( 'Slide', 'aludra' ),
			'description' => __( 'Individual slides placed inside a Carousel block.', 'aludra' ),
			'category'    => 'aludra-layout',
			'parent'      => 'carousel',
		),
		'mega-menu'              => array(
			'label'       => __( 'Mega Menu', 'aludra' ),
			'description' => __( 'Add expandable mega menus to a navigation block.', 'aludra' ),
			'category'    => 'aludra-navigation',
		),
		'faq-tabs'               => array(
			'label'       => __( 'FAQ Tabs', 'aludra' ),
			'description' => __( 'Interactive FAQ with vertical tabs and content panels.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'faq-tab-answer'         => array(
			'label'       => __( 'FAQ Tab Answer', 'aludra' ),
			'description' => __( 'A single question and answer inside FAQ Tabs.', 'aludra' ),
			'category'    => 'aludra-convert',
			'parent'      => 'faq-tabs',
		),
		'search-overlay-trigger' => array(
			'label'       => __( 'Search Overlay Trigger', 'aludra' ),
			'description' => __( 'A search icon that opens a full-screen search overlay.', 'aludra' ),
			'category'    => 'aludra-navigation',
		),
		'feature-cards'          => array(
			'label'       => __( 'Feature Cards', 'aludra' ),
			'description' => __( 'Responsive grid of feature highlight cards with icons.', 'aludra' ),
			'category'    => 'aludra-features',
		),
		'icon-grid'              => array(
			'label'       => __( 'Icon Grid', 'aludra' ),
			'description' => __( 'Auto-fit grid of icon and text items with a section header.', 'aludra' ),
			'category'    => 'aludra-features',
		),
		'trust-bar'              => array(
			'label'       => __( 'Trust Bar', 'aludra' ),
			'description' => __( 'Inline bar of trust-signal items with icons.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'pricing-tiers'          => array(
			'label'       => __( 'Pricing Tiers', 'aludra' ),
			'description' => __( 'Three-column pricing table with a featured tier.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'testimonial-grid'       => array(
			'label'       => __( 'Testimonial Grid', 'aludra' ),
			'description' => __( 'Customer testimonials with metrics; carousels on larger sets.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'cta-columns'            => array(
			'label'       => __( 'CTA Columns', 'aludra' ),
			'description' => __( 'Dual call-to-action cards with headings, text, and buttons.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'feature-list-grid'      => array(
			'label'       => __( 'Feature List Grid', 'aludra' ),
			'description' => __( 'Two-column grid of features with checkmarks and hover effects.', 'aludra' ),
			'category'    => 'aludra-features',
		),
		'contact-section'        => array(
			'label'       => __( 'Contact Section', 'aludra' ),
			'description' => __( 'Dark contact section with an info column and Contact Form 7 form card.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'hero-banner'            => array(
			'label'       => __( 'Hero Banner', 'aludra' ),
			'description' => __( 'Dark full-width hero with an eyebrow badge, heading, lead text, and dual CTA buttons.', 'aludra' ),
			'category'    => 'aludra-hero',
		),
		'hero-photo'             => array(
			'label'       => __( 'Hero Photo', 'aludra' ),
			'description' => __( 'Full-bleed photo hero with an overlay, eyebrow, heading, lead text and CTA buttons over the image.', 'aludra' ),
			'category'    => 'aludra-hero',
		),
		'cta-banner'             => array(
			'label'       => __( 'CTA Banner', 'aludra' ),
			'description' => __( 'Full-width call-to-action band with heading, lead text, and button; colours adapt to the active theme.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'about'                  => array(
			'label'       => __( 'About Section', 'aludra' ),
			'description' => __( 'Full-width about/value-proposition section with heading, lead text, an offer list, and closing copy.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'services-block'         => array(
			'label'       => __( 'Services Block', 'aludra' ),
			'description' => __( 'Section header with a two-per-row grid of icon, heading, and text service cards.', 'aludra' ),
			'category'    => 'aludra-features',
		),
		'review-profiles'        => array(
			'label'       => __( 'Review Profiles', 'aludra' ),
			'description' => __( 'Full-width client review section with a heading and a row of round avatar photos with quotes.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'hero-split'             => array(
			'label'       => __( 'Hero Split', 'aludra' ),
			'description' => __( 'Split-pane hero with heading, lead text, and a button on one side, and a desktop/mobile image pair on the other.', 'aludra' ),
			'category'    => 'aludra-hero',
		),
		'service-intro'          => array(
			'label'       => __( 'Service Intro', 'aludra' ),
			'description' => __( 'Introductory text section for service pages with constrained-width editable paragraphs.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'service-blocks'         => array(
			'label'       => __( 'Service Detail Cards', 'aludra' ),
			'description' => __( 'Stacked, numbered service cards with a heading, description, and checklist.', 'aludra' ),
			'category'    => 'aludra-features',
		),
		'load-waterfall'         => array(
			'label'       => __( 'Load Waterfall', 'aludra' ),
			'description' => __( 'Network load-time waterfall panel with an animated LCP marker, for hero sections.', 'aludra' ),
			'category'    => 'aludra-hero',
		),
		'stat-rail'              => array(
			'label'       => __( 'Stat Rail', 'aludra' ),
			'description' => __( 'Full-width band of big-number stats with captions, for the seam between a hero and the rest of the page.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'stat-item'              => array(
			'label'       => __( 'Stat Item', 'aludra' ),
			'description' => __( 'A single big-number stat with a caption, used inside Stat Rail.', 'aludra' ),
			'category'    => 'aludra-proof',
			'parent'      => 'stat-rail',
		),
		'spine-section'          => array(
			'label'       => __( 'Spine Section', 'aludra' ),
			'description' => __( 'Layout host: a sticky label/heading column on the left and section content on the right.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'split-section'          => array(
			'label'       => __( 'Split Section', 'aludra' ),
			'description' => __( 'Layout host: a centred header above two panes, media on one side and content on the other.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'svg'                    => array(
			'label'       => __( 'Inline SVG', 'aludra' ),
			'description' => __( 'An inline SVG illustration from pasted markup or a theme file, sanitised on every render.', 'aludra' ),
			'category'    => 'aludra-layout',
		),
		'comparison-table'       => array(
			'label'       => __( 'Comparison Table', 'aludra' ),
			'description' => __( 'A filterable spec-sheet comparison: pill filters above a bordered table with your column highlighted against up to three competitors.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'comparison-row'         => array(
			'label'       => __( 'Comparison Row', 'aludra' ),
			'description' => __( 'One structural parameter and its four answer cells, used inside Comparison Table.', 'aludra' ),
			'category'    => 'aludra-proof',
			'parent'      => 'comparison-table',
		),
		'comparison-cell'        => array(
			'label'       => __( 'Comparison Cell', 'aludra' ),
			'description' => __( 'One vendor\'s answer for a single comparison row, used inside Comparison Row.', 'aludra' ),
			'category'    => 'aludra-proof',
			'parent'      => 'comparison-row',
		),
		'photo-grid'             => array(
			'label'       => __( 'Photo Grid', 'aludra' ),
			'description' => __( 'Full-width band with a heading, a follow line, and a tight square photo grid, for an Instagram-style feed section. Fully static — no API key or live connection.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'instagram-embed'        => array(
			'label'       => __( 'Instagram Embed', 'aludra' ),
			'description' => __( 'Live Instagram profile feed via Instagram\'s public embed iframe, gated behind a click-to-load button. Unofficial and undocumented by Meta — could change without notice.', 'aludra' ),
			'category'    => 'aludra-proof',
		),
		'free-shipping-bar'      => array(
			'label'       => __( 'Free Shipping Progress', 'aludra' ),
			'description' => __( 'WooCommerce: shows how far the cart is from free shipping, updating as items are added or removed.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'sticky-add-to-cart'     => array(
			'label'       => __( 'Sticky Add to Cart', 'aludra' ),
			'description' => __( 'WooCommerce: a bar with the product name, price and button once the add to cart form scrolls out of view.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
		'product-gallery'        => array(
			'label'       => __( 'Product Gallery', 'aludra' ),
			'description' => __( 'WooCommerce: the product images as a slider with Prev / Next controls or as a grid.', 'aludra' ),
			'category'    => 'aludra-convert',
		),
	);
}

/**
 * Sanitize and validate settings before saving.
 *
 * @param array $input Raw input from settings form.
 * @return array Sanitized and validated settings.
 */
function aludra_sanitize_settings( $input ) {
	$sanitized = array();
	$defaults  = aludra_get_default_settings();

	// Sanitize each block setting.
	foreach ( $defaults as $block_slug => $default_value ) {
		$sanitized[ $block_slug ] = isset( $input[ $block_slug ] ) && '1' === $input[ $block_slug ];
	}

	// Validate dependencies.
	$sanitized = aludra_validate_dependencies( $sanitized );

	return $sanitized;
}

/**
 * Validate parent-child block dependencies.
 *
 * @param array $settings Block settings.
 * @return array Validated settings with dependencies enforced.
 */
function aludra_validate_dependencies( $settings ) {
	// If Carousel is disabled, auto-disable Slide.
	if ( empty( $settings['carousel'] ) ) {
		$settings['slide'] = false;
	}

	// If FAQ Tabs is disabled, auto-disable FAQ Tab Answer.
	if ( empty( $settings['faq-tabs'] ) ) {
		$settings['faq-tab-answer'] = false;
	}

	return $settings;
}

/**
 * Return the inline SVG glyph for a block, keyed by slug.
 *
 * Glyphs are decorative; each is a simple line mark hinting at the block layout.
 *
 * @param string $slug Block slug.
 * @return string SVG markup (already safe, hard-coded).
 */
function aludra_get_block_glyph( $slug ) {
	$glyphs = array(
		'carousel'               => '<rect x="6" y="5" width="12" height="14" rx="1.5"/><path d="M3 9v6M21 9v6" stroke-linecap="round"/>',
		'slide'                  => '<rect x="4" y="6" width="16" height="12" rx="1.5"/><path d="M8 18v-3M12 18v-3M16 18v-3" stroke-linecap="round"/>',
		'mega-menu'              => '<path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/><rect x="9" y="9" width="11" height="9" rx="1"/>',
		'faq-tabs'               => '<rect x="4" y="5" width="6" height="14" rx="1"/><path d="M13 8h7M13 12h7M13 16h4" stroke-linecap="round"/>',
		'faq-tab-answer'         => '<path d="M5 6h14v9H9l-4 3z" stroke-linejoin="round"/>',
		'search-overlay-trigger' => '<circle cx="11" cy="11" r="6"/><path d="m20 20-4-4" stroke-linecap="round"/>',
		'feature-cards'          => '<rect x="4" y="5" width="7" height="7" rx="1"/><rect x="13" y="5" width="7" height="7" rx="1"/><rect x="4" y="14" width="7" height="5" rx="1"/><rect x="13" y="14" width="7" height="5" rx="1"/>',
		'icon-grid'              => '<circle cx="7" cy="7" r="2.5"/><circle cx="7" cy="17" r="2.5"/><circle cx="17" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
		'trust-bar'              => '<rect x="3" y="9" width="18" height="6" rx="2"/><path d="M7 12h.01M11 12h.01M15 12h.01" stroke-linecap="round"/>',
		'svg'                    => '<path d="M8 4 4 12l4 8M16 4l4 8-4 8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="2.5"/>',
		'pricing-tiers'          => '<rect x="4" y="6" width="4.5" height="13" rx="1"/><rect x="9.75" y="4" width="4.5" height="15" rx="1"/><rect x="15.5" y="8" width="4.5" height="11" rx="1"/>',
		'testimonial-grid'       => '<path d="M5 5h14v9H12l-3 3v-3H5z" stroke-linejoin="round"/><path d="M8 9h8M8 11.5h5" stroke-linecap="round"/>',
		'cta-columns'            => '<rect x="3" y="7" width="8" height="10" rx="1.5"/><rect x="13" y="7" width="8" height="10" rx="1.5"/>',
		'feature-list-grid'      => '<path d="M5 7l1.5 1.5L9 6M5 13l1.5 1.5L9 12M5 19l1.5 1.5L9 18" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 7h8M12 13h8M12 19h6" stroke-linecap="round"/>',
		'contact-section'        => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 8l9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>',
		'hero-banner'            => '<rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M7 9h6M7 12.5h10M7 16h4" stroke-linecap="round"/>',
		'hero-photo'             => '<rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M3 16l5-5 4 4 3-3 6 6" stroke-linejoin="round"/><circle cx="16" cy="8.5" r="1.5"/>',
		'cta-banner'             => '<rect x="3" y="7" width="18" height="10" rx="1.5"/><path d="M8 12h5" stroke-linecap="round"/><rect x="15" y="10.5" width="3" height="3" rx="0.5"/>',
		'about'                  => '<rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M7 8h10M7 11h10" stroke-linecap="round"/><circle cx="8.5" cy="15" r="0.9"/><circle cx="8.5" cy="18" r="0.9"/><path d="M11 15h6M11 18h6" stroke-linecap="round"/>',
		'services-block'         => '<rect x="3" y="4" width="8" height="7" rx="1.5"/><rect x="13" y="4" width="8" height="7" rx="1.5"/><rect x="3" y="13" width="8" height="7" rx="1.5"/><rect x="13" y="13" width="8" height="7" rx="1.5"/>',
		'review-profiles'        => '<circle cx="6" cy="8" r="2.5"/><circle cx="12" cy="8" r="2.5"/><circle cx="18" cy="8" r="2.5"/><path d="M3 18c0-2 1.5-3.5 3-3.5s3 1.5 3 3.5M9 18c0-2 1.5-3.5 3-3.5s3 1.5 3 3.5M15 18c0-2 1.5-3.5 3-3.5s3 1.5 3 3.5" stroke-linecap="round"/>',
		'hero-split'             => '<rect x="3" y="4" width="8" height="16" rx="1.5"/><rect x="13" y="4" width="8" height="16" rx="1.5"/><path d="M6 9h2M6 12h3" stroke-linecap="round"/>',
		'service-intro'          => '<rect x="4" y="6" width="16" height="12" rx="1.5"/><path d="M7 10h10M7 13h6" stroke-linecap="round"/>',
		'service-blocks'         => '<rect x="3" y="4" width="18" height="5" rx="1.5"/><rect x="3" y="10.5" width="18" height="5" rx="1.5"/><rect x="3" y="17" width="18" height="5" rx="1.5"/>',
		'photo-grid'             => '<rect x="3" y="3" width="6" height="6" rx="1"/><rect x="9.5" y="3" width="6" height="6" rx="1"/><rect x="16" y="3" width="5" height="6" rx="1"/><rect x="3" y="9.5" width="6" height="6" rx="1"/><rect x="9.5" y="9.5" width="6" height="6" rx="1"/><rect x="16" y="9.5" width="5" height="6" rx="1"/>',
		'free-shipping-bar'      => '<rect x="2" y="7" width="13" height="9" rx="1.5"/><path d="M15 10h4l3 3v3h-7"/><circle cx="6.5" cy="18" r="1.8"/><circle cx="18" cy="18" r="1.8"/>',
		'sticky-add-to-cart'     => '<rect x="3" y="14" width="18" height="6" rx="1.5"/><path d="M7 17h5"/><path d="M3 5h18M3 9h10"/>',
		'quick-view'             => '<rect x="3" y="4" width="18" height="16" rx="1.5"/><rect x="11" y="11" width="8" height="7" rx="1"/>',
		'live-search'            => '<circle cx="10" cy="10" r="6"/><path d="m19 19-4.5-4.5M8 10h4M10 8v4" stroke-linecap="round"/>',
		'cart-suggestions'       => '<path d="M3 5h3l2 10h9l2-7H7"/><circle cx="9" cy="19" r="1.5"/><circle cx="16" cy="19" r="1.5"/>',
		'product-gallery'        => '<rect x="3" y="4" width="14" height="12" rx="1.5"/><path d="M7 20h6M20 8v4M20 12l-1.5-1.5M20 12l-1.5 1.5" stroke-linecap="round"/>',
		'instagram-embed'        => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.5"/><circle cx="17" cy="7" r="0.9" fill="currentColor" stroke="none"/>',
	);

	$path = isset( $glyphs[ $slug ] ) ? $glyphs[ $slug ] : '<rect x="5" y="5" width="14" height="14" rx="2"/>';

	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">' . $path . '</svg>';
}

/**
 * Render the four-point "spark" star mark used in the header and category ticks.
 *
 * @param string $css_class CSS class for the SVG element.
 * @return string SVG markup.
 */
function aludra_star_svg( $css_class ) {
	return '<svg class="' . esc_attr( $css_class ) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c.6 6 5.4 10.8 11.4 11.4v.2C17.4 12.2 12.6 17 12 23c-.6-6-5.4-10.8-11.4-11.4v-.2C6.6 10.8 11.4 6 12 0Z"/></svg>';
}

/**
 * Render a single block card.
 *
 * @param string $slug           Block slug.
 * @param array  $block          Block metadata.
 * @param bool   $enabled        Whether the block is currently enabled.
 * @param array  $enabled_blocks Full enabled-state map (used to resolve parent state).
 */
function aludra_render_block_card( $slug, $block, $enabled, $enabled_blocks ) {
	$parent          = isset( $block['parent'] ) ? $block['parent'] : null;
	$parent_disabled = $parent && empty( $enabled_blocks[ $parent ] );
	$state_class     = $enabled ? 'is-on' : 'is-off';
	$checkbox_id     = 'aludra_' . $slug;
	?>
	<article class="aludra-card <?php echo esc_attr( $state_class ); ?>">
		<div class="aludra-card-top">
			<span class="aludra-glyph"><?php echo aludra_get_block_glyph( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hard-coded SVG markup. ?></span>
			<div class="aludra-card-heading">
				<h3 class="aludra-card-title"><?php echo esc_html( $block['label'] ); ?></h3>
				<span class="aludra-card-slug">aludra/<?php echo esc_html( $slug ); ?></span>
			</div>
			<label class="aludra-toggle">
				<input
					type="checkbox"
					name="aludra_enabled[<?php echo esc_attr( $slug ); ?>]"
					value="1"
					id="<?php echo esc_attr( $checkbox_id ); ?>"
					class="aludra-block-checkbox"
					<?php echo $parent ? 'data-parent="' . esc_attr( $parent ) . '"' : ''; ?>
					<?php checked( $enabled ); ?>
					<?php disabled( $parent_disabled ); ?>
				/>
				<span class="aludra-track" aria-hidden="true"></span>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: block name */
					printf( esc_html__( 'Enable %s block', 'aludra' ), esc_html( $block['label'] ) );
					?>
				</span>
			</label>
		</div>
		<p class="aludra-card-desc"><?php echo esc_html( $block['description'] ); ?></p>
		<?php if ( $parent ) : ?>
			<?php $blocks = aludra_get_available_blocks(); ?>
			<span class="aludra-dep">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 12h6M12 9v6" stroke-linecap="round"/><circle cx="12" cy="12" r="9"/></svg>
				<?php
				/* translators: %s: parent block name */
				printf( esc_html__( 'Requires %s', 'aludra' ), esc_html( $blocks[ $parent ]['label'] ) );
				?>
			</span>
		<?php endif; ?>
	</article>
	<?php
}

/**
 * Render the settings page HTML.
 */
function aludra_settings_page_html() {
	// Check user capabilities.
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Render the "Settings saved." notice queued by the Settings API on save.
	// We deliberately do not add our own message here — options.php already
	// queues one, and adding a second causes a duplicate notice.
	settings_errors();

	$blocks     = aludra_get_available_blocks();
	$categories = aludra_get_block_categories();
	// Merge stored values over the defaults: a site that saved this screen
	// before a block existed has no key for it, and a missing key means
	// "enabled" everywhere else (see the registration gate in aludra.php).
	// Without this merge the new block would render unchecked here and get
	// written as disabled the next time any unrelated toggle is saved.
	$enabled_blocks = wp_parse_args(
		(array) get_option( 'aludra_enabled', array() ),
		aludra_get_default_settings()
	);

	// Read-only tab switch; the forms post to options.php with their own nonce.
	// Start is the default, so the plain menu link and the Plugins screen's
	// "Get started" link both land on it.
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'start'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! in_array( $tab, array( 'start', 'blocks', 'store' ), true ) ) {
		$tab = 'start';
	}

	$total_count   = count( $blocks );
	$enabled_count = 0;
	foreach ( $blocks as $slug => $block ) {
		if ( ! empty( $enabled_blocks[ $slug ] ) ) {
			++$enabled_count;
		}
	}
	?>
	<div class="wrap aludra-settings">

		<header class="aludra-head">
			<div class="aludra-wordmark">
				<?php echo aludra_star_svg( 'aludra-star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hard-coded SVG markup. ?>
				<div>
					<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
					<span class="sub">
						<?php
						/* translators: %d: total number of blocks */
						printf( esc_html__( 'Page builder · %d blocks for any block theme', 'aludra' ), (int) $total_count );
						?>
					</span>
				</div>
			</div>

		</header>

		<nav class="nav-tab-wrapper aludra-tabs">
			<a href="<?php echo esc_url( admin_url( 'options-general.php?page=aludra' ) ); ?>" class="nav-tab<?php echo 'start' === $tab ? ' nav-tab-active" aria-current="page' : ''; ?>"><?php esc_html_e( 'Start', 'aludra' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'options-general.php?page=aludra&tab=blocks' ) ); ?>" class="nav-tab<?php echo 'blocks' === $tab ? ' nav-tab-active" aria-current="page' : ''; ?>"><?php esc_html_e( 'Blocks', 'aludra' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'options-general.php?page=aludra&tab=store' ) ); ?>" class="nav-tab<?php echo 'store' === $tab ? ' nav-tab-active" aria-current="page' : ''; ?>"><?php esc_html_e( 'Store', 'aludra' ); ?></a>
		</nav>

		<?php if ( 'start' === $tab ) : ?>
			<?php aludra_render_start_tab(); ?>
		<?php elseif ( 'store' === $tab ) : ?>
			<?php aludra_render_store_tab( $blocks, $enabled_blocks ); ?>
		<?php else : ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'aludra_settings' ); ?>

			<div class="aludra-summary aludra-toolbar">
				<div class="aludra-count" aria-live="polite">
					<span class="dot"></span>
					<b class="aludra-count-num"><?php echo (int) $enabled_count; ?></b>
					<span class="of">/ <?php echo (int) $total_count; ?></span>
					<span class="lbl"><?php esc_html_e( 'enabled', 'aludra' ); ?></span>
				</div>
				<div class="aludra-bulk">
					<button type="button" class="button" id="aludra-enable-all"><?php esc_html_e( 'Enable all', 'aludra' ); ?></button>
					<button type="button" class="button" id="aludra-disable-all"><?php esc_html_e( 'Disable all', 'aludra' ); ?></button>
				</div>
			</div>

			<?php foreach ( $categories as $cat_slug => $cat_label ) : ?>
				<?php
				$cat_blocks = array_filter(
					$blocks,
					function ( $block ) use ( $cat_slug ) {
						return isset( $block['category'] ) && $cat_slug === $block['category'];
					}
				);

				if ( empty( $cat_blocks ) ) {
					continue;
				}
				?>
				<section class="aludra-cat">
					<div class="aludra-cat-head">
						<span class="aludra-cat-eyebrow">
							<?php echo aludra_star_svg( 'tick' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hard-coded SVG markup. ?>
							<?php echo esc_html( $cat_label ); ?>
						</span>
						<span class="aludra-cat-rule"></span>
						<span class="aludra-cat-count">
							<?php
							/* translators: %d: number of blocks in category */
							printf( esc_html( _n( '%d block', '%d blocks', count( $cat_blocks ), 'aludra' ) ), (int) count( $cat_blocks ) );
							?>
						</span>
					</div>
					<div class="aludra-grid">
						<?php
						foreach ( $cat_blocks as $slug => $block ) {
							aludra_render_block_card( $slug, $block, ! empty( $enabled_blocks[ $slug ] ), $enabled_blocks );
						}
						?>
					</div>
				</section>
			<?php endforeach; ?>

			<div class="aludra-save">
				<?php submit_button( __( 'Save changes', 'aludra' ), 'primary', 'submit', false ); ?>
				<span class="hint"><?php esc_html_e( 'Disabled blocks are hidden from the inserter and their assets stop loading.', 'aludra' ); ?></span>
			</div>
		</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the Store tab: where the WooCommerce blocks are added automatically.
 *
 * @param array $blocks         Block metadata, from aludra_get_available_blocks().
 * @param array $enabled_blocks Block enabled-state map from the Blocks tab.
 */
function aludra_render_store_tab( $blocks, $enabled_blocks ) {
	$theme       = wp_get_theme();
	$woocommerce = class_exists( 'WooCommerce' );
	$placements  = array(
		'aludra/free-shipping-bar'  => __( 'Added as the last block of the announcement bar template part.', 'aludra' ),
		'aludra/sticky-add-to-cart' => __( 'Added before the footer on the single product template.', 'aludra' ),
	);
	?>
	<form action="options.php" method="post">
		<?php settings_fields( 'aludra_store_settings' ); ?>
		<input type="hidden" name="<?php echo esc_attr( \Aludra\ALUDRA_STORE_HOOKS_OPTION ); ?>[form]" value="1" />

		<p class="aludra-intro">
			<?php esc_html_e( 'Aludra adds these WooCommerce blocks to the active theme\'s templates with the WordPress Block Hooks API. They are on by default for the Winespring theme, which is built for them: WordPress.org does not let a theme ship plugin blocks, so Aludra places them instead. Other themes can switch them on here.', 'aludra' ); ?>
		</p>
		<p class="aludra-intro">
			<?php esc_html_e( 'Sticky Add to Cart works with any WooCommerce block theme, since each one has a single product template. Free Shipping Progress needs a template part with the slug announcement-bar, which Winespring provides. A hooked block shows up in the Site Editor like any other block, and removing it there keeps it removed for that template.', 'aludra' ); ?>
		</p>

		<section class="aludra-cat">
			<div class="aludra-cat-head">
				<span class="aludra-cat-eyebrow">
					<?php echo aludra_star_svg( 'tick' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hard-coded SVG markup. ?>
					<?php
					/* translators: %s: active theme name */
					printf( esc_html__( 'Active theme: %s', 'aludra' ), esc_html( $theme->get( 'Name' ) ) );
					?>
				</span>
				<span class="aludra-cat-rule"></span>
			</div>
			<div class="aludra-grid">
				<?php
				foreach ( \Aludra\aludra_store_block_hooks() as $block_name => $hook ) {
					$slug = substr( $block_name, strlen( 'aludra/' ) );

					if ( ! isset( $blocks[ $slug ] ) ) {
						continue;
					}

					$on = \Aludra\aludra_store_block_hook_enabled( $block_name );

					if ( ! $woocommerce ) {
						$status = __( 'Needs WooCommerce', 'aludra' );
					} elseif ( empty( $enabled_blocks[ $slug ] ) ) {
						$status = __( 'Turned off in the Blocks tab', 'aludra' );
					} elseif ( ! \Aludra\aludra_store_block_hook_anchor_found( $block_name ) ) {
						/* translators: %s: template or template part slug */
						$status = sprintf( __( 'This theme has no matching %s template', 'aludra' ), $hook['slug'] );
					} else {
						$status = '';
					}

					aludra_render_store_hook_card( $slug, $block_name, $blocks[ $slug ]['label'], $placements[ $block_name ] ?? '', $on, $status );
				}

				foreach ( \Aludra\aludra_store_features() as $name => $feature ) {
					aludra_render_store_hook_card(
						substr( $name, strlen( 'aludra/' ) ),
						$name,
						$feature['label'],
						$feature['description'],
						\Aludra\aludra_store_block_hook_enabled( $name ),
						$woocommerce ? '' : __( 'Needs WooCommerce', 'aludra' ),
						__( 'Works without placing a block', 'aludra' )
					);
				}
				?>
			</div>
		</section>

		<div class="aludra-save">
			<?php submit_button( __( 'Save changes', 'aludra' ), 'primary', 'submit', false ); ?>
			<span class="hint"><?php esc_html_e( 'Choices are saved for the active theme only.', 'aludra' ); ?></span>
		</div>
	</form>
	<?php
}

/**
 * Render one Store tab card.
 *
 * A card that cannot apply (no WooCommerce, block off, no matching template)
 * shows its toggle disabled; a hidden field keeps its stored choice, since a
 * disabled checkbox is not posted and would otherwise save as off.
 *
 * @param string $slug       Block slug.
 * @param string $block_name Hooked block name.
 * @param string $label      Block label.
 * @param string $placement  Where the block is added.
 * @param bool   $on         Whether the hook is on for the active theme.
 * @param string $status     Why it cannot apply, or '' when it can.
 * @param string $ready      Status text when it can apply. Default: "Template found".
 */
function aludra_render_store_hook_card( $slug, $block_name, $label, $placement, $on, $status, $ready = '' ) {
	$field       = \Aludra\ALUDRA_STORE_HOOKS_OPTION . '[blocks][' . $block_name . ']';
	$checkbox_id = 'aludra_store_' . $slug;
	?>
	<article class="aludra-card <?php echo esc_attr( $on ? 'is-on' : 'is-off' ); ?>">
		<div class="aludra-card-top">
			<span class="aludra-glyph"><?php echo aludra_get_block_glyph( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hard-coded SVG markup. ?></span>
			<div class="aludra-card-heading">
				<h3 class="aludra-card-title"><?php echo esc_html( $label ); ?></h3>
				<span class="aludra-card-slug"><?php echo esc_html( $block_name ); ?></span>
			</div>
			<?php if ( $status && $on ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $field ); ?>" value="1" />
			<?php endif; ?>
			<label class="aludra-toggle">
				<input
					type="checkbox"
					name="<?php echo esc_attr( $field ); ?>"
					value="1"
					id="<?php echo esc_attr( $checkbox_id ); ?>"
					class="aludra-store-checkbox"
					<?php checked( $on ); ?>
					<?php disabled( '' !== $status ); ?>
				/>
				<span class="aludra-track" aria-hidden="true"></span>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: block name */
					printf( esc_html__( 'Add %s automatically', 'aludra' ), esc_html( $label ) );
					?>
				</span>
			</label>
		</div>
		<p class="aludra-card-desc"><?php echo esc_html( $placement ); ?></p>
		<span class="aludra-status <?php echo esc_attr( $status ? 'is-blocked' : 'is-ready' ); ?>">
			<?php echo esc_html( $status ? $status : ( $ready ? $ready : __( 'Template found', 'aludra' ) ) ); ?>
		</span>
	</article>
	<?php
}

/**
 * Cache-busting version for a settings page asset.
 *
 * The file's modification time, so a changed stylesheet or script is never
 * served stale from the browser cache while the plugin version stays the same.
 *
 * @param string $file File name inside assets/admin/.
 * @return string
 */
function aludra_admin_asset_version( $file ) {
	$mtime = filemtime( ALUDRA_PLUGIN_DIR . 'assets/admin/' . $file );

	return $mtime ? ALUDRA_VERSION . '.' . $mtime : ALUDRA_VERSION;
}

/**
 * Enqueue admin assets for settings page.
 *
 * @param string $hook The current admin page hook.
 */
function aludra_enqueue_admin_assets( $hook ) {
	// Only load on our settings page.
	if ( 'settings_page_aludra' !== $hook ) {
		return;
	}

	wp_enqueue_style(
		'aludra-admin',
		ALUDRA_PLUGIN_URL . 'assets/admin/admin-settings.css',
		array(),
		aludra_admin_asset_version( 'admin-settings.css' )
	);

	wp_enqueue_script(
		'aludra-admin',
		ALUDRA_PLUGIN_URL . 'assets/admin/admin-settings.js',
		array( 'jquery' ),
		aludra_admin_asset_version( 'admin-settings.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aludra_enqueue_admin_assets' );
