<?php
/**
 * Builds the VAKYR widget markup: same output as the official embed code of https://vakyr.com/widget.
 *
 * @package VakyrWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Leagues accepted by /widget/oggi (key => name). Proper nouns: never translated.
 *
 * @return array
 */
function vakyr_widget_leagues() {
	return array(
		'soccer_italy_serie_a'                 => 'Serie A',
		'soccer_italy_serie_b'                 => 'Serie B',
		'soccer_uefa_champs_league'            => 'Champions League',
		'soccer_uefa_europa_league'            => 'Europa League',
		'soccer_uefa_europa_conference_league' => 'Conference League',
		'soccer_epl'                           => 'Premier League',
		'soccer_spain_la_liga'                 => 'LaLiga',
		'soccer_germany_bundesliga'            => 'Bundesliga',
		'soccer_france_ligue_one'              => 'Ligue 1',
		'soccer_netherlands_eredivisie'        => 'Eredivisie',
		'soccer_portugal_primeira_liga'        => 'Primeira Liga',
	);
}

/**
 * Predicted tables accepted by /widget/classifica (slug => name, fallback height in px).
 *
 * @return array
 */
function vakyr_widget_tables() {
	return array(
		'serie-a'        => array( 'Serie A', 900 ),
		'premier-league' => array( 'Premier League', 940 ),
		'laliga'         => array( 'LaLiga', 960 ),
		'bundesliga'     => array( 'Bundesliga', 920 ),
		'ligue-1'        => array( 'Ligue 1', 920 ),
	);
}

/**
 * Widget languages (code => name of the language, in that language).
 *
 * @return array
 */
function vakyr_widget_languages() {
	return array(
		'it' => 'Italiano',
		'en' => 'English',
		'es' => 'Español',
		'de' => 'Deutsch',
		'fr' => 'Français',
	);
}

/**
 * Fixed texts that go around the frame, per widget language. They are the texts of the official embed code
 * and follow the language of the widget, not the language of the site.
 * Keys: credit line, frame title, predicted-table title, affiliate disclosure, landing page on vakyr.com.
 *
 * @return array
 */
function vakyr_widget_texts() {
	return array(
		'it' => array(
			'credit' => 'Probabilità di',
			'title'  => 'Probabilità delle partite — VAKYR',
			'table'  => 'Classifica prevista — VAKYR',
			'adv'    => '#adv #pubblicità – link di affiliazione VAKYR: se ti abboni, ricevo una provvigione.',
			'home'   => '/',
		),
		'en' => array(
			'credit' => 'Probabilities by',
			'title'  => 'Match probabilities — VAKYR',
			'table'  => 'Predicted table — VAKYR',
			'adv'    => '#Ad – VAKYR affiliate link: if you subscribe, I get a commission.',
			'home'   => '/en/',
		),
		'es' => array(
			'credit' => 'Probabilidades de',
			'title'  => 'Probabilidades de los partidos — VAKYR',
			'table'  => 'Clasificación prevista — VAKYR',
			'adv'    => 'Publicidad – enlace de afiliado de VAKYR: si te suscribes, recibo una comisión.',
			'home'   => '/es/oggi',
		),
		// The affiliate code only works in Italian, English and Spanish: no disclosure text here.
		'de' => array(
			'credit' => 'Wahrscheinlichkeiten von',
			'title'  => 'Spielwahrscheinlichkeiten — VAKYR',
			'table'  => 'Erwartete Tabelle — VAKYR',
			'adv'    => '',
			'home'   => '/en/',
		),
		'fr' => array(
			'credit' => 'Probabilités par',
			'title'  => 'Probabilités des matchs — VAKYR',
			'table'  => 'Classement prévu — VAKYR',
			'adv'    => '',
			'home'   => '/en/',
		),
	);
}

/**
 * Cleans an affiliate code: letters and digits only, upper case, 4 to 12 characters. Anything else becomes ''.
 *
 * @param mixed $code Raw code.
 * @return string
 */
function vakyr_widget_clean_code( $code ) {
	$code = strtoupper( trim( is_scalar( $code ) ? (string) $code : '' ) );
	return preg_match( '/^[A-Z0-9]{4,12}$/', $code ) ? $code : '';
}

