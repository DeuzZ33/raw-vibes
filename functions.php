<?php
if (!defined('ABSPATH')) {
    exit;
}

define('RAW_APPAREL_VERSION', '1.0.0');

function raw_apparel_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Menu principal', 'raw-apparel'),
        'footer' => __('Menu footer', 'raw-apparel'),
    ]);
}
add_action('after_setup_theme', 'raw_apparel_setup');

function raw_apparel_assets(): void
{
    $css_path = get_template_directory() . '/assets/css/main.css';
    $css_uri = get_template_directory_uri() . '/assets/css/main.css';
    $css_version = RAW_APPAREL_VERSION;
    if (file_exists($css_path)) {
        $css_version = (string) filemtime($css_path);
    }

    wp_enqueue_style(
        'raw-apparel-main',
        $css_uri,
        [],
        $css_version
    );

    $js_path = get_template_directory() . '/assets/js/main.js';
    $js_uri = get_template_directory_uri() . '/assets/js/main.js';
    $js_version = RAW_APPAREL_VERSION;
    if (file_exists($js_path)) {
        $js_version = (string) filemtime($js_path);
    }

    wp_enqueue_script(
        'raw-apparel-main',
        $js_uri,
        [],
        $js_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'raw_apparel_assets');

function raw_apparel_cart_count(): int
{
    if (!function_exists('WC') || !WC()->cart) {
        return 0;
    }

    return WC()->cart->get_cart_contents_count();
}

