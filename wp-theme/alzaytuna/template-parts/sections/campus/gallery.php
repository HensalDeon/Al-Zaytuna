<?php
/**
 * Campus: gallery mosaic (Souq, Madrassah).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'gallery' );
if ( ! $alz ) {
	return;
}

$alz_images = array_values( array_filter( (array) $alz['images'] ) );
?>
<section class="campus-section campus-section--green" id="gallery" aria-labelledby="gallery-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'campus-head',
				'title_id'     => 'gallery-title',
				'button_class' => 'btn-az btn-az--white',
			)
		);
		?>

		<?php if ( $alz_images ) : ?>
			<ul class="campus-gallery" data-reveal-stagger="120">
				<?php foreach ( $alz_images as $alz_image ) : ?>
					<li class="az-media az-zoom campus-gallery__item" data-reveal="mask">
						<?php echo alz_image( $alz_image, array( 'sizes' => '(min-width: 992px) 33vw, 50vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
