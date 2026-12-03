<?php
/**
 * Editing experience.
 *
 * Designed pages are built entirely from fields, so their edit screen shows
 * the fields only: no block editor and no content box an editor could fill
 * in expecting it to appear on the page. News articles, events and plain
 * pages (e.g. the privacy policy) keep the block editor for their body.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Editor;

use AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Whether a page uses one of the designed templates.
 *
 * @param int $post_id Post ID.
 */
function is_designed_page( int $post_id ): bool {
	$slug = get_page_template_slug( $post_id );
	if ( ! $slug ) {
		return false;
	}
	foreach ( Templates\all() as $template ) {
		if ( $template['file'] === $slug ) {
			return true;
		}
	}
	return false;
}

/**
 * Classic edit screen for designed pages (SCF fields read better there).
 *
 * @param bool     $use_block_editor Whether to use the block editor.
 * @param \WP_Post $post             Post.
 */
function use_block_editor( bool $use_block_editor, \WP_Post $post ): bool {
	if ( 'page' === $post->post_type && is_designed_page( $post->ID ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', __NAMESPACE__ . '\\use_block_editor', 10, 2 );

/**
 * Remove the content editor box on designed pages.
 */
function remove_content_editor(): void {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check.
	if ( $post_id && 'page' === get_post_type( $post_id ) && is_designed_page( $post_id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'load-post.php', __NAMESPACE__ . '\\remove_content_editor' );

/**
 * Label designed pages in the Pages list ("— Home template").
 *
 * @param string[] $states Post states.
 * @param \WP_Post $post   Post.
 * @return string[]
 */
function post_states( array $states, \WP_Post $post ): array {
	if ( 'page' !== $post->post_type ) {
		return $states;
	}
	$slug = get_page_template_slug( $post );
	foreach ( Templates\all() as $template ) {
		if ( $template['file'] === $slug ) {
			$states['alz_template'] = __( 'Designed page', 'alzaytuna' );
			break;
		}
	}
	return $states;
}
add_filter( 'display_post_states', __NAMESPACE__ . '\\post_states', 10, 2 );
