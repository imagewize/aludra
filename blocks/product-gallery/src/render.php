<?php
/**
 * Product gallery.
 *
 * @package Aludra
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'wc_get_product' ) ) {
	return;
}

$aludra_pg_product = wc_get_product( $block->context['postId'] ?? get_the_ID() );

if ( ! $aludra_pg_product ) {
	return;
}

$aludra_pg_ids = array_filter(
	array_merge(
		array( $aludra_pg_product->get_image_id() ),
		$aludra_pg_product->get_gallery_image_ids()
	)
);
$aludra_pg_ids = array_values( array_unique( array_map( 'absint', $aludra_pg_ids ) ) );

// No images: show WooCommerce's placeholder so the layout keeps its shape.
if ( empty( $aludra_pg_ids ) ) {
	echo '<div ' . get_block_wrapper_attributes( array( 'class' => 'aludra-product-gallery aludra-product-gallery--grid' ) ) . '>' . wp_kses_post( wc_placeholder_img( 'woocommerce_single' ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes().
	return;
}

$aludra_pg_layout = ( $attributes['layout'] ?? 'slider' ) === 'grid' ? 'grid' : 'slider';
$aludra_pg_total  = count( $aludra_pg_ids );
$aludra_pg_slider = 'slider' === $aludra_pg_layout && $aludra_pg_total > 1;
$aludra_pg_thumbs = $aludra_pg_slider && ! empty( $attributes['showThumbnails'] );
$aludra_pg_class  = 'aludra-product-gallery aludra-product-gallery--' . ( $aludra_pg_slider ? 'slider' : $aludra_pg_layout );
$aludra_pg_label  = wp_strip_all_tags( $aludra_pg_product->get_name() );

$aludra_pg_wrapper = get_block_wrapper_attributes( array( 'class' => $aludra_pg_class ) );
?>
<div <?php echo $aludra_pg_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="aludra-product-gallery__track" tabindex="0" role="group" aria-roledescription="<?php esc_attr_e( 'carousel', 'aludra' ); ?>" aria-label="<?php echo esc_attr( $aludra_pg_label ); ?>">
		<?php foreach ( $aludra_pg_ids as $aludra_pg_index => $aludra_pg_id ) : ?>
			<div class="aludra-product-gallery__slide">
				<?php
				echo wp_get_attachment_image(
					$aludra_pg_id,
					'woocommerce_single',
					false,
					array(
						'loading'  => 0 === $aludra_pg_index ? 'eager' : 'lazy',
						'sizes'    => '(min-width: 782px) 50vw, 100vw',
						'decoding' => 'async',
					)
				);
				?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $aludra_pg_slider ) : ?>
		<div class="aludra-product-gallery__controls">
			<button type="button" class="aludra-product-gallery__prev" data-direction="-1"><?php esc_html_e( 'Prev', 'aludra' ); ?></button>
			<span class="aludra-product-gallery__count" aria-live="polite"><span class="aludra-product-gallery__current">1</span> / <?php echo (int) $aludra_pg_total; ?></span>
			<button type="button" class="aludra-product-gallery__next" data-direction="1"><?php esc_html_e( 'Next', 'aludra' ); ?></button>
		</div>
	<?php endif; ?>
	<?php if ( $aludra_pg_thumbs ) : ?>
		<ul class="aludra-product-gallery__thumbs">
			<?php foreach ( $aludra_pg_ids as $aludra_pg_index => $aludra_pg_id ) : ?>
				<li>
					<button type="button" data-index="<?php echo (int) $aludra_pg_index; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: image number */ __( 'Show image %d', 'aludra' ), $aludra_pg_index + 1 ) ); ?>">
						<?php echo wp_get_attachment_image( $aludra_pg_id, 'woocommerce_gallery_thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
