<?php
/**
 * Settings → VAKYR: default affiliate code and default widget language.
 *
 * @package VakyrWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the setting and its two fields.
 */
function vakyr_widget_register_settings() {
	register_setting(
		'vakyr_widget',
		'vakyr_widget_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'vakyr_widget_sanitize_options',
			'default'           => array(),
		)
	);
	add_settings_section( 'vakyr_widget_main', '', '__return_false', 'vakyr-football-widgets' );
	add_settings_field(
		'vakyr_widget_lingua',
		__( 'Default widget language', 'vakyr-football-widgets' ),
		'vakyr_widget_field_lingua',
		'vakyr-football-widgets',
		'vakyr_widget_main',
		array( 'label_for' => 'vakyr_widget_lingua' )
	);
	add_settings_field(
		'vakyr_widget_codice',
		__( 'Default affiliate code (optional)', 'vakyr-football-widgets' ),
		'vakyr_widget_field_codice',
		'vakyr-football-widgets',
		'vakyr_widget_main',
		array( 'label_for' => 'vakyr_widget_codice' )
	);
	add_settings_field(
		'vakyr_widget_credito',
		__( 'Credit line', 'vakyr-football-widgets' ),
		'vakyr_widget_field_credito',
		'vakyr-football-widgets',
		'vakyr_widget_main'
	);
}
add_action( 'admin_init', 'vakyr_widget_register_settings' );

/**
 * Cleans what arrives from the settings form.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function vakyr_widget_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();
	$out   = array(
		'codice' => '',
		'lingua' => '',
		'credito' => ! empty( $input['credito'] ) ? 1 : 0,
	);

	$lang = isset( $input['lingua'] ) ? sanitize_key( $input['lingua'] ) : '';
	if ( array_key_exists( $lang, vakyr_widget_languages() ) ) {
		$out['lingua'] = $lang;
	}

	$raw = isset( $input['codice'] ) ? sanitize_text_field( wp_unslash( $input['codice'] ) ) : '';
	if ( '' !== $raw ) {
		$out['codice'] = vakyr_widget_clean_code( $raw );
		if ( '' === $out['codice'] ) {
			add_settings_error(
				'vakyr_widget_options',
				'vakyr_widget_codice',
				__( 'The affiliate code was not saved: it must be 4 to 12 letters or digits, with no spaces.', 'vakyr-football-widgets' )
			);
		}
	}
	return $out;
}

/**
 * Adds the page under Settings.
 */
function vakyr_widget_admin_menu() {
	add_options_page(
		__( 'VAKYR Widget', 'vakyr-football-widgets' ),
		'VAKYR',
		'manage_options',
		'vakyr-football-widgets',
		'vakyr_widget_settings_page'
	);
}
add_action( 'admin_menu', 'vakyr_widget_admin_menu' );

/**
 * Field: default language.
 */
function vakyr_widget_field_lingua() {
	$opts = vakyr_widget_get_options();
	echo '<select id="vakyr_widget_lingua" name="vakyr_widget_options[lingua]">';
	foreach ( vakyr_widget_languages() as $code => $name ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $code ), selected( $opts['lingua'], $code, false ), esc_html( $name ) );
	}
	echo '</select>';
	echo '<p class="description">' . esc_html__( 'Used when a shortcode or a block does not choose a language. Team and league names are never translated.', 'vakyr-football-widgets' ) . '</p>';
}

/**
 * Field: default affiliate code.
 */
function vakyr_widget_field_codice() {
	$opts = vakyr_widget_get_options();
	printf(
		'<input type="text" id="vakyr_widget_codice" name="vakyr_widget_options[codice]" value="%s" class="regular-text" maxlength="12" pattern="[A-Za-z0-9]{4,12}" autocomplete="off" placeholder="ABC123" />',
		esc_attr( $opts['codice'] )
	);
	echo '<p class="description">' . esc_html__( 'Only if you are in the VAKYR Affiliate programme. Leave it empty otherwise: the widget works the same and stays free.', 'vakyr-football-widgets' ) . '</p>';
	echo '<p class="description">' . esc_html__( 'With a code, the widget is advertising for VAKYR: the plugin writes the affiliate disclosure above every widget, and the links of the widget go through your invite. The code works only for widgets in Italian, English and Spanish.', 'vakyr-football-widgets' ) . '</p>';
	echo '<p class="description">' . esc_html__( 'The plugin does not contact VAKYR to check the code. If the code is not active, VAKYR ignores it and the widget is shown without your invite.', 'vakyr-football-widgets' ) . '</p>';
}

/**
 * Field: optional credit line under the widget (off by default).
 */
