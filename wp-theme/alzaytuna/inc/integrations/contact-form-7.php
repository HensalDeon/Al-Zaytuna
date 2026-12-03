<?php
/**
 * Contact Form 7 integration.
 *
 * Forms are ordinary CF7 forms (Contact → Contact Forms) whose templates use
 * the theme's markup and classes; the seeder creates them with the design's
 * fields. Sections pick a form through a field, so editors can swap or edit
 * forms without touching templates.
 *
 * - Automatic <p>/<br> insertion is off: it would break the field grids.
 * - `[alz_submit "Label"]` renders a <button> with the arrow, which the
 *   design's sliding-fill button needs (CF7's [submit] is an <input>).
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\CF7;

defined( 'ABSPATH' ) || exit;

add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Whether Contact Form 7 is active.
 */
function is_active(): bool {
	return class_exists( 'WPCF7_ContactForm' ) && function_exists( 'wpcf7_contact_form' );
}

/**
 * Register custom form tags.
 */
function register_tags(): void {
	wpcf7_add_form_tag( 'alz_submit', __NAMESPACE__ . '\\submit_tag' );
}
add_action( 'wpcf7_init', __NAMESPACE__ . '\\register_tags' );

/**
 * `[alz_submit class:btn-az--light "Submit form"]` → <button> with arrow.
 *
 * @param \WPCF7_FormTag $tag Form tag.
 */
function submit_tag( \WPCF7_FormTag $tag ): string {
	$label = $tag->values[0] ?? '';
	if ( '' === trim( $label ) ) {
		$label = __( 'Submit', 'alzaytuna' );
	}

	$attrs = array(
		'type'  => 'submit',
		'class' => $tag->get_class_option( wpcf7_form_controls_class( 'submit' ) . ' btn-az' ),
		'id'    => $tag->get_id_option(),
	);

	return sprintf(
		'<button %1$s>%2$s <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></button>',
		wpcf7_format_atts( $attrs ),
		esc_html( $label )
	);
}

/**
 * Render a form selected in a field.
 *
 * @param mixed                $form       Form post ID or WP_Post.
 * @param string               $html_class Classes for the <form>.
 * @param array<string, mixed> $attrs      Attributes for CF7's wrapper (e.g. data-reveal).
 */
function render( $form, string $html_class, array $attrs = array() ): string {
	if ( ! is_active() ) {
		return '';
	}

	$id = $form instanceof \WP_Post ? $form->ID : (int) $form;
	if ( ! $id ) {
		return '';
	}

	$contact_form = wpcf7_contact_form( $id );
	if ( ! $contact_form ) {
		return '';
	}

	$html = $contact_form->form_html( array( 'html_class' => $html_class ) );

	if ( $attrs ) {
		// Attributes go on CF7's outer wrapper (<div class="wpcf7 …">).
		$html = (string) preg_replace( '/<div class="wpcf7\b([^"]*)"/', '<div class="wpcf7$1"' . alz_attrs( $attrs ), $html, 1 );
	}

	return $html;
}
