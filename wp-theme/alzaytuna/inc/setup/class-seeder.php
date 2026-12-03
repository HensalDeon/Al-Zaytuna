<?php
/**
 * Starter content.
 *
 * Builds the site exactly as the approved static design: pages with their
 * templates, every field filled with the design copy, images imported into
 * the Media Library, Contact Form 7 forms, sample news and events, menus and
 * the static front page.
 *
 * Safe to run more than once:
 * - pages, forms, menus, posts and events are created only when missing;
 * - a field is written only while it is still empty, so nothing an editor
 *   has changed is ever overwritten;
 * - imported images are remembered and reused.
 *
 * Run from Appearance → Starter content, or `wp alzaytuna seed`.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Setup;

use AlZaytuna\Theme\PostTypes;
use AlZaytuna\Theme\SCF;
use AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Starter content seeder.
 */
final class Seeder {

	public const OPTION_DONE        = 'alz_seeded_version';
	private const OPTION_IMAGES     = 'alz_seed_attachments';
	private const OPTION_FORMS      = 'alz_seed_forms';
	private const SEED_META         = '_alz_seed';
	private const TAGLINE           = 'Where heritage lives, knowledge grows, and culture gathers.';
	private const COPY              = 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences. Lined with boutiques, cafés, and essential services, it creates a lively destination where culture, community, and commerce come';
	private const COPY_SHORT        = 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences.';
	private const COPY_CARD         = 'The Souq celebrates the spirit of traditional markets through contemporary design and';
	private const COPY_FEATURE      = 'The Souq celebrates the spirit of traditional';
	private const COPY_FEATURE_TEXT = 'and curated experiences. Lined with boutiques, cafés, and essential services, it creates a lively destination where culture, community, and commerce come';

	/**
	 * Messages for the report.
	 *
	 * @var string[]
	 */
	private array $log = array();

	/**
	 * Page IDs by template id.
	 *
	 * @var array<string,int>
	 */
	private array $pages = array();

	/**
	 * Form IDs by key.
	 *
	 * @var array<string,int>
	 */
	private array $forms = array();

	/**
	 * Fields written during this run.
	 *
	 * @var int
	 */
	private int $written = 0;

	/**
	 * Run every step and return the report.
	 *
	 * @return string[]
	 */
	public function run(): array {
		if ( ! SCF\is_active() ) {
			return array( __( 'Secure Custom Fields is not active: install and activate it, then run this again.', 'alzaytuna' ) );
		}

		$this->prepare();
		$this->permalinks();
		$this->clean_default_content();
		$this->create_pages();
		$this->create_forms();
		$venue = $this->venue();
		$this->create_news();
		$this->create_events( $venue );
		$this->fill_settings();
		$this->fill_pages( $venue );
		$this->create_menus();
		$this->front_page();

		update_option( self::OPTION_DONE, ALZ_THEME_VERSION, false );
		$this->log[] = __( 'Done.', 'alzaytuna' );

		return $this->log;
	}

	/* ---------------------------------------------------------------------
	 * Environment
	 * ------------------------------------------------------------------ */

