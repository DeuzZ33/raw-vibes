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
    wp_enqueue_style(
        'raw-apparel-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        RAW_APPAREL_VERSION
    );

    wp_enqueue_script(
        'raw-apparel-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        RAW_APPAREL_VERSION,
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

