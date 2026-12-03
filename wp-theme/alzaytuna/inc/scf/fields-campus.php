<?php
/**
 * Field groups: Souq and Madrassah page templates.
 *
 * Both pages are built from the same "campus" components (card sliders,
 * profile sliders, gallery, application form), so their fields share
 * builders here.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Profiles section fields (artisans / faculty).
 *
 * @param string $s Key path.
 * @return array<int, array<string, mixed>>
 */
function campus_profiles( string $s ): array {
	return array_merge(
		head( $s ),
		array(
			repeater(
				$s,
				'items',
				__( 'People', 'alzaytuna' ),
				static fn( string $r ): array => array(
					image( $r, 'image', __( 'Photo', 'alzaytuna' ) ),
					text( $r, 'title', __( 'Name', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
					text( $r, 'role', __( 'Role', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
					textarea( $r, 'text', __( 'Bio', 'alzaytuna' ) ),
					link( $r, 'link', __( 'Link', 'alzaytuna' ) ),
				),
				array( 'button_label' => __( 'Add person', 'alzaytuna' ) )
			),
		)
	);
}

/**
 * Gallery section fields.
 *
 * @param string $s Key path.
 * @return array<int, array<string, mixed>>
 */
function campus_gallery( string $s ): array {
	return array_merge(
		head( $s ),
		array(
			gallery(
				$s,
				'images',
				__( 'Images', 'alzaytuna' ),
				array( 'instructions' => __( 'The mosaic is designed for five images.', 'alzaytuna' ) )
			),
		)
	);
}

/**
 * Application form section fields.
 *
 * @param string $s Key path.
 * @return array<int, array<string, mixed>>
 */
function campus_apply( string $s ): array {
	return array_merge(
		head( $s, false ),
		array( form( $s, 'form', __( 'Form', 'alzaytuna' ) ) )
	);
}

/**
 * Register the Souq and Madrassah field groups.
 */
function register_campus_fields(): void {
	$p = 'souq';

	register_group(
		'group_alz_souq',
		__( 'Souq page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'shops',
				__( 'Shop Directory', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( cards( $s, __( 'Shops', 'alzaytuna' ) ) ) )
			),
			section( $p, 'artisans', __( 'Our Artisans', 'alzaytuna' ), __NAMESPACE__ . '\\campus_profiles' ),
			section( $p, 'gallery', __( 'Gallery', 'alzaytuna' ), __NAMESPACE__ . '\\campus_gallery' ),
			section(
				$p,
				'leasing',
				__( 'Leasing', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( feature_cards( $s, __( 'Leasing options', 'alzaytuna' ), true ) ) )
			),
			section(
				$p,
				'apply',
				__( 'Application Form', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					campus_apply( $s ),
					array(
						toggle(
							$s,
							'show_map',
							__( 'Show the map and addresses', 'alzaytuna' ),
							1,
							array( 'instructions' => __( 'Map location and addresses are set in Site Settings → Contact details.', 'alzaytuna' ) )
						),
					)
				)
			)
		),
		for_template( 'souq' )
	);

	$p = 'madrassah';

	register_group(
		'group_alz_madrassah',
		__( 'Madrassah page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'courses',
				__( 'Courses & Programs', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( cards( $s, __( 'Courses', 'alzaytuna' ) ) ) )
			),
			section( $p, 'faculty', __( 'Our Faculty', 'alzaytuna' ), __NAMESPACE__ . '\\campus_profiles' ),
			section(
				$p,
				'admissions',
				__( 'Admissions', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( image( $s, 'image', __( 'Image', 'alzaytuna' ) ) ) )
			),
			section( $p, 'gallery', __( 'Gallery', 'alzaytuna' ), __NAMESPACE__ . '\\campus_gallery' ),
			section( $p, 'apply', __( 'Application Form', 'alzaytuna' ), __NAMESPACE__ . '\\campus_apply' )
		),
		for_template( 'madrassah' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_campus_fields' );
