<?php
/**
 * Plugin Name: Intactdia Performance
 * Description: Local frontend optimizations for the two audited Elementor pages.
 * Version: 1.0.0
 */

namespace Intactdia\Performance;

defined('ABSPATH') || exit;

add_action('wp', static function () {
    if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'intactdia.test'
        || ($_SERVER['HTTP_HOST'] ?? '') !== 'intactdia.test'
        || !class_exists(\Elementor\Plugin::class) || !is_page([296, 3555]) || !is_page_template('tpl-header-side-nav.php')
        || is_user_logged_in() || is_preview() || is_customize_preview()
        || is_feed() || is_embed() || isset($_GET['elementor-preview'])
        || (defined('INTACTDIA_PERFORMANCE_DISABLED') && INTACTDIA_PERFORMANCE_DISABLED)) {
        return;
    }

    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\prune_assets', 999);
    add_action('wp_print_footer_scripts', __NAMESPACE__ . '\\prune_assets', 1);
    add_action('wp_print_footer_scripts', __NAMESPACE__ . '\\responsive_scroll', 2);
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\carousel_images', 20);
    add_filter('elementor/frontend/builder_content/before_print_css', __NAMESPACE__ . '\\reuse_template_css');
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\print_template_css', 5);
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\content_assets');
    add_filter('elementor/frontend/print_google_fonts', static fn($print) => $print && !local_fonts());
    add_filter('style_loader_tag', __NAMESPACE__ . '\\inline_styles', 10, 4);
    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\media_loader', 100);
    add_action('wp_head', __NAMESPACE__ . '\\reserve_header', 99);
    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\header_styles', 90);
});

function reserve_header(): void
{
    // Aakum normally sets this after measuring the header on DOM ready.
    // The desktop rail is 58px of content plus 20px padding on each side.
    echo '<style id="intactdia-rail">
    @media (min-width:1281px) {
        body.page-template-tpl-header-side-nav #header-wrapper { height: 0; }
        body.page-template-tpl-header-side-nav #header section.elementor-section.sticky-header {
            margin-top: calc(-1 * var(--header-height, 0px));
        }
        body.page-template-tpl-header-side-nav > .wrapper > .inner-wrapper {
            padding-left: var(--header-height, 98px);
        }
    }
    </style>';
}

function header_styles(): void
{
    // The shared header is rendered after wp_head by Aakum Plus.
    $plugin = \Elementor\Plugin::$instance;
    \Elementor\Core\Files\CSS\Post::create(291)->enqueue();
    $widgets = ['wdt-horizontal-scroll', 'wdt-advanced-heading', 'wdt-button'];
    if (is_page(296)) {
        $widgets[] = 'wdt-flex-banner';
    }
    foreach ($widgets as $name) {
        $widget = $plugin->widgets_manager->get_widget_types($name);
        if ($widget) {
            $widget->enqueue_styles();
        }
    }
    foreach (['wdt-logo', 'wdt-hamburger-menu', 'widget-image', 'widget-icon-list',
        'widget-spacer', 'widget-heading', 'widget-image-carousel'] as $handle) {
        if (wp_style_is($handle, 'registered')) {
            wp_enqueue_style($handle);
        }
    }
}

function prune_assets(): void
{
    // Neither page renders an archive, comment form, search, login or select.
    $styles = [
        'aakum-comments', 'aakum-pro-auth', 'aakum-pro-post-navigation',
        'aakum-pro-advance-field', 'aakum-quick-search', 'aakum-pagination',
        'jquery-bxslider', 'jquery-select2', 'site-sidebar', 'aakum-secondary',
        'foogallery-core', 'wdt-blog-archive-minimal',
    ];
    $scripts = [
        'aakum-pro-auth', 'post-infinite', 'post-loadmore', 'jquery-select2',
        'jquery-bxslider', 'jquery-fitvids', 'jquery-debouncedresize', 'theia-sticky-sidebar',
    ];
    if (is_page(3555)) {
        $styles = array_merge($styles, ['wdt-blog', 'aakum-plus-blog', 'aakum-pro-blog']);
        $scripts = array_merge($scripts, ['isotope-pkgd', 'matchheight']);
    }

    if (local_fonts()) {
        $styles = array_merge($styles, [
            'elementor-gf-local-montserrat', 'elementor-gf-local-outfit', 'elementor-gf-local-syne',
            'a971fbc1c37daacff709eb88c7fe0bfb', '4de3aa1138d41cb03c7d9d3ddd37d9a4',
            '7f4115cc7499d2266418fc7d2d65cdef', 'b074abbdef37db7de64ba29d29dbb7b0',
        ]);
    }
    foreach ($styles as $handle) {
        wp_dequeue_style($handle);
    }
    foreach ($scripts as $handle) {
        wp_dequeue_script($handle);
    }
}

