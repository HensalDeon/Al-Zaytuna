<?php
/**
 * Home: News & Events — latest three articles (featured + two compact).
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'news' );
if ( ! $alz ) {
	return;
}

$alz_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => false,
		'no_found_rows'       => true,
	)
);

// Sticky posts are prepended on top of posts_per_page; keep three.
$alz_posts = array_slice( $alz_query->posts, 0, 3 );
if ( ! $alz_posts ) {
	return;
}

$alz_featured = array_shift( $alz_posts );
?>
<section class="az-section--lg home-news" aria-labelledby="news-title">
	<div class="az-container">
		<h2 class="az-display home-news__title" id="news-title" data-reveal="up"><?php echo esc_html( (string) $alz['heading'] ); ?></h2>

		<div class="az-slider home-news__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
			<div class="az-slider__track home-news__grid" data-az-slider-track>
				<?php if ( $alz_posts ) : ?>
					<div class="home-news__list">
						<?php
						foreach ( $alz_posts as $alz_post ) {
							get_template_part(
								'template-parts/components/news-card',
								null,
								array(
									'post'    => $alz_post,
									'variant' => 'compact',
								)
							);
						}
						?>
					</div>
				<?php endif; ?>

				<?php
				get_template_part(
					'template-parts/components/news-card',
					null,
					array(
						'post'    => $alz_featured,
						'variant' => 'featured',
					)
				);
				?>
			</div>

			<div class="home-news__controls">
				<button class="az-diamond-btn" type="button" data-direction="prev" data-az-slider-prev aria-label="<?php esc_attr_e( 'Previous article', 'alzaytuna' ); ?>">
					<span aria-hidden="true">&larr;</span>
				</button>
				<button class="az-diamond-btn" type="button" data-direction="next" data-az-slider-next aria-label="<?php esc_attr_e( 'Next article', 'alzaytuna' ); ?>">
					<span aria-hidden="true">&rarr;</span>
				</button>
			</div>
		</div>
	</div>
</section>
