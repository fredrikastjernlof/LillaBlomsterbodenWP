<?php

// Register a settings page for the flower archive.
function lillablomsterboden_register_flower_settings() {
    add_submenu_page(
        'edit.php?post_type=flower',
        'Blomsidans innehåll',
        'Blomsidans innehåll',
        'edit_pages',
        'flower-settings',
        'lillablomsterboden_render_flower_settings'
    );
}
add_action('admin_menu', 'lillablomsterboden_register_flower_settings');

// Display the settings page.

function lillablomsterboden_render_flower_settings() {
    ?>
    <div class="wrap">
        <h1>Blomsidans innehåll</h1>

        <form method="post" action="options.php">
            <?php settings_fields('flower_settings'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="flower_page_title">Sidrubrik</label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="flower_page_title"
                            name="flower_page_title"
                            value="<?= esc_attr(get_option('flower_page_title', 'Våra blommor')); ?>"
                            class="regular-text"
                        >
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="featured_flowers_title">Rubrik för utvalda blommor</label>
                    </th>
                    <td>
                        <input
                            type="text"
                            id="featured_flowers_title"
                            name="featured_flowers_title"
                            value="<?= esc_attr(get_option('featured_flowers_title', 'Populära val')); ?>"
                            class="regular-text"
                        >
                    </td>
                </tr>
            </table>

            <?php submit_button('Spara ändringar'); ?>
        </form>
    </div>
    <?php
}

// Register settings for the flower archive headings.
function lillablomsterboden_register_flower_options() {
    register_setting('flower_settings', 'flower_page_title', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => 'Våra blommor',
    ));

    register_setting('flower_settings', 'featured_flowers_title', array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => 'Populära val',
    ));
}
add_action('admin_init', 'lillablomsterboden_register_flower_options');