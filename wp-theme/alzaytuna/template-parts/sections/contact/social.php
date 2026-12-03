<?php
/**
 * Contact: social links (Site Settings → Social, "Contact page" on).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'social' );
if ( ! $alz ) {
	return;
}

$alz_links = alz_social_links( 'contact' );
if ( ! $alz_links ) {
	return;
}
?>
<section class="contact-social" aria-labelledby="contact-social-title">
	<h2 class="visually-hidden" id="contact-social-title"><?php echo esc_html( alz_filled( $alz['heading'] ) ? $alz['heading'] : __( 'Follow us', 'alzaytuna' ) ); ?></h2>
	<div class="contact-social__list" data-reveal="up">
		<?php foreach ( $alz_links as $alz_index => $alz_link ) : ?>
			<?php if ( $alz_index ) : ?>
				<span class="visit-map__divider" aria-hidden="true"></span>
			<?php endif; ?>
			<a class="contact-social__link" href="<?php echo esc_url( $alz_link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo alz_icon( $alz_link['network'], 24, 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( $alz_link['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
