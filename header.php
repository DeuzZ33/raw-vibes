<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header header">
    <div class="container header__container header-inner">

        <a class="brand logo" href="<?php echo esc_url(home_url('/')); ?>">
            <?php
            if (function_exists('the_custom_logo') && has_custom_logo()) {
                the_custom_logo();
            } else {
                echo '<span class="site-title">' . esc_html(get_bloginfo('name')) . '</span>';
            }
            ?>
        </a>

        <nav class="primary-nav nav-menu" id="primary-menu" aria-label="Menu principal">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'fallback_cb' => false,
                    'menu_class' => 'nav-list',
                ]);
            } else {
                // Fallback simple menu
                echo '<ul class="nav-list"><li><a href="' . esc_url(home_url('/')) . '">Inicio</a></li></ul>';
            }
            ?>
        </nav>

        <div class="header__actions">
            <a class="cart-link cart-icon" href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>">
                <span aria-hidden="true">🛒</span>
                <span class="cart-count" aria-live="polite"><?php echo esc_html((string) raw_apparel_cart_count()); ?></span>
            </a>

            <button class="nav-toggle mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">☰</button>
        </div>

    </div>
</header>

