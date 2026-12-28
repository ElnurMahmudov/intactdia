<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumPlusCustomizerSiteGeneral' ) ) {
    class AaKumPlusCustomizerSiteGeneral {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_action( 'customize_register', array( $this, 'register' ), 15 );
        }

        function register( $wp_customize ) {

            /**
             * Panel
             */
            $wp_customize->add_panel(
                new AaKum_Customize_Panel(
                    $wp_customize,
                    'site-general-main-panel',
                    array(
                        'title'    => esc_html__('Site General', 'aakum-plus'),
                        'priority' => aakum_customizer_panel_priority( 'general' )
                    )
                )
            );

            do_action('aakum_general_cutomizer_options', $wp_customize );

        }
    }
}

AaKumPlusCustomizerSiteGeneral::instance();