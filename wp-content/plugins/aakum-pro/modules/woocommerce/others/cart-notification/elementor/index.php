<?php

/**
 * WooCommerce - Elementor Cart Notification Widgets Core Class
 */

namespace AaKumElementor\widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class AaKum_Shop_Elementor_Cart_Notification_Widgets {

	/**
	 * A Reference to an instance of this class
	 */
	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	function __construct() {

		add_action( 'aakum_shop_register_widgets', array( $this, 'aakum_shop_register_widgets' ), 10, 1 );

		add_action( 'aakum_shop_register_widget_styles', array( $this, 'aakum_shop_register_widget_styles' ), 10, 1 );
		add_action( 'aakum_shop_register_widget_scripts', array( $this, 'aakum_shop_register_widget_scripts' ), 10, 1 );

		add_action( 'aakum_shop_preview_styles', array( $this, 'aakum_shop_preview_styles') );

	}

	/**
	 * Register widgets
	 */
	function aakum_shop_register_widgets( $widgets_manager ) {

		require aakum_shop_others_cart_notification()->module_dir_path() . 'elementor/widgets/menu-icon/class-widget-menu-icon.php';
		$widgets_manager->register( new AaKum_Shop_Widget_Menu_Icon() );

	}

	/**
	 * Register widgets styles
	 */
	function aakum_shop_register_widget_styles( $suffix ) {

			wp_register_style( 'wdt-shop-cart-widgets',
				aakum_shop_others_cart_notification()->module_dir_url() . 'assets/css/style'.$suffix.'.css',
				array()
			);

			wp_register_style( 'wdt-shop-menu-icon',
				aakum_shop_others_cart_notification()->module_dir_url() . 'elementor/widgets/menu-icon/assets/css/style'.$suffix.'.css',
				array()
			);

	}

	/**
	 * Register widgets scripts
	 */
	function aakum_shop_register_widget_scripts( $suffix ) {

			wp_register_script( 'jquery-nicescroll',
				aakum_shop_others_cart_notification()->module_dir_url() . 'assets/js/jquery.nicescroll'.$suffix.'.js',
				array( 'jquery' ),
				false,
				true
			);

			wp_register_script( 'wdt-shop-menu-icon',
				aakum_shop_others_cart_notification()->module_dir_url() . 'elementor/widgets/menu-icon/assets/js/script'.$suffix.'.js',
				array( 'jquery' ),
				false,
				true
			);

	}

	/**
	 * Editor Preview Style
	 */
	function aakum_shop_preview_styles() {

		wp_enqueue_style( 'wdt-shop-cart-widgets' );
		wp_enqueue_style( 'wdt-shop-menu-icon' );

	}

}

AaKum_Shop_Elementor_Cart_Notification_Widgets::instance();