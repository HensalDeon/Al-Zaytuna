<?php
/**
 * Navigation menus.
 *
 * Menus are managed in Appearance → Menus. Both locations are single-level
 * by design; the walkers print the exact markup the stylesheet expects.
 *
 * @package AlZaytuna
 */

namespace AlZaytuna\Theme\Navigation;

use AlZaytuna\Theme\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Primary navigation walker.
 *
 * <li class="site-nav__item" style="--i:N"><a class="site-nav__link" …>
 * The `--i` index drives the staggered reveal of the open menu.
 */
class Primary_Walker extends \Walker_Nav_Menu {

	/**
	 * Running index for the stagger custom property.
	 *
	 * @var int
	 */
	private int $index = 0;

	/**
	 * Start an item.
	 *
	 * @param string    $output Output.
	 * @param \WP_Post  $item   Menu item (data object).
	 * @param int       $depth  Depth.
	 * @param \stdClass $args   wp_nav_menu() args.
	 * @param int       $id     Item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
		$attrs = array(
			'class'        => 'site-nav__link',
			'href'         => ! empty( $item->url ) ? esc_url( $item->url ) : null,
			'target'       => ! empty( $item->target ) ? $item->target : null,
			'rel'          => ! empty( $item->xfn ) ? $item->xfn : ( '_blank' === $item->target ? 'noopener noreferrer' : null ),
			'aria-current' => ! empty( $item->current ) ? 'page' : null,
		);

		$output .= sprintf(
			'<li class="site-nav__item" style="--i:%1$d"><a%2$s>%3$s</a>',
			$this->index++,
			alz_attrs( $attrs ),
			esc_html( apply_filters( 'the_title', $item->title, $item->ID ) ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		);
	}

	/**
	 * End an item.
	 *
	 * @param string    $output Output.
	 * @param \WP_Post  $item   Item.
	 * @param int       $depth  Depth.
	 * @param \stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
		$output .= '</li>';
	}
}

/**
 * Footer quick-links walker: plain <li><a>.
 */
class Footer_Walker extends \Walker_Nav_Menu {

	/**
	 * Start an item.
	 *
	 * @param string    $output Output.
	 * @param \WP_Post  $item   Item.
	 * @param int       $depth  Depth.
	 * @param \stdClass $args   Args.
	 * @param int       $id     ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
		$attrs = array(
			'href'         => ! empty( $item->url ) ? esc_url( $item->url ) : null,
			'target'       => ! empty( $item->target ) ? $item->target : null,
			'rel'          => '_blank' === $item->target ? 'noopener noreferrer' : null,
			'aria-current' => ! empty( $item->current ) ? 'page' : null,
		);

		$output .= sprintf(
			'<li><a%1$s>%2$s</a>',
			alz_attrs( $attrs ),
			esc_html( apply_filters( 'the_title', $item->title, $item->ID ) ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		);
	}

	/**
	 * End an item.
	 *
	 * @param string    $output Output.
	 * @param \WP_Post  $item   Item.
	 * @param int       $depth  Depth.
	 * @param \stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
		$output .= '</li>';
	}
}

/**
 * Print a menu location's items (the <ul> wrapper is in the template).
 *
 * @param string $location primary|footer.
 */
function items( string $location ): void {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'fallback_cb'    => false,
			'walker'         => 'primary' === $location ? new Primary_Walker() : new Footer_Walker(),
		)
	);
}

/**
 * News articles and events belong to "News & Events": mark that menu item
 * current on their single views, like the static build did.
 *
 * @param array<int, \WP_Post> $items Menu items.
 * @return array<int, \WP_Post>
 */
function mark_news_parent( array $items ): array {
	if ( ! is_singular( array( 'post', 'alz_event' ) ) ) {
		return $items;
	}

	$news_page = Templates\page_id( 'news-events' );
	if ( ! $news_page ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( 'post_type' === $item->type && (int) $item->object_id === $news_page ) {
			$item->current = true;
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', __NAMESPACE__ . '\\mark_news_parent' );