function local_fonts(): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }

    $uploads = wp_get_upload_dir();
    $directory = $uploads['basedir'] . '/elementor/google-fonts/';
    $css = '';
    foreach (['montserrat', 'outfit', 'syne'] as $family) {
        $file = $directory . 'css/' . $family . '.css';
        if (!is_readable($file)) {
            return $ready = false;
        }
        $rules = file_get_contents($file);
        if (!$rules || stripos($rules, '</style') !== false || !preg_match_all('~url\\((https://www\\.intactdia\\.com/wp-content/uploads/elementor/google-fonts/fonts/([a-z0-9_-]+\\.woff2))\\)~i', $rules, $matches)) {
            return $ready = false;
        }
        foreach (array_unique($matches[2]) as $filename) {
            if (!is_readable($directory . 'fonts/' . $filename)) {
                return $ready = false;
            }
        }
        $css .= str_replace(
            'https://www.intactdia.com/wp-content/uploads/elementor/google-fonts/fonts/',
            $uploads['baseurl'] . '/elementor/google-fonts/fonts/',
            $rules
        );
    }
    wp_register_style('intactdia-fonts', false);
    wp_enqueue_style('intactdia-fonts');
    wp_add_inline_style('intactdia-fonts', $css);
    return $ready = true;
}

function content_assets(string $html): string
{
    // Elementor may return cached widget HTML without running widget render filters.
    if (wp_scripts()->get_data('elementor-frontend', 'intactdia_media')) {
        $html = str_replace(
            '<script type="text/javascript" src="https://widget.clutch.co/static/js/widget.js"></script>',
            '',
            $html
        );
    }
    if (local_fonts()) {
        $html = str_replace(
            '<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">',
            '',
            $html
        );
    }
    if (str_contains($html, 'initIntactdiaSwiper') && wp_script_is('jquery-swiper', 'registered')
        && wp_style_is('font-awesome-5-all', 'registered')) {
        $html = str_replace([
            '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />',
            '<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>',
            '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">',
        ], '', $html);
    }
    return $html;
}

function inline_styles(string $tag, string $handle, string $href, string $media): string
{
    // Nginx compresses HTML, but sends these blocking CSS files uncompressed.
    // Keep the cascade order and resolve relative URLs against each file.
    if (!doing_action('wp_head')) {
        return $tag;
    }
    if ($media !== 'all' || !in_array($handle, [
        'aakum-plus-elementor', 'aakum-plus-common', 'aakum-pro-widget', 'aakum-icons',
        'aakum-base', 'aakum-grid', 'aakum-layout', 'aakum-widget', 'aakum-header',
        'additional-css', 'layout-1', 'aakum-theme', 'wdt-blog', 'aakum-plus-blog',
        'aakum-pro-blog', 'dtplugin-nav-menu-animations', 'dtplugin-nav-menu',
        'headersidenav', 'site-header', 'elementor-frontend', 'elementor-post-296',
        'font-awesome-5-all', 'font-awesome-4-shim', 'swiper', 'e-swiper',
        'elementor-post-13', 'widget-image-carousel', 'widget-heading', 'widget-spacer',
        'widget-image', 'wdt-logo', 'widget-icon-list', 'widget-divider', 'wdt-elementor-addon-core',
        'wdt-blogcarousel', 'dashicons', 'qc-voice-text-to-sheech-frontend-css',
        'qcld_stt_learning_mode_test_css',
        'aakum-magnific-popup', 'site-loader', 'aakum-footer', 'aakum-breadcrumb', 'site-breadcrumb',
        'widget-google_maps', 'aakum', 'eael-general', 'eael-3555', 'widget-video', 'widget-tabs',
        'widget-toggle', 'widget-icon-box', 'contact-form-7', 'wpa-css',
        'elementor-post-3555', 'elementor-post-291', 'wdt-advanced-heading',
        'wdt-horizontal-scroll', 'wdt-flex-banner', 'wdt-button', 'wdt-hamburger-menu',
    ], true)) {
        return $tag;
    }
    $path = wp_parse_url($href, PHP_URL_PATH);
    if (wp_parse_url($href, PHP_URL_HOST) !== 'intactdia.test'
        || !is_string($path)
        || !preg_match('~^/(?:wp-content/(?:plugins|themes|uploads/elementor/css)|wp-includes/css)/[a-z0-9_./-]+\.css$~i', $path)
        || str_contains($path, '..') || !is_readable(ABSPATH . ltrim($path, '/'))) {
        return $tag;
    }
    $css = file_get_contents(ABSPATH . ltrim($path, '/'));
    if (!$css || preg_match('~</style|@import|@charset~i', $css)) {
        return $tag;
    }
    if ($handle === 'dashicons' && is_readable(ABSPATH . WPINC . '/fonts/dashicons.woff2')) {
        $css = preg_replace('~url\("data:application/x-font-woff;charset=utf-8;base64,[^"]+"\) format\("woff"\)~',
            'url("/wp-includes/fonts/dashicons.woff2") format("woff2")', $css);
        if ($css === null) {
            return $tag;
        }
    }
    $css = preg_replace_callback('~url\(\s*([\x22\x27]?)([^\x22\x27)]+)\1\s*\)~i',
        static function ($match) use ($path) {
            $url = trim($match[2]);
            if (preg_match('~^(?:[a-z]+:|/|#)~i', $url)) {
                return $match[0];
            }
            return 'url(' . $match[1] . dirname($path) . '/' . $url . $match[1] . ')';
        },
        $css
    );
    if ($css === null) {
        return $tag;
    }
    return '<style id="' . esc_attr($handle) . '-css">' . $css . '</style>' . "\n";
}

