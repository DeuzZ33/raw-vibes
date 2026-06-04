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
                'createOrderNonce' => wp_create_nonce('raw_apparel_create_order_from_cart'),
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

function raw_apparel_get_cart_data(): array
{
    if (!function_exists('WC') || !WC()->cart) {
        return [
            'items' => [],
            'subtotal' => 0,
            'shippingCost' => 0,
            'discount' => 0,
            'total' => 0,
        ];
    }

    $cart = WC()->cart;
    $items = [];

    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $product = $cart_item['data'];
        if (!$product) {
            continue;
        }

        $quantity = absint($cart_item['quantity']);
        $line_subtotal = floatval($cart_item['line_subtotal']);
        $unit_price = $quantity > 0 ? (int) round($line_subtotal / $quantity) : (int) round($product->get_price());

        $size_parts = [];
        if (!empty($cart_item['variation']) && is_array($cart_item['variation'])) {
            foreach ($cart_item['variation'] as $variation_key => $variation_value) {
                $label = str_replace(['attribute_pa_', 'attribute_'], '', $variation_key);
                $label = ucwords(str_replace(['-', '_'], ' ', $label));
                $size_parts[] = $label . ': ' . $variation_value;
            }
        }
        $size = implode(', ', $size_parts);

        $image_id = method_exists($product, 'get_image_id') ? $product->get_image_id() : 0;
        $image = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : wc_placeholder_img_src();

        $items[] = [
            'id' => $cart_item_key,
            'name' => $product->get_name(),
            'size' => $size,
            'quantity' => $quantity,
            'price' => $unit_price,
            'image' => $image,
        ];
    }

    $subtotal = (int) round($cart->get_cart_contents_total());
    $shippingCost = (int) round($cart->get_shipping_total());
    $discount = (int) round($cart->get_discount_total());
    $total = $subtotal + $shippingCost - $discount;

    return [
        'items' => $items,
        'subtotal' => $subtotal,
        'shippingCost' => $shippingCost,
        'discount' => $discount,
        'total' => $total,
    ];
}

function raw_apparel_get_cart_data_ajax(): void
{
    wp_send_json_success(raw_apparel_get_cart_data());
}
add_action('wp_ajax_raw_apparel_get_cart_data', 'raw_apparel_get_cart_data_ajax');
add_action('wp_ajax_nopriv_raw_apparel_get_cart_data', 'raw_apparel_get_cart_data_ajax');

function raw_apparel_inject_cart_data_script(): void
{
    if (!raw_apparel_is_pagos_envios_request()) {
        return;
    }

    $cart_data = raw_apparel_get_cart_data();
    $ajax_url = admin_url('admin-ajax.php');

    echo '<script id="raw-apparel-cart-data">';
    echo 'window.rawVibes = window.rawVibes || {};
    window.rawVibes.ajaxUrl = ' . wp_json_encode($ajax_url) . ';
    window.rawVibes.cart = ' . wp_json_encode($cart_data) . ';';
    echo '</script>';
}
add_action('wp_head', 'raw_apparel_inject_cart_data_script');

/**
 * Personalize WooCommerce checkout fields for Spanish (Chile)
 */
function raw_apparel_customize_checkout_fields($fields): array
{
    // Billing fields personalization
    $fields['billing']['billing_first_name']['label'] = 'Nombre';
    $fields['billing']['billing_last_name']['label'] = 'Apellido';
    $fields['billing']['billing_company']['label'] = 'Empresa (opcional)';
    $fields['billing']['billing_phone']['label'] = 'Teléfono';
    $fields['billing']['billing_email']['label'] = 'Correo electrónico';
    $fields['billing']['billing_address_1']['label'] = 'Dirección';
    $fields['billing']['billing_address_1']['placeholder'] = 'Calle, número y apartamento';
    $fields['billing']['billing_address_2']['label'] = 'Complemento (opcional)';
    $fields['billing']['billing_city']['label'] = 'Ciudad';
    $fields['billing']['billing_postcode']['label'] = 'Código postal';
    $fields['billing']['billing_state']['label'] = 'Región';
    $fields['billing']['billing_country']['label'] = 'País';

    // Shipping fields personalization
    $fields['shipping']['shipping_first_name']['label'] = 'Nombre';
    $fields['shipping']['shipping_last_name']['label'] = 'Apellido';
    $fields['shipping']['shipping_company']['label'] = 'Empresa (opcional)';
    $fields['shipping']['shipping_address_1']['label'] = 'Dirección';
    $fields['shipping']['shipping_address_1']['placeholder'] = 'Calle, número y apartamento';
    $fields['shipping']['shipping_address_2']['label'] = 'Complemento (opcional)';
    $fields['shipping']['shipping_city']['label'] = 'Ciudad';
    $fields['shipping']['shipping_postcode']['label'] = 'Código postal';
    $fields['shipping']['shipping_state']['label'] = 'Región';
    $fields['shipping']['shipping_country']['label'] = 'País';

    // Remove unnecessary fields
    if (isset($fields['billing']['billing_company'])) {
        $fields['billing']['billing_company']['required'] = false;
    }
    if (isset($fields['billing']['billing_address_2'])) {
        $fields['billing']['billing_address_2']['required'] = false;
    }

    // Remove country fields (only Chile for now)
    unset($fields['billing']['billing_country']);
    unset($fields['shipping']['shipping_country']);

    return $fields;
}
add_filter('woocommerce_checkout_fields', 'raw_apparel_customize_checkout_fields');

