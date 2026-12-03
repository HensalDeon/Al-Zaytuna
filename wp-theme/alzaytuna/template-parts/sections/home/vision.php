<?php
/**
 * Home: Vision.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'vision' );
if ( ! $alz ) {
	return;
}
?>
<section class="home-vision" id="vision" aria-labelledby="vision-title">
	<div class="home-vision__content">
		<?php if ( alz_filled( $alz['eyebrow'] ) ) : ?>
			<p class="az-eyebrow text-az-olive" data-reveal="up"><?php echo esc_html( $alz['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h2 class="az-display az-display--bold home-vision__title" id="vision-title" data-reveal="up" data-reveal-delay="100"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
		<?php
		echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
			$alz['button'],
			'btn-az btn-az--light',
			array(
				'data-reveal'       => 'up',
				'data-reveal-delay' => '200',
			)
		);
		?>
	</div>

	<div class="home-vision__media">
		<?php if ( $alz['image'] ) : ?>
			<div class="az-media home-vision__image" data-reveal="mask-left">
				<?php echo alz_image( $alz['image'], array( 'sizes' => '(min-width: 992px) 60vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
			</div>
		<?php endif; ?>
		<img class="home-vision__pattern" src="<?php echo esc_url( alz_asset( 'images/common/alz-pattern.svg' ) ); ?>" width="227" height="274" alt="" loading="lazy" data-reveal="zoom" data-reveal-delay="600">
	</div>
</section>
