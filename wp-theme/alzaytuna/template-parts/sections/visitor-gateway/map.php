<?php
/**
 * Visitor Gateway: map strip with the site addresses.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'map' );
if ( ! $alz ) {
	return;
}

$alz_map       = alz_map_iframe( 'visit-map__frame' );
$alz_addresses = alz_locations();
if ( ! $alz_map && ! $alz_addresses ) {
	return;
}

$alz_pin = esc_url( alz_asset( 'images/icons/icon-location-light.svg' ) );
?>
<section class="visit-map visit-map--strip" aria-labelledby="visitor-map-title">
	<h2 class="visually-hidden" id="visitor-map-title"><?php echo esc_html( alz_filled( $alz['heading'] ) ? $alz['heading'] : __( 'How to find us', 'alzaytuna' ) ); ?></h2>

	<?php if ( $alz_map ) : ?>
		<div class="visit-map__canvas"><?php echo $alz_map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
	<?php endif; ?>

	<?php if ( $alz_addresses ) : ?>
		<div class="visit-map__strip">
			<?php foreach ( $alz_addresses as $alz_index => $alz_address ) : ?>
				<?php if ( $alz_index ) : ?>
					<span class="visit-map__divider" aria-hidden="true"></span>
				<?php endif; ?>
				<address class="visit-map__place" data-reveal="up"<?php echo $alz_index ? ' data-reveal-delay="' . (int) min( $alz_index * 100, 400 ) . '"' : ''; ?>>
					<img src="<?php echo $alz_pin; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" width="24" height="24" alt="" loading="lazy">
					<span><?php echo $alz_address; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in alz_locations(). ?></span>
				</address>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
