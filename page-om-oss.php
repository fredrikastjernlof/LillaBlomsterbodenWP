
<?php get_header(); ?>

<main id="main-content" class="info-page about-page">
    <div class="info-panel">

        <?php while ( have_posts() ) : the_post(); ?>
            <section class="intro-panel">
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </section>
        <?php endwhile; ?>

        <?php
        // Get all staff members in chronological order.
        $staff = new WP_Query(
            array(
                'post_type'      => 'staff',
                'posts_per_page' => -1,
                'orderby'        => 'date',
                'order'          => 'ASC',
            )
        );
        ?>

        <?php if ( $staff->have_posts() ) : ?>
            <section class="team-panel">
                <h2><?php echo esc_html( get_field( 'staff_section_title' ) ?: 'Möt oss som jobbar här' ); ?></h2>

                <div class="team-grid">
                    <?php while ( $staff->have_posts() ) : $staff->the_post(); ?>
                        <article class="team-member">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large' ); ?>
                            <?php endif; ?>

                            <h3><?php the_title(); ?></h3>

                            <?php
                            // Display the staff member's role from ACF.
                            $role = get_field( 'staff_role' );
                            ?>

                            <?php if ( $role ) : ?>
                                <h4><?php echo esc_html( $role ); ?></h4>
                            <?php endif; ?>

                            <?php the_content(); ?>
                        </article>
                    <?php endwhile; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
</main>

<?php get_footer(); ?>
