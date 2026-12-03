<?php
/**
 * Template Name: Mosque
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'mosque-hero', 'mosque-hero-title' );

	get_template_part( 'template-parts/sections/mosque/history' );
	get_template_part( 'template-parts/sections/mosque/stories' );
	get_template_part( 'template-parts/sections/mosque/prayer' );
	get_template_part( 'template-parts/sections/mosque/etiquette' );
	get_template_part( 'template-parts/sections/mosque/gallery' );
	get_template_part( 'template-parts/sections/mosque/events' );
endwhile;

get_footer();
