<?php
/**
 * Article hero (news articles, events).
 *
 * Title and image fall back from the article's own fields to the defaults
 * in Site Settings → News articles, then to the article title / featured
 * image, so an article never renders an empty hero.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz_title = alz_get( 'article_hero_title' );
if ( ! alz_filled( $alz_title ) ) {
	$alz_title = alz_option( 'news_hero_title' );
}
if ( ! alz_filled( $alz_title ) ) {
	$alz_title = get_the_title();
}

$alz_image = (int) alz_get( 'article_hero_image' );
if ( ! $alz_image ) {
	$alz_image = (int) alz_option( 'news_hero_image' );
}
if ( ! $alz_image ) {
	$alz_image = (int) get_post_thumbnail_id();
}

get_template_part(
	'template-parts/components/hero',
	null,
	array(
		'class'    => 'news-details-hero',
		'title_id' => 'news-details-hero-title',
		'eyebrow'  => (string) alz_option( 'news_eyebrow' ),
		'title'    => $alz_title,
		'image'    => $alz_image,
	)
);
