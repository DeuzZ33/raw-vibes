<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main shop-archive">
    <div class="container product-wrap">
        <?php if (have_posts()) : ?>
            <div class="woocommerce-products-header">
                <h1 class="woocommerce-products-header__title"><?php woocommerce_page_title(); ?></h1>
            </div>
            <?php woocommerce_content(); ?>
        <?php else : ?>
            <p>No se encontraron productos en esta categoría.</p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
