<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumPlusH1Settings' ) ) {
    class AaKumPlusH1Settings {

        private static $_instance = null;
        private $settings         = null;
        private $selector         = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

            $this->selector = apply_filters( 'aakum_h1_selector', array( 'h1' ) );
            $this->settings = aakum_customizer_settings('h1_typo');

            add_filter( 'aakum_plus_customizer_default', array( $this, 'default' ) );
            add_action( 'customize_register', array( $this, 'register' ), 20);

            add_filter( 'aakum_h1_typo_customizer_update', array( $this, 'h1_typo_customizer_update' ) );

            add_filter( 'aakum_google_fonts_list', array( $this, 'fonts_list' ) );
            add_filter( 'aakum_add_inline_style', array( $this, 'base_style' ) );
            add_filter( 'aakum_add_tablet_landscape_inline_style', array( $this, 'tablet_landscape_style' ) );
            add_filter( 'aakum_add_tablet_portrait_inline_style', array( $this, 'tablet_portrait' ) );
            add_filter( 'aakum_add_mobile_res_inline_style', array( $this, 'mobile_style' ) );
        }

        function default( $option ) {
            $theme_defaults = function_exists('aakum_theme_defaults') ? aakum_theme_defaults() : array ();
            $option['h1_typo'] = $theme_defaults['h1_typo'];
            return $option;
        }

        function register( $wp_customize ) {

            $wp_customize->add_section(
                new AaKum_Customize_Section(
                    $wp_customize,
                    'site-h1-section',
                    array(
                        'title'    => esc_html__('H1 Typography', 'aakum-plus'),
                        'panel'    => 'site-typography-main-panel',
                        'priority' => 5,
                    )
                )
            );

            /**
             * Option :H1 Typo
             */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[h1_typo]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Typography(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[h1_typo]', array(
                            'type'    => 'wdt-typography',
                            'section' => 'site-h1-section',
                            'label'   => esc_html__( 'H1 Tag', 'aakum-plus')
                        )
                    )
                );

            /**
             * Option : H1 Color
             */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[h1_color]', array(
                        'default' => '',
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new WP_Customize_Color_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[h1_color]', array(
                            'label'   => esc_html__( 'Color', 'aakum-plus' ),
                            'section' => 'site-h1-section',
                        )
                    )
                );

        }

        function h1_typo_customizer_update( $defaults ) {
            $h1_typo = aakum_customizer_settings( 'h1_typo' );
            if( !empty( $h1_typo ) ) {
                return  $h1_typo;
            }
            return $defaults;
        }

        function fonts_list( $fonts ) {
            return aakum_customizer_frontend_font( $this->settings, $fonts );
        }

        function base_style( $style ) {
            $css   = '';
            $color = aakum_customizer_settings('h1_color');

            $css .= aakum_customizer_typography_settings( $this->settings );
            $css .= aakum_customizer_color_settings( $color );

            $css = aakum_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function tablet_landscape_style( $style ) {
            $css = aakum_customizer_responsive_typography_settings( $this->settings, 'tablet-ls' );
            $css = aakum_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function tablet_portrait( $style ) {
            $css = aakum_customizer_responsive_typography_settings( $this->settings, 'tablet' );
            $css = aakum_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function mobile_style( $style ) {
            $css = aakum_customizer_responsive_typography_settings( $this->settings, 'mobile' );
            $css = aakum_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

    }
}

AaKumPlusH1Settings::instance();