<?php
/**
 * Home: Experience AlZaytuna.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'experience' );
if ( ! $alz ) {
	return;
}
?>
<section class="home-experience" aria-labelledby="experience-title">
	<?php if ( $alz['background'] ) : ?>
		<div class="home-experience__bg" data-parallax="0.12">
			<?php
			echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
				$alz['background'],
				array(
					'alt'   => '',
					'sizes' => '100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="az-container home-experience__inner">
		<h2 class="az-display home-experience__title" id="experience-title" data-reveal="up"><?php echo alz_lines( $alz['heading'], 'mobile' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></h2>
		<?php if ( $alz['image'] ) : ?>
			<div class="az-media home-experience__image" data-reveal="zoom">
				<?php echo alz_image( $alz['image'], array( 'sizes' => '(min-width: 992px) 480px, 70vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
			</div>
		<?php endif; ?>
		<?php echo alz_button( $alz['button'], 'btn-az home-experience__cta', array( 'data-reveal' => 'up' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
	</div>
</section>
