<?php
/**
 * Fallback listing: posts page, archives and search results.
 *
 * The designed site lists news on the News & Events page; this keeps any
 * other listing WordPress may route to usable and on-brand.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search query. */
	$alz_title = sprintf( __( 'Search results for “%s”', 'alzaytuna' ), get_search_query() );
} elseif ( is_archive() ) {
	$alz_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$alz_title = single_post_title( '', false );
	$alz_title = $alz_title ? $alz_title : (string) alz_option( 'news_eyebrow' );
}

get_template_part(
	'template-parts/components/hero',
	null,
	array(
		'class'    => 'news-details-hero',
		'title_id' => 'listing-hero-title',
		'eyebrow'  => (string) alz_option( 'news_eyebrow' ),
		'title'    => $alz_title,
		'image'    => (int) alz_option( 'news_hero_image' ),
	)
);
?>
<section class="news-details-stories" aria-labelledby="listing-hero-title">
	<div class="az-container">
		<?php if ( have_posts() ) : ?>
			<ul class="az-listing">
				<?php
				while ( have_posts() ) :
					the_post();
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
									'sizes'    => '(min-width: 992px) 33vw, 100vw',
								)
							);
							?>
							<div class="news-details-story__body">
								<h2 class="news-details-story__title"><?php the_title(); ?></h2>
								<p class="news-details-story__text"><?php echo esc_html( alz_card_text() ); ?></p>
								<a class="az-link stretched-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'alzaytuna' ); ?><span class="visually-hidden">: <?php the_title(); ?></span> <span class="btn-az__arrow" aria-hidden="true">&rarr;</span></a>
							</div>
						</article>
					</li>
				<?php endwhile; ?>
			</ul>

			<?php
			the_posts_pagination(
				array(
					'class'     => 'az-pagination',
					'prev_text' => __( 'Previous', 'alzaytuna' ),
					'next_text' => __( 'Next', 'alzaytuna' ),
				)
			);
			?>
		<?php else : ?>
			<p class="az-body"><?php esc_html_e( 'Nothing found.', 'alzaytuna' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
