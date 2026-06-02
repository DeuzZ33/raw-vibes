<?php
/**
 * Crear Páginas Requeridas de WooCommerce
 * Ejecutar en: localhost:8080/create-wc-pages.php
 */

// Load WordPress
define('WP_USE_THEMES', false);
require('./wp-load.php');

if (!function_exists('WC')) {
    die('❌ WooCommerce no está instalado');
}

echo "=== 📄 Creando Páginas WooCommerce ===\n\n";

$pages_to_create = [
    'shop' => [
        'title' => 'Tienda',
        'content' => '[products]',
        'slug' => 'tienda',
    ],
    'cart' => [
        'title' => 'Carrito',
        'content' => '[woocommerce_cart]',
        'slug' => 'carrito',
    ],
    'checkout' => [
        'title' => 'Pagar',
        'content' => '[woocommerce_checkout]',
        'slug' => 'pagar',
    ],
    'myaccount' => [
        'title' => 'Mi Cuenta',
        'content' => '[woocommerce_my_account]',
        'slug' => 'mi-cuenta',
    ],
];

foreach ($pages_to_create as $key => $page_data) {
    $option_name = "woocommerce_{$key}_page_id";
    $existing_id = get_option($option_name);
    
    if ($existing_id && get_post($existing_id)) {
        echo "✅ {$page_data['title']}: Ya existe (ID: $existing_id)\n";
        continue;
    }
    
    // Create page
    $page_id = wp_insert_post([
        'post_type' => 'page',
        'post_title' => $page_data['title'],
        'post_content' => $page_data['content'],
        'post_name' => $page_data['slug'],
        'post_status' => 'publish',
    ]);
    
    if (is_wp_error($page_id)) {
        echo "❌ {$page_data['title']}: Error - " . $page_id->get_error_message() . "\n";
    } else {
        // Update WooCommerce option
        update_option($option_name, $page_id);
        echo "✅ {$page_data['title']}: Creada (ID: $page_id)\n";
        echo "   URL: " . home_url("/{$page_data['slug']}/") . "\n";
    }
}

echo "\n=== Verificación Final ===\n\n";

// Verify all pages
foreach ($pages_to_create as $key => $page_data) {
    $option_name = "woocommerce_{$key}_page_id";
    $page_id = get_option($option_name);
    $page = get_post($page_id);
    
    if ($page) {
        $url = get_permalink($page_id);
        echo "✅ {$page_data['title']}: $url\n";
    } else {
        echo "❌ {$page_data['title']}: No encontrada\n";
    }
}

// Flush permalinks
flush_rewrite_rules();

echo "\n✅ Permalinks limpiados\n";
echo "\n=== Proceso Completado ===\n";
echo "Las páginas ya están disponibles. Prueba accediendo a:\n";
echo "- Tienda: " . home_url("/tienda/") . "\n";
echo "- Carrito: " . home_url("/carrito/") . "\n";
echo "- Pagar: " . home_url("/pagar/") . "\n";
echo "- Mi Cuenta: " . home_url("/mi-cuenta/") . "\n";
?>
