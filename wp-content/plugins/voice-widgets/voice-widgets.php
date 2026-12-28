<?php
/**
 * Plugin Name: Voice Widgets
 * Plugin URI: https://dna88.com/
 * Description: Voice Widgets for WordPress site
 * Author: quantumcloud
 * Version: 6.8.3
 * Author URI: https://wordpress/org/voice-widgets
 * Requires PHP: 5.6
 * Requires at least: 5.2
 * Tested up to: 7.1
 * Text Domain: voice-widgets
 * Domain Path: /lang/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 **/

/** Exit if accessed directly. */
if ( ! defined( 'ABSPATH' ) ) {
	header( 'Status: 403 Forbidden' );
	header( 'HTTP/1.1 403 Forbidden' );
	exit;
}

// Abort execution if Pro version is active to prevent conflicts
if ( ! function_exists( 'is_plugin_active' ) ) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}
if ( is_plugin_active( 'voice-widgets-pro/wpvoicemessage-main.php' ) ) {
    return;
}

// Also abort if we are currently activating the Pro plugin
if ( isset($_REQUEST['action']) ) {
    if ( sanitize_text_field(wp_unslash($_REQUEST['action'])) == 'activate' && isset($_REQUEST['plugin']) && strpos(sanitize_text_field(wp_unslash($_REQUEST['plugin'])), 'voice-widgets-pro') !== false ) {
        return;
    }
    if ( sanitize_text_field(wp_unslash($_REQUEST['action'])) == 'activate-selected' && isset($_POST['checked']) && in_array('voice-widgets-pro/wpvoicemessage-main.php', $_POST['checked']) ) {
        return;
    }
}

