
<?php get_header(); ?>

<main id="main-content" class="info-page standard-page">
    <section class="info-panel">
        <?php while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>

            <div class="info-box">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </section>
</main>

<?php get_footer(); ?>
