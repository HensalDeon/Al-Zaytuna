<?php
/**
 * Secure Custom Fields integration.
 *
 * Field groups are registered in code (fields-*.php), so they are
 * version-controlled, reviewed and identical on Local, staging and
 * production. They appear in SCF's UI as read-only local groups.
 *
 * Conventions
 * - Keys are `field_alz_{path}` and must never change once content exists:
 *   SCF maps stored values to definitions by key.
 * - Each page section is a tab + a group field with an `enabled` toggle;
 *   templates read it with alz_section( 'name' ).
 *
 * @link https://wordpress.org/plugins/secure-custom-fields/
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

use AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

const OPTIONS_SLUG = 'alz-site-settings';

/**
 * Whether the SCF registration API is available.
 */
function is_active(): bool {
	return function_exists( 'acf_add_local_field_group' );
}

/* -------------------------------------------------------------------------
 * Field builders
 * ---------------------------------------------------------------------- */

/**
 * Field definition with a stable key.
 *
 * @param string               $path  Unique key path (group prefix + parents).
 * @param string               $name  Field name (meta key segment).
 * @param string               $type  SCF field type.
 * @param string               $label Admin label.
 * @param array<string, mixed> $args  Extra SCF settings.
 * @return array<string, mixed>
 */
function field( string $path, string $name, string $type, string $label, array $args = array() ): array {
	return array_merge(
		array(
			'key'   => "field_alz_{$path}_{$name}",
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$args
	);
}

/**
 * Tab (presentational only).
 *
 * @param string $path  Key path.
 * @param string $label Tab label.
 * @return array<string, mixed>
 */
function tab( string $path, string $label ): array {
	return array(
		'key'       => "field_alz_{$path}_tab_" . sanitize_key( $label ),
		'label'     => $label,
		'name'      => '',
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Single-line text.
 *
 * @param string               $path  Key path.
 * @param string               $name  Name.
 * @param string               $label Label.
 * @param array<string, mixed> $args  Extra settings.
 * @return array<string, mixed>
 */
function text( string $path, string $name, string $label, array $args = array() ): array {
	return field( $path, $name, 'text', $label, $args );
}

/**
 * Multi-line text. Default: new lines become <br> (body copy).
 *
 * @param string               $path  Key path.
 * @param string               $name  Name.
 * @param string               $label Label.
 * @param array<string, mixed> $args  Extra settings.
 * @return array<string, mixed>
 */
function textarea( string $path, string $name, string $label, array $args = array() ): array {
	return field(
		$path,
		$name,
		'textarea',
		$label,
		array_merge(
			array(
				'rows'      => 3,
				'new_lines' => 'br',
			),
			$args
		)
	);
}

/**
 * Display heading where each new line is a visual line (see alz_lines()).
 *
 * @param string $path  Key path.
 * @param string $name  Name.
 * @param string $label Label.
 * @param string $hint  Instructions.
 * @return array<string, mixed>
 */
function lines( string $path, string $name, string $label, string $hint = '' ): array {
	return textarea(
		$path,
		$name,
		$label,
		array(
			'rows'         => 2,
			'new_lines'    => '',
			'instructions' => $hint ? $hint : __( 'Press Enter to start a new line.', 'alzaytuna' ),
		)
	);
}

/**
 * Image (returns the attachment ID so templates get srcset/sizes).
 *
 * @param string               $path  Key path.
 * @param string               $name  Name.
 * @param string               $label Label.
 * @param array<string, mixed> $args  Extra settings.
 * @return array<string, mixed>
 */
function image( string $path, string $name, string $label, array $args = array() ): array {
	return field(
		$path,
		$name,
		'image',
		$label,
		array_merge(
			array(
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp,avif',
			),
			$args
		)
	);
}

/**
 * Small icon image; empty falls back to the bundled design icon.
 *
 * @param string $path  Key path.
 * @param string $name  Name.
 * @param string $label Label.
 * @return array<string, mixed>
 */
function icon( string $path, string $name, string $label ): array {
	return image(
		$path,
		$name,
		$label,
		array(
			'preview_size' => 'thumbnail',
			'mime_types'   => 'png,webp,svg',
			'instructions' => __( 'Optional. Leave empty to use the design’s default icon.', 'alzaytuna' ),
		)
	);
}

/**
 * Gallery (returns attachment IDs).
 *
 * @param string               $path  Key path.
 * @param string               $name  Name.
 * @param string               $label Label.
 * @param array<string, mixed> $args  Extra settings.
 * @return array<string, mixed>
 */
function gallery( string $path, string $name, string $label, array $args = array() ): array {
	return field(
		$path,
		$name,
		'gallery',
		$label,
		array_merge(
			array(
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp,avif',
				'insert'        => 'append',
			),
			$args
		)
	);
}

/**
 * Link (url/title/target). Buttons render only when URL and label are set.
 *
 * @param string               $path  Key path.
 * @param string               $name  Name.
 * @param string               $label Label.
 * @param array<string, mixed> $args  Extra settings.
 * @return array<string, mixed>
 */
function link( string $path, string $name, string $label, array $args = array() ): array {
	return field( $path, $name, 'link', $label, array_merge( array( 'return_format' => 'array' ), $args ) );
}

/**
 * On/off switch.
 *
 * @param string $path    Key path.
 * @param string $name    Name.
 * @param string $label   Label.
 * @param int    $default Default.
 * @param array  $args    Extra settings.
 * @return array<string, mixed>
 */
function toggle( string $path, string $name, string $label, int $default = 1, array $args = array() ): array {
	return field(
		$path,
		$name,
		'true_false',
		$label,
		array_merge(
			array(
				'ui'            => 1,
				'default_value' => $default,
			),
			$args
		)
	);
}

/**
 * Contact Form 7 form picker.
 *
 * @param string $path  Key path.
 * @param string $name  Name.
 * @param string $label Label.
 * @return array<string, mixed>
 */
function form( string $path, string $name, string $label ): array {
	return field(
		$path,
		$name,
		'post_object',
		$label,
		array(
			'post_type'     => array( 'wpcf7_contact_form' ),
			'return_format' => 'id',
			'allow_null'    => 1,
			'ui'            => 1,
			'instructions'  => __( 'Forms are managed under Contact → Contact Forms.', 'alzaytuna' ),
		)
	);
}

/**
 * Repeater. Sub-fields are built with "{$path}_{$name}" as their path.
 *
 * @param string               $path   Key path.
 * @param string               $name   Name.
 * @param string               $label  Label.
 * @param callable             $fields fn( string $path ): array — sub-fields.
 * @param array<string, mixed> $args   Extra settings.
 * @return array<string, mixed>
 */
function repeater( string $path, string $name, string $label, callable $fields, array $args = array() ): array {
	$sub_path = "{$path}_{$name}";

	return field(
		$path,
		$name,
		'repeater',
		$label,
		array_merge(
			array(
				'layout'       => 'block',
				'button_label' => __( 'Add item', 'alzaytuna' ),
				'collapsed'    => "field_alz_{$sub_path}_title",
				'sub_fields'   => $fields( $sub_path ),
			),
			$args
		)
	);
}

/**
 * Page section: a tab and a group with a "Show this section" toggle.
 *
 * @param string   $path   Group key path (e.g. 'home').
 * @param string   $name   Section name (group field name, e.g. 'vision').
 * @param string   $label  Tab label.
 * @param callable $fields fn( string $path ): array — section fields.
 * @return array<int, array<string, mixed>> Tab + group.
 */
function section( string $path, string $name, string $label, callable $fields ): array {
	$sub_path = "{$path}_{$name}";

	return array(
		tab( $path, $label ),
		field(
			$path,
			$name,
			'group',
			$label,
			array(
				'layout'     => 'block',
				'sub_fields' => array_merge(
					array( toggle( $sub_path, 'enabled', __( 'Show this section', 'alzaytuna' ) ) ),
					$fields( $sub_path )
				),
			)
		),
	);
}

/**
 * Common section heading fields: heading, intro text, optional button.
 *
 * @param string $path   Key path.
 * @param bool   $button Include a button.
 * @param bool   $intro  Include intro text.
 * @return array<int, array<string, mixed>>
 */
function head( string $path, bool $button = true, bool $intro = true ): array {
	$fields = array( text( $path, 'heading', __( 'Heading', 'alzaytuna' ) ) );

	if ( $intro ) {
		$fields[] = textarea( $path, 'text', __( 'Intro text', 'alzaytuna' ) );
	}
	if ( $button ) {
		$fields[] = link(
			$path,
			'button',
			__( 'Button', 'alzaytuna' ),
			array( 'instructions' => __( 'Leave empty to hide the button.', 'alzaytuna' ) )
		);
	}

	return $fields;
}

/**
 * Card list repeater: image, title, text and optional link.
 *
 * @param string $path  Key path.
 * @param string $label Label.
 * @param array  $opts  link: include a link field; image_label: label for the image.
 * @return array<string, mixed>
 */
function cards( string $path, string $label, array $opts = array() ): array {
	$opts = array_merge(
		array(
			'link'        => true,
			'image_label' => __( 'Image', 'alzaytuna' ),
		),
		$opts
	);

	return repeater(
		$path,
		'items',
		$label,
		static function ( string $p ) use ( $opts ): array {
			$fields = array(
				image( $p, 'image', $opts['image_label'] ),
				text( $p, 'title', __( 'Title', 'alzaytuna' ) ),
				textarea( $p, 'text', __( 'Text', 'alzaytuna' ) ),
			);
			if ( $opts['link'] ) {
				$fields[] = link( $p, 'link', __( 'Link', 'alzaytuna' ) );
			}
			return $fields;
		}
	);
}

/**
 * Feature cards (icon + title + text), e.g. visitor etiquette.
 *
 * @param string $path  Key path.
 * @param string $label Label.
 * @param bool   $link  Include a link.
 * @return array<string, mixed>
 */
function feature_cards( string $path, string $label, bool $link = false ): array {
	return repeater(
		$path,
		'items',
		$label,
		static function ( string $p ) use ( $link ): array {
			$fields = array(
				icon( $p, 'icon', __( 'Icon', 'alzaytuna' ) ),
				text( $p, 'title', __( 'Title', 'alzaytuna' ) ),
				textarea( $p, 'text', __( 'Text', 'alzaytuna' ) ),
			);
			if ( $link ) {
				$fields[] = link( $p, 'link', __( 'Button', 'alzaytuna' ) );
			}
			return $fields;
		}
	);
}

/* -------------------------------------------------------------------------
 * Registration helpers
 * ---------------------------------------------------------------------- */

/**
 * Location rule: pages using a designed template.
 *
 * @param string $template_id Template id (inc/templates.php).
 * @return array<int, array<int, array<string,string>>>
 */
function for_template( string $template_id ): array {
	return array(
		array(
			array(
				'param'    => 'page_template',
				'operator' => '==',
				'value'    => Templates\file( $template_id ),
			),
		),
	);
}

/**
 * Register a field group with the theme's defaults.
 *
 * @param string               $key      Group key (group_alz_*).
 * @param string               $title    Title.
 * @param array                $fields   Fields.
 * @param array                $location Location rules.
 * @param array<string, mixed> $args     Overrides.
 */
function register_group( string $key, string $title, array $fields, array $location, array $args = array() ): void {
	acf_add_local_field_group(
		array_merge(
			array(
				'key'                   => $key,
				'title'                 => $title,
				'fields'                => $fields,
				'location'              => $location,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'menu_order'            => 10,
				'active'                => true,
				'hide_on_screen'        => array( 'the_content', 'discussion', 'comments', 'custom_fields' ),
			),
			$args
		)
	);
}

/**
 * Register every page's field group (hooked once, see the fields-*.php files).
 */
function register_all(): void {
	if ( ! is_active() ) {
		return;
	}

	/**
	 * Fires when the theme's field groups should be registered.
	 */
	do_action( 'alz_register_fields' );
}
add_action( 'acf/init', __NAMESPACE__ . '\\register_all' );

/**
 * Site Settings options page.
 */
function register_options_page(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Site Settings', 'alzaytuna' ),
			'menu_title' => __( 'Site Settings', 'alzaytuna' ),
			'menu_slug'  => OPTIONS_SLUG,
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-site-alt3',
			'position'   => 59,
			'redirect'   => false,
			'autoload'   => true,
		)
	);
}
add_action( 'acf/init', __NAMESPACE__ . '\\register_options_page', 5 );

/**
 * Admin notice listing required plugins that are missing.
 */
function missing_plugins_notice(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$missing = array();
	if ( ! is_active() ) {
		$missing['secure-custom-fields'] = 'Secure Custom Fields';
	}
	if ( ! \AlZaytuna\Theme\CF7\is_active() ) {
		$missing['contact-form-7'] = 'Contact Form 7';
	}
	if ( ! $missing ) {
		return;
	}

	$links = array();
	foreach ( $missing as $slug => $name ) {
		$links[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'plugin-install.php?tab=plugin-information&plugin=' . $slug ) ),
			esc_html( $name )
		);
	}

	printf(
		'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s %3$s</p></div>',
		esc_html__( 'AlZaytuna theme:', 'alzaytuna' ),
		esc_html__( 'install and activate the required plugins to manage page content and forms:', 'alzaytuna' ),
		wp_kses( implode( ', ', $links ), array( 'a' => array( 'href' => true ) ) )
	);
}
add_action( 'admin_notices', __NAMESPACE__ . '\\missing_plugins_notice' );
