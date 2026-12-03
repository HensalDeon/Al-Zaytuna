<?php
/**
 * Library: PDF Downloads.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'pdfs' );
if ( ! $alz ) {
	return;
}

$alz_items    = alz_rows( $alz );
$alz_download = esc_url( alz_asset( 'images/icons/icon-download.svg' ) );
?>
<section class="library-section library-pdfs" id="pdf-downloads" aria-labelledby="library-pdfs-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'library-head',
				'title_class'  => 'az-display library-head__title',
				'title_id'     => 'library-pdfs-title',
				'text_class'   => 'az-body library-head__text',
				'button_class' => 'btn-az library-head__cta',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider library-pdfs__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track library-track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="library-pdf">
							<?php
							echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
								$alz_item['image'],
								array(
									'class' => 'library-pdf__img',
									'sizes' => '(min-width: 992px) 33vw, 85vw',
								)
							);
							?>
							<div class="library-pdf__body">
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="library-pdf__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="library-pdf__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['file'] ) ) : ?>
									<a class="btn-az library-pdf__btn" href="<?php echo esc_url( $alz_item['file'] ); ?>" download target="_blank" rel="noopener">
										<img src="<?php echo $alz_download; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" width="16" height="16" alt="">
										<?php esc_html_e( 'Download PDF', 'alzaytuna' ); ?><span class="visually-hidden">: <?php echo esc_html( (string) $alz_item['title'] ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'library-nav',
						'prev'  => __( 'Previous book', 'alzaytuna' ),
						'next'  => __( 'Next book', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
