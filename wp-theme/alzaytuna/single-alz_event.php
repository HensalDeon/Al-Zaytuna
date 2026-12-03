<?php
/**
 * Single event: article layout with the event's date (and time) under the title.
 *
 * @package AlZaytuna
 */

defined( 'ABSPATH' ) || exit;

use AlZaytuna\Theme\Events;

get_header();

while ( have_posts() ) :
	the_post();

	$alz_date = Events\date_of( get_the_ID() );
	$alz_time = trim( (string) alz_get( 'event_time' ) );
	$alz_meta = '';

	if ( $alz_date ) {
		$alz_meta = sprintf(
			'<time datetime="%1$s">%2$s</time>',
			esc_attr( $alz_date->format( 'Y-m-d' ) ),
			esc_html( wp_date( get_option( 'date_format' ), $alz_date->getTimestamp() ) )
		);
		if ( '' !== $alz_time ) {
			$alz_meta .= ' &middot; ' . esc_html( $alz_time );
		}
	}

	get_template_part( 'template-parts/sections/article/hero' );
	get_template_part( 'template-parts/sections/article/body', null, array( 'meta' => $alz_meta ) );
	get_template_part( 'template-parts/sections/article/related' );
endwhile;

get_footer();
