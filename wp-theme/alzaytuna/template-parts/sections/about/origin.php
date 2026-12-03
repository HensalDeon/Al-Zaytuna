<?php
/**
 * About: Origin Story timeline.
 *
 * A milestone with a card title or text gets the shaded image with the card
 * overlay (the first milestone in the design).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'origin' );
if ( ! $alz ) {
	return;
}

$alz_items = alz_rows( $alz );
?>
<section class="about-origin" aria-labelledby="about-origin-title">
	<div class="about-origin__pattern" aria-hidden="true" data-parallax="0.05"></div>

	<div class="az-container about-origin__inner">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'       => 'about-origin__head',
				'title_class' => 'az-display about-origin__title',
				'title_id'    => 'about-origin-title',
				'text_class'  => 'az-body about-origin__text',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<ol class="about-origin__timeline">
				<?php foreach ( $alz_items as $alz_item ) : ?>
					<?php $alz_card = alz_filled( $alz_item['title'] ) || alz_filled( $alz_item['text'] ); ?>
					<li class="about-origin__step">
						<div class="az-media about-origin__media<?php echo $alz_card ? ' about-origin__media--shade' : ''; ?>" data-reveal="mask">
							<?php echo alz_image( $alz_item['image'], array( 'sizes' => '(min-width: 992px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup. ?>
							<?php if ( $alz_card ) : ?>
								<div class="about-origin__card">
									<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
										<h3 class="about-origin__card-title"><?php echo esc_html( $alz_item['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
										<p class="az-body"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
						<?php if ( alz_filled( $alz_item['year'] ) ) : ?>
							<p class="about-origin__year" data-reveal="up"><?php echo esc_html( $alz_item['year'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
