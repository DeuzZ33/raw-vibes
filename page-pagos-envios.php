<?php
/**
 * Template Name: Pagos y Envíos (Static)
 * Serves the exported Next.js static page copied into `assets/checkout-build`.
 */

if (!defined('ABSPATH')) {
    exit;
}

$static_path = get_template_directory() . '/assets/checkout-build/pagos-envios.html';
if (file_exists($static_path)) {
    $html = file_get_contents($static_path);
    $asset_base = get_template_directory_uri() . '/assets/checkout-build';
    $html = str_replace(
        ['href="./_next', 'src="./_next', "href='./_next", "src='./_next", 'href="/_next', 'src="/_next', "href='/_next", "src='/_next"],
        ['href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next', 'href="' . $asset_base . '/_next', 'src="' . $asset_base . '/_next', "href='" . $asset_base . '/_next', "src='" . $asset_base . '/_next'],
        $html
    );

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

get_header();
?>
<main style="padding:40px;color:#fff;background:#0A0A0A;">
    <h1>La página de Pagos y Envíos aún no está desplegada.</h1>
    <p>Contacta al equipo de desarrollo.</p>
</main>
<?php
get_footer();
