<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if (! class_exists ( 'AaKumPlusHeaderPostType' ) ) {

	class AaKumPlusHeaderPostType {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

		function __construct() {

			add_action ( 'init', array( $this, 'aakum_register_cpt' ), 5 );
			add_filter ( 'template_include', array ( $this, 'aakum_template_include' ) );
		}

		function aakum_register_cpt() {

			$labels = array (
				'name'				 => __( 'Headers', 'aakum-plus' ),
				'singular_name'		 => __( 'Header', 'aakum-plus' ),
				'menu_name'			 => __( 'Headers', 'aakum-plus' ),
				'add_new'			 => __( 'Add Header', 'aakum-plus' ),
				'add_new_item'		 => __( 'Add New Header', 'aakum-plus' ),
				'edit'				 => __( 'Edit Header', 'aakum-plus' ),
				'edit_item'			 => __( 'Edit Header', 'aakum-plus' ),
				'new_item'			 => __( 'New Header', 'aakum-plus' ),
				'view'				 => __( 'View Header', 'aakum-plus' ),
				'view_item' 		 => __( 'View Header', 'aakum-plus' ),
				'search_items' 		 => __( 'Search Headers', 'aakum-plus' ),
				'not_found' 		 => __( 'No Headers found', 'aakum-plus' ),
				'not_found_in_trash' => __( 'No Headers found in Trash', 'aakum-plus' ),
			);

			$args = array (
				'labels' 				=> $labels,
				'public' 				=> true,
				'exclude_from_search'	=> true,
				'show_in_nav_menus' 	=> false,
				'show_in_rest' 			=> true,
				'menu_position'			=> 25,
				'menu_icon' 			=> 'dashicons-heading',
				'hierarchical' 			=> false,
				'supports' 				=> array ( 'title', 'editor', 'revisions' ),
			);

			register_post_type ( 'wdt_headers', $args );
		}

		function aakum_template_include($template) {
			if ( is_singular( 'wdt_headers' ) ) {
				if ( ! file_exists ( get_stylesheet_directory () . '/single-wdt_headers.php' ) ) {
					$template = AAKUM_PLUS_DIR_PATH . 'post-types/templates/single-wdt_headers.php';
				}
			}

			return $template;
		}
	}
}

AaKumPlusHeaderPostType::instance();