	/**
	 * Load media APIs and lift limits (image sub-sizes take a while).
	 */
	private function prepare(): void {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

		wp_raise_memory_limit( 'image' );
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 900 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged -- one-off admin task.
		}
	}

	/**
	 * Pretty permalinks (the design's links and anchors assume them).
	 */
	private function permalinks(): void {
		if ( '' !== (string) get_option( 'permalink_structure' ) ) {
			return;
		}

		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
		$this->log[] = __( 'Permalinks set to “Post name”.', 'alzaytuna' );
	}

	/**
	 * Trash WordPress's untouched sample post and page so they never show up
	 * in the news sliders or menus.
	 */
	private function clean_default_content(): void {
		$samples = array(
			'post' => array( 'hello-world', 'Welcome to WordPress' ),
			'page' => array( 'sample-page', 'This is an example page' ),
		);

		foreach ( $samples as $type => [ $slug, $needle ] ) {
			$post = get_page_by_path( $slug, OBJECT, $type );
			if ( $post && 'publish' === $post->post_status && str_contains( $post->post_content, $needle ) ) {
				wp_trash_post( $post->ID );
				/* translators: %s: post title. */
				$this->log[] = sprintf( __( 'Moved the default “%s” to the trash.', 'alzaytuna' ), $post->post_title );
			}
		}
	}

	/* ---------------------------------------------------------------------
	 * Pages
	 * ------------------------------------------------------------------ */

	/**
	 * Designed pages: title, slug and meta description (excerpt).
	 *
	 * @return array<string, array{0:string, 1:string, 2:string}>
	 */
	private function page_definitions(): array {
		return array(
			'home'            => array( 'Home', 'home', 'AlZaytuna Complex in Abu Dhabi brings together worship, learning, culture and community — a living replica of the 9th century AlZaytuna Mosque of Tunis.' ),
			'about'           => array( 'About us', 'about', 'Discover the vision and origin story of AlZaytuna Complex in Abu Dhabi — where heritage lives, knowledge grows, and culture gathers.' ),
			'mosque'          => array( 'The Mosque', 'mosque', 'The Mosque of AlZaytuna — where heritage lives, knowledge grows, and culture gathers. Discover its history, prayer times, visitor etiquette, gallery and events.' ),
			'souq'            => array( 'The Souq', 'souq', 'The Souq at AlZaytuna Complex — a vibrant marketplace of boutiques, cafés, artisans and essential services, with retail leasing opportunities.' ),
			'madrassah'       => array( 'The Madrassah', 'madrassah', 'The Madrassah at AlZaytuna Complex — courses and programs, qualified faculty and admissions for students of every generation.' ),
			'library'         => array( 'Library', 'library', 'Explore the AlZaytuna Complex library — browse the collection, download PDF books and listen to audio lectures where heritage lives and knowledge grows.' ),
			'news-events'     => array( 'News & Events', 'news-events', 'Stay up to date with AlZaytuna Complex — the live events calendar, news and stories, and volunteer programmes.' ),
			'visitor-gateway' => array( 'Visitor Gateway', 'visitor-gateway', 'Plan your visit to AlZaytuna Complex in Abu Dhabi — visitor etiquette, school and group visits, directions and answers to frequently asked questions.' ),
			'contact'         => array( 'Contact', 'contact', 'Contact AlZaytuna Complex in Abu Dhabi — apply for a programme, find our address, phone, email and working hours, or follow us on social media.' ),
		);
	}

	/**
	 * Existing page using a template (any status), or 0.
	 *
	 * @param string $file Template file.
	 */
	private function find_page( string $file ): int {
		$ids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Create missing designed pages.
	 */
	private function create_pages(): void {
		$order = 0;
		foreach ( $this->page_definitions() as $id => [ $title, $slug, $excerpt ] ) {
			$file = Templates\file( $id );
			$page = $this->find_page( $file );

			if ( ! $page ) {
				$page = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $title,
						'post_name'    => $slug,
						'post_excerpt' => $excerpt,
						'menu_order'   => $order,
					),
					true
				);
				if ( is_wp_error( $page ) ) {
					$this->log[] = $page->get_error_message();
					continue;
				}
				update_post_meta( $page, '_wp_page_template', $file );
				/* translators: %s: page title. */
				$this->log[] = sprintf( __( 'Created page “%s”.', 'alzaytuna' ), $title );
			}

			$this->pages[ $id ] = (int) $page;
			++$order;
		}
	}

	/* ---------------------------------------------------------------------
	 * Contact Form 7
	 * ------------------------------------------------------------------ */

	/**
	 * Create the design's forms (markup and classes match the templates).
	 */
	private function create_forms(): void {
		if ( ! \AlZaytuna\Theme\CF7\is_active() ) {
			$this->log[] = __( 'Contact Form 7 is not active: forms were skipped. Activate it and run this again.', 'alzaytuna' );
			return;
		}

		$stored = (array) get_option( self::OPTION_FORMS, array() );

		foreach ( $this->form_definitions() as $key => $definition ) {
			$existing = (int) ( $stored[ $key ] ?? 0 );
			if ( $existing && 'wpcf7_contact_form' === get_post_type( $existing ) ) {
				$this->forms[ $key ] = $existing;
				continue;
			}

			$form = \WPCF7_ContactForm::get_template( array( 'title' => $definition['title'] ) );

			$mail                       = $form->prop( 'mail' );
			$mail['recipient']          = '[_site_admin_email]';
			$mail['subject']            = $definition['subject'];
			$mail['body']               = $definition['body'] . "\n\n-- \nSent from [_site_title] ([_site_url])";
			$mail['additional_headers'] = 'Reply-To: [' . $definition['reply_to'] . ']';

			$messages                 = $form->prop( 'messages' );
			$messages['mail_sent_ok'] = $definition['success'];

			$form->set_properties(
				array(
					'form'     => $definition['form'],
					'mail'     => $mail,
					'messages' => $messages,
				)
			);

			$id = (int) $form->save();
			if ( $id ) {
				$this->forms[ $key ] = $id;
				$stored[ $key ]      = $id;
				/* translators: %s: form title. */
				$this->log[] = sprintf( __( 'Created form “%s”.', 'alzaytuna' ), $definition['title'] );
			}
		}

		update_option( self::OPTION_FORMS, $stored, false );
	}

	/**
	 * Form templates, mail and success messages.
	 *
	 * @return array<string, array<string,string>>
	 */
	private function form_definitions(): array {
		$campus = static function ( string $prefix, string $button, array $programs ): string {
			$options = implode( ' ', array_map( static fn( string $p ): string => '"' . $p . '"', $programs ) );

			return <<<CF7
<div class="campus-form__row campus-form__row--split">
	<div class="campus-form__field">
		<label class="visually-hidden" for="{$prefix}-first-name">First name</label>
		[text* first-name id:{$prefix}-first-name class:campus-input autocomplete:given-name placeholder "Enter your First Name"]
	</div>
	<div class="campus-form__field">
		<label class="visually-hidden" for="{$prefix}-last-name">Last name</label>
		[text* last-name id:{$prefix}-last-name class:campus-input autocomplete:family-name placeholder "Enter your Last Name"]
	</div>
</div>

<div class="campus-form__phone">
	<span class="campus-form__prefix" aria-hidden="true">+971</span>
	<div class="campus-form__field">
		<label class="visually-hidden" for="{$prefix}-phone">Phone number (+971)</label>
		[tel* phone id:{$prefix}-phone class:campus-input autocomplete:tel-national placeholder "Enter your phone number"]
	</div>
</div>

<div class="campus-form__field">
	<label class="visually-hidden" for="{$prefix}-email">Email address</label>
	[email* email id:{$prefix}-email class:campus-input autocomplete:email placeholder "Enter your email id"]
</div>

<div class="campus-form__field">
	<label class="visually-hidden" for="{$prefix}-program">Program</label>
	[select* program id:{$prefix}-program class:campus-input first_as_label "Choose your program" {$options}]
</div>

[alz_submit class:{$button} "Submit form"]
CF7;
		};

		$application_body = "Name: [first-name] [last-name]\nPhone: +971 [phone]\nEmail: [email]\nProgram: [program]";

		return array(
			'newsletter' => array(
				'title'    => 'Newsletter',
				'subject'  => '[_site_title]: new newsletter subscriber',
				'body'     => "Name: [your-name]\nEmail: [your-email]",
				'reply_to' => 'your-email',
				'success'  => 'Thank you for subscribing.',
				'form'     => <<<'CF7'
<div class="az-field">
	<label class="visually-hidden" for="newsletter-name">Name</label>
	[text* your-name id:newsletter-name class:az-field__input autocomplete:name placeholder "Enter your Name"]
</div>
<div class="az-field">
	<label class="visually-hidden" for="newsletter-email">Email address</label>
	[email* your-email id:newsletter-email class:az-field__input autocomplete:email placeholder "Enter your Email Address"]
</div>
<div>
	[alz_submit class:btn-az--light "Subscribe Now"]
</div>
CF7
				,
			),
			'contact'    => array(
				'title'    => 'Application form (Contact)',
				'subject'  => '[_site_title]: new application — [program]',
				'body'     => "Name: [first-name] [last-name]\nPhone: [country-code] [phone]\nEmail: [email]\nProgramme: [program]",
				'reply_to' => 'email',
				'success'  => 'Thank you — your application has been received. We will be in touch shortly.',
				'form'     => <<<'CF7'
<div class="contact-form__row contact-form__row--names">
	<div class="az-field">
		<label class="visually-hidden" for="apply-first-name">First name</label>
		[text* first-name id:apply-first-name class:az-field__input class:contact-form__input autocomplete:given-name placeholder "Enter your First Name"]
	</div>
	<div class="az-field">
		<label class="visually-hidden" for="apply-last-name">Last name</label>
		[text* last-name id:apply-last-name class:az-field__input class:contact-form__input autocomplete:family-name placeholder "Enter your Last Name"]
	</div>
</div>

<div class="contact-form__row contact-form__row--phone">
	<div class="az-field">
		<label class="visually-hidden" for="apply-country-code">Country code</label>
		[select country-code id:apply-country-code class:az-field__input class:contact-form__input class:contact-form__select class:contact-form__select--code "+971" "+966" "+965" "+974" "+973" "+968" "+20" "+44" "+1"]
	</div>
	<div class="az-field">
		<label class="visually-hidden" for="apply-phone">Phone number</label>
		[tel* phone id:apply-phone class:az-field__input class:contact-form__input autocomplete:tel-national placeholder "Enter your phone number"]
	</div>
</div>

<div class="az-field">
	<label class="visually-hidden" for="apply-email">Email address</label>
	[email* email id:apply-email class:az-field__input class:contact-form__input autocomplete:email placeholder "Enter your email id"]
</div>

<div class="az-field">
	<label class="visually-hidden" for="apply-program">Programme</label>
	[select* program id:apply-program class:az-field__input class:contact-form__input class:contact-form__select class:contact-form__select--program first_as_label "Choose your program" "Guided visit" "School & group visit" "Madrassah programme" "Digital Library membership"]
</div>

<div>
	[alz_submit class:btn-az--light class:btn-az--block class:contact-form__submit "Submit form"]
</div>
CF7
				,
			),
			'souq'       => array(
				'title'    => 'Application form (Souq leasing)',
				'subject'  => '[_site_title]: new Souq leasing application — [program]',
				'body'     => $application_body,
				'reply_to' => 'email',
				'success'  => 'Thank you — your application has been received. We will be in touch shortly.',
				'form'     => $campus( 'souq', 'btn-az--white', array( 'Retail unit', 'Food & beverage', 'Artisan kiosk' ) ),
			),
			'madrassah'  => array(
				'title'    => 'Application form (Madrassah)',
				'subject'  => '[_site_title]: new Madrassah application — [program]',
				'body'     => $application_body,
				'reply_to' => 'email',
				'success'  => 'Thank you — your application has been received. We will be in touch shortly.',
				'form'     => $campus( 'madrassah', 'btn-az--light', array( "Qur'an Memorisation", 'Arabic Language', 'Islamic Studies' ) ),
			),
		);
	}

	/* ---------------------------------------------------------------------
	 * News and events
	 * ------------------------------------------------------------------ */

	/**
	 * Venue for the Mosque events section.
	 */
	private function venue(): int {
		$term = term_exists( 'mosque', PostTypes\VENUE );
		if ( ! $term ) {
			$term = wp_insert_term( 'Mosque', PostTypes\VENUE, array( 'slug' => 'mosque' ) );
		}
		return is_array( $term ) ? (int) $term['term_id'] : 0;
	}

	/**
	 * Whether seeded content of a post type already exists.
	 *
	 * @param string $post_type Post type.
	 */
	private function has_seeded( string $post_type ): bool {
		return (bool) get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => self::SEED_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		);
	}

	/**
	 * Article body in block markup (the design's two long paragraphs).
	 */
	private function article_content(): string {
		$paragraph = '<!-- wp:paragraph --><p>' . esc_html( str_repeat( self::COPY . ' ', 6 ) ) . '</p><!-- /wp:paragraph -->';
		return $paragraph . "\n\n" . $paragraph;
	}

	/**
	 * Sample news articles (the home page's three plus the listing cards).
	 */
	private function create_news(): void {
		if ( $this->has_seeded( 'post' ) ) {
			return;
		}

		$articles = array(
			array( 'AlZaytuna Center Prepares to Welcome Visitors', '2026-08-10 09:00:00', 'home/news-featured.jpg', 'The AlZaytuna complex at dusk' ),
			array( 'Construction progress nears completion', '2026-08-08 09:00:00', 'home/news-1.jpg', 'Construction progress at the AlZaytuna complex' ),
			array( 'Introducing the Madrassah and library spaces', '2026-08-05 09:00:00', 'home/news-2.jpg', 'Inside the Madrassah and library spaces' ),
		);
		for ( $i = 1; $i <= 5; $i++ ) {
			$articles[] = array( 'Origin Story', sprintf( '2026-07-%02d 09:00:00', 30 - $i * 4 ), 'shared/origin-story.jpg', 'Arched colonnade of the mosque' );
		}

		foreach ( $articles as [ $title, $date, $image, $alt ] ) {
			$post = wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $title,
					'post_date'     => $date,
					'post_date_gmt' => get_gmt_from_date( $date ),
					'post_excerpt'  => self::COPY_CARD,
					'post_content'  => $this->article_content(),
					'meta_input'    => array( self::SEED_META => 1 ),
				),
				true
			);
			if ( ! is_wp_error( $post ) ) {
				set_post_thumbnail( $post, $this->image( $image, $alt ) );
			}
		}

		$this->log[] = __( 'Created 8 sample news articles (replace or delete them under News).', 'alzaytuna' );
	}

	/**
	 * Sample events spread over the coming weeks, half of them at the Mosque.
	 *
	 * @param int $venue Mosque venue term ID.
	 */
	private function create_events( int $venue ): void {
		if ( $this->has_seeded( PostTypes\EVENT ) ) {
			return;
		}

		$today = new \DateTimeImmutable( 'today', wp_timezone() );
		$image = $this->image( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' );

		foreach ( array( 1, 3, 5, 8, 11, 14, 18, 22, 27, 32, 38, 45 ) as $index => $offset ) {
			$at_mosque = 2 !== $index % 3;
			$event     = wp_insert_post(
				array(
					'post_type'    => PostTypes\EVENT,
					'post_status'  => 'publish',
					'post_title'   => $at_mosque ? 'Worshipping' : 'The Souq celebrates the spirit of traditional markets',
					'post_excerpt' => self::COPY_SHORT,
					'post_content' => $this->article_content(),
					'meta_input'   => array( self::SEED_META => 1 ),
				),
				true
			);
			if ( is_wp_error( $event ) ) {
				continue;
			}

			set_post_thumbnail( $event, $image );
			update_field( 'field_alz_event_event_date', $today->modify( "+{$offset} days" )->format( 'Ymd' ), $event );
			update_field( 'field_alz_event_event_summary', self::COPY_SHORT, $event );
			if ( $at_mosque && $venue ) {
				wp_set_object_terms( $event, array( $venue ), PostTypes\VENUE );
			}
		}

		$this->log[] = __( 'Created 12 sample events over the next seven weeks, 8 of them at the Mosque (Events in the admin menu).', 'alzaytuna' );
	}

	/* ---------------------------------------------------------------------
	 * Field values
	 * ------------------------------------------------------------------ */

	/**
	 * Fill a field group's empty fields.
	 *
	 * @param string               $group   Group key.
	 * @param array<string, mixed> $values  Values by top-level field name (sub-values by name).
	 * @param int|string           $post_id Post ID or 'option'.
	 * @return int Fields written.
	 */
	private function fill( string $group, array $values, $post_id ): int {
		$fields = array();
		foreach ( (array) acf_get_fields( $group ) as $field ) {
			if ( '' !== $field['name'] ) {
				$fields[ $field['name'] ] = $field;
			}
		}

		$written = 0;
		foreach ( $values as $name => $value ) {
			if ( ! isset( $fields[ $name ] ) ) {
				/* translators: 1: field name, 2: group key. */
				$this->log[] = sprintf( __( 'Unknown field “%1$s” in %2$s (skipped).', 'alzaytuna' ), $name, $group );
				continue;
			}

			$field = $fields[ $name ];

			// Never overwrite content an editor has entered.
			if ( $this->has_content( $field, get_field( $field['key'], $post_id, false ) ) ) {
				continue;
			}

			if ( null !== $value && update_field( $field['key'], $value, $post_id ) ) {
				++$written;
			}
		}

		$this->written += $written;
		return $written;
	}

	/**
	 * Whether a stored (unformatted) value holds editor content.
	 *
	 * SCF returns a field's default for values never saved, so defaults are
	 * not content: groups are judged by sub-fields that differ from their
	 * default (the section "Show" toggle, a count of 8, an anchor id…).
	 *
	 * @param array<string,mixed> $field Field definition.
	 * @param mixed               $value Unformatted value.
	 */
	private function has_content( array $field, $value ): bool {
		if ( 'group' !== $field['type'] || ! is_array( $value ) ) {
			return alz_filled( $value );
		}

		foreach ( (array) ( $field['sub_fields'] ?? array() ) as $sub_field ) {
			$sub_value = $value[ $sub_field['key'] ] ?? $value[ $sub_field['name'] ] ?? null;
			$default   = $sub_field['default_value'] ?? '';

			$is_default = is_scalar( $default ) && '' !== (string) $default
				&& ( null === $sub_value || is_scalar( $sub_value ) )
				&& (string) $default === (string) $sub_value;

			if ( 'true_false' === $sub_field['type'] || $is_default ) {
				continue;
			}
			if ( $this->has_content( $sub_field, $sub_value ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Import a bundled image into the Media Library once; returns its ID.
	 *
	 * @param string $relative Path under assets/images/.
	 * @param string $alt      Alternative text.
	 */
	private function image( string $relative, string $alt = '' ): int {
		$map = (array) get_option( self::OPTION_IMAGES, array() );
		if ( ! empty( $map[ $relative ] ) && 'attachment' === get_post_type( (int) $map[ $relative ] ) ) {
			return (int) $map[ $relative ];
		}

		$source = ALZ_THEME_DIR . '/assets/images/' . $relative;
		if ( ! is_readable( $source ) ) {
			/* translators: %s: file path. */
			$this->log[] = sprintf( __( 'Image not found: %s', 'alzaytuna' ), $relative );
			return 0;
		}

		// media_handle_sideload() moves the file, so hand it a temporary copy.
		$tmp = wp_tempnam( basename( $source ) );
		copy( $source, $tmp );

		$id = media_handle_sideload(
			array(
				'name'     => 'alzaytuna-' . str_replace( '/', '-', $relative ),
				'tmp_name' => $tmp,
			),
			0,
			null,
			array( 'post_title' => $alt ? $alt : pathinfo( $relative, PATHINFO_FILENAME ) )
		);

		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			/* translators: 1: file path, 2: error. */
			$this->log[] = sprintf( __( 'Could not import %1$s: %2$s', 'alzaytuna' ), $relative, $id->get_error_message() );
			return 0;
		}

		if ( $alt ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		}

		$map[ $relative ] = $id;
		update_option( self::OPTION_IMAGES, $map, false );

		return (int) $id;
	}

	/**
	 * Link value to a designed page (relative URL, so it survives the move
	 * from Local to staging and production).
	 *
	 * @param string $title    Label.
	 * @param string $template Template id.
	 * @param string $hash     Optional #anchor.
	 * @return array{title:string, url:string, target:string}
	 */
	private function link( string $title, string $template, string $hash = '' ): array {
		$url = isset( $this->pages[ $template ] ) ? wp_make_link_relative( (string) get_permalink( $this->pages[ $template ] ) ) : '';
		return array(
			'title'  => $title,
			'url'    => $url . $hash,
			'target' => '',
		);
	}

	/**
	 * Link value to an anchor on the same page.
	 *
	 * @param string $title Label.
	 * @param string $hash  #anchor.
	 * @return array{title:string, url:string, target:string}
	 */
	private function anchor( string $title, string $hash ): array {
		return array(
			'title'  => $title,
			'url'    => $hash,
			'target' => '',
		);
	}

	/**
	 * Repeat a row n times.
	 *
	 * @param array<string,mixed> $row   Row.
	 * @param int                 $times Count.
	 * @return array<int, array<string,mixed>>
	 */
	private function rows( array $row, int $times ): array {
		return array_fill( 0, $times, $row );
	}

	/**
	 * Site Settings.
	 */
	private function fill_settings(): void {
		$address = "Palm Jebel Ali\nDubai, UAE\nLorem Ipsum\n983452";

		$this->fill(
			'group_alz_site_settings',
			array(
				// The Arabic button stays empty (hidden) until the Arabic site is confirmed.
				'header_cta'                => $this->link( 'Plan your visit', 'visitor-gateway' ),
				'footer_title'              => 'A Legacy Reimagined for Abu Dhabi',
				'footer_lead'               => 'Inspired by the timeless spirit of AlZaytuna, the complex brings together worship, learning, culture, and community within a contemporary destination designed to serve generations to come.',
				'footer_visit_heading'      => 'Visit',
				'footer_email'              => 'info@alzaytunacomplex.ae',
				'footer_address'            => "AlZaytuna Complex\nAbu Dhabi, United Arab Emirates",
				'footer_visit_text'         => 'A destination for worship, education, culture, and community.',
				'footer_links_heading'      => 'Quick links',
				'footer_newsletter_heading' => 'Stay connected',
				'footer_newsletter_form'    => $this->forms['newsletter'] ?? 0,
				'footer_copyright'          => '© {year} AlZaytuna Complex. All Rights Reserved.',
				'footer_image'              => $this->image( 'common/footer-aerial.jpg', 'Aerial rendering of the AlZaytuna Complex in Abu Dhabi' ),
				'footer_cta'                => $this->link( 'Plan your visit', 'visitor-gateway' ),
				'chat_link'                 => $this->link( 'Chat with us', 'contact' ),
				'contact_address'           => $address,
				'contact_hours'             => "Monday - Friday\n08:00 AM to 05:00 PM",
				'contact_phone'             => '+971 21 2342 543',
				'contact_email'             => 'info@alzaytunacomplex.ae',
				'map_query'                 => 'AlZaytuna Complex, Abu Dhabi',
				'locations'                 => $this->rows( array( 'address' => $address ), 2 ),
				'social_links'              => array(
					array(
						'network'    => 'linkedin',
						'url'        => 'https://www.linkedin.com/',
						'label'      => '',
						'in_footer'  => 1,
						'on_contact' => 0,
					),
					array(
						'network'    => 'instagram',
						'url'        => 'https://www.instagram.com/',
						'label'      => '',
						'in_footer'  => 1,
						'on_contact' => 1,
					),
					array(
						'network'    => 'x',
						'url'        => 'https://x.com/',
						'label'      => '',
						'in_footer'  => 1,
						'on_contact' => 0,
					),
					array(
						'network'    => 'facebook',
						'url'        => 'https://www.facebook.com/',
						'label'      => '',
						'in_footer'  => 0,
						'on_contact' => 1,
					),
					array(
						'network'    => 'whatsapp',
						'url'        => 'https://wa.me/971212342543',
						'label'      => 'Whatsapp',
						'in_footer'  => 0,
						'on_contact' => 1,
					),
				),
				'news_eyebrow'              => 'News & Events',
				'news_hero_title'           => self::TAGLINE,
				'news_hero_image'           => $this->image( 'news/hero.jpg', '' ),
				'news_related'              => array(
					'enabled' => 1,
					'heading' => 'News & Stories',
					'text'    => self::COPY,
					'button'  => $this->link( 'View all', 'news-events' ),
				),
			),
			'option'
		);
	}

	/**
	 * Every designed page's hero and sections.
	 *
	 * @param int $venue Mosque venue term ID.
	 */
	private function fill_pages( int $venue ): void {
		$heroes = array(
			'home'            => array( 'A living replica of the', "9th century AlZaytuna\nMosque of Tunis", 'home/hero.jpg' ),
			'about'           => array( 'About us', self::TAGLINE, 'about/hero.jpg' ),
			'mosque'          => array( 'The mosque', self::TAGLINE, 'mosque/hero.jpg' ),
			'souq'            => array( 'The Souq', self::TAGLINE, 'shared/hero-prayer-rug.jpg' ),
			'madrassah'       => array( 'The Madrassah', self::TAGLINE, 'shared/hero-prayer-rug.jpg' ),
			'library'         => array( 'The Library', self::TAGLINE, 'library/hero.jpg' ),
			'news-events'     => array( 'News & Events', self::TAGLINE, 'news/hero.jpg' ),
			'visitor-gateway' => array( 'Visitor Gateway', self::TAGLINE, 'visitor-gateway/hero.jpg' ),
			'contact'         => array( 'Contact', self::TAGLINE, 'contact/hero.jpg' ),
		);

		foreach ( $heroes as $id => [ $eyebrow, $title, $image ] ) {
			if ( empty( $this->pages[ $id ] ) ) {
				continue;
			}
			$this->fill(
				'group_alz_hero',
				array(
					'hero_eyebrow' => $eyebrow,
					'hero_title'   => $title,
					'hero_image'   => $this->image( $image ),
				),
				$this->pages[ $id ]
			);
		}

		$sections = array(
			'home'            => array( 'group_alz_home', $this->home() ),
			'about'           => array( 'group_alz_about', $this->about() ),
			'mosque'          => array( 'group_alz_mosque', $this->mosque( $venue ) ),
			'souq'            => array( 'group_alz_souq', $this->souq() ),
			'madrassah'       => array( 'group_alz_madrassah', $this->madrassah() ),
			'library'         => array( 'group_alz_library', $this->library() ),
			'news-events'     => array( 'group_alz_news_events', $this->news_events() ),
			'visitor-gateway' => array( 'group_alz_visitor_gateway', $this->visitor_gateway() ),
			'contact'         => array( 'group_alz_contact', $this->contact() ),
		);

		foreach ( $sections as $id => [ $group, $values ] ) {
			if ( ! empty( $this->pages[ $id ] ) ) {
				$this->fill( $group, $values, $this->pages[ $id ] );
			}
		}

		$this->log[] = $this->written
			/* translators: %d: number of fields. */
			? sprintf( _n( 'Filled %d empty field with the design content.', 'Filled %d empty fields with the design content.', $this->written, 'alzaytuna' ), $this->written )
			: __( 'Every field already has content: nothing was overwritten.', 'alzaytuna' );
	}

	/**
	 * Home page values.
	 *
	 * @return array<string,mixed>
	 */
	private function home(): array {
		$library_card = fn( string $image, string $alt, string $text, string $label ): array => array(
			'image' => $this->image( $image, $alt ),
			'text'  => $text,
			'link'  => $this->link( $label, 'library' ),
		);

		return array(
			'home_scroll_label' => 'Scroll to learn more',
			'vision'            => array(
				'enabled' => 1,
				'eyebrow' => 'The Vision',
				'heading' => 'A living environment shaped by faith, knowledge, and community',
				'button'  => $this->link( 'Explore the Complex', 'about' ),
				'image'   => $this->image( 'home/vision.jpg', 'The AlZaytuna mosque building illuminated at dusk' ),
			),
			'mosque'            => array(
				'enabled' => 1,
				'eyebrow' => 'At the heart of the complex',
				'heading' => 'The Mosque of AlZaytuna',
				'text'    => 'A place of prayer and reflection, rooted in tradition and designed for stillness and <span lang="ar">حضور</span>. A space shaped by devotion, open through the rhythm of daily prayers. Step inside for reflection, presence, and a moment set apart from the world outside.',
				'slides'  => array(
					$this->image( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' ),
					$this->image( 'home/mosque-reflection.jpg', 'Arched colonnade in the mosque courtyard' ),
				),
				'caption' => "Spaces of Prayer\n& Reflection",
			),
			'souq'              => array(
				'enabled' => 1,
				'eyebrow' => 'A vibrant marketplace experience',
				'heading' => 'The Souq',
				'text'    => 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences. Lined with boutiques, cafés, and essential services, it creates a lively destination where culture, community, and commerce come together seamlessly.',
				'button'  => $this->link( 'Discover More', 'souq' ),
				'image'   => $this->image( 'home/souq.jpg', 'Souq atrium with an octagonal skylight above the shops' ),
			),
			'madrassah'         => array(
				'enabled' => 1,
				'eyebrow' => 'Learning for every generation',
				'heading' => 'The Madrassah',
				'text'    => 'A place dedicated to nurturing a deep understanding of Islamic knowledge through structured religious education. The Madrassah provides a supportive learning environment where students of all ages can strengthen their faith, develop sound understanding, and build a lifelong connection with Islamic teachings under the guidance of qualified scholars.',
				'button'  => $this->link( 'Discover More', 'madrassah' ),
				'image'   => $this->image( 'home/madrassah.jpg', 'Madrassah courtyard with striped arches and a fountain' ),
			),
			'experience'        => array(
				'enabled'    => 1,
				'heading'    => "Experience\nAlZaytuna",
				'background' => $this->image( 'home/experience-bg.jpg' ),
				'image'      => $this->image( 'home/experience-inner.jpg', 'A worshipper walking through a tree-lined courtyard towards the prayer hall' ),
				'button'     => $this->link( 'Plan your visit', 'visitor-gateway' ),
			),
			'library'           => array(
				'enabled' => 1,
				'eyebrow' => 'Knowledge without boundaries',
				'heading' => 'The Digital Library',
				'text'    => 'A curated collection of Islamic literature, scholarly works, and digital resources designed to make authentic knowledge more accessible. Supporting learners of every generation, the Digital Library encourages exploration, research, and lifelong learning.',
				'button'  => $this->link( 'Discover More', 'library' ),
				'items'   => array(
					$library_card( 'home/library-student.jpg', 'A student studying in the library', 'Course materials, foundational texts, study guides, and scholarly references.', 'Explore as a Student' ),
					$library_card( 'home/library-worshipper.jpg', 'A worshipper reading the Qur’an', "Qur'an, Hadith, duas, sermons, prayer guidance, and spiritual reading.", 'Explore as a Worshipper' ),
					$library_card( 'home/library-tourist.jpg', 'A visitor browsing the library collection', 'Academic journals, manuscripts, historical archives, and scholarly publications.', 'Explore as a Tourist' ),
				),
			),
			'news'              => array(
				'enabled' => 1,
				'heading' => 'News & Events',
			),
		);
	}

	/**
	 * About page values.
	 *
	 * @return array<string,mixed>
	 */
	private function about(): array {
		$interior = $this->image( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' );

		return array(
			'vision' => array(
				'enabled' => 1,
				'heading' => 'Our Vision',
				'text'    => self::COPY,
				'items'   => $this->rows(
					array(
						'image'   => $interior,
						'caption' => self::COPY_SHORT,
					),
					4
				),
			),
			'origin' => array(
				'enabled' => 1,
				'heading' => 'Origin Story',
				'text'    => self::COPY,
				'items'   => array_merge(
					array(
						array(
							'image' => $interior,
							'year'  => '1943',
							'title' => 'Origin Story',
							'text'  => self::COPY,
						),
					),
					$this->rows(
						array(
							'image' => $interior,
							'year'  => '1943',
							'title' => '',
							'text'  => '',
						),
						3
					)
				),
			),
			'cta'    => array(
				'enabled'     => 1,
				'heading'     => 'Where heritage lives, knowledge grows',
				'text'        => self::COPY,
				'button'      => $this->link( 'Plan your visit', 'visitor-gateway' ),
				'image_start' => $interior,
				'image_end'   => $interior,
			),
		);
	}

	/**
	 * Mosque page values.
	 *
	 * @param int $venue Mosque venue term ID.
	 * @return array<string,mixed>
	 */
	private function mosque( int $venue ): array {
		$interior = $this->image( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' );

		return array(
			'history'   => array(
				'enabled' => 1,
				'heading' => 'Our History',
				'text'    => self::COPY,
			),
			'stories'   => array(
				'enabled' => 1,
				'heading' => 'Origin Stories',
				'items'   => $this->rows(
					array(
						'image' => $interior,
						'title' => 'Origin Story',
						'text'  => self::COPY,
					),
					3
				),
			),
			'prayer'    => array(
				'enabled' => 1,
				'heading' => 'Prayer Times',
				'text'    => self::COPY,
				'items'   => $this->rows(
					array(
						'title' => 'Worshipping',
						'time'  => '10:00:00',
						'note'  => 'GST',
						'text'  => self::COPY_SHORT,
						'image' => $interior,
					),
					5
				),
			),
			'etiquette' => array(
				'enabled' => 1,
				'heading' => 'Visitor Etiquette',
				'text'    => self::COPY,
				'items'   => $this->rows(
					array(
						'icon'  => 0,
						'title' => self::COPY_FEATURE,
						'text'  => self::COPY_FEATURE_TEXT,
					),
					6
				),
			),
			'gallery'   => array(
				'enabled' => 1,
				'heading' => 'Gallery',
				'text'    => self::COPY,
				// A gallery holds each image once, so vary the design's repeated photo.
				'images'  => array(
					$interior,
					$this->image( 'home/mosque-reflection.jpg', 'Arched colonnade in the mosque courtyard' ),
					$this->image( 'shared/origin-story.jpg', 'Arched colonnade of the mosque' ),
					$this->image( 'home/vision.jpg', 'The AlZaytuna mosque building illuminated at dusk' ),
					$this->image( 'mosque/hero.jpg', 'The mosque' ),
				),
			),
			'events'    => array(
				'enabled' => 1,
				'heading' => 'Our Events',
				'text'    => self::COPY,
				'venue'   => $venue,
				'count'   => 8,
			),
		);
	}

	/**
	 * Campus gallery (Souq, Madrassah).
	 *
	 * @param string $button_target Template id for the button.
	 * @return array<string,mixed>
	 */
	private function campus_gallery( string $button_target ): array {
		return array(
			'enabled' => 1,
			'heading' => 'Gallery',
			'text'    => self::COPY,
			'button'  => $this->link( 'Explore more', $button_target ),
			'images'  => array(
				$this->image( 'shared/gallery-fresco.jpg', 'Baroque ceiling fresco of figures among clouds' ),
				$this->image( 'shared/gallery-abstract-paint.jpg', 'Close-up of thick, colourful paint strokes' ),
				$this->image( 'shared/gallery-mural.jpg', 'Street mural of a face with pale blue eyes' ),
				$this->image( 'shared/gallery-castle.jpg', 'Watercolour of a hilltop castle' ),
				$this->image( 'shared/gallery-statue.jpg', 'Marble statue of David framed by a stone arch' ),
			),
		);
	}

	/**
	 * Campus people slider rows.
	 *
	 * @param string $link_label Link label.
	 * @param string $text       Card text.
	 * @return array<int, array<string,mixed>>
	 */
	private function campus_people( string $link_label, string $text ): array {
		return $this->rows(
			array(
				'image' => $this->image( 'shared/faculty-portrait.jpg', 'Portrait' ),
				'title' => 'Worshipping',
				'role'  => 'The Souq celebrates the',
				'text'  => $text,
				'link'  => $this->link( $link_label, 'contact' ),
			),
			6
		);
	}

	/**
	 * Souq page values.
	 *
	 * @return array<string,mixed>
	 */
	private function souq(): array {
		$shop = fn( string $image, string $alt ): array => array(
			'image' => $this->image( $image, $alt ),
			'title' => 'Origin Story',
			'text'  => 'The Souq celebrates the spirit of traditional markets through contemporary.',
			'link'  => $this->link( 'View now', 'visitor-gateway' ),
		);

		$shops = array(
			$shop( 'souq/shop-prayer-beads.jpg', "Open Qur'an with amber prayer beads on a mustard cloth" ),
			$shop( 'souq/shop-dates.jpg', "Qur'an beside a bowl of dates on a dark table" ),
			$shop( 'souq/shop-flag.jpg', 'White flag with Arabic calligraphy against misty mountains' ),
			$shop( 'souq/shop-crescent.jpg', "Red Qur'an with dates and a gold crescent ornament" ),
		);

		return array(
			'shops'    => array(
				'enabled' => 1,
				'heading' => 'Shop Directory',
				'text'    => self::COPY,
				'button'  => $this->anchor( 'Meet all faculties', '#artisans' ),
				'items'   => array_merge( $shops, array_slice( $shops, 0, 2 ) ),
			),
			'artisans' => array(
				'enabled' => 1,
				'heading' => 'Our Artisans',
				'text'    => self::COPY,
				'button'  => $this->link( 'Meet all faculties', 'contact' ),
				'items'   => $this->campus_people( 'Explore Artisan', self::COPY_SHORT ),
			),
			'gallery'  => $this->campus_gallery( 'news-events' ),
			'leasing'  => array(
				'enabled' => 1,
				'heading' => 'Leasing',
				'text'    => self::COPY,
				'button'  => $this->anchor( 'View leasing listings', '#apply' ),
				'items'   => $this->rows(
					array(
						'icon'  => 0,
						'title' => self::COPY_FEATURE,
						'text'  => self::COPY_FEATURE_TEXT,
						'link'  => $this->link( 'Read more', 'contact' ),
					),
					6
				),
			),
			'apply'    => array(
				'enabled'  => 1,
				'heading'  => 'Application Form',
				'text'     => self::COPY,
				'form'     => $this->forms['souq'] ?? 0,
				'show_map' => 1,
			),
		);
	}

	/**
	 * Madrassah page values.
	 *
	 * @return array<string,mixed>
	 */
	private function madrassah(): array {
		$interior = $this->image( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' );

		return array(
			'courses'    => array(
				'enabled' => 1,
				'heading' => 'Courses & Programs',
				'text'    => self::COPY,
				'button'  => $this->anchor( 'Meet all faculties', '#faculty' ),
				'items'   => $this->rows(
					array(
						'image' => $interior,
						'title' => 'Origin Story',
						'text'  => self::COPY,
						'link'  => $this->anchor( 'Explore course', '#apply' ),
					),
					3
				),
			),
			'faculty'    => array(
				'enabled' => 1,
				'heading' => 'Our Faculty',
				'text'    => self::COPY,
				'button'  => $this->link( 'Meet all faculties', 'contact' ),
				'items'   => $this->campus_people( 'View profile', self::COPY ),
			),
			'admissions' => array(
				'enabled' => 1,
				'heading' => 'Admissions',
				'text'    => self::COPY,
				'button'  => $this->anchor( 'Apply now', '#apply' ),
				'image'   => $interior,
			),
			'gallery'    => $this->campus_gallery( 'news-events' ),
			'apply'      => array(
				'enabled' => 1,
				'heading' => 'Application Form',
				'text'    => self::COPY,
				'form'    => $this->forms['madrassah'] ?? 0,
			),
		);
	}

	/**
	 * Library page values.
	 *
	 * @return array<string,mixed>
	 */
	private function library(): array {
		$books = array(
			array( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' ),
			array( 'shared/misty-forest-book.jpg', 'An open book resting before a misty forested valley' ),
			array( 'shared/bookshop-open-book.jpg', 'An open book suspended in a dimly lit, book-lined shop' ),
		);

		$pdfs = array();
		foreach ( array_merge( $books, $books ) as [ $image, $alt ] ) {
			$pdfs[] = array(
				'image' => $this->image( $image, $alt ),
				'title' => 'Origin Story',
				'text'  => 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences. Lined with boutiques, cafés, and essential services, it creates a lively destination where culture, community, and commerce',
				'file'  => '',
			);
		}

		return array(
			'browse'   => array(
				'enabled' => 1,
				'heading' => 'Browse Library',
				'text'    => self::COPY,
				'button'  => $this->link( 'Visit Library', 'visitor-gateway' ),
				'items'   => $this->rows(
					array(
						'image' => $this->image( 'shared/origin-story.jpg', 'Arched colonnade of the mosque' ),
						'title' => 'Origin Story',
						'text'  => self::COPY_CARD,
						'link'  => $this->anchor( 'Origin Story', '#pdf-downloads' ),
					),
					4
				),
			),
			'pdfs'     => array(
				'enabled' => 1,
				'heading' => 'PDF Downloads',
				'text'    => self::COPY,
				'items'   => $pdfs,
			),
			'lectures' => array(
				'enabled' => 1,
				'heading' => 'Audio Lectures',
				'text'    => self::COPY,
				'items'   => $this->rows(
					array(
						'image' => $this->image( 'library/audio-lecture-cover.png', '' ),
						'title' => self::COPY_FEATURE,
						'text'  => self::COPY_FEATURE_TEXT,
						'audio' => '',
						'url'   => '',
					),
					8
				),
			),
		);
	}

	/**
	 * News & Events page values.
	 *
	 * @return array<string,mixed>
	 */
	private function news_events(): array {
		$images = array(
			array( 'shared/misty-forest-book.jpg', 'An open book resting before a misty forested valley' ),
			array( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' ),
			array( 'shared/bookshop-open-book.jpg', 'An open book suspended in a dimly lit, book-lined shop' ),
		);

		$programs = array();
		for ( $i = 0; $i < 18; $i++ ) {
			[ $image, $alt ] = $images[ $i % 3 ];
			$programs[]      = array(
				'image' => $this->image( $image, $alt ),
				'title' => 'Origin Story',
				'text'  => 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences. Lined with boutiques,',
				'link'  => $this->link( 'Register now', 'contact' ),
			);
		}

		return array(
			'calendar' => array(
				'enabled' => 1,
				'heading' => 'Live Calendar',
				'text'    => self::COPY,
				'empty'   => 'No events scheduled this month.',
			),
			'stories'  => array(
				'enabled'      => 1,
				'heading'      => 'News & Stories',
				'text'         => self::COPY,
				'toggle_label' => 'View all',
				'count'        => 8,
			),
			'programs' => array(
				'enabled'      => 1,
				'heading'      => 'Volunteer programs',
				'text'         => self::COPY,
				'toggle_label' => 'View all programs',
				'items'        => $programs,
			),
		);
	}

	/**
	 * Visitor Gateway page values.
	 *
	 * @return array<string,mixed>
	 */
	private function visitor_gateway(): array {
		$plan = array(
			array( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' ),
			array( 'shared/misty-forest-book.jpg', 'An open book held up in front of a misty forested valley' ),
			array( 'shared/bookshop-open-book.jpg', 'An open book floating between towering library shelves' ),
			array( 'shared/mosque-interior.jpg', 'Prayer hall with marble columns and crystal chandeliers' ),
			array( 'shared/misty-forest-book.jpg', 'An open book held up in front of a misty forested valley' ),
		);

		$groups = array(
			array( 'visitor-gateway/groups-library-study.jpg', 'Students reading at desks in a sunlit library', 'Explore more' ),
			array( 'visitor-gateway/groups-school-trip.jpg', 'Schoolchildren in sun hats and backpacks on a group outing', 'Read more' ),
			array( 'visitor-gateway/groups-students.jpg', 'A smiling student holding notebooks beside classmates', 'Read more' ),
			array( 'visitor-gateway/groups-study-session.jpg', 'Friends studying together around a laptop', 'Read more' ),
		);

		return array(
			'plan'      => array(
				'enabled' => 1,
				'heading' => 'Plan your visit',
				'text'    => self::COPY,
				'button'  => $this->link( 'Book a visit', 'contact', '#application-form' ),
				'items'   => array_map(
					fn( array $item ): array => array(
						'image' => $this->image( $item[0], $item[1] ),
						'title' => 'Origin Story',
						'text'  => 'The Souq celebrates the spirit of traditional markets through contemporary design and curated experiences. Lined with boutiques, cafés, and essential services, it creates a lively destination where culture, community, and commerce',
					),
					$plan
				),
			),
			'map'       => array(
				'enabled' => 1,
				'heading' => 'How to find us',
			),
			'etiquette' => array(
				'enabled' => 1,
				'heading' => 'Visitor Etiquette',
				'text'    => self::COPY,
				'items'   => $this->rows(
					array(
						'icon'  => 0,
						'title' => self::COPY_FEATURE,
						'text'  => self::COPY_FEATURE_TEXT,
					),
					6
				),
			),
			'groups'    => array(
				'enabled' => 1,
				'heading' => 'For schools & Groups',
				'text'    => self::COPY,
				'button'  => $this->link( 'Visit Library', 'library' ),
				'items'   => array_map(
					fn( array $item ): array => array(
						'image' => $this->image( $item[0], $item[1] ),
						'title' => 'Origin Story',
						'text'  => self::COPY_CARD,
						'link'  => $this->link( $item[2], 'contact', '#application-form' ),
					),
					$groups
				),
			),
			'faq'       => array(
				'enabled' => 1,
				'heading' => 'Frequently Asked Questions',
				'items'   => $this->rows(
					array(
						'question' => 'Lorem ipsum dolor sit amet, consectetur',
						'answer'   => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere erat a ante venenatis dapibus, posuere velit aliquet. Donec ullamcorper nulla non metus auctor fringilla.',
					),
					10
				),
			),
		);
	}

	/**
	 * Contact page values.
	 *
	 * @return array<string,mixed>
	 */
	private function contact(): array {
		return array(
			'apply'   => array(
				'enabled' => 1,
				'heading' => 'Application Form',
				'text'    => self::COPY,
				'form'    => $this->forms['contact'] ?? 0,
				'anchor'  => 'application-form',
			),
			'details' => array(
				'enabled'       => 1,
				'heading'       => 'Contact details and location',
				'address_label' => 'Address',
				'phone_label'   => 'Phone',
				'email_label'   => 'Email',
				'hours_label'   => 'Working time',
			),
			'social'  => array(
				'enabled' => 1,
				'heading' => 'Follow AlZaytuna Complex',
			),
		);
	}

	/* ---------------------------------------------------------------------
	 * Menus and reading settings
	 * ------------------------------------------------------------------ */

	/**
	 * Create the header and footer menus when their locations are empty.
	 */
	private function create_menus(): void {
		$menus = array(
			'primary' => array(
				'Primary navigation',
				array(
					array( 'About', 'about' ),
					array( 'Mosque', 'mosque' ),
					array( 'Souq', 'souq' ),
					array( 'Madrassah', 'madrassah' ),
					array( 'Library', 'library' ),
					array( 'News & Events', 'news-events' ),
					array( 'Visitor Gateway', 'visitor-gateway' ),
					array( 'Contact', 'contact' ),
				),
			),
			'footer'  => array(
				'Footer quick links',
				array(
					array( 'Mosque', 'mosque' ),
					array( 'Souq', 'souq' ),
					array( 'Madrassah', 'madrassah' ),
					array( 'Plan your visit', 'visitor-gateway' ),
					array( 'About us', 'about' ),
					array( 'Library', 'library' ),
					array( 'News & Events', 'news-events' ),
					array( 'Contact us', 'contact' ),
				),
			),
		);

		$locations = (array) get_theme_mod( 'nav_menu_locations', array() );

		foreach ( $menus as $location => [ $name, $items ] ) {
			if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
				continue;
			}

			$menu = wp_get_nav_menu_object( $name );
			$id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );
			if ( is_wp_error( $id ) ) {
				$this->log[] = $id->get_error_message();
				continue;
			}

			if ( ! $menu ) {
				foreach ( $items as $position => [ $label, $template ] ) {
					if ( empty( $this->pages[ $template ] ) ) {
						continue;
					}
					wp_update_nav_menu_item(
						$id,
						0,
						array(
							'menu-item-title'     => $label,
							'menu-item-object'    => 'page',
							'menu-item-object-id' => $this->pages[ $template ],
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
							'menu-item-position'  => $position + 1,
						)
					);
				}
			}

			$locations[ $location ] = $id;
			/* translators: %s: menu name. */
			$this->log[] = sprintf( __( 'Created and assigned the “%s” menu.', 'alzaytuna' ), $name );
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Show the Home page as the static front page.
	 */
	private function front_page(): void {
		if ( empty( $this->pages['home'] ) ) {
			return;
		}
		if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) ) {
			return;
		}

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $this->pages['home'] );
		$this->log[] = __( 'Set “Home” as the static front page.', 'alzaytuna' );
	}
}
