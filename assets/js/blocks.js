( function ( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'enligne237/product-grid', {
		apiVersion: 3,
		title: __( 'Grille de produits', 'enligne237' ),
		icon: 'grid-view',
		category: 'enligne237',
		attributes: {
			count: { type: 'number', default: 6 },
			columns: { type: 'number', default: 3 },
			category: { type: 'string', default: '' },
			featuredOnly: { type: 'boolean', default: false },
			onSaleOnly: { type: 'boolean', default: false },
			paginate: { type: 'boolean', default: false },
			emptyMessage: { type: 'string', default: 'Les premiers produits seront bientôt disponibles.' }
		},
		edit: function ( props ) {
			var attrs = props.attributes;
			var controls = el(
				InspectorControls,
				{},
				el(
					PanelBody,
					{ title: __( 'Sélection', 'enligne237' ), initialOpen: true },
					el( RangeControl, { label: __( 'Nombre de produits', 'enligne237' ), min: 1, max: 24, value: attrs.count, onChange: function ( value ) { props.setAttributes( { count: value } ); } } ),
					el( RangeControl, { label: __( 'Colonnes', 'enligne237' ), min: 2, max: 4, value: attrs.columns, onChange: function ( value ) { props.setAttributes( { columns: value } ); } } ),
					el( TextControl, { label: __( 'Identifiant de catégorie', 'enligne237' ), help: __( 'Ex. ordinateurs. Laisser vide pour tout afficher.', 'enligne237' ), value: attrs.category, onChange: function ( value ) { props.setAttributes( { category: value } ); } } ),
					el( ToggleControl, { label: __( 'Produits mis en avant seulement', 'enligne237' ), checked: attrs.featuredOnly, onChange: function ( value ) { props.setAttributes( { featuredOnly: value } ); } } ),
					el( ToggleControl, { label: __( 'Promotions seulement', 'enligne237' ), checked: attrs.onSaleOnly, onChange: function ( value ) { props.setAttributes( { onSaleOnly: value } ); } } ),
					el( ToggleControl, { label: __( 'Afficher la pagination', 'enligne237' ), checked: attrs.paginate, onChange: function ( value ) { props.setAttributes( { paginate: value } ); } } )
				)
			);
			return el( element.Fragment, {}, controls, el( 'div', useBlockProps(), el( ServerSideRender, { block: 'enligne237/product-grid', attributes: attrs } ) ) );
		},
		save: function () { return null; }
	} );

	[ [ 'enligne237/product-summary', __( 'Fiche produit Enligne 237', 'enligne237' ), 'products' ], [ 'enligne237/product-reviews', __( 'Avis produit', 'enligne237' ), 'star-filled' ] ].forEach( function ( definition ) {
		blocks.registerBlockType( definition[ 0 ], {
			apiVersion: 3,
			title: definition[ 1 ],
			icon: definition[ 2 ],
			category: 'enligne237',
			edit: function () { return el( 'div', useBlockProps(), el( ServerSideRender, { block: definition[ 0 ] } ) ); },
			save: function () { return null; }
		} );
	} );

	blocks.registerBlockType( 'enligne237/configuration123', {
		apiVersion: 3,
		title: __( 'Configuration123', 'enligne237' ),
		icon: 'admin-settings',
		category: 'enligne237',
		attributes: {
			view: { type: 'string', default: 'location' },
			compact: { type: 'boolean', default: false }
		},
		edit: function ( props ) {
			var attrs = props.attributes;
			return el(
				element.Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Section publique', 'enligne237' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Contenu', 'enligne237' ),
							value: attrs.view,
							options: [
								{ label: __( 'Localisation', 'enligne237' ), value: 'location' },
								{ label: __( 'Fiche propriétaire', 'enligne237' ), value: 'owner-card' },
								{ label: __( 'Contacts', 'enligne237' ), value: 'contact' },
								{ label: __( 'Attribution du designer', 'enligne237' ), value: 'attribution' },
								{ label: __( 'Copyright', 'enligne237' ), value: 'copyright' },
								{ label: __( 'Services du designer', 'enligne237' ), value: 'services' },
								{ label: __( 'Réseaux sociaux', 'enligne237' ), value: 'socials' }
							],
							onChange: function ( value ) { props.setAttributes( { view: value } ); }
						} ),
						el( ToggleControl, { label: __( 'Affichage compact', 'enligne237' ), checked: attrs.compact, onChange: function ( value ) { props.setAttributes( { compact: value } ); } } )
					)
				),
				el( 'div', useBlockProps(), el( ServerSideRender, { block: 'enligne237/configuration123', attributes: attrs } ) )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender );
