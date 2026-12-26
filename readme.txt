=== VAKYR Football Widgets ===
Contributors: vakyr
Tags: football, soccer, sports, widget, block
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Free football match probabilities and predicted league tables from VAKYR, as a block or a shortcode. Statistical estimates. 18+.

== Description ==

VAKYR Football Widgets shows the free widget of [VAKYR](https://vakyr.com/en/) on your site, with a block or with the `[vakyr]` shortcode.

You can show:

* **Match probabilities** (1X2, Over 2.5, BTTS) for the biggest matches of the day, for one league, for one team or for one single match.
* **The predicted league table**: who wins the league, who makes the top 4, who ends in the bottom 3. Available for Serie A, Premier League, LaLiga, Bundesliga and Ligue 1.

The numbers update by themselves. The widget is available in Italian, English, Spanish, German and French, with dark or light colours. Team and league names are never translated.

**What you should know**

* The widget is free and stays free. No account and no API key are needed.
* The numbers are **statistical estimates, not guarantees**. The content is for adults only (18+).
* VAKYR is **not a betting operator**: it does not take bets and it does not invite anyone to gamble. The widget shows probabilities only, with no third-party advertising.
* VAKYR asks you not to place the widget on gambling or betting sites, or next to gambling offers or operator ads.
* The plugin does no tracking, sets no cookies, loads no external scripts, styles or fonts and makes no request from your server. The only external content is the widget frame itself, served by vakyr.com (see "External services" below).

**Three ways to use it**

1. The block **"VAKYR – football probabilities"** in the block editor: choose what to show in the side panel.
2. The shortcode `[vakyr]`, anywhere shortcodes work.
3. In widget areas (sidebar, footer): add the same block, or a Shortcode block.

**Shortcode**

* `[vakyr]` – the 5 biggest matches (today, or the next ones)
* `[vakyr lega="soccer_epl" n="3"]` – three matches of one league
* `[vakyr squadra="489"]` – the next matches of one team (the number in the address of the team page on vakyr.com, e.g. vakyr.com/team/489)
* `[vakyr tipo="partita" partita="ID"]` – one match (the last part of the address of the match page on vakyr.com)
* `[vakyr tipo="classifica" classifica="premier-league"]` – predicted table (`serie-a`, `premier-league`, `laliga`, `bundesliga`, `ligue-1`)
* Options for every widget: `tema="chiaro"` (light colours), `lingua="en"` (`it`, `en`, `es`, `de`, `fr`), `codice="ABC123"` (affiliate code)

English attribute names work too: `type`, `league`, `team`, `match`, `table`, `theme`, `lang`, `code`.

League keys: `soccer_italy_serie_a`, `soccer_italy_serie_b`, `soccer_uefa_champs_league`, `soccer_uefa_europa_league`, `soccer_uefa_europa_conference_league`, `soccer_epl`, `soccer_spain_la_liga`, `soccer_germany_bundesliga`, `soccer_france_ligue_one`, `soccer_netherlands_eredivisie`, `soccer_portugal_primeira_liga`.

**Settings**

Under Settings → VAKYR you choose the default widget language, an optional default affiliate code and whether to show a credit line.

* **Credit line.** The plugin can write the line "Probabilities by VAKYR", with a link to vakyr.com, under each widget. It is off by default and is shown only if you turn it on.
* **Affiliate code.** Only for members of the VAKYR Affiliate programme. With a code the widget becomes advertising for VAKYR: the plugin always writes the affiliate disclosure above the widget (for example "#Ad – VAKYR affiliate link: if you subscribe, I get a commission."), and the links of the widget go through your invite. The code works only for widgets in Italian, English and Spanish. The plugin does not contact VAKYR to check the code: if the code is not active, VAKYR ignores it. Without a code the plugin contains no affiliate link at all.

== Italiano ==

VAKYR Football Widgets mostra sul tuo sito il riquadro gratuito di [VAKYR](https://vakyr.com/), con un blocco oppure con lo shortcode `[vakyr]`.

Puoi mostrare:

* **Le probabilità delle partite** (1X2, Over 2.5, GG): le partite più importanti del giorno, un campionato, una squadra oppure una sola partita.
* **La classifica prevista**: chi vince il campionato, chi arriva nei primi 4, chi finisce negli ultimi 3. C'è per Serie A, Premier League, LaLiga, Bundesliga e Ligue 1.

I numeri si aggiornano da soli. Il riquadro parla italiano, inglese, spagnolo, tedesco e francese, con colori scuri o chiari. I nomi di squadre e campionati non vengono mai tradotti.

Da sapere:

* Il riquadro è gratuito e lo resta. Non serve un account né una chiave.
* I numeri sono **stime statistiche, non garanzie**. Contenuto solo per maggiorenni (18+).
* VAKYR **non è un operatore di scommesse**: non raccoglie giocate e non invita nessuno a giocare. Il riquadro mostra solo probabilità, senza pubblicità di altri.
* VAKYR chiede di non mettere il riquadro su siti di gioco o scommesse, né accanto a offerte o pubblicità di operatori di gioco.
* Il plugin non traccia nessuno, non mette cookie, non carica script, stili o caratteri da fuori e non fa richieste dal tuo server. L'unico contenuto esterno è la cornice del riquadro, servita da vakyr.com (vedi "External services").

Come si usa: nell'editor aggiungi il blocco **«VAKYR – probabilità calcio»** e scegli cosa mostrare nel pannello laterale; altrove scrivi lo shortcode, per esempio `[vakyr lega="soccer_italy_serie_a" n="3"]`, `[vakyr squadra="489"]`, `[vakyr tipo="classifica" classifica="serie-a"]`.

In Impostazioni → VAKYR scegli la lingua predefinita, un codice affiliato predefinito (facoltativo) e se mostrare la riga di credito «Probabilità di VAKYR» sotto il riquadro: è spenta finché non la accendi tu. Col codice affiliato il riquadro è pubblicità di VAKYR e il plugin scrive sempre la dichiarazione sopra il riquadro («#adv #pubblicità – link di affiliazione VAKYR: se ti abboni, ricevo una provvigione.»).

== Installation ==

1. Upload the plugin from Plugins → Add New → Upload Plugin, or install it from the plugin directory.
2. Activate it.
3. Optional: open Settings → VAKYR and choose the default language.
4. Add the block "VAKYR – football probabilities" to a page, or write `[vakyr]`.

== Frequently Asked Questions ==

= Is it really free? =

Yes. The widget is free and stays free, and no account is needed.

= Does the plugin track my visitors or set cookies? =

The plugin itself does not. It only prints a frame that the visitor's browser loads from vakyr.com. What vakyr.com and Cloudflare do when the frame is loaded is described under "External services".

= Why is the widget empty or short? =

It shows the matches VAKYR has already analysed. When a league is on a break, or a team has no upcoming match, the widget says so or shows the next fixtures.

= Where do I find the team number or the match ID? =

On vakyr.com. The team number is in the address of the team page (vakyr.com/team/489 → 489). The match ID is the last part of the address of the match page.

= How does the height adapt? =

The frame tells the page how tall it is with a browser message. A small script included in the plugin listens only to messages coming from https://vakyr.com and changes the height of that frame. It sends nothing. If scripts are blocked, the frame keeps a fixed height.

= Does the plugin add links to my site? =

Not unless you ask for it. The credit line under the widget is off by default (Settings → VAKYR). The widget frame itself, like any embedded content, contains links to vakyr.com.

= I am a VAKYR affiliate. What changes? =

Write your code in Settings → VAKYR (or in a single block or shortcode). The widget is then advertising for VAKYR, and the plugin always writes the disclosure above it. The code works for widgets in Italian, English and Spanish.

= Can I use it on a gambling site? =

No. VAKYR asks not to place the widget on gambling or betting sites or next to operator ads, and may switch it off for sites that do.

== Screenshots ==

1. Match probabilities inside a page, light colours.
2. The predicted table of the Premier League, dark colours.

== External services ==

This plugin shows content from **VAKYR** (https://vakyr.com), a third-party service. The plugin exists to display that content: without the service there is nothing to show.

**What is loaded, and when.** Every time a page containing the VAKYR block or the `[vakyr]` shortcode is displayed, the visitor's browser loads an iframe from `https://vakyr.com/widget/...`. This happens only on those pages. Nothing is loaded in the WordPress admin, and your server never contacts vakyr.com.

**What is sent.** The plugin itself sends no data. As with any embedded frame, the visitor's browser makes a normal web request to vakyr.com, which therefore receives the visitor's IP address, browser user agent and the address of the page that embeds the frame (referrer). The address of the frame contains only the choices you made: league key, team number, match ID, number of matches, colours, language and, if you set one, your affiliate code. vakyr.com states that it logs visits in reduced form (an encrypted fingerprint of the IP address, the browser, the referring site) for statistics and security, and that the widget uses no advertising or profiling cookies.

**Cloudflare.** vakyr.com is delivered and protected by Cloudflare (https://www.cloudflare.com), so the request passes through Cloudflare's network. Cloudflare may set a technical cookie and run an anti-bot check.

**Links.**

* VAKYR widget terms: https://vakyr.com/widget (English: https://vakyr.com/en/widget)
* VAKYR privacy policy: https://vakyr.com/privacy
* VAKYR cookie policy: https://vakyr.com/cookie-policy
* Cloudflare privacy policy: https://www.cloudflare.com/privacypolicy/
* Cloudflare terms: https://www.cloudflare.com/website-terms/

If your own privacy or cookie policy lists third-party services, mention vakyr.com and Cloudflare.

== Changelog ==

= 1.0.0 =
* First release: block, `[vakyr]` shortcode and settings page.

== Upgrade Notice ==

= 1.0.0 =
First release.
