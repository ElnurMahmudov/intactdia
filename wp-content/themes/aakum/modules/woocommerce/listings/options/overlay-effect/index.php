<?php

/**
 * Listing Options - Overlay Effect
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKum_Woo_Listing_Option_Overlay_Effect' ) ) {

    class AaKum_Woo_Listing_Option_Overlay_Effect extends AaKum_Woo_Listing_Option_Core {

        private static $_instance = null;

        public $option_slug;

        public $option_name;

        public $option_type;

        public $option_default_value;

        public $option_value_prefix;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            $this->option_slug          = 'product-overlay-effect';
            $this->option_name          = esc_html__('Overlay Effect', 'aakum');
            $this->option_type          = array ( 'class', 'value-css' );
            $this->option_default_value = '';
            $this->option_value_prefix  = 'product-overlay-';

            $this->render_backend();

        }

        /*
        Backend Render
        */

            function render_backend() {

                /* Custom Product Templates - Options */
                    add_filter( 'aakum_woo_custom_product_template_hover_options', array( $this, 'woo_custom_product_template_hover_options'), 20, 1 );

            }

        /*
        Custom Product Templates - Options
        */
            function woo_custom_product_template_hover_options( $template_options ) {

                array_push( $template_options, $this->setting_args() );

                return $template_options;

            }

        /*
        Setting Group
        */
            function setting_group() {

                return 'hover';

            }

        /*
        Setting Arguments
        */
            function setting_args() {

                $settings                                 =  array ();

                $settings['id']                           =  $this->option_slug;
                $settings['type']                         =  'select';
                $settings['title']                        =  $this->option_name;
                $settings['options']                      =  array (
                    ''                                    => esc_html__('None', 'aakum'),
                    'product-overlay-fixed'               => esc_html__('Fixed', 'aakum'),
                    'product-overlay-toptobottom'         => esc_html__('Top to Bottom', 'aakum'),
                    'product-overlay-bottomtotop'         => esc_html__('Bottom to Top', 'aakum'),
                    'product-overlay-righttoleft'         => esc_html__('Right to Left', 'aakum'),
                    'product-overlay-lefttoright'         => esc_html__('Left to Right', 'aakum'),
                    'product-overlay-middle'              => esc_html__('Middle', 'aakum'),
                    'product-overlay-middleradial'        => esc_html__('Middle Radial', 'aakum'),
                    'product-overlay-gradienttoptobottom' => esc_html__('Gradient - Top to Bottom', 'aakum'),
                    'product-overlay-gradientbottomtotop' => esc_html__('Gradient - Bottom to Top', 'aakum'),
                    'product-overlay-gradientrighttoleft' => esc_html__('Gradient - Right to Left', 'aakum'),
                    'product-overlay-gradientlefttoright' => esc_html__('Gradient - Left to Right', 'aakum'),
                    'product-overlay-gradientradial'      => esc_html__('Gradient - Radial', 'aakum'),
                    'product-overlay-flash'               => esc_html__('Flash', 'aakum'),
                    'product-overlay-scale'               => esc_html__('Scale', 'aakum'),
                    'product-overlay-horizontalelastic'   => esc_html__('Horizontal - Elastic', 'aakum'),
                    'product-overlay-verticalelastic'     => esc_html__('Vertical - Elastic', 'aakum')
                );
                $settings['default']                      =  $this->option_default_value;

                return $settings;

            }

    }

}

if( !function_exists('aakum_woo_listing_option_overlay_effect') ) {
	function aakum_woo_listing_option_overlay_effect() {
		return AaKum_Woo_Listing_Option_Overlay_Effect::instance();
	}
}

aakum_woo_listing_option_overlay_effect();