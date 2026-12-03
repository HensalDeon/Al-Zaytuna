<?php
/**
 * Souq: Leasing options.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'leasing' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="campus-section campus-section--white" id="leasing" aria-labelledby="leasing-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'    => 'campus-head',
				'title_id' => 'leasing-title',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider campus-slider souq-leasing__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li>
							<article class="az-feature-card souq-lease">
								<?php echo alz_icon_image( $alz_item['icon'], 'icons/icon-leasing.svg', 70, 70, 'az-feature-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="az-feature-card__title souq-lease__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="az-feature-card__text az-body"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
								<?php echo alz_button( $alz_item['link'], 'btn-az btn-az--light btn-az--block' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'campus-nav',
						'prev'  => __( 'Previous leasing option', 'alzaytuna' ),
						'next'  => __( 'Next leasing option', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
