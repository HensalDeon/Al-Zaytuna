<?php
/**
 * Default page (no designed template), e.g. the privacy policy.
 *
 * Hero from the page's Hero fields (title falls back to the page title),
 * then the block-editor content in the article layout.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	alz_page_hero( 'news-details-hero', 'page-hero-title' );

	// The hero already carries the page title when no custom hero title is set.
	get_template_part( 'template-parts/sections/article/body', null, array( 'show_title' => alz_filled( alz_get( 'hero_title' ) ) ) );
endwhile;

get_footer();