function vakyr_widget_field_credito() {
	$opts = vakyr_widget_get_options();
	printf(
		'<label for="vakyr_widget_credito"><input type="checkbox" id="vakyr_widget_credito" name="vakyr_widget_options[credito]" value="1"%s /> %s</label>',
		checked( $opts['credito'], true, false ),
		esc_html__( 'Show the line «Probabilities by VAKYR», with a link to vakyr.com, under each widget', 'vakyr-football-widgets' )
	);
	echo '<p class="description">' . esc_html__( 'Off until you turn it on: the choice is yours. The line is written in the language of the widget. With an affiliate code, its link goes through your invite.', 'vakyr-football-widgets' ) . '</p>';
}

/**
 * The settings page.
 */
function vakyr_widget_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'VAKYR Widget', 'vakyr-football-widgets' ); ?></h1>
		<p><?php echo esc_html__( 'Free football probabilities from VAKYR on your site: match probabilities (1X2, Over 2.5, BTTS) and the predicted league table. They update by themselves.', 'vakyr-football-widgets' ); ?></p>

		<form action="options.php" method="post">
			<?php
			settings_fields( 'vakyr_widget' );
			do_settings_sections( 'vakyr-football-widgets' );
			submit_button();
			?>
		</form>

		<h2><?php echo esc_html__( 'How to show the widget', 'vakyr-football-widgets' ); ?></h2>
		<p><?php echo esc_html__( 'In the block editor, add the block «VAKYR – football probabilities» and choose what to show in the side panel. Anywhere else, use the shortcode:', 'vakyr-football-widgets' ); ?></p>
		<table class="widefat striped" style="max-width:900px">
			<tbody>
				<tr><td><code>[vakyr]</code></td><td><?php echo esc_html__( 'The 5 biggest matches (today, or the next ones).', 'vakyr-football-widgets' ); ?></td></tr>
				<tr><td><code>[vakyr lega="soccer_italy_serie_a" n="3"]</code></td><td><?php echo esc_html__( 'Three matches of one league.', 'vakyr-football-widgets' ); ?></td></tr>
				<tr><td><code>[vakyr squadra="489"]</code></td><td><?php echo esc_html__( 'The next matches of one team. The number is the one in the address of the team page on vakyr.com (vakyr.com/team/489).', 'vakyr-football-widgets' ); ?></td></tr>
				<tr><td><code>[vakyr tipo="partita" partita="…"]</code></td><td><?php echo esc_html__( 'One match. The ID is the last part of the address of the match page on vakyr.com.', 'vakyr-football-widgets' ); ?></td></tr>
				<tr><td><code>[vakyr tipo="classifica" classifica="serie-a"]</code></td><td><?php echo esc_html__( 'Predicted table: serie-a, premier-league, laliga, bundesliga, ligue-1.', 'vakyr-football-widgets' ); ?></td></tr>
				<tr><td><code>tema="chiaro"</code> · <code>lingua="en"</code> · <code>codice="ABC123"</code></td><td><?php echo esc_html__( 'Light colours (default: dark) · language of this widget (it, en, es, de, fr) · affiliate code of this widget.', 'vakyr-football-widgets' ); ?></td></tr>
			</tbody>
		</table>
		<p>
			<?php echo esc_html__( 'League keys:', 'vakyr-football-widgets' ); ?>
			<?php
			$vakyr_widget_keys = array();
			foreach ( vakyr_widget_leagues() as $vakyr_widget_key => $vakyr_widget_name ) {
				$vakyr_widget_keys[] = '<code>' . esc_html( $vakyr_widget_key ) . '</code> (' . esc_html( $vakyr_widget_name ) . ')';
			}
			echo wp_kses( implode( ', ', $vakyr_widget_keys ), array( 'code' => array() ) );
			?>
		</p>

		<h2><?php echo esc_html__( 'Good to know', 'vakyr-football-widgets' ); ?></h2>
		<ul style="list-style:disc;padding-left:20px;max-width:900px">
			<li><?php echo esc_html__( 'The widget is free and stays free. The numbers are statistical estimates, not guarantees. For adults only (18+).', 'vakyr-football-widgets' ); ?></li>
			<li><?php echo esc_html__( 'VAKYR is not a betting operator, does not take bets and does not invite anyone to gamble.', 'vakyr-football-widgets' ); ?></li>
			<li><?php echo esc_html__( 'VAKYR asks one thing: do not place the widget on gambling or betting sites, or next to gambling offers or operator ads.', 'vakyr-football-widgets' ); ?></li>
			<li><?php echo esc_html__( 'The widget is a frame served by vakyr.com (protected by Cloudflare). The plugin itself collects nothing and contacts no server. If your privacy policy lists third-party services, mention vakyr.com and Cloudflare.', 'vakyr-football-widgets' ); ?>
				<a href="https://vakyr.com/privacy" target="_blank" rel="noopener">Privacy</a> ·
				<a href="https://vakyr.com/cookie-policy" target="_blank" rel="noopener">Cookie policy</a>
			</li>
		</ul>
	</div>
	<?php
}
