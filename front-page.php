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

            <section class="featured-flowers">
                <h2><?= esc_html(get_field('featured_flowers_title')); ?></h2>

                <?php
                $flowers = new WP_Query(array(
                    'post_type'      => 'blomma',
                    'posts_per_page' => 1,
                ));

                if ($flowers->have_posts()) :
                    while ($flowers->have_posts()) :
                        $flowers->the_post();
                ?>
                        <article class="flower-card">
                            <?php the_post_thumbnail('full'); ?>
                            <h3><?php the_title(); ?></h3>
                            <?php the_excerpt(); ?>
                        </article>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </section>


        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php
get_footer();
