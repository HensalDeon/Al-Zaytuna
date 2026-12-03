<?php
/**
 * About: Our Vision (intro + image slider).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'vision' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="about-vision" aria-labelledby="about-vision-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'       => 'about-vision__head',
				'title_class' => 'az-display about-vision__title',
				'title_id'    => 'about-vision-title',
				'text_class'  => 'az-body about-vision__text',
			)
		);
		?>

		<div class="about-vision__rule" aria-hidden="true" data-reveal="fade" data-reveal-delay="200">
			<span></span><span></span><span></span><span></span>
		</div>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider about-vision__slider" data-az-slider>
				<ul class="az-slider__track about-vision__track" data-az-slider-track data-reveal-stagger="120">
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="about-vision__item" data-reveal="up">
							<?php if ( $alz_item['image'] ) : ?>
								<div class="az-media about-vision__media">
									<?php echo alz_image( $alz_item['image'], array( 'sizes' => '(min-width: 992px) 25vw, 85vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
								</div>
							<?php endif; ?>
							<?php if ( alz_filled( $alz_item['caption'] ) ) : ?>
								<p class="az-body about-vision__caption"><?php echo alz_inline( $alz_item['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php alz_slider_nav( array( 'class' => 'about-vision__nav' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
