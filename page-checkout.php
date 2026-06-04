<?php
/**
 * Template Name: Checkout Pages (Static)
 * Serves exported Next.js static checkout pages:
 * - /pagos-envios → pagos-envios.html
 * - /confirmacion-pago → confirmacion-pago.html
 * - /orden-confirmada → orden-confirmada.html
 * 
 * Located in `assets/checkout-build/`.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('raw_apparel_get_checkout_route')) {
    require_once get_template_directory() . '/functions.php';
}

$checkout_route = raw_apparel_get_checkout_route();
if (!$checkout_route) {
    get_header();
    ?>
    <main style="padding:40px;color:#fff;background:#0A0A0A;">
        <h1>Página de checkout no encontrada.</h1>
    </main>
    <?php
    get_footer();
    exit;
}

$static_path = get_template_directory() . '/assets/checkout-build/' . $checkout_route . '.html';

if (file_exists($static_path)) {
    $html = file_get_contents($static_path);
    
    // Rewrite relative _next asset paths to absolute URLs
    $asset_base = get_template_directory_uri() . '/assets/checkout-build';
    $html = str_replace(
        ['href="./_next', 'src="./_next', "href='./_next", "src='./_next", 'href="/_next', 'src="/_next', "href='/_next", "src='/_next"],
        ['href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next', 'href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next'],
        $html
    );

    // Inject window.rawVibes with AJAX URL and cart data
    if (!function_exists('raw_apparel_get_cart_data')) {
        require_once get_template_directory() . '/functions.php';
    }

    $cart_data = raw_apparel_get_cart_data();
    $ajax_url = admin_url('admin-ajax.php');
    $injection = '<script>window.rawVibes = window.rawVibes || {}; window.rawVibes.ajaxUrl = ' . wp_json_encode($ajax_url) . '; window.rawVibes.cart = ' . wp_json_encode($cart_data) . ';</script>';

    if (strpos($html, '</head>') !== false) {
        $html = str_replace('</head>', $injection . '</head>', $html);
    } else {
        $html = $injection . $html;
    }

    echo $html;
    exit;
}

// Fallback if static file not found
get_header();
?>
<main style="padding:40px;color:#fff;background:#0A0A0A;">
    <h1>El archivo estático aún no está desplegado.</h1>
    <p>Contacta al equipo de desarrollo.</p>
    <p style="margin-top:20px;font-size:12px;color:#999;">
        Ruta: <code><?php echo esc_html($checkout_route); ?>.html</code>
    </p>
</main>
<?php
get_footer();
