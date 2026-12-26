<?php
/**
 * Plugin Name:       VAKYR Football Widgets
 * Plugin URI:        https://vakyr.com/en/widget
 * Description:       Shows the free VAKYR widget on your site: match probabilities (1X2, Over 2.5, BTTS) and the predicted league table. Statistical estimates, not guarantees. 18+.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            VAKYR
 * Author URI:        https://vakyr.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vakyr-football-widgets
 * Domain Path:       /languages
 *
 * @package VakyrWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'VAKYR_WIDGET_VERSION', '1.0.0' );
define( 'VAKYR_WIDGET_FILE', __FILE__ );
define( 'VAKYR_WIDGET_ORIGIN', 'https://vakyr.com' );

require_once __DIR__ . '/includes/render.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/block.php';

/**
 * Loads the bundled translations (Italian). Translations from wordpress.org, when present, take precedence.
 */
function vakyr_widget_load_textdomain() {
	// phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- needed for the bundled Italian file when the plugin is installed from a zip.
	load_plugin_textdomain( 'vakyr-football-widgets', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'vakyr_widget_load_textdomain', 1 );

/**
 * Registers the script that lets each VAKYR frame set its own height.
 * It only listens to messages coming from https://vakyr.com and sends nothing.
 */
function vakyr_widget_register_assets() {
	wp_register_script(
		'vakyr-widget-height',
		plugins_url( 'js/vakyr-height.js', __FILE__ ),
		array(),
		VAKYR_WIDGET_VERSION,
		true
	);
}
add_action( 'init', 'vakyr_widget_register_assets' );

/**
 * Shortcode [vakyr].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function vakyr_widget_shortcode( $atts ) {
	return vakyr_widget_render( is_array( $atts ) ? $atts : array() );
}
add_shortcode( 'vakyr', 'vakyr_widget_shortcode' );

/**
 * "Settings" link in the plugin list.
 *
 * @param array $links Existing links.
 * @return array
 */
function vakyr_widget_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=vakyr-football-widgets' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'vakyr-football-widgets' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'vakyr_widget_action_links' );
