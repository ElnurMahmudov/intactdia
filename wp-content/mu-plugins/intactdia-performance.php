<?php
/**
 * Plugin Name: Intactdia Performance
 * Description: Local frontend optimizations for the two audited Elementor pages.
 * Version: 1.0.0
 */

namespace Intactdia\Performance;

defined('ABSPATH') || exit;

function cache_current(string $file): bool
{
    if (!is_readable($file)) {
        return false;
    }
    $modified = filemtime($file);
    return $modified > time() - 3600 && $modified >= max(
        filemtime(__FILE__),
        (int) @filemtime(__DIR__ . '/intactdia-media.js'),
        (int) @filemtime(__DIR__ . '/intactdia-scroll.js'),
        (int) @filemtime(WP_CONTENT_DIR . '/themes/aakum/functions.php')
    );
}

// Serve cached public pages before the remaining plugins and theme boot.
$publicPages = ['/' => 296, '/services/web-development/' => 3555];
if (($_SERVER['HTTP_HOST'] ?? '') === 'intactdia.test'
    && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'
    && isset($publicPages[$_SERVER['REQUEST_URI'] ?? ''])
    && empty($_GET)
    && (!defined('INTACTDIA_PERFORMANCE_DISABLED') || !INTACTDIA_PERFORMANCE_DISABLED)
    && !preg_grep('/^wordpress_logged_in_/', array_keys($_COOKIE))) {
    $fastCache = sys_get_temp_dir() . '/intactdia-page-' . $publicPages[$_SERVER['REQUEST_URI']] . '.html';
    if (cache_current($fastCache)) {
        header('Content-Type: text/html; charset=UTF-8');
        readfile($fastCache);
        exit;
    }
}

add_action('wp', static function () {
    if (wp_parse_url(home_url(), PHP_URL_HOST) !== 'intactdia.test'
        || ($_SERVER['HTTP_HOST'] ?? '') !== 'intactdia.test'
        || !class_exists(\Elementor\Plugin::class) || !is_page([296, 3555]) || !is_page_template('tpl-header-side-nav.php')
        || is_user_logged_in() || is_preview() || is_customize_preview()
        || is_feed() || is_embed() || isset($_GET['elementor-preview'])
        || (defined('INTACTDIA_PERFORMANCE_DISABLED') && INTACTDIA_PERFORMANCE_DISABLED)) {
        return;
    }

    // Neither page contains emoji. Avoid WordPress's canvas detection worker.
    remove_action('wp_head', 'print_emoji_detection_script', 7);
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
    add_action('wp_footer', static function () {
        // Resolve the styles of nested templates before jQuery measures the DOM.
        prune_assets();
        print_late_styles();
        wp_print_scripts('jquery');
    }, 0);
    add_action('wp_head', __NAMESPACE__ . '\\reserve_header', 99);
    add_action('wp_head', __NAMESPACE__ . '\\preload_lcp', 2);
    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\header_styles', 90);
    add_action('template_redirect', __NAMESPACE__ . '\\serve_or_buffer', 99);
});

add_action('save_post', static function (int $post_id) {
    $file = sys_get_temp_dir() . '/intactdia-page-' . $post_id . '.html';
    if (is_file($file)) {
        @unlink($file);
    }
});

function preload_lcp(): void
{
    echo '<link rel="preload" as="image" href="' . esc_url(home_url('/wp-content/uploads/2023/12/zee-cross-bg.webp')) . '" fetchpriority="high">' . "\n";
    if (local_fonts()) {
        $fonts = wp_get_upload_dir()['baseurl'] . '/elementor/google-fonts/fonts/';
        foreach (['syne-8vih7w4qzmvxm2bl9a.woff2', 'outfit-qgyvz_mvcbenp4njtetq.woff2', 'montserrat-jtusjig1_i6t8kchkm459wlhyw.woff2'] as $font) {
            echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($fonts . $font) . '">' . "\n";
        }
    }
}

function reserve_header(): void
{
    print_deferred_styles();
    // Aakum reserves the desktop rail after measuring the header on DOM ready.
    print_rail_styles();
}

