<?php
/**
 * Content types.
 *
 * - Posts are presented as "News" (home slider, News & Stories, article pages).
 * - Events (`alz_event`) feed the Live Calendar and the Mosque "Our Events"
 *   section; Venues (`alz_event_venue`) group them by place.
 *
 * Everything else on the site is page-specific and lives in that page's
 * fields (repeaters), because it has no page of its own.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\PostTypes;

defined( 'ABSPATH' ) || exit;

const EVENT = 'alz_event';
const VENUE = 'alz_event_venue';

/**
 * Register the Event post type and Venue taxonomy.
 */
function register(): void {
	register_post_type(
		EVENT,
		array(
			'labels'        => array(
				'name'                  => __( 'Events', 'alzaytuna' ),
				'singular_name'         => __( 'Event', 'alzaytuna' ),
				'add_new_item'          => __( 'Add new event', 'alzaytuna' ),
				'edit_item'             => __( 'Edit event', 'alzaytuna' ),
				'new_item'              => __( 'New event', 'alzaytuna' ),
				'view_item'             => __( 'View event', 'alzaytuna' ),
				'search_items'          => __( 'Search events', 'alzaytuna' ),
				'not_found'             => __( 'No events found.', 'alzaytuna' ),
				'all_items'             => __( 'All events', 'alzaytuna' ),
				'featured_image'        => __( 'Event image', 'alzaytuna' ),
				'set_featured_image'    => __( 'Set event image', 'alzaytuna' ),
				'remove_featured_image' => __( 'Remove event image', 'alzaytuna' ),
				'use_featured_image'    => __( 'Use as event image', 'alzaytuna' ),
			),
			'public'        => true,
			'has_archive'   => false,
			'menu_position' => 6,
			'menu_icon'     => 'dashicons-calendar-alt',
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'rewrite'       => array(
				'slug'       => _x( 'events', 'event permalink slug', 'alzaytuna' ),
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		VENUE,
		EVENT,
		array(
			'labels'             => array(
				'name'          => __( 'Venues', 'alzaytuna' ),
				'singular_name' => __( 'Venue', 'alzaytuna' ),
				'add_new_item'  => __( 'Add new venue', 'alzaytuna' ),
				'edit_item'     => __( 'Edit venue', 'alzaytuna' ),
				'all_items'     => __( 'All venues', 'alzaytuna' ),
			),
			'hierarchical'       => true,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'rewrite'            => false,
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register' );

/**
 * Present Posts as "News" in the admin.
 *
 * @param object $labels Post type labels.
 * @return object
 */
function news_labels( object $labels ): object {
	$labels->name           = __( 'News', 'alzaytuna' );
	$labels->singular_name  = __( 'News article', 'alzaytuna' );
	$labels->menu_name      = __( 'News', 'alzaytuna' );
	$labels->name_admin_bar = __( 'News article', 'alzaytuna' );
	$labels->add_new_item   = __( 'Add news article', 'alzaytuna' );
	$labels->edit_item      = __( 'Edit news article', 'alzaytuna' );
	$labels->all_items      = __( 'All news', 'alzaytuna' );
	$labels->search_items   = __( 'Search news', 'alzaytuna' );
	$labels->not_found      = __( 'No news found.', 'alzaytuna' );
	return $labels;
}
add_filter( 'post_type_labels_post', __NAMESPACE__ . '\\news_labels' );

/**
 * Events admin list: add and sort by event date.
 *
 * @param array<string,string> $columns Columns.
 * @return array<string,string>
 */
function event_columns( array $columns ): array {
	$date = $columns['date'] ?? null;
	unset( $columns['date'] );
	$columns['event_date'] = __( 'Event date', 'alzaytuna' );
	if ( $date ) {
		$columns['date'] = $date;
	}
	return $columns;
}
add_filter( 'manage_' . EVENT . '_posts_columns', __NAMESPACE__ . '\\event_columns' );

/**
 * Render the event date column.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function event_column( string $column, int $post_id ): void {
	if ( 'event_date' !== $column ) {
		return;
	}
	$date = \AlZaytuna\Theme\Events\date_of( $post_id );
	echo $date ? esc_html( wp_date( get_option( 'date_format' ), $date->getTimestamp() ) ) : '&mdash;';
}
add_action( 'manage_' . EVENT . '_posts_custom_column', __NAMESPACE__ . '\\event_column', 10, 2 );

/**
 * Make the event date column sortable.
 *
 * @param array<string,string> $columns Sortable columns.
 * @return array<string,string>
 */
function event_sortable( array $columns ): array {
	$columns['event_date'] = 'event_date';
	return $columns;
}
add_filter( 'manage_edit-' . EVENT . '_sortable_columns', __NAMESPACE__ . '\\event_sortable' );

/**
 * Sort the admin events list by event date.
 *
 * @param \WP_Query $query Query.
 */
function event_admin_order( \WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() || EVENT !== $query->get( 'post_type' ) ) {
		return;
	}
	// Only when explicitly requested: a meta_key sort drops events with no date yet.
	if ( 'event_date' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', 'event_date' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$query->set( 'orderby', 'meta_value' );
	}
}
add_action( 'pre_get_posts', __NAMESPACE__ . '\\event_admin_order' );

/**
 * Flush rewrite rules once after the theme is switched (registers /events/).
 */
function flush_rewrites(): void {
	register();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', __NAMESPACE__ . '\\flush_rewrites' );
