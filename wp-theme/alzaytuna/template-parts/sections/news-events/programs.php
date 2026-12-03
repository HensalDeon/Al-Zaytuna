<?php
/**
 * News & Events: Volunteer programs — paged grid (news-events.js).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'programs' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
$alz_arrow = sprintf( '<img src="%s" width="10" height="18" alt="">', esc_url( alz_asset( 'images/icons/icon-arrow.svg' ) ) );

$alz_toggle = ( $alz_items && alz_filled( $alz['toggle_label'] ) )
	? sprintf(
		'<button class="btn-az news-events-head__cta" type="button" data-expand-toggle aria-controls="volunteer-programs-list" aria-expanded="false" data-reveal="up" data-reveal-delay="200">%s <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></button>',
		esc_html( $alz['toggle_label'] )
	)
	: '';
?>
<section class="news-events-section news-events-volunteer" id="volunteer-programs" aria-labelledby="news-events-volunteer-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'       => 'news-events-head',
				'title_class' => 'az-display news-events-head__title',
				'title_id'    => 'news-events-volunteer-title',
				'text_class'  => 'az-body news-events-head__text',
				'button'      => $alz_toggle,
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="news-events-programs" id="volunteer-programs-list" data-pager
				data-pager-all-label="<?php esc_attr_e( 'Showing all %d programs', 'alzaytuna' ); ?>"
				data-pager-page-label="<?php esc_attr_e( 'Page %1$d of %2$d', 'alzaytuna' ); ?>"
				data-reveal="up" data-reveal-delay="100">
				<ul class="news-events-programs__grid news-events-animate" data-pager-list>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li class="news-events-program">
							<?php
							echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
								$alz_item['image'],
								array(
									'class' => 'news-events-program__img',
									'sizes' => '(min-width: 992px) 33vw, 85vw',
								)
							);
							?>
							<div class="news-events-program__body">
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="news-events-program__title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="news-events-program__text"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
								<?php
								echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
									$alz_item['link'],
									'btn-az news-events-program__btn',
									array(),
									alz_filled( $alz_item['title'] ) ? '<span class="visually-hidden"> ' . esc_html( sprintf( /* translators: %s: program title. */ __( 'for %s', 'alzaytuna' ), $alz_item['title'] ) ) . '</span>' : ''
								);
								?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="az-slider-nav news-events-nav news-events-nav--glass news-events-programs__nav">
					<div class="az-slider-nav__track" aria-hidden="true"><span class="az-slider-nav__thumb" data-pager-thumb></span></div>
					<div class="az-slider-nav__buttons">
						<button class="az-round-btn" type="button" data-direction="prev" data-pager-prev aria-label="<?php esc_attr_e( 'Previous page', 'alzaytuna' ); ?>"><?php echo $alz_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
						<button class="az-round-btn" type="button" data-direction="next" data-pager-next aria-label="<?php esc_attr_e( 'Next page', 'alzaytuna' ); ?>"><?php echo $alz_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?></button>
					</div>
					<p class="visually-hidden" data-pager-status aria-live="polite"></p>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
