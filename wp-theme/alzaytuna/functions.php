<?php
/**
 * Theme bootstrap.
 *
 * Keep this file thin: it defines constants and loads modules from /inc.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

define( 'ALZ_THEME_VERSION', '1.0.0' );
define( 'ALZ_THEME_DIR', get_template_directory() );
define( 'ALZ_THEME_URI', get_template_directory_uri() );

$alz_modules = array(
	// Core.
	'inc/setup.php',
	'inc/templates.php',
	'inc/assets.php',
	'inc/icons.php',
	'inc/template-tags.php',
	'inc/navigation.php',
	'inc/post-types.php',
	'inc/events.php',
	'inc/editor.php',
	'inc/seo.php',

	// Integrations.
	'inc/integrations/contact-form-7.php',

	// Secure Custom Fields: helpers, then field groups.
	'inc/scf/bootstrap.php',
	'inc/scf/fields-site-settings.php',
	'inc/scf/fields-hero.php',
	'inc/scf/fields-articles.php',
	'inc/scf/fields-home.php',
	'inc/scf/fields-about.php',
	'inc/scf/fields-mosque.php',
	'inc/scf/fields-campus.php',
	'inc/scf/fields-library.php',
	'inc/scf/fields-news-events.php',
	'inc/scf/fields-visitor-gateway.php',
	'inc/scf/fields-contact.php',

	// Starter content (admin only, but WP-CLI needs it too).
	'inc/setup/class-seeder.php',
	'inc/setup/admin.php',
);

foreach ( $alz_modules as $alz_module ) {
	require_once ALZ_THEME_DIR . '/' . $alz_module;
}

unset( $alz_modules, $alz_module );
