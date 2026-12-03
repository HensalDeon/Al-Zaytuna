<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'about-hero', 'about-hero-title' );

	get_template_part( 'template-parts/sections/about/vision' );
	get_template_part( 'template-parts/sections/about/origin' );
	get_template_part( 'template-parts/sections/about/cta' );
endwhile;

get_footer();
