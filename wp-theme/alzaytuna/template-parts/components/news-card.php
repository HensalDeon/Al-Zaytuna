<?php
/**
 * News card (home slider): image, date + reading time, title, link.
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type WP_Post $post    Article.
 *     @type string  $variant compact|featured.
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz_post = get_post( $args['post'] ?? null );
if ( ! $alz_post ) {
	return;
}

$alz_variant = 'featured' === ( $args['variant'] ?? '' ) ? 'featured' : 'compact';
$alz_url     = get_permalink( $alz_post );
$alz_title   = get_the_title( $alz_post );
$alz_minutes = alz_reading_time( $alz_post );
?>
<article class="news-card news-card--<?php echo esc_attr( $alz_variant ); ?>" data-az-slide>
	<?php if ( has_post_thumbnail( $alz_post ) ) : ?>
		<a class="az-media az-zoom news-card__media" href="<?php echo esc_url( $alz_url ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
				$alz_post,
				'full',
				array(
					'alt'      => '',
					'decoding' => 'async',
					'sizes'    => 'featured' === $alz_variant ? '(min-width: 992px) 60vw, 90vw' : '(min-width: 992px) 30vw, 90vw',
				)
			);
			?>
		</a>
	<?php endif; ?>
	<div class="news-card__body">
		<p class="news-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $alz_post ) ); ?>"><?php echo esc_html( get_the_date( 'M d', $alz_post ) ); ?></time>
			&bull;
			<?php
			/* translators: %d: minutes. */
			echo esc_html( sprintf( _n( '%d min read', '%d min read', $alz_minutes, 'alzaytuna' ), $alz_minutes ) );
			?>
		</p>
		<h3 class="news-card__title"><a href="<?php echo esc_url( $alz_url ); ?>"><?php echo esc_html( $alz_title ); ?></a></h3>
		<?php
		echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
			array(
				'url'   => $alz_url,
				'title' => __( 'Read article', 'alzaytuna' ),
			),
			'az-cta',
			array(),
			'<span class="visually-hidden">: ' . esc_html( $alz_title ) . '</span>'
		);
		?>
	</div>
</article>
