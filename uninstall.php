<?php
/**
 * Uninstall No Category Permalink
 *
 * @package NoCategoryPermalink
 */

// Exit if accessed directly or not uninstalling.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Remove version tracking option.
delete_option( 'no_category_permalink_version' );

// Flush rewrite rules on uninstall.
flush_rewrite_rules();
