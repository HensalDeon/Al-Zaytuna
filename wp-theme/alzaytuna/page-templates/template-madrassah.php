<?php
/**
 * Template Name: Madrassah
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'campus-hero', 'madrassah-hero-title' );

	get_template_part(
		'template-parts/sections/campus/cards',
		null,
		array(
			'name'         => 'courses',
			'anchor'       => 'courses',
			'tone'         => 'sand',
			'narrow'       => true,
			'slider_class' => 'campus-slider--peek madrassah-courses__slider',
			'card_class'   => 'madrassah-course',
			'prev'         => __( 'Previous course', 'alzaytuna' ),
			'next'         => __( 'Next course', 'alzaytuna' ),
		)
	);
	get_template_part(
		'template-parts/sections/campus/profiles',
		null,
		array(
			'name'   => 'faculty',
			'anchor' => 'faculty',
			'prev'   => __( 'Previous faculty member', 'alzaytuna' ),
			'next'   => __( 'Next faculty member', 'alzaytuna' ),
		)
	);
	get_template_part( 'template-parts/sections/madrassah/admissions' );
	get_template_part( 'template-parts/sections/campus/gallery' );
	get_template_part( 'template-parts/sections/madrassah/apply' );
endwhile;

get_footer();
