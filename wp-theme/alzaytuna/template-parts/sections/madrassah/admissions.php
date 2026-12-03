<?php
/**
 * Madrassah: Admissions.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'admissions' );
if ( ! $alz ) {
	return;
}
?>
<section class="madrassah-admissions" id="admissions" aria-labelledby="admissions-title">
	<div class="madrassah-admissions__content">
		<h2 class="az-display" id="admissions-title" data-reveal="up"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
		<hr class="az-divider madrassah-admissions__rule" data-reveal="fade" data-reveal-delay="100">
		<?php if ( alz_filled( $alz['text'] ) ) : ?>
			<p class="az-body" data-reveal="up" data-reveal-delay="150"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
		<?php endif; ?>
		<?php
		echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
			$alz['button'],
			'btn-az',
			array(
				'data-reveal'       => 'up',
				'data-reveal-delay' => '250',
			)
		);
		?>
	</div>

	<?php if ( $alz['image'] ) : ?>
		<div class="az-media madrassah-admissions__media" data-reveal="mask-left">
			<?php echo alz_image( $alz['image'], array( 'sizes' => '(min-width: 992px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
		</div>
	<?php endif; ?>
</section>
