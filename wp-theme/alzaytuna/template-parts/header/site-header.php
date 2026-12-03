<?php
/**
 * Site header: brand, header actions and the primary navigation overlay.
 *
 * Behaviour (toggle, scroll state, hide-on-scroll) lives in assets/js/main.js.
 * The actions are printed twice (header bar + open menu), as in the design.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz_language = alz_option( 'header_language_link' );
$alz_actions  = '';

// The language switch only appears once both its label and URL are set.
if ( alz_link_ok( $alz_language ) ) {
	$alz_actions .= sprintf(
		'<a%1$s>%2$s</a>',
		alz_attrs(
			array_merge(
				array( 'class' => 'btn-az btn-az--outline' ),
				alz_link_attrs( $alz_language ),
				array(
					'lang'     => 'ar',
					'dir'      => 'rtl',
					'hreflang' => 'ar',
				)
			)
		),
		esc_html( $alz_language['title'] )
	);
}
$alz_actions .= alz_button( alz_option( 'header_cta' ), 'btn-az btn-az--lg' );

$alz_logo        = (int) alz_option( 'header_logo' );
$alz_logo_mobile = (int) alz_option( 'header_logo_mobile' );
$alz_logo_src    = $alz_logo ? wp_get_attachment_image_url( $alz_logo, 'medium' ) : alz_asset( 'images/common/logo.svg' );
$alz_logo_mobile = $alz_logo_mobile ? wp_get_attachment_image_url( $alz_logo_mobile, 'medium' ) : alz_asset( 'images/common/logo-light.svg' );
$alz_site_name   = get_bloginfo( 'name' );
?>
<header class="site-header" data-site-header>
	<div class="site-header__bar">
		<div class="az-container site-header__inner">
			<button class="site-header__toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav"
				data-label-open="<?php esc_attr_e( 'Menu', 'alzaytuna' ); ?>" data-label-close="<?php esc_attr_e( 'Close', 'alzaytuna' ); ?>">
				<span class="site-header__icon" aria-hidden="true"><?php echo alz_icon( 'menu', 18, 7, 'icon-menu' ) . alz_icon( 'close', 11, 11, 'icon-close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				<span class="site-header__label" data-nav-label><?php esc_html_e( 'Menu', 'alzaytuna' ); ?></span>
			</button>

			<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<picture>
					<source media="(max-width: 991.98px)" srcset="<?php echo esc_url( $alz_logo_mobile ); ?>">
					<img src="<?php echo esc_url( $alz_logo_src ); ?>" width="181" height="40"
						alt="<?php echo esc_attr( sprintf( /* translators: %s: site name. */ __( '%s — Home', 'alzaytuna' ), $alz_site_name ) ); ?>">
				</picture>
			</a>

			<div class="site-header__actions"><?php echo $alz_actions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></div>
		</div>
	</div>

	<nav class="site-nav" id="site-nav" data-site-nav aria-label="<?php esc_attr_e( 'Primary', 'alzaytuna' ); ?>" inert>
		<div class="site-nav__inner" data-lenis-prevent>
			<ul class="site-nav__list"><?php \AlZaytuna\Theme\Navigation\items( 'primary' ); ?></ul>
			<div class="site-nav__actions"><?php echo $alz_actions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></div>
		</div>
	</nav>
</header>
