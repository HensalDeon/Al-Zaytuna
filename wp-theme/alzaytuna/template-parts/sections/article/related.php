<?php
/**
 * "News & Stories" slider under articles (Site Settings → News articles).
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type int[] $exclude Post IDs to leave out (the current article).
 *     @type int   $count   Number of articles.
 * }
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'news_related', 'option' );
if ( ! $alz ) {
	return;
}

$alz_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) ( $args['count'] ?? 8 ),
		'post__not_in'        => array_map( 'intval', (array) ( $args['exclude'] ?? array() ) ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- small, bounded list.
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $alz_query->have_posts() ) {
	return;
}
?>
<section class="news-details-stories" aria-labelledby="news-details-stories-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'        => 'news-details-stories__head',
				'title_id'     => 'news-details-stories-title',
				'text_class'   => 'az-body news-details-stories__text',
				'button_class' => 'btn-az btn-az--light news-details-stories__btn',
			)
		);
		?>

		<div class="az-slider news-details-stories__slider" data-az-slider data-reveal="up" data-reveal-delay="100">
			<ul class="az-slider__track news-details-stories__track" data-az-slider-track>
				<?php
				while ( $alz_query->have_posts() ) :
					$alz_query->the_post();
					?>
					<li>
						<article class="news-details-story az-zoom">
							<?php
							the_post_thumbnail(
								'full',
								array(
									'class'    => 'news-details-story__img',
									'alt'      => '',
									'decoding' => 'async',
									'sizes'    => '(min-width: 992px) 33vw, 85vw',
								)
							);
							?>
							<div class="news-details-story__body">
								<h3 class="news-details-story__title"><?php the_title(); ?></h3>
								<p class="news-details-story__text"><?php echo esc_html( alz_card_text() ); ?></p>
								<a class="az-link stretched-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'alzaytuna' ); ?><span class="visually-hidden">: <?php the_title(); ?></span> <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></a>
							</div>
						</article>
					</li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>

			<?php
			alz_slider_nav(
				array(
					'class' => 'news-details-stories__nav',
					'prev'  => __( 'Previous stories', 'alzaytuna' ),
					'next'  => __( 'Next stories', 'alzaytuna' ),
				)
			);
			?>
		</div>
	</div>
</section>
