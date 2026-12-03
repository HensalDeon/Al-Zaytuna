<?php
/**
 * Library: Browse Library (collection tiles).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'browse' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="library-section library-browse" id="browse" aria-labelledby="library-browse-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'library-head library-head--wide',
				'title_class'  => 'az-display library-head__title',
				'title_id'     => 'library-browse-title',
				'text_class'   => 'az-body library-head__text',
				'button_class' => 'btn-az btn-az--light library-head__cta',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider library-browse__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track library-track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<?php
						$alz_has_link = alz_link_ok( $alz_item['link'] );
						$alz_tag      = $alz_has_link ? 'a' : 'div';
						?>
						<li class="library-tile">
							<<?php echo esc_html( $alz_tag ); ?> class="library-tile__link az-zoom"<?php echo $alz_has_link ? alz_attrs( alz_link_attrs( $alz_item['link'] ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alz_attrs escapes. ?>>
								<?php
								echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
									$alz_item['image'],
									array(
										'class' => 'library-tile__img',
										'alt'   => '',
										'sizes' => '(min-width: 992px) 33vw, 85vw',
									)
								);
								?>
								<div class="library-tile__body">
									<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
										<h3 class="library-tile__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
										<p class="library-tile__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
									<?php endif; ?>
								</div>
							</<?php echo esc_html( $alz_tag ); ?>>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'library-browse__nav',
						'prev'  => __( 'Previous collection', 'alzaytuna' ),
						'next'  => __( 'Next collection', 'alzaytuna' ),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
