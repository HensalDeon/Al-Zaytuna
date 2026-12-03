<?php
/**
 * Template Name: News & Events
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'news-events-hero', 'news-events-hero-title' );

	get_template_part( 'template-parts/sections/news-events/calendar' );
	get_template_part( 'template-parts/sections/news-events/stories' );
	get_template_part( 'template-parts/sections/news-events/programs' );
endwhile;

get_footer();
