<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <strong><?php bloginfo('name'); ?></strong>
            <p>Ropa urbana, colecciones limitadas y piezas para uso diario.</p>
        </div>
        <nav>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'fallback_cb' => false,
                'menu_class' => 'footer-list',
            ]);
            ?>
        </nav>
        <div>
            <p>Instagram / TikTok / WhatsApp</p>
            <p>Cambios y devoluciones segun politica de tienda.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

