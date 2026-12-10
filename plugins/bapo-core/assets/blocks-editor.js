/**
 * Редакторска част на БАПО блоковете (без build стъпка — чист JavaScript).
 * Атрибутите идват от block.json; тук са само настройките в страничния панел и прегледът.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var RangeControl = wp.components.RangeControl;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

	function preview( name, attributes ) {
		return el(
			'div',
			useBlockProps(),
			el( Disabled, null, el( ServerSideRender, { block: name, attributes: attributes } ) )
		);
	}

	registerBlockType( 'bapo/trainings', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Настройки', initialOpen: true },
						el( SelectControl, {
							label: 'Кои обучения',
							value: a.show,
							options: [
								{ label: 'Предстоящи', value: 'upcoming' },
								{ label: 'Минали (проведени)', value: 'past' },
								{ label: 'Всички', value: 'all' },
							],
							help: 'Разделянето е автоматично — по датите на всяко обучение.',
							onChange: function ( v ) { set( { show: v } ); },
						} ),
						el( SelectControl, {
							label: 'Изглед',
							value: a.variant,
							options: [
								{ label: 'Автоматично', value: '' },
								{ label: 'Подробен', value: 'full' },
								{ label: 'Компактен', value: 'compact' },
							],
							onChange: function ( v ) { set( { variant: v } ); },
						} ),
						el( RangeControl, {
							label: 'Брой (0 = всички)',
							value: a.count < 0 ? 0 : a.count,
							min: 0,
							max: 12,
							onChange: function ( v ) { set( { count: v ? v : -1 } ); },
						} ),
						el( TextControl, {
							label: 'Текст, когато няма обучения',
							value: a.emptyText,
							onChange: function ( v ) { set( { emptyText: v } ); },
						} )
					)
				),
				preview( 'bapo/trainings', a )
			);
		},
		save: function () { return null; },
	} );

	registerBlockType( 'bapo/members', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Настройки', initialOpen: true },
						el( SelectControl, {
							label: 'Кого да покаже',
							value: a.group,
							options: [
								{ label: 'Всички членове', value: 'all' },
								{ label: 'Управителен съвет', value: 'board' },
							],
							onChange: function ( v ) { set( { group: v } ); },
						} ),
						el( TextControl, {
							label: 'Само със статус, съдържащ…',
							value: a.rank,
							help: 'Напр. „Пълноправ“ или „Асоцииран“. Празно = всички.',
							onChange: function ( v ) { set( { rank: v } ); },
						} ),
						el( RangeControl, {
							label: 'Колони',
							value: a.columns,
							min: 2,
							max: 5,
							onChange: function ( v ) { set( { columns: v } ); },
						} )
					)
				),
				preview( 'bapo/members', a )
			);
		},
		save: function () { return null; },
	} );

	registerBlockType( 'bapo/posts', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Настройки', initialOpen: true },
						el( SelectControl, {
							label: 'Вид публикации',
							value: a.type,
							options: window.bapoCoreBlogTypes || [ { label: 'Всички', value: '' } ],
							onChange: function ( v ) { set( { type: v } ); },
						} ),
						el( RangeControl, {
							label: 'Брой',
							value: a.count,
							min: 1,
							max: 24,
							onChange: function ( v ) { set( { count: v } ); },
						} ),
						el( ToggleControl, {
							label: 'Страници (1, 2, 3…)',
							checked: !! a.pagination,
							onChange: function ( v ) { set( { pagination: v } ); },
						} )
					)
				),
				preview( 'bapo/posts', a )
			);
		},
		save: function () { return null; },
	} );
}( window.wp ) );
