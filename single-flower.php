
<?php get_header(); ?>

<main id="main-content" class="info-page">
    <section class="info-panel">
        <?php while ( have_posts() ) : the_post(); ?>
            <article class="product-detail">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'full' ); ?>
                <?php endif; ?>

                <div class="product-info">
                    <h1><?php the_title(); ?></h1>

                    <?php the_content(); ?>

                    <?php
                    // Get the flower price from ACF.
                    $price = get_field( 'flower_price' );
                    ?>

                    <div class="flower-order">
                        <p class="flower-price">
                            <?php if ( $price !== '' && $price !== null && $price !== false ) : ?>
                                <?php echo esc_html( $price ); ?> kr
                            <?php else : ?>
                                Pris på förfrågan
                            <?php endif; ?>
                        </p>

                        <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontakt' ) ) ); ?>" class="contact-order">
                            Kontakta oss för beställning &gt;
                        </a>
                    </div>

                    <?php
                    // Display the flower notice if enabled in theme settings.
                    if ( get_option( 'show_flower_notice', 1 ) ) :
                        $notice = get_option(
                            'flower_notice',
                            'Våra blommor och arrangemang kan anpassas efter dina önskemål för att skapa något personligt och unikt. Priserna är vägledande och kan variera beroende på säsong, blomval och omfattning. Kontakta oss gärna för mer information.'
                        );
                        ?>

                        <?php if ( ! empty( $notice ) ) : ?>
                            <p class="flower-notice">
                                <?php echo nl2br( esc_html( $notice ) ); ?>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( get_post_type_archive_link( 'flower' ) ); ?>" class="view-all back-link">
                        &lt; Tillbaka
                    </a>

                </div>
            </article>
        <?php endwhile; ?>
    </section>
</main>

<?php get_footer(); ?>
