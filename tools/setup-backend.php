<?php
/**
 * Backend setup for WooCommerce store.
 * Configures payment methods, shipping, policies, and SEO.
 *
 * Run inside the WordPress container:
 * php /var/www/html/wp-content/themes/raw-apparel-store/tools/setup-backend.php
 */

require_once dirname(__DIR__, 4) . '/wp-load.php';

// =============================================
// 1. Configure Payment Methods
// =============================================

// Enable COD (Cash on Delivery) - for local pickup/bank transfer
update_option('woocommerce_cod_settings', [
    'enabled' => 'yes',
    'title' => 'Transferencia bancaria',
    'description' => 'Realiza una transferencia bancaria a nuestra cuenta. Recibirás los detalles después de confirmar tu pedido.',
    'instructions' => 'Por favor, realiza una transferencia a nuestra cuenta bancaria. El pedido se procesará una vez que recibamos el pago.',
    'order_status' => 'pending',
]);

// =============================================
// 2. Configure Shipping Zones and Methods
// =============================================

// Get or create shipping zone for Chile
global $wpdb;

// Clear existing zones (optional)
$wpdb->query("DELETE FROM {$wpdb->prefix}woocommerce_shipping_zones");
$wpdb->query("DELETE FROM {$wpdb->prefix}woocommerce_shipping_zone_locations");
$wpdb->query("DELETE FROM {$wpdb->prefix}woocommerce_shipping_zone_methods");

// Create Chile shipping zone
$zone_data = [
    'zone_name' => 'Chile',
    'zone_order' => 0,
];
$zone_id = $wpdb->insert($wpdb->prefix . 'woocommerce_shipping_zones', $zone_data);
$zone_id = $wpdb->insert_id;

// Add Chile country location
$wpdb->insert($wpdb->prefix . 'woocommerce_shipping_zone_locations', [
    'zone_id' => $zone_id,
    'location_code' => 'CL',
    'location_type' => 'country',
]);

// Add flat rate shipping method
$wpdb->insert($wpdb->prefix . 'woocommerce_shipping_zone_methods', [
    'zone_id' => $zone_id,
    'method_id' => 'flat_rate',
    'method_order' => 0,
    'is_enabled' => 1,
]);

$method_id = $wpdb->insert_id;

// Set flat rate cost
update_option('woocommerce_flat_rate_' . $method_id . '_settings', [
    'title' => 'Envío exprés (5-7 días)',
    'tax_status' => 'taxable',
    'cost' => '9990',
    'class_costs' => [],
    'type' => 'class',
]);

// Add free shipping threshold
update_option('woocommerce_free_shipping_settings', [
    'enabled' => 'yes',
    'title' => 'Envío gratis',
    'tax_status' => 'taxable',
    'min_amount' => '100000',
    'requires' => 'min_amount',
    'type' => 'order',
]);

// =============================================
// 3. Configure General Settings
// =============================================

// Store settings
update_option('blogname', 'Raw Vibes');
update_option('blogdescription', 'Ropa urbana, colecciones limitadas y piezas premium para uso diario');
update_option('woocommerce_default_country', 'CL:RM');
update_option('woocommerce_currency', 'CLP');
update_option('woocommerce_currency_pos', 'left');

// Tax settings
update_option('woocommerce_tax_based_on', 'shipping');
update_option('woocommerce_calc_taxes', 'yes');

// =============================================
// 4. Create Policy Pages
// =============================================

function raw_backend_create_page(string $title, string $slug, string $content): int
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

// Privacy Policy
$privacy_content = <<<'POLICY'
<!-- wp:heading -->
<h2>Política de Privacidad</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>En Raw Vibes, protegemos tu privacidad. Esta política describe cómo recopilamos y usamos tu información personal.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Información que recopilamos</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Nombre, correo electrónico y número de teléfono</li><li>Dirección de envío y facturación</li><li>Historial de compras</li><li>Información de navegación del sitio (cookies)</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Cómo usamos tu información</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Procesar pedidos y entregas</li><li>Comunicarnos sobre promociones y nuevas colecciones</li><li>Mejorar la experiencia del usuario</li><li>Cumplir con obligaciones legales</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Seguridad de datos</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Usamos encriptación SSL y medidas de seguridad estándar para proteger tus datos personales.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Contacto</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para consultas sobre privacidad, contáctanos en: info@rawvibes.cl</p>
<!-- /wp:paragraph -->
POLICY;

raw_backend_create_page('Política de Privacidad', 'politica-privacidad', $privacy_content);

