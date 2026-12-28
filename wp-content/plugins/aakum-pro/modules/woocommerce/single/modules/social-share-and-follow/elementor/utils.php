<?php

/*
* Update Summary Options Filter
*/

if( ! function_exists( 'aakum_shop_woo_single_summary_options_ssf_render' ) ) {
	function aakum_shop_woo_single_summary_options_ssf_render( $options ) {

		$options['share_follow'] = esc_html__('Summary Share / Follow', 'aakum-pro');
		return $options;

	}
	add_filter( 'aakum_shop_woo_single_summary_options', 'aakum_shop_woo_single_summary_options_ssf_render', 10, 1 );

}


/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'aakum_shop_woo_single_summary_styles_ssf_render' ) ) {
	function aakum_shop_woo_single_summary_styles_ssf_render( $styles ) {

		array_push( $styles, 'wdt-shop-social-share-and-follow' );
		return $styles;

	}
	add_filter( 'aakum_shop_woo_single_summary_styles', 'aakum_shop_woo_single_summary_styles_ssf_render', 10, 1 );

}
