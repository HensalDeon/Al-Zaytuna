<?php
/**
 * Field group: Library page template.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Library field group.
 */
function register_library_fields(): void {
	$p = 'library';

	register_group(
		'group_alz_library',
		__( 'Library page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'browse',
				__( 'Browse Library', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( cards( $s, __( 'Collections', 'alzaytuna' ) ) ) )
			),
			section(
				$p,
				'pdfs',
				__( 'PDF Downloads', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s ),
					array(
						repeater(
							$s,
							'items',
							__( 'Books', 'alzaytuna' ),
							static fn( string $r ): array => array(
								image( $r, 'image', __( 'Cover image', 'alzaytuna' ) ),
								text( $r, 'title', __( 'Title', 'alzaytuna' ) ),
								textarea( $r, 'text', __( 'Description', 'alzaytuna' ) ),
								field(
									$r,
									'file',
									'file',
									__( 'PDF file', 'alzaytuna' ),
									array(
										'return_format' => 'url',
										'mime_types'    => 'pdf',
										'library'       => 'all',
										'instructions'  => __( 'The Download button shows once a file is attached.', 'alzaytuna' ),
									)
								),
							),
							array( 'button_label' => __( 'Add book', 'alzaytuna' ) )
						),
					)
				)
			),
			section(
				$p,
				'lectures',
				__( 'Audio Lectures', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						repeater(
							$s,
							'items',
							__( 'Lectures', 'alzaytuna' ),
							static fn( string $r ): array => array(
								image( $r, 'image', __( 'Cover image', 'alzaytuna' ) ),
								text( $r, 'title', __( 'Title', 'alzaytuna' ) ),
								textarea( $r, 'text', __( 'Description', 'alzaytuna' ) ),
								field(
									$r,
									'audio',
									'file',
									__( 'Audio file', 'alzaytuna' ),
									array(
										'return_format' => 'url',
										'mime_types'    => 'mp3,m4a,ogg,wav',
										'library'       => 'all',
										'wrapper'       => array( 'width' => 50 ),
									)
								),
								field(
									$r,
									'url',
									'url',
									__( '…or external link', 'alzaytuna' ),
									array(
										'instructions' => __( 'SoundCloud, YouTube, etc. Used when no audio file is attached.', 'alzaytuna' ),
										'wrapper'      => array( 'width' => 50 ),
									)
								),
							),
							array( 'button_label' => __( 'Add lecture', 'alzaytuna' ) )
						),
					)
				)
			)
		),
		for_template( 'library' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_library_fields' );
