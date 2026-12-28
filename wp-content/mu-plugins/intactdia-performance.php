<?php
/**
 * Plugin Name: Intactdia Performance
 * Description: Local frontend optimizations for the two audited Elementor pages.
 * Version: 1.0.0
 */

namespace Intactdia\Performance;

defined('ABSPATH') || exit;

// Fast-path cache for homepage GET requests before plugins/theme/DB boot.
if (($_SERVER['HTTP_HOST'] ?? '') === 'intactdia.test'
    && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'
    && ($_SERVER['REQUEST_URI'] ?? '') === '/'
    && empty($_GET)
    && (!defined('INTACTDIA_PERFORMANCE_DISABLED') || !INTACTDIA_PERFORMANCE_DISABLED)
    && !preg_grep('/^wordpress_logged_in_/', array_keys($_COOKIE))) {
    $fastCache = sys_get_temp_dir() . '/intactdia-page-296.html';
    if (is_readable($fastCache) && filemtime($fastCache) >= filemtime(__FILE__) && (time() - filemtime($fastCache)) < 3600) {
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

    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\prune_assets', 999);
    add_action('wp_print_footer_scripts', __NAMESPACE__ . '\\prune_assets', 1);
    add_action('wp_print_footer_scripts', __NAMESPACE__ . '\\responsive_scroll', 2);
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\carousel_images', 20);
    add_filter('elementor/frontend/builder_content/before_print_css', __NAMESPACE__ . '\\reuse_template_css');
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\print_template_css', 5);
    add_filter('elementor/frontend/the_content', __NAMESPACE__ . '\\content_assets');
    add_filter('elementor/frontend/print_google_fonts', static fn($print) => $print && !local_fonts());
    add_filter('style_loader_tag', __NAMESPACE__ . '\\inline_styles', 10, 4);
    add_filter('script_loader_tag', __NAMESPACE__ . '\\defer_scripts', 10, 3);
    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\media_loader', 100);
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
    if (is_page(296)) {
        echo '<link rel="preload" as="image" href="' . esc_url(home_url('/wp-content/uploads/2023/12/zee-cross-bg.webp')) . '" fetchpriority="high">' . "\n";
    }
    echo '<script>setTimeout(function(){var p=document.querySelector(".pre-loader");if(p){p.style.transition="opacity .2s ease";p.style.opacity="0";p.style.pointerEvents="none";setTimeout(function(){p.style.display="none";},220);}},250);</script>' . "\n";
}

function reserve_header(): void
{
    // Aakum normally sets this after measuring the header on DOM ready.
    // The desktop rail is 58px of content plus 20px padding on each side.
    echo '<style id="intactdia-rail">
    .elementor-element-2613094 img { width: auto !important; height: 58px; aspect-ratio: 250 / 75; object-fit: contain; }
    .intactdia-verified img { width: auto !important; }
    .wdt-content-title h4.intactdia-stat-h { font-size: var(--wdtFontSize_Base); font-weight: var(--wdtFontWeight_Alt); margin: 0; color: var(--e-global-color-primary); }
    .elementor-widget-text-editor p { color: #666666; }
    .screen-reader-text { position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; margin: -1px !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; clip-path: inset(50%) !important; white-space: nowrap !important; border: 0 !important; display: inline-block !important; }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn { background: none !important; border: 0; width: 50px; float: right; height: 100%; line-height: inherit; padding: 0; position: relative; cursor: pointer; }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::before,
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::after { content: ""; height: 35%; margin: auto; position: absolute; inset: 0; width: 2px; background-color: var(--wdtHeadAltColor); transition: var(--wdtBaseTransition); }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::before { transform: rotate(45deg); }
    .mobile-menu ul li.close-nav button.wdt-close-nav-btn::after { transform: rotate(-45deg); }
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
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && empty($_GET)) {
        @file_put_contents(cache_file_path(), $html, LOCK_EX);
    }

    return $html;
}

function defer_scripts(string $tag, string $handle, string $src): string
{
    if (str_contains($tag, ' defer') || str_contains($tag, ' async')) {
        return $tag;
    }
    $defer = [
        'contact-form-7', 'eael-general', 'aakum-magnific-popup',
        'wdt-blogcarousel', 'wdt-accordion-and-toggle', 'wdt-flex-banner',
        'wdt-button', 'wdt-advanced-heading',
    ];
    if (in_array($handle, $defer, true)) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}

function inline_styles(string $tag, string $handle, string $href, string $media): string
{
    // Nginx compresses HTML, but sends these blocking CSS files uncompressed.
    // Keep the cascade order and resolve relative URLs against each file.
    if (!doing_action('wp_head')) {
        return $tag;
    }
    if ($media !== 'all') {
        return $tag;
    }
    $asyncHandles = [
        'font-awesome-5-all', 'dashicons', 'aakum-magnific-popup', 'aakum-footer',
        'aakum-breadcrumb', 'site-breadcrumb', 'widget-google_maps', 'widget-video',
        'widget-tabs', 'widget-toggle', 'contact-form-7', 'wpa-css', 'eael-general',
        'eael-3555', 'swiper', 'e-swiper', 'wdt-blogcarousel', 'wdt-blog',
        'aakum-plus-blog', 'aakum-pro-blog', 'dtplugin-nav-menu',
        'dtplugin-nav-menu-animations', 'qc-voice-text-to-sheech-frontend-css',
        'qcld_stt_learning_mode_test_css', 'elementor-post-13',
    ];
    if (in_array($handle, $asyncHandles, true)) {
        return str_replace("media='all'", "media='print' onload=\"this.media='all'\"", str_replace('media="all"', 'media="print" onload="this.media=\'all\'"', $tag));
    }
    if (!in_array($handle, [
        'aakum-plus-elementor', 'aakum-plus-common', 'aakum-pro-widget', 'aakum-icons',
        'aakum-base', 'aakum-grid', 'aakum-layout', 'aakum-widget', 'aakum-header',
        'additional-css', 'layout-1', 'aakum-theme', 'headersidenav', 'site-header',
        'elementor-frontend', 'elementor-post-296', 'widget-image-carousel', 'widget-heading',
        'widget-spacer', 'widget-image', 'wdt-logo', 'widget-icon-list', 'widget-divider',
        'wdt-elementor-addon-core', 'site-loader', 'aakum', 'widget-icon-box',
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

function cache_file_path(): string
{
    $id = get_queried_object_id();
    return sys_get_temp_dir() . '/intactdia-page-' . $id . '.html';
}

function serve_or_buffer(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && empty($_GET)) {
        $file = cache_file_path();
        if (is_readable($file) && filemtime($file) >= filemtime(__FILE__) && (time() - filemtime($file)) < 3600) {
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

    // 1. Add width & height to all local /wp-content/uploads/ <img> missing them, and lazy-load below-the-fold images.
    static $sizeCache = [];
    $home = home_url('/wp-content/uploads/');
    $imgIndex = 0;
    $html = preg_replace_callback(
        '~<img\b[^>]*>~i',
        static function ($m) use ($home, &$sizeCache, &$imgIndex) {
            $tag = $m[0];
            $imgIndex++;
            if (!str_contains($tag, $home)) {
                return $tag;
            }
            $inject = '';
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
            if ($imgIndex > 8 && !preg_match('~\bloading=~i', $tag) && !str_contains($tag, 'wp-image-1512')) {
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
