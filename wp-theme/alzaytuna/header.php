<?php
/**
 * Document head and site header. Opens <main>, closed in footer.php.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( \AlZaytuna\Theme\Setup\body_data_page() ); ?>">
<?php wp_body_open(); ?>
<a class="az-skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'alzaytuna' ); ?></a>

<?php get_template_part( 'template-parts/header/site-header' ); ?>

<main id="main">
