<?php get_header(); ?>

<main id="main-content" class="flowers-page">
    <section class="flower-categories">
        <h1><?php echo esc_html( get_option( 'flower_page_title', 'Våra blommor' ) ); ?></h1>

        <div class="flower-category">
            <div class="featured-flowers">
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
                                aria-label="Visa detaljer om: <?php echo esc_attr( get_the_title() ); ?>">Visa detaljer &gt;</a>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>

        <?php
        // Get all non-empty flower categories.
        $categories = get_terms(
            array(
                'taxonomy'  => 'flower_category',
                'hide_empty' => true,
            )
        );

        if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) :
            foreach ( $categories as $category ) :
                ?>
                <div class="flower-category">
                    <div class="featured-flowers">
                        <h2><?php echo esc_html( $category->name ); ?></h2>

                        <?php
                        // Get three flowers from the current category.
                        $category_flowers = new WP_Query(
                            array(
                                'post_type'      => 'flower',
                                'posts_per_page' => 3,
                                'tax_query'      => array(
                                    array(
                                        'taxonomy' => 'flower_category',
                                        'field'    => 'term_id',
                                        'terms'    => $category->term_id,
                                    ),
                                ),
                            )
                        );

                        if ( $category_flowers->have_posts() ) :
                            while ( $category_flowers->have_posts() ) :
                                $category_flowers->the_post();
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

                        <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="view-all">
                            Visa alla produkter i <?php echo esc_html( $category->name ); ?> &gt;
                        </a>
                    </div>
                </div>
                <?php
            endforeach;
        endif;
        ?>

    </section>
</main>

<?php get_footer(); ?>
