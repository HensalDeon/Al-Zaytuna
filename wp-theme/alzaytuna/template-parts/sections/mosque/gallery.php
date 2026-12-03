<?php
/**
 * Mosque: Gallery (centre-focused slider, starts on the second image).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'gallery' );
if ( ! $alz ) {
	return;
}

$alz_images = array_values( array_filter( (array) $alz['images'] ) );
$alz_start  = count( $alz_images ) > 2 ? 1 : 0;
?>
<section class="mosque-gallery" aria-labelledby="gallery-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'         => 'header',
				'class'       => 'mosque-head',
				'title_class' => 'az-display mosque-head__title',
				'title_id'    => 'gallery-title',
				'text_class'  => 'az-body mosque-head__text',
			)
		);
		?>
	</div>

	<?php if ( $alz_images ) : ?>
		<div class="az-slider mosque-gallery__slider" data-az-slider data-mosque-focus="center" data-mosque-start="<?php echo (int) $alz_start; ?>" data-reveal="up" data-reveal-delay="150">
			<div class="az-slider__track mosque-gallery__track" data-az-slider-track tabindex="0" role="region"
				aria-label="<?php esc_attr_e( 'Mosque gallery, scroll horizontally', 'alzaytuna' ); ?>">
				<?php foreach ( $alz_images as $alz_index => $alz_image ) : ?>
					<figure class="az-media mosque-gallery__slide<?php echo $alz_index === $alz_start ? ' is-active' : ''; ?>">
						<?php echo alz_image( $alz_image, array( 'sizes' => '(min-width: 992px) 60vw, 85vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
					</figure>
				<?php endforeach; ?>
			</div>

			<div class="az-container">
				<?php
				alz_slider_nav(
					array(
						'class' => 'mosque-nav mosque-nav--ghost mosque-gallery__nav',
						'prev'  => __( 'Previous image', 'alzaytuna' ),
						'next'  => __( 'Next image', 'alzaytuna' ),
					)
				);
				?>
			</div>
		</div>
	<?php endif; ?>
</section>
