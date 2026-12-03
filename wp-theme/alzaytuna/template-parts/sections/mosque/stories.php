<?php
/**
 * Mosque: origin stories slider (focus follows the leading slide, mosque.js).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'stories' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
if ( ! $alz_items ) {
	return;
}

$alz_heading = alz_filled( $alz['heading'] ) ? $alz['heading'] : __( 'Origin Stories', 'alzaytuna' );
?>
<section class="mosque-origin" aria-labelledby="origin-title">
	<h2 class="visually-hidden" id="origin-title"><?php echo esc_html( $alz_heading ); ?></h2>

	<div class="az-container">
		<div class="az-slider mosque-origin__slider" data-az-slider data-mosque-focus="start" data-reveal="up">
			<div class="az-slider__track mosque-origin__track" data-az-slider-track tabindex="0" role="region"
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section heading. */ __( '%s, scroll horizontally', 'alzaytuna' ), $alz_heading ) ); ?>">
				<?php foreach ( $alz_items as $alz_index => $alz_item ) : ?>
					<article class="mosque-story<?php echo 0 === $alz_index ? ' is-active' : ''; ?>">
						<?php if ( $alz_item['image'] ) : ?>
							<div class="az-media mosque-story__media">
								<?php echo alz_image( $alz_item['image'], array( 'sizes' => '(min-width: 992px) 45vw, 85vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
							</div>
						<?php endif; ?>
						<div class="mosque-story__body">
							<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
								<h3 class="mosque-story__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
								<p class="az-body"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<?php
			alz_slider_nav(
				array(
					'class'   => 'mosque-origin__nav',
					'buttons' => false,
				)
			);
			?>
		</div>
	</div>
</section>
