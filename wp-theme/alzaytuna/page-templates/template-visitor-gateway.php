<?php
/**
 * Template Name: Visitor Gateway
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'visitor-hero', 'visitor-hero-title' );

	get_template_part( 'template-parts/sections/visitor-gateway/plan' );
	get_template_part( 'template-parts/sections/visitor-gateway/map' );
	get_template_part( 'template-parts/sections/visitor-gateway/etiquette' );
	get_template_part( 'template-parts/sections/visitor-gateway/groups' );
	get_template_part( 'template-parts/sections/visitor-gateway/faq' );
endwhile;

get_footer();
