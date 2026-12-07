
<?php

function lillablomsterboden_register_post_types() {
    register_post_type('blomma', array(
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
