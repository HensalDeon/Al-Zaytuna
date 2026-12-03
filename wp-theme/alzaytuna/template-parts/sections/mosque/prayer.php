<?php
/**
 * Mosque: Prayer Times.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'prayer' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="mosque-prayer" aria-labelledby="prayer-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'         => 'header',
				'class'       => 'mosque-head',
				'title_class' => 'az-display mosque-head__title',
				'title_id'    => 'prayer-title',
				'text_class'  => 'az-body mosque-head__text',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider mosque-prayer__slider" data-az-slider>
				<ul class="az-slider__track mosque-prayer__list" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_index => $alz_item ) : ?>
						<?php
						$alz_time  = (string) $alz_item['time'];
						$alz_stamp = $alz_time ? strtotime( '1970-01-01 ' . $alz_time . ' UTC' ) : false;
						?>
						<li class="mosque-prayer__item">
							<div class="mosque-prayer__card" data-reveal="up"<?php echo $alz_index ? ' data-reveal-delay="' . (int) min( $alz_index * 100, 400 ) . '"' : ''; ?>>
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="mosque-prayer__name"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="mosque-prayer__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
								<?php if ( $alz_stamp ) : ?>
									<p class="mosque-prayer__time">
										<strong><?php esc_html_e( 'Time :', 'alzaytuna' ); ?> <time datetime="<?php echo esc_attr( $alz_time ); ?>"><?php echo esc_html( gmdate( 'g:i A', $alz_stamp ) ); ?></time></strong>
										<?php echo esc_html( (string) $alz_item['note'] ); ?>
									</p>
								<?php endif; ?>
								<?php if ( $alz_item['image'] ) : ?>
									<div class="az-media mosque-prayer__media">
										<?php
										echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
											$alz_item['image'],
											array(
												'alt'   => '',
												'sizes' => '(min-width: 1400px) 20vw, (min-width: 992px) 30vw, 80vw',
											)
										);
										?>
									</div>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'mosque-nav mosque-prayer__nav d-xxl-none',
						'prev'  => __( 'Previous prayer time', 'alzaytuna' ),
						'next'  => __( 'Next prayer time', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
