<?php
/**
 * Plugin Name:	AaKum Pro
 * Description: Adds advanced features for AaKum Theme.
 * Version: 1.0.0
 * Author: the WeDesignTech team
 * Author URI: https://wedesignthemes.com/
 * Text Domain: aakum-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumPro' ) ) {
    class AaKumPro {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

            $this->define_constants();

            /**
             * Before Hook
             */
            do_action( 'aakum_pro_before_plugin_load' );

                $this->load_helper();
                $this->load_modules();
                $this->frontend();
                $this->load_post_types();
                $this->load_widget_area_generator();

                add_filter( 'cs_framework_settings', array ( $this, 'aakum_cs_framework_settings' ) );

                add_action( 'plugins_loaded', array( $this, 'check_if_user_logged_in' ) );

            /**
             * After Hook
             */
            do_action( 'aakum_pro_after_plugin_load' );
        }

        function check_if_user_logged_in() {

            $this->load_codestar();

        }

        function define_constants() {

            define( 'AAKUM_PRO_VERSION', '1.0.0' );
            define( 'AAKUM_PRO_DIR_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
            define( 'AAKUM_PRO_DIR_URL', trailingslashit( plugin_dir_url( __FILE__ ) ) );
            if( !defined('AAKUM_CUSTOMISER_VAL') ) {
                define( 'AAKUM_CUSTOMISER_VAL', 'aakum-customiser-option');
            }

        }

        function i18n() {
            add_action( 'plugins_loaded', array( $this, 'i18n' ) );
            load_plugin_textdomain( 'aakum-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
        }

        function load_codestar() {
            if( !defined( 'CS_OPTION' ) ) {
                define( 'CS_OPTION', '_aakum_cs_options' );
            }
            define( 'WDT_CS_FOLDER_PATH', 'aakum-pro' );
            require_once AAKUM_PRO_DIR_PATH . 'cs-framework/cs-framework.php';
        }

        function load_helper() {
            require_once AAKUM_PRO_DIR_PATH . 'functions.php';
        }

        function load_modules() {

            /**
             * Before Hook
             */
            do_action( 'aakum_pro_before_load_modules' );

                foreach( glob( AAKUM_PRO_DIR_PATH. 'modules/*/index.php'  ) as $module ) {
                    include_once $module;
                }

            /**
             * After Hook
             */
            do_action( 'aakum_pro_after_load_modules' );

        }

        function load_post_types() {
            require_once AAKUM_PRO_DIR_PATH . 'post-types/post-types.php';
        }

        function load_widget_area_generator() {
            require_once AAKUM_PRO_DIR_PATH . 'widget-area/widget-area.php';
        }

        function frontend() {
            add_filter( 'body_class', array( $this, 'add_body_classes' ) );
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        }

        function add_body_classes( $classes ) {
            $classes[] = 'aakum-pro-'.AAKUM_PRO_VERSION;
            return $classes;
        }

        function enqueue_assets() {

            /**
             * Add Common css & javascript
             */

            wp_enqueue_style( 'aakum-pro-widget', AAKUM_PRO_DIR_URL . 'assets/css/widget.css', false, AAKUM_PRO_VERSION, 'all');

            do_action( 'aakum_pro_after_asset_enqueue' );
        }

        function aakum_cs_framework_settings($settings){

	        $settings           = array(
	          'menu_title'      => esc_html__('AaKum Settings', 'aakum-pro'),
	          'menu_type'       => 'menu',
	          'menu_slug'       => 'aakum-pro-settings',
	          'ajax_save'       => true,
	          'show_reset_all'  => false,
	          'framework_title' => esc_html__('AaKum', 'aakum-pro'),
	        );

            return apply_filters( 'aakum_pro_cs_framework_settings', $settings );
        }

    }
}

if( !function_exists( 'aakum_pro' ) ) {
    function aakum_pro() {
        return AaKumPro::instance();
    }
}

register_activation_hook( __FILE__, 'aakum_pro_activation_hook' );
function aakum_pro_activation_hook() {
    if (!class_exists ( 'AaKumPlus' )) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'aakum-pro' ),
            '<strong>' . esc_html__( 'AaKum Pro Plugin', 'aakum-pro' ) . '</strong>',
            '<strong>' . esc_html__( 'AaKum Plus Plugin', 'aakum-pro' ) . '</strong>'
        );
        wp_die( sprintf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message ), 'Plugin dependency check', array( 'back_link' => true ) );
    } else {
        aakum_pro();

        // Updating customizer default values
        $saved_settings = get_option( AAKUM_CUSTOMISER_VAL );
        $saved_settings = (is_array($saved_settings) && !empty($saved_settings)) ? $saved_settings : array ();

        if(!array_key_exists('pro-settings-updated',  $saved_settings)) {
            $pro_defaults = apply_filters( 'aakum_pro_customizer_default', array( 'pro-settings-updated' => true ) );
            $saved_settings = array_merge($saved_settings, $pro_defaults);
        }

        if(class_exists('WooCommerce')) {
            if(!array_key_exists('shop-pro-settings-updated',  $saved_settings)) {
                $shop_pro_defaults = apply_filters( 'aakum_shop_pro_customizer_default', array( 'shop-pro-settings-updated' => true ) );
                $saved_settings = array_merge($saved_settings, $shop_pro_defaults);
            }
        }

        if(!empty($saved_settings)) {
            update_option( constant( 'AAKUM_CUSTOMISER_VAL' ), $saved_settings );
        }

    }
}

if (class_exists ( 'AaKumPlus' ) && class_exists ( 'AaKumPro' )) {
    aakum_pro();
} else {
    add_action( 'admin_init', 'aakum_init' );
    function aakum_init() {
        deactivate_plugins( __FILE__ );
    }
}