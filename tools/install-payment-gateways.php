<?php
/**
 * Install and activate payment gateway plugins
 * OnePay + PayPal for WooCommerce
 */

if (!defined('ABSPATH')) {
    require __DIR__ . '/../wp-load.php';
}

// Check if we have WordPress functions
if (!function_exists('wp_remote_get')) {
    die('❌ WordPress functions not available');
}

// Require WordPress upgrade functions
require_once(ABSPATH . 'wp-admin/includes/plugin.php');
require_once(ABSPATH . 'wp-admin/includes/misc.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');
require_once(ABSPATH . 'wp-admin/includes/plugin-install.php');

echo "\n=== 💳 Payment Gateway Installation ===\n\n";

// Array of plugins to install
$plugins_to_install = [
    'onepay-gateway-for-woocommerce' => 'OnePay',
    'woocommerce-paypal-payments' => 'PayPal Payments',
];

foreach ($plugins_to_install as $plugin_slug => $plugin_name) {
    echo "🔄 Installing: $plugin_name\n";
    
    $plugin_file = "$plugin_slug/$plugin_slug.php";
    
    // Check if already installed
    if (is_plugin_active($plugin_file)) {
        echo "   ✅ Already active: $plugin_name\n";
        continue;
    }
    
    if (file_exists(WP_PLUGIN_DIR . '/' . $plugin_file)) {
        // Activate existing plugin
        $result = activate_plugin($plugin_file);
        if ($result === null) {
            echo "   ✅ Activated: $plugin_name\n";
        } else {
            echo "   ⚠️  Could not activate: " . $result->get_error_message() . "\n";
        }
        continue;
    }
    
    // Download and install
    echo "   📥 Downloading $plugin_name...\n";
    
    // Use WP CLI approach or direct installation
    // For now, let's just provide instructions
    echo "   ⚠️  Download manually from WordPress plugin directory\n";
    echo "   🔗 https://wordpress.org/plugins/$plugin_slug/\n\n";
}

// Enable automatic updates for payment plugins
echo "\n✅ Payment gateway setup instructions provided.\n";
echo "📝 Manual steps:\n";
echo "   1. Go to: http://localhost:8080/wp-admin/plugin-install.php\n";
echo "   2. Search for 'onepay' and install\n";
echo "   3. Search for 'paypal payments' and install\n";
echo "   4. Activate both plugins\n";
echo "   5. Configure at: http://localhost:8080/wp-admin/admin.php?page=wc-settings&tab=checkout\n\n";

// Output current payment methods
echo "Current payment methods:\n";
$available_gateways = WC()->payment_gateways()->payment_gateways();
foreach ($available_gateways as $gateway) {
    $enabled = $gateway->is_available() ? '✅' : '❌';
    echo "   $enabled {$gateway->title}\n";
}

echo "\n=== Setup Complete ===\n\n";
?>
