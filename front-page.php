<?php
get_header();
?>

<main id="main-content" class="home-page">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

            <div class="hero-image">
                <?php
                if (has_post_thumbnail()) {
                    the_post_thumbnail('full');
                }
                ?>

                <section class="hero">
                    <?php the_content(); ?>
                </section>
            </div>

        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php
get_footer();
