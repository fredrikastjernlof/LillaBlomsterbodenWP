<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a href="#main-content" class="skip-link">Hoppa till innehållet</a>

    <header>
        <div class="header-content">
            <div class="brand">

                <?php
                $logo_id = get_theme_mod( 'custom_logo' );

                if ( $logo_id ) {
                    echo wp_get_attachment_image(
                        $logo_id,
                        'full',
                        false,
                        array(
                            'class' => 'brand-logo',
                            'alt'   => '',
                        )
                    );
                }
                ?>

                <div class="brand-name">

                    <?php
                    $site_name = get_bloginfo( 'name' );
                    $name_parts = explode( ' ', $site_name, 2 );
                    ?>

                    <span class="brand-small"><?php echo esc_html( $name_parts[0]) ; ?></span>
                    <span class="brand-large"><?php echo esc_html( $name_parts[1] ?? '' ); ?></span>

                    <p class="brand-slogan">– <?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
                </div>
            </div>

            <input type="checkbox" id="menu-toggle" class="menu-toggle">

            <label for="menu-toggle" class="menu-button">
                <span></span>
                <span></span>
                <span></span>
                <span class="visually-hidden">Öppna eller stäng menyn</span>
            </label>

            <nav class="main-nav" aria-label="Huvudmeny">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                ) );
                ?>
            </nav>
        </div>
    </header>