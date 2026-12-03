<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'contact-hero', 'contact-hero-title' );

	get_template_part( 'template-parts/sections/contact/apply' );
	get_template_part( 'template-parts/sections/contact/details' );
	get_template_part( 'template-parts/sections/contact/social' );
endwhile;

get_footer();
