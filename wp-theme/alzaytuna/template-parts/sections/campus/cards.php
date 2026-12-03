<?php
/**
 * Campus: image card slider (Souq shops, Madrassah courses).
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type string $name         Section field name.
 *     @type string $anchor       Section id.
 *     @type string $tone         campus-section modifier (sand|mist|green|white).
 *     @type bool   $narrow       Narrow heading.
 *     @type string $slider_class Extra slider classes.
 *     @type string $card_class   Extra card class.
 *     @type string $prev         Previous button label.
 *     @type string $next         Next button label.
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( $args['name'] );
if ( ! $alz ) {
	return;
}

$alz_items    = alz_rows( $alz );
$alz_title_id = $args['anchor'] . '-title';
?>
<section class="campus-section campus-section--<?php echo esc_attr( $args['tone'] ); ?>" id="<?php echo esc_attr( $args['anchor'] ); ?>" aria-labelledby="<?php echo esc_attr( $alz_title_id ); ?>">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'    => 'campus-head' . ( ! empty( $args['narrow'] ) ? ' campus-head--narrow' : '' ),
				'title_id' => $alz_title_id,
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider campus-slider <?php echo esc_attr( $args['slider_class'] ); ?>" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li>
							<article class="campus-card <?php echo esc_attr( $args['card_class'] ); ?>">
								<?php if ( $alz_item['image'] ) : ?>
									<div class="campus-card__media">
										<?php echo alz_image( $alz_item['image'], array( 'sizes' => '(min-width: 992px) 33vw, 85vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
									</div>
								<?php endif; ?>
								<div class="campus-card__body">
									<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
										<h3 class="campus-card__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
										<p class="az-body"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
									<?php endif; ?>
									<?php echo alz_button( $alz_item['link'], 'btn-az' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
								</div>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'campus-nav',
						'prev'  => $args['prev'],
						'next'  => $args['next'],
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
