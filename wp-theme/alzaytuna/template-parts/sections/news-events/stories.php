<?php
/**
 * News & Events: News & Stories — latest articles, expandable to a grid.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'stories' );
if ( ! $alz ) {
	return;
}

$alz_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) ( $alz['count'] ? $alz['count'] : 8 ) ),
		'ignore_sticky_posts' => false,
		'no_found_rows'       => true,
	)
);

if ( ! $alz_query->have_posts() ) {
	return;
}

$alz_toggle = alz_filled( $alz['toggle_label'] )
	? sprintf(
		'<button class="btn-az btn-az--light news-events-head__cta" type="button" data-expand-toggle aria-controls="news-stories-list" aria-expanded="false" data-reveal="up" data-reveal-delay="200">%s <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></button>',
		esc_html( $alz['toggle_label'] )
	)
	: '';
?>
<section class="news-events-section news-events-latest" id="news-stories" aria-labelledby="news-events-latest-title">
	<div class="az-container">
		<?php
		alz_section_head(
			$alz,
			array(
				'class'       => 'news-events-head news-events-head--wide',
				'title_class' => 'az-display news-events-head__title',
				'title_id'    => 'news-events-latest-title',
				'text_class'  => 'az-body news-events-head__text',
				'button'      => $alz_toggle,
			)
		);
		?>

		<div class="az-slider news-events-stories" id="news-stories-list" data-az-slider data-reveal="up" data-reveal-delay="100">
			<ul class="az-slider__track news-events-track news-events-stories__track news-events-animate" data-az-slider-track>
				<?php
				while ( $alz_query->have_posts() ) :
					$alz_query->the_post();
					?>
					<li class="news-events-story">
						<a class="news-events-story__link az-zoom" href="<?php the_permalink(); ?>">
							<?php
							the_post_thumbnail(
								'full',
								array(
									'class'    => 'news-events-story__img',
									'alt'      => '',
									'decoding' => 'async',
									'sizes'    => '(min-width: 992px) 33vw, 85vw',
								)
							);
							?>
							<div class="news-events-story__body">
								<h3 class="news-events-story__title"><?php the_title(); ?></h3>
								<p class="news-events-story__text"><?php echo esc_html( alz_card_text() ); ?></p>
								<span class="news-events-story__more"><?php esc_html_e( 'Read more', 'alzaytuna' ); ?> <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></span>
							</div>
						</a>
					</li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>

			<?php
			alz_slider_nav(
				array(
					'class' => 'news-events-nav news-events-stories__nav',
					'prev'  => __( 'Previous story', 'alzaytuna' ),
					'next'  => __( 'Next story', 'alzaytuna' ),
				)
			);
			?>
		</div>
	</div>
</section>
