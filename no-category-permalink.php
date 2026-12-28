<?php
/**
 * Plugin Name:       No Category Permalink
 * Plugin URI:        https://github.com/randomwire/no-category-permalink
 * Description:       Removes the category base from your category permalinks.
 * Version:           1.0.7
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            David Gilbert
 * Author URI:        https://randomwire.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       no-category-permalink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/updater.php';
randomwire_init_github_updater( __FILE__ );

class No_Category_Permalink {

	/**
	 * Option key for tracking rewrite rules version.
	 */
	const OPTION_KEY = 'no_category_permalink_version';

	/**
	 * Current version for rewrite rules.
	 */
	const VERSION = '1.0.7';

	/**
	 * Initialize the plugin.
	 */
	public function __construct() {
		add_filter( 'category_rewrite_rules', array( $this, 'category_rewrite_rules' ) );
		add_filter( 'category_link', array( $this, 'remove_category_base' ), 10, 2 );
		add_filter( 'request', array( $this, 'redirect_old_category_url' ) );
		add_action( 'created_category', array( $this, 'flush_rules' ) );
		add_action( 'edited_category', array( $this, 'flush_rules' ) );
		add_action( 'delete_category', array( $this, 'flush_rules' ) );
		add_action( 'init', array( $this, 'maybe_flush_rules' ), 999 );
	}

	/**
	 * Generate rewrite rules for categories without the category base.
	 *
	 * @param array $rules Existing category rewrite rules.
	 * @return array Modified rewrite rules.
	 */
	public function category_rewrite_rules( $rules ) {
		$new_rules = array();

		$categories = get_categories( array(
			'hide_empty' => false,
		) );

		foreach ( $categories as $category ) {
			$slug = $this->get_category_path( $category );

			$new_rules[ $slug . '/?$' ] = 'index.php?category_name=' . $category->slug;
			$new_rules[ $slug . '/page/?([0-9]{1,})/?$' ] = 'index.php?category_name=' . $category->slug . '&paged=$matches[1]';
			$new_rules[ $slug . '/feed/(feed|rdf|rss|rss2|atom)/?$' ] = 'index.php?category_name=' . $category->slug . '&feed=$matches[1]';
			$new_rules[ $slug . '/(feed|rdf|rss|rss2|atom)/?$' ] = 'index.php?category_name=' . $category->slug . '&feed=$matches[1]';
		}

		// Old URLs with the base still have to resolve to the category, or redirect_old_category_url()
		// never sees them and WordPress redirects to whichever post it guesses instead.
		foreach ( $this->get_old_paths() as $path ) {
			$base = preg_quote( $path, '#' );

			$new_rules[ $base . '/(.+?)/(?:feed/)?(feed|rdf|rss|rss2|atom)/?$' ] = 'index.php?category_name=$matches[1]&feed=$matches[2]';
			$new_rules[ $base . '/(.+?)/page/?([0-9]{1,})/?$' ]                = 'index.php?category_name=$matches[1]&paged=$matches[2]';
			$new_rules[ $base . '/(.+?)/?$' ]                                   = 'index.php?category_name=$matches[1]';
		}

		return $new_rules;
	}

	/**
	 * Get the full path for a category including parent slugs.
	 *
	 * @param WP_Term $category Category term object.
	 * @return string Full category path.
	 */
	private function get_category_path( $category ) {
		$path = $category->slug;

		if ( $category->parent ) {
			$parent = get_term( $category->parent, 'category' );
			if ( $parent && ! is_wp_error( $parent ) ) {
				$path = $this->get_category_path( $parent ) . '/' . $path;
			}
		}

		return $path;
	}

	/**
	 * Remove the category base from category links.
	 *
	 * @param string $link    Category link URL.
	 * @param int    $term_id Term ID.
	 * @return string Modified category link.
	 */
	public function remove_category_base( $link, $term_id ) {
		// The whole path before the category goes, e.g. "/archives/category/", not only the base.
		return preg_replace( '|/' . preg_quote( $this->get_old_paths()[0], '|' ) . '/|', '/', $link, 1 );
	}

	/**
	 * Redirect old category URLs (with base) to new URLs (without base).
	 *
	 * @param array $query_vars Query variables.
	 * @return array Query variables.
	 */
	public function redirect_old_category_url( $query_vars ) {
		if ( ! is_admin() && isset( $query_vars['category_name'] ) ) {
			$old_paths = array();
			foreach ( $this->get_old_paths() as $path ) {
				$old_paths[] = preg_quote( $path, '|' );
			}

			$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

			if ( preg_match( '|^/?(?:' . implode( '|', $old_paths ) . ')/|', $request_uri ) ) {
				$category = get_category_by_path( $query_vars['category_name'], false );

				if ( $category && ! is_wp_error( $category ) ) {
					if ( ! empty( $query_vars['feed'] ) ) {
						$target = get_category_feed_link( $category->term_id, 'feed' === $query_vars['feed'] ? '' : $query_vars['feed'] );
					} elseif ( ! empty( $query_vars['paged'] ) && (int) $query_vars['paged'] > 1 ) {
						$target = trailingslashit( get_category_link( $category->term_id ) ) . 'page/' . (int) $query_vars['paged'] . '/';
					} else {
						$target = get_category_link( $category->term_id );
					}
					wp_safe_redirect( $target, 301 );
					exit;
				}
			}
		}

		return $query_vars;
	}

	/**
	 * The category base (Settings > Permalinks), or WordPress's default.
	 *
	 * @return string
	 */
	private function get_category_base() {
		$category_base = get_option( 'category_base' );
		return empty( $category_base ) ? 'category' : $category_base;
	}

	/**
	 * The paths WordPress puts before a category, without slashes at the ends.
	 *
	 * The first is the one in WordPress's own category links. When the base is left empty, those links
	 * also get the fixed start of the post permalinks: with "/archives/%post_id%" they begin with
	 * "/archives/category/". The base on its own is kept too, so shorter old links still redirect.
	 *
	 * @return string[]
	 */
	private function get_old_paths() {
		global $wp_rewrite;

		$base  = trim( $this->get_category_base(), '/' );
		$front = '';

		if ( ! get_option( 'category_base' ) || $wp_rewrite->using_index_permalinks() ) {
			// "index.php/" stays in the links, so it isn't part of the path to remove.
			$front = trim( substr( ltrim( $wp_rewrite->front, '/' ), strlen( $wp_rewrite->root ) ), '/' );
		}

		return '' === $front ? array( $base ) : array( $front . '/' . $base, $base );
	}

	/**
	 * Flush rewrite rules.
	 */
	public function flush_rules() {
		flush_rewrite_rules();
	}

	/**
	 * Flush rewrite rules if version has changed.
	 */
	public function maybe_flush_rules() {
		if ( get_option( self::OPTION_KEY ) !== self::VERSION ) {
			flush_rewrite_rules();
			update_option( self::OPTION_KEY, self::VERSION );
		}
	}

	/**
	 * Cleanup on deactivation.
	 */
	public static function deactivate() {
		delete_option( self::OPTION_KEY );
		flush_rewrite_rules();
	}
}

new No_Category_Permalink();

register_deactivation_hook( __FILE__, array( 'No_Category_Permalink', 'deactivate' ) );

/**
 * Append a Donate link to this plugin's row on the Plugins page.
 *
 * @param string[] $links Existing row meta.
 * @param string   $file  Plugin file being filtered.
 * @return string[]
 */
function no_category_permalink_plugin_row_meta( $links, $file ) {
	if ( plugin_basename( __FILE__ ) === $file ) {
		$links[] = '<a href="https://ko-fi.com/randomwire" target="_blank" rel="noopener noreferrer">'
			. esc_html__( 'Donate', 'no-category-permalink' )
			. '</a>';
	}
	return $links;
}
add_filter( 'plugin_row_meta', 'no_category_permalink_plugin_row_meta', 10, 2 );
