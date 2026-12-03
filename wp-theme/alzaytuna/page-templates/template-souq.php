<?php
/**
 * Template Name: Souq
 * Template Post Type: page
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'campus-hero', 'souq-hero-title' );

	get_template_part(
		'template-parts/sections/campus/cards',
		null,
		array(
			'name'         => 'shops',
			'anchor'       => 'shops',
			'tone'         => 'sand',
			'narrow'       => true,
			'slider_class' => 'souq-shops__slider',
			'card_class'   => 'souq-shop',
			'prev'         => __( 'Previous shop', 'alzaytuna' ),
			'next'         => __( 'Next shop', 'alzaytuna' ),
		)
	);
	get_template_part(
		'template-parts/sections/campus/profiles',
		null,
		array(
			'name'   => 'artisans',
			'anchor' => 'artisans',
			'prev'   => __( 'Previous artisan', 'alzaytuna' ),
			'next'   => __( 'Next artisan', 'alzaytuna' ),
		)
	);
	get_template_part( 'template-parts/sections/campus/gallery' );
	get_template_part( 'template-parts/sections/souq/leasing' );
	get_template_part( 'template-parts/sections/souq/apply' );
endwhile;

get_footer();