/**
 * Set default country to Chile and configure states
 */
function raw_apparel_checkout_defaults($checkout): void
{
    if (is_admin()) {
        return;
    }

    if (!WC()->cart->is_empty()) {
        ?>
        <script type="text/javascript">
            jQuery(function($) {
                $('[name="billing_country"]').val('CL').change();
                $('[name="shipping_country"]').val('CL').change();
            });
        </script>
        <?php
    }
}
add_action('woocommerce_before_checkout_form', 'raw_apparel_checkout_defaults');

/**
 * Add Chilean states/regions to WooCommerce
 */
function raw_apparel_woocommerce_states($states): array
{
    $states['CL'] = [
        'RM'  => 'Región Metropolitana de Santiago',
        'I'   => 'Región de Arica y Parinacota',
        'II'  => 'Región de Tarapacá',
        'III' => 'Región de Atacama',
        'IV'  => 'Región de Coquimbo',
        'V'   => 'Región de Valparaíso',
        'VI'  => 'Región del Libertador General Bernardo O\'Higgins',
        'VII' => 'Región del Maule',
        'VIII' => 'Región de Ñuble',
        'IX'  => 'Región de La Araucanía',
        'X'   => 'Región de Los Ríos',
        'XI'  => 'Región de Los Lagos',
        'XII' => 'Región de Aysén del General Carlos Ibáñez del Campo',
        'XIII' => 'Región de Magallanes y de la Antártica Chilena'
    ];

    return $states;
}
add_filter('woocommerce_states', 'raw_apparel_woocommerce_states');

/**
 * Register custom rewrite rules for all checkout routes.
 */
function raw_apparel_add_pagos_envios_rewrite(): void
{
    add_rewrite_rule('^pagos-envios/?$', 'index.php?checkout_route=pagos-envios', 'top');
    add_rewrite_rule('^confirmacion-pago/?$', 'index.php?checkout_route=confirmacion-pago', 'top');
    add_rewrite_rule('^orden-confirmada/?$', 'index.php?checkout_route=orden-confirmada', 'top');
}
add_action('init', 'raw_apparel_add_pagos_envios_rewrite');

/**
 * Add custom query vars for all checkout routes.
 */
function raw_apparel_add_pagos_envios_query_var(array $vars): array
{
    $vars[] = 'checkout_route';
    $vars[] = 'pagos_envios_static'; // Backward compatibility
    return $vars;
}
add_filter('query_vars', 'raw_apparel_add_pagos_envios_query_var');

/**
 * Get the current checkout route, if any.
 * Returns: 'pagos-envios', 'confirmacion-pago', 'orden-confirmada', or null.
 */
function raw_apparel_get_checkout_route(): ?string
{
    if (is_admin()) {
        return null;
    }

    $request_path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $request_path = untrailingslashit($request_path);

    if ($request_path === '/pagos-envios') {
        return 'pagos-envios';
    } elseif ($request_path === '/confirmacion-pago') {
        return 'confirmacion-pago';
    } elseif ($request_path === '/orden-confirmada') {
        return 'orden-confirmada';
    }

    return null;
}

/**
 * Check whether the current request is a custom checkout page.
 */
function raw_apparel_is_pagos_envios_request(): bool
{
    return raw_apparel_get_checkout_route() === 'pagos-envios';
}

