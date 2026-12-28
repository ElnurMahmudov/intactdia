<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumProCustomizerCursor' ) ) {
    class AaKumProCustomizerCursor {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'aakum_pro_customizer_default', array( $this, 'default' ) );
            add_action( 'aakum_general_cutomizer_options', array( $this, 'register_general' ), 30 );
        }

        function default( $option ) {

            $option['enable_cursor_effect'] = '1';
            $option['cursor_type'] = 'type-1';
            $option['cursor_link_hover_effect'] = 'link-hover-effect-1';
            $option['cursor_lightbox_hover_effect'] = 'image-hover-effect-1';

            return $option;
        }

        function register_general( $wp_customize ) {

            $wp_customize->add_section(
                new AaKum_Customize_Section(
                    $wp_customize,
                    'cursor-section',
                    array(
                        'title'    => esc_html__('Cursor', 'aakum-pro'),
                        'panel'    => 'site-general-main-panel',
                        'priority' => 30,
                    )
                )
            );

                /**
                 * Option : Enable Cursor
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_cursor_effect]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Switch(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_cursor_effect]', array(
                            'type'    => 'wdt-switch',
                            'section' => 'cursor-section',
                            'label'   => esc_html__( 'Enable Cursor Effect', 'aakum-pro' ),
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'aakum-pro' ),
                                'off' => esc_attr__( 'No', 'aakum-pro' )
                            )
                        )
                    )
                );

                /**
                 * Option : Type
                 */
                /* $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[cursor_type]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[cursor_type]', array(
                            'type'       => 'select',
                            'section'    => 'cursor-section',
                            'label'      => esc_html__( 'Type', 'aakum-pro' ),
                            'desc'      => esc_html__( 'Choose one of the available cursor types.', 'aakum-pro' ),
                            'choices'    => array (
                                'type-1' => esc_html__('Type 1', 'aakum-pro'),
                                'type-2' => esc_html__('Type 2', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_cursor_effect', '!=', '' ),
                        )
                    )
                ); */

                /**
                 * Option : Link Hover Effect
                 */
                /* $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[cursor_link_hover_effect]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[cursor_link_hover_effect]', array(
                            'type'       => 'select',
                            'section'    => 'cursor-section',
                            'label'      => esc_html__( 'Link Hover Effect', 'aakum-pro' ),
                            'desc'      => esc_html__( 'Effects to use if cursor hovers on links.', 'aakum-pro' ),
                            'choices'    => array (
                                '' => esc_html__('None', 'aakum-pro'),
                                'link-hover-effect-1' => esc_html__('Effect 1', 'aakum-pro'),
                                'link-hover-effect-2' => esc_html__('Effect 2', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_cursor_effect', '!=', '' ),
                        )
                    )
                ); */

                /**
                 * Option : LightBox Hover Effect
                 */
                /* $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[cursor_lightbox_hover_effect]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[cursor_lightbox_hover_effect]', array(
                            'type'       => 'select',
                            'section'    => 'cursor-section',
                            'label'      => esc_html__( 'LightBox Hover Effect', 'aakum-pro' ),
                            'desc'      => esc_html__( 'Effects to use if cursor hovers on images.', 'aakum-pro' ),
                            'choices'    => array (
                                '' => esc_html__('None', 'aakum-pro'),
                                'image-hover-effect-1' => esc_html__('Effect 1', 'aakum-pro'),
                                'image-hover-effect-2' => esc_html__('Effect 2', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_cursor_effect', '!=', '' ),
                        )
                    )
                ); */

        }

    }
}

AaKumProCustomizerCursor::instance();