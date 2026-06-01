<?php
get_header();

$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/tienda/');
?>

<main class="site-main">
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Nueva coleccion</p>
                <h1>Ropa para moverte con identidad propia.</h1>
                <p>Poleras, polerones y prendas esenciales con drops limitados, tallaje claro y compra simple.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?php echo esc_url($shop_url); ?>">Comprar ahora</a>
                    <a class="button button-secondary" href="#colecciones">Ver colecciones</a>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
                <div class="look-card">
                    <span>DROP 01</span>
                    <strong>RAW STREET</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="colecciones">
        <div class="container section-heading">
            <p class="eyebrow">Categorias</p>
            <h2>Compra por estilo</h2>
        </div>
        <div class="container category-grid">
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>">Poleras</a>
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>">Polerones</a>
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>">Accesorios</a>
        </div>
    </section>

    <?php if (class_exists('WooCommerce')) : ?>
        <section class="section featured-products">
            <div class="container section-heading">
                <p class="eyebrow">Tienda</p>
                <h2>Productos destacados</h2>
            </div>
            <div class="container">
                <?php echo do_shortcode('[products limit="4" columns="4" visibility="featured"]'); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
get_footer();

