<?php
if (! defined('ABSPATH')) {
    exit;
}

function jca_asset_ver(string $rel_path, string $fallback = '1.0.0'): string
{
    $full_path = get_template_directory() . '/' . ltrim($rel_path, '/');
    return file_exists($full_path) ? (string) filemtime($full_path) : $fallback;
}

function jca_setup(): void
{
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_post_type_support('page', 'thumbnail');

    register_nav_menus(array(
        'main-menu'            => __('Menu', 'jca'),
        'footer-menu-empresa'          => __('Menú Footer Empresa', 'jca'),
        'footer-menu-services' => __('Menú Footer Services', 'jca'),
    ));
}
add_action('after_setup_theme', 'jca_setup');

function jca_assets(): void
{
    $base_uri   = get_template_directory_uri();
    $vendor_uri = $base_uri . '/assets/vendor';

    // CSS de librerías locales
    wp_enqueue_style('jca-aos', $vendor_uri . '/aos/aos.css', array(), jca_asset_ver('assets/vendor/aos/aos.css', '2.3.4'));
    wp_enqueue_style('jca-swiper', $vendor_uri . '/swiper/swiper-bundle.min.css', array(), jca_asset_ver('assets/vendor/swiper/swiper-bundle.min.css', '14.0.0'));

    // Tailwind v4 compilado
    wp_enqueue_style(
        'jca-tailwind',
        $base_uri . '/assets/css/output.css',
        array('jca-aos', 'jca-swiper'),
        jca_asset_ver('assets/css/output.css')
    );

    // style.css del tema (cabecera / reglas mínimas)
    wp_enqueue_style('jca-style', get_stylesheet_uri(), array('jca-tailwind'), jca_asset_ver('style.css'));

    // JS de librerías locales (en footer)
    wp_enqueue_script('jca-aos', $vendor_uri . '/aos/aos.js', array(), jca_asset_ver('assets/vendor/aos/aos.js', '2.3.4'), true);
    wp_enqueue_script('jca-swiper', $vendor_uri . '/swiper/swiper-bundle.min.js', array(), jca_asset_ver('assets/vendor/swiper/swiper-bundle.min.js', '14.0.0'), true);

    // Script principal
    wp_enqueue_script(
        'jca-main',
        $base_uri . '/assets/js/main.js',
        array('jca-aos', 'jca-swiper'),
        jca_asset_ver('assets/js/main.js'),
        true
    );

    wp_localize_script('jca-main', 'news_ajax', array(
        'url' => admin_url('admin-ajax.php'),
    ));
}
add_action('wp_enqueue_scripts', 'jca_assets');