function media_loader(): void
{
    $script = __DIR__ . '/intactdia-media.js';
    if (!is_readable($script)) {
        return;
    }
    $code = file_get_contents($script);
    if ($code && wp_add_inline_script('elementor-frontend', $code, 'before')) {
        wp_scripts()->add_data('elementor-frontend', 'intactdia_media', true);
        remove_action('wp_footer', 'custom_enqueue_script');
        remove_action('wp_footer', 'custom_file_upload_script');
    }
}

/**
 * WDT calls get_builder_content($id, true) for every panel. Elementor has
 * already validated and enqueued the corresponding CSS file at this point.
 */
function reuse_template_css(bool $print): bool
{
    if (!$print || !did_action('wp_body_open')) {
        return $print;
    }
    $document = \Elementor\Plugin::$instance->documents->get_current();
    $id = $document ? $document->get_main_id() : 0;
    $handle = 'elementor-post-' . $id;
    if (!wp_style_is($handle, 'enqueued') || wp_style_is($handle, 'done')) {
        return $print;
    }
    $file = wp_get_upload_dir()['basedir'] . '/elementor/css/post-' . $id . '.css';
    if (!is_readable($file)) {
        return $print;
    }
    $css = file_get_contents($file);
    if (!$css || stripos($css, '</style') !== false) {
        return $print;
    }
    wp_styles()->add_data($handle, 'intactdia_inline_css', $css);
    return false;
}

function print_template_css(string $content): string
{
    $document = \Elementor\Plugin::$instance->documents->get_current();
    $id = $document ? $document->get_main_id() : 0;
    $handle = 'elementor-post-' . $id;
    $css = wp_styles()->get_data($handle, 'intactdia_inline_css');
    if (!$css) {
        return $content;
    }
    wp_styles()->add_data($handle, 'intactdia_inline_css', false);
    wp_dequeue_style($handle);
    return '<style>' . $css . '</style>' . $content;
}

function carousel_images(string $html): string
{
    if (!str_contains($html, 'swiper-slide-image')) {
        return $html;
    }
    $images = new \WP_HTML_Tag_Processor($html);
    while ($images->next_tag(['tag_name' => 'IMG', 'class_name' => 'swiper-slide-image'])) {
        $src = $images->get_attribute('src');
        if (!is_string($src) || !str_starts_with($src, home_url('/wp-content/uploads/'))
            || $images->get_attribute('width') !== null) {
            continue;
        }
        $path = wp_parse_url($src, PHP_URL_PATH);
        if (str_contains($path, '..') || !is_readable(ABSPATH . ltrim($path, '/'))) {
            continue;
        }
        $size = wp_getimagesize(ABSPATH . ltrim($path, '/'));
        if (!$size) {
            continue;
        }
        $images->set_attribute('width', (string) $size[0]);
        $images->set_attribute('height', (string) $size[1]);
        // The six featured logos form the first visible carousel.
        if (str_contains($html, 'elementor-element-9b2808c') && $size[0] === 330 && $size[1] === 180) {
            continue;
        }
        $images->set_attribute('loading', 'lazy');
        $images->set_attribute('fetchpriority', 'low');
    }
    return $images->get_updated_html();
}

function responsive_scroll(): void
{
    $handle = 'wdt-horizontal-scroll';
    if (!wp_script_is($handle, 'enqueued') || !wp_script_is('ScrollTrigger', 'enqueued')
        || !wp_script_is('gsap', 'enqueued') || !is_readable(__DIR__ . '/intactdia-scroll.js')) {
        return;
    }
    // WDT switches to vertically stacked panels at 1280px. Only pin horizontal
    // panels on wider screens, including after a viewport resize.
    $script = file_get_contents(__DIR__ . '/intactdia-scroll.js');
    if ($script && wp_add_inline_script('ScrollTrigger', $script)) {
        wp_dequeue_script($handle);
    }
}
