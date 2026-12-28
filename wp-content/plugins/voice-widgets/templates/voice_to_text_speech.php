<?php
defined('ABSPATH') or die("You can't access this file directly.");

wp_enqueue_style( 'wp-color-picker' );

wp_enqueue_script( 'qc-voice-text-to-sheech', QC_VOICEWIDGET_ASSETS_URL . '/js/voice-text-to-sheech.js', ['jquery', 'wp-color-picker'], QC_VOICEWIDGET_VERSION, true );
 
$voice_obj = array(
    'ajax_url'              => admin_url('admin-ajax.php'),
    'ajax_nonce'            => wp_create_nonce( 'voice-widgets' ),
    'capture_duration'      => (get_option('stt_sound_duration')    && get_option('stt_sound_duration')     != '' ? get_option('stt_sound_duration') : MINUTE_IN_SECONDS * 10 ),
    'text_to_speech_pitch'  => (get_option('text_to_speech_pitch')  && get_option('text_to_speech_pitch')   != '' ? get_option('text_to_speech_pitch') : 1 ),
    'text_to_speech_rate'   => (get_option('text_to_speech_rate')   && get_option('text_to_speech_rate')    != '' ? get_option('text_to_speech_rate') : 1 ),
    'text_to_speech_volume' => (get_option('text_to_speech_volume') && get_option('text_to_speech_volume')  != '' ? get_option('text_to_speech_volume') : 1 ),
    'text_to_speech_voice'  => (get_option('text_to_speech_voice')  && get_option('text_to_speech_voice')   != '' ? get_option('text_to_speech_voice') : '' ),
);
wp_localize_script('qc-voice-text-to-sheech', 'voice_obj', $voice_obj);


$text_to_speech_palyer_position = get_option('text_to_speech_palyer_position');

?>

<div class="wrap">
    <h2><?php esc_html_e( 'Text to Speech Settings', 'voice-widgets' ); ?></h2>
