<?php
/**
 * Home: The Digital Library.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'library' );
if ( ! $alz ) {
	return;
}

$alz_cards = alz_rows( $alz );
?>
<section class="az-section--lg home-library" aria-labelledby="library-title">
	<div class="az-container">
		<div class="home-library__head">
			<div>
				<?php if ( alz_filled( $alz['eyebrow'] ) ) : ?>
					<p class="az-eyebrow home-library__eyebrow" data-reveal="up"><?php echo esc_html( $alz['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h2 class="az-display" id="library-title" data-reveal="up" data-reveal-delay="100"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>
			</div>
			<div class="home-library__intro">
				<?php if ( alz_filled( $alz['text'] ) ) : ?>
					<p class="az-body" data-reveal="up" data-reveal-delay="200"><?php echo alz_inline( $alz['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
				<?php endif; ?>
				<?php
				echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
					$alz['button'],
					'btn-az home-library__more',
					array(
						'data-reveal'       => 'up',
						'data-reveal-delay' => '300',
					)
				);
				?>
			</div>
		</div>

		<?php if ( $alz_cards ) : ?>
			<ul class="home-library__grid" data-reveal-stagger="150">
				<?php foreach ( $alz_cards as $alz_card ) : ?>
					<?php
					$alz_has_link = alz_link_ok( $alz_card['link'] );
					$alz_image    = alz_image(
						$alz_card['image'],
						array(
							'alt'   => '',
							'sizes' => '(min-width: 992px) 33vw, 100vw',
						)
					);
					?>
					<li class="library-card" data-reveal="up">
						<?php if ( $alz_has_link ) : ?>
							<a class="az-media az-zoom library-card__media" href="<?php echo esc_url( $alz_card['link']['url'] ); ?>" tabindex="-1" aria-hidden="true"><?php echo $alz_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?></a>
						<?php else : ?>
							<div class="az-media az-zoom library-card__media"><?php echo $alz_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?></div>
						<?php endif; ?>
						<?php if ( alz_filled( $alz_card['text'] ) ) : ?>
							<p class="library-card__text"><?php echo alz_inline( $alz_card['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
						<?php endif; ?>
						<?php echo alz_button( $alz_card['link'], 'az-cta library-card__cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
