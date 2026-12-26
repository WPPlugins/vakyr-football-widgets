<?php
/**
 * Removes the plugin settings when the plugin is deleted.
 *
 * @package VakyrWidget
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'vakyr_widget_options' );
