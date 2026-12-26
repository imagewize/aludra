<?php
/**
 * Title: Dev: Hero Photo, no overlay, text below on phones
 * Slug: aludra/dev-hero-photo-stacked
 * Categories: aludra-dev
 * Description: The photo hero without an overlay, in its Middle left style, with the text below the photo on phones and tablets. For light photos. Development reference; not shipped.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!-- wp:aludra/hero-photo {"overlay":"none","stackOnMobile":true,"className":"is-style-middle-left"} -->
<div class="wp-block-aludra-hero-photo hero-photo--overlay-none hero-photo--stacked alignfull is-style-middle-left" style="margin-top:0;margin-bottom:0"><div class="hero-photo__inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-photo__image"} -->
<figure class="wp-block-image size-full hero-photo__image"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"hero-photo__content","layout":{"type":"default"}} -->
<div class="wp-block-group hero-photo__content"><!-- wp:paragraph {"className":"hero-photo__eyebrow"} -->
<p class="hero-photo__eyebrow">Open six days a week</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hero-photo__title"} -->
<h1 class="wp-block-heading hero-photo__title">Made by Hand, Every Morning</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-photo__lead"} -->
<p class="hero-photo__lead">A short line about what the visitor finds here and why it is worth the trip, kept brief so it stays readable over the photo.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero-photo__ctas","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons hero-photo__ctas"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Plan a Visit</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#about">Our Story</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:aludra/hero-photo -->
