<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumProAuthSocial' ) ) {
    class AaKumProAuthSocial {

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

            $option['enable_social_logins']  = '0';
            $option['enable_facebook_login'] = '0';
            $option['enable_google_login']   = '0';

            return $option;
        }

        function register_general( $wp_customize ) {

            $wp_customize->add_section(
                new AaKum_Customize_Section(
                    $wp_customize,
                    'auth-social-section',
                    array(
                        'title'    => esc_html__('Social Logins Authentication', 'aakum-pro'),
                        'panel'    => 'site-general-main-panel',
                        'priority' => 30,
                    )
                )
            );

                /**
                 * Option : Enable Social Logins
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_social_logins]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Switch(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_social_logins]', array(
                            'type'    => 'wdt-switch',
                            'section' => 'auth-social-section',
                            'label'   => esc_html__( 'Enable Social Logins', 'aakum-pro' ),
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'aakum-pro' ),
                                'off' => esc_attr__( 'No', 'aakum-pro' )
                            )
                        )
                    )
                );

                 /**
                 * Option : Enable Site Logo
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_site_logo]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Switch(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_site_logo]', array(
                            'type'    => 'wdt-switch',
                            'section' => 'auth-social-section',
                            'label'   => esc_html__( 'Enable Site Logo', 'aakum-pro' ),
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'aakum-pro' ),
                                'off' => esc_attr__( 'No', 'aakum-pro' )
                            ),
                            'dependency' => array( 'enable_social_logins', '!=', '' )
                        )
                    )
                );

                /**
                 * Option : Set image for login popup
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_auth_logo]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Upload(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_auth_logo]', array(
                            'type'    => 'wdt-upload',
                            'section' => 'auth-social-section',
                            'label'   => esc_html__( 'Set Authentication Logo', 'aakum-pro' ),
                            'dependency' => array( 'enable_site_logo', '==', '' )
                        )
                    )
                );

                /**
                 * Option : Enable Facebook Logins
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_facebook_login]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Switch(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_facebook_login]', array(
                            'type'    => 'wdt-switch',
                            'section' => 'auth-social-section',
                            'label'   => esc_html__( 'Enable Facebook Login', 'aakum-pro' ),
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'aakum-pro' ),
                                'off' => esc_attr__( 'No', 'aakum-pro' )
                            ),
                            'dependency' => array( 'enable_social_logins', '!=', '' )
                        )
                    )
                );
                /**
                 * Option : Facebook App Id
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[facebook_app_id]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[facebook_app_id]', array(
                            'type'    	  => 'text',
                            'section'     => 'auth-social-section',
                            'label'       => esc_html__( 'App Id', 'aakum-pro' ),
                            'description' => esc_html__( 'Put the facebook app id here', 'aakum-pro' ),
                            'input_attrs' => array(
                                'value'	=> esc_html__('App Id', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_facebook_login|enable_social_logins', '!=|!=', '' )
                        )
                    )
                );
                /**
                 * Option : Facebook Secret
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[facebook_app_secret]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[facebook_app_secret]', array(
                            'type'    	  => 'text',
                            'section'     => 'auth-social-section',
                            'label'       => esc_html__( 'Secret Id', 'aakum-pro' ),
                            'description' => esc_html__( 'Put the facebook app secret here', 'aakum-pro' ),
                            'input_attrs' => array(
                                'value'	=> esc_html__('Secret Id', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_facebook_login|enable_social_logins', '!=|!=', '' )
                        )
                    )
                );

                /**
                 * Option : Enable Google Logins
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[enable_google_login]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control_Switch(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[enable_google_login]', array(
                            'type'    => 'wdt-switch',
                            'section' => 'auth-social-section',
                            'label'   => esc_html__( 'Enable Google Login', 'aakum-pro' ),
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'aakum-pro' ),
                                'off' => esc_attr__( 'No', 'aakum-pro' )
                            ),
                            'dependency' => array( 'enable_social_logins', '!=', '' )
                        )
                    )
                );
                /**
                 * Option : Google Client Id
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[google_client_id]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[google_client_id]', array(
                            'type'    	  => 'text',
                            'section'     => 'auth-social-section',
                            'label'       => esc_html__( 'Client Id', 'aakum-pro' ),
                            'description' => esc_html__( 'Put the google client id here', 'aakum-pro' ),
                            'input_attrs' => array(
                                'value'	=> esc_html__('Client Id', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_google_login|enable_social_logins', '!=|!=', '' )
                        )
                    )
                );
                /**
                 * Option : Google Client Secret
                 */
                $wp_customize->add_setting(
                    AAKUM_CUSTOMISER_VAL . '[google_client_secret]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new AaKum_Customize_Control(
                        $wp_customize, AAKUM_CUSTOMISER_VAL . '[google_client_secret]', array(
                            'type'    	  => 'text',
                            'section'     => 'auth-social-section',
                            'label'       => esc_html__( 'Client Secret', 'aakum-pro' ),
                            'description' => esc_html__( 'Put the google client secret here', 'aakum-pro' ),
                            'input_attrs' => array(
                                'value'	=> esc_html__('Client Secret', 'aakum-pro'),
                            ),
                            'dependency' => array( 'enable_google_login|enable_social_logins', '!=|!=', '' )
                        )
                    )
                );
        }

    }
}

AaKumProAuthSocial::instance();