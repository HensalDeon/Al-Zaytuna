<?php
/**
 * Template Name: Home
 * Template Post Type: page
 *
 * Assign to the page set as the static front page (Settings → Reading).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero(
		'',
		'home-hero-title',
		array(
			'scroll' => array(
				'label'  => (string) alz_get( 'home_scroll_label' ),
				'target' => alz_section( 'vision' ) ? 'vision' : '',
			),
		)
	);

	get_template_part( 'template-parts/sections/home/vision' );
	get_template_part( 'template-parts/sections/home/mosque' );
	get_template_part(
		'template-parts/sections/home/split',
		null,
		array(
			'name'         => 'souq',
			'class'        => 'az-split--media-end home-souq',
			'icon'         => array( 'icons/icon-souq.svg', 79, 90 ),
			'button_class' => 'btn-az btn-az--light',
			'image_sizes'  => '(min-width: 992px) 50vw, 100vw',
		)
	);
	get_template_part(
		'template-parts/sections/home/split',
		null,
		array(
			'name'         => 'madrassah',
			'class'        => 'az-split--media-start home-madrassah',
			'icon'         => array( 'icons/icon-madrassah.svg', 100, 60 ),
			'button_class' => 'btn-az btn-az--navy',
			'image_sizes'  => '(min-width: 992px) 50vw, 100vw',
		)
	);
	get_template_part( 'template-parts/sections/home/experience' );
	get_template_part( 'template-parts/sections/home/library' );
	get_template_part( 'template-parts/sections/home/news' );
endwhile;

get_footer();
