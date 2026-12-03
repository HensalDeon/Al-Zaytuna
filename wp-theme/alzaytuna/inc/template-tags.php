<?php
/**
 * Template tags.
 *
 * Global, `alz_`-prefixed helpers used by templates. They wrap SCF so the
 * front end degrades to empty sections (never a fatal error) when the plugin
 * is inactive, and they centralise escaping for the recurring patterns
 * (buttons, images, multi-line headings, slider navigation).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

use AlZaytuna\Theme\Icons;
use AlZaytuna\Theme\Templates;

/* -------------------------------------------------------------------------
 * Field access
 * ---------------------------------------------------------------------- */

/**
 * Formatted SCF value, or null when SCF is not active.
 *
 * @param string          $name    Field name.
 * @param int|string|bool $post_id Post ID, 'option', or false for the current post.
 * @return mixed
 */
function alz_get( string $name, $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}
	return get_field( $name, $post_id );
}

/**
 * Site Settings value.
 *
 * @param string $name Field name.
 * @return mixed
 */
function alz_option( string $name ) {
	return alz_get( $name, 'option' );
}

/**
 * A section group (SCF group field) when it is switched on, else null.
 *
 * Every page section is a group with an `enabled` toggle so editors can hide
 * a section without losing its content.
 *
 * @param string          $name    Group field name.
 * @param int|string|bool $post_id Post ID or false for the current post.
 * @return array<string,mixed>|null
 */
function alz_section( string $name, $post_id = false ): ?array {
	$section = alz_get( $name, $post_id );

	if ( ! is_array( $section ) ) {
		return null;
	}
	if ( array_key_exists( 'enabled', $section ) && ! $section['enabled'] ) {
		return null;
	}

	return $section;
}

/**
 * Repeater rows from a section, skipping rows with no content at all.
 *
 * @param array<string,mixed>|null $section Section group.
 * @param string                   $key     Repeater sub-field name.
 * @return array<int, array<string,mixed>>
 */
function alz_rows( ?array $section, string $key = 'items' ): array {
	$rows = $section[ $key ] ?? array();
	if ( ! is_array( $rows ) ) {
		return array();
	}

	return array_values( array_filter( $rows, 'alz_filled' ) );
}

/**
 * Whether a value has content (trimmed strings, non-empty arrays, IDs).
 *
 * @param mixed $value Value.
 */
function alz_filled( $value ): bool {
	if ( is_string( $value ) ) {
		return '' !== trim( $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $item ) {
			if ( alz_filled( $item ) ) {
				return true;
			}
		}
		return false;
	}
	return ! empty( $value );
}

/**
 * Whether an SCF link value can be rendered (needs both URL and label).
 *
 * @param mixed $link Link field value.
 */
function alz_link_ok( $link ): bool {
	return is_array( $link )
		&& '' !== trim( (string) ( $link['url'] ?? '' ) )
		&& '' !== trim( (string) ( $link['title'] ?? '' ) );
}

/* -------------------------------------------------------------------------
 * Output helpers
 * ---------------------------------------------------------------------- */

/**
 * HTML attribute string from an array. Null/false values are skipped, true
 * renders a bare attribute.
 *
 * @param array<string, scalar|null> $attrs Attributes.
 */
function alz_attrs( array $attrs ): string {
	$html = '';
	foreach ( $attrs as $name => $value ) {
		if ( null === $value || false === $value ) {
			continue;
		}
		$html .= true === $value
			? ' ' . esc_attr( $name )
			: sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( (string) $value ) );
	}
	return $html;
}

/**
 * Inline-rich text: allows the few inline tags editors need in short copy
 * (line breaks, emphasis, links and `<span lang="ar">` for Arabic words).
 *
 * @param string|null $text Text (textarea values arrive with <br> already).
 */
function alz_inline( ?string $text ): string {
	static $allowed = array(
		'br'     => array( 'class' => true ),
		'span'   => array(
			'class' => true,
			'lang'  => true,
			'dir'   => true,
		),
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
		),
	);

	return wp_kses( trim( (string) $text ), $allowed );
}

/**
 * Multi-line display text: each new line in the field becomes a visual line.
 *
 * Modes:
 * - block:  following lines wrap in <span class="d-block"> (hero titles).
 * - mobile: lines break only below 992px (`<br class="d-lg-none">`).
 *
 * @param string|null $text Raw textarea value (no automatic <br>).
 * @param string      $mode block|mobile.
 */
function alz_lines( ?string $text, string $mode = 'block' ): string {
	$lines = preg_split( '/\R/', trim( (string) $text ) );
	$lines = array_values( array_filter( array_map( 'trim', (array) $lines ), 'strlen' ) );

	if ( ! $lines ) {
		return '';
	}

	$html = alz_inline( array_shift( $lines ) );
	foreach ( $lines as $line ) {
		$html .= 'mobile' === $mode
			? ' <br class="d-lg-none">' . alz_inline( $line )
			: ' <span class="d-block">' . alz_inline( $line ) . '</span>';
	}

	return $html;
}

