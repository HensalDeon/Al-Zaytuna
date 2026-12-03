<?php
/**
 * Home: The Mosque (intro + fading slideshow with progress bar).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'mosque' );
if ( ! $alz ) {
	return;
}

$alz_slides = array_values( array_filter( (array) $alz['slides'] ) );
$alz_many   = count( $alz_slides ) > 1;
?>
<section class="home-mosque" aria-labelledby="mosque-title">
	<div class="az-container">
		<?php echo alz_icon_image( $alz['icon'], 'icons/icon-mosque.svg', 121, 80, 'home-mosque__icon', array( 'data-reveal' => 'zoom' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		<?php if ( alz_filled( $alz['eyebrow'] ) ) : ?>
			<p class="az-eyebrow home-mosque__eyebrow" data-reveal="up"><?php echo esc_html( $alz['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h2 class="az-display home-mosque__title" id="mosque-title" data-reveal="up" data-reveal-delay="100"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
		<?php if ( alz_filled( $alz['text'] ) ) : ?>
			<p class="az-body home-mosque__text" data-reveal="up" data-reveal-delay="200"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
		<?php endif; ?>

		<?php if ( $alz_slides ) : ?>
			<div class="home-mosque__gallery" data-reveal="up" data-reveal-delay="100">
				<div class="carousel slide carousel-fade" id="mosque-carousel" data-az-carousel<?php echo $alz_many ? ' data-bs-ride="carousel" data-bs-interval="6000"' : ''; ?>>
					<div class="carousel-inner">
						<?php foreach ( $alz_slides as $alz_index => $alz_slide ) : ?>
							<div class="carousel-item<?php echo 0 === $alz_index ? ' active' : ''; ?>">
								<div class="az-media home-mosque__slide">
									<?php echo alz_image( $alz_slide, array( 'sizes' => '(min-width: 1920px) 1720px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ( alz_filled( $alz['caption'] ) ) : ?>
						<p class="az-display home-mosque__caption"><?php echo alz_lines( $alz['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
					<?php endif; ?>

					<?php if ( $alz_many ) : ?>
						<button class="az-diamond-btn home-mosque__control" type="button" data-direction="prev" data-bs-target="#mosque-carousel" data-bs-slide="prev" aria-label="<?php esc_attr_e( 'Previous image', 'alzaytuna' ); ?>">
							<span aria-hidden="true">&larr;</span>
						</button>
						<button class="az-diamond-btn home-mosque__control" type="button" data-direction="next" data-bs-target="#mosque-carousel" data-bs-slide="next" aria-label="<?php esc_attr_e( 'Next image', 'alzaytuna' ); ?>">
							<span aria-hidden="true">&rarr;</span>
						</button>
					<?php endif; ?>
				</div>

				<?php if ( $alz_many ) : ?>
					<div class="az-progress home-mosque__progress" data-az-progress="mosque-carousel" aria-hidden="true">
						<span class="az-progress__bar"></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
