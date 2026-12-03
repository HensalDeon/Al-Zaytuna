<?php
/**
 * Mosque: Our Events — upcoming events from the chosen venue.
 *
 * Hidden while there are no upcoming events, so the page never shows an
 * empty slider or past events presented as current.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

use AlZaytuna\Theme\Events;

$alz = alz_section( 'events' );
if ( ! $alz ) {
	return;
}

$alz_events = Events\upcoming( max( 1, (int) ( $alz['count'] ? $alz['count'] : 8 ) ), $alz['venue'] ? (int) $alz['venue'] : null );
if ( ! $alz_events ) {
	return;
}
?>
<section class="mosque-events" aria-labelledby="events-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'tag'         => 'header',
				'class'       => 'mosque-head mosque-head--narrow',
				'title_class' => 'az-display mosque-head__title',
				'title_id'    => 'events-title',
				'text_class'  => 'az-body mosque-head__text',
			)
		);
		?>

		<div class="az-slider mosque-events__slider" data-az-slider>
			<ul class="az-slider__track mosque-events__list" data-az-slider-track data-reveal-stagger="100">
				<?php foreach ( $alz_events as $alz_event ) : ?>
					<?php
					$alz_url   = get_permalink( $alz_event );
					$alz_title = get_the_title( $alz_event );
					?>
					<li data-reveal="up">
						<article class="mosque-event">
							<?php if ( has_post_thumbnail( $alz_event ) ) : ?>
								<a class="az-media az-zoom mosque-event__media" href="<?php echo esc_url( $alz_url ); ?>" tabindex="-1" aria-hidden="true">
									<?php
									echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
										$alz_event,
										'full',
										array(
											'alt'      => '',
											'decoding' => 'async',
											'sizes'    => '(min-width: 992px) 25vw, 80vw',
										)
									);
									?>
								</a>
							<?php endif; ?>
							<h3 class="mosque-event__title"><?php echo esc_html( $alz_title ); ?></h3>
							<p class="mosque-event__text"><?php echo esc_html( Events\summary( $alz_event ) ); ?></p>
							<?php
							echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
								array(
									'url'   => $alz_url,
									'title' => __( 'Learn more', 'alzaytuna' ),
								),
								'az-link mosque-event__link',
								array(),
								'<span class="visually-hidden">: ' . esc_html( $alz_title ) . '</span>'
							);
							?>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php
			alz_slider_nav(
				array(
					'class' => 'mosque-nav mosque-nav--ghost mosque-events__nav',
					'prev'  => __( 'Previous event', 'alzaytuna' ),
					'next'  => __( 'Next event', 'alzaytuna' ),
				)
			);
			?>
		</div>
	</div>
</section>