/**
 * Use the static template for checkout page requests.
 */
function raw_apparel_pagos_envios_template_include($template)
{
    $checkout_route = raw_apparel_get_checkout_route();
    if (!$checkout_route) {
        return $template;
    }

    status_header(200);

    global $wp_query;
    if (isset($wp_query)) {
        $wp_query->is_404 = false;
        $wp_query->is_page = true;
        $wp_query->is_singular = true;
    }

    $static_template = get_template_directory() . '/page-checkout.php';
    if (file_exists($static_template)) {
        return $static_template;
    }

    return $template;
}
add_filter('template_include', 'raw_apparel_pagos_envios_template_include');

/**
 * Returns the exported /pagos-envios HTML build file path.
 */
function raw_apparel_pagos_envios_export_path(): string
{
    return get_template_directory() . '/assets/checkout-build/pagos-envios.html';
}

/**
 * Returns the exported /pagos-envios HTML build content.
 */
function raw_apparel_pagos_envios_export_html(): string
{
    $export_path = raw_apparel_pagos_envios_export_path();
    if (!file_exists($export_path)) {
        return '';
    }

    return file_get_contents($export_path);
}

/**
 * Enqueue the exported /pagos-envios build assets.
 */
function raw_apparel_enqueue_pagos_envios_build_assets(): void
{
    if (!raw_apparel_is_pagos_envios_request()) {
        return;
    }

    $html = raw_apparel_pagos_envios_export_html();
    if (empty($html)) {
        return;
    }

    $asset_base = get_template_directory_uri() . '/assets/checkout-build';
    $html = str_replace(
        ['href="./_next', 'src="./_next', "href='./_next", "src='./_next", 'href="/_next', 'src="/_next', "href='/_next", "src='/_next"],
        ['href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next', 'href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next'],
        $html
    );

    if (preg_match_all('/<link[^>]+rel=["\']stylesheet["\'][^>]+href=["\']([^"\']+)["\'][^>]*>/i', $html, $style_matches)) {
        foreach ($style_matches[1] as $style_url) {
            $handle = 'raw-apparel-checkout-style-' . md5($style_url);
            wp_register_style($handle, $style_url, [], null);
            wp_enqueue_style($handle);
        }
    }

    if (preg_match_all('/<script[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $html, $script_matches)) {
        foreach ($script_matches[1] as $script_url) {
            $handle = 'raw-apparel-checkout-script-' . md5($script_url);
            wp_register_script($handle, $script_url, [], null, true);
            wp_enqueue_script($handle);
        }
    }
}
add_action('wp_enqueue_scripts', 'raw_apparel_enqueue_pagos_envios_build_assets', 20);

function raw_apparel_pagos_envios_script_loader_tag($tag, $handle, $src)
{
    if (strpos($handle, 'raw-apparel-checkout-script-') === 0) {
        if (strpos($tag, ' async') === false) {
            $tag = str_replace(' src=', ' async src=', $tag);
        }
    }

    return $tag;
}
add_filter('script_loader_tag', 'raw_apparel_pagos_envios_script_loader_tag', 10, 3);

/**
 * Flush rewrite rules once so custom checkout routes are registered.
 */
function raw_apparel_maybe_flush_pagos_envios_rules(): void
{
    // Use a versioned option so we can trigger flush when rules change
    $current_version = '2'; // Incremented when adding new rules
    if (get_option('raw_apparel_checkout_routes_version') !== $current_version) {
        flush_rewrite_rules(false);
        update_option('raw_apparel_checkout_routes_version', $current_version);
    }
}
add_action('init', 'raw_apparel_maybe_flush_pagos_envios_rules', 20);

/**
 * Disable direct access to the /pagar/ checkout route.
 */
function raw_apparel_disable_pagar_route(): void
{
    if (is_admin()) {
        return;
    }

    $request_path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if ($request_path === '/pagar' || $request_path === '/pagar/') {
        // Temporary redirect to the new payments & shipping page
        wp_redirect(home_url('/pagos-envios/'), 302);
        exit;
    }
}
add_action('template_redirect', 'raw_apparel_disable_pagar_route', 1);

/**
 * Get configured payment methods
 */
function raw_apparel_get_payment_methods(): array
{
    $methods = [
        'bank_transfer' => [
            'id' => 'bank_transfer',
            'title' => 'Transferencia Bancaria',
            'subtitle' => 'Transferencia directa a nuestra cuenta',
            'enabled' => get_option('woocommerce_bacs_enabled', 'yes') === 'yes',
        ],
        'card' => [
            'id' => 'card',
            'title' => 'Tarjeta de Crédito o Débito',
            'subtitle' => 'Visa, Mastercard y otras tarjetas',
            'enabled' => true,
        ],
    ];

    return array_filter($methods, fn($m) => $m['enabled']);
}

/**
 * Get banking data configured in WooCommerce
 */
function raw_apparel_get_banking_data(): array
{
    $account_holder = get_option('woocommerce_bacs_account_name', '');
    $account_number = get_option('woocommerce_bacs_account_number', '');
    $bank_name = get_option('woocommerce_bacs_bank_name', '');
    $sort_code = get_option('woocommerce_bacs_sort_code', '');
    $iban = get_option('woocommerce_bacs_iban', '');
    $email = get_option('woocommerce_bacs_emails', get_option('admin_email'));
    if (is_array($email)) {
        $email = reset($email);
    }

    $custom_bank_data = get_option('raw_apparel_banking_data', []);

    return [
        'accountHolder' => $custom_bank_data['accountHolder'] ?? $account_holder ?? '',
        'accountNumber' => $custom_bank_data['accountNumber'] ?? $account_number ?? '',
        'bankName' => $custom_bank_data['bankName'] ?? $bank_name ?? '',
        'sortCode' => $custom_bank_data['sortCode'] ?? $sort_code ?? '',
        'iban' => $custom_bank_data['iban'] ?? $iban ?? '',
        'email' => $custom_bank_data['email'] ?? $email ?? get_option('admin_email'),
    ];
}

/**
 * AJAX endpoint: Get payment methods
 */
function raw_apparel_get_payment_methods_ajax(): void
{
    $methods = raw_apparel_get_payment_methods();
    wp_send_json_success(array_values($methods));
}
add_action('wp_ajax_raw_apparel_get_payment_methods', 'raw_apparel_get_payment_methods_ajax');
add_action('wp_ajax_nopriv_raw_apparel_get_payment_methods', 'raw_apparel_get_payment_methods_ajax');

/**
 * AJAX endpoint: Get banking data
 */
function raw_apparel_get_banking_data_ajax(): void
{
    $data = raw_apparel_get_banking_data();
    wp_send_json_success($data);
}
add_action('wp_ajax_raw_apparel_get_banking_data', 'raw_apparel_get_banking_data_ajax');
add_action('wp_ajax_nopriv_raw_apparel_get_banking_data', 'raw_apparel_get_banking_data_ajax');

/**
 * AJAX endpoint: Create WooCommerce order from cart
 * 
 * Handles order creation with:
 * - Products from WooCommerce cart
 * - Shipping method & cost selection (frontend-calculated, hardcoded map)
 * - Payment method selection
 * - Billing/shipping address data (currently always empty from frontend, but supported for future)
 */
function raw_apparel_create_order_from_cart(): void
{
    if (!function_exists('WC')) {
        wp_send_json_error(['message' => 'WooCommerce not available']);
        return;
    }

    $cart = WC()->cart;
    if ($cart->is_empty()) {
        wp_send_json_error(['message' => 'El carrito está vacío']);
        return;
    }

    // CSRF protection: require a valid nonce for this AJAX endpoint
    if (!check_ajax_referer('raw_apparel_create_order_from_cart', 'nonce', false)) {
        wp_send_json_error(['message' => 'Petición no autorizada'], 403);
        return;
    }

    // Parse incoming data
    $billing_data = json_decode(wp_unslash($_POST['billing'] ?? '{}'), true);
    $shipping_data = json_decode(wp_unslash($_POST['shipping'] ?? '{}'), true);
    $payment_method = sanitize_text_field($_POST['paymentMethod'] ?? '');
    $shipping_method = sanitize_text_field($_POST['shippingMethod'] ?? '');
    $request_token = sanitize_text_field($_POST['requestToken'] ?? '');

    if (empty($request_token)) {
        wp_send_json_error(['message' => 'Token de petición faltante']);
        return;
    }

    // Ensure arrays are always defined (json_decode can return null)
    if (!is_array($billing_data)) {
        $billing_data = [];
    }
    if (!is_array($shipping_data)) {
        $shipping_data = [];
    }

    try {
        // --- Whitelists
        $allowed_payment_methods = ['bank_transfer', 'card'];
        $allowed_shipping_methods = ['standard', 'express', 'pickup'];

        if (!in_array($payment_method, $allowed_payment_methods, true)) {
            wp_send_json_error(['message' => 'Método de pago no permitido']);
            return;
        }

        if (!in_array($shipping_method, $allowed_shipping_methods, true)) {
            wp_send_json_error(['message' => 'Método de envío no permitido']);
            return;
        }

        // --- Sanitización y validación de direcciones
        $sanitize_string = function ($v) {
            return is_string($v) ? sanitize_text_field($v) : '';
        };

        $billing_clean = [];
        if (is_array($billing_data)) {
            $billing_clean = [
                'firstName' => $sanitize_string($billing_data['firstName'] ?? ''),
                'lastName' => $sanitize_string($billing_data['lastName'] ?? ''),
                'email' => $sanitize_string($billing_data['email'] ?? ''),
                'phone' => $sanitize_string($billing_data['phone'] ?? ''),
                'address' => $sanitize_string($billing_data['address'] ?? ''),
                'addressExtra' => $sanitize_string($billing_data['addressExtra'] ?? ''),
                'city' => $sanitize_string($billing_data['city'] ?? ''),
                'state' => $sanitize_string($billing_data['state'] ?? ''),
                'postcode' => $sanitize_string($billing_data['postcode'] ?? ''),
            ];
        }

        $shipping_clean = [];
        if (is_array($shipping_data)) {
            $shipping_clean = [
                'address' => $sanitize_string($shipping_data['address'] ?? ''),
                'addressExtra' => $sanitize_string($shipping_data['addressExtra'] ?? ''),
                'city' => $sanitize_string($shipping_data['city'] ?? ''),
                'state' => $sanitize_string($shipping_data['state'] ?? ''),
                'postcode' => $sanitize_string($shipping_data['postcode'] ?? ''),
            ];
        }

        // Required billing fields
        $required_billing = ['firstName', 'lastName', 'email', 'phone', 'address', 'city', 'state'];
        foreach ($required_billing as $key) {
            if (empty($billing_clean[$key])) {
                wp_send_json_error(['message' => 'Faltan datos de facturación obligatorios: ' . $key]);
                return;
            }
        }

        if (!filter_var($billing_clean['email'], FILTER_VALIDATE_EMAIL)) {
            wp_send_json_error(['message' => 'Email de facturación inválido']);
            return;
        }

        // Required shipping fields
        $required_shipping = ['address', 'city', 'state'];
        foreach ($required_shipping as $key) {
            if (empty($shipping_clean[$key]) && empty($billing_clean[$key])) {
                // allow fallback to billing fields if shipping not provided
                wp_send_json_error(['message' => 'Faltan datos de envío obligatorios: ' . $key]);
                return;
            }
        }

        // --- Ensure cart has items
        if ($cart->is_empty()) {
            wp_send_json_error(['message' => 'El carrito está vacío']);
            return;
        }

        // --- Prevent duplicate order creation for the same request token
        $existing_orders = wc_get_orders([
            'limit' => 1,
            'meta_key' => 'raw_apparel_request_token',
            'meta_value' => $request_token,
            'return' => 'ids',
        ]);

        if (!empty($existing_orders)) {
            $existing_order = wc_get_order($existing_orders[0]);
            if ($existing_order) {
                wp_send_json_success([
                    'orderId' => $existing_order->get_id(),
                    'orderKey' => $existing_order->get_order_key(),
                    'orderNumber' => $existing_order->get_order_number(),
                    'total' => $existing_order->get_total(),
                ]);
                return;
            }
        }

        // --- Validate stock for each cart item before creating the order
        foreach ($cart->get_cart() as $item) {
            $product = wc_get_product($item['product_id'] ?? $item['data']->get_id());
            if (!$product) {
                wp_send_json_error(['message' => 'Producto no disponible actualmente.']);
                return;
            }

            if (!$product->is_in_stock()) {
                wp_send_json_error(['message' => 'El producto "' . $product->get_name() . '" no está en stock.']);
                return;
            }

            if ($product->managing_stock()) {
                $stock_quantity = $product->get_stock_quantity();
                $requested_quantity = absint($item['quantity']);

                if ($stock_quantity !== null && $requested_quantity > $stock_quantity) {
                    wp_send_json_error(['message' => 'No hay suficiente stock para "' . $product->get_name() . '".']);
                    return;
                }
            }
        }

        // 1. Create order
        $order = wc_create_order();

        // 2. Add products from cart (server-side source of truth)
        foreach ($cart->get_cart() as $item_key => $item) {
            // Add product object and quantity; rely on WC product prices
            $product = wc_get_product($item['product_id'] ?? $item['data']->get_id());
            if ($product) {
                $order->add_product($product, $item['quantity']);
            }
        }

        // 3. Add shipping item with calculated cost based on selected method
        $shipping_costs = [
            'express' => 7200,
            'standard' => 3500,
            'pickup' => 0,
        ];

        $shipping_cost = $shipping_costs[$shipping_method] ?? 0;

        // Add shipping item
        $shipping_item = new WC_Order_Item_Shipping();
        $shipping_item->set_method_title('Envío - ' . ucfirst($shipping_method));
        $shipping_item->set_method_id('raw_apparel_' . $shipping_method);
        $shipping_item->set_total($shipping_cost);
        $order->add_item($shipping_item);

        // 4. Set billing address
        $order->set_address([
            'first_name' => $billing_clean['firstName'],
            'last_name' => $billing_clean['lastName'],
            'company' => '',
            'address_1' => $billing_clean['address'],
            'address_2' => $billing_clean['addressExtra'] ?? '',
            'city' => $billing_clean['city'],
            'state' => $billing_clean['state'],
            'postcode' => $billing_clean['postcode'] ?? '',
            'country' => 'CL',
            'email' => $billing_clean['email'],
            'phone' => $billing_clean['phone'],
        ], 'billing');

        // 5. Set shipping address (fallback to billing when empty)
        $order->set_address([
            'first_name' => $billing_clean['firstName'],
            'last_name' => $billing_clean['lastName'],
            'company' => '',
            'address_1' => $shipping_clean['address'] ?: $billing_clean['address'],
            'address_2' => $shipping_clean['addressExtra'] ?: ($billing_clean['addressExtra'] ?? ''),
            'city' => $shipping_clean['city'] ?: $billing_clean['city'],
            'state' => $shipping_clean['state'] ?: $billing_clean['state'],
            'postcode' => $shipping_clean['postcode'] ?: ($billing_clean['postcode'] ?? ''),
            'country' => 'CL',
        ], 'shipping');

        // 6. Determine payment method mapping and existence of card_pending
        $payment_gateways = WC()->payment_gateways();
        $registered_gateways = [];
        if ($payment_gateways) {
            $registered_gateways = method_exists($payment_gateways, 'payment_gateways') ? $payment_gateways->payment_gateways() : [];
        }

        $use_gateway_id = '';
        $use_gateway_title = '';

        if ($payment_method === 'bank_transfer') {
            $use_gateway_id = 'bacs';
            $use_gateway_title = 'Transferencia Bancaria';
        } elseif ($payment_method === 'card') {
            if (isset($registered_gateways['card_pending'])) {
                $use_gateway_id = 'card_pending';
                $use_gateway_title = 'Tarjeta de Crédito/Débito';
            } else {
                // Fallback: prefer 'bacs' if card gateway not registered
                $use_gateway_id = 'bacs';
                $use_gateway_title = 'Transferencia Bancaria (fallback)';
            }
        }

        if ($use_gateway_id) {
            $order->set_payment_method_title($use_gateway_title);
            $order->set_payment_method($use_gateway_id);
        }

        if (!empty($request_token)) {
            $order->update_meta_data('raw_apparel_request_token', $request_token);
        }

        // 7. Calculate totals on server (uses product prices, taxes, coupons from WC()->cart)
        $order->calculate_totals();

        // 8. Set status and save
        $order->set_status('pending');
        $order->save();

        // 9. Empty the cart in session
        WC()->cart->empty_cart();

        // 10. Return order details (server authoritative)
        wp_send_json_success([
            'orderId' => $order->get_id(),
            'orderKey' => $order->get_order_key(),
            'orderNumber' => $order->get_order_number(),
            'total' => $order->get_total(),
        ]);
    } catch (Exception $e) {
        wp_send_json_error(['message' => $e->getMessage()]);
    }
}
add_action('wp_ajax_raw_apparel_create_order_from_cart', 'raw_apparel_create_order_from_cart');
add_action('wp_ajax_nopriv_raw_apparel_create_order_from_cart', 'raw_apparel_create_order_from_cart');

