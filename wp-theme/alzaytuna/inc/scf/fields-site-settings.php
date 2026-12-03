<?php
/**
 * Field group: Site Settings (options page).
 *
 * Global content shared across pages: header, footer, contact details,
 * locations/map, social profiles and news article defaults.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

use AlZaytuna\Theme\Icons;

defined( 'ABSPATH' ) || exit;

/**
 * Register the Site Settings field group.
 */
function register_site_settings_fields(): void {
	$p = 'settings';

	register_group(
		'group_alz_site_settings',
		__( 'Site Settings', 'alzaytuna' ),
		array(
			// Header.
			tab( $p, __( 'Header', 'alzaytuna' ) ),
			image(
				$p,
				'header_logo',
				__( 'Logo (desktop)', 'alzaytuna' ),
				array(
					'mime_types'   => 'png,webp,svg',
					'instructions' => __( 'Optional. Leave empty to use the AlZaytuna logo.', 'alzaytuna' ),
					'wrapper'      => array( 'width' => 50 ),
				)
			),
			image(
				$p,
				'header_logo_mobile',
				__( 'Logo (mobile)', 'alzaytuna' ),
				array(
					'mime_types'   => 'png,webp,svg',
					'instructions' => __( 'Optional. Light version shown on small screens.', 'alzaytuna' ),
					'wrapper'      => array( 'width' => 50 ),
				)
			),
			link(
				$p,
				'header_language_link',
				__( 'Language switch button (Arabic)', 'alzaytuna' ),
				array(
					'instructions' => __( 'Label (e.g. العربية) and URL of the Arabic site. The button is hidden while the label or URL is empty.', 'alzaytuna' ),
				)
			),
			link( $p, 'header_cta', __( 'Header button', 'alzaytuna' ) ),

			// Footer.
			tab( $p, __( 'Footer', 'alzaytuna' ) ),
			text( $p, 'footer_title', __( 'Title', 'alzaytuna' ) ),
			textarea( $p, 'footer_lead', __( 'Intro text', 'alzaytuna' ) ),
			text( $p, 'footer_visit_heading', __( '“Visit” column heading', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			field( $p, 'footer_email', 'email', __( 'Email shown in the footer', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			textarea( $p, 'footer_address', __( 'Address', 'alzaytuna' ), array( 'rows' => 2 ) ),
			textarea( $p, 'footer_visit_text', __( 'Short description', 'alzaytuna' ), array( 'rows' => 2 ) ),
			text(
				$p,
				'footer_links_heading',
				__( '“Quick links” column heading', 'alzaytuna' ),
				array( 'instructions' => __( 'Links are managed in Appearance → Menus (Footer quick links).', 'alzaytuna' ) )
			),
			text( $p, 'footer_newsletter_heading', __( 'Newsletter heading', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			form( $p, 'footer_newsletter_form', __( 'Newsletter form', 'alzaytuna' ) ),
			link(
				$p,
				'footer_legal_link',
				__( 'Legal link (e.g. Privacy policy)', 'alzaytuna' ),
				array(
					'instructions' => __( 'Leave empty to link the published Privacy Policy page (Settings → Privacy).', 'alzaytuna' ),
					'wrapper'      => array( 'width' => 50 ),
				)
			),
			text(
				$p,
				'footer_copyright',
				__( 'Copyright line', 'alzaytuna' ),
				array(
					'instructions' => __( '{year} is replaced with the current year.', 'alzaytuna' ),
					'wrapper'      => array( 'width' => 50 ),
				)
			),
			image( $p, 'footer_image', __( 'Footer image', 'alzaytuna' ) ),
			link( $p, 'footer_cta', __( 'Button over the footer image', 'alzaytuna' ) ),
			link(
				$p,
				'chat_link',
				__( 'Floating chat button', 'alzaytuna' ),
				array( 'instructions' => __( 'The label is read by screen readers. Leave empty to hide the button.', 'alzaytuna' ) )
			),

			// Contact.
			tab( $p, __( 'Contact details', 'alzaytuna' ) ),
			textarea( $p, 'contact_address', __( 'Address', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			textarea( $p, 'contact_hours', __( 'Working time', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			text( $p, 'contact_phone', __( 'Phone', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			field( $p, 'contact_email', 'email', __( 'Email', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			text(
				$p,
				'map_query',
				__( 'Map location', 'alzaytuna' ),
				array( 'instructions' => __( 'Place name or address searched on Google Maps for the embedded maps.', 'alzaytuna' ) )
			),
			repeater(
				$p,
				'locations',
				__( 'Addresses shown under the maps (Souq, Visitor Gateway)', 'alzaytuna' ),
				static fn( string $r ): array => array(
					textarea( $r, 'address', __( 'Address', 'alzaytuna' ) ),
				),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Add address', 'alzaytuna' ),
					'collapsed'    => '',
				)
			),

			// Social.
			tab( $p, __( 'Social', 'alzaytuna' ) ),
			repeater(
				$p,
				'social_links',
				__( 'Social profiles', 'alzaytuna' ),
				static fn( string $r ): array => array(
					field(
						$r,
						'network',
						'select',
						__( 'Network', 'alzaytuna' ),
						array(
							'choices'       => Icons\social_networks(),
							'return_format' => 'value',
						)
					),
					field( $r, 'url', 'url', __( 'URL', 'alzaytuna' ) ),
					text( $r, 'label', __( 'Label (optional)', 'alzaytuna' ) ),
					toggle( $r, 'in_footer', __( 'Footer', 'alzaytuna' ) ),
					toggle( $r, 'on_contact', __( 'Contact page', 'alzaytuna' ) ),
				),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Add profile', 'alzaytuna' ),
					'collapsed'    => '',
				)
			),

			// News.
			tab( $p, __( 'News articles', 'alzaytuna' ) ),
			text( $p, 'news_eyebrow', __( 'Hero label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			lines( $p, 'news_hero_title', __( 'Default hero title', 'alzaytuna' ), __( 'Used when an article has no hero title of its own.', 'alzaytuna' ) ),
			image(
				$p,
				'news_hero_image',
				__( 'Default hero image', 'alzaytuna' ),
				array( 'instructions' => __( 'Used by articles and events without their own hero image, and by plain pages, search results and the 404 page.', 'alzaytuna' ) )
			),
			field(
				$p,
				'news_related',
				'group',
				__( '“News & Stories” slider under articles', 'alzaytuna' ),
				array(
					'layout'     => 'block',
					'sub_fields' => array_merge(
						array( toggle( "{$p}_news_related", 'enabled', __( 'Show this section', 'alzaytuna' ) ) ),
						head( "{$p}_news_related" )
					),
				)
			),
		),
		array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => OPTIONS_SLUG,
				),
			),
		),
		array(
			'style'          => 'seamless',
			'hide_on_screen' => array(),
		)
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_site_settings_fields' );
