<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'AaKumProSiteTitle' ) ) {
    class AaKumProSiteTitle {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->load_modules();
        }

        function load_modules() {
            include_once AAKUM_PRO_DIR_PATH.'modules/site-title/customizer/index.php';
        }
    }
}

AaKumProSiteTitle::instance();