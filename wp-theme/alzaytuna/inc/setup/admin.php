<?php
/**
 * Starter content: Appearance → Starter content screen, the post-activation
 * notice and the `wp alzaytuna seed` command.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Setup;

defined( 'ABSPATH' ) || exit;

const PAGE_SLUG   = 'alz-starter-content';
const ACTION      = 'alz_seed';
const REPORT_META = 'alz_seed_report';

/**
 * Register the screen under Appearance.
 */
function register_page(): void {
	add_theme_page(
		__( 'AlZaytuna starter content', 'alzaytuna' ),
		__( 'Starter content', 'alzaytuna' ),
		'manage_options',
		PAGE_SLUG,
		__NAMESPACE__ . '\\render_page'
	);
}
add_action( 'admin_menu', __NAMESPACE__ . '\\register_page' );

/**
 * Render the screen.
 */
function render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$report = get_user_meta( get_current_user_id(), REPORT_META, true );
	if ( $report ) {
		delete_user_meta( get_current_user_id(), REPORT_META );
	}

	$seeded = get_option( Seeder::OPTION_DONE );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'AlZaytuna starter content', 'alzaytuna' ); ?></h1>

		<?php if ( is_array( $report ) && $report ) : ?>
			<div class="notice notice-success"><ul>
				<?php foreach ( $report as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Builds the site from the approved design: the designed pages with their templates, the design copy in every field, images in the Media Library, the Contact Form 7 forms, sample news and events, the header and footer menus and the Home page as the front page.', 'alzaytuna' ); ?></p>
		<p><?php esc_html_e( 'It is safe to run again: it only creates what is missing and only fills fields that are still empty, so nothing you have edited is overwritten.', 'alzaytuna' ); ?></p>
		<p><?php esc_html_e( 'The Arabic button in the header is left empty, which keeps it hidden. Add its label and link under Site Settings → Header when the Arabic site is ready.', 'alzaytuna' ); ?></p>

		<?php if ( $seeded ) : ?>
			<p><em>
				<?php
				/* translators: %s: theme version. */
				printf( esc_html__( 'Last run with theme version %s.', 'alzaytuna' ), esc_html( (string) $seeded ) );
				?>
			</em></p>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="<?php echo esc_attr( ACTION ); ?>">
			<?php wp_nonce_field( ACTION ); ?>
			<?php submit_button( $seeded ? __( 'Fill in missing content', 'alzaytuna' ) : __( 'Set up the site', 'alzaytuna' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the form post (Post/Redirect/Get, report kept in user meta).
 */
function handle_seed(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'alzaytuna' ), 403 );
	}
	check_admin_referer( ACTION );

	$report = ( new Seeder() )->run();
	update_user_meta( get_current_user_id(), REPORT_META, $report );

	wp_safe_redirect( admin_url( 'themes.php?page=' . PAGE_SLUG ) );
	exit;
}
add_action( 'admin_post_' . ACTION, __NAMESPACE__ . '\\handle_seed' );

/**
 * Point administrators to the screen until it has run once.
 */
function notice(): void {
	if ( get_option( Seeder::OPTION_DONE ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( $screen && 'appearance_page_' . PAGE_SLUG === $screen->id ) {
		return;
	}

	printf(
		'<div class="notice notice-info"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'AlZaytuna theme: the site has no content yet.', 'alzaytuna' ),
		esc_url( admin_url( 'themes.php?page=' . PAGE_SLUG ) ),
		esc_html__( 'Set up the starter content', 'alzaytuna' )
	);
}
add_action( 'admin_notices', __NAMESPACE__ . '\\notice' );

/*
 * `wp alzaytuna seed` — same as the button.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	\WP_CLI::add_command(
		'alzaytuna seed',
		static function (): void {
			foreach ( ( new Seeder() )->run() as $line ) {
				\WP_CLI::log( $line );
			}
			\WP_CLI::success( 'Starter content is in place.' );
		},
		array( 'shortdesc' => 'Create the designed pages, forms, menus and sample content; fill empty fields with the design copy.' )
	);
}