function print_deferred_styles(): void
{
    // Keep below-fold background images out of the initial request queue.
    // CSS applies only if the browser can restore the images on approach.
    echo <<<'HTML'
    <script>
    if (window.IntersectionObserver) {
        document.documentElement.classList.add('intactdia-lazy');
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver(entries => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) continue;
                    entry.target.classList.add('intactdia-visible');
                    observer.unobserve(entry.target);
                }
            }, {rootMargin: '900px'});
            document.querySelectorAll(`.elementor-element-28b0ea9, .elementor-element-1282954,
                .elementor-element-771ff91, .elementor-element-2a6be81, .elementor-element-8deff1b,
                .elementor-element-d982e10, [style*="--optionBackground"], .elementor-widget-wdt-image-box,
                .elementor-widget-html, .elementor-widget-wdt-icon-box, .wdt-horizontal-scroll > .elementor`)
                .forEach(element => observer.observe(element));
        });
    }
    </script>
    <style>
    @media screen {
        .intactdia-lazy :is(.elementor-element-28b0ea9, .elementor-element-1282954,
            .elementor-element-771ff91, .elementor-element-2a6be81):not(.intactdia-visible) > .elementor-widget-wrap,
        .intactdia-lazy :is(.elementor-element-8deff1b, .elementor-element-d982e10,
            [style*="--optionBackground"]):not(.intactdia-visible) {
            background-image: none !important;
        }
    }

    /* Preserve the mobile tab styles when applying button semantics. */
    .elementor-tabs .elementor-tab-mobile-title[role="button"] {
        border-radius: 0;
        background-color: transparent;
        text-transform: none;
        margin-top: 0;
        transition: none;
    }
    @media (max-width: 767px) {
        .elementor-tabs .elementor-tab-mobile-title[role="button"] { display: block; }
    }
    .elementor-toggle-title, .design-tags .intactdia-tag {
        touch-action: manipulation;
        transition: var(--wdtBaseTransition);
        cursor: pointer;
    }
    .intactdia-lazy .elementor-element-8deff1b:not(.intactdia-visible) .elementor-widget-text-editor p { color: #eee; }
    @media screen and (max-width: 767px) {
        /* Stacked panels are long on phones. Reserve their approximate
           content height until the observer releases them before scrolling in. */
        .intactdia-lazy .wdt-horizontal-scroll > .elementor:not(.elementor-304,.elementor-9561,.elementor-481,.intactdia-visible) {
            content-visibility: auto;
            contain-intrinsic-height: auto var(--intactdia-panel-height, 1450px);
        }
        .elementor-346 { --intactdia-panel-height: 3100px; }
        .elementor-449 { --intactdia-panel-height: 2970px; }
        .elementor-11930 { --intactdia-panel-height: 730px; }
        .elementor-380, .elementor-392, .elementor-8411 { --intactdia-panel-height: 1100px; }
        .elementor-9563, .elementor-13860, .elementor-10319 { --intactdia-panel-height: 1680px; }
        .elementor-9676, .elementor-9723 { --intactdia-panel-height: 2560px; }
    }
    @media screen and (min-width: 481px) and (max-width: 767px) {
        .elementor-449 { --intactdia-panel-height: 700px; }
        .elementor-11930 { --intactdia-panel-height: 500px; }
        .elementor-9563, .elementor-13860, .elementor-10319 { --intactdia-panel-height: 1300px; }
    }
    @media screen and (max-width: 767px) {
        /* Reserve space only for distant widgets with predictable dimensions.
           The observer removes containment before they enter the viewport. */
        .intactdia-lazy .elementor-widget-wdt-image-box[data-settings*="slides_to_show_opts"]:not(.intactdia-visible) {
            content-visibility: auto;
            contain-intrinsic-height: auto 28vw;
        }
        .intactdia-lazy .elementor-widget-html:has(.intactdia-custom-swiper):not(.intactdia-visible) {
            content-visibility: auto;
            contain-intrinsic-height: auto 380px;
        }
        .intactdia-lazy .elementor-widget-wdt-icon-box[data-settings*="slides_to_show_opts"]:not(.intactdia-visible) {
            content-visibility: auto;
            contain-intrinsic-height: auto 390px;
        }
    }
    </style>
    HTML;
}

