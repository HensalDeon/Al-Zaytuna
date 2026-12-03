<?php
/**
 * Single news article.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/sections/article/hero' );
	get_template_part( 'template-parts/sections/article/body' );
	get_template_part( 'template-parts/sections/article/related', null, array( 'exclude' => array( get_the_ID() ) ) );
endwhile;

get_footer();
