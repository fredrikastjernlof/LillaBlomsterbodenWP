<?php get_header(); ?>

<main id="main-content" class="home-page">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>

            <div class="hero-image">
                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'full' );
                }
                ?>

                <section class="hero">
                    <?php the_content(); ?>
                </section>

                <section class="featured-flowers">
                    <h2><?php echo esc_html( get_option( 'featured_flowers_title', 'Populära val' ) ); ?></h2>

                    <?php
                    // Get three featured flowers.
                    $flowers = new WP_Query(
                        array(
                            'post_type'      => 'flower',
                            'posts_per_page' => 3,
                            'meta_query'     => array(
                                array(
                                    'key'     => 'featured_flower',
                                    'value'   => '1',
                                    'compare' => '=',
                                ),
                            ),
                        )
                    );

                    if ( $flowers->have_posts() ) :
                        while ( $flowers->have_posts() ) :
                            $flowers->the_post();
                            ?>
                            <article class="flower-item">
                                <?php the_post_thumbnail( 'full' ); ?>
                                <h3><?php the_title(); ?></h3>
                                <?php the_excerpt(); ?>
                                <a href="<?php echo esc_url( get_permalink() ); ?>"
                                    aria-label="Visa detaljer om: <?php echo esc_attr( get_the_title() ); ?>">
                                    Visa detaljer &gt;
                                </a>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>

                    <a href="<?php echo esc_url( get_post_type_archive_link( 'flower' ) ); ?>" class="view-all">
                        Visa alla våra blommor &gt;
                    </a>
                </section>
            </div>

            <section class="news-list">
                <h2><?php echo esc_html( get_field( 'latest_news_title' ) ); ?></h2>

                <?php
                // Get the two latest news posts.
                $news = new WP_Query(
                    array(
                        'post_type'      => 'post',
                        'posts_per_page' => 2,
                    )
                );

                if ( $news->have_posts() ) :
                    while ( $news->have_posts() ) :
                        $news->the_post();
                        ?>
                        <article class="news-item">
                            <?php the_post_thumbnail( 'full' ); ?>
                            <h3><?php the_title(); ?></h3>
                            <?php the_excerpt(); ?>
                            <a href="<?php echo esc_url( get_permalink() ); ?>"
                                aria-label="Läs hela nyheten: <?php echo esc_attr( get_the_title() ); ?>">
                                Läs hela nyheten &gt;
                            </a>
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

<?php get_footer(); ?>
