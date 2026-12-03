<?php
/**
 * Souq: map + addresses beside the application form.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

$alz = alz_section( 'apply' );
if ( ! $alz ) {
	return;
}

$alz_map       = ! empty( $alz['show_map'] ) ? alz_map_iframe() : '';
$alz_addresses = ! empty( $alz['show_map'] ) ? alz_locations() : array();
$alz_pin       = esc_url( alz_asset( 'images/icons/icon-location-dark.svg' ) );
?>
<section class="campus-section campus-section--green souq-visit" id="apply" aria-labelledby="apply-title">
	<div class="az-container souq-visit__inner">
		<?php if ( $alz_map || $alz_addresses ) : ?>
			<div class="souq-visit__map" data-reveal="mask">
				<?php if ( $alz_map ) : ?>
					<div class="souq-visit__map-media"><?php echo $alz_map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></div>
				<?php endif; ?>
				<?php if ( $alz_addresses ) : ?>
					<div class="souq-visit__addresses">
						<?php foreach ( $alz_addresses as $alz_address ) : ?>
							<address class="souq-visit__address">
								<img src="<?php echo $alz_pin; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>" width="24" height="24" alt="">
								<span><?php echo $alz_address; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in alz_locations(). ?></span>
							</address>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<span class="souq-visit__rule" aria-hidden="true"></span>
		<?php endif; ?>

		<div class="souq-visit__form">
			<?php get_template_part( 'template-parts/sections/campus/form-head', null, array( 'section' => $alz ) ); ?>
		</div>
	</div>
</section>
