
<?php get_header(); ?>

<main id="main-content" class="info-page standard-page">
    <section class="info-panel">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article>
                    <h2>
                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Inget innehåll hittades.</p>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
