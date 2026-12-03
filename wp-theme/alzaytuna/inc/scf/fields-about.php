<?php
/**
 * Field group: About page template.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the About field group.
 */
function register_about_fields(): void {
	$p = 'about';

	register_group(
		'group_alz_about',
		__( 'About page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'vision',
				__( 'Our Vision', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						repeater(
							$s,
							'items',
							__( 'Slides', 'alzaytuna' ),
							static fn( string $r ): array => array(
								image( $r, 'image', __( 'Image', 'alzaytuna' ) ),
								textarea( $r, 'caption', __( 'Caption', 'alzaytuna' ) ),
							),
							array( 'collapsed' => "field_alz_{$s}_items_caption" )
						),
					)
				)
			),
			section(
				$p,
				'origin',
				__( 'Origin Story', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						repeater(
							$s,
							'items',
							__( 'Timeline', 'alzaytuna' ),
							static fn( string $r ): array => array(
								image( $r, 'image', __( 'Image', 'alzaytuna' ) ),
								text( $r, 'year', __( 'Year', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 30 ) ) ),
								text(
									$r,
									'title',
									__( 'Card title', 'alzaytuna' ),
									array(
										'instructions' => __( 'Optional. With a title or text, a card overlays the image.', 'alzaytuna' ),
										'wrapper'      => array( 'width' => 70 ),
									)
								),
								textarea( $r, 'text', __( 'Card text', 'alzaytuna' ) ),
							),
							array(
								'button_label' => __( 'Add milestone', 'alzaytuna' ),
								'collapsed'    => "field_alz_{$s}_items_year",
							)
						),
					)
				)
			),
			section(
				$p,
				'cta',
				__( 'Closing', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s ),
					array(
						image( $s, 'image_start', __( 'Left image', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
						image( $s, 'image_end', __( 'Right image', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
					)
				)
			)
		),
		for_template( 'about' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_about_fields' );
