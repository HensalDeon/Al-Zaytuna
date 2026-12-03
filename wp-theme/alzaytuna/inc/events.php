<?php
/**
 * Event queries and calendar data.
 *
 * The event date is an SCF date picker (`event_date`), stored as Ymd, which
 * sorts and compares correctly as a string.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Events;

use AlZaytuna\Theme\PostTypes;

defined( 'ABSPATH' ) || exit;

const META = 'event_date';

/**
 * Event date in the site timezone, or null when unset/invalid.
 *
 * @param int|\WP_Post $post Event.
 */
function date_of( $post ): ?\DateTimeImmutable {
	$raw = (string) get_post_meta( is_object( $post ) ? $post->ID : (int) $post, META, true );
	if ( ! preg_match( '/^\d{8}$/', $raw ) ) {
		return null;
	}

	$date = \DateTimeImmutable::createFromFormat( '!Ymd', $raw, wp_timezone() );
	return $date ? $date : null;
}

/**
 * Published events in a date range (inclusive), soonest first.
 *
 * @param \DateTimeInterface $from  Start date.
 * @param \DateTimeInterface $to    End date.
 * @param int|null           $venue Optional venue term ID.
 * @param int                $limit Max events (-1 for all).
 * @return \WP_Post[]
 */
function between( \DateTimeInterface $from, \DateTimeInterface $to, ?int $venue = null, int $limit = -1 ): array {
	$args = array(
		'post_type'      => PostTypes\EVENT,
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'no_found_rows'  => true,
		'meta_key'       => META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => array(
			'meta_value' => 'ASC',
			'title'      => 'ASC',
		),
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'     => META,
				'value'   => array( $from->format( 'Ymd' ), $to->format( 'Ymd' ) ),
				'compare' => 'BETWEEN',
				'type'    => 'CHAR',
			),
		),
	);

	if ( $venue ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => PostTypes\VENUE,
				'terms'    => $venue,
			),
		);
	}

	return get_posts( $args );
}

/**
 * Upcoming events (today onwards), soonest first.
 *
 * @param int      $limit Max events.
 * @param int|null $venue Optional venue term ID.
 * @return \WP_Post[]
 */
function upcoming( int $limit, ?int $venue = null ): array {
	$today = new \DateTimeImmutable( 'today', wp_timezone() );
	return between( $today, $today->modify( '+5 years' ), $venue, $limit );
}

/**
 * Calendar payload for the Live Calendar: events from six months back to a
 * year ahead, as plain data for assets/js/pages/news-events.js.
 *
 * @return array<int, array{date:string, title:string, url:string}>
 */
function calendar_payload(): array {
	$today = new \DateTimeImmutable( 'first day of this month', wp_timezone() );
	$items = array();

	foreach ( between( $today->modify( '-6 months' ), $today->modify( '+12 months last day of this month' ) ) as $event ) {
		$date = date_of( $event );
		if ( ! $date ) {
			continue;
		}
		$items[] = array(
			'date'  => $date->format( 'Y-m-d' ),
			'title' => html_entity_decode( get_the_title( $event ), ENT_QUOTES, 'UTF-8' ),
			'url'   => (string) get_permalink( $event ),
		);
	}

	return $items;
}

/**
 * Events of one month from a payload (server-side first render).
 *
 * @param array<int, array{date:string, title:string, url:string}> $payload Payload.
 * @param \DateTimeInterface                                       $month   Any day in the month.
 * @return array<int, array{date:string, title:string, url:string}>
 */
function month_items( array $payload, \DateTimeInterface $month ): array {
	$prefix = $month->format( 'Y-m-' );
	return array_values(
		array_filter( $payload, static fn( array $item ): bool => str_starts_with( $item['date'], $prefix ) )
	);
}

/**
 * Card text for an event: its summary field, else the excerpt.
 *
 * @param \WP_Post $event Event.
 * @param int      $words Max words for the excerpt fallback.
 */
function summary( \WP_Post $event, int $words = 18 ): string {
	$summary = (string) get_post_meta( $event->ID, 'event_summary', true );
	return '' !== trim( $summary ) ? $summary : alz_card_text( $event, $words );
}
