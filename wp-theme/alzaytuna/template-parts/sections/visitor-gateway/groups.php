<?php
/**
 * Visitor Gateway: For schools & groups.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'groups' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="visitor-groups" aria-labelledby="groups-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'          => 'header',
				'class'        => 'visitor-head',
				'title_id'     => 'groups-title',
				'button_class' => 'btn-az btn-az--light visitor-head__cta visitor-groups__cta',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider visitor-groups__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track visitor-track" data-az-slider-track aria-label="<?php esc_attr_e( 'Programmes for schools and groups', 'alzaytuna' ); ?>">
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="visitor-card visitor-card--group az-zoom">
							<?php
							echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
								$alz_item['image'],
								array(
									'class' => 'visitor-card__img',
									'sizes' => '(min-width: 992px) 25vw, 85vw',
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
							<?php
							echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
								$alz_item['link'],
								'az-link visitor-card__link',
								array(),
								alz_filled( $alz_item['title'] ) ? '<span class="visually-hidden">: ' . esc_html( $alz_item['title'] ) . '</span>' : ''
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'd-lg-none',
						'prev'  => __( 'Previous programme', 'alzaytuna' ),
						'next'  => __( 'Next programme', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
