<?php
/**
 * Site footer, newsletter form and floating chat button.
 *
 * All copy comes from Site Settings → Footer; quick links from the "Footer
 * quick links" menu. Accordion behaviour (mobile) lives in main.js.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz_title     = (string) alz_option( 'footer_title' );
$alz_lead      = (string) alz_option( 'footer_lead' );
$alz_address   = (string) alz_option( 'footer_address' );
$alz_visit     = (string) alz_option( 'footer_visit_text' );
$alz_email     = (string) alz_option( 'footer_email' );
$alz_form      = alz_form( alz_option( 'footer_newsletter_form' ), 'site-footer__form' );
$alz_social    = alz_social_links( 'footer' );
$alz_legal     = alz_option( 'footer_legal_link' );
$alz_copyright = str_replace( '{year}', wp_date( 'Y' ), (string) alz_option( 'footer_copyright' ) );
$alz_image     = alz_option( 'footer_image' );
$alz_chat      = alz_option( 'chat_link' );
$alz_chevron   = sprintf( '<img class="site-footer__chevron" src="%s" width="6" height="9" alt="">', esc_url( alz_asset( 'images/icons/icon-chevron.svg' ) ) );

// Natural icon widths at 15px tall, as in the design.
$alz_icon_widths = array(
	'linkedin' => 16,
	'x'        => 20,
);

// No legal link set: use WordPress's privacy policy page once it is published.
if ( ! alz_link_ok( $alz_legal ) && get_privacy_policy_url() ) {
	$alz_legal = array(
		'title'  => get_the_title( (int) get_option( 'wp_page_for_privacy_policy' ) ),
		'url'    => get_privacy_policy_url(),
		'target' => '',
	);
}
?>
<footer class="site-footer">
	<div class="az-container site-footer__intro">
		<img class="site-footer__emblem" src="<?php echo esc_url( alz_asset( 'images/common/emblem.svg' ) ); ?>" width="50" height="49" alt="" loading="lazy" data-reveal="zoom">
		<?php if ( alz_filled( $alz_title ) ) : ?>
			<h2 class="site-footer__title" data-reveal="up"><?php echo esc_html( $alz_title ); ?></h2>
		<?php endif; ?>
		<?php if ( alz_filled( $alz_lead ) ) : ?>
			<p class="site-footer__lead" data-reveal="up" data-reveal-delay="100"><?php echo alz_inline( $alz_lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
		<?php endif; ?>
	</div>

	<div class="site-footer__grid">
		<section class="site-footer__col site-footer__col--visit" aria-labelledby="footer-visit-title">
			<h3 class="site-footer__heading" id="footer-visit-title">
				<button class="site-footer__toggle" type="button" data-footer-toggle aria-expanded="true" aria-controls="footer-visit">
					<?php echo esc_html( (string) alz_option( 'footer_visit_heading' ) ); ?> <?php echo $alz_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?>
				</button>
			</h3>
			<div class="site-footer__panel" id="footer-visit">
				<div class="site-footer__panel-inner">
					<div class="site-footer__panel-body">
						<?php if ( alz_filled( $alz_address ) ) : ?>
							<address class="site-footer__address"><?php echo alz_inline( $alz_address ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></address>
						<?php endif; ?>
						<?php if ( alz_filled( $alz_visit ) ) : ?>
							<p class="site-footer__desc"><?php echo alz_inline( $alz_visit ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses. ?></p>
						<?php endif; ?>
						<?php if ( is_email( $alz_email ) ) : ?>
							<a class="site-footer__email" href="<?php echo esc_url( 'mailto:' . $alz_email ); ?>"><?php echo esc_html( $alz_email ); ?> <span aria-hidden="true">&rarr;</span></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="site-footer__col is-collapsed" aria-labelledby="footer-links-title">
			<h3 class="site-footer__heading" id="footer-links-title">
				<button class="site-footer__toggle" type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-links">
					<?php echo esc_html( (string) alz_option( 'footer_links_heading' ) ); ?> <?php echo $alz_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above. ?>
				</button>
			</h3>
			<div class="site-footer__panel" id="footer-links">
				<div class="site-footer__panel-inner">
					<nav class="site-footer__panel-body" aria-label="<?php esc_attr_e( 'Footer', 'alzaytuna' ); ?>">
						<ul class="site-footer__links"><?php \AlZaytuna\Theme\Navigation\items( 'footer' ); ?></ul>
					</nav>
				</div>
			</div>
		</section>

		<section class="site-footer__col" aria-labelledby="footer-newsletter-title">
			<h3 class="site-footer__heading">
				<span class="site-footer__heading--static" id="footer-newsletter-title"><?php echo esc_html( (string) alz_option( 'footer_newsletter_heading' ) ); ?></span>
			</h3>
			<?php echo $alz_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output. ?>
		</section>
	</div>

	<div class="site-footer__bottom">
		<div class="site-footer__cell site-footer__cell--social">
			<?php if ( $alz_social ) : ?>
				<ul class="site-footer__social">
					<?php foreach ( $alz_social as $alz_link ) : ?>
						<li>
							<a href="<?php echo esc_url( $alz_link['url'] ); ?>" aria-label="<?php echo esc_attr( $alz_link['label'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo alz_icon( $alz_link['network'], $alz_icon_widths[ $alz_link['network'] ] ?? 15, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="site-footer__cell site-footer__cell--legal">
			<?php
			if ( alz_link_ok( $alz_legal ) ) {
				printf( '<a%s>%s</a>', alz_attrs( array_merge( array( 'class' => 'site-footer__legal' ), alz_link_attrs( $alz_legal ) ) ), esc_html( $alz_legal['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alz_attrs escapes.
			}
			?>
		</div>
		<div class="site-footer__cell site-footer__cell--copy">
			<?php if ( alz_filled( $alz_copyright ) ) : ?>
				<p><?php echo esc_html( $alz_copyright ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $alz_image || alz_link_ok( alz_option( 'footer_cta' ) ) ) : ?>
		<div class="site-footer__aerial">
			<?php
			echo alz_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
				$alz_image,
				array(
					'class'         => 'site-footer__aerial-img',
					'loading'       => 'lazy',
					'sizes'         => '100vw',
					'data-parallax' => '0.08',
				)
			);
			echo alz_button( alz_option( 'footer_cta' ), 'btn-az btn-az--light', array( 'data-reveal' => 'up' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
			?>
		</div>
	<?php endif; ?>
</footer>

<?php
if ( alz_link_ok( $alz_chat ) ) {
	printf(
		'<a%1$s>%2$s</a>',
		alz_attrs( array_merge( array( 'class' => 'az-chat' ), alz_link_attrs( $alz_chat ), array( 'aria-label' => $alz_chat['title'] ) ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alz_attrs escapes.
		alz_icon( 'chat', 25, 25 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
	);
}
