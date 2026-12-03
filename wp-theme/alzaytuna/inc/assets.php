<?php
/**
 * Front-end assets.
 *
 * Load order matches the static build: fonts → Bootstrap → Lenis → core →
 * components → animations → WordPress integration → page stylesheet(s).
 * Scripts are deferred and execute in dependency order.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Assets;

use AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

const BOOTSTRAP_VERSION = '5.3.8';
const LENIS_VERSION     = '1.3.26';

/**
 * Subresource-integrity hashes for CDN files, keyed by handle.
 *
 * Update together with the version constants above.
 *
 * @return array<string,string>
 */
function sri(): array {
	return array(
		'bootstrap'    => 'sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB',
		'bootstrap-js' => 'sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI',
		'lenis'        => 'sha384-gvLq/iOMNnPchdosgVym5huSVkKipHCQaqSw2Eg0V52Mzmlf169ZOsXcNc2cNu8x',
		'lenis-js'     => 'sha384-jqpi9VmOdhyLoLURgjCn7EpnG9BbnHW57ibIZoeaIU+erWDH3k8fQQg0xH2ySjnw',
	);
}

/**
 * Version string for a theme file: its mtime, so caches bust on deploy.
 *
 * @param string $relative Path relative to the theme root.
 */
function version( string $relative ): string {
	$path = ALZ_THEME_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : ALZ_THEME_VERSION;
}

/**
 * Register and enqueue a theme stylesheet.
 *
 * @param string   $handle   Handle.
 * @param string   $relative Path relative to the theme root.
 * @param string[] $deps     Dependencies.
 */
function style( string $handle, string $relative, array $deps = array() ): void {
	wp_enqueue_style( $handle, ALZ_THEME_URI . '/' . $relative, $deps, version( $relative ) );
}

/**
 * Register and enqueue a deferred theme script.
 *
 * @param string   $handle   Handle.
 * @param string   $relative Path relative to the theme root.
 * @param string[] $deps     Dependencies.
 */
function script( string $handle, string $relative, array $deps = array() ): void {
	wp_enqueue_script(
		$handle,
		ALZ_THEME_URI . '/' . $relative,
		$deps,
		version( $relative ),
		array(
			'in_footer' => false,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Enqueue everything the current view needs.
 */
function enqueue(): void {
	$context = Templates\context();

	// Vendor (CDN, SRI-pinned — see sri()).
	wp_enqueue_style(
		'alz-fonts',
		'https://fonts.googleapis.com/css2?family=Alyamama:wght@700;900&family=Mona+Sans:wght@400..600&family=Onest:wght@700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URLs must not carry ?ver.
	);
	wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@' . BOOTSTRAP_VERSION . '/dist/css/bootstrap.min.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'lenis', 'https://cdn.jsdelivr.net/npm/lenis@' . LENIS_VERSION . '/dist/lenis.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion

	// Theme.
	style( 'alz-core', 'assets/css/core.css', array( 'bootstrap', 'lenis', 'alz-fonts' ) );
	style( 'alz-components', 'assets/css/components.css', array( 'alz-core' ) );
	style( 'alz-animations', 'assets/css/animations.css', array( 'alz-components' ) );
	style( 'alz-wordpress', 'assets/css/wordpress.css', array( 'alz-animations' ) );

	$previous = 'alz-wordpress';
	foreach ( $context['styles'] as $name ) {
		$handle = "alz-page-{$name}";
		style( $handle, "assets/css/pages/{$name}.css", array( $previous ) );
		$previous = $handle;
	}

	// Scripts.
	wp_enqueue_script(
		'bootstrap-js',
		'https://cdn.jsdelivr.net/npm/bootstrap@' . BOOTSTRAP_VERSION . '/dist/js/bootstrap.bundle.min.js',
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		array(
			'in_footer' => false,
			'strategy'  => 'defer',
		)
	);
	wp_enqueue_script(
		'lenis-js',
		'https://cdn.jsdelivr.net/npm/lenis@' . LENIS_VERSION . '/dist/lenis.min.js',
		array(),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		array(
			'in_footer' => false,
			'strategy'  => 'defer',
		)
	);
	script( 'alz-main', 'assets/js/main.js', array( 'bootstrap-js', 'lenis-js' ) );

	foreach ( $context['scripts'] as $name ) {
		script( "alz-page-{$name}", "assets/js/pages/{$name}.js", array( 'alz-main' ) );
	}

	// Classic-theme block styles are not used by the designed templates.
	if ( ! is_singular( array( 'post', 'alz_event', 'page' ) ) || Templates\current_id() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue' );

/**
 * Add integrity + crossorigin to SRI-pinned stylesheets.
 *
 * @param string $tag    Link tag.
 * @param string $handle Handle.
 */
function style_integrity( string $tag, string $handle ): string {
	$hashes = sri();
	if ( isset( $hashes[ $handle ] ) ) {
		$tag = str_replace(
			' href=',
			sprintf( ' integrity="%s" crossorigin="anonymous" href=', esc_attr( $hashes[ $handle ] ) ),
			$tag
		);
	}
	return $tag;
}
add_filter( 'style_loader_tag', __NAMESPACE__ . '\\style_integrity', 10, 2 );

/**
 * Add integrity + crossorigin to SRI-pinned scripts.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 */
function script_integrity( string $tag, string $handle ): string {
	$hashes = sri();
	if ( isset( $hashes[ $handle ] ) ) {
		$tag = str_replace(
			' src=',
			sprintf( ' integrity="%s" crossorigin="anonymous" src=', esc_attr( $hashes[ $handle ] ) ),
			$tag
		);
	}
	return $tag;
}
add_filter( 'script_loader_tag', __NAMESPACE__ . '\\script_integrity', 10, 2 );

/**
 * Preconnect to the font and CDN origins.
 *
 * @param array<int, string|array<string,string>> $urls          Hints.
 * @param string                                  $relation_type Relation.
 * @return array<int, string|array<string,string>>
 */
function resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://cdn.jsdelivr.net',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', __NAMESPACE__ . '\\resource_hints', 10, 2 );