/**
 * Saved settings, with safe defaults. The default language follows the language of the site.
 *
 * @return array { codice: string, lingua: string, credito: bool }
 */
function vakyr_widget_get_options() {
	$saved = get_option( 'vakyr_widget_options', array() );
	$saved = is_array( $saved ) ? $saved : array();
	$lang  = isset( $saved['lingua'] ) ? (string) $saved['lingua'] : '';
	if ( ! array_key_exists( $lang, vakyr_widget_languages() ) ) {
		$site = strtolower( substr( (string) get_locale(), 0, 2 ) );
		$lang = array_key_exists( $site, vakyr_widget_languages() ) ? $site : 'en';
	}
	return array(
		'codice' => vakyr_widget_clean_code( isset( $saved['codice'] ) ? $saved['codice'] : '' ),
		'lingua' => $lang,
		// The credit line under the frame is optional and off until the site owner turns it on.
		'credito' => ! empty( $saved['credito'] ),
	);
}

/**
 * Validates every attribute against a whitelist or a strict pattern.
 * Accepts the Italian names (tipo, lega, squadra, partita, classifica, n, tema, lingua, codice)
 * and the English aliases (type, league, team, match, table, theme, lang, code).
 *
 * @param array $raw Raw attributes.
 * @return array Clean attributes.
 */
function vakyr_widget_sanitize_atts( $raw ) {
	$alias = array(
		'type'   => 'tipo',
		'league' => 'lega',
		'team'   => 'squadra',
		'match'  => 'partita',
		'table'  => 'classifica',
		'theme'  => 'tema',
		'lang'   => 'lingua',
		'code'   => 'codice',
	);
	$in    = array();
	foreach ( (array) $raw as $k => $v ) {
		$k = strtolower( (string) $k );
		$k = isset( $alias[ $k ] ) ? $alias[ $k ] : $k;
		if ( is_scalar( $v ) ) {
			$in[ $k ] = trim( (string) $v );
		}
	}
	$get  = function ( $k ) use ( $in ) {
		return isset( $in[ $k ] ) ? $in[ $k ] : '';
	};
	$opts = vakyr_widget_get_options();

	$lega       = strtolower( $get( 'lega' ) );
	$lega       = array_key_exists( $lega, vakyr_widget_leagues() ) ? $lega : '';
	$squadra    = preg_match( '/^[1-9][0-9]{0,7}$/', $get( 'squadra' ) ) ? $get( 'squadra' ) : '';
	$partita    = preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $get( 'partita' ) ) ? $get( 'partita' ) : '';
	$classifica = strtolower( $get( 'classifica' ) );
	$classifica = array_key_exists( $classifica, vakyr_widget_tables() ) ? $classifica : '';

	$tipo = strtolower( $get( 'tipo' ) );
	$tipo = array( 'match' => 'partita', 'table' => 'classifica', 'today' => 'oggi' )[ $tipo ] ?? $tipo;
	if ( ! in_array( $tipo, array( 'oggi', 'partita', 'classifica' ), true ) ) {
		// No (valid) type: it is understood from what was filled in.
		$tipo = $partita ? 'partita' : ( $classifica ? 'classifica' : 'oggi' );
	}

	$n = preg_match( '/^[0-9]{1,2}$/', $get( 'n' ) ) ? (int) $get( 'n' ) : 5;
	$n = max( 1, min( 10, $n ) );

	$tema = strtolower( $get( 'tema' ) );
	$tema = in_array( $tema, array( 'chiaro', 'light' ), true ) ? 'chiaro' : 'scuro';

	$lingua = strtolower( $get( 'lingua' ) );
	$lingua = array_key_exists( $lingua, vakyr_widget_languages() ) ? $lingua : $opts['lingua'];

	$codice = isset( $in['codice'] ) && '' !== $in['codice'] ? vakyr_widget_clean_code( $in['codice'] ) : $opts['codice'];

	return compact( 'tipo', 'lega', 'squadra', 'partita', 'classifica', 'n', 'tema', 'lingua', 'codice' );
}

/**
 * Message shown instead of the widget when something is missing. Only people who can edit posts see it.
 *
 * @param string $message Plain text.
 * @return string
 */
