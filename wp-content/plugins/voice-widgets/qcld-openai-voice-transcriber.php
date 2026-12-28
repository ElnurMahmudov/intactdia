<?php
if (!defined('ABSPATH')) exit;

// 1. Add Admin Menu
add_action('admin_menu', 'qc_voice_to_speech_stt_add_menu', 99 );
function qc_voice_to_speech_stt_add_menu() {

    add_submenu_page(
        'edit.php?post_type=wp_voicemsg_record',
        esc_html('Voice Transcription', 'voice-widgets' ),
        esc_html('Voice Transcription', 'voice-widgets' ),
        'manage_options',
        'qcld-voice-stt',
        'qc_voice_to_speech_stt_admin_page'
    );
}

// 2. Enqueue Assets
add_action('admin_enqueue_scripts', 'qc_voice_to_speech_stt_enqueue_assets');
function qc_voice_to_speech_stt_enqueue_assets($hook) {
    // var_dump( $hook );
    // wp_die();
    if ($hook !== 'wp_voicemsg_record_page_qcld-voice-stt') return;
    wp_enqueue_script('qc_voice_to_speech_stt-script', plugins_url('assets/js/transcribe-script.js', __FILE__), array('jquery'), '1.0', true);
    wp_enqueue_style('qc_voice_to_speech_stt-style', plugins_url('assets/css/transcribe-style.css', __FILE__));
    wp_localize_script('qc_voice_to_speech_stt-script', 'qc_voice_to_speech_stt_ajax', array('ajax_url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('qc_voice_to_speech_stt_nonce')));
}

// 3. Admin Page HTML
function qc_voice_to_speech_stt_admin_page() {
    // Codes follow ISO-639-1 (e.g., 'en', 'es', 'fr').
    $languages = [
        'en' => 'English', 'af' => 'Afrikaans', 'am' => 'Amharic', 'ar' => 'Arabic', 'as' => 'Assamese', 'az' => 'Azerbaijani',
        'be' => 'Belarusian', 'bg' => 'Bulgarian', 'bn' => 'Bengali', 'bo' => 'Tibetan', 'br' => 'Breton',
        'bs' => 'Bosnian', 'ca' => 'Catalan', 'cs' => 'Czech', 'cy' => 'Welsh', 'da' => 'Danish',
        'de' => 'German', 'el' => 'Greek',  'es' => 'Spanish', 'et' => 'Estonian',
        'eu' => 'Basque', 'fa' => 'Persian', 'fi' => 'Finnish', 'fo' => 'Faroese', 'fr' => 'French',
        'gl' => 'Galician', 'gu' => 'Gujarati', 'ha' => 'Hausa', 'he' => 'Hebrew', 'hi' => 'Hindi',
        'hr' => 'Croatian', 'hu' => 'Hungarian', 'hy' => 'Armenian', 'id' => 'Indonesian', 'is' => 'Icelandic',
        'it' => 'Italian', 'ja' => 'Japanese', 'jw' => 'Javanese', 'ka' => 'Georgian', 'kk' => 'Kazakh',
        'km' => 'Khmer', 'kn' => 'Kannada', 'ko' => 'Korean', 'la' => 'Latin', 'lb' => 'Luxembourgish',
        'ln' => 'Lingala', 'lo' => 'Lao', 'lt' => 'Lithuanian', 'lv' => 'Latvian', 'mg' => 'Malagasy',
        'mi' => 'Maori', 'mk' => 'Macedonian', 'ml' => 'Malayalam', 'mn' => 'Mongolian', 'mr' => 'Marathi',
        'ms' => 'Malay', 'mt' => 'Maltese', 'my' => 'Burmese', 'ne' => 'Nepali', 'nl' => 'Dutch',
        'nn' => 'Norwegian Nynorsk', 'no' => 'Norwegian', 'oc' => 'Occitan', 'pa' => 'Punjabi', 'pl' => 'Polish',
        'ps' => 'Pashto', 'pt' => 'Portuguese', 'ro' => 'Romanian', 'ru' => 'Russian', 'sa' => 'Sanskrit',
        'sd' => 'Sindhi', 'si' => 'Sinhala', 'sk' => 'Slovak', 'sl' => 'Slovenian', 'sn' => 'Shona',
        'so' => 'Somali', 'sq' => 'Albanian', 'sr' => 'Serbian', 'su' => 'Sundanese', 'sv' => 'Swedish',
        'sw' => 'Swahili', 'ta' => 'Tamil', 'te' => 'Telugu', 'tg' => 'Tajik', 'th' => 'Thai',
        'tk' => 'Turkmen', 'tl' => 'Tagalog', 'tr' => 'Turkish', 'tt' => 'Tatar', 'uk' => 'Ukrainian',
        'ur' => 'Urdu', 'uz' => 'Uzbek', 'vi' => 'Vietnamese', 'yi' => 'Yiddish', 'yo' => 'Yoruba',
        'zh' => 'Chinese'
    ];

    wp_enqueue_style('qcld-wp-voice-help-page-css',  QC_VOICEWIDGET_ASSETS_URL . 'css/help-page.css');
    ?>
    <div class="wrap qc_voice_to_speech_stt-plugin-wrapper qc-dashboard-wrap">
        <h1>🎙️ <?php esc_html_e( 'OpenAI Voice Transcriber', 'voice-widgets' ); ?></h1>

        <div class="qc-row">
            <div class="qc-col-md-9">

            <div id="qc_voice_to_speech_stt-container">
                <div class="qc_voice_to_speech_stt-card">
                        <h3><?php esc_html_e( 'Upload or Record', 'voice-widgets' ); ?></h3>
                        <p><b><?php esc_html_e( 'Transcription service requires ', 'voice-widgets' ); ?> <a href="<?php echo esc_url(admin_url('edit.php?post_type=wp_voicemsg_record&page=wpvoice_speech_to_text')); ?>"><?php esc_html_e( 'OpenAI integration.', 'voice-widgets' ); ?></a> <?php esc_html_e( ' Add your API key in the setting and fund your OpenAI account.', 'voice-widgets' ); ?></b> </p>
                        <p><b><?php esc_html_e( 'In the Free version, only MP3 file type is supported for transcription. WAV, M4A, AAC, OGG, MP4 etc. are available with the Pro versions.', 'voice-widgets' ); ?></b></p>
                    
                    <div class="qc_voice_to_speech_stt-section">
                        
                        <div class="qc_voice_stt_audio_upload_file_main" id="qc_voice_stt_file_main">
                            <div class="qc_voice_to_speech_stt-file-content">
                                <input type="file" name="stt_audio_upload_file" id="stt_audio_upload_file" class="stt_audio_upload_file" />
                                <span class="or-divider"><?php esc_html_e( 'OR', 'voice-widgets' ); ?></span>
                                <div class="record-controls">
                                    <button id="record-btn" class="button">🔴 <?php esc_html_e( 'Start Recording', 'voice-widgets' ); ?></button>
                                    <span id="recording-timer" style="display:none; color:red;">00:00</span>
                                </div>
                            </div>

                            <div class="qc_voice_to_speech_stt-lan">
                                <label><strong><?php esc_html_e( 'Select Language:', 'voice-widgets' ); ?></strong></label>
                                <select id="qc_voice_to_speech_stt-lang">
                                    <?php foreach ($languages as $code => $name) : ?>
                                        <option value="<?php echo esc_attr( $code ); ?>"><?php echo esc_html( $name ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                
                        </div>
                        
                        <!-- NEW: Audio Preview Container -->
                        <div id="audio-preview-container" style="display:none; margin-top:15px;">
                            <p><strong><?php esc_html_e( 'Review Recording:', 'voice-widgets' ); ?></strong></p>
                            <audio id="audio-preview" controls style="width:100%;"></audio>
                            <div style="margin-top:10px;">
                                <button type="button" id="btn-reset-recording" class="button button-link-delete">🗑️ <?php esc_html_e( 'Reset & Re-record', 'voice-widgets' ); ?></button>
                            </div>
                        </div>
                    </div>

                    <div class="qc_voice_to_speech_stt-section qc_voice_to_speech_stt-transcribe-section">
                        <button id="btn-transcribe" class="button button-primary"> <?php esc_html_e( 'Transcribe', 'voice-widgets' ); ?></button>
                        <div id="qc_voice_to_speech_stt-loader" class="spinner" style="float:none;"></div>
                    </div>

                    <div class="qc_voice_to_speech_stt-container">
                        <!-- Desktop Navigation -->
                        <ul class="qc_voice_to_speech_stt-list">
                            <li class="active" data-tab="qc_voice_to_speech_stt-1"><?php esc_html_e( 'YouTube Transcribe', 'voice-widgets' ); ?> <span class="qc_voice_pro"><?php esc_html_e( 'Pro Feature', 'voice-widgets' ); ?></span></li>
                            <li data-tab="qc_voice_to_speech_stt-2"><?php esc_html_e( 'Vimeo Transcribe', 'voice-widgets' ); ?> <span class="qc_voice_pro"><?php esc_html_e( 'Pro Feature', 'voice-widgets' ); ?></span></li>
                        </ul>

                        <!-- Content Sections -->
                        <div class="qc_voice_to_speech_stt-wrapper">
                            <!-- Tab 1 -->
                            <h3 class="qc_voice_to_speech_stt-header active" data-tab="qc_voice_to_speech_stt-1"><?php esc_html_e( 'YouTube Transcribe', 'voice-widgets' ); ?></h3>
                            <div id="qc_voice_to_speech_stt-1" class="qc_voice_to_speech_stt-content active">
                                <div class="qc_voice_to_speech_stt-section">
                                    <label><strong><?php esc_html_e( 'YouTube Video ID', 'voice-widgets' ); ?></strong></label>
                                    <input type="text" id="qcld_youtube_video_id" placeholder="<?php esc_html_e( 'Write YouTube Video ID', 'voice-widgets' ); ?>">
                                    <p><?php esc_html_e( 'EX: https://www.youtube.com/watch?v=', 'voice-widgets' ); ?> <code>20eebO8zBYk</code></p>
                                    <button id="qc_voice_stt_youtube_subtitle_generate" class="button button-primary" ><?php esc_html_e('Get Transcript', 'voice-widgets'); ?></button>
                                </div>
                            </div>

                            <!-- Tab 2 -->
                            <h3 class="qc_voice_to_speech_stt-header" data-tab="qc_voice_to_speech_stt-2"><?php esc_html_e( 'Vimeo Transcribe', 'voice-widgets' ); ?></h3>
                            <div id="qc_voice_to_speech_stt-2" class="qc_voice_to_speech_stt-content">
                                <div class="qc_voice_to_speech_stt-section">
                                    <label><strong><?php esc_html_e( 'Vimeo Video ID', 'voice-widgets' ); ?></strong></label>
                                    <input type="text" id="qcld_vimeo_video_id" placeholder="<?php esc_html_e( 'Write Vimeo Video ID', 'voice-widgets' ); ?>">
                                    <p><?php esc_html_e( 'https://vimeo.com/', 'voice-widgets' ); ?> <code>1147325999</code></p>
                                    <button id="qc_voice_stt_vimeo_subtitle_generate" class="button button-primary" ><?php esc_html_e('Get Transcript', 'voice-widgets'); ?></button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="qc_voice_to_speech_stt-section">
                        <h3><?php esc_html_e( 'Rewrite', 'voice-widgets' ); ?></h3>
                        <div class="rewrite-prompt-content">
                        <label><strong><?php esc_html_e( 'Rewrite Prompt', 'voice-widgets' ); ?></strong> <?php esc_html_e( '( You can change prompt )', 'voice-widgets' ); ?></label>
                        <input type="text" id="qcld_rewrite_prompt" class="regular-text" value="<?php esc_html_e( 'Convert this raw transcript into a structured WordPress post without any HTML heading or other tags.', 'voice-widgets' ); ?>">
                        </div>
                        <button id="btn-rewrite" class="button button-secondary" disabled> <?php esc_html_e( 'AI Rewrite', 'voice-widgets' ); ?> <span class="qc_voice_pro"><?php esc_html_e( 'Pro Feature', 'voice-widgets' ); ?></span></button>
                        <div id="qc_voice_to_speech_stt-loader" class="spinner" style="float:none;"></div>
                    </div>

                    <div class="qc_voice_to_speech_stt-section result-area" style="position: relative; margin-top: 20px;">
                        <h3><?php esc_html_e( 'Final Post Result', 'voice-widgets' ); ?></h3>
                        <div id="qc_voice_to_speech_stt-status"></div>
                        <textarea id="qc_voice_to_speech_stt-result" placeholder="<?php esc_html_e( 'AI-generated post will appear here...', 'voice-widgets' ); ?>"></textarea>
                        
                        <!-- Copy Button: Hidden by default -->
                        <button id="btn-copy" class="button" style="display:none; position: absolute; top: 30px; right: 10px;">
                            📋 <?php esc_html_e( 'Copy Text', 'voice-widgets' ); ?>
                        </button>
                    </div>
                    <button id="create-post-btn" class="button button-hero" style="margin-top:10px;"><?php esc_html_e( 'Create WordPress Post', 'voice-widgets' ); ?> <span class="qc_voice_pro"><?php esc_html_e( 'Pro Feature', 'voice-widgets' ); ?></span></button>
                </div>
            </div>





                <div class="qcld-accordion-box">
                    <?php $action = 'edit.php?post_type=wp_voicemsg_record&page=qcld-voice-stt';  ?>
            <form  action="<?php echo esc_attr(admin_url($action)); ?>" method="POST" enctype="multipart/form-data">
                <div class="wppt-settings-section text_to_speech_wrap">
                    <h4><?php echo esc_html('Audio to Text Transcription', 'voice-widgets' ); ?> <i style="color:indianred; font-weight:bold"> ( <?php echo esc_html(' The Audio Transcription feature requires OpenAI Api integration. Please Enable OpenAI and add the API key', 'voice-widgets' ); ?> ) </i></h4>
                    <table class="form-table">
                        <tr valign="top">
                            <th scope="row"><?php echo esc_html('MP3 to Text Transcribe', 'voice-widgets' ); ?></th>
                            <td>
                                <input type="text" name="qcld_mp3_transcribe_form" class="regular-text" value="[qcld_mp3_transcribe_form]" />
                                <br>
                                <i><?php echo esc_html('Paste this shortcode anywhere on a page where you want the MP3 To Text Transcribe button to show', 'voice-widgets' ); ?> </i>
                            </td>
                        </tr>
                        <tr valign="top">
                            <th scope="row"><?php echo esc_html('Transcribe', 'voice-widgets' ); ?></th>
                            <td>
                                <input type="text" name="qcld_mp3_transcribe_btn_text" class="regular-text" value="<?php echo esc_attr( get_option('qcld_mp3_transcribe_btn_text') ? get_option('qcld_mp3_transcribe_btn_text') : 'Transcribe' ); ?>" />
                                <i><?php echo esc_html('You can change the text "Transcribe" button text from here', 'voice-widgets' ); ?></i>
                            </td>
                        </tr>
                        <tr valign="top">
                            <th scope="row"><?php echo esc_html('Final Post Result', 'voice-widgets' ); ?></th>
                            <td>
                                <input type="text" name="qcld_mp3_final_post_text" class="regular-text" value="<?php echo esc_attr( get_option('qcld_mp3_final_post_text') ? get_option('qcld_mp3_final_post_text') : 'Final Post Result' ); ?>" />
                                <i><?php echo esc_html('You can change the text "Final Post Result" button text from here', 'voice-widgets' ); ?></i>
                            </td>
                        </tr>
                        <tr valign="top">
                            <th scope="row"><?php echo esc_html('Max File Size', 'voice-widgets' ); ?></th>
                            <td>
                                <input type="number" name="qcld_mp3_transcribe_max_file_size" value="<?php echo esc_attr( get_option('qcld_mp3_transcribe_max_file_size') ? get_option('qcld_mp3_transcribe_max_file_size') : 20 ); ?>" /><?php echo esc_html(' ( MB ) ', 'voice-widgets' ); ?>
                                    <i><?php echo esc_html('You can change the Max File Size', 'voice-widgets' ); ?></i>
                            </td>
                        </tr>
                        <tr valign="top">
                            <th scope="row">
                                
                                <?php submit_button(); ?>
                                <?php wp_nonce_field('voice-speech-to-text'); ?>
                            </th>
                            <td>
                                
                            </td>
                        </tr>

                    </table>
                </div>
            </form>
                </div>
            </div>



            <div class="qc-col-md-3 qc-sidebar-column">

                <div class="qc-sidebar-card qc-feature-list-card">
                    <h3><?php esc_html_e('Voice Widgets Pro Features', 'voice-widgets'); ?></h3>
                    <div class="qc-pro-banner" style="margin-bottom: 15px; text-align: center; padding: 0px 50px;">
                        <a href="<?php echo esc_url('https://www.dna88.com/product/voice-widgets-pro/'); ?>" target="_blank">
                            <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/voice-widget-features.gif'); ?>"
                                alt="<?php esc_attr_e('Voice Widgets Pro', 'voice-widgets'); ?>"
                                style="max-width: 100%; height: auto; border-radius: 8px;" />
                        </a>
                    </div>
                    
                    <div class="qc-feature-accordion">
                        <!-- Integrations -->
                        <div class="qc-feature-accordion-item active">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-plugins-checked" style="margin-right: 8px; color: #3b82f6;"></span><?php esc_html_e('Integrations with other plugins', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Contact Form 7 (CF7) & WPForms', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Gravity Forms & Formidable Forms', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Fluent Forms & Asgaros Forum', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('BBPress & BuddyBoss Forums', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('WooCommerce Product Reviews', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('CF7 form submissions saved in DB', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Recorded voice link sent by email', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Stand Alone Forms -->
                        <div class="qc-feature-accordion-item">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-admin-appearance" style="margin-right: 8px; color: #f59e0b;"></span><?php esc_html_e('Stand Alone Voice Message Forms', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Floating Icon & Standalone Forms', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('5+ Premium Design Templates', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Additional text Form after voice', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Call to Action (CTA) Button Link', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Upload external Audio files', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Customize Colors & Unlimited length', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Text to Speech -->
                        <div class="qc-feature-accordion-item">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-megaphone" style="margin-right: 8px; color: #ef4444;"></span><?php esc_html_e('Text to Speech', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Read website contents to users', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('One-click Enable for pages/posts', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('20+ Voices & Multiple Languages', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Floating "Listen to this" button', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Compatible with Elementor & CPTs', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Transcribe Audios -->
                        <div class="qc-feature-accordion-item">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-rest-api" style="margin-right: 8px; color: #8b5cf6;"></span><?php esc_html_e('Transcribe Audios & Voice Transcriptions', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('AI Powered by OpenAI Whisper', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('YouTube & Vimeo Transcriptions', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Direct Microphone Transcription', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Rewrite & Convert to Blog posts', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Upload MP3, WAV, M4A, OGG files', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Speech to Text -->
                        <div class="qc-feature-accordion-item">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-microphone" style="margin-right: 8px; color: #ec4899;"></span><?php esc_html_e('Speech to Text', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Convert spoken words to text', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Dictation for any Form Field', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Google Cloud Speech integration', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Works with WooCommerce Reviews', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Supports all Major languages', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Language Learning -->
                        <div class="qc-feature-accordion-item">
                            <div class="qc-feature-accordion-header">
                                <span><span class="dashicons dashicons-welcome-learn-more" style="margin-right: 8px; color: #10b981;"></span><?php esc_html_e('Language Learning Mode', 'voice-widgets'); ?></span>
                                <span class="dashicons dashicons-arrow-down-alt2"></span>
                            </div>
                            <div class="qc-feature-accordion-content">
                                <ul>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Speaking Tests & AI Grading', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Dual Waveform Visualizer', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('AI-Powered Contextual Roleplay', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('Automated Spaced Repetition (SRS)', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('CSV Bulk Upload for Word-lists', 'voice-widgets'); ?></li>
                                    <li><span class="dashicons dashicons-yes"></span><?php esc_html_e('AI Word-List Generator (OpenAI)', 'voice-widgets'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="qc-pro-upgrade">
                        <a href="<?php echo esc_url('https://dev.dna88.com/voice-widgets/'); ?>" target="_blank"
                            class="button button-primary"><?php esc_html_e('View Full Feature List', 'voice-widgets'); ?></a>
                    </div>

                    <div class="qc-pro-upgrade">
                        <a href="<?php echo esc_url('https://www.dna88.com/product/voice-widgets-pro/'); ?>" target="_blank"
                            class="button button-primary"><?php esc_html_e('Upgrade to Pro Now', 'voice-widgets'); ?></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php
}


// Hook for Transcription
add_action('wp_ajax_qc_voice_to_speech_stt_transcribe_only', 'qc_voice_to_speech_stt_handle_transcription');
function qc_voice_to_speech_stt_handle_transcription() {
    check_ajax_referer('qc_voice_to_speech_stt_nonce', 'nonce');
    
    $api_key    = get_option('qc_voice_to_speech_stt_openai_api_key');
    $language   = isset($_POST['language']) ? sanitize_text_field(wp_unslash($_POST['language'])) :'en';

    if(empty($api_key)){
        wp_send_json_error('The Audio Transcription feature requires OpenAI Api integration. Please Enable OpenAI and add the API key.');
    }

    if ( empty( $_FILES['audio_file'] ) || empty( $_FILES['audio_file']['tmp_name'] ) || ! file_exists( $_FILES['audio_file']['tmp_name'] ) ) {
        wp_send_json_error( 'No audio file uploaded.' );
    }

    $file = $_FILES['audio_file'];

    // Call OpenAI Whisper with language parameter
    $url = 'https://api.openai.com/v1/audio/transcriptions';
    $boundary = wp_generate_password(24, false);
    $filename = !empty($file['name']) ? basename($file['name']) : 'audio.wav';
    $filetype = !empty($file['type']) ? $file['type'] : 'audio/wav';
    // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
    $file_contents = file_get_contents($file['tmp_name']);

    $payload = '';

    // file field
    $payload .= '--' . $boundary . "\r\n";
    $payload .= 'Content-Disposition: form-data; name="file"; filename="' . $filename . "\"\r\n";
    $payload .= 'Content-Type: ' . $filetype . "\r\n\r\n";
    $payload .= $file_contents . "\r\n";

    // model field
    $payload .= '--' . $boundary . "\r\n";
    $payload .= "Content-Disposition: form-data; name=\"model\"\r\n\r\n";
    $payload .= "whisper-1\r\n";

    // response_format field
    $payload .= '--' . $boundary . "\r\n";
    $payload .= "Content-Disposition: form-data; name=\"response_format\"\r\n\r\n";
    $payload .= "verbose_json\r\n";

    // language field
    $payload .= '--' . $boundary . "\r\n";
    $payload .= "Content-Disposition: form-data; name=\"language\"\r\n\r\n";
    $payload .= $language . "\r\n";

    $payload .= '--' . $boundary . "--\r\n";

    $response = wp_remote_post($url, [
        'timeout' => 300,
        'headers' => [
            'Authorization' => 'Bearer ' . $api_key,
            'Content-Type'  => 'multipart/form-data; boundary=' . $boundary,
        ],
        'body'    => $payload,
    ]);

    if (is_wp_error($response)) {
        wp_send_json_error('Transcription failed: ' . $response->get_error_message());
    }

    $response_body = wp_remote_retrieve_body($response);
    $response_data = json_decode($response_body, true);

    if (isset($response_data['segments'])) {
        wp_send_json_success($response_data['segments']);
    } else {
        wp_send_json_error('Transcription failed.');
    }
}

