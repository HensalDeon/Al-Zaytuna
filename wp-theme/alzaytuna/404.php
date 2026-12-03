<?php
/**
 * Not found.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/components/hero',
	null,
	array(
		'class'    => 'news-details-hero',
		'title_id' => 'not-found-title',
		'eyebrow'  => __( 'Page not found', 'alzaytuna' ),
		'title'    => __( 'The page you are looking for has moved or no longer exists.', 'alzaytuna' ),
		'image'    => (int) alz_option( 'news_hero_image' ),
	)
);
?>
<section class="az-intro" aria-label="<?php esc_attr_e( 'Page not found', 'alzaytuna' ); ?>">
	<div class="az-container">
		<div class="az-intro__inner">
			<?php
			echo alz_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
				array(
					'url'   => home_url( '/' ),
					'title' => __( 'Back to the home page', 'alzaytuna' ),
				),
				'btn-az'
			);
			?>
		</div>
	</div>
</section>
<?php
get_footer();
