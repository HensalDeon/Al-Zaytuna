<?php
/**
 * Field group: Contact page template.
 *
 * Address, phone, email, hours and social profiles come from Site Settings
 * so the footer and every page stay in sync.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Contact field group.
 */
function register_contact_fields(): void {
	$p = 'contact';

	register_group(
		'group_alz_contact',
		__( 'Contact page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'apply',
				__( 'Application Form', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						form( $s, 'form', __( 'Form', 'alzaytuna' ) ),
						text(
							$s,
							'anchor',
							__( 'Anchor', 'alzaytuna' ),
							array(
								'default_value' => 'application-form',
								'instructions'  => __( 'Links to #anchor scroll to this form (e.g. “Book a visit”). Change only together with those links.', 'alzaytuna' ),
							)
						),
					)
				)
			),
			section(
				$p,
				'details',
				__( 'Contact details & map', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text(
						$s,
						'heading',
						__( 'Heading (screen readers only)', 'alzaytuna' ),
						array( 'instructions' => __( 'Details are set in Site Settings → Contact details.', 'alzaytuna' ) )
					),
					text( $s, 'address_label', __( 'Address label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 25 ) ) ),
					text( $s, 'phone_label', __( 'Phone label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 25 ) ) ),
					text( $s, 'email_label', __( 'Email label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 25 ) ) ),
					text( $s, 'hours_label', __( 'Working time label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 25 ) ) ),
				)
			),
			section(
				$p,
				'social',
				__( 'Social links', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text(
						$s,
						'heading',
						__( 'Heading (screen readers only)', 'alzaytuna' ),
						array( 'instructions' => __( 'Profiles are set in Site Settings → Social (“Contact page”).', 'alzaytuna' ) )
					),
				)
			)
		),
		for_template( 'contact' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_contact_fields' );
