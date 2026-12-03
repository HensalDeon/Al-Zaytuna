<?php
/**
 * Field group: Home page template.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Feature split section fields (The Souq / The Madrassah).
 *
 * @param string $p Key path.
 * @return array<int, array<string, mixed>>
 */
function home_split_fields( string $p ): array {
	return array(
		icon( $p, 'icon', __( 'Icon', 'alzaytuna' ) ),
		text( $p, 'eyebrow', __( 'Label above the heading', 'alzaytuna' ) ),
		text( $p, 'heading', __( 'Heading', 'alzaytuna' ) ),
		textarea( $p, 'text', __( 'Text', 'alzaytuna' ) ),
		link( $p, 'button', __( 'Button', 'alzaytuna' ) ),
		image( $p, 'image', __( 'Image', 'alzaytuna' ) ),
	);
}

/**
 * Register the Home field group.
 */
function register_home_fields(): void {
	$p = 'home';

	register_group(
		'group_alz_home',
		__( 'Home page', 'alzaytuna' ),
		array_merge(
			array(
				tab( $p, __( 'Hero', 'alzaytuna' ) ),
				text(
					$p,
					'home_scroll_label',
					__( 'Scroll prompt', 'alzaytuna' ),
					array( 'instructions' => __( 'Text beside the scroll icon at the bottom of the hero. Leave empty to hide it.', 'alzaytuna' ) )
				),
			),
			section(
				$p,
				'vision',
				__( 'Vision', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text( $s, 'eyebrow', __( 'Label above the heading', 'alzaytuna' ) ),
					textarea( $s, 'heading', __( 'Heading', 'alzaytuna' ), array( 'new_lines' => '' ) ),
					link( $s, 'button', __( 'Button', 'alzaytuna' ) ),
					image( $s, 'image', __( 'Image', 'alzaytuna' ) ),
				)
			),
			section(
				$p,
				'mosque',
				__( 'Mosque', 'alzaytuna' ),
				static fn( string $s ): array => array(
					icon( $s, 'icon', __( 'Icon', 'alzaytuna' ) ),
					text( $s, 'eyebrow', __( 'Label above the heading', 'alzaytuna' ) ),
					text( $s, 'heading', __( 'Heading', 'alzaytuna' ) ),
					textarea(
						$s,
						'text',
						__( 'Text', 'alzaytuna' ),
						array( 'instructions' => __( 'Wrap Arabic words as <span lang="ar">…</span> for the Arabic typeface.', 'alzaytuna' ) )
					),
					gallery( $s, 'slides', __( 'Slideshow images', 'alzaytuna' ) ),
					lines( $s, 'caption', __( 'Slideshow caption', 'alzaytuna' ) ),
				)
			),
			section( $p, 'souq', __( 'Souq', 'alzaytuna' ), __NAMESPACE__ . '\\home_split_fields' ),
			section( $p, 'madrassah', __( 'Madrassah', 'alzaytuna' ), __NAMESPACE__ . '\\home_split_fields' ),
			section(
				$p,
				'experience',
				__( 'Experience', 'alzaytuna' ),
				static fn( string $s ): array => array(
					lines( $s, 'heading', __( 'Heading', 'alzaytuna' ), __( 'A new line breaks only on mobile.', 'alzaytuna' ) ),
					image( $s, 'background', __( 'Background image', 'alzaytuna' ) ),
					image( $s, 'image', __( 'Foreground image', 'alzaytuna' ) ),
					link( $s, 'button', __( 'Button', 'alzaytuna' ) ),
				)
			),
			section(
				$p,
				'library',
				__( 'Digital Library', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text( $s, 'eyebrow', __( 'Label above the heading', 'alzaytuna' ) ),
					text( $s, 'heading', __( 'Heading', 'alzaytuna' ) ),
					textarea( $s, 'text', __( 'Text', 'alzaytuna' ) ),
					link( $s, 'button', __( 'Button', 'alzaytuna' ) ),
					repeater(
						$s,
						'items',
						__( 'Cards', 'alzaytuna' ),
						static fn( string $r ): array => array(
							image( $r, 'image', __( 'Image', 'alzaytuna' ) ),
							textarea( $r, 'text', __( 'Text', 'alzaytuna' ) ),
							link( $r, 'link', __( 'Link', 'alzaytuna' ) ),
						),
						array(
							'max'       => 3,
							'collapsed' => "field_alz_{$s}_items_text",
						)
					),
				)
			),
			section(
				$p,
				'news',
				__( 'News & Events', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text(
						$s,
						'heading',
						__( 'Heading', 'alzaytuna' ),
						array( 'instructions' => __( 'Shows the three latest news articles (sticky posts first).', 'alzaytuna' ) )
					),
				)
			)
		),
		for_template( 'home' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_home_fields' );