// Terms and Conditions
$terms_content = <<<'TERMS'
<!-- wp:heading -->
<h2>Términos y Condiciones</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Al realizar una compra en Raw Vibes, aceptas los siguientes términos y condiciones.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>1. Compras y Pagos</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Los precios están en pesos chilenos (CLP)</li><li>Aceptamos transferencia bancaria y métodos de pago en línea</li><li>Los pedidos se procesan dentro de 24 horas hábiles</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>2. Envíos</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Envío exprés a Chile: 5-7 días hábiles</li><li>Costo: $9.990 (gratis en compras mayores a $100.000)</li><li>Seguimiento disponible en todos los pedidos</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>3. Cambios y Devoluciones</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tienes 30 días para devolver productos en perfecto estado, con etiqueta original. No se aceptan cambios por color o talla después de 7 días.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>4. Garantía</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Todos los productos tienen garantía de fabricación por defectos durante 6 meses desde la compra.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>5. Responsabilidad</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Raw Vibes no se responsabiliza por daños causados durante el envío más allá de nuestro control. Recomendamos asegurar compras de alto valor.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>6. Contacto</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para consultas sobre estos términos: info@rawvibes.cl</p>
<!-- /wp:paragraph -->
TERMS;

raw_backend_create_page('Términos y Condiciones', 'terminos-condiciones', $terms_content);

// Returns and Exchanges
$returns_content = <<<'RETURNS'
<!-- wp:heading -->
<h2>Cambios y Devoluciones</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3>Proceso de Devolución</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Plazo: 30 días desde la recepción</li><li>Producto debe estar sin usar, con etiqueta y empaque original</li><li>Contacta a: devoluciones@rawvibes.cl con número de pedido</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Cambio de Talla o Color</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Disponible dentro de 7 días de compra</li><li>Sin costo adicional si el cambio es por error nuestro</li><li>El cliente cubre envío de retorno si es por preferencia personal</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Reembolsos</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Los reembolsos se procesan dentro de 5-7 días hábiles después de verificar el producto retornado.</p>
<!-- /wp:paragraph -->
RETURNS;

raw_backend_create_page('Cambios y Devoluciones', 'cambios-devoluciones', $returns_content);

// About Us
$about_content = <<<'ABOUT'
<!-- wp:heading -->
<h2>Sobre Raw Vibes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Raw Vibes es una marca de moda urbana chilena enfocada en diseño limpio, materiales premium y colecciones limitadas.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Nuestra Misión</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Crear prendas auténticas que reflejen la identidad urbana con actitud y calidad. Cada pieza es pensada para personas que buscan más que ropa: buscan un estilo de vida.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3>Colecciones</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li><strong>Poleras:</strong> Diseño urbano con materiales naturales y tinciones artesanales</li><li><strong>Polerones:</strong> Piezas principales para colecciones limitadas, con acabados premium</li><li><strong>Accesorios:</strong> Complementos exclusivos para completar tu look</li></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3>Contacto</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Email:</strong> info@rawvibes.cl<br><strong>Instagram:</strong> @rawvibe.cl<br><strong>Ubicación:</strong> Santiago, Chile</p>
<!-- /wp:paragraph -->
ABOUT;

raw_backend_create_page('Acerca de Nosotros', 'acerca-de', $about_content);

// =============================================
// 5. Configure SEO Meta Tags (Basic)
// =============================================

// Homepage meta
update_option('woo_homepage_title', 'Raw Vibes - Moda Urbana Premium Chilena');
update_option('woo_homepage_description', 'Ropa urbana, colecciones limitadas y piezas premium para uso diario. Envío exprés en Chile.');

// =============================================
// 6. Configure WooCommerce General Settings
// =============================================

// Product catalog
update_option('woocommerce_shop_page_display', '');
update_option('woocommerce_category_archive_display', '');
update_option('woocommerce_default_catalog_orderby', 'menu_order');

// Checkout settings
update_option('woocommerce_enable_guest_checkout', 'yes');
update_option('woocommerce_enable_checkout_login_reminder', 'no');

// Account settings
update_option('woocommerce_enable_myaccount_registration', 'yes');
update_option('woocommerce_myaccount_page_exists', 'yes');

echo "✅ Backend configurado correctamente.\n";
echo "✅ Métodos de pago: Transferencia bancaria\n";
echo "✅ Envíos: Exprés Chile ($9.990, gratis >$100k)\n";
echo "✅ Páginas de políticas creadas\n";
echo "✅ Configuración SEO básica realizada\n";
