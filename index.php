<?php
get_header();
?>

<main class="site-main">
    <div class="container page-content">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>No hay contenido disponible.</p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();

