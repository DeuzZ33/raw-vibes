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
                'fallback_cb' => 'raw_apparel_menu_fallback',
                'menu_class' => 'footer-list',
            ]);
            ?>
        </nav>
        <div class="footer-social">
            <p>Síguenos en Instagram</p>
            <div class="social-links">
                <a class="social-link" href="https://www.instagram.com/rawvibe.cl/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <span class="social-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3" y="3" width="18" height="18" rx="6" ry="6" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1.5" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    Instagram
                </a>
            </div>
            <p>Cambios y devoluciones según política de tienda.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

