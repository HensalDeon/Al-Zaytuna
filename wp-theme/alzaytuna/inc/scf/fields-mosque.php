<?php
/**
 * Field group: Mosque page template.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

use AlZaytuna\Theme\PostTypes;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Mosque field group.
 */
function register_mosque_fields(): void {
	$p = 'mosque';

	register_group(
		'group_alz_mosque',
		__( 'Mosque page', 'alzaytuna' ),
		array_merge(
			section( $p, 'history', __( 'Our History', 'alzaytuna' ), static fn( string $s ): array => head( $s, false ) ),
			section(
				$p,
				'stories',
				__( 'Origin stories', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text(
						$s,
						'heading',
						__( 'Heading (screen readers only)', 'alzaytuna' ),
						array( 'instructions' => __( 'Not shown on the page; announces the slider to screen-reader users.', 'alzaytuna' ) )
					),
					cards( $s, __( 'Stories', 'alzaytuna' ), array( 'link' => false ) ),
				)
			),
			section(
				$p,
				'prayer',
				__( 'Prayer Times', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						repeater(
							$s,
							'items',
							__( 'Times', 'alzaytuna' ),
							static fn( string $r ): array => array(
								text( $r, 'title', __( 'Name', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 40 ) ) ),
								field(
									$r,
									'time',
									'time_picker',
									__( 'Time', 'alzaytuna' ),
									array(
										'display_format' => 'g:i a',
										'return_format'  => 'H:i',
										'wrapper'        => array( 'width' => 30 ),
									)
								),
								text(
									$r,
									'note',
									__( 'After the time', 'alzaytuna' ),
									array(
										'placeholder' => 'GST',
										'wrapper'     => array( 'width' => 30 ),
									)
								),
								textarea( $r, 'text', __( 'Text', 'alzaytuna' ) ),
								image( $r, 'image', __( 'Image', 'alzaytuna' ) ),
							)
						),
					)
				)
			),
			section(
				$p,
				'etiquette',
				__( 'Visitor Etiquette', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array( feature_cards( $s, __( 'Guidelines', 'alzaytuna' ) ) )
				)
			),
			section(
				$p,
				'gallery',
				__( 'Gallery', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array( gallery( $s, 'images', __( 'Images', 'alzaytuna' ) ) )
				)
			),
			section(
				$p,
				'events',
				__( 'Our Events', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						field(
							$s,
							'venue',
							'taxonomy',
							__( 'Venue', 'alzaytuna' ),
							array(
								'taxonomy'      => PostTypes\VENUE,
								'field_type'    => 'select',
								'return_format' => 'id',
								'allow_null'    => 1,
								'add_term'      => 0,
								'save_terms'    => 0,
								'load_terms'    => 0,
								'instructions'  => __( 'Upcoming events from this venue (Events in the admin menu). Empty shows all venues. The section hides itself while there are no upcoming events.', 'alzaytuna' ),
								'wrapper'       => array( 'width' => 50 ),
							)
						),
						field(
							$s,
							'count',
							'number',
							__( 'Number of events', 'alzaytuna' ),
							array(
								'default_value' => 8,
								'min'           => 1,
								'max'           => 24,
								'wrapper'       => array( 'width' => 50 ),
							)
						),
					)
				)
			)
		),
		for_template( 'mosque' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_mosque_fields' );
