<?php
/**
 * Field groups: News articles and Events.
 *
 * Article body, title, excerpt and featured image are core fields; these add
 * the optional hero overrides and the event's date.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

use AlZaytuna\Theme\PostTypes;

defined( 'ABSPATH' ) || exit;

/**
 * Register the article and event field groups.
 */
function register_article_fields(): void {
	$p = 'article';

	register_group(
		'group_alz_article',
		__( 'Article hero', 'alzaytuna' ),
		array(
			lines( $p, 'article_hero_title', __( 'Hero title', 'alzaytuna' ), __( 'Optional. Defaults to Site Settings → News articles.', 'alzaytuna' ) ),
			image( $p, 'article_hero_image', __( 'Hero image', 'alzaytuna' ), array( 'instructions' => __( 'Optional. Defaults to Site Settings → News articles.', 'alzaytuna' ) ) ),
		),
		array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'post',
				),
			),
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => PostTypes\EVENT,
				),
			),
		),
		array(
			'position'       => 'side',
			'hide_on_screen' => array(),
		)
	);

	$p = 'event';

	register_group(
		'group_alz_event',
		__( 'Event details', 'alzaytuna' ),
		array(
			field(
				$p,
				'event_date',
				'date_picker',
				__( 'Date', 'alzaytuna' ),
				array(
					'required'       => 1,
					'display_format' => 'd/m/Y',
					'return_format'  => 'Ymd',
					'first_day'      => 1,
					'wrapper'        => array( 'width' => 50 ),
				)
			),
			text(
				$p,
				'event_time',
				__( 'Time', 'alzaytuna' ),
				array(
					'placeholder' => '7:00 PM',
					'wrapper'     => array( 'width' => 50 ),
				)
			),
			textarea(
				$p,
				'event_summary',
				__( 'Card text', 'alzaytuna' ),
				array(
					'new_lines'    => '',
					'instructions' => __( 'Short text on event cards. Defaults to the excerpt.', 'alzaytuna' ),
				)
			),
		),
		array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => PostTypes\EVENT,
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
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_article_fields' );
