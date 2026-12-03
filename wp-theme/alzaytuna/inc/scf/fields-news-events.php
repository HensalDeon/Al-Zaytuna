<?php
/**
 * Field group: News & Events page template.
 *
 * The calendar and the stories slider are fed by Events and News posts; the
 * fields here only hold their headings and settings.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\SCF;

defined( 'ABSPATH' ) || exit;

/**
 * Register the News & Events field group.
 */
function register_news_events_fields(): void {
	$p = 'news_events';

	register_group(
		'group_alz_news_events',
		__( 'News & Events page', 'alzaytuna' ),
		array_merge(
			section(
				$p,
				'calendar',
				__( 'Live Calendar', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s ),
					array(
						text(
							$s,
							'empty',
							__( 'Text for a month without events', 'alzaytuna' ),
							array( 'instructions' => __( 'Events are managed under Events in the admin menu.', 'alzaytuna' ) )
						),
					)
				)
			),
			section(
				$p,
				'stories',
				__( 'News & Stories', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						text( $s, 'toggle_label', __( '“View all” button label', 'alzaytuna' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
						field(
							$s,
							'count',
							'number',
							__( 'Number of articles', 'alzaytuna' ),
							array(
								'default_value' => 8,
								'min'           => 1,
								'max'           => 48,
								'instructions'  => __( 'Latest news articles (sticky posts first).', 'alzaytuna' ),
								'wrapper'       => array( 'width' => 50 ),
							)
						),
					)
				)
			),
			section(
				$p,
				'programs',
				__( 'Volunteer programs', 'alzaytuna' ),
				static fn( string $s ): array => array_merge(
					head( $s, false ),
					array(
						text( $s, 'toggle_label', __( '“View all” button label', 'alzaytuna' ) ),
						cards( $s, __( 'Programs', 'alzaytuna' ) ),
					)
				)
			)
		),
		for_template( 'news-events' )
	);
}
add_action( 'alz_register_fields', __NAMESPACE__ . '\\register_news_events_fields' );
