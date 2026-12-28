<?php

if( !class_exists( 'AaKum_Loader' ) ) {

    class AaKum_Loader {

        private static $_instance = null;

        private $theme_defaults = array ();

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->define_constants();
            $this->load_helpers();

            $this->theme_defaults = aakum_theme_defaults();

            add_action( 'after_setup_theme', array( $this, 'set_theme_support' ) );

            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_js' ), 50 );

            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_css' ), 50 );
            add_action( 'wp_enqueue_scripts', array( $this, 'add_inline_style' ), 60 );

            add_action( 'aakum_before_main_css', array( $this, 'add_google_fonts' ) );

            add_action( 'after_setup_theme', array( $this, 'include_module_helpers' ) );

        }

        function define_constants() {
            define( 'AAKUM_ROOT_DIR', get_template_directory() );
            define( 'AAKUM_ROOT_URI', get_template_directory_uri() );
            define( 'AAKUM_MODULE_DIR', AAKUM_ROOT_DIR.'/modules'  );
            define( 'AAKUM_MODULE_URI', AAKUM_ROOT_URI.'/modules' );
            define( 'AAKUM_LANG_DIR', AAKUM_ROOT_DIR.'/languages' );

            $theme = wp_get_theme();
            define( 'AAKUM_THEME_NAME', $theme->get('Name'));
            define( 'AAKUM_THEME_VERSION', $theme->get('Version'));
        }

        function load_helpers() {
            include_once AAKUM_ROOT_DIR . '/helpers/helper.php';
        }

        function set_theme_support() {
            load_theme_textdomain( 'aakum', AAKUM_LANG_DIR );
            add_theme_support( 'automatic-feed-links' );
            add_theme_support( 'title-tag' );
            add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
            add_theme_support( 'post-formats', array('status', 'quote', 'gallery', 'image', 'video', 'audio', 'link', 'aside', 'chat'));
            add_theme_support( 'post-thumbnails' );
            add_theme_support( 'custom-logo' );
            add_theme_support( 'custom-background', array( 'default-color' => '#d1e4dd' ) );
            add_theme_support( 'custom-header' );

			add_theme_support( 'align-wide' ); // Gutenberg wide images.
            add_theme_support( 'editor-color-palette', array(
                array(
                    'name'  => esc_html__( 'Primary Color', 'aakum' ),
                    'slug'  => 'primary',
                    'color'	=> $this->theme_defaults['primary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Secondary Color', 'aakum' ),
                    'slug'  => 'secondary',
                    'color' => $this->theme_defaults['secondary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Tertiary Color', 'aakum' ),
                    'slug'  => 'tertiary',
                    'color' => $this->theme_defaults['tertiary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Body Background Color', 'aakum' ),
                    'slug'  => 'body-bg',
                    'color' => $this->theme_defaults['body_bg_color'],
                ),
                array(
                    'name'  => esc_html__( 'Body Text Color', 'aakum' ),
                    'slug'  => 'body-text',
                    'color' => $this->theme_defaults['body_text_color'],
                ),
                array(
                    'name'  => esc_html__( 'Alternate Color', 'aakum' ),
                    'slug'  => 'alternate',
                    'color' => $this->theme_defaults['headalt_color'],
                ),
                array(
                    'name'  => esc_html__( 'Transparent Color', 'aakum' ),
                    'slug'  => 'transparent',
                    'color' => 'rgba(0,0,0,0)',
                )
            ) );

            add_theme_support( 'editor-styles' );
            add_editor_style( './assets/css/style-editor.css' );

            $GLOBALS['content_width'] = apply_filters( 'aakum_set_content_width', 1230 );
            register_nav_menus( array(
                'main-menu' => esc_html__('Main Menu', 'aakum'),
            ) );
        }

        function enqueue_js() {

            wp_enqueue_script('jquery-select2', get_theme_file_uri('/assets/lib/select2/select2.full.js'), array('jquery'), false, true);

            /**
             * Before Hook
             */
            do_action( 'aakum_before_enqueue_js' );

                wp_enqueue_script('aakum-jqcustom', get_theme_file_uri('/assets/js/custom.js'), array('jquery'), false, true);

                if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
				    wp_enqueue_script( 'comment-reply' );
			    }

            /**
             * After Hook
             */
            do_action( 'aakum_after_enqueue_js' );

        }

        function enqueue_css() {
            /**
             * Before Hook
             */
            do_action( 'aakum_before_main_css' );

                wp_enqueue_style( 'aakum', get_stylesheet_uri(), false, AAKUM_THEME_VERSION, 'all' );
                wp_enqueue_style( 'aakum-icons', get_theme_file_uri('/assets/css/icons.css'), false, AAKUM_THEME_VERSION, 'all');

                $css = $this->generate_theme_default_css();
                if( !empty( $css ) ) {
                    wp_add_inline_style( 'aakum', ':root {'.$css.'}' );
                }

                wp_enqueue_style( 'aakum-base', get_theme_file_uri('/assets/css/base.css'), false, AAKUM_THEME_VERSION, 'all');
                wp_enqueue_style( 'aakum-grid', get_theme_file_uri('/assets/css/grid.css'), false, AAKUM_THEME_VERSION, 'all');
                wp_enqueue_style( 'aakum-layout', get_theme_file_uri('/assets/css/layout.css'), false, AAKUM_THEME_VERSION, 'all');
                wp_enqueue_style( 'aakum-widget', get_theme_file_uri('/assets/css/widget.css'), false, AAKUM_THEME_VERSION, 'all');

                wp_enqueue_style( 'additional-css', get_theme_file_uri('/assets/css/additional-css.css'), false, AAKUM_THEME_VERSION, 'all');
                wp_enqueue_style( 'layout-1', get_theme_file_uri('/assets/css/layout-1.css'), false, AAKUM_THEME_VERSION, 'all');

                 if( is_rtl() ) {
                    wp_enqueue_style( 'aakum-rtl', get_theme_file_uri('/assets/css/rtl.css'), false, AAKUM_THEME_VERSION, 'all');
                }

            /**
             * After Hook
             */
            do_action( 'aakum_after_main_css' );

            wp_enqueue_style( 'jquery-select2', get_theme_file_uri('/assets/lib/select2/select2.css'), false, AAKUM_THEME_VERSION, 'all');

            wp_enqueue_style( 'aakum-theme', get_theme_file_uri('/assets/css/theme.css'), false, AAKUM_THEME_VERSION, 'all');
        }

        function generate_theme_default_css() {

            $css = '';

            $css .= apply_filters( 'aakum_primary_color_css_var',  '--wdtPrimaryColor: '.$this->theme_defaults['primary_color'].';' );
            $css .= apply_filters( 'aakum_primary_rgb_color_css_var',  '--wdtPrimaryColorRgb: '.$this->theme_defaults['primary_color_rgb'].';' );
            $css .= apply_filters( 'aakum_secondary_color_css_var',  '--wdtSecondaryColor: '.$this->theme_defaults['secondary_color'].';' );
            $css .= apply_filters( 'aakum_secondary_rgb_color_css_var',  '--wdtSecondaryColorRgb: '.$this->theme_defaults['secondary_color_rgb'].';' );
            $css .= apply_filters( 'aakum_tertiary_color_css_var',  '--wdtTertiaryColor: '.$this->theme_defaults['tertiary_color'].';' );
            $css .= apply_filters( 'aakum_tertiary_rgb_color_css_var',  '--wdtTertiaryColorRgb: '.$this->theme_defaults['tertiary_color_rgb'].';' );
            $css .= apply_filters( 'aakum_body_bg_color_css_var',  '--wdtBodyBGColor: '.$this->theme_defaults['body_bg_color'].';' );
            $css .= apply_filters( 'aakum_body_bg_rgb_color_css_var',  '--wdtBodyBGColorRgb: '.$this->theme_defaults['body_bg_color_rgb'].';' );
            $css .= apply_filters( 'aakum_body_text_color_css_var',  '--wdtBodyTxtColor:'.$this->theme_defaults['body_text_color'].';' );
            $css .= apply_filters( 'aakum_body_text_rgb_color_css_var',  '--wdtBodyTxtColorRgb:'.$this->theme_defaults['body_text_color_rgb'].';' );
            $css .= apply_filters( 'aakum_headalt_color_css_var',  '--wdtHeadAltColor: '.$this->theme_defaults['headalt_color'].';' );
            $css .= apply_filters( 'aakum_headalt_rgb_color_css_var',  '--wdtHeadAltColorRgb: '.$this->theme_defaults['headalt_color_rgb'].';' );
            $css .= apply_filters( 'aakum_link_color_css_var',  '--wdtLinkColor: '.$this->theme_defaults['link_color'].';' );
            $css .= apply_filters( 'aakum_link_rgb_color_css_var',  '--wdtLinkColorRgb: '.$this->theme_defaults['link_color_rgb'].';' );
            $css .= apply_filters( 'aakum_link_hover_color_css_var',  '--wdtLinkHoverColor: '.$this->theme_defaults['link_hover_color'].';' );
            $css .= apply_filters( 'aakum_link_hover_rgb_color_css_var',  '--wdtLinkHoverColorRgb: '.$this->theme_defaults['link_hover_color_rgb'].';' );
            $css .= apply_filters( 'aakum_border_color_css_var',  '--wdtBorderColor: '.$this->theme_defaults['border_color'].';' );
            $css .= apply_filters( 'aakum_border_rgb_color_css_var',  '--wdtBorderColorRgb: '.$this->theme_defaults['border_color_rgb'].';' );
            $css .= apply_filters( 'aakum_accent_text_color_css_var',  '--wdtAccentTxtColor: '.$this->theme_defaults['accent_text_color'].';' );
            $css .= apply_filters( 'aakum_accent_text_rgb_color_css_var',  '--wdtAccentTxtColorRgb: '.$this->theme_defaults['accent_text_color_rgb'].';' );

            if(isset($this->theme_defaults['body_typo']) && !empty($this->theme_defaults['body_typo'])) {

                $body_typo_css_var = apply_filters( 'aakum_body_typo_customizer_update',  $this->theme_defaults['body_typo'] );

                $css .=  '--wdtFontTypo_Base: '.$body_typo_css_var['font-fallback'].';';
                $css .=  '--wdtFontWeight_Base: '.$body_typo_css_var['font-weight'].';';
                $css .=  '--wdtFontSize_Base: '.$body_typo_css_var['fs-desktop'].$body_typo_css_var['fs-desktop-unit'].';';
                $css .=  '--wdtLineHeight_Base: '.$body_typo_css_var['lh-desktop'].$body_typo_css_var['lh-desktop-unit'].';';
            }

            if(isset($this->theme_defaults['h1_typo']) && !empty($this->theme_defaults['h1_typo'])) {

                $h1_typo_css_var = apply_filters( 'aakum_h1_typo_customizer_update',  $this->theme_defaults['h1_typo'] );

                $css .= '--wdtFontTypo_Alt: '.$h1_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_Alt: '.$h1_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_Alt: '.$h1_typo_css_var['fs-desktop'].$h1_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_Alt: '.$h1_typo_css_var['lh-desktop'].$h1_typo_css_var['lh-desktop-unit'].';';

                $css .= '--wdtFontTypo_H1: '.$h1_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H1: '.$h1_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H1: '.$h1_typo_css_var['fs-desktop'].$h1_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H1: '.$h1_typo_css_var['lh-desktop'].$h1_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['h2_typo']) && !empty($this->theme_defaults['h2_typo'])) {

                $h2_typo_css_var = apply_filters( 'aakum_h2_typo_customizer_update',  $this->theme_defaults['h2_typo'] );

                $css .= '--wdtFontTypo_H2: '.$h2_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H2: '.$h2_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H2: '.$h2_typo_css_var['fs-desktop'].$h2_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H2: '.$h2_typo_css_var['lh-desktop'].$h2_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['h3_typo']) && !empty($this->theme_defaults['h3_typo'])) {

                $h3_typo_css_var = apply_filters( 'aakum_h3_typo_customizer_update',  $this->theme_defaults['h3_typo'] );

                $css .= '--wdtFontTypo_H3: '.$h3_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H3: '.$h3_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H3: '.$h3_typo_css_var['fs-desktop'].$h3_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H3: '.$h3_typo_css_var['lh-desktop'].$h3_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['h4_typo']) && !empty($this->theme_defaults['h4_typo'])) {

                $h4_typo_css_var = apply_filters( 'aakum_h4_typo_customizer_update',  $this->theme_defaults['h4_typo'] );

                $css .= '--wdtFontTypo_H4: '.$h4_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H4: '.$h4_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H4: '.$h4_typo_css_var['fs-desktop'].$h4_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H4: '.$h4_typo_css_var['lh-desktop'].$h4_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['h5_typo']) && !empty($this->theme_defaults['h5_typo'])) {

                $h5_typo_css_var = apply_filters( 'aakum_h5_typo_customizer_update',  $this->theme_defaults['h5_typo'] );

                $css .= '--wdtFontTypo_H5: '.$h5_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H5: '.$h5_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H5: '.$h5_typo_css_var['fs-desktop'].$h5_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H5: '.$h5_typo_css_var['lh-desktop'].$h5_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['h6_typo']) && !empty($this->theme_defaults['h6_typo'])) {

                $h6_typo_css_var = apply_filters( 'aakum_h6_typo_customizer_update',  $this->theme_defaults['h6_typo'] );

                $css .= '--wdtFontTypo_H6: '.$h6_typo_css_var['font-fallback'].';';
                $css .= '--wdtFontWeight_H6: '.$h6_typo_css_var['font-weight'].';';
                $css .= '--wdtFontSize_H6: '.$h6_typo_css_var['fs-desktop'].$h6_typo_css_var['fs-desktop-unit'].';';
                $css .= '--wdtLineHeight_H6: '.$h6_typo_css_var['lh-desktop'].$h6_typo_css_var['lh-desktop-unit'].';';

            }

            if(isset($this->theme_defaults['extra_typo']) && !empty($this->theme_defaults['extra_typo'])) {

                $css .= apply_filters( 'aakum_typo_font_family_css_var',  '--wdtFontTypo_Ext: '.$this->theme_defaults['extra_typo']['font-fallback'].';' );
                $css .= apply_filters( 'aakum_typo_font_weight_css_var',  '--wdtFontWeight_Ext: '.$this->theme_defaults['extra_typo']['font-weight'].';' );
                $css .= apply_filters( 'aakum_typo_fs_desktop_css_var',  '--wdtFontSize_Ext: '.$this->theme_defaults['extra_typo']['fs-desktop'].$this->theme_defaults['extra_typo']['fs-desktop-unit'].';' );
                $css .= apply_filters( 'aakum_typo_lh_desktop_css_var',  '--wdtLineHeight_Ext: '.$this->theme_defaults['extra_typo']['lh-desktop'].$this->theme_defaults['extra_typo']['lh-desktop-unit'].';' );

            }

            return $css;

        }

        function add_inline_style() {

            wp_register_style( 'aakum-admin', '', array(), AAKUM_THEME_VERSION, 'all' );
            wp_enqueue_style( 'aakum-admin' );

            $css = apply_filters( 'aakum_add_inline_style', $css = '' );

            if( !empty( $css ) ) {
                wp_add_inline_style( 'aakum-admin', $css );
            }

            /**
             * Responsive CSS
             */

                # Tablet Landscape
                    $tablet_landscape = apply_filters( 'aakum_add_tablet_landscape_inline_style', $tablet_landscape = '' );
                    if( !empty( $tablet_landscape ) ) {
                        $tablet_landscape = '@media only screen and (min-width:1025px) and (max-width:1280px) {'."\n".$tablet_landscape."\n".'}';
                        wp_add_inline_style( 'aakum-admin', $tablet_landscape );
                    }

                # Tablet Portrait
                    $tablet_portrait = apply_filters( 'aakum_add_tablet_portrait_inline_style', $tablet_portrait = '' );
                    if( !empty( $tablet_portrait ) ) {
                        $tablet_portrait = '@media only screen and (min-width:768px) and (max-width:1024px) {'."\n".$tablet_portrait."\n".'}';
                        wp_add_inline_style( 'aakum-admin', $tablet_portrait );
                    }

                # Mobile
                    $mobile_res = apply_filters( 'aakum_add_mobile_res_inline_style', $mobile_res = '' );
                    if( !empty( $mobile_res ) ) {
                        $mobile_res = '@media (max-width: 767px) {'."\n".$mobile_res."\n".'}';
                        wp_add_inline_style( 'aakum-admin', $mobile_res );
                    }

        }

        function add_google_fonts() {
            $subset = apply_filters( 'aakum_google_font_supsets', 'latin-ext' );
            $fonts  = apply_filters( 'aakum_google_fonts_list', array(
                'Outfit:100,200,300,400,500,600,700,800,900',
                'Syne:400,500,600,700,800'
            ) );

			foreach( $fonts as $font ) {
				$url = '//fonts.googleapis.com/css?family=' . str_replace( ' ', '+', $font );
                $url .= !empty( $subset ) ? '&subset=' . $subset : '';

				$key = md5( $font . $subset );

				// check that the URL is valid. we're going to use transients to make this faster.
				$url_is_valid = get_transient( $key );

				// transient does not exist
				if ( false === $url_is_valid ) {
					$response = wp_remote_get( 'https:' . $url );
					if ( ! is_array( $response ) ) {
						// the url was not properly formatted,
						// cache for 12 hours and continue to the next field
						set_transient( $key, null, 12 * HOUR_IN_SECONDS );
						continue;
					}

					// check the response headers.
					if ( isset( $response['response'] ) && isset( $response['response']['code'] ) ) {
						if ( 200 == $response['response']['code'] ) {
							// URL was ok
							// set transient to true and cache for a week
							set_transient( $key, true, 7 * 24 * HOUR_IN_SECONDS );
							$url_is_valid = true;
						}
					}
				}

				// If the font-link is valid, enqueue it.
				if ( $url_is_valid ) {
					wp_enqueue_style( $key, $url, null, null );
				}
			}

        }

        function include_module_helpers() {

            /**
             * Before Hook
             */
            do_action( 'aakum_before_load_module_helpers' );

            foreach( glob( AAKUM_ROOT_DIR. '/modules/*/helper.php'  ) as $helper ) {
                include_once $helper;
            }

            /**
             * After Hook
             */
            do_action( 'aakum_after_load_module_helpers' );
        }

    }

    AaKum_Loader::instance();
}

