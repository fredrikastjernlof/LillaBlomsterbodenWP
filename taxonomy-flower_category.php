<?php get_header(); ?>

<main id="main-content" class="flowers-page">
    <section class="flower-categories">

        <h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>

        <div class="flower-category">
            <div class="featured-flowers">

                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>

                        <article class="flower-item">
                            <?php the_post_thumbnail( 'full' ); ?>
                            <h2><?php the_title(); ?></h2>
                            <?php the_excerpt(); ?>
                            <a href="<?php echo esc_url( get_permalink() ); ?>"
                                aria-label="Visa detaljer om: <?php echo esc_attr( get_the_title() ); ?>">Visa detaljer &gt;</a>
                        </article>

                    <?php endwhile; ?>

                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'  => 1,
                            'prev_text' => '« Föregående',
                            'next_text' => 'Nästa »',
                        )
                    );
                    ?>

                <?php endif; ?>

            </div>
        </div>

        <a href="<?php echo esc_url( get_post_type_archive_link( 'flower' ) ); ?>" class="view-all">
            &lt; Tillbaka till <?php echo esc_html( get_option( 'flower_page_title', 'Våra blommor' ) ); ?>
        </a>

    </section>
</main>

<?php get_footer(); ?>
