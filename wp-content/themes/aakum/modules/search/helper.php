<?php

    add_action( 'aakum_after_main_css', 'search_style' );
    function search_style() {
        wp_enqueue_style( 'aakum-quick-search', get_theme_file_uri('/modules/search/assets/css/search.css'), false, AAKUM_THEME_VERSION, 'all');
    }

    add_action('wp_ajax_aakum_search_data_fetch' , 'aakum_search_data_fetch');
	add_action('wp_ajax_nopriv_aakum_search_data_fetch','aakum_search_data_fetch');
	function aakum_search_data_fetch(){

        $search_val = aakum_sanitization($_POST['search_val']);

        $the_query = new WP_Query( array( 'posts_per_page' => 5, 's' => $search_val, 'post_type' => array('post', 'product') ) );
        if( $the_query->have_posts() ) :
            while( $the_query->have_posts() ): $the_query->the_post(); ?>
                <li class="quick_search_data_item">
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php the_post_thumbnail( 'thumbnail', array( 'class' => ' ' ) ); ?>
                        <?php the_title();?>
                    </a>
                </li>
            <?php endwhile;
            wp_reset_postdata();
        else:
            echo'<p>'. esc_html__( 'No Results Found', 'aakum') .'</p>';
        endif;

        die();
}

?>