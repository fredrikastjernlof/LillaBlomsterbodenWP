<?php get_header(); ?>

<main id="main-content" class="info-page single-news-page">
    <div class="info-panel">

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>

                <article class="news-detail">
                    <?php the_post_thumbnail( 'full' ); ?>

                    <div class="news-info">
                        <h1><?php the_title(); ?></h1>

                        <?php the_content(); ?>

                        <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="view-all back-link">
                            &lt; Tillbaka
                        </a>
                    </div>
                </article>

            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