/*
* Define some global constants
*/
if ( ! defined( 'QC_VOICEWIDGET_VERSION' ) ) {
    define( 'QC_VOICEWIDGET_VERSION', '6.8.2' );
}
if ( ! defined( 'QC_VOICEWIDGET_BASE' ) ) {
    define( 'QC_VOICEWIDGET_BASE', plugin_basename( __FILE__ ) );
}
if ( ! defined( 'QC_VOICEWIDGET_PLUGIN_DIR' ) ) {
    define( 'QC_VOICEWIDGET_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'QC_VOICEWIDGET_PLUGIN_URL' ) ) {
    define( 'QC_VOICEWIDGET_PLUGIN_URL', plugin_dir_url(__FILE__) );
}
if ( ! defined( 'QC_VOICEWIDGET_PLUGIN_TEMPLATE_URL' ) ) {
    define( 'QC_VOICEWIDGET_PLUGIN_TEMPLATE_URL', plugin_dir_url(__FILE__) . 'templates/' );
}
if ( ! defined( 'QC_VOICEWIDGET_ASSETS_URL' ) ) {
    define( 'QC_VOICEWIDGET_ASSETS_URL', QC_VOICEWIDGET_PLUGIN_URL . 'assets/' );
}

if ( ! defined( 'QC_VOICEWIDGET_PLUGIN_IMG_URL' ) ) {
    define('QC_VOICEWIDGET_PLUGIN_IMG_URL', QC_VOICEWIDGET_PLUGIN_URL . "/assets/images");
}

if (! defined('QC_VOICEWIDGET_PLUGIN_DIRNAME')) {
    $gcdirpath = WP_CONTENT_DIR . '/voice-vendor-client';
    define('QC_VOICEWIDGET_PLUGIN_DIRNAME', $gcdirpath);
}

if (! defined('QC_VOICEWIDGET_PLUGIN_ROOT')) {
    $wpcontentpath = WP_CONTENT_DIR;
    define('QC_VOICEWIDGET_PLUGIN_ROOT', $wpcontentpath);
}

/**
 * Do not forget about translating your plugin
 */
if ( ! function_exists( 'qc_voice_widgets_languages' ) ) {
    function qc_voice_widgets_languages(){
        load_plugin_textdomain( 'voice-widgets', false, dirname( plugin_basename( __FILE__ ) ) . '/lang' );
    }
}
add_action('init', 'qc_voice_widgets_languages');


require_once( QC_VOICEWIDGET_PLUGIN_DIR. 'qcld_openai_speech_to_text.php');

if ( file_exists( QC_VOICEWIDGET_PLUGIN_DIRNAME . '/autoload.php' ) && version_compare( PHP_VERSION, '8.2.0', '>=' ) ) {
    require_once( QC_VOICEWIDGET_PLUGIN_DIR. 'qcld_google_speech_to_text.php');
}

require_once('qcld-openai-voice-transcriber.php');
require_once('qcld_speech_to_text.php');
require_once('class-dna88-free-plugin-upgrade-notice.php');
require_once('voice-widgets-cf7.php');

require_once('qcld-voice-to-text-speech.php');
require_once('inc/WPVoice_VoiceTestForm.php');
require_once('inc/WPVoice_TestResults.php');
require_once('inc/WPVoice_VoiceTestForm.php');

require_once('inc/form_sff_learning_mode_test/form_sff_learning_mode_test-voicemessage-shortcode.php' );
require_once('inc/form_sff_learning_mode_test/form_sff_learning_mode_test-voicemessage-create.php' );
require_once('inc/form_sff_learning_mode_test/form_sff_learning_mode_test.php' );

require_once( 'qc-support-promo-page/class-qc-support-promo-page.php' );
require_once( 'qc-free-ai-chatbot/class-qc-free-ai-page.php' );


//qc_voice_search_stt_form_control

$qc_voice_search_stt_form_control  = get_option('qc_voice_search_stt_form_control');
if($qc_voice_search_stt_form_control == 'on' ){
    require_once( 'inc/voice-search/voice-search.php' );
}

if ( ! class_exists( 'QC_Voice_Widgets' ) ) {

    final class QC_Voice_Widgets {

        private static $instance;
        private function __construct() {

            add_action( 'plugins_loaded', [$this, 'load_textdomain'] );
            add_action( 'init', [ $this, 'register_cpt' ] );
            add_action( 'admin_enqueue_scripts', [ $this, 'admin_scripts'] );
            add_action( 'wp_enqueue_scripts', [ $this, 'frontend_scripts'] );
            add_shortcode( 'qc_audio', [ $this, 'render_shortcode'] );
            if ( is_admin() ) {
                add_action( 'load-post.php',     [ $this, 'meta_box_setup' ] );
                add_action( 'load-post-new.php', [ $this, 'meta_box_setup' ] );
                add_action( 'save_post', [ $this, 'save_post' ], 10, 2 );

                add_filter('manage_wp_voicemsg_record_posts_columns', [ $this, 'table_columns_head' ] );
                add_action('manage_wp_voicemsg_record_posts_custom_column', [ $this, 'table_columns_content' ], 10, 2);
                
                WPVoice_TestResults::get_instance();

                WPVoice_VoiceTestForm::get_instance();
            }


            add_action( 'admin_menu', [$this, 'admin_menu'], 10 );


            add_action( 'admin_init', [$this, 'QC_text_to_speech_register_plugin_settings'] );

            add_action( 'admin_init', [$this, 'QC_register_plugin_settings_speech_to_text'] );

            add_action('wp_ajax_qcld_audio_save', [ $this, 'save_audio' ]);
            add_action('wp_ajax_nopriv_qcld_audio_save', [ $this, 'save_audio' ]);

            add_action( 'admin_init', [ $this, 'qc_voice_widgets_register_plugin_settings' ] );

        }

        public function admin_menu(){
            
            add_submenu_page(
                'edit.php?post_type=wp_voicemsg_record',
                esc_html('CF7 Settings', 'voice-widgets' ),
                esc_html('CF7 Settings', 'voice-widgets' ),
                'manage_options',
                'wp_voicemsg_settings',
                array($this,'QC_qcwpvoicemessage_help_callback')
            );

            add_submenu_page(
                'edit.php?post_type=wp_voicemsg_record',
                esc_html('Speech to Text & Processor Settings', 'voice-widgets' ),
                esc_html('Speech to Text & Processor Settings', 'voice-widgets' ),
                'manage_options',
                'wpvoice_speech_to_text',
                array($this,'QC_wpvoicemessage_voice_speech_to_text_callback')
            );



            add_submenu_page(
                'edit.php?post_type=wp_voicemsg_record',
                esc_html('Text to Speech', 'voice-widgets' ),
                esc_html('Text to Speech', 'voice-widgets' ),
                'manage_options',
                'wpvoice_to_text_speech',
                array($this,'QC_wpvoicemessage_voice_to_text_speech_callback')
            );


        }

        public function admin_scripts() {
            global $post, $pagenow, $typenow;

            if( 'wp_voicemsg_record' === $typenow || 'voicemssg_test_qcwp' === $typenow ) {
                
                $convert_recorded_audio                     =  get_option('convert_recorded_audio') ? get_option('convert_recorded_audio'): 'mp3';

                wp_enqueue_style( 'wp-color-picker' );
                wp_enqueue_style( 'qc-voice-widgets-audio',  QC_VOICEWIDGET_ASSETS_URL . 'css/audio_admin.css', array(), QC_VOICEWIDGET_VERSION );

                wp_enqueue_script( 'qc-voice-widgets-recorder-js', QC_VOICEWIDGET_ASSETS_URL .  'audio/WebAudioRecorder.min.js', ['jquery'], QC_VOICEWIDGET_VERSION, true );
                wp_enqueue_script( 'qc-voice-widgets-audio-js', QC_VOICEWIDGET_ASSETS_URL .  'js/audio_admin.js', ['jquery', 'wp-color-picker', 'jquery-ui-tabs'], QC_VOICEWIDGET_VERSION, true );

                $voice_obj = array(
                    'ajax_url'                   => admin_url('admin-ajax.php'),
                    'ajax_nonce'                 => wp_create_nonce( 'voice-widgets' ),
                    'capture_duration'           => (get_option('stt_sound_duration') && get_option('stt_sound_duration') != '' ? MINUTE_IN_SECONDS * get_option('stt_sound_duration') : MINUTE_IN_SECONDS * 10 ),
                    'post_id'                    => isset( $post->ID ) ? $post->ID : 0,
                    'templates'                  => $this->get_templates(),
                    'QC_VOICEWIDGET_ASSETS_URL'  => QC_VOICEWIDGET_ASSETS_URL.'audio/',
                    'convert_recorded_audio'     => $convert_recorded_audio,
                );
                wp_localize_script('qc-voice-widgets-audio-js', 'voice_obj', $voice_obj);
            }

        }

        public function frontend_scripts() {
            wp_register_style( 'qc_audio_font_awesome', QC_VOICEWIDGET_ASSETS_URL . 'css/font-awesome.min.css', array(), QC_VOICEWIDGET_VERSION );
            wp_register_style( 'qc-voice-widgets-audio-front',  QC_VOICEWIDGET_ASSETS_URL . 'css/audio_frontend.css', array(), QC_VOICEWIDGET_VERSION );
            wp_register_script( 'qc-voice-widgets-audio-js-frontend', QC_VOICEWIDGET_ASSETS_URL .  'js/audio_frontend.js', ['jquery'], QC_VOICEWIDGET_VERSION, true );
        }

        public function QC_text_to_speech_register_plugin_settings(){   


           
            if (isset($_POST['_wpnonce']) && $_POST['_wpnonce']) {

                wp_verify_nonce($_POST['_wpnonce'], 'voice-to-text-speech');

                if ( ( isset($_GET['page']) && $_GET['page'] == 'wpvoice_to_text_speech' ) && isset($_POST['submit']) ) {

                    if (isset($_POST['text_to_speech_enable']) == 1 ) {
                        update_option('text_to_speech_enable', sanitize_text_field( wp_unslash( $_POST['text_to_speech_enable'] ) ) );
                    } else {
                        update_option('text_to_speech_enable', '');
                    }

                    if (isset($_POST['text_to_speech_voice'])) {
                        update_option('text_to_speech_voice', sanitize_text_field( wp_unslash( $_POST['text_to_speech_voice'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_pitch'])) {
                        update_option('text_to_speech_pitch', sanitize_text_field( wp_unslash( $_POST['text_to_speech_pitch'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_rate'])) {
                        update_option('text_to_speech_rate', sanitize_text_field( wp_unslash( $_POST['text_to_speech_rate'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_volume'])) {
                        update_option('text_to_speech_volume', sanitize_text_field( wp_unslash( $_POST['text_to_speech_volume'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_btn_text'])) {
                        update_option('text_to_speech_btn_text', sanitize_text_field( wp_unslash( $_POST['text_to_speech_btn_text'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_palyer_position'])) {
                        update_option('text_to_speech_palyer_position', sanitize_text_field( wp_unslash( $_POST['text_to_speech_palyer_position'] ) ) );
                    }

                    if (isset($_POST['qcld_page_call_text_to_speech_show_pages'])) {
                        update_option('qcld_page_call_text_to_speech_show_pages', sanitize_text_field( wp_unslash( $_POST['qcld_page_call_text_to_speech_show_pages'] ) ) );
                    }

                    if (isset($_POST['qcld_page_call_text_to_speech_show_pages_list'])) {
                        update_option('qcld_page_call_text_to_speech_show_pages_list', serialize( $_POST['qcld_page_call_text_to_speech_show_pages_list'] ));
                    }

                    if (isset($_POST['qcld_page_call_text_to_speech_show_blog_posts'])) {
                        update_option('qcld_page_call_text_to_speech_show_blog_posts', sanitize_text_field( wp_unslash( $_POST['qcld_page_call_text_to_speech_show_blog_posts'] ) ) );
                    }

                    if (isset($_POST['text_to_speech_background_color'])) {
                        update_option('text_to_speech_background_color', sanitize_text_field( wp_unslash( $_POST['text_to_speech_background_color'] ) ));
                    }

                    if (isset($_POST['text_to_speech_bg_hover_color'])) {
                        update_option('text_to_speech_bg_hover_color', sanitize_text_field( wp_unslash( $_POST['text_to_speech_bg_hover_color'] ) ));
                    }

                    if (isset($_POST['text_to_speech_font_color'])) {
                        update_option('text_to_speech_font_color', sanitize_text_field( wp_unslash( $_POST['text_to_speech_font_color'] ) ));
                    }


                }

            }
            

        }

        public function QC_register_plugin_settings_speech_to_text(){

            if (isset($_POST['_wpnonce']) && $_POST['_wpnonce']) {

                wp_verify_nonce($_POST['_wpnonce'], 'voice-speech-to-text');

                if ( ( isset($_GET['page']) && $_GET['page'] == 'wpvoice_speech_to_text' ) && isset($_POST['submit']) ) {

                    if (isset($_POST['qc_voice_to_speech_stt_allow_control']) == 1 ) {
                        update_option('qc_voice_to_speech_stt_allow_control', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_allow_control'] ) ) );
                    } else {
                        update_option('qc_voice_to_speech_stt_allow_control', '');
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_type']) == 1 ) {
                        update_option('qc_voice_to_speech_stt_type', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_type'] ) ) );
                    } else {
                        update_option('qc_voice_to_speech_stt_type', '');
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_project_id'])) {
                        update_option('qc_voice_to_speech_stt_project_id', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_project_id'] ) ));
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_private_key'])) {
                        update_option('qc_voice_to_speech_stt_private_key', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_private_key'] ) ) );
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_bucket_name'])) {
                        update_option('qc_voice_to_speech_stt_bucket_name', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_bucket_name'] ) ) );
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_openai_api_key'])) {
                        update_option('qc_voice_to_speech_stt_openai_api_key', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_openai_api_key'] ) ) );
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_lang_name'])) {
                        update_option('qc_voice_to_speech_stt_lang_name', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_lang_name'] ) ));
                    }

                    if (isset($_POST['qc_voice_to_speech_stt_lang_code'])) {
                        update_option('qc_voice_to_speech_stt_lang_code', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_lang_code'] ) ));
                    }

                    if (isset($_POST['qc_voice_search_stt_form_control']) == 1 ) {
                        update_option('qc_voice_search_stt_form_control', sanitize_text_field( wp_unslash( $_POST['qc_voice_search_stt_form_control'] ) ) );
                    } else {
                        update_option('qc_voice_search_stt_form_control', '');
                    }

                    if (isset($_POST['qc_voice_search_stt_form_auto_submit']) == 1 ) {
                        update_option('qc_voice_search_stt_form_auto_submit', sanitize_text_field( wp_unslash( $_POST['qc_voice_search_stt_form_auto_submit'] ) ) );
                    } else {
                        update_option('qc_voice_search_stt_form_auto_submit', '');
                    }

                    if (isset($_POST['qc_voice_search_remove_submit']) == 1 ) {
                        update_option('qc_voice_search_remove_submit', sanitize_text_field( wp_unslash( $_POST['qc_voice_search_remove_submit'] ) ) );
                    } else {
                        update_option('qc_voice_search_remove_submit', '');
                    }

                    if (isset($_POST['qc_voice_search_stt_style']) == 1 ) {
                        update_option('qc_voice_search_stt_style', sanitize_text_field( wp_unslash( $_POST['qc_voice_search_stt_style'] ) ) );
                    } else {
                        update_option('qc_voice_search_stt_style', '');
                    }

                    if (isset($_POST['qc_voice_search_stt_lang_settings']) == 1 ) {
                        update_option('qc_voice_search_stt_lang_settings', sanitize_text_field( wp_unslash( $_POST['qc_voice_search_stt_lang_settings'] ) ) );
                    } else {
                        update_option('qc_voice_search_stt_lang_settings', '');
                    }



                }

                if ( ( isset($_GET['page']) && $_GET['page'] == 'qcld-voice-stt' ) && isset($_POST['submit']) ) {

                    /*if (isset($_POST['qc_voice_to_speech_stt_allow_control']) == 1 ) {
                        update_option('qc_voice_to_speech_stt_allow_control', sanitize_text_field( wp_unslash( $_POST['qc_voice_to_speech_stt_allow_control'] ) ) );
                    } else {
                        update_option('qc_voice_to_speech_stt_allow_control', '');
                    }*/

                    if (isset($_POST['qcld_mp3_transcribe_btn_text'])) {
                        update_option('qcld_mp3_transcribe_btn_text', sanitize_text_field( wp_unslash( $_POST['qcld_mp3_transcribe_btn_text'] ) ));
                    }

                    if (isset($_POST['qcld_mp3_final_post_text'])) {
                        update_option('qcld_mp3_final_post_text', sanitize_text_field( wp_unslash( $_POST['qcld_mp3_final_post_text'] ) ));
                    }

                    if (isset($_POST['qcld_mp3_transcribe_max_file_size'])) {
                        update_option('qcld_mp3_transcribe_max_file_size', sanitize_text_field( wp_unslash( $_POST['qcld_mp3_transcribe_max_file_size'] ) ));
                    }

                }

            }
            
        }

        public function QC_wpvoicemessage_voice_speech_to_text_callback(){
            //ob_start();
            wp_enqueue_style('qcld-wp-voice-help-page-css',  QC_VOICEWIDGET_ASSETS_URL . 'css/help-page.css');
            require_once( QC_VOICEWIDGET_PLUGIN_DIR . 'templates/voice_speech_to_text.php');

        }

        public function QC_wpvoicemessage_voice_to_text_speech_callback(){
            //ob_start();
            wp_enqueue_style('qcld-wp-voice-help-page-css',  QC_VOICEWIDGET_ASSETS_URL . '/css/help-page.css');
            require_once( QC_VOICEWIDGET_PLUGIN_DIR . 'templates/voice_to_text_speech.php');

        }

        public function get_templates() {
            return array(
                'default'    => array(
                    'name' => esc_html('Default', 'voice-widgets' ),
                    'image' => esc_url_raw( QC_VOICEWIDGET_PLUGIN_URL . 'templates/admin/images/default-template.png' )
                )
            );
        }

        public function QC_qcwpvoicemessage_help_callback(){
            ob_start();
            wp_enqueue_style('qcld-wp-voice-help-page-css',  QC_VOICEWIDGET_ASSETS_URL . 'css/help-page.css');
            require_once( 'templates/settings.php');
        }

        public function load_textdomain() {
            load_plugin_textdomain( 'voice-widgets', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
        }

        /**
         * Set up meta boxes
         *
         * @return void
         */
        public function meta_box_setup():void {
            /* Add meta boxes on the 'add_meta_boxes' hook. */
            add_action( 'add_meta_boxes', [ $this, 'add_post_meta_boxes' ] );
        }

        public function add_post_meta_boxes() {

            add_meta_box(
                'audio-post-class',                                 // Unique ID
                esc_html('Audio Options', 'voice-widgets' ),    // Title
                [ $this, 'render_audio_options_meta_box' ],         // Callback function
                'wp_voicemsg_record',                               // Admin page (or post type)
                'normal',                                           // Context
                'default'                                           // Priority
            );

            add_meta_box(
                'audio-post-class-template',                                 // Unique ID
                esc_html('Template Settings', 'voice-widgets' ),    // Title
                [ $this, 'render_audio_template_meta_box' ],         // Callback function
                'wp_voicemsg_record',                               // Admin page (or post type)
                'normal',                                           // Context
                'default'                                           // Priority
            );

            add_meta_box(
                'audio-post-class-shortcode',                                 // Unique ID
                esc_html('Shortcode', 'voice-widgets' ),    // Title
                [ $this, 'render_audio_shortcode_meta_box' ],         // Callback function
                'wp_voicemsg_record',                               // Admin page (or post type)
                'side',                                           // Context
                'default'                                           // Priority
            );

        }

        public function save_post( $post_id, $posts ) {

            if ( isset( $_POST['qc_audio_url'] ) && '' !== $_POST['qc_audio_url'] ) {
                $audio_url = esc_url_raw( $_POST['qc_audio_url'] );
                update_post_meta( $post_id, 'qc_audio_url', $audio_url );
            } else {
                delete_post_meta( $post_id, 'qc_audio_url' );
            }
            if ( isset( $_POST['qc_audio_template'] ) && '' !== $_POST['qc_audio_template'] ) {
                $qc_audio_template = sanitize_text_field( wp_unslash( $_POST['qc_audio_template'] ) );
                update_post_meta( $post_id, 'qc_audio_template', $qc_audio_template );
            }
            
            if ( isset( $_POST['qc_audio_color'] ) && '' !== $_POST['qc_audio_color'] ) {
                $qc_audio_color = sanitize_text_field( wp_unslash( $_POST['qc_audio_color'] ) );
                update_post_meta( $post_id, 'qc_audio_color', $qc_audio_color );
            }
            
        }

        public function render_audio_options_meta_box( $post ) {
            $template = QC_VOICEWIDGET_PLUGIN_DIR . 'templates/admin/audio_options.php';
            if ( file_exists( $template ) ) {
                include_once $template; 
            }
        }

        public function render_audio_template_meta_box( $post ) {
            $template = QC_VOICEWIDGET_PLUGIN_DIR . 'templates/admin/audio_template.php';
            if ( file_exists( $template ) ) {
                include_once $template; 
            }
        }

        public function render_shortcode( $atts ) {
            $attributes = shortcode_atts( array(
                'id' => 0
            ), $atts );

            extract( $attributes );

            if ( 0 != $id ) {

                // Configuration area.
                $featured_img_url = get_the_post_thumbnail_url( $id, 'full' );

                if ( empty( $featured_img_url ) ) {
                    $featured_img_url = QC_VOICEWIDGET_ASSETS_URL . 'images/thinking.png';
                }

                $audio_url = get_post_meta( $id, 'qc_audio_url', true );
                $audio_template = get_post_meta( $id, 'qc_audio_template', true );

                $audio_template = 'default';

                $template = QC_VOICEWIDGET_PLUGIN_DIR . 'templates/frontend/'.$audio_template.'.php';
                if ( $audio_template === 'call_to_action' ) {
                    $qc_audio_call_to_action_text = get_post_meta( $id, 'qc_audio_call_to_action_text', true );
                    $qc_audio_call_to_action_button_label = get_post_meta( $id, 'qc_audio_call_to_action_button_label', true );
                    $qc_audio_call_to_action_url = get_post_meta( $id, 'qc_audio_call_to_action_url', true );
                    $qc_audio_call_to_action_new_tab = get_post_meta( $id, 'qc_audio_call_to_action_new_tab', true );
                }

                // styles & scripts
                wp_enqueue_script( 'qc-voice-widgets-audio-js-frontend' );
                wp_enqueue_style( 'qc-voice-widgets-audio-front' );
                wp_enqueue_style( 'qc_audio_font_awesome' );
                $qc_audio_color = get_post_meta( $id, 'qc_audio_color', true );
                if ( $qc_audio_color && '' != $qc_audio_color ) {
                    $custom_css = ".{$audio_template}_{$id} .qc_audio_animation{border-color: {$qc_audio_color};}.{$audio_template}_{$id} .circle{background-color:{$qc_audio_color};}.{$audio_template}_{$id} .qc_audio_play_button{color:{$qc_audio_color}}.{$audio_template}_{$id} .qc_audio_bar a{background-color:{$qc_audio_color};}.{$audio_template}_{$id} .wave-block .stroke{background:{$qc_audio_color}}";
                    wp_add_inline_style( 'qc-voice-widgets-audio-front', $custom_css );
                }

                if ( file_exists( $template ) ) {
                    ob_start();
                    include $template; 
                    $data = ob_get_clean();
                    return $data;
                } else {
                    return esc_html('Template does not exists!', 'voice-widgets' );
                }
            }

        }

        public function save_audio() {

            $response['status'] = 'failed';

            $convert_recorded_audio  =  get_option('convert_recorded_audio') ? get_option('convert_recorded_audio'): 'mp3';

            if ( isset( $_FILES['audio_data'] ) ) {
                $file_name = 'qc_audio_'.time().'.'.$convert_recorded_audio;
                //$file_name = 'qc_audio_'.time().'.wav';

                $arrContextOptions=array(
                    "ssl"=>array(
                        "verify_peer"=>false,
                        "verify_peer_name"=>false,
                    ),
                );  

               // var_dump( $_FILES['audio_data']['type'] );
               // wp_die();


                $file = wp_upload_bits( $file_name, null, @file_get_contents( $_FILES['audio_data']['tmp_name'], false, stream_context_create($arrContextOptions) ) );
                if ( FALSE === $file['error'] ) {
                    $response['status'] = 'success';
                    $response['url'] =  $file['url'];
                }else{
                    $response['message'] = $file['error'];
                }
                
            }
            echo json_encode($response);
            die();
        }

        public function render_audio_shortcode_meta_box($post) {
            echo '<input id="qc_audio_shortcode" type="text" value="[qc_audio id='. esc_attr( $post->ID ) .']" readonly="readonly" onclick="this.select();">';
            ?>
            <div class="qc_tooltip">
                <div onclick="qc_myFunction()" onmouseout="qc_outFunc()">
                    <span class="qc_tooltiptext" id="qc_myTooltip"><?php echo esc_html('Copy to clipboard', 'voice-widgets' ); ?></span>
                    <span class="dashicons dashicons-admin-page"></span>
                    <span class="qc_copy_btn_label"><?php echo esc_html('Copy Shortcode', 'voice-widgets' ); ?></span>
                </div>
            </div>
            <?php
        }

        /**
         * Register Audio posts
         *
         * @return void
         */
        public function register_cpt() {
            register_post_type('wp_voicemsg_record', [
                'public'              => false,
                'labels'              => [
                    'name'                  => esc_html('Voice Widgets', 'voice-widgets' ),
                    'singular_name'         => esc_html('Voice Widget', 'voice-widgets' ),
                    'add_new'               => esc_html('Add New', 'voice-widgets' ),
                    'add_new_item'          => esc_html('Add New Voice Widget', 'voice-widgets' ),
                    'new_item'              => esc_html('New Voice Widget', 'voice-widgets' ),
                    'edit_item'             => esc_html('Edit Voice Widget', 'voice-widgets' ),
                    'view_item'             => esc_html('View Voice Widget', 'voice-widgets' ),
                    'view_items'            => esc_html('View Voice Widget', 'voice-widgets' ),
                    'search_items'          => esc_html('Search Voice Widget', 'voice-widgets' ),
                    'not_found'             => esc_html('No Audio found', 'voice-widgets' ),
                    'not_found_in_trash'    => esc_html('No Audio found in Trash', 'voice-widgets' ),
                    'all_items'             => esc_html('Voice Widgets', 'voice-widgets' ),
                    'archives'              => esc_html('Audio Archives', 'voice-widgets' ),
                    'attributes'            => esc_html('Audio Attributes', 'voice-widgets' ),
                    'insert_into_item'      => esc_html('Insert to Voice Message for Record', 'voice-widgets' ),
                    'uploaded_to_this_item' => esc_html('Uploaded to this Voice Message for  Record', 'voice-widgets' ),
                    'menu_name'             => esc_html('Voice Widgets', 'voice-widgets' ),
                ],
                'menu_icon'             => 'dashicons-microphone',
                'exclude_from_search'   => true,
                'publicly_queryable'    => false,
                'menu_position'         => false,
                'show_in_rest'          => false,
                'show_in_menu'          => true,
                'supports'              => [ 'title', 'thumbnail' ],
                //'capabilities'          => [ 'create_posts' => true ],
                'map_meta_cap'          => true,
                'show_ui'               => true,
            ] );
            
        }

        public function table_columns_head( $defaults ) {
            $new_columns['cb'] = '<input type="checkbox" />';
            $new_columns['title'] = esc_html('Title', 'voice-widgets' );
            $new_columns['shortcode'] = esc_html('Shortcode', 'voice-widgets' );

            $new_columns['date'] = esc_html('Date', 'voice-widgets');
            return $new_columns;
        }

        public function table_columns_content( $column_name, $post_ID ) {
            if ( 'shortcode' == $column_name ) {
                ?>
                <div class="qc_table_shortcode_wrapper">
                    <input class="qc_audio_shortcode_elem" type="text" value="[qc_audio id=<?php echo esc_attr( $post_ID ); ?>]" readonly="readonly">
                    <button type="button" class="qc_table_copy_btn" title="<?php esc_attr_e( 'Copy to clipboard', 'voice-widgets' ); ?>">
                        <span class="dashicons dashicons-admin-page"></span>
                        <span class="qc_table_copy_tooltip"><?php esc_html_e( 'Copy', 'voice-widgets' ); ?></span>
                    </button>
                </div>
                <?php
            }
        }

        /**
         * Singleton class instance
         *
         * @return QC_Voice_Widgets
         */
        public static function get_instance() {
            if ( ! isset( self::$instance ) && ! ( self::$instance instanceof QC_Voice_Widgets ) ) {
                self::$instance = new QC_Voice_Widgets;
            }
            return self::$instance;
        }



        public function qc_voice_widgets_register_plugin_settings(){  

            $args = array(
                'type' => 'string', 
                'sanitize_callback' => 'sanitize_text_field',
                'default' => NULL,
            );  

            $args_email = array(
                'type' => 'string', 
                'sanitize_callback' => 'sanitize_email',
                'default' => NULL,
            );    
          
            register_setting( 'qc-voice-widgets-settings-group', 'qc_voice_widget_lan_record_audio', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'qc_voice_widget_lan_speak_now', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'qc_voice_widget_lan_stop_save', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'qc_voice_widget_lan_canvas_not_available', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'qc_voice_widget_lan_please_wait', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'convert_recorded_audio', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'stt_sound_duration', $args );
            register_setting( 'qc-voice-widgets-settings-group', 'voice_cf7_enable_audio_webhooks', $args );

        }

    }
}

// Start the plugin
QC_Voice_Widgets::get_instance();



if ( ! function_exists( 'QC_VOICEWIDGET_activation_redirect' ) ) {
    function QC_VOICEWIDGET_activation_redirect( $plugin ) {

        $screen = get_current_screen();

        if( ( isset( $screen->base ) && $screen->base == 'plugins' ) && $plugin == plugin_basename( __FILE__ ) ) {

            wp_safe_redirect( admin_url( 'edit.php?post_type=wp_voicemsg_record' ) );
            exit;
        }
      
    }
}
add_action( 'activated_plugin', 'QC_VOICEWIDGET_activation_redirect' );


//add_action( 'admin_notices', 'QC_VOICEWIDGET_pro_notice', 100 );
function QC_VOICEWIDGET_pro_notice(){
    global $pagenow, $typenow;

    if(isset($typenow) && ( $typenow == 'wp_voicemsg_record') ){
    ?>
    <div id="message" class="notice notice-info is-dismissible" style="padding:4px 0px 0px 4px;background:#e80607;">
        <?php
            printf(
                esc_html('%s  %s  %s', 'voice-widgets'),
                '<a href="'.esc_url('https://www.dna88.com/product/voice-widgets-pro/').'" target="_blank">',
                '<img src="'.esc_url(QC_VOICEWIDGET_ASSETS_URL).'/images/newyear24-voice-widgets.jpg" >',
                '</a>'
            );
        ?>
    </div>
<?php
    }

}



add_action( 'admin_init' , 'QC_VOICEWIDGET_plugin_submenus' );
function QC_VOICEWIDGET_plugin_submenus( $menu_ord ){
    global $submenu;

    $arr = array();
    // echo "<pre>";
    // var_dump($submenu['edit.php?post_type=wp_voicemsg_record']);
    // wp_die();

    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][5]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][5] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][12]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][12] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][13]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][13] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][11]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][11] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][302]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][302] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][15]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][15] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][14]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][14] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][301]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][301] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][300]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][300] : '';
    $arr[] = isset($submenu['edit.php?post_type=wp_voicemsg_record'][303]) ? $submenu['edit.php?post_type=wp_voicemsg_record'][303] : '';

    $submenu['edit.php?post_type=wp_voicemsg_record'] = $arr;
    
    return $menu_ord;
}
