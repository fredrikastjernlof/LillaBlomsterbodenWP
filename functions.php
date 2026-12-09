
<?php

function lillablomsterboden_setup() {
    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Activate support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register navigation menus.
    register_nav_menus(
        array(
            'primary' => 'Huvudmeny',
            'footer'  => 'Sidfotsmeny',
        )
    );

    // Add support for custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
}

// Register theme features after WordPress has initialized the theme.
add_action( 'after_setup_theme', 'lillablomsterboden_setup' );


function lillablomsterboden_enqueue_styles() {
    // Load Google Fonts.
    wp_enqueue_style(
        'lillablomsterboden-fonts',
        'https://fonts.googleapis.com/css2?family=Ingrid+Darling&family=Inria+Serif:wght@400;700&display=swap',
        array(),
        null
    );

    // Load the main stylesheet.
    wp_enqueue_style(
        'lillablomsterboden-style',
        get_theme_file_uri( 'assets/css/styles.css' ),
        array( 'lillablomsterboden-fonts' ),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'lillablomsterboden_enqueue_styles' );


// Load navigation JavaScript on flower and news detail pages.
function lillablomsterboden_enqueue_scripts() {
    if ( is_singular( array( 'flower', 'post' ) ) ) {
        wp_enqueue_script(
            'lillablomsterboden-navigation',
            get_theme_file_uri( 'assets/js/navigation.js' ),
            array(),
            wp_get_theme()->get( 'Version' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'lillablomsterboden_enqueue_scripts' );


// Show 9 flowers per page in flower category archives.
function lillablomsterboden_flower_posts_per_page( $query ) {
    if (
        ! is_admin() &&
        $query->is_main_query() &&
        ( $query->is_post_type_archive( 'flower' ) || $query->is_tax( 'flower_category' ) )
    ) {
        $query->set( 'posts_per_page', 9 );
    }
}
add_action( 'pre_get_posts', 'lillablomsterboden_flower_posts_per_page' );


// Register custom post types and settings.
require_once get_theme_file_path( 'includes/post-types.php' );
require_once get_theme_file_path( 'includes/flower-settings.php' );


// Register widget area in the footer.
function lillablomsterboden_widgets_init() {
    register_sidebar(
        array(
            'name'          => 'Sidfot',
            'id'            => 'footer-widgets',
            'description'   => 'Widgetar som visas i sidfoten.',
            'before_widget' => '<div class="footer-widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action( 'widgets_init', 'lillablomsterboden_widgets_init' );
