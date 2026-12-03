<?php
/**
 * Article body: title, divider, optional meta line and the editor content.
 *
 * @package AlZaytuna
 *
 * @var array $args {
 *     @type bool   $show_title Print the title as the section heading.
 *     @type string $meta       Meta line (already escaped), e.g. event date.
 * }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'show_title' => true,
		'meta'       => '',
	)
);
?>
<section class="news-details-article"<?php echo $args['show_title'] ? ' aria-labelledby="news-details-article-title"' : ' aria-label="' . esc_attr( get_the_title() ) . '"'; ?>>
	<div class="az-container">
		<article <?php post_class( 'news-details-article__inner' ); ?>>
			<?php if ( $args['show_title'] ) : ?>
				<h2 class="az-display news-details-article__title" id="news-details-article-title" data-reveal="up"><?php the_title(); ?></h2>
				<hr class="az-divider" data-reveal="fade" data-reveal-delay="100">
			<?php endif; ?>
			<?php if ( $args['meta'] ) : ?>
				<p class="news-details-article__meta" data-reveal="up" data-reveal-delay="120"><?php echo $args['meta']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by caller. ?></p>
			<?php endif; ?>
			<div class="az-body az-prose news-details-article__body" data-reveal="up" data-reveal-delay="150">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="az-prose__pages" aria-label="' . esc_attr__( 'Article pages', 'alzaytuna' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</article>
	</div>
</section>
