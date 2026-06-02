<?php
/**
 * The header for our theme
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
    <div class="header__container">
        
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
            <span class="logo-mark" aria-hidden="true">
                <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                    <path d="M7 43 L13 22 L22 38 L30 12 L38 38 L47 22 L53 43 L57 51 L7 51 Z" />
                </svg>
            </span>
            <span class="logo-text">RAW VIBES</span>
        </a>

        <nav class="nav-menu" id="primary-menu">
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => '',
                    'fallback_cb'    => 'raw_apparel_menu_fallback'
                ) );
            ?>
        </nav>

        <div class="header__actions">
            <a href="<?php echo esc_url( function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/') ); ?>" class="cart-icon">
                🛒
                <span class="cart-count"><?php echo esc_html( raw_apparel_cart_count() ); ?></span>
            </a>
            <button class="mobile-menu-toggle" aria-label="Menú">☰</button>
        </div>
    </div>
</header>
