<?php
/**
 * Theme supports, menus and front-end clean-up.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Setup;

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function setup(): void {
	load_theme_textdomain( 'alzaytuna', ALZ_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation (header)', 'alzaytuna' ),
			'footer'  => __( 'Footer quick links', 'alzaytuna' ),
		)
	);

	// Page meta descriptions come from the excerpt when no SEO plugin is active (inc/seo.php).
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );

/**
 * Content width for embeds and oEmbeds inside article bodies.
 */
function content_width(): void {
	$GLOBALS['content_width'] = 1100; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\content_width', 0 );

/**
 * Larger cap for srcset: hero and full-bleed images are exported at 2400px.
 *
 * @return int
 */
function max_srcset_width(): int {
	return 2400;
}
add_filter( 'max_srcset_image_width', __NAMESPACE__ . '\\max_srcset_width' );

/**
 * The design ships its own styles; drop the emoji detection script and styles.
 */
function disable_emoji(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', __NAMESPACE__ . '\\disable_emoji' );

/**
 * Body attributes the stylesheets rely on (`[data-page="…"]` scopes page tokens).
 *
 * Printed by header.php on <body>.
 */
function body_data_page(): string {
	return \AlZaytuna\Theme\Templates\context()['page'];
}

/**
 * Adds the `js` class before first paint so reveal animations never flash.
 */
function js_detection(): void {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', __NAMESPACE__ . '\\js_detection', 0 );

/**
 * Theme colour for mobile browser chrome.
 */
function theme_color(): void {
	echo '<meta name="theme-color" content="#18342f">' . "\n";
}
add_action( 'wp_head', __NAMESPACE__ . '\\theme_color', 1 );

/**
 * Default favicon (the emblem) when no Site Icon is set in the Customizer.
 */
function favicon(): void {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" type="image/svg+xml" href="%s">' . "\n",
		esc_url( ALZ_THEME_URI . '/assets/images/common/emblem.svg' )
	);
}
add_action( 'wp_head', __NAMESPACE__ . '\\favicon', 2 );
