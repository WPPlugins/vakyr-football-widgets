/*
 * VAKYR Widget: the editor side of the block. Plain JavaScript, no build step.
 * The published page is written by PHP (the same function as the [vakyr] shortcode).
 * Nothing is loaded from vakyr.com inside the editor: the block shows a summary of the choices.
 */
( function ( wp ) {
	'use strict';
	if ( ! wp || ! wp.blocks || ! wp.element || ! wp.blockEditor || ! wp.components ) {
		return;
	}
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var C = wp.components;
	var D = window.vakyrWidgetData || {};
	var T = D.i18n || {};
	var NEXT = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

	function props( o ) {
		return Object.assign( {}, NEXT, o );
	}
	function labelOf( list, value ) {
		for ( var i = 0; i < ( list || [] ).length; i++ ) {
			if ( list[ i ].value === value ) {
				return list[ i ].label;
			}
		}
		return '';
	}
	function summary( a ) {
		if ( a.tipo === 'partita' ) {
			return a.partita ? T.tipoPartita + ' · ' + a.partita : T.missing;
		}
		if ( a.tipo === 'classifica' ) {
			return T.tipoClass + ' · ' + labelOf( D.tables, a.classifica );
		}
		if ( a.squadra ) {
			return T.team + ' ' + a.squadra + ' · ' + Math.min( 3, a.n ) + ' ' + T.matches;
		}
		return ( a.lega ? labelOf( D.leagues, a.lega ) : T.legaTutte ) + ' · ' + a.n + ' ' + T.matches;
	}

	function Edit( p ) {
		var a = p.attributes;
		var set = p.setAttributes;
		var defs = D.defaults || {};

		var what = [
			el( C.SelectControl, props( {
				key: 'tipo',
				label: T.tipo,
				value: a.tipo,
				options: [
					{ value: 'oggi', label: T.tipoOggi },
					{ value: 'partita', label: T.tipoPartita },
					{ value: 'classifica', label: T.tipoClass }
				],
				onChange: function ( v ) {
					set( { tipo: v } );
				}
			} ) )
		];
		if ( a.tipo === 'oggi' ) {
			what.push(
				el( C.SelectControl, props( {
					key: 'lega',
					label: T.lega,
					value: a.lega,
					disabled: !! a.squadra,
					options: [ { value: '', label: T.legaTutte } ].concat( D.leagues || [] ),
					onChange: function ( v ) {
						set( { lega: v } );
					}
				} ) ),
				el( C.TextControl, props( {
					key: 'squadra',
					label: T.squadra,
					help: T.squadraHelp,
					value: a.squadra,
					inputMode: 'numeric',
					onChange: function ( v ) {
						set( { squadra: String( v || '' ).replace( /[^0-9]/g, '' ).slice( 0, 8 ) } );
					}
				} ) ),
				el( C.RangeControl, props( {
					key: 'n',
					label: T.n,
					value: a.squadra ? Math.min( 3, a.n ) : a.n,
					min: 1,
					max: a.squadra ? 3 : 10,
					onChange: function ( v ) {
						set( { n: parseInt( v, 10 ) || 5 } );
					}
				} ) )
			);
		} else if ( a.tipo === 'partita' ) {
			what.push( el( C.TextControl, props( {
				key: 'partita',
				label: T.partita,
				help: T.partitaHelp,
				value: a.partita,
				onChange: function ( v ) {
					set( { partita: String( v || '' ).replace( /[^A-Za-z0-9_-]/g, '' ).slice( 0, 64 ) } );
				}
			} ) ) );
		} else {
			what.push( el( C.SelectControl, props( {
				key: 'classifica',
				label: T.classifica,
				value: a.classifica,
				options: D.tables || [],
				onChange: function ( v ) {
					set( { classifica: v } );
				}
			} ) ) );
		}

		var look = [
			el( C.SelectControl, props( {
				key: 'tema',
				label: T.tema,
				value: a.tema,
				options: [
					{ value: 'scuro', label: T.scuro },
					{ value: 'chiaro', label: T.chiaro }
				],
				onChange: function ( v ) {
					set( { tema: v } );
				}
			} ) ),
			el( C.SelectControl, props( {
				key: 'lingua',
				label: T.lingua,
				value: a.lingua,
				options: [ { value: '', label: String( T.linguaDef || '%s' ).replace( '%s', defs.lingua || '' ) } ].concat( D.languages || [] ),
				onChange: function ( v ) {
					set( { lingua: v } );
				}
			} ) )
		];

		var aff = el( C.TextControl, props( {
			label: T.codice,
			help: ( defs.codice ? String( T.codiceHelpD || '' ).replace( '%s', defs.codice ) + ' ' : '' ) + T.codiceHelp,
			value: a.codice,
			onChange: function ( v ) {
				set( { codice: String( v || '' ).toUpperCase().replace( /[^A-Z0-9]/g, '' ).slice( 0, 12 ) } );
			}
		} ) );

		var body = el(
			C.Placeholder,
			{ icon: 'chart-bar', label: T.title, instructions: summary( a ) },
			el( 'p', { style: { flexBasis: '100%', margin: '6px 0 0', fontSize: '12px', opacity: 0.75 } }, T.previewHelp )
		);

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el( C.PanelBody, { title: T.panel, initialOpen: true }, what ),
				el( C.PanelBody, { title: T.panelLook, initialOpen: true }, look ),
				el( C.PanelBody, { title: T.panelAff, initialOpen: false }, aff )
			),
			el( 'div', useBlockProps(), body )
		);
	}

	wp.blocks.registerBlockType( 'vakyr/widget', {
		edit: Edit,
		save: function () {
			return null;
		}
	} );
} )( window.wp );
