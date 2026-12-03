<?php
/**
 * Visitor Gateway: Plan your visit.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'plan' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="visitor-plan" id="plan" aria-labelledby="plan-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'          => 'header',
				'class'        => 'visitor-head',
				'title_class'  => 'az-display visitor-head__title',
				'title_id'     => 'plan-title',
				'button_class' => 'btn-az visitor-head__cta',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider visitor-plan__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track visitor-track" data-az-slider-track aria-label="<?php esc_attr_e( 'Visit highlights', 'alzaytuna' ); ?>">
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="visitor-card visitor-card--plan az-zoom">
							<?php
							echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
								$alz_item['image'],
								array(
									'class' => 'visitor-card__img',
									'sizes' => '(min-width: 992px) 33vw, 85vw',
								)
							);
							?>
							<div class="visitor-card__body">
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="visitor-card__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="visitor-card__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'prev' => __( 'Previous highlight', 'alzaytuna' ),
						'next' => __( 'Next highlight', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
