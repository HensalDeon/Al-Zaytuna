<?php
/**
 * Visitor Gateway: Visitor Etiquette.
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
<section class="visitor-etiquette" aria-labelledby="etiquette-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'      => 'header',
				'class'    => 'visitor-head',
				'title_id' => 'etiquette-title',
				'button'   => '',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider visitor-etiquette__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track visitor-track visitor-etiquette__track" data-az-slider-track aria-label="<?php esc_attr_e( 'Visitor etiquette guidelines', 'alzaytuna' ); ?>">
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="az-feature-card visitor-etiquette__card">
							<?php echo alz_icon_image( $alz_item['icon'], 'icons/icon-etiquette.svg', 70, 70, 'az-feature-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
								<h3 class="az-feature-card__title visitor-etiquette__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
								<p class="az-feature-card__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'prev' => __( 'Previous guideline', 'alzaytuna' ),
						'next' => __( 'Next guideline', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
