
<?php

// Register custom post types for the theme.
function lillablomsterboden_register_post_types() {
    register_post_type('flower', array(
        'labels' => array(
            'name'          => 'Blommor',
            'singular_name' => 'Blomma',
            'add_new_item'  => 'Lägg till ny blomma',
            'edit_item'     => 'Redigera blomma',
            'all_items'     => 'Alla blommor',
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-palmtree',
        'supports'     => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ),
        'rewrite' => array(
            'slug' => 'blommor',
        ),
    ));
}
add_action('init', 'lillablomsterboden_register_post_types');

// Register custom taxonomy for flower categories
function lillablomsterboden_register_flower_categories() {
    register_taxonomy('flower_category', array('flower'), array(
        'labels' => array(
            'name'          => 'Blomkategorier',
            'singular_name' => 'Blomkategori',
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'blomkategori'),
    ));
}
add_action('init', 'lillablomsterboden_register_flower_categories');
