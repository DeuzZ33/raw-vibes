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

/**
 * Ensure WooCommerce scripts are loaded on all frontend pages
 */
function raw_apparel_ensure_woocommerce_scripts(): void
{
    // Ensure jQuery is loaded for WooCommerce AJAX
    wp_enqueue_script('jquery');
    
    // This ensures WooCommerce cart fragments are loaded
    wp_enqueue_script('wc-cart-fragments');
}
add_action('wp_enqueue_scripts', 'raw_apparel_ensure_woocommerce_scripts', 5);

/**
 * Menu fallback when no primary menu is assigned.
 */
function raw_apparel_menu_fallback(): void
{
    echo '<ul class="nav-menu fallback-menu">';
    wp_list_pages([
        'title_li' => '',
        'depth' => 1,
        'link_before' => '',
        'link_after' => '',
    ]);
    echo '</ul>';
}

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

    // Pass WooCommerce AJAX URL to JavaScript
    if (function_exists('WC')) {
        wp_localize_script(
            'raw-apparel-main',
            'rawVibes',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('wc-ajax'),
            ]
        );
    }
}
add_action('wp_enqueue_scripts', 'raw_apparel_assets');

/**
 * Add SEO and Open Graph meta tags
 */
function raw_apparel_seo_tags(): void
{
    $site_name = get_bloginfo('name');
    $site_desc = get_bloginfo('description');
    $site_url = home_url();
    $site_icon = get_site_icon_url();

    // General SEO meta tags
    if (!empty($site_desc)) {
        echo '<meta name="description" content="' . esc_attr($site_desc) . '">' . "\n";
    }
    echo '<meta name="theme-color" content="#0a0a0a">' . "\n";
    echo '<meta name="robots" content="index, follow">' . "\n";

    // Open Graph tags (for social sharing)
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($site_url) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($site_desc) . '">' . "\n";
    if ($site_icon) {
        echo '<meta property="og:image" content="' . esc_url($site_icon) . '">' . "\n";
    }

    // Twitter Card tags
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($site_desc) . '">' . "\n";
    if ($site_icon) {
        echo '<meta name="twitter:image" content="' . esc_url($site_icon) . '">' . "\n";
    }

    // Single product or page SEO
    if (is_singular()) {
        $post = get_queried_object();
        if ($post) {
            echo '<meta property="og:title" content="' . esc_attr(get_the_title($post)) . '">' . "\n";
            
            $excerpt = wp_trim_words(get_the_excerpt($post), 20);
            if (!empty($excerpt)) {
                echo '<meta property="og:description" content="' . esc_attr($excerpt) . '">' . "\n";
            }

            $thumb = get_the_post_thumbnail_url($post);
            if ($thumb) {
                echo '<meta property="og:image" content="' . esc_url($thumb) . '">' . "\n";
            }
        }
    }

    // WooCommerce product special tags
    if (is_product()) {
        $product = wc_get_product(get_the_ID());
        if ($product) {
            echo '<meta property="product:price:amount" content="' . esc_attr($product->get_price()) . '">' . "\n";
            echo '<meta property="product:price:currency" content="CLP">' . "\n";
            echo '<meta property="product:availability" content="' . esc_attr($product->is_in_stock() ? 'in stock' : 'out of stock') . '">' . "\n";
        }
    }
}
add_action('wp_head', 'raw_apparel_seo_tags', 5);

/**
 * Add canonical URLs
 */
function raw_apparel_canonical(): void
{
    if (!is_singular()) {
        return;
    }

    $canonical = get_permalink();
    if ($canonical) {
        echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
    }
}
add_action('wp_head', 'raw_apparel_canonical', 10);

/**
 * Remove WordPress version from header
 */
remove_action('wp_head', 'wp_generator');

/**
 * Add favicon support
 */
function raw_apparel_favicon(): void
{
    $icon = get_site_icon_url();
    if ($icon) {
        echo '<link rel="icon" href="' . esc_url($icon) . '">' . "\n";
    }
}
add_action('wp_head', 'raw_apparel_favicon');

function raw_apparel_cart_count(): int
{
    if (!function_exists('WC') || !WC()->cart) {
        return 0;
    }

    return WC()->cart->get_cart_contents_count();
}

/**
 * AJAX endpoint to get cart count
 */
function raw_apparel_get_cart_count_ajax(): void
{
    if (!function_exists('WC')) {
        wp_send_json_error(['message' => 'WooCommerce not available']);
        return;
    }

    $count = raw_apparel_cart_count();
    wp_send_json_success(['count' => $count]);
}
add_action('wp_ajax_get_cart_count', 'raw_apparel_get_cart_count_ajax');
add_action('wp_ajax_nopriv_get_cart_count', 'raw_apparel_get_cart_count_ajax');

