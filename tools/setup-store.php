<?php
/**
 * Local setup helper for the WooCommerce demo store.
 *
 * Run inside the WordPress container:
 * php /var/www/html/wp-content/themes/raw-apparel-store/tools/setup-store.php
 */

require_once dirname(__DIR__, 4) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

function raw_setup_activate_plugin(string $plugin): void
{
    if (!is_plugin_active($plugin) && file_exists(WP_PLUGIN_DIR . '/' . $plugin)) {
        activate_plugin($plugin);
    }
}

raw_setup_activate_plugin('woocommerce/woocommerce.php');
raw_setup_activate_plugin('woocommerce-paypal-payments/woocommerce-paypal-payments.php');

switch_theme('raw-apparel-store');

function raw_setup_page(string $title, string $slug, string $content = ''): int
{
    $existing = get_page_by_path($slug);

    if ($existing) {
        return (int) $existing->ID;
    }

    return (int) wp_insert_post([
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => $content,
        'post_status' => 'publish',
        'post_type' => 'page',
    ]);
}

$shop_id = raw_setup_page('Tienda', 'tienda');
$cart_id = raw_setup_page('Carrito', 'carrito', '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->');
$checkout_id = raw_setup_page('Finalizar compra', 'finalizar-compra', '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->');
$account_id = raw_setup_page('Mi cuenta', 'mi-cuenta', '<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->');

update_option('woocommerce_shop_page_id', $shop_id);
update_option('woocommerce_cart_page_id', $cart_id);
update_option('woocommerce_checkout_page_id', $checkout_id);
update_option('woocommerce_myaccount_page_id', $account_id);

update_option('show_on_front', 'page');
update_option('page_on_front', raw_setup_page('Inicio', 'inicio'));
update_option('woocommerce_default_country', 'CL');
update_option('woocommerce_currency', 'CLP');
update_option('woocommerce_dimension_unit', 'cm');
update_option('woocommerce_weight_unit', 'kg');
update_option('woocommerce_store_address', 'Santiago');
update_option('woocommerce_store_city', 'Santiago');
update_option('woocommerce_store_postcode', '8320000');
update_option('permalink_structure', '/%postname%/');

function raw_setup_menu(string $name, array $items, string $location): void
{
    $menu = wp_get_nav_menu_object($name);
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu($name);

    foreach ($items as $item) {
        $page = get_page_by_path($item['slug']);
        if (!$page) {
            continue;
        }

        $exists = false;
        $menu_items = wp_get_nav_menu_items($menu_id);
        if (is_array($menu_items)) {
            foreach ($menu_items as $menu_item) {
                if ((int) $menu_item->object_id === $page->ID) {
                    $exists = true;
                    break;
                }
            }
        }

        if (!$exists) {
            wp_update_nav_menu_item(
                $menu_id,
                0,
                [
                    'menu-item-title' => $item['title'],
                    'menu-item-object' => 'page',
                    'menu-item-object-id' => $page->ID,
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish',
                ]
            );
        }
    }

    $locations = get_nav_menu_locations();
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

raw_setup_menu(
    'Principal',
    [
        ['slug' => 'inicio', 'title' => 'Inicio'],
        ['slug' => 'tienda', 'title' => 'Tienda'],
        ['slug' => 'mi-cuenta', 'title' => 'Mi cuenta'],
    ],
    'primary'
);

raw_setup_menu(
    'Footer',
    [
        ['slug' => 'tienda', 'title' => 'Tienda'],
        ['slug' => 'carrito', 'title' => 'Carrito'],
        ['slug' => 'mi-cuenta', 'title' => 'Mi cuenta'],
    ],
    'footer'
);

function raw_setup_attribute(string $name, string $slug, array $terms): void
{
    if (!function_exists('wc_get_attribute_taxonomies')) {
        return;
    }

    $exists = false;
    foreach (wc_get_attribute_taxonomies() as $attribute) {
        if ($attribute->attribute_name === $slug) {
            $exists = true;
            break;
        }
    }

    if (!$exists) {
        wc_create_attribute([
            'name' => $name,
            'slug' => $slug,
            'type' => 'select',
            'order_by' => 'menu_order',
            'has_archives' => false,
        ]);
        delete_transient('wc_attribute_taxonomies');
    }

    $taxonomy = 'pa_' . $slug;
    if (!taxonomy_exists($taxonomy)) {
        register_taxonomy($taxonomy, ['product'], ['hierarchical' => false]);
    }

    foreach ($terms as $term) {
        if (!term_exists($term, $taxonomy)) {
            wp_insert_term($term, $taxonomy);
        }
    }
}

raw_setup_attribute('Talla', 'talla', ['S', 'M', 'L', 'XL']);
raw_setup_attribute('Color', 'color', ['Negro', 'Blanco', 'Verde', 'Grafito']);

function raw_setup_category(string $name, string $slug): int
{
    $term = term_exists($name, 'product_cat');

    if (!$term) {
        $term = wp_insert_term($name, 'product_cat', ['slug' => $slug]);
    }

    return is_array($term) ? (int) $term['term_id'] : (int) $term;
}

$poleras = raw_setup_category('Poleras', 'poleras');
$polerones = raw_setup_category('Polerones', 'polerones');
$accesorios = raw_setup_category('Accesorios', 'accesorios');

function raw_setup_product(array $data): void
{
    if (!class_exists('WC_Product_Simple')) {
        return;
    }

    if (wc_get_product_id_by_sku($data['sku'])) {
        return;
    }

    $product = new WC_Product_Simple();
    $product->set_name($data['name']);
    $product->set_slug($data['slug']);
    $product->set_sku($data['sku']);
    $product->set_regular_price((string) $data['price']);
    $product->set_description($data['description']);
    $product->set_short_description($data['short']);
    $product->set_manage_stock(true);
    $product->set_stock_quantity($data['stock']);
    $product->set_stock_status('instock');
    $product->set_category_ids([$data['category']]);
    $product->set_catalog_visibility('visible');
    $product->set_featured($data['featured']);
    $product->save();
}

raw_setup_product([
    'name' => 'Polera Raw Street',
    'slug' => 'polera-raw-street',
    'sku' => 'RAW-POLERA-001',
    'price' => 19990,
    'stock' => 24,
    'category' => $poleras,
    'featured' => true,
    'short' => 'Polera esencial de algodon para uso diario.',
    'description' => 'Corte urbano, tela suave y calce regular. Ideal para combinar con jeans, cargo o capas superiores.',
]);

raw_setup_product([
    'name' => 'Poleron Drop 01',
    'slug' => 'poleron-drop-01',
    'sku' => 'RAW-POLERON-001',
    'price' => 39990,
    'stock' => 12,
    'category' => $polerones,
    'featured' => true,
    'short' => 'Poleron pesado para colecciones limitadas.',
    'description' => 'Prenda principal del primer drop. Interior suave, capucha amplia y terminaciones resistentes.',
]);

raw_setup_product([
    'name' => 'Jockey Raw Logo',
    'slug' => 'jockey-raw-logo',
    'sku' => 'RAW-JOCKEY-001',
    'price' => 14990,
    'stock' => 18,
    'category' => $accesorios,
    'featured' => true,
    'short' => 'Jockey ajustable con logo frontal.',
    'description' => 'Accesorio simple para completar el look de la marca. Ajuste trasero y bordado frontal.',
]);

flush_rewrite_rules();

echo "Tienda configurada correctamente.\n";
