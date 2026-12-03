<?php
/**
 * Section heading block: <h2>, intro paragraph and optional button, with the
 * design's staggered reveal. Each page passes its own block classes.
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type array|null $section      Section values (heading, text, button).
 *     @type string     $tag          Wrapper element (div|header).
 *     @type string     $class        Wrapper classes.
 *     @type string     $title_class  <h2> classes.
 *     @type string     $title_id     <h2> id (referenced by aria-labelledby).
 *     @type string     $text_class   <p> classes.
 *     @type string     $button_class Button classes.
 *     @type string     $button       Pre-rendered button HTML (overrides the section's button).
 * }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'section'      => array(),
		'tag'          => 'div',
		'class'        => '',
		'title_class'  => 'az-display',
		'title_id'     => '',
		'text_class'   => 'az-body',
		'button_class' => 'btn-az',
		'button'       => null,
	)
);

$alz_section = (array) $args['section'];
$alz_tag     = in_array( $args['tag'], array( 'div', 'header' ), true ) ? $args['tag'] : 'div';
$alz_button  = null !== $args['button']
	? $args['button']
	: alz_button(
		$alz_section['button'] ?? null,
		$args['button_class'],
		array(
			'data-reveal'       => 'up',
			'data-reveal-delay' => '200',
		)
	);
?>
<<?php echo esc_html( $alz_tag ); ?> class="<?php echo esc_attr( $args['class'] ); ?>">
	<h2 class="<?php echo esc_attr( $args['title_class'] ); ?>"<?php echo $args['title_id'] ? ' id="' . esc_attr( $args['title_id'] ) . '"' : ''; ?> data-reveal="up"><?php echo esc_html( (string) ( $alz_section['heading'] ?? '' ) ); ?></h2>
	<?php if ( alz_filled( $alz_section['text'] ?? '' ) ) : ?>
		<p class="<?php echo esc_attr( $args['text_class'] ); ?>" data-reveal="up" data-reveal-delay="100"><?php echo alz_inline( $alz_section['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
	<?php endif; ?>
	<?php echo $alz_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in alz_button(). ?>
</<?php echo esc_html( $alz_tag ); ?>>
