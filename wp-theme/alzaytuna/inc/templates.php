<?php
/**
 * Page template registry.
 *
 * One source of truth for every designed page: its template file, the
 * `data-page` scope its stylesheet expects, and the page-level CSS/JS it
 * needs. Field groups, assets and the starter-content seeder all read it.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Designed page templates, keyed by template id.
 *
 * - file:    path relative to the theme root (the `_wp_page_template` value).
 * - page:    value printed in <body data-page="…">.
 * - styles:  files in assets/css/pages/ (without extension), in order.
 * - scripts: files in assets/js/pages/ (without extension).
 *
 * @return array<string, array{file:string, page:string, styles:string[], scripts:string[]}>
 */
function all(): array {
	return array(
		'home'            => array(
			'file'    => 'page-templates/template-home.php',
			'page'    => 'home',
			'styles'  => array( 'home' ),
			'scripts' => array(),
		),
		'about'           => array(
			'file'    => 'page-templates/template-about.php',
			'page'    => 'about',
			'styles'  => array( 'about' ),
			'scripts' => array(),
		),
		'mosque'          => array(
			'file'    => 'page-templates/template-mosque.php',
			'page'    => 'mosque',
			'styles'  => array( 'mosque' ),
			'scripts' => array( 'mosque' ),
		),
		'souq'            => array(
			'file'    => 'page-templates/template-souq.php',
			'page'    => 'souq',
			'styles'  => array( 'campus', 'souq' ),
			'scripts' => array(),
		),
		'madrassah'       => array(
			'file'    => 'page-templates/template-madrassah.php',
			'page'    => 'madrassah',
			'styles'  => array( 'campus', 'madrassah' ),
			'scripts' => array(),
		),
		'library'         => array(
			'file'    => 'page-templates/template-library.php',
			'page'    => 'library',
			'styles'  => array( 'library' ),
			'scripts' => array(),
		),
		'news-events'     => array(
			'file'    => 'page-templates/template-news-events.php',
			'page'    => 'news',
			'styles'  => array( 'news-events' ),
			'scripts' => array( 'news-events' ),
		),
		'visitor-gateway' => array(
			'file'    => 'page-templates/template-visitor-gateway.php',
			'page'    => 'visitor-gateway',
			'styles'  => array( 'visit-contact', 'visitor-gateway' ),
			'scripts' => array(),
		),
		'contact'         => array(
			'file'    => 'page-templates/template-contact.php',
			'page'    => 'contact',
			'styles'  => array( 'visit-contact', 'contact' ),
			'scripts' => array(),
		),
	);
}

/**
 * Template file for an id.
 *
 * @param string $id Template id (key of all()).
 */
function file( string $id ): string {
	return all()[ $id ]['file'] ?? '';
}

/**
 * Template id of the page being rendered, or null.
 */
function current_id(): ?string {
	if ( ! is_page() ) {
		return null;
	}

	$slug = get_page_template_slug( get_queried_object_id() );
	foreach ( all() as $id => $template ) {
		if ( $template['file'] === $slug ) {
			return $id;
		}
	}

	return null;
}

/**
 * Rendering context for the current request: data-page scope and assets.
 *
 * Articles (news posts, events) and plain pages share the article layout.
 *
 * @return array{page:string, styles:string[], scripts:string[]}
 */
function context(): array {
	$id = current_id();
	if ( $id ) {
		$template = all()[ $id ];
		return array(
			'page'    => $template['page'],
			'styles'  => $template['styles'],
			'scripts' => $template['scripts'],
		);
	}

	return array(
		'page'    => is_singular( array( 'post', 'alz_event' ) ) ? 'news-details' : 'page',
		'styles'  => array( 'news-details' ),
		'scripts' => array(),
	);
}

/**
 * Published page that uses a template (first by menu order), or null.
 *
 * Used for in-theme links such as "Plan your visit" fallbacks. Cached per
 * request.
 *
 * @param string $id Template id.
 */
function page_id( string $id ): ?int {
	static $cache = array();

	if ( array_key_exists( $id, $cache ) ) {
		return $cache[ $id ];
	}

	$pages = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'orderby'                => 'menu_order ID',
			'order'                  => 'ASC',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_wp_page_template',
					'value' => file( $id ),
				),
			),
		)
	);

	$cache[ $id ] = $pages ? (int) $pages[0] : null;

	return $cache[ $id ];
}

/**
 * Permalink of the page using a template, or '' when there is none.
 *
 * @param string $id Template id.
 */
function url( string $id ): string {
	$page = page_id( $id );
	return $page ? (string) get_permalink( $page ) : '';
}
