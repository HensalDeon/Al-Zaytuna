<?php
/**
 * Minimal SEO meta, only when no SEO plugin is active.
 *
 * Yoast, Rank Math, SEOPress and AIOSEO all print their own description and
 * Open Graph tags; this fills the gap on a bare install so pages keep the
 * descriptions the static build had (stored as page excerpts).
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SEO;

defined( 'ABSPATH' ) || exit;

/**
 * Whether a known SEO plugin handles meta tags.
 */
function plugin_active(): bool {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' );
}

/**
 * Description for the current view.
 */
function description(): string {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof \WP_Post && has_excerpt( $post ) ) {
			return wp_strip_all_tags( $post->post_excerpt );
		}
		if ( $post instanceof \WP_Post && 'page' !== $post->post_type ) {
			return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
		}
	}
	return (string) get_bloginfo( 'description' );
}

/**
 * Share image for the current view: featured image, then hero image.
 */
function image(): string {
	if ( ! is_singular() ) {
		return '';
	}
	$post_id = get_queried_object_id();
	$id      = get_post_thumbnail_id( $post_id );
	if ( ! $id ) {
		$id = (int) alz_get( 'hero_image', $post_id );
	}
	if ( ! $id ) {
		$id = (int) alz_get( 'article_hero_image', $post_id );
	}
	$src = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
	return $src ? $src : '';
}

/**
 * Print description and Open Graph tags.
 */
function print_meta(): void {
	if ( plugin_active() ) {
		return;
	}

	$description = description();
	$image       = image();
	$title       = wp_get_document_title();

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( is_singular() ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( (string) get_permalink() ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\\print_meta', 5 );
