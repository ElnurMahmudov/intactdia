<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if (! class_exists ( 'AaKumPlusFooterPostType' ) ) {

	class AaKumPlusFooterPostType {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

		function __construct() {

			add_action ( 'init', array( $this, 'aakum_register_cpt' ) );
			add_filter ( 'template_include', array ( $this, 'aakum_template_include' ) );
		}

		function aakum_register_cpt() {

			$labels = array (
				'name'				 => __( 'Footers', 'aakum-plus' ),
				'singular_name'		 => __( 'Footer', 'aakum-plus' ),
				'menu_name'			 => __( 'Footers', 'aakum-plus' ),
				'add_new'			 => __( 'Add Footer', 'aakum-plus' ),
				'add_new_item'		 => __( 'Add New Footer', 'aakum-plus' ),
				'edit'				 => __( 'Edit Footer', 'aakum-plus' ),
				'edit_item'			 => __( 'Edit Footer', 'aakum-plus' ),
				'new_item'			 => __( 'New Footer', 'aakum-plus' ),
				'view'				 => __( 'View Footer', 'aakum-plus' ),
				'view_item' 		 => __( 'View Footer', 'aakum-plus' ),
				'search_items' 		 => __( 'Search Footers', 'aakum-plus' ),
				'not_found' 		 => __( 'No Footers found', 'aakum-plus' ),
				'not_found_in_trash' => __( 'No Footers found in Trash', 'aakum-plus' ),
			);

			$args = array (
				'labels' 				=> $labels,
				'public' 				=> true,
				'exclude_from_search'	=> true,
				'show_in_nav_menus' 	=> false,
				'show_in_rest' 			=> true,
				'menu_position'			=> 26,
				'menu_icon' 			=> 'dashicons-editor-insertmore',
				'hierarchical' 			=> false,
				'supports' 				=> array ( 'title', 'editor', 'revisions' ),
			);

			register_post_type ( 'wdt_footers', $args );
		}

		function aakum_template_include($template) {
			if ( is_singular( 'wdt_footers' ) ) {
				if ( ! file_exists ( get_stylesheet_directory () . '/single-wdt_footers.php' ) ) {
					$template = AAKUM_PLUS_DIR_PATH . 'post-types/templates/single-wdt_footers.php';
				}
			}

			return $template;
		}
	}
}

AaKumPlusFooterPostType::instance();