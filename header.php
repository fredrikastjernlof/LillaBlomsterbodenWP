
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a href="#main-content" class="skip-link">Hoppa till innehållet</a>

    <header>
        <div class="header-content">
            <div class="brand">
                <img src="<?=  esc_url(get_theme_file_uri('assets/images/logo.svg')); ?>"
                    alt="" class="brand-logo">

                <div class="brand-name">
                    <span class="brand-small">Lilla</span>
                    <span class="brand-large">Blomsterboden</span>
                    <p class="brand-slogan">– Blomsterglädje i Malmköping, hjärtat av Sörmland.</p>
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
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>
        </div>
    </header>
