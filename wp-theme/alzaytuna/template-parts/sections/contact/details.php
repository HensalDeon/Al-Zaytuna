<?php
/**
 * Contact: details card over the map. Values come from Site Settings →
 * Contact details; each row is skipped when its value is empty.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'details' );
if ( ! $alz ) {
	return;
}

$alz_address = (string) alz_option( 'contact_address' );
$alz_phone   = (string) alz_option( 'contact_phone' );
$alz_email   = (string) alz_option( 'contact_email' );
$alz_hours   = (string) alz_option( 'contact_hours' );

$alz_rows = array();

if ( alz_filled( $alz_address ) ) {
	$alz_rows[] = array(
		'icon'   => array( 'icon-location.svg', 24, 24, '' ),
		'label'  => $alz['address_label'],
		'value'  => '<address class="visit-map__value">' . alz_inline( $alz_address ) . '</address>',
		'center' => true,
	);
}
if ( alz_filled( $alz_phone ) ) {
	$alz_rows[] = array(
		'icon'  => array( 'icon-phone.svg', 20, 20, 'visit-map__icon--phone' ),
		'label' => $alz['phone_label'],
		'value' => sprintf(
			'<p class="visit-map__value"><a href="%s">%s</a></p>',
			esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $alz_phone ) ),
			esc_html( $alz_phone )
		),
	);
}
if ( is_email( $alz_email ) ) {
	$alz_rows[] = array(
		'icon'  => array( 'icon-mail.svg', 24, 24, '' ),
		'label' => $alz['email_label'],
		'value' => sprintf( '<p class="visit-map__value"><a href="%s">%s</a></p>', esc_url( 'mailto:' . $alz_email ), esc_html( $alz_email ) ),
	);
}
if ( alz_filled( $alz_hours ) ) {
	$alz_rows[] = array(
		'icon'  => array( 'icon-clock.svg', 21, 21, 'visit-map__icon--clock' ),
		'label' => $alz['hours_label'],
		'value' => '<p class="visit-map__value">' . alz_inline( $alz_hours ) . '</p>',
	);
}

$alz_map = alz_map_iframe( 'visit-map__frame' );
if ( ! $alz_rows && ! $alz_map ) {
	return;
}
?>
<section class="visit-map visit-map--card" aria-labelledby="contact-map-title">
	<h2 class="visually-hidden" id="contact-map-title"><?php echo esc_html( alz_filled( $alz['heading'] ) ? $alz['heading'] : __( 'Contact details and location', 'alzaytuna' ) ); ?></h2>

	<?php if ( $alz_map ) : ?>
		<div class="visit-map__canvas"><?php echo $alz_map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
	<?php endif; ?>

	<?php if ( $alz_rows ) : ?>
		<div class="visit-map__card-wrap">
			<div class="visit-map__card" data-reveal="up">
				<?php foreach ( $alz_rows as $alz_index => $alz_row ) : ?>
					<?php if ( $alz_index ) : ?>
						<span class="visit-map__divider" aria-hidden="true"></span>
					<?php endif; ?>
					<div class="visit-map__detail<?php echo ! empty( $alz_row['center'] ) ? ' visit-map__detail--center' : ''; ?>">
						<span class="<?php echo esc_attr( trim( 'visit-map__icon ' . $alz_row['icon'][3] ) ); ?>">
							<img src="<?php echo esc_url( alz_asset( 'images/icons/' . $alz_row['icon'][0] ) ); ?>" width="<?php echo (int) $alz_row['icon'][1]; ?>" height="<?php echo (int) $alz_row['icon'][2]; ?>" alt="" loading="lazy">
						</span>
						<div>
							<?php if ( alz_filled( $alz_row['label'] ) ) : ?>
								<h3 class="visit-map__label"><?php echo esc_html( $alz_row['label'] ); ?></h3>
							<?php endif; ?>
							<?php echo $alz_row['value']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built. ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
