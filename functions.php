
<?php

function lillablomsterboden_setup()
{
    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Activate support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Register navigation menus.
    register_nav_menus(array(
        'primary' => 'Huvudmeny',
        'footer'  => 'Sidfotsmeny',
    ));

    // Add support for custom logo.
    add_theme_support('custom-logo', array(
        'flex-width'  => true,
        'flex-height' => true,
    ));
}
// Enqueue styles and scripts.
add_action('after_setup_theme', 'lillablomsterboden_setup');


function lillablomsterboden_enqueue_styles()
{
    // Load Google Fonts.
    wp_enqueue_style(
        'lillablomsterboden-fonts',
        'https://fonts.googleapis.com/css2?family=Ingrid+Darling&family=Inria+Serif&display=swap',
        array(),
        null
    );

    // Load the main stylesheet.
    wp_enqueue_style(
        'lillablomsterboden-style',
        get_theme_file_uri('assets/css/styles.css'),
        array('lillablomsterboden-fonts'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'lillablomsterboden_enqueue_styles');


// Load navigation JavaScript on flower and news detail pages.
function lillablomsterboden_enqueue_scripts()
{
    if (is_singular(array('flower', 'post'))) {
        wp_enqueue_script(
            'lillablomsterboden-navigation',
            get_theme_file_uri('assets/js/navigation.js'),
            array(),
            wp_get_theme()->get('Version'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'lillablomsterboden_enqueue_scripts');


// Register custom post types and settings.
require_once get_theme_file_path('includes/post-types.php');
require_once get_theme_file_path('includes/flower-settings.php');
