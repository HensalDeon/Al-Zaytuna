<?php
/**
 * Field group: Page hero (every page).
 *
 * The full-height hero that opens every page. Empty title falls back to the
 * page title, so a new page always has a hero.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Page hero field group.
 */
function register_hero_fields(): void {
	$p = 'hero';

	register_group(
		'group_alz_hero',
		__( 'Hero', 'alzaytuna' ),
		array(
			text( $p, 'hero_eyebrow', __( 'Label above the title', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 40 ) ) ),
			lines( $p, 'hero_title', __( 'Title', 'alzaytuna' ), __( 'Leave empty to use the page title. Press Enter to start a new line.', 'alzaytuna' ) ),
			image( $p, 'hero_image', __( 'Background image', 'alzaytuna' ) ),
		),
		array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'page',
				),
			),
		),
		array(
			'position'       => 'acf_after_title',
			'menu_order'     => 0,
			'hide_on_screen' => array(),
		)
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_hero_fields' );