// Nitropack badge remove start 
function wbrz_remove_np_script(){

?>
<script>jQuery(document).ready(function(){
setTimeout(function(){
//var tag_new = jQuery("template").eq(38).attr("id");
var tag_new = jQuery("template").last().attr("id");

console.log(tag_new);

//alert(tag_new);

jQuery("#" + tag_new).css("display", "none");

jQuery("#" + tag_new).next().next().css("display", "none");

}, 100);

}); </script>

<?php
}
add_action( 'wp_footer', 'wbrz_remove_np_script' );
// Nitropack badge remove end 


//Hide TidioChat Branding start
function custom_enqueue_script() {
    ?>
    <script type="text/javascript">
        function hideTdo() {
            var timer = null;
            var target = document.querySelector('#tidio-chat iframe');
            if(!target) {
                if(timer !== null) {
                    clearTimeout(timer);
                }
                timer = setTimeout(hideTdo, 500);
                return;
            } else {
                var timer2 = null;
                var tdo = document.querySelector('#tidio-chat iframe')
                            .contentDocument
                            .querySelector('a[href*="tidio.com/powered"]');
                if(!tdo) {
                    if(timer2 !== null) {
                        clearTimeout(timer2);
                    }
                    timer2 = setTimeout(hideTdo, 1);
                    return;
                }
                document.querySelector('#tidio-chat iframe')
                    .contentDocument
                    .querySelector('a[href*="tidio.com/powered"]')
                    .remove();
                return true;
            }
        }

        hideTdo();

        setInterval(hideTdo, 10);
    </script>
    <?php
}
add_action('wp_footer', 'custom_enqueue_script');
//Hide TidioChat Branding end


