<?php
/**
 * Home: feature split section (The Souq, The Madrassah).
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type string $name         Section field name (souq|madrassah).
 *     @type string $class        Modifier + block classes.
 *     @type array  $icon         [ default icon path, width, height ].
 *     @type string $button_class Button classes.
 *     @type string $image_sizes  sizes attribute for the image.
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( $args['name'] );
if ( ! $alz ) {
	return;
}

$alz_title_id = $args['name'] . '-title';
?>
<section class="az-split <?php echo esc_attr( $args['class'] ); ?>" aria-labelledby="<?php echo esc_attr( $alz_title_id ); ?>">
	<div class="az-split__media" data-reveal="mask">
		<?php echo alz_image( $alz['image'], array( 'sizes' => $args['image_sizes'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
	</div>

	<div class="az-split__content">
		<?php echo alz_icon_image( $alz['icon'], $args['icon'][0], $args['icon'][1], $args['icon'][2], 'az-split__icon', array( 'data-reveal' => 'zoom' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		<?php if ( alz_filled( $alz['eyebrow'] ) ) : ?>
			<p class="az-eyebrow az-split__eyebrow" data-reveal="up"><?php echo esc_html( $alz['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h2 class="az-display az-split__title" id="<?php echo esc_attr( $alz_title_id ); ?>" data-reveal="up" data-reveal-delay="100"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
		<?php if ( alz_filled( $alz['text'] ) ) : ?>
			<p class="az-body az-split__text" data-reveal="up" data-reveal-delay="200"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
		<?php endif; ?>
		<?php
		echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
			$alz['button'],
			$args['button_class'],
			array(
				'data-reveal'       => 'up',
				'data-reveal-delay' => '300',
			)
		);
		?>
	</div>
</section>
