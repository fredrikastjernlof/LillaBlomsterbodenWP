<?php get_header(); ?>

<main id="main-content" class="news-page">
    <section class="news-list">
        <h1><?php echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ); ?></h1>

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="news-item">

                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large' ); ?>
                    <?php endif; ?>

                    <h2><?php the_title(); ?></h2>

                    <p><?php echo esc_html( get_the_excerpt() ); ?></p>

                    <a href="<?php echo esc_url( get_permalink() ); ?>"
                        aria-label="Läs hela nyheten: <?php echo esc_attr( get_the_title() ); ?>">
                        Läs hela nyheten &gt;
                    </a>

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

        <?php else : ?>
            <p>Det finns inga nyheter att visa ännu.</p>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