/**
 * Attachment image markup (srcset/sizes from WordPress), or ''.
 *
 * @param mixed                $attachment_id Attachment ID.
 * @param array<string, mixed> $attr          Attributes (alt '' for decorative).
 * @param string               $size          Registered size.
 */
function alz_image( $attachment_id, array $attr = array(), string $size = 'full' ): string {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id ) {
		return '';
	}

	if ( ! isset( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Editable icon: the uploaded image when set, otherwise the bundled default.
 *
 * @param mixed  $attachment_id Attachment ID from an image field.
 * @param string $fallback      Default icon path relative to assets/images/.
 * @param int    $width         Width.
 * @param int    $height        Height.
 * @param string $class         Class.
 * @param array  $extra         Extra attributes (e.g. data-reveal).
 */
function alz_icon_image( $attachment_id, string $fallback, int $width, int $height, string $class = '', array $extra = array() ): string {
	$attr = array_merge(
		array(
			'class'   => $class ? $class : null,
			'alt'     => '',
			'loading' => 'lazy',
		),
		$extra
	);

	if ( (int) $attachment_id ) {
		$attr['style'] = sprintf( 'width:%dpx;height:auto', $width );
		return alz_image( $attachment_id, array_filter( $attr, static fn( $v ) => null !== $v ), 'medium' );
	}

	return sprintf(
		'<img%s>',
		alz_attrs(
			array_merge(
				array(
					'src'    => alz_asset( 'images/' . $fallback ),
					'width'  => $width,
					'height' => $height,
				),
				$attr
			)
		)
	);
}

/**
 * URL of a bundled asset.
 *
 * @param string $path Path relative to assets/.
 */
function alz_asset( string $path ): string {
	return ALZ_THEME_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Inline SVG icon (see inc/icons.php).
 *
 * @param string $name   Glyph.
 * @param int    $width  Width.
 * @param int    $height Height.
 * @param string $class  Class.
 */
function alz_icon( string $name, int $width, int $height, string $class = '' ): string {
	return Icons\svg( $name, $width, $height, $class );
}

/**
 * href/target/rel attributes for an SCF link value.
 *
 * @param array<string,string> $link Link value.
 */
function alz_link_attrs( array $link ): array {
	$target = $link['target'] ?? '';

	return array(
		'href'   => esc_url( $link['url'] ?? '' ),
		'target' => $target ? $target : null,
		'rel'    => '_blank' === $target ? 'noopener noreferrer' : null,
	);
}

/**
 * Button/link with the sliding arrow, from an SCF link value. Returns '' when
 * the link has no URL or label, so empty buttons never render.
 *
 * @param mixed                $link  Link field value.
 * @param string               $class Classes.
 * @param array<string, mixed> $attrs Extra attributes.
 * @param string               $after Extra HTML after the label (e.g. screen-reader context).
 */
function alz_button( $link, string $class = 'btn-az', array $attrs = array(), string $after = '' ): string {
	if ( ! alz_link_ok( $link ) ) {
		return '';
	}

	return sprintf(
		'<a%1$s>%2$s%3$s <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></a>',
		alz_attrs( array_merge( array( 'class' => $class ), alz_link_attrs( $link ), $attrs ) ),
		esc_html( $link['title'] ),
		$after
	);
}

/**
 * Slider navigation: progress track plus optional prev/next buttons.
 *
 * @param array{class?:string, prev?:string, next?:string, arrow?:string, buttons?:bool} $args Args.
 */
function alz_slider_nav( array $args = array() ): void {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => '',
			'prev'    => __( 'Previous', 'alzaytuna' ),
			'next'    => __( 'Next', 'alzaytuna' ),
			'arrow'   => 'icon-arrow.svg',
			'buttons' => true,
		)
	);

	$arrow = sprintf( '<img src="%s" width="10" height="18" alt="">', esc_url( alz_asset( 'images/icons/' . $args['arrow'] ) ) );
	?>
	<div class="<?php echo esc_attr( trim( 'az-slider-nav ' . $args['class'] ) ); ?>"<?php echo $args['buttons'] ? '' : ' aria-hidden="true"'; ?>>
		<div class="az-slider-nav__track"<?php echo $args['buttons'] ? ' aria-hidden="true"' : ''; ?>>
			<span class="az-slider-nav__thumb" data-az-slider-thumb></span>
		</div>
		<?php if ( $args['buttons'] ) : ?>
			<div class="az-slider-nav__buttons">
				<button class="az-round-btn" type="button" data-direction="prev" data-az-slider-prev aria-label="<?php echo esc_attr( $args['prev'] ); ?>"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
				<button class="az-round-btn" type="button" data-direction="next" data-az-slider-next aria-label="<?php echo esc_attr( $args['next'] ); ?>"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Section heading block: title, intro text and optional button.
 *
 * @param array<string,mixed>|null $section Section group (heading/text/button).
 * @param array<string,string>     $args    Markup options (tag, class, title_class, title_id, text_class, button_class).
 */
function alz_section_head( ?array $section, array $args ): void {
	get_template_part( 'template-parts/components/section-head', null, array_merge( $args, array( 'section' => $section ) ) );
}

/**
 * Page hero from the shared Hero fields; the title falls back to the page
 * title and the image to the featured image, then the default hero image.
 *
 * @param string               $class    Extra hero class (e.g. about-hero).
 * @param string               $title_id ID of the <h1>, referenced by aria-labelledby.
 * @param array<string, mixed> $extra    Overrides for template-parts/components/hero.
 */
function alz_page_hero( string $class, string $title_id, array $extra = array() ): void {
	$title = alz_get( 'hero_title' );

	// Image: the page's hero image, else its featured image, else the site default.
	$image = (int) alz_get( 'hero_image' );
	$image = $image ? $image : (int) get_post_thumbnail_id();
	$image = $image ? $image : (int) alz_option( 'news_hero_image' );

	get_template_part(
		'template-parts/components/hero',
		null,
		array_merge(
			array(
				'class'    => $class,
				'title_id' => $title_id,
				'eyebrow'  => (string) alz_get( 'hero_eyebrow' ),
				'title'    => alz_filled( $title ) ? $title : get_the_title(),
				'image'    => $image,
			),
			$extra
		)
	);
}

/* -------------------------------------------------------------------------
 * Content helpers
 * ---------------------------------------------------------------------- */

/**
 * Estimated reading time in minutes (200 wpm, minimum 1).
 *
 * @param int|WP_Post|null $post Post.
 */
function alz_reading_time( $post = null ): int {
	$content = (string) get_post_field( 'post_content', $post );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Short card text for a post: the excerpt, trimmed to a card-friendly length.
 *
 * @param int|WP_Post|null $post  Post.
 * @param int              $words Max words.
 */
function alz_card_text( $post = null, int $words = 14 ): string {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}

	$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );

	return wp_trim_words( $text, $words, '&hellip;' );
}

/**
 * Social links configured in Site Settings for a context.
 *
 * @param string $context footer|contact.
 * @return array<int, array{network:string, url:string, label:string}>
 */
function alz_social_links( string $context ): array {
	$flag  = 'contact' === $context ? 'on_contact' : 'in_footer';
	$names = Icons\social_networks();
	$links = array();

	foreach ( (array) alz_option( 'social_links' ) as $row ) {
		if ( empty( $row['url'] ) || empty( $row[ $flag ] ) || empty( $names[ $row['network'] ?? '' ] ) ) {
			continue;
		}
		$links[] = array(
			'network' => $row['network'],
			'url'     => $row['url'],
			'label'   => ! empty( $row['label'] ) ? $row['label'] : $names[ $row['network'] ],
		);
	}

	return $links;
}

/**
 * Google Maps embed URL for the configured location query.
 */
function alz_map_embed_url(): string {
	$query = trim( (string) alz_option( 'map_query' ) );
	if ( '' === $query ) {
		return '';
	}

	return add_query_arg(
		array(
			'q'      => rawurlencode( $query ),
			'z'      => 14,
			'output' => 'embed',
		),
		'https://www.google.com/maps'
	);
}

/**
 * Embedded Google map iframe (lazy; fades in once loaded via main.js).
 *
 * @param string $class Iframe class.
 */
function alz_map_iframe( string $class = '' ): string {
	$src = alz_map_embed_url();
	if ( ! $src ) {
		return '';
	}

	return sprintf(
		'<iframe%s></iframe>',
		alz_attrs(
			array(
				'class'           => $class ? $class : null,
				/* translators: %s: site name. */
				'title'           => sprintf( __( 'Map showing the location of %s', 'alzaytuna' ), (string) alz_option( 'map_query' ) ),
				'src'             => $src,
				'loading'         => 'lazy',
				'referrerpolicy'  => 'no-referrer-when-downgrade',
				'allowfullscreen' => true,
				'data-az-map'     => true,
			)
		)
	);
}

/**
 * Location addresses from Site Settings (used by the map strips).
 *
 * @return string[] Address HTML (line breaks preserved).
 */
function alz_locations(): array {
	$addresses = array();
	foreach ( (array) alz_option( 'locations' ) as $row ) {
		if ( ! empty( $row['address'] ) ) {
			$addresses[] = alz_inline( $row['address'] );
		}
	}
	return $addresses;
}

/**
 * Contact Form 7 form markup for a form selected in a field, or ''.
 *
 * @param mixed  $form       Form post ID (or WP_Post) from a field.
 * @param string $html_class Classes for the <form> element.
 * @param array  $attrs      Extra <form> attributes.
 */
function alz_form( $form, string $html_class, array $attrs = array() ): string {
	return \AlZaytuna\Theme\CF7\render( $form, $html_class, $attrs );
}

/**
 * Permalink of the page built with a template ('' if none).
 *
 * @param string $template_id Template id (see inc/templates.php).
 */
function alz_template_url( string $template_id ): string {
	return Templates\url( $template_id );
}
