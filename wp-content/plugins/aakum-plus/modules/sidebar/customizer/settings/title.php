<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumPlusWidgetTitleSettings' ) ) {
    class AaKumPlusWidgetTitleSettings {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_action( 'customize_register', array( $this, 'register' ), 15);
        }

        function register( $wp_customize ){

            /**
             * Title Section
             */
            $wp_customize->add_section(
                new AaKum_Customize_Section(
                    $wp_customize,
                    'site-widgets-title-style-section',
                    array(
                        'title'    => esc_html__('Widget Title', 'aakum-plus'),
                        'panel'    => 'site-widget-settings-panel',
                        'priority' => 5,
                    )
                )
            );

            if ( ! defined( 'AAKUM_PRO_VERSION' ) ) {
                $wp_customize->add_control(
                    new AaKum_Customize_Control_Separator(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[aakum-plus-site-sidebar-title-separator]',
                        array(
                            'type'        => 'wdt-separator',
                            'section'     => 'site-widgets-title-style-section',
                            'settings'    => array(),
                            'caption'     => AAKUM_PLUS_REQ_CAPTION,
                            'description' => AAKUM_PLUS_REQ_DESC,
                        )
                    )
                );
            }

        }

    }
}

AaKumPlusWidgetTitleSettings::instance();