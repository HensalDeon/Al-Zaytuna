<?php
/**
 * Field group: Visitor Gateway page template.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Visitor Gateway field group.
 */
function register_visitor_gateway_fields(): void {
	$p = 'visitor';

	register_group(
		'group_alz_visitor_gateway',
		__( 'Visitor Gateway page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'plan',
				__( 'Plan your visit', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( cards( $s, __( 'Highlights', 'alzaytuna' ), array( 'link' => false ) ) ) )
			),
			section(
				$p,
				'map',
				__( 'Map', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text(
						$s,
						'heading',
						__( 'Heading (screen readers only)', 'alzaytuna' ),
						array( 'instructions' => __( 'Map location and addresses are set in Site Settings → Contact details.', 'alzaytuna' ) )
					),
				)
			),
			section(
				$p,
				'etiquette',
				__( 'Visitor Etiquette', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s, false ), array( feature_cards( $s, __( 'Guidelines', 'alzaytuna' ) ) ) )
			),
			section(
				$p,
				'groups',
				__( 'Schools & Groups', 'alzaytuna' ),
				static fn( string $s ): array => array_merge( head( $s ), array( cards( $s, __( 'Programmes', 'alzaytuna' ) ) ) )
			),
			section(
				$p,
				'faq',
				__( 'FAQs', 'alzaytuna' ),
				static fn( string $s ): array => array(
					text( $s, 'heading', __( 'Heading', 'alzaytuna' ) ),
					repeater(
						$s,
						'items',
						__( 'Questions', 'alzaytuna' ),
						static fn( string $r ): array => array(
							text( $r, 'question', __( 'Question', 'alzaytuna' ) ),
							textarea( $r, 'answer', __( 'Answer', 'alzaytuna' ), array( 'rows' => 4 ) ),
						),
						array(
							'button_label' => __( 'Add question', 'alzaytuna' ),
							'collapsed'    => "field_alz_{$s}_items_question",
						)
					),
				)
			)
		),
		for_template( 'visitor-gateway' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_visitor_gateway_fields' );
