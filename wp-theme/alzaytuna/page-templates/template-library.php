<?php
/**
 * Template Name: Library
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'library-hero', 'library-hero-title' );

	get_template_part( 'template-parts/sections/library/browse' );
	get_template_part( 'template-parts/sections/library/pdfs' );
	get_template_part( 'template-parts/sections/library/lectures' );
endwhile;

get_footer();
