<?php

/*
* Update Summary - Options Filter
*/

if( ! function_exists( 'aakum_shop_woo_single_summary_options_caakum_render' ) ) {
	function aakum_shop_woo_single_summary_options_caakum_render( $options ) {

		$options['countdown'] = esc_html__('Summary Count Down', 'aakum-pro');
		return $options;

	}
	add_filter( 'aakum_shop_woo_single_summary_options', 'aakum_shop_woo_single_summary_options_caakum_render', 10, 1 );

}

/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'aakum_shop_woo_single_summary_styles_caakum_render' ) ) {
	function aakum_shop_woo_single_summary_styles_caakum_render( $styles ) {

		array_push( $styles, 'wdt-shop-coundown-timer' );
		return $styles;

	}
	add_filter( 'aakum_shop_woo_single_summary_styles', 'aakum_shop_woo_single_summary_styles_caakum_render', 10, 1 );

}

/*
* Update Summary - Scripts Filter
*/

if( ! function_exists( 'aakum_shop_woo_single_summary_scripts_caakum_render' ) ) {
	function aakum_shop_woo_single_summary_scripts_caakum_render( $scripts ) {

		array_push( $scripts, 'jquery-downcount' );
		array_push( $scripts, 'wdt-shop-coundown-timer' );
		return $scripts;

	}
	add_filter( 'aakum_shop_woo_single_summary_scripts', 'aakum_shop_woo_single_summary_scripts_caakum_render', 10, 1 );

}