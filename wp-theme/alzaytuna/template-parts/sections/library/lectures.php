<?php
/**
 * Library: Audio Lectures.
 *
 * "Listen now" opens the uploaded audio file, or the external link when no
 * file is attached; the button is hidden when neither is set.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'lectures' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="library-section library-lectures" id="audio-lectures" aria-labelledby="library-lectures-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'       => 'library-head library-head--wide',
				'title_class' => 'az-display library-head__title',
				'title_id'    => 'library-lectures-title',
				'text_class'  => 'az-body library-head__text',
				'button'      => '',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider library-lectures__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track library-track library-lectures__track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<?php $alz_href = alz_filled( $alz_item['audio'] ) ? $alz_item['audio'] : (string) $alz_item['url']; ?>
						<li class="library-audio">
							<?php
							echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
								$alz_item['image'],
								array(
									'class' => 'library-audio__cover',
									'alt'   => '',
									'sizes' => '227px',
								),
								'medium_large'
							);
							?>
							<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
								<h3 class="library-audio__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
								<p class="library-audio__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
							<?php endif; ?>
							<?php
							echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
								array(
									'url'    => $alz_href,
									'title'  => __( 'Listen now', 'alzaytuna' ),
									'target' => '_blank',
								),
								'btn-az btn-az--light btn-az--block library-audio__btn',
								array(),
								'<span class="visually-hidden">: ' . esc_html( (string) $alz_item['title'] ) . '</span>'
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'library-nav',
						'prev'  => __( 'Previous lecture', 'alzaytuna' ),
						'next'  => __( 'Next lecture', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
