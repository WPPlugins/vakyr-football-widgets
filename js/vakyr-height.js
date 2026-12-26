/*
 * VAKYR Widget: each VAKYR frame tells the page how tall it is.
 * Same listener as the official embed code on https://vakyr.com/widget:
 * messages are accepted only from https://vakyr.com, nothing is sent anywhere.
 */
( function () {
	'use strict';
	window.addEventListener( 'message', function ( e ) {
		if ( e.origin !== 'https://vakyr.com' || ! e.data || ! e.data.vkh ) {
			return;
		}
		var h = parseInt( e.data.vkh, 10 );
		if ( ! h || h < 1 || h > 5000 ) {
			return;
		}
		document.querySelectorAll( 'iframe' ).forEach( function ( f ) {
			if ( f.contentWindow === e.source ) {
				f.style.height = h + 'px';
			}
		} );
	} );
} )();
