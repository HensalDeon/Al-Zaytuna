<?php
/**
 * Contact: Application Form.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'apply' );
if ( ! $alz ) {
	return;
}

$alz_anchor = sanitize_html_class( (string) $alz['anchor'], 'application-form' );
?>
<section class="contact-apply" id="<?php echo esc_attr( $alz_anchor ); ?>" aria-labelledby="apply-title">
	<div class="az-container">
		<div class="contact-apply__inner">
			<?php
			alz_section_head(
				$alz,
				array(
					'tag'      => 'header',
					'class'    => 'contact-apply__head',
					'title_id' => 'apply-title',
					'button'   => '',
				)
			);

			echo alz_form( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output.
				$alz['form'],
				'contact-form',
				array(
					'data-reveal'       => 'up',
					'data-reveal-delay' => '200',
				)
			);
			?>
		</div>
	</div>
</section>
