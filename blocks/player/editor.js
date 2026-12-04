/**
 * The player block in the editor. Plain JavaScript using WordPress's globals, so the plugin needs no build step.
 * The player itself only appears on the published post, so the editor shows a placeholder.
 */
( function ( blocks, blockEditor, components, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'webtospeech/player', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();

			return el(
				'div',
				blockProps,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Player', 'webtospeech' ) },
						el( components.SelectControl, {
							label: __( 'Theme', 'webtospeech' ),
							value: props.attributes.theme,
							options: [
								{ label: __( 'Use the plugin setting', 'webtospeech' ), value: '' },
								{ label: __( 'Match the reader’s system', 'webtospeech' ), value: 'auto' },
								{ label: __( 'Light', 'webtospeech' ), value: 'light' },
								{ label: __( 'Dark', 'webtospeech' ), value: 'dark' },
							],
							onChange: function ( theme ) {
								props.setAttributes( { theme: theme } );
							},
						} )
					)
				),
				el( components.Placeholder, {
					icon: 'controls-volumeon',
					label: __( 'WebtoSpeech Player', 'webtospeech' ),
					instructions: __( 'Readers can listen to this post here. The player appears on the published post.', 'webtospeech' ),
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
