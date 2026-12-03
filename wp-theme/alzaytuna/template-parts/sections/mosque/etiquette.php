<?php
/**
 * Mosque: Visitor Etiquette.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'etiquette' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="mosque-etiquette" aria-labelledby="etiquette-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'         => 'header',
				'class'       => 'mosque-head',
				'title_class' => 'az-display mosque-head__title',
				'title_id'    => 'etiquette-title',
				'text_class'  => 'az-body mosque-head__text',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider mosque-etiquette__slider" data-az-slider>
				<ul class="az-slider__track mosque-etiquette__list" data-az-slider-track data-reveal-stagger="100">
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li data-reveal="up">
							<div class="az-feature-card mosque-etiquette__card">
								<?php echo alz_icon_image( $alz_item['icon'], 'icons/icon-mountains.svg', 70, 70, 'az-feature-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								<div class="mosque-etiquette__copy">
									<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
										<h3 class="az-feature-card__title mosque-etiquette__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
										<p class="az-feature-card__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
									<?php endif; ?>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'mosque-nav mosque-etiquette__nav',
						'prev'  => __( 'Previous etiquette guideline', 'alzaytuna' ),
						'next'  => __( 'Next etiquette guideline', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
