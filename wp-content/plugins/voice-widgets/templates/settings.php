<?php
defined('ABSPATH') or die("No direct script access!");
?>
<div class="wrap">
  <h2><?php esc_html_e('Welcome to the Voice Widget for Contact Form 7', 'voice-widgets'); ?></h2>
<div class="swpm-admin-menu-wrap qc-dashboard-wrap" id="tabs">
  <div class="qc-voice-widgets-admin-panel">
    <h2><?php esc_html_e('Welcome to the Voice Widget for Contact Form 7', 'voice-widgets'); ?></h2>
    <p><?php esc_html_e('Configure your voice messaging settings below.', 'voice-widgets'); ?></p>
  </div>

  <div class="qc-row">
    <div class="qc-col-md-9">
      <ul class="nav-tab-wrapper qc_voice_nav_container">
        <li style="margin-bottom:0px"><a class="nav-tab qc_voice_click_handle nav-tab-active"
            href="#tab-1"><?php esc_html_e('General Settings', 'voice-widgets') ?></a></li>
        <li style="margin-bottom:0px"><a class="nav-tab qc_voice_click_handle"
            href="#tab-2"><?php esc_html_e('Help', 'voice-widgets') ?></a></li>
      </ul>

      <div id="tab-1">
        <form method="post" action="options.php">
          <?php settings_fields('qc-voice-widgets-settings-group'); ?>
          <?php do_settings_sections('qc-voice-widgets-settings-group'); ?>
          
          <div class="qc-settings-card">
            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Record Audio Button Text', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="text" name="qc_voice_widget_lan_record_audio" value="<?php echo (get_option('qc_voice_widget_lan_record_audio') != '' ? esc_attr(get_option('qc_voice_widget_lan_record_audio')) : 'Record Audio'); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('The text displayed on the main record button.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Speak Now Message', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="text" name="qc_voice_widget_lan_speak_now" value="<?php echo (get_option('qc_voice_widget_lan_speak_now') != '' ? esc_attr(get_option('qc_voice_widget_lan_speak_now')) : 'Speak now'); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('Instructions shown when the user starts speaking.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Stop & Save Button Text', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="text" name="qc_voice_widget_lan_stop_save" value="<?php echo (get_option('qc_voice_widget_lan_stop_save') != '' ? esc_attr(get_option('qc_voice_widget_lan_stop_save')) : 'Stop & Save'); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('Text for the button that finishes the recording.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Canvas Error Message', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="text" name="qc_voice_widget_lan_canvas_not_available" value="<?php echo (get_option('qc_voice_widget_lan_canvas_not_available') != '' ? esc_attr(get_option('qc_voice_widget_lan_canvas_not_available')) : 'Canvas not available'); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('Error message if the visualizer cannot be displayed.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Processing Request Message', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="text" name="qc_voice_widget_lan_please_wait" value="<?php echo (get_option('qc_voice_widget_lan_please_wait') != '' ? esc_attr(get_option('qc_voice_widget_lan_please_wait')) : 'Please wait while processing your request.'); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('Shown while the audio is being processed.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Audio Output Format', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <select name="convert_recorded_audio">
                  <option value=""> <?php esc_html_e('Default (.mp3)', 'voice-widgets') ?> </option>
                  <option value="mp3" <?php echo (get_option('convert_recorded_audio') == 'mp3' ? esc_attr('selected') : ''); ?>> <?php esc_html_e('MP3 (MPEG-1 Audio Layer III)', 'voice-widgets') ?> </option>
                  <option value="wav" <?php echo (get_option('convert_recorded_audio') == 'wav' ? esc_attr('selected') : ''); ?>> <?php esc_html_e('Waveform Audio (.wav)', 'voice-widgets') ?> </option>
                  <option value="ogg" <?php echo (get_option('convert_recorded_audio') == 'ogg' ? esc_attr('selected') : ''); ?>> <?php esc_html_e('Ogg Vorbis (.ogg)', 'voice-widgets') ?> </option>
                </select>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Max Record Duration (Min)', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <input type="number" name="stt_sound_duration" value="<?php echo (get_option('stt_sound_duration') != '' ? esc_attr(get_option('stt_sound_duration')) : 1); ?>" />
                <span class="qc-settings-help"><?php esc_html_e('Max recording duration in minutes. Default is 10.', 'voice-widgets') ?></span>
              </div>
            </div>

            <div class="qc-settings-field">
              <label class="qc-settings-label"><?php esc_html_e('Zapier Webhook', 'voice-widgets') ?></label>
              <div class="qc-settings-input-wrap">
                <label style="display: flex; align-items: center; gap: 8px;">
                  <input type="checkbox" name="voice_cf7_enable_audio_webhooks" value="1" <?php checked(get_option('voice_cf7_enable_audio_webhooks'), '1'); ?> />
                  <span><?php esc_html_e('Enable Zapier Webhook Integration', 'voice-widgets') ?></span>
                </label>
              </div>
            </div>
          </div>

          <div style="margin-top: 30px;">
            <?php submit_button(); ?>
          </div>
        </form>
      </div>
      <div id="tab-2">
        <div class="qc-voice-widgets-accordion">

          <div class="qc-voice-widgets-accordion-item">
            <input type="checkbox" id="accordion2">
            <label for="accordion2" class="qc-voice-widgets-accordion-item-title"><span
                class="icon"></span><?php esc_html_e('How can I enter voice message field to my contact forms?', 'voice-widgets'); ?></label>
            <div class="qc-voice-widgets-accordion-item-desc">
              <?php esc_html_e('Navigate to Contact form 7->Add/Edit a form in wp-admin and Press the Voice Message button to insert shortcode in the form.', 'voice-widgets'); ?><br><br>
              <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/screenshot-1.jpg'); ?>" />
            </div>
          </div>

          <div class="qc-voice-widgets-accordion-item">
            <input type="checkbox" id="accordion3">
            <label for="accordion3" class="qc-voice-widgets-accordion-item-title"><span
                class="icon"></span><?php esc_html_e('How can I set voice field with Contact from 7 email  setting?', 'voice-widgets'); ?></label>
            <div class="qc-voice-widgets-accordion-item-desc">
              <?php esc_html_e('Navigate to Contact form 7->Add/Edit. Select the Mail tab and add [qcwpvoicemessage] this shortcode with your mail body.', 'voice-widgets'); ?><br><br>
              <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/screenshot-2.png'); ?>" />
            </div>
          </div>

          <div class="qc-voice-widgets-accordion-item">
            <input type="checkbox" id="accordion4">
            <label for="accordion4" class="qc-voice-widgets-accordion-item-title"><span
                class="icon"></span><?php esc_html_e('Where Can I Listen to my Voice Message?', 'voice-widgets'); ?></label>
            <div class="qc-voice-widgets-accordion-item-desc">
              <?php esc_html_e('If a user records a voice message, you will receive a link in the email sent by Contact Form 7.  In the Pro Version, the voice messages can be accessed from a sub menu of voice widgets', 'voice-widgets'); ?>
            </div>
          </div>

          <div class="qc-voice-widgets-accordion-item">
            <input type="checkbox" id="accordion5">
            <label for="accordion5" class="qc-voice-widgets-accordion-item-title"><span
                class="icon"></span><?php esc_html_e('I received a email but not voice message?', 'voice-widgets'); ?></label>
            <div class="qc-voice-widgets-accordion-item-desc">
              <?php esc_html_e('Make sure you add this [qcwpvoicemessage] shortcode to your contact form 7 mail body. Then if a user records a voice message, you will receive a link in the email sent by Contact Form 7', 'voice-widgets'); ?>
            </div>
          </div>

          <div class="qc-voice-widgets-accordion-item">
            <input type="checkbox" id="accordion12">
            <label for="accordion12" class="qc-voice-widgets-accordion-item-title"><span
                class="icon"></span><?php esc_html_e('How can I use CF7 Audio Record with Zapier Webhook', 'voice-widgets'); ?>
            </label>
            <div class="qc-voice-widgets-accordion-item-desc">
              <p><?php esc_html_e('You can use Zapier Webhook with', 'voice-widgets'); ?> <a
                  href="<?php echo esc_url('https://wordpress.org/plugins/cf7-to-zapier/'); ?>"
                  target="_blank"><?php esc_html_e('CF7 to Webhook', 'voice-widgets'); ?></a>
                <?php esc_html_e('plugin', 'voice-widgets'); ?></p>
              <p>
                <strong><?php esc_html_e('Please install CF7 to Webhook plugin and following below step', 'voice-widgets'); ?></strong>
              </p>
              <h4><?php esc_html_e('STEP 1', 'voice-widgets'); ?></h4>
              <?php esc_html_e('Enable Audio Record Zapier Webhook from Voice Widgets -> Settings', 'voice-widgets'); ?>
              <br>
              <br>
              <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/webhook/webhook-settings.png'); ?>">
              <h4><?php esc_html_e('STEP 2', 'voice-widgets'); ?></h4>
              <?php esc_html_e('Set Special Mail Tags Field with', 'voice-widgets'); ?>
              <?php esc_attr_e('[qcwpvoicemessage]', 'voice-widgets'); ?>
              <br>
              <br>
              <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/webhook/webhook-settings-1.png'); ?>">
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="qc-col-md-3 qc-sidebar-column">

      <div class="qc-sidebar-card qc-feature-list-card">
        <h3><?php esc_html_e('Voice Widgets Pro Features', 'voice-widgets'); ?></h3>
        <div class="qc-pro-banner" style="margin-bottom: 15px; text-align: center;">
          <a href="<?php echo esc_url('https://www.dna88.com/product/voice-widgets-pro/'); ?>" target="_blank">
            <img src="<?php echo esc_url(QC_VOICEWIDGET_ASSETS_URL . 'images/voice-widget-features.gif'); ?>" alt="<?php esc_attr_e('Voice Widgets Pro', 'voice-widgets'); ?>" style="max-width: 100%; height: auto; border-radius: 8px;" />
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