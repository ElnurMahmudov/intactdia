<?php

if( ! function_exists('aakum_event_breadcrumb_title') ) {
    function aakum_event_breadcrumb_title($title) {
        if( get_post_type() == 'tribe_events' && is_single()) {
            $etitle = esc_html__( 'Event Detail', 'aakum' );
            return '<h1>'.$etitle.'</h1>';
        } else {
            return $title;
        }
    }

    add_filter( 'aakum_breadcrumb_title', 'aakum_event_breadcrumb_title', 20, 1 );
}

?>