<?php
/**
 * Mosque: Our History.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'history' );
if ( ! $alz ) {
	return;
}
?>
<section class="az-intro mosque-history" aria-labelledby="history-title">
	<div class="az-container">
		<div class="az-intro__inner">
			<h2 class="az-display az-intro__title" id="history-title" data-reveal="up"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
			<hr class="az-divider" data-reveal="fade" data-reveal-delay="100">
			<?php if ( alz_filled( $alz['text'] ) ) : ?>
				<p class="az-body az-intro__text" data-reveal="up" data-reveal-delay="200"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
