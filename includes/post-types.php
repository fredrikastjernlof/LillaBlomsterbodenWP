<?php

// Register custom post types for the theme.
function lillablomsterboden_register_post_types() {
    register_post_type(
        'flower',
        array(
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
        )
    );

    // Register staff members.
    register_post_type(
        'staff',
        array(
            'labels' => array(
                'name'          => 'Personal',
                'singular_name' => 'Medarbetare',
                'add_new_item'  => 'Lägg till ny medarbetare',
                'edit_item'     => 'Redigera medarbetare',
                'all_items'     => 'Alla medarbetare',
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-groups',
            'supports'     => array(
                'title',
                'editor',
                'thumbnail',
            ),
        )
    );
}
add_action( 'init', 'lillablomsterboden_register_post_types' );


// Register custom taxonomy for flower categories.
function lillablomsterboden_register_flower_categories() {
    register_taxonomy(
        'flower_category',
        array( 'flower' ),
        array(
            'labels' => array(
                'name'          => 'Blomkategorier',
                'singular_name' => 'Blomkategori',
            ),
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => array( 'slug' => 'blomkategori' ),
        )
    );
}
add_action( 'init', 'lillablomsterboden_register_flower_categories' );


// Add a category filter to the flower admin list.
function lillablomsterboden_filter_flower_categories( $post_type ) {
    if ( $post_type !== 'flower' ) {
        return;
    }

    $selected = isset( $_GET['flower_category'] )
        ? sanitize_text_field( wp_unslash( $_GET['flower_category'] ) )
        : '';

    wp_dropdown_categories(
        array(
            'taxonomy'        => 'flower_category',
            'name'            => 'flower_category',
            'show_option_all' => 'Alla blomkategorier',
            'selected'        => $selected,
            'value_field'     => 'slug',
            'hierarchical'    => true,
            'hide_empty'      => false,
        )
    );
}
add_action( 'restrict_manage_posts', 'lillablomsterboden_filter_flower_categories' );


// Add a column for featured flowers in the admin list.
function lillablomsterboden_flower_columns( $columns ) {
    $columns['featured_flower'] = get_option( 'featured_flowers_title', 'Populära val' );

    return $columns;
}
add_filter( 'manage_flower_posts_columns', 'lillablomsterboden_flower_columns' );


// Display whether a flower is featured.
function lillablomsterboden_flower_column_content( $column, $post_id ) {
    if ( $column === 'featured_flower' ) {
        $featured = get_post_meta( $post_id, 'featured_flower', true );

        echo $featured ? '✓' : '–';
    }
}
add_action( 'manage_flower_posts_custom_column', 'lillablomsterboden_flower_column_content', 10, 2 );
