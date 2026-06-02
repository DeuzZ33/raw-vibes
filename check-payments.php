<?php
/**
 * Payment Gateways Configuration Guide
 * Place this file in WordPress root as check-payments.php
 * Access via: http://localhost:8080/check-payments.php
 */

// Load WordPress
define('WP_USE_THEMES', false);
require('./wp-load.php');

// Check WooCommerce
if (!function_exists('WC')) {
    die('WooCommerce not active');
}

echo "=== WooCommerce Payment Gateways ===\n\n";

// Get all payment gateways
$gateways = WC()->payment_gateways()->payment_gateways();

if (empty($gateways)) {
    echo "No payment gateways configured yet.\n";
} else {
    foreach ($gateways as $gateway) {
        echo "✓ {$gateway->title}\n";
        echo "  ID: {$gateway->id}\n";
        echo "  Enabled: " . ($gateway->is_available() ? 'Yes' : 'No') . "\n";
        if (!empty($gateway->description)) {
            echo "  Description: {$gateway->description}\n";
        }
        echo "\n";
    }
}

echo "\n=== To Add Payment Methods ===\n";
echo "1. Go to: WooCommerce > Settings > Payments\n";
echo "2. Look for available payment methods\n";
echo "3. Enable and configure:\n";
echo "   - Bank Transfer (Transferencia Bancaria) - Already enabled\n";
echo "   - OnePay - Install plugin: woocommerce-onepay-gateway\n";
echo "   - PayPal - Install plugin: woocommerce-paypal-payments\n\n";

// List available payment options that should be installed
echo "=== Recommended Payment Plugins to Install ===\n\n";
echo "1. WooCommerce OnePay Gateway\n";
echo "   - Search: 'onepay woocommerce'\n";
echo "   - URL: https://wordpress.org/plugins/\n";
echo "   - Activation: WooCommerce > Settings > Payments > OnePay\n\n";

echo "2. PayPal Payments (Official)\n";
echo "   - Search: 'paypal payments woocommerce'\n";
echo "   - URL: https://wordpress.org/plugins/woocommerce-paypal-payments/\n";
echo "   - Activation: WooCommerce > Settings > Payments > PayPal\n\n";

echo "✅ Configuration complete!\n";
?>
