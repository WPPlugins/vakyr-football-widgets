<?php
/**
 * The block «VAKYR – football probabilities» (no build step: plain JavaScript).
 *
 * @package VakyrWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the block and hands the editor script its texts and lists.
 */
function vakyr_widget_register_block() {
	wp_register_script(
		'vakyr-widget-editor',
		plugins_url( 'block/editor.js', VAKYR_WIDGET_FILE ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
		VAKYR_WIDGET_VERSION,
		true
	);

	$leagues = array();
	foreach ( vakyr_widget_leagues() as $key => $name ) {
		$leagues[] = array(
			'value' => $key,
			'label' => $name,
		);
	}
	$tables = array();
	foreach ( vakyr_widget_tables() as $slug => $row ) {
		$tables[] = array(
			'value' => $slug,
			'label' => $row[0],
		);
	}
	$languages = array();
	foreach ( vakyr_widget_languages() as $code => $name ) {
		$languages[] = array(
			'value' => $code,
			'label' => $name,
		);
	}
	$opts = vakyr_widget_get_options();
	$data = array(
		'leagues'   => $leagues,
		'tables'    => $tables,
		'languages' => $languages,
		'defaults'  => array(
			'lingua' => vakyr_widget_languages()[ $opts['lingua'] ],
			'codice' => $opts['codice'],
		),
		'i18n'      => array(
			'title'        => __( 'VAKYR – football probabilities', 'vakyr-football-widgets' ),
			'description'  => __( 'Free match probabilities and predicted league table from VAKYR. Statistical estimates, not guarantees. 18+.', 'vakyr-football-widgets' ),
			'panel'        => __( 'What to show', 'vakyr-football-widgets' ),
			'panelLook'    => __( 'Look and language', 'vakyr-football-widgets' ),
			'panelAff'     => __( 'Affiliate programme', 'vakyr-football-widgets' ),
			'tipo'         => __( 'Show', 'vakyr-football-widgets' ),
			'tipoOggi'     => __( 'Matches (today, or the next ones)', 'vakyr-football-widgets' ),
			'tipoPartita'  => __( 'One match', 'vakyr-football-widgets' ),
			'tipoClass'    => __( 'Predicted table', 'vakyr-football-widgets' ),
			'lega'         => __( 'League', 'vakyr-football-widgets' ),
			'legaTutte'    => __( 'The biggest matches of all leagues', 'vakyr-football-widgets' ),
			'squadra'      => __( 'Or one team (number)', 'vakyr-football-widgets' ),
			'squadraHelp'  => __( 'The number in the address of the team page on vakyr.com, for example 489 in vakyr.com/team/489. With a team, the league is ignored and at most 3 matches are shown.', 'vakyr-football-widgets' ),
			'n'            => __( 'How many matches', 'vakyr-football-widgets' ),
			'partita'      => __( 'Match ID', 'vakyr-football-widgets' ),
			'partitaHelp'  => __( 'The last part of the address of the match page on vakyr.com.', 'vakyr-football-widgets' ),
			'classifica'   => __( 'League', 'vakyr-football-widgets' ),
			'tema'         => __( 'Colours', 'vakyr-football-widgets' ),
			'scuro'        => __( 'Dark', 'vakyr-football-widgets' ),
			'chiaro'       => __( 'Light', 'vakyr-football-widgets' ),
			'lingua'       => __( 'Widget language', 'vakyr-football-widgets' ),
			/* translators: %s: name of the default language chosen in the plugin settings. */
			'linguaDef'    => __( 'Default from the settings (%s)', 'vakyr-football-widgets' ),
			'codice'       => __( 'Affiliate code (optional)', 'vakyr-football-widgets' ),
			/* translators: %s: the default affiliate code saved in the plugin settings. */
			'codiceHelpD'  => __( 'Empty = the code saved in Settings → VAKYR (%s).', 'vakyr-football-widgets' ),
			'codiceHelp'   => __( 'Only for members of the VAKYR Affiliate programme. With a code the widget is advertising for VAKYR and the disclosure is written above it. Works in Italian, English and Spanish.', 'vakyr-football-widgets' ),
			'previewHelp'  => __( 'The widget is shown on the published page and in the page preview. Nothing is loaded from vakyr.com inside the editor.', 'vakyr-football-widgets' ),
			'missing'      => __( 'Write the match ID in the side panel.', 'vakyr-football-widgets' ),
			'matches'      => __( 'matches', 'vakyr-football-widgets' ),
			'team'         => __( 'Team', 'vakyr-football-widgets' ),
		),
	);
	wp_add_inline_script( 'vakyr-widget-editor', 'window.vakyrWidgetData = ' . wp_json_encode( $data ) . ';', 'before' );

	register_block_type(
		dirname( VAKYR_WIDGET_FILE ) . '/block',
		array(
			'editor_script'   => 'vakyr-widget-editor',
			'render_callback' => 'vakyr_widget_render_block',
		)
	);
}
add_action( 'init', 'vakyr_widget_register_block' );

/**
 * Server side output of the block: the same function as the shortcode.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function vakyr_widget_render_block( $attributes ) {
	return vakyr_widget_render( is_array( $attributes ) ? $attributes : array() );
}