function print_rail_styles(): void
{
    // The desktop rail is 58px of content plus 20px padding on each side.
    echo '<style id="intactdia-rail">
    .intactdia-verified img { width: auto !important; }
    .wdt-content-title h4.intactdia-stat-h { font-size: var(--wdtFontSize_Base); font-weight: var(--wdtFontWeight_Alt); margin: 0; color: var(--e-global-color-primary); }
    /* Preserve the theme heading spacing when the repeater CSS is inlined. */
    .slider-gradient-circle-button .wdt-content-item .wdt-content-title h3.intactdia-h5 {
        margin: 1.5rem 0 0.75rem;
    }
    .elementor-widget-text-editor p { color: #666666; }
    @media (max-width: 1024px) { .pre-loader { display: none !important; } }
    @keyframes intactdia-reveal {
        to { opacity: 0; visibility: hidden; }
    }
    @media (min-width: 1025px) {
        body:has(.elementor-element-9468af6) .pre-loader.loader2 {
            animation: intactdia-reveal 180ms ease-out forwards;
            pointer-events: none;
        }
    }
    .screen-reader-text { position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; margin: -1px !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; clip-path: inset(50%) !important; white-space: nowrap !important; border: 0 !important; display: inline-block !important; }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn { background: none !important; border: 0; width: 50px; float: right; height: 100%; line-height: inherit; padding: 0; position: relative; cursor: pointer; }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::before,
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::after { content: ""; height: 35%; margin: auto; position: absolute; inset: 0; width: 2px; background-color: var(--wdtHeadAltColor); transition: var(--wdtBaseTransition); }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::before { transform: rotate(45deg); }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::after { transform: rotate(-45deg); }
    @media (min-width:1281px) {
        #header img.wp-image-1512 { object-fit: contain; }
        /* The rotated widget anchors the logo at its far edge. Leave room
           for the 166px Elementor image minus the 20px rail padding. */
        .sticky-header-active .elementor-element-2613094 {
            min-width: 146px;
        }
        body.page-template-tpl-header-side-nav #header-wrapper { height: 0; }
        body.page-template-tpl-header-side-nav #header section.elementor-section.sticky-header {
            margin-top: 0;
            transform: translateY(-100%);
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
    $widgets[] = 'wdt-image-box';
    foreach ($widgets as $name) {
        $widget = $plugin->widgets_manager->get_widget_types($name);
        if ($widget) {
            $widget->enqueue_styles();
        }
    }
    foreach (['wdt-logo', 'wdt-hamburger-menu', 'widget-image', 'widget-icon-list',
        'widget-spacer', 'widget-heading', 'widget-image-carousel', 'e-swiper', 'wdt-repeater-content'] as $handle) {
        if (wp_style_is($handle, 'registered')) {
            wp_enqueue_style($handle);
        }
    }
}

function prune_assets(): void
{
    // Keep jQuery and its attached inline code together, ahead of footer consumers.
    foreach (['jquery', 'jquery-core', 'jquery-migrate', 'font-awesome-4-shim'] as $handle) {
        wp_script_add_data($handle, 'group', 1);
    }

    // Neither page renders an archive, comment form, search, login or select.
    $styles = [
        'aakum-comments', 'aakum-pro-auth', 'aakum-pro-post-navigation',
        'aakum-pro-advance-field', 'aakum-quick-search', 'aakum-pagination',
        'jquery-bxslider', 'jquery-select2', 'site-sidebar', 'aakum-secondary',
        'foogallery-core', 'wdt-blog-archive-minimal', 'font-awesome-4-shim',
    ];
    $scripts = [
        'aakum-pro-auth', 'post-infinite', 'post-loadmore', 'jquery-select2',
        'jquery-bxslider', 'jquery-fitvids', 'jquery-debouncedresize', 'theia-sticky-sidebar',
        'jquery.magnific-image-box-popup', 'jquery.magnific-popup',
    ];
    if (wp_script_is('swiper', 'enqueued')) {
        $scripts[] = 'jquery-swiper';
    }
    if (is_page(296)) {
        $scripts[] = 'isotope-pkgd';
    }
    if (is_page(3555)) {
        $styles = array_merge($styles, ['wdt-blog', 'aakum-plus-blog', 'aakum-pro-blog']);
        $scripts = array_merge($scripts, ['isotope-pkgd', 'matchheight']);
    }
    // Defer reCAPTCHA + CF7 reCAPTCHA until user interacts with a form.
    if (wp_script_is('google-recaptcha', 'enqueued') && wp_script_is('wpcf7-recaptcha', 'enqueued')) {
        $api = wp_scripts()->registered['google-recaptcha']->src ?? '';
        $cf7 = wp_scripts()->registered['wpcf7-recaptcha']->src ?? '';
        if ($api && $cf7 && wp_script_is('elementor-frontend', 'enqueued')) {
            wp_add_inline_script(
                'elementor-frontend',
                'window.intactdiaRecaptcha=' . wp_json_encode(['apiSrc' => $api, 'cf7Src' => $cf7]) . ';',
                'before'
            );
            $scripts[] = 'google-recaptcha';
            $scripts[] = 'wpcf7-recaptcha';
        }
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
        // Native lazy loading can fetch the maps before ScrollTrigger has
        // positioned the panels. Observe the final iframe positions instead.
        $html = preg_replace_callback('~<iframe\b[^>]*>\s*</iframe>~i', static function ($match) {
            $frame = new \WP_HTML_Tag_Processor($match[0]);
            $frame->next_tag('iframe');
            $url = $frame->get_attribute('src');
            if (!is_string($url) || !str_starts_with($url, 'https://maps.google.com/maps?')) {
                return $match[0];
            }
            $frame->set_attribute('data-intactdia-src', $url);
            $frame->remove_attribute('src');
            return $frame->get_updated_html() . '<noscript>' . $match[0] . '</noscript>';
        }, $html) ?? $html;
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
    if ($media !== 'all') {
        return $tag;
    }
    $asyncHandles = [
        'font-awesome-5-all', 'dashicons', 'aakum-magnific-popup',
        'aakum-breadcrumb', 'site-breadcrumb', 'widget-google_maps', 'widget-video',
        'widget-tabs', 'widget-toggle', 'contact-form-7', 'wpa-css', 'eael-general',
        'eael-3555', 'wdt-blogcarousel', 'wdt-blog',
        'aakum-plus-blog', 'aakum-pro-blog', 'dtplugin-nav-menu',
        'dtplugin-nav-menu-animations', 'qc-voice-text-to-sheech-frontend-css',
        'qcld_stt_learning_mode_test_css',
    ];
    if (in_array($handle, $asyncHandles, true)) {
        return str_replace("media='all'", "media='print' onload=\"this.media='all'\"", str_replace('media="all"', 'media="print" onload="this.media=\'all\'"', $tag));
    }
    if (!in_array($handle, [
        'jquery.magnific-image-box-popup', 'jquery.magnific-popup', 'jquery-swiper',
        'wdt-elementor-icons', 'wdt-icon-box', 'wdt-elementor-widgets', 'wdt-e-animations',
        'e-apple-webkit', 'eael-9563', 'eael-346',
        'aakum-plus-elementor', 'aakum-plus-common', 'aakum-pro-widget', 'aakum-icons',
        'aakum-base', 'aakum-grid', 'aakum-layout', 'aakum-widget', 'aakum-header',
        'additional-css', 'layout-1', 'aakum-theme', 'headersidenav', 'site-header',
        'elementor-frontend', 'elementor-post-296', 'widget-image-carousel', 'widget-heading',
        'elementor-post-13', 'swiper', 'e-swiper', 'aakum-footer',
        'elementor-post-18', 'elementor-post-19', 'wdt-heading', 'wdt-repeater-content',
        'wdt-image-box', 'wdt-column', 'wdt-popup-box', 'wdt-animation', 'wdt-counter',
        'wdt-accordion-and-toggle', 'wdt-blog-archive-simple', 'wdt-carousel',
        'widget-image-gallery', 'widget-social-icons', 'wdt-elementor-sections',
        'e-animation-fadeIn', 'e-animation-fadeInLeft', 'e-animation-fadeInUp', 'e-animation-grow',
        'widget-spacer', 'widget-image', 'wdt-logo', 'widget-icon-list', 'widget-divider',
        'wdt-elementor-addon-core', 'site-loader', 'aakum', 'widget-icon-box',
        'elementor-post-3555', 'elementor-post-291', 'wdt-advanced-heading',
        'wdt-horizontal-scroll', 'wdt-flex-banner', 'wdt-button', 'wdt-hamburger-menu',
    ], true)) {
        return $tag;
    }
    // The theme can enqueue the same file under two handles.
    static $inlined = [];
    if (isset($inlined[$href])) {
        return '';
    }
    $path = wp_parse_url($href, PHP_URL_PATH);
    if (wp_parse_url($href, PHP_URL_HOST) !== 'intactdia.test'
        || !is_string($path)
        || !preg_match('~^/(?:wp-content/(?:plugins|themes|uploads/elementor/css|uploads/essential-addons-elementor)|wp-includes/css)/[a-z0-9_./-]+\.css$~i', $path)
        || str_contains($path, '..') || !is_readable(ABSPATH . ltrim($path, '/'))) {
        return $tag;
    }
    $css = file_get_contents(ABSPATH . ltrim($path, '/'));
    if ($css === false) {
        return $tag;
    }
    $css = trim(preg_replace('~@charset\s+["\'][^"\']+["\'];?\s*~i', '', $css) ?? '');
    if ($css === '') {
        return '';
    }
    if (preg_match('~</style|@import~i', $css)) {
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
    $inlined[$href] = true;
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
    // WDT's scroll plugin measures the document in every animation frame.
    // Start it near the first visible effect, including after a resize.
    $parallax = wp_scripts()->registered['wdt-parallax-scroll']->src ?? '';
    if ($parallax && wp_script_is('wdt-parallax-scroll', 'enqueued')
        && wp_scripts()->get_data('elementor-frontend', 'intactdia_media')
        && wp_add_inline_script('elementor-frontend', 'window.intactdiaParallaxSrc = ' . wp_json_encode($parallax) . ';', 'before')) {
        wp_dequeue_script('wdt-parallax-scroll');
    }

    $handle = 'wdt-horizontal-scroll';
    if (!wp_script_is($handle, 'enqueued') || !wp_script_is('ScrollTrigger', 'enqueued')
        || !wp_script_is('gsap', 'enqueued') || !is_readable(__DIR__ . '/intactdia-scroll.js')) {
        return;
    }
    // WDT switches to vertically stacked panels at 1280px. Only pin horizontal
    // panels on wider screens, including after a viewport resize.
    $script = file_get_contents(__DIR__ . '/intactdia-scroll.js');
    $src = wp_scripts()->registered['ScrollTrigger']->src ?? '';
    if ($script && $src && wp_add_inline_script('gsap', 'window.intactdiaTriggerSrc = ' . wp_json_encode($src) . ";\n" . $script)) {
        wp_dequeue_script($handle);
        wp_dequeue_script('ScrollTrigger');
    }
}

function cache_file_path(): string
{
    $id = get_queried_object_id();
    return sys_get_temp_dir() . '/intactdia-page-' . $id . '.html';
}

function serve_or_buffer(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && empty($_GET)) {
        $file = cache_file_path();
        if (cache_current($file)) {
            readfile($file);
            exit;
        }
    }
    ob_start(__NAMESPACE__ . '\\optimize_html');
}

function describe_url(string $href): string
{
    if ($href === '/' || rtrim($href, '/') === rtrim(home_url(), '/')) {
        return 'Intactdia Home';
    }
    $parts = wp_parse_url($href);
    $host = strtolower($parts['host'] ?? '');
    $path = trim($parts['path'] ?? '', '/');
    $homeHost = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));

    if ($host && $host !== $homeHost && $host !== 'www.intactdia.com') {
        $brand = preg_replace('~^(?:www\.|markets\.|blog\.)~', '', $host);
        $brand = ucwords(str_replace(['.com', '.org', '.net', '.de', '.io', '.co', '.news'], '', $brand));
        if ($path !== '') {
            $slug = basename($path);
            $slug = preg_replace('~\.(?:html?|php|pdf|webp)$~i', '', $slug);
            $slug = ucwords(str_replace(['-', '_'], ' ', $slug));
            if (strlen($slug) > 3 && strlen($slug) < 60 && !preg_match('~^[0-9]+$~', $slug)) {
                return $brand . ': ' . $slug;
            }
        }
        return 'Intactdia on ' . $brand;
    }

    if ($path !== '') {
        $slug = basename($path);
        $slug = preg_replace('~\.(?:html?|php|pdf|webp)$~i', '', $slug);
        $slug = ucwords(str_replace(['-', '_'], ' ', $slug));
        if ($slug !== '') {
            return $slug;
        }
    }
    return 'Intactdia';
}

function optimize_html(string $html): string
{
    if ($html === '' || stripos($html, '<html') === false) {
        return $html;
    }

    if (is_ssl()) {
        $html = str_replace('http://intactdia.test/', 'https://intactdia.test/', $html);
    }

    if (str_contains($html, 'data-intactdia-src=')) {
        $html = str_replace('</head>', '<noscript><style>iframe[data-intactdia-src]{display:none}</style></noscript></head>', $html);
    }

    $html = str_replace('<script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"',
        '<script defer src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"', $html);

    // Keep GTM's data layer and startup event in place while giving the
    // first screen priority over the asynchronous container download.
    $html = str_replace(
        "j.async=true;j.src=\n'https://www.googletagmanager.com/gtm.js?id='",
        "j.async=true;j.fetchPriority='low';j.src=\n'https://www.googletagmanager.com/gtm.js?id='",
        $html
    );

    // WDT's default SplitText mode measures every word twice. Plain titles
    // can use the same word wrappers from the first layout. Keep the CSS
    // animation selector and leave rich text and line animations to WDT.
    $html = preg_replace_callback(
        '~<span class="wdt-heading-title defaultanimation-([a-f0-9]+)">([^<>]+)</span>~',
        static function ($match) {
            $words = preg_split('/\s+/', trim($match[2]));
            foreach ($words as $index => &$word) {
                $word = '<span style="position:relative;display:inline-block;--line-indexs:' . $index . '">' . $word . '</span>';
            }
            return '<span class="wdt-heading-title defaultanimation-words-' . $match[1] . '">' . implode(' ', $words) . '</span>';
        },
        $html
    ) ?? $html;

    // 1. Add width & height to all local /wp-content/uploads/ <img> missing them, and lazy-load below-the-fold images.
    static $sizeCache = [];
    $home = home_url('/wp-content/uploads/');
    $imgIndex = 0;
    $html = preg_replace_callback(
        '~<img\b[^>]*>~i',
        static function ($m) use ($home, &$sizeCache, &$imgIndex) {
            $tag = str_replace('loading="lazy" loading="lazy"', 'loading="lazy"', $m[0]);
            $imgIndex++;
            if (!str_contains($tag, $home)) {
                return $tag;
            }
            $inject = '';
            $featured = str_contains($tag, 'wp-image-1512') || (is_page(296) && str_contains($tag, 'wp-image-1722'));
            if ($featured) {
                $tag = str_replace(' loading="lazy"', '', $tag);
            }
            // The homepage blog carousel shows one, two or three cards
            // across the available width, excluding the desktop navigation.
            if (is_page(296) && str_contains($tag, 'attachment-wdt-blog-iii-column') && str_contains($tag, 'srcset=')) {
                $sizes = '(min-width: 1281px) calc((100vw - 98px) / 3), (min-width: 768px) 50vw, 100vw';
                $tag = preg_replace('~\bsizes="[^"]*"~i', 'sizes="' . $sizes . '"', $tag) ?? $tag;
            }
            $hasW = preg_match('~\bwidth=~i', $tag);
            $hasH = preg_match('~\bheight=~i', $tag);
            if ((!$hasW || !$hasH) && preg_match('~\bsrc=(["\'])([^"\']+)\1~i', $tag, $srcM)) {
                $src = $srcM[2];
                if (!isset($sizeCache[$src])) {
                    $path = wp_parse_url($src, PHP_URL_PATH);
                    if (!is_string($path) || str_contains($path, '..') || !is_readable(ABSPATH . ltrim($path, '/'))) {
                        $sizeCache[$src] = false;
                    } else {
                        $s = @getimagesize(ABSPATH . ltrim($path, '/'));
                        $sizeCache[$src] = ($s && $s[0] > 0 && $s[1] > 0) ? [$s[0], $s[1]] : false;
                    }
                }
                if ($sizeCache[$src]) {
                    [$w, $h] = $sizeCache[$src];
                    $inject .= (!$hasW ? ' width="' . $w . '"' : '') . (!$hasH ? ' height="' . $h . '"' : '');
                }
            }
            if ($imgIndex > 8 && !$featured && !preg_match('~\bloading=~i', $tag)) {
                $inject .= ' loading="lazy"';
            }
            if (!preg_match('~\bdecoding=~i', $tag)) {
                $inject .= ' decoding="async"';
            }
            return $inject !== '' ? (preg_replace('~<img\b~i', '<img' . $inject, $tag, 1) ?? $tag) : $tag;
        },
        $html
    ) ?? $html;

    // 2. Add main landmark role and accessible labels for menu trigger & checkboxes.
    $html = str_replace('<div id="main">', '<div id="main" role="main">', $html);
    $html = preg_replace(
        '~(<a\b[^>]*\bmenu-trigger\b[^>]*)(?![^>]*aria-label)~i',
        '$1 aria-label="Open navigation menu"',
        $html
    ) ?? $html;
    $html = preg_replace(
        '~(<div[^>]*\bid=["\']menuToggle-37ed179["\'][^>]*>\s*<input\s+type=["\']checkbox["\'])(?![^>]*aria-label)~i',
        '$1 aria-label="Toggle navigation menu"',
        $html
    ) ?? $html;

    // 3. Replace javascript:void(0) mobile menu close links with accessible buttons.
    $html = preg_replace(
        '~(<li\b[^>]*\bclose-nav\b[^>]*>\s*)<a\b[^>]*href=["\']javascript:void\(0\);?["\'][^>]*>\s*</a>~i',
        '$1<button type="button" class="wdt-close-nav-btn" aria-label="Close navigation menu"></button>',
        $html
    ) ?? $html;

    // 4. Fix testimonial star-rating <li> inside <ul role="img">.
    $html = preg_replace_callback(
        '~<ul\b[^>]*\btestimonial-star-rating\b[^>]*>.*?</ul>~is',
        static fn($m) => preg_replace('~<li\b(?![^>]*\brole=)~i', '<li role="presentation"', $m[0]) ?? $m[0],
        $html
    ) ?? $html;

    // 5. Fix heading hierarchy on homepage without altering visual design.
    if (is_page(296)) {
        $html = preg_replace(
            '~<h6([^>]*)>(\s*Featured\s*&amp;\s*partnered\s+with:\s*)</h6>~i',
            '<h3$1 style="font-size:var(--wdtFontSize_H6,1rem)">$2</h3>',
            $html
        ) ?? $html;
        $html = preg_replace(
            '~<h5>(\s*(?:<a\b[^>]*>)?\s*(?:Our projects|Web Projects\s*&amp;\s*Client Feedback|Case studies|Digital marketing works)\s*(?:</a>)?\s*)</h5>~i',
            '<h3 class="intactdia-h5">$1</h3>',
            $html
        ) ?? $html;
        $html = preg_replace(
            '~<h5>(\s*(?:Clients|Projects|Employees|Happy Clients)\s*)</h5>~i',
            '<h4 class="intactdia-stat-h intactdia-h5">$1</h4>',
            $html
        ) ?? $html;
        $html = preg_replace(
            '~<h5([^>]*)>(\s*Contact\s*)</h5>~i',
            '<h3$1 style="font-size:var(--wdtFontSize_H5,1.25rem)">$2</h3>',
            $html
        ) ?? $html;

        // Mirror .wdt-content-title h5 CSS rules to .intactdia-h5 so hero buttons and cards keep exact styling.
        $html = preg_replace_callback(
            '~<style\b[^>]*>.*?</style>~is',
            static fn($m) => str_replace('.wdt-content-title h5', '.wdt-content-title :is(h5,.intactdia-h5)', $m[0]),
            $html
        ) ?? $html;
    }

    if (is_page(3555)) {
        // Elementor styles these headings by tag. Expose the outline without
        // changing the selectors used by the theme or SplitText.
        $tags = new \WP_HTML_Tag_Processor($html);
        $first = true;
        while ($tags->next_tag()) {
            $tag = $tags->get_tag();
            if (in_array($tag, ['H1', 'H2', 'H3', 'H4', 'H5', 'H6'], true)) {
                $level = $first ? 1 : min(3, max(2, (int) $tag[1]));
                $first = false;
                if ($level !== (int) $tag[1]) {
                    $tags->set_attribute('aria-level', (string) $level);
                }
            } elseif ($tag === 'IMG' && $tags->has_class('alignright') && $tags->get_attribute('alt') === null) {
                $tags->set_attribute('alt', 'Website security and data protection');
            } elseif ($tag === 'DIV' && $tags->has_class('elementor-swiper-button') && !$tags->get_attribute('aria-label')) {
                $tags->set_attribute('aria-label', $tags->has_class('elementor-swiper-button-prev') ? 'Previous slide' : 'Next slide');
            } elseif ($tag === 'DIV' && $tags->has_class('elementor-tab-title') && $tags->get_attribute('role') === 'button') {
                $tags->set_attribute('tabindex', '0');
            }
        }
        $html = $tags->get_updated_html();
        // The parent is already Elementor's keyboard-operated toggle button.
        $html = preg_replace('~<a class="elementor-toggle-title" tabindex="0">([^<]*)</a>~',
            '<span class="elementor-toggle-title">$1</span>', $html) ?? $html;
        $html = preg_replace_callback('~<div class="design-tags">.*?</div>~s',
            static fn($m) => preg_replace('~<a href="javascript:void\(0\)">([^<]*)</a>~', '<span class="intactdia-tag">$1</span>', $m[0]) ?? $m[0],
            $html) ?? $html;
        $html = str_replace('.design-tags a', '.design-tags :is(a,span.intactdia-tag)', $html);
    }

    // 6. Fix links missing accessible names (47) and non-descriptive link text (20).
    $html = preg_replace_callback(
        '~<a\b([^>]*)>(.*?)</a>~is',
        static function ($m) {
            $attrs = $m[1];
            $inner = $m[2];
            if (!preg_match('~\bhref=(["\'])([^"\']+)\1~i', $attrs, $hrefMatch)) {
                return $m[0];
            }
            $href = $hrefMatch[2];
            if (str_starts_with($href, '#') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
                return $m[0];
            }
            $text = trim(preg_replace('~\s+~', ' ', html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

            // Non-descriptive link text: add aria-label and screen-reader-text context.
            if (preg_match('~^(?:read more|learn more|click here)$~i', $text)) {
                $context = describe_url($href);
                $extraAttr = preg_match('~\baria-label=~i', $attrs) ? '' : ' aria-label="' . esc_attr($text . ' about ' . $context) . '"';
                return '<a' . $attrs . $extraAttr . '>' . $inner . '<span class="screen-reader-text"> about ' . esc_html($context) . '</span></a>';
            }

            // Empty link text (e.g. image-only links with alt="" and no aria-label).
            if ($text === '' && !preg_match('~\baria-label=~i', $attrs)) {
                // Check if inner <img> already has non-empty alt.
                if (preg_match('~<img\b[^>]*\balt=(["\'])([^"\']+)\1~i', $inner, $altMatch) && trim($altMatch[2]) !== '') {
                    return $m[0];
                }
                $label = describe_url($href);
                return '<a' . $attrs . ' aria-label="' . esc_attr($label) . '">' . $inner . '</a>';
            }

            return $m[0];
        },
        $html
    ) ?? $html;

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && empty($_GET)) {
        @file_put_contents(cache_file_path(), $html, LOCK_EX);
    }

    return $html;
}
