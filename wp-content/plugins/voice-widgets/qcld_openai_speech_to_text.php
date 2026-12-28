<?php
defined('ABSPATH') or die("You can't access this file directly.");


function qc_wpvoicemessage_stt_voice_api_ajax(){

    check_ajax_referer( 'stt-nonce', 'security' );

    $projectId  = get_option('qc_voice_to_speech_stt_project_id');
    $fileName   = $_FILES["audio_data"]["tmp_name"];
    $language   = ( get_option('qc_voice_to_speech_stt_lang_code') != '' ? get_option('qc_voice_to_speech_stt_lang_code') : 'en-US' );

    if ( empty( $_FILES['audio_data'] ) ) {
        wp_send_json_error( 'No file uploaded.' );
    }

    $file = $_FILES['audio_data'];

    if ( $file ) {
        $speech_stt_type  = get_option('qc_voice_to_speech_stt_type');
        if(isset($speech_stt_type) && $speech_stt_type == 'google' ){
            $transcription = qc_voice_stt_transcribe_audio( $file );
        }else{
            $transcription = qc_voice_stt_openai_transcribe_audio( $file );
        }

        if ( $transcription ) {
            wp_send_json_success( array( 'message' => $transcription ) );
        } else {
            wp_send_json_error( 'Transcription failed.' );
        }
    } else {
        wp_send_json_error( $file['error'] );
    }


}

add_action('wp_ajax_qc_wpvoicemessage_stt_voice_api_ajax', 'qc_wpvoicemessage_stt_voice_api_ajax' );
add_action('wp_ajax_nopriv_qc_wpvoicemessage_stt_voice_api_ajax', 'qc_wpvoicemessage_stt_voice_api_ajax' );

add_action( 'wp_ajax_qc_voice_stt_handle_upload', 'qc_voice_stt_handle_upload_callback' );
add_action( 'wp_ajax_nopriv_qc_voice_stt_handle_upload', 'qc_voice_stt_handle_upload_callback' );
function qc_voice_stt_handle_upload_callback() {
    check_ajax_referer( 'stt-nonce', 'security' );

    if ( empty( $_FILES['audio_file'] ) ) {
        wp_send_json_error( 'No file uploaded.' );
    }

    $file = $_FILES['audio_file'];

    if ( $file ) {
        $transcription = qc_voice_stt_openai_transcribe_audio( $file );
        
        if ( $transcription ) {
            wp_send_json_success( array( 'transcription' => $transcription ) );
        } else {
            wp_send_json_error( 'Transcription failed.' );
        }
    } else {
        wp_send_json_error( $move_file['error'] );
    }
    wp_die();

}

function qc_voice_stt_openai_transcribe_audio( $file ) {
    $api_key = get_option('qc_voice_to_speech_stt_openai_api_key');
    $language   = ( get_option('qc_voice_to_speech_stt_lang_code') != '' ? get_option('qc_voice_to_speech_stt_lang_code') : 'en-US' );
    $openai_lang = substr($language, 0, 2);

    if( isset($api_key) && empty($api_key) ){
        return "Please set your OpenAI Api key";
    }

    if ( empty($file['tmp_name']) || !file_exists($file['tmp_name']) ) {
        return "Audio file not found.";
    }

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
    $payload .= $openai_lang . "\r\n";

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
        return 'API Error: ' . $response->get_error_message();
    }

    $http_code = wp_remote_retrieve_response_code($response);
    $response_body = wp_remote_retrieve_body($response);

    if ($http_code !== 200) {
        return ('API Error (' . $http_code . '): ' . $response_body);
    }

    $result = json_decode($response_body);

    $result_data = isset($result->segments) ? $result->segments : '';

    return $result_data;
}