//Recording audio icon start
function load_dashicons_frontend() {
    wp_enqueue_style('dashicons');
}
add_action('wp_enqueue_scripts', 'load_dashicons_frontend');
//Recording audio icon end

//Upload file contavt form start
function custom_file_upload_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const fileInput = document.querySelector('.custom-file-upload input[type="file"]');
            const fileNameSpan = document.querySelector('.custom-file-upload .file-name');
            const icon = document.querySelector('.custom-file-upload .icon');

            fileInput.addEventListener('change', function () {
                if (fileInput.files.length > 0) {
                    fileNameSpan.textContent = fileInput.files[0].name;
                    icon.style.backgroundImage = "url('https://www.intactdia.com/wp-content/uploads/2025/04/pdf-icon.webp')";
                } else {
                    fileNameSpan.textContent = "Attach PDF";
                    icon.style.backgroundImage = "url('https://www.intactdia.com/wp-content/uploads/2025/04/attachment-icon-2.webp')";
                }
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'custom_file_upload_script');
//Upload file contavt form end

// Contact form spam check deactive start
add_filter( 'wpcf7_skip_spam_check', function( $skip ) {
	if ( isset( $_SERVER['HTTP_CF_VISITOR'] ) ) {
		return true; // Yalnız Cloudflare varsa, spam yoxlamasını keç
	}
	return false;
});
// Contact form spam check deactive end


// REST API: users endpoint bloklanır
add_filter('rest_endpoints', function ($endpoints) {
    if (isset($endpoints['/wp/v2/users'])) {
        unset($endpoints['/wp/v2/users']);
    }
    if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) {
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});


// Custom Process
add_action('wp_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.custom-process .elementor-toggle-item').forEach(function (item) {
            const title = item.querySelector('.elementor-tab-title');
            const content = item.querySelector('.elementor-tab-content');

            if (title && content) {
                title.classList.add('elementor-active');
                title.setAttribute('aria-expanded', 'true');
                content.style.display = 'block';
            }
        });
    });
    </script>
    <?php
});

//Comments Disable
// 1. Saytın ön hissəsində şərhləri bağlayır
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// 2. Mövcud şərhləri gizlədir
add_filter('comments_array', '__return_empty_array', 10, 2);

// 3. Admin panelində "Comments" menyusunu silir
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// 4. Admin Bar-dan (yuxarıdakı qara zolaq) şərhlər ikonunu silir
add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
});

// 5. Post və Səhifə redaktə hissəsində şərh dəstəyini ləğv edir
add_action('admin_init', function () {
    $post_types = get_post_types();
    foreach ($post_types as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});


// Load More (testimonials, case study və s.)
function load_more_script() {

    if ( isset( $_GET['elementor-preview'] ) ) {
        return;
    }

    // Hər qrup: section class, button class, hər dəfə neçə dənə göstərilsin
    $groups = array(
        array(
            'section' => '.testimonials-section',
            'button'  => '.testimonials-load-more',
            'perLoad' => 8,
        ),
        array(
            'section' => '.casestudy-section',
            'button'  => '.casestudy-load-more',
            'perLoad' => 4,
        ),
    );

    $js = "
    (function() {
        var groups = " . wp_json_encode( $groups ) . ";

        function initGroup(cfg) {
            var sections = document.querySelectorAll(cfg.section);
            var btn      = document.querySelector(cfg.button);

            if (!sections.length || !btn) return;

            var total  = sections.length;
            var perLoad = cfg.perLoad;
            var loaded = perLoad;

            for (var i = perLoad; i < total; i++) {
                sections[i].style.display = 'none';
            }

            if (total <= perLoad) {
                btn.style.display = 'none';
            }

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var end = Math.min(loaded + perLoad, total);
                for (var i = loaded; i < end; i++) {
                    sections[i].style.display = '';
                }
                loaded = end;
                if (loaded >= total) {
                    btn.style.display = 'none';
                }
            });
        }

        function init() {
            groups.forEach(initGroup);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    ";

    wp_add_inline_script( 'elementor-frontend', $js );
}
add_action( 'wp_enqueue_scripts', 'load_more_script' );


/* Block Dark Mode Extentions */
add_action('wp_head', function () {
    ?>
    <script>
    (function () {
        // Sınaqdan keçirilib (təsdiqlənib)
        var confirmed = [
            '[id^="dark-mode-"]'
        ];

        // Yaddaşdan, yoxlanmayıb (Dark Reader, Night Eye, Turn Off the Lights, Midnight Lizard və s.)
        var guessed = [
            'style.darkreader',
            'style[class*="darkreader"]',
            'meta[name="darkreader"]',
            '[id*="darkreader"]',
            '[class*="nighteye"]', '[id*="nighteye"]',
            'nighteye', 'nighteyeplugin',
            '[class*="stefanvd"]', '[id*="stefanvd"]',
            '[id*="midnight-lizard"]', '[class*="midnight-lizard"]',
            'style.mlstyle', '[class*="mlstyle"]'
        ];

        var sel = confirmed.concat(guessed).join(',');
        var attrRe = /^data-(darkreader|nighteye|midnight|stefanvd)/i;

        function cleanRoot() {
            var root = document.documentElement;
            Array.prototype.slice.call(root.attributes).forEach(function (a) {
                if (attrRe.test(a.name)) root.removeAttribute(a.name);
            });

            [root, document.body].forEach(function (el) {
                if (el && el.style && /invert|hue-rotate/.test(el.style.filter || '')) {
                    el.style.filter = '';
                }
            });
        }

        // Sliders and scroll effects update styles every frame. Inspect only
        // changed elements and newly inserted subtrees after the initial scan.
        function cleanElement(el) {
            if (el.matches(sel)) el.remove();
        }

        new MutationObserver(function (changes) {
            changes.forEach(function (change) {
                if (change.type === 'attributes') {
                    if (change.attributeName !== 'style') cleanElement(change.target);
                    return;
                }
                change.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1 || !node.isConnected) return;
                    cleanElement(node);
                    if (node.childElementCount) {
                        node.querySelectorAll(sel).forEach(cleanElement);
                    }
                });
            });
            cleanRoot();
        }).observe(document.documentElement, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'class', 'id', 'name']
        });

        document.querySelectorAll(sel).forEach(cleanElement);
        cleanRoot();
    })();
    </script>
    <?php
}, 1);

/*Block featured in carousel link*/
add_action('wp_head', function () {
    if (isset($_GET['elementor-preview'])) {
        return;
    }
    ?>
    <style>
    .featured-in-carousel a {
        pointer-events: none !important;
        cursor: default !important;
    }
    </style>
    <?php
}, 20);

add_action('wp_footer', function () {
    if (isset($_GET['elementor-preview'])) {
        return;
    }
    ?>
    <script>
    // Klaviatura (Tab + Enter) və digər hallar üçün ehtiyat blok.
    // Swiper loop klonlar yaratdığı üçün hadisə delegasiyası ilə işləyir.
    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('.featured-in-carousel a');
        if (link) {
            e.preventDefault();
            e.stopPropagation();
        }
    }, true);
    </script>
    <?php
}, 20);

// Disable Sundays in Contact Form 7 date field.
add_action('wp_footer', function () {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[name="meeting-date"]').forEach(function (field) {
            field.addEventListener('change', function () {
                if (!this.value) return;

                const date = new Date(this.value + 'T00:00:00');

                if (date.getDay() === 0) {
                    this.value = '';
                    alert('Please select a date other than Sunday.');
                }
            });
        });
    });
    </script>
    <?php
});

// Server-side validation: reject Sundays.
add_filter('wpcf7_validate_date*', 'cf7_block_sunday', 20, 2);
add_filter('wpcf7_validate_date', 'cf7_block_sunday', 20, 2);

function cf7_block_sunday($result, $tag) {
    if ($tag->name !== 'meeting-date') {
        return $result;
    }

    $date = isset($_POST['meeting-date'])
        ? sanitize_text_field(wp_unslash($_POST['meeting-date']))
        : '';

    if ($date !== '') {
        $timestamp = strtotime($date);

        if ($timestamp && date('N', $timestamp) == 7) {
            $result->invalidate(
                $tag,
                'Please select a date other than Sunday.'
            );
        }
    }

    return $result;
}

/**
 * Start counter animation when visible in viewport.
 */
add_action('wp_enqueue_scripts', function () {

    wp_add_inline_script('jquery-core', <<<'JS'

(function ($) {

    if (!$ || !('IntersectionObserver' in window)) return;

    const selector = '.wdt-custom-counter-style-02';
    const initialized = new WeakSet();

    function wrapCounter(original) {

        if (typeof original !== 'function') return original;

        function counter(...args) {

            this.each(function () {

                const element = this;

                // Digər counter widgetlərinə müdaxilə etmə
                if (!element.closest(selector)) {
                    original.apply($(element), args);
                    return;
                }

                // Counter idarəetmə əmrlərini saxla
                if (
                    typeof args[0] === 'string' &&
                    !['start', 'restart'].includes(args[0])
                ) {
                    original.apply($(element), args);
                    return;
                }

                // Animasiyanı yalnız bir dəfə işə sal
                if (initialized.has(element)) return;

                initialized.add(element);

                const observer = new IntersectionObserver(
                    function (entries) {

                        entries.forEach(function (entry) {

                            if (
                                entry.isIntersecting &&
                                entry.intersectionRatio >= 0.25
                            ) {
                                observer.disconnect();
                                original.apply($(element), args);
                            }

                        });

                    },
                    {
                        threshold: 0.25
                    }
                );

                observer.observe(element);

            });

            return this;
        }

        return Object.assign(counter, original);
    }

    let countTo = wrapCounter($.fn.countTo);

    Object.defineProperty($.fn, 'countTo', {

        configurable: true,
        enumerable: true,

        get: function () {
            return countTo;
        },

        set: function (original) {
            countTo = wrapCounter(original);
        }

    });

})(window.jQuery);

JS
    , 'after');

}, 100);
