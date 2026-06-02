from pathlib import Path
root = Path(r'c:/Users/Tomgt/OneDrive/Documentos/web de ventas raw')

front_content = '''<?php
get_header();

$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/tienda/');
?>

<main class="site-main">
    <section class="hero">
        <div class="hero-grid container">
            <div class="hero-copy">
                <p class="eyebrow">Nueva colección</p>
                <h1>Diseño urbano con actitud, en negro, rojo y plata.</h1>
                <p class="hero__description">Raw Vibes trae lanzamientos exclusivos con formas limpias, materiales premium y drops limitados. Compra ya con envío exprés en Chile.</p>
                <div class="hero-actions">
                    <a class="btn button-primary" href="<?php echo esc_url($shop_url); ?>">Ver colección</a>
                    <a class="btn button-secondary" href="#colecciones">Explorar</a>
                </div>
                <div class="hero-meta">
                    <span>Material premium</span>
                    <span>Edición limitada</span>
                    <span>Stock reducido</span>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">
                <div class="hero-panel">
                    <span>DROP 01</span>
                    <h2>RAW STREET</h2>
                    <p>Polera, polerón y accesorios con identidad propia y estilo callejero.</p>
                    <div class="hero-panel-footer">
                        <span>Envío exprés</span>
                        <span>Solo stock exclusivo</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="colecciones">
        <div class="container section-heading">
            <p class="eyebrow">Colecciones</p>
            <h2>Explora por categoría</h2>
        </div>
        <div class="container category-grid">
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>?product_cat=poleras">Poleras</a>
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>?product_cat=polerones">Polerones</a>
            <a class="category-tile" href="<?php echo esc_url($shop_url); ?>?product_cat=accesorios">Accesorios</a>
        </div>
    </section>

    <?php if (class_exists('WooCommerce')) : ?>
        <section class="section featured-products">
            <div class="container section-heading">
                <p class="eyebrow">Tienda</p>
                <h2>Productos destacados</h2>
            </div>
            <div class="container featured-grid">
                <?php echo do_shortcode('[products limit="4" columns="4" visibility="featured"]'); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php
get_footer();
'''

(front := root / 'front-page.php').write_text(front_content, encoding='utf-8')
print('front-page rewritten')

hero = root / 'assets/scss/layout/_hero.scss'
text = hero.read_text(encoding='utf-8')
marker = '''.btn {
    display: inline-block;
    padding: 16px 42px;
    background: $accent;
    color: $primary;
    font-weight: 600;
    border-radius: 0;
    transition: $transition;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 1.05rem;
}

.btn:hover {
    background: $secondary;
    color: $primary;
    transform: translateY(-3px);
}

// Responsive Hero
@media (max-width: $bp-tablet) {
    .hero {
        min-height: 550px;
    }
    
    .hero__title {
        font-size: 3.2rem;
    }
    
    .hero__subtitle {
        font-size: 1.1rem;
    }
}
'''
if marker in text:
    hero.write_text(text.replace(marker, ''), encoding='utf-8')
    print('_hero.scss cleaned')
else:
    print('_hero.scss duplicate block not found')
