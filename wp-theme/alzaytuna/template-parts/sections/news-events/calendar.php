<?php
/**
 * News & Events: Live Calendar.
 *
 * The current month is rendered here (works without JavaScript); the events
 * payload lets assets/js/pages/news-events.js switch months client-side.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

use AlZaytuna\Theme\Events;

$alz = alz_section( 'calendar' );
if ( ! $alz ) {
	return;
}

$alz_month   = new DateTimeImmutable( 'first day of this month', wp_timezone() );
$alz_payload = Events\calendar_payload();
$alz_items   = Events\month_items( $alz_payload, $alz_month );
$alz_label   = wp_date( 'F Y', $alz_month->getTimestamp() );
$alz_empty   = alz_filled( $alz['empty'] ) ? $alz['empty'] : __( 'No events scheduled this month.', 'alzaytuna' );
$alz_arrow   = sprintf( '<img src="%s" width="10" height="18" alt="">', esc_url( alz_asset( 'images/icons/icon-arrow.svg' ) ) );
/* translators: %s: month and year, e.g. "May 2026". */
$alz_grid_label = __( 'Events in %s', 'alzaytuna' );
?>
<section class="news-events-section news-events-calendar" id="live-calendar" aria-labelledby="news-events-calendar-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'news-events-head',
				'title_class'  => 'az-display news-events-head__title',
				'title_id'     => 'news-events-calendar-title',
				'text_class'   => 'az-body news-events-head__text',
				'button_class' => 'btn-az news-events-head__cta',
			)
		);
		?>

		<div class="az-slider news-events-calendar__slider" data-az-slider data-calendar
			data-calendar-year="<?php echo esc_attr( $alz_month->format( 'Y' ) ); ?>"
			data-calendar-month="<?php echo esc_attr( $alz_month->format( 'n' ) ); ?>"
			data-calendar-empty="<?php echo esc_attr( $alz_empty ); ?>"
			data-calendar-grid-label="<?php echo esc_attr( $alz_grid_label ); ?>"
			data-reveal="up" data-reveal-delay="100">
			<ol class="az-slider__track news-events-track news-events-calendar__grid news-events-animate" data-az-slider-track data-calendar-grid aria-label="<?php echo esc_attr( sprintf( $alz_grid_label, $alz_label ) ); ?>">
				<?php if ( $alz_items ) : ?>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<?php $alz_time = strtotime( $alz_item['date'] . ' 12:00:00' ); ?>
						<li class="news-events-day">
							<a class="news-events-day__link" href="<?php echo esc_url( $alz_item['url'] ); ?>">
								<time class="news-events-day__date" datetime="<?php echo esc_attr( $alz_item['date'] ); ?>"><span data-calendar-day><?php echo esc_html( gmdate( 'd', $alz_time ) ); ?></span> <span data-calendar-month-name><?php echo esc_html( date_i18n( 'M', $alz_time ) ); ?></span></time>
								<span class="news-events-day__text" data-calendar-text><?php echo esc_html( $alz_item['title'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				<?php else : ?>
					<li class="news-events-day news-events-day--empty">
						<p class="news-events-day__link"><span class="news-events-day__text"><?php echo esc_html( $alz_empty ); ?></span></p>
					</li>
				<?php endif; ?>
			</ol>

			<div class="az-slider-nav news-events-nav news-events-nav--glass news-events-calendar__nav">
				<div class="az-slider-nav__track" aria-hidden="true"><span class="az-slider-nav__thumb" data-az-slider-thumb></span></div>
				<div class="news-events-calendar__switch">
					<button class="az-round-btn" type="button" data-direction="prev" data-calendar-prev aria-label="<?php esc_attr_e( 'Previous month', 'alzaytuna' ); ?>"><?php echo $alz_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
					<p class="news-events-calendar__month" data-calendar-label aria-live="polite"><?php echo esc_html( $alz_label ); ?></p>
					<button class="az-round-btn" type="button" data-direction="next" data-calendar-next aria-label="<?php esc_attr_e( 'Next month', 'alzaytuna' ); ?>"><?php echo $alz_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
				</div>
			</div>

			<script type="application/json" data-calendar-events><?php echo wp_json_encode( $alz_payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		</div>
	</div>
</section>