<div class="swpm-admin-menu-wrap qc-dashboard-wrap">
    <div class="vmwpmdp-admin-panel">
      <h2><?php esc_html_e( 'Text to Speech Settings', 'voice-widgets' ); ?></h2>
    </div>

    <div class="qc-row">
        <div class="qc-col-md-9">
            <div class="qcld-accordion-box">
                <?php $action = 'edit.php?post_type=wp_voicemsg_record&page=wpvoice_to_text_speech'; ?>
                <form  action="<?php echo esc_attr($action); ?>" method="POST" enctype="multipart/form-data">
                    
                    <!-- General Settings Card -->
                    <div class="qc-settings-card">
                        <h2><span class="dashicons dashicons-admin-settings" style="vertical-align: middle; margin-right: 8px;"></span><?php esc_html_e( 'General TTS Settings', 'voice-widgets' ); ?></h2>
                        <table class="form-table">
                            <tbody>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Enable Voice Text Speech', 'voice-widgets' ); ?></th>
                                    <td>
                                        <input type="checkbox" name="text_to_speech_enable" size="100" value="<?php echo (get_option('text_to_speech_enable')!=''? esc_attr( get_option('text_to_speech_enable')) : '1' ); ?>" <?php echo (get_option('text_to_speech_enable') == '' ? esc_attr( get_option('text_to_speech_enable')): esc_attr( 'checked="checked"' )); ?>>  
                                        <br><i><?php esc_html_e( 'Select this option to enable Text to Speech on your website', 'voice-widgets' ); ?></i>                         
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Voice Selection:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <select id="text_to_speech_voice" name="text_to_speech_voice" style="max-width: 400px;"></select>
                                        <p class="description"><?php esc_html_e( 'Select the preferred voice for speech synthesis.', 'voice-widgets' ); ?></p>                        
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Pitch:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <input id="text_to_speech_pitch" name="text_to_speech_pitch" type="range" min="0.1" max="2" step="0.1" value="<?php echo (get_option('text_to_speech_pitch')!=''? esc_attr( get_option('text_to_speech_pitch')) : 1 ); ?>" >
                                            <output for="text_to_speech_pitch" style="font-weight: bold; color: var(--primary-color);"><?php echo (get_option('text_to_speech_pitch')!=''? esc_attr( get_option('text_to_speech_pitch')) : 1 ); ?></output>
                                        </div>
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Rate:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <input id="text_to_speech_rate" name="text_to_speech_rate" type="range" min="0.1" max="2" step="0.1" value="<?php echo (get_option('text_to_speech_rate')!=''? esc_attr( get_option('text_to_speech_rate')) : 1 ); ?>" >
                                            <output for="text_to_speech_rate" style="font-weight: bold; color: var(--primary-color);"><?php echo (get_option('text_to_speech_rate')!=''? esc_attr( get_option('text_to_speech_rate')) : 1 ); ?></output>
                                        </div>
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Volume:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <input id="text_to_speech_volume" name="text_to_speech_volume" type="range" min="0" max="1" step="0.1" value="<?php echo (get_option('text_to_speech_volume')!=''? esc_attr( get_option('text_to_speech_volume')) : 1 ); ?>" >
                                            <output for="text_to_speech_volume" style="font-weight: bold; color: var(--primary-color);"><?php echo (get_option('text_to_speech_volume')!=''? esc_attr( get_option('text_to_speech_volume')) : 1 ); ?></output>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Appearance & Display Card -->
                    <div class="qc-settings-card">
                        <h2><span class="dashicons dashicons-visibility" style="vertical-align: middle; margin-right: 8px;"></span><?php esc_html_e( 'Appearance & Display', 'voice-widgets' ); ?></h2>
                        <table class="form-table">
                            <tbody>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Button Text', 'voice-widgets' ); ?></th>
                                    <td>
                                        <input type="text" name="text_to_speech_btn_text" size="30" value="<?php echo (get_option('text_to_speech_btn_text')!=''? esc_attr( get_option('text_to_speech_btn_text')) : 'Listen To This' ); ?>">
                                        <p class="description"><?php esc_html_e( 'The text shown on the TTS trigger button.', 'voice-widgets' ); ?></p>
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Player Position', 'voice-widgets' ); ?></th>
                                    <td>
                                        <select id="text_to_speech_palyer_position" name="text_to_speech_palyer_position">
                                            <option value=""><?php esc_html_e( 'Select Position', 'voice-widgets' ); ?></option>
                                            <option value="<?php esc_attr_e( 'before_title', 'voice-widgets' ); ?>" <?php selected( $text_to_speech_palyer_position, 'before_title' ); ?> ><?php esc_html_e( 'Before Title', 'voice-widgets' ); ?></option>
                                            <option value="<?php esc_attr_e( 'after_title', 'voice-widgets' ); ?>" <?php selected( $text_to_speech_palyer_position, 'after_title' ); ?> ><?php esc_html_e( 'After Title', 'voice-widgets' ); ?></option>
                                            <option value="<?php esc_attr_e( 'before_content', 'voice-widgets' ); ?>" <?php selected( $text_to_speech_palyer_position, 'before_content' ); ?> ><?php esc_html_e( 'Before Content', 'voice-widgets' ); ?></option>
                                            <option value="<?php esc_attr_e( 'after_content', 'voice-widgets' ); ?>" <?php selected( $text_to_speech_palyer_position, 'after_content' ); ?> ><?php esc_html_e( 'After Content', 'voice-widgets' ); ?></option>
                                        </select>  
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Show on Pages', 'voice-widgets' ); ?></th>
                                    <td>
                                        <div style="margin-bottom: 10px;">
                                            <label class="radio-inline">
                                                <input class="qcld_page_call_text_to_speech-show-pages" type="radio" name="qcld_page_call_text_to_speech_show_pages" value="on" <?php echo esc_attr(get_option('qcld_page_call_text_to_speech_show_pages') !== 'off' ? 'checked' : ''); ?>> <?php  esc_html_e( 'All Pages', 'voice-widgets' ); ?>
                                            </label>
                                            <label class="radio-inline" style="margin-left: 20px;">
                                                <input class="qcld_page_call_text_to_speech-show-pages" type="radio" name="qcld_page_call_text_to_speech_show_pages" value="off" <?php echo(get_option('qcld_page_call_text_to_speech_show_pages') == 'off' ? 'checked' : ''); ?>> <?php  esc_html_e( 'Selected Pages Only', 'voice-widgets' ); ?>
                                            </label>
                                        </div>
                                        <div id="qcld_page_call_text_to_speech-show-pages-list" style="max-height: 200px; overflow-y: auto; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px; background: #fff;">
                                            <ul class="checkbox-list">
                                                <?php
                                                $qcld_page_call_text_to_speech_pages = get_pages();
                                                $qcld_page_call_text_to_speech_select_pages = unserialize(get_option('qcld_page_call_text_to_speech_show_pages_list'));
                                                if(empty($qcld_page_call_text_to_speech_select_pages)){ $qcld_page_call_text_to_speech_select_pages = array(); }
                                                foreach ($qcld_page_call_text_to_speech_pages as $qcld_page_call_text_to_speech_page) { ?>
                                                    <li>
                                                        <label><input type="checkbox" name="qcld_page_call_text_to_speech_show_pages_list[]" value="<?php echo esc_attr($qcld_page_call_text_to_speech_page->ID); ?>" <?php echo(in_array($qcld_page_call_text_to_speech_page->ID, $qcld_page_call_text_to_speech_select_pages) == true ? 'checked' : ''); ?> > <?php echo esc_html($qcld_page_call_text_to_speech_page->post_title); ?></label>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>                 
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Show on Blog Posts', 'voice-widgets' ); ?></th>
                                    <td>
                                        <label class="radio-inline">
                                            <input type="radio" name="qcld_page_call_text_to_speech_show_blog_posts" value="on" <?php echo esc_attr(get_option('qcld_page_call_text_to_speech_show_blog_posts') !== 'off' ? 'checked' : ''); ?>> <?php  esc_html_e( 'YES', 'voice-widgets' ); ?>
                                        </label>
                                        <label class="radio-inline" style="margin-left: 20px;">
                                            <input type="radio" name="qcld_page_call_text_to_speech_show_blog_posts" value="off" <?php echo(get_option('qcld_page_call_text_to_speech_show_blog_posts') == 'off' ? 'checked' : ''); ?>> <?php  esc_html_e( 'NO', 'voice-widgets' ); ?>
                                        </label>                
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Show on Custom Post Types', 'voice-widgets' ); ?></th>
                                    <td>
                                        <p class="description" style="color: #ef4444; font-weight: 600;"><?php esc_html_e( 'Upgrade to Pro for Custom Post Type support.', 'voice-widgets' ); ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Shortcodes Card -->
                    <div class="qc-settings-card">
                        <h2><span class="dashicons dashicons-shortcode" style="vertical-align: middle; margin-right: 8px;"></span><?php esc_html_e( 'Shortcodes', 'voice-widgets' ); ?></h2>
                        <table class="form-table">
                            <tbody>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Button Shortcode:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <code>[wp_button_voice btn_text="Listen to this"]</code>
                                        <p class="description"><?php esc_html_e( 'Show the TTS button anywhere.', 'voice-widgets' ); ?></p>
                                    </td>
                                </tr>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Text Wrap Shortcode:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <code>[wp_button_text_to_speech] wrapped text here [/wp_button_text_to_speech]</code>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Styling Card -->
                    <div class="qc-settings-card">
                        <h2><span class="dashicons dashicons-admin-appearance" style="vertical-align: middle; margin-right: 8px;"></span><?php esc_html_e( 'Styling Options', 'voice-widgets' ); ?></h2>
                        <table class="form-table">
                            <tbody>
                                <tr valign="top">
                                    <th scope="row"><?php esc_html_e( 'Colors:', 'voice-widgets' ); ?></th>
                                    <td>
                                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                                            <div>
                                                <label><?php esc_html_e( 'Background', 'voice-widgets' ); ?></label><br>
                                                <input type="text" name="text_to_speech_background_color" value="<?php echo esc_attr( get_option('text_to_speech_background_color') ); ?>" class="text_to_speech-bg-color">
                                            </div>
                                            <div>
                                                <label><?php esc_html_e( 'Hover', 'voice-widgets' ); ?></label><br>
                                                <input type="text" name="text_to_speech_bg_hover_color" value="<?php echo esc_attr( get_option('text_to_speech_bg_hover_color') ); ?>" class="text_to_speech-bg-color">
                                            </div>
                                            <div>
                                                <label><?php esc_html_e( 'Text', 'voice-widgets' ); ?></label><br>
                                                <input type="text" name="text_to_speech_font_color" value="<?php echo esc_attr( get_option('text_to_speech_font_color') ); ?>" class="text_to_speech-bg-color">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 30px;">
                        <input type="submit" class="button button-primary" name="submit" id="submit" value="<?php esc_attr_e('Save All Settings', 'voice-widgets'); ?>" style="padding: 10px 30px; height: auto; font-size: 16px; border-radius: 8px;"/>
                    </div>
                    <?php wp_nonce_field('voice-to-text-speech'); ?>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="qc-col-md-3 qc-sidebar-column">
            <div class="qc-sidebar-card qc-feature-list-card">
                <h3><?php esc_html_e('Voice Widgets Pro Features', 'voice-widgets'); ?></h3>
                
                <div class="qc-pro-banner" style="margin: 15px 0; text-align: center;">
                    <a href="<?php echo esc_url('https://www.dna88.com/product/voice-widgets-pro/'); ?>" target="_blank">
                        <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/voice-widget-features.gif'); ?>" style="max-width: 100%; border-radius: 12px;" />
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
</div>