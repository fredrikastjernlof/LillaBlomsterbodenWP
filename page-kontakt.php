<?php get_header(); ?>

<main id="main-content" class="info-page contact-page">
    <div class="info-panel">

        <?php while ( have_posts() ) : the_post(); ?>
            <section class="intro-panel">
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </section>
        <?php endwhile; ?>

        <section class="contact-panel">

            <div class="contact-details">
                <h2><?php echo esc_html( get_field( 'contact_details_title' ) ?: 'Välkommen till butiken' ); ?></h2>

                <?php
                // Display contact information from ACF.
                $contact_text = get_field( 'contact_details_text' );

                if ( $contact_text ) {
                    echo wp_kses_post( $contact_text );
                }
                ?>
            </div>

            <div class="contact-form">
                <h2><?php echo esc_html( get_field( 'contact_form_title' ) ?: 'Skicka ett meddelande' ); ?></h2>

                <?php
                // Display the contact form using WPForms.
                echo do_shortcode( '[wpforms id="103" title="false"]' );
                ?>
            </div>

        </section>

    </div>
</main>

<?php get_footer(); ?>