function vakyr_widget_notice( $message ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return '';
	}
	return '<p class="vakyr-widget-notice" style="font:13px sans-serif;padding:8px 10px;border:1px dashed #999">'
		. esc_html( 'VAKYR: ' . $message ) . '</p>';
}

/**
 * Returns the widget: [disclosure] + frame + [credit line], like the official embed code.
 * The affiliate disclosure is always written when there is a code. The credit line with the link
 * is written only if the site owner turned it on in Settings → VAKYR.
 *
 * @param array $raw Raw attributes (shortcode or block).
 * @return string HTML.
 */
function vakyr_widget_render( $raw ) {
	$a      = vakyr_widget_sanitize_atts( $raw );
	$texts  = vakyr_widget_texts();
	$t      = $texts[ $a['lingua'] ];
	$tables = vakyr_widget_tables();
	// The affiliate code only works for widgets in Italian, English and Spanish (the languages of the Rules).
	$code  = in_array( $a['lingua'], array( 'it', 'en', 'es' ), true ) ? $a['codice'] : '';
	$query = array();
	$title = $t['title'];

	if ( 'partita' === $a['tipo'] ) {
		if ( '' === $a['partita'] ) {
			return vakyr_widget_notice( __( 'the match ID is missing or not valid. Copy it from the address of the match page on vakyr.com.', 'vakyr-football-widgets' ) );
		}
		$path   = '/widget/partita/' . rawurlencode( $a['partita'] );
		$height = 260;
	} elseif ( 'classifica' === $a['tipo'] ) {
		if ( '' === $a['classifica'] ) {
			return vakyr_widget_notice( __( 'choose a league for the predicted table: serie-a, premier-league, laliga, bundesliga or ligue-1.', 'vakyr-football-widgets' ) );
		}
		$path   = '/widget/classifica/' . $a['classifica'];
		$height = $tables[ $a['classifica'] ][1];
		$title  = $t['table'];
	} else {
		$n = $a['n'];
		if ( '' !== $a['squadra'] ) {
			$n                = min( 3, $n ); // One team: three matches at most, as in the official configurator.
			$query['n']       = $n;
			$query['squadra'] = $a['squadra'];
		} else {
			$query['n'] = $n;
			if ( '' !== $a['lega'] ) {
				$query['lega'] = $a['lega'];
			}
		}
		$path   = '/widget/oggi';
		$height = 140 + $n * 82;
	}

	if ( 'chiaro' === $a['tema'] ) {
		$query['tema'] = 'chiaro';
	}
	if ( 'it' !== $a['lingua'] ) {
		$query['lingua'] = $a['lingua'];
	}
	if ( '' !== $code ) {
		$query['codice'] = $code;
		$height         += 40; // Disclosure on top and footer on two lines.
	}

	$src = VAKYR_WIDGET_ORIGIN . $path . ( $query ? '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) : '' );
	if ( '' !== $code ) {
		$credit_url = VAKYR_WIDGET_ORIGIN . '/invito/' . $code . '?a=' . $t['home'];
	} else {
		$credit_url = VAKYR_WIDGET_ORIGIN . $t['home'] . '?da=widget';
	}

	wp_enqueue_script( 'vakyr-widget-height' );

	$html = '<div class="vakyr-widget">';
	if ( '' !== $code && '' !== $t['adv'] ) {
		// The affiliate disclosure comes first, before the frame.
		$html .= '<p class="vakyr-widget-adv" style="font:12px sans-serif;margin:0 0 4px">' . esc_html( $t['adv'] ) . '</p>';
	}
	$html .= '<iframe src="' . esc_url( $src ) . '" width="100%" height="' . esc_attr( (string) $height ) . '"'
		. ' style="border:0;max-width:520px" loading="lazy" title="' . esc_attr( $title ) . '"></iframe>';
	$opts  = vakyr_widget_get_options();
	if ( $opts['credito'] ) {
		$html .= '<p class="vakyr-widget-credit" style="font:12px sans-serif;margin:4px 0 0">' . esc_html( $t['credit'] )
			. ' <a href="' . esc_url( $credit_url ) . '" target="_blank" rel="noopener"'
			. ' style="color:inherit;font-weight:700;text-decoration:underline">VAKYR</a></p>';
	}
	$html .= '</div>';

	return $html;
}
