<?php
/**
 * Full-viewport page hero.
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type string      $class    Extra hero class (e.g. about-hero).
 *     @type string      $title_id ID of the <h1>.
 *     @type string      $eyebrow  Label above the title.
 *     @type string      $title    Title; each line becomes a visual line.
 *     @type int         $image    Background attachment ID.
 *     @type array|null  $scroll   { label, target } scroll prompt.
 * }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'class'    => '',
		'title_id' => 'page-hero-title',
		'eyebrow'  => '',
		'title'    => '',
		'image'    => 0,
		'scroll'   => null,
	)
);
?>
<section class="<?php echo esc_attr( trim( 'az-hero ' . $args['class'] ) ); ?>" aria-labelledby="<?php echo esc_attr( $args['title_id'] ); ?>">
	<?php if ( $args['image'] ) : ?>
		<div class="az-hero__media" data-parallax="0.2">
			<?php
			echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
				$args['image'],
				array(
					'alt'           => '',
					'loading'       => false,
					'fetchpriority' => 'high',
					'sizes'         => '100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="az-hero__content">
		<?php if ( alz_filled( $args['eyebrow'] ) ) : ?>
			<p class="az-hero__eyebrow" data-reveal="up"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="az-hero__title" id="<?php echo esc_attr( $args['title_id'] ); ?>" data-reveal="up" data-reveal-delay="150">
			<?php echo alz_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?>
		</h1>
	</div>

	<?php if ( ! empty( $args['scroll']['label'] ) && ! empty( $args['scroll']['target'] ) ) : ?>
		<a class="az-hero__scroll" href="#<?php echo esc_attr( $args['scroll']['target'] ); ?>">
			<img src="<?php echo esc_url( alz_asset( 'images/icons/icon-scroll.svg' ) ); ?>" width="14" height="20" alt="">
			<span><?php echo esc_html( $args['scroll']['label'] ); ?></span>
		</a>
	<?php endif; ?>
</section>
