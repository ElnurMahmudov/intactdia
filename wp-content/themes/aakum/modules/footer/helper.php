<?php
add_action( 'aakum_after_main_css', 'footer_style' );
function footer_style() {
    wp_enqueue_style( 'aakum-footer', get_theme_file_uri('/modules/footer/assets/css/footer.css'), false, AAKUM_THEME_VERSION, 'all');
}

add_action( 'aakum_footer', 'footer_content' );
function footer_content() {
    aakum_template_part( 'content', 'content', 'footer' );
}