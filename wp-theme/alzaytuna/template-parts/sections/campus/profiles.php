<?php
/**
 * Campus: people slider (Souq artisans, Madrassah faculty).
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type string $name   Section field name.
 *     @type string $anchor Section id.
 *     @type string $prev   Previous button label.
 *     @type string $next   Next button label.
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( $args['name'] );
if ( ! $alz ) {
	return;
}

$alz_items    = alz_rows( $alz );
$alz_title_id = $args['anchor'] . '-title';
?>
<section class="campus-section campus-section--mist" id="<?php echo esc_attr( $args['anchor'] ); ?>" aria-labelledby="<?php echo esc_attr( $alz_title_id ); ?>">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'campus-head',
				'title_id'     => $alz_title_id,
				'button_class' => 'btn-az btn-az--navy',
			)
		);
		?>

		<?php if ( $alz_items ) : ?>
			<div class="az-slider campus-slider campus-slider--profiles" data-az-slider data-reveal="up" data-reveal-delay="100">
				<ul class="az-slider__track" data-az-slider-track>
					<?php foreach ( $alz_items as $alz_item ) : ?>
						<li>
							<article class="campus-profile">
								<?php
								echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
									$alz_item['image'],
									array(
										'class' => 'campus-profile__photo',
										'alt'   => '',
										'sizes' => '268px',
									),
									'medium_large'
								);
								?>
								<?php if ( alz_filled( $alz_item['title'] ) ) : ?>
									<h3 class="campus-profile__name"><?php echo esc_html( $alz_item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['role'] ) ) : ?>
									<p class="campus-profile__role"><?php echo esc_html( $alz_item['role'] ); ?></p>
								<?php endif; ?>
								<?php if ( alz_filled( $alz_item['text'] ) ) : ?>
									<p class="az-body"><?php echo alz_inline( $alz_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
								<?php endif; ?>
								<?php echo alz_button( $alz_item['link'], 'az-link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				alz_slider_nav(
					array(
						'class' => 'campus-nav',
						'prev'  => $args['prev'],
						'next'  => $args['next'],
						'arrow' => 'icon-arrow-navy.svg',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
