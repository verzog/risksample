/**
 * Risk Prediction Tool block: editor script. Plain JavaScript (no build step).
 *
 * The quiz is drawn on the server; the editor shows a live preview and a heading field.
 *
 * @copyright 2026 Vernon Spain
 * @license   GNU GPL v3 or later
 */

( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var ServerSideRender = wp.serverSideRender;

	registerBlockType( 'rpt/risk-tool', {
		/**
		 * The editor view: a preview and the heading setting.
		 *
		 * @param {Object} props Block props.
		 * @return {Object} Element.
		 */
		edit: function Edit( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Risk Prediction Tool', 'risk-prediction-tool' ) },
						el( TextControl, {
							label: __( 'Heading', 'risk-prediction-tool' ),
							help: __( 'Blank for the default heading.', 'risk-prediction-tool' ),
							value: attributes.heading,
							onChange: function ( value ) {
								setAttributes( { heading: value } );
							},
							__nextHasNoMarginBottom: true
						} )
					)
				),
				el( ServerSideRender, { block: 'rpt/risk-tool', attributes: attributes } )
			);
		},

		/**
		 * Drawn on the server.
		 *
		 * @return {null} Nothing saved.
		 */
		save: function () {
			return null;
		}
	} );
}( window.wp ) );
