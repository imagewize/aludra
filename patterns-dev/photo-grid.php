<?php
/**
 * Title: Dev: Photo Grid
 * Slug: aludra/dev-photo-grid
 * Categories: aludra-dev
 * Description: A square photo grid with a heading and a follow line, for a feed-style band. Static: the photos are ordinary images. Development reference; not shipped.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<!-- wp:aludra/photo-grid -->
<div class="wp-block-aludra-photo-grid alignfull" style="margin-top:0;margin-bottom:0"><div class="photo-grid__content"><!-- wp:heading {"className":"photo-grid__title","style":{"typography":{"textAlign":"center","fontWeight":"600"}}} -->
<h2 class="wp-block-heading has-text-align-center photo-grid__title" style="font-weight:600">Follow the Studio</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"photo-grid__lead","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center photo-grid__lead">Recent work and behind-the-scenes shots — @yourhandle</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"photo-grid__grid","layout":{"type":"default"}} -->
<div class="wp-block-group photo-grid__grid"><!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","className":"photo-grid__photo"} -->
<figure class="wp-block-image size-large photo-grid__photo"><img src="<?php echo esc_url( ALUDRA_PLUGIN_URL . 'assets/placeholders/photo.svg' ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div></div>
<!-- /wp:aludra/photo-grid -->
