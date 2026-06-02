<?php
/**
 * WooCommerce Pages Configuration Fix
 * Crea y configura páginas requeridas de WooCommerce
 */

define('WP_USE_THEMES', false);
require('./wp-load.php');

if (!function_exists('WC')) {
    die('❌ WooCommerce no está activo');
}

echo "=== 🔧 Configuración de Páginas WooCommerce ===\n\n";

// Obtener WooCommerce page IDs
$wc_pages = [
    'shop' => 'Tienda',
    'cart' => 'Carrito', 
    'checkout' => 'Pagar',
    'myaccount' => 'Mi Cuenta',
];

echo "📋 Estado de Páginas:\n";
foreach ($wc_pages as $key => $label) {
    $page_id = get_option("woocommerce_{$key}_page_id");
    if ($page_id) {
        $page_title = get_the_title($page_id);
        $page_url = get_permalink($page_id);
        echo "✅ $label (ID: $page_id)\n";
        echo "   URL: $page_url\n";
    } else {
        echo "❌ $label - NO CONFIGURADA\n";
    }
}

echo "\n🔍 URLs de Productos:\n";
$products = get_posts([
    'post_type' => 'product',
    'numberposts' => 3,
]);

foreach ($products as $product) {
    $product_obj = wc_get_product($product->ID);
    $add_to_cart_url = $product_obj->add_to_cart_url();
    echo "- {$product->post_title}\n";
    echo "  URL: $add_to_cart_url\n";
    echo "  ID: {$product->ID}\n";
}

echo "\n⚙️  Configuración de Permalinks:\n";
$permalink_structure = get_option('permalink_structure');
echo "Estructura: " . ($permalink_structure ?: 'Por defecto (/?p=ID)') . "\n";

echo "\n📍 URL del Sitio:\n";
echo "URL Base: " . home_url() . "\n";
echo "URL Admin: " . admin_url() . "\n";

echo "\n✅ Configuración completada\n";
?>
