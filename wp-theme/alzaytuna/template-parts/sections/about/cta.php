<?php
/**
 * About: closing call to action with two framing images.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'cta' );
if ( ! $alz ) {
	return;
}
?>
<section class="az-intro about-cta" aria-labelledby="about-cta-title">
	<div class="az-container about-cta__container">
		<div class="az-intro__inner about-cta__inner">
			<h2 class="az-display az-intro__title about-cta__title" id="about-cta-title" data-reveal="up"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
			<hr class="az-divider" data-reveal="fade" data-reveal-delay="100">
			<?php if ( alz_filled( $alz['text'] ) ) : ?>
				<p class="az-body az-intro__text" data-reveal="up" data-reveal-delay="150"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
			<?php endif; ?>
			<?php
			echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
				$alz['button'],
				'btn-az about-cta__btn',
				array(
					'data-reveal'       => 'up',
					'data-reveal-delay' => '250',
				)
			);
			?>
		</div>
	</div>

	<?php if ( $alz['image_start'] || $alz['image_end'] ) : ?>
		<div class="about-cta__gallery" aria-hidden="true">
			<?php
			foreach ( array( 'start' => 0, 'end' => 150 ) as $alz_side => $alz_delay ) :
				$alz_image = $alz[ 'image_' . $alz_side ];
				if ( ! $alz_image ) {
					continue;
				}
				?>
				<div class="az-media about-cta__media about-cta__media--<?php echo esc_attr( $alz_side ); ?>" data-reveal="mask"<?php echo $alz_delay ? ' data-reveal-delay="' . (int) $alz_delay . '"' : ''; ?>>
					<?php
					echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
						$alz_image,
						array(
							'alt'   => '',
							'sizes' => '(min-width: 992px) 30vw, 50vw',
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
