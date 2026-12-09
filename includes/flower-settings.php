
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
add_action( 'admin_menu', 'lillablomsterboden_register_flower_settings' );


// Display the settings page.
function lillablomsterboden_render_flower_settings() {
    ?>
    <div class="wrap">
        <h1>Blomsidans innehåll</h1>

        <form method="post" action="options.php">
            <?php settings_fields( 'flower_settings' ); ?>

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
                            value="<?php echo esc_attr( get_option( 'flower_page_title', 'Våra blommor' ) ); ?>"
                            class="regular-text">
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
                            value="<?php echo esc_attr( get_option( 'featured_flowers_title', 'Populära val' ) ); ?>"
                            class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="flower_notice">Information på blomdetaljsidor</label>
                    </th>
                    <td>
                        <textarea
                            id="flower_notice"
                            name="flower_notice"
                            rows="4"
                            class="large-text"><?php echo esc_textarea( get_option( 'flower_notice', 'Våra blommor och arrangemang kan anpassas efter dina önskemål för att skapa något personligt och unikt. Priserna är vägledande och kan variera beroende på säsong, blomval och omfattning. Kontakta oss gärna för mer information.' ) ); ?></textarea>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Visa informationstext</th>
                    <td>
                        <label>
                            <input type="hidden" name="show_flower_notice" value="0">
                            <input
                                type="checkbox"
                                name="show_flower_notice"
                                value="1"
                                <?php checked( get_option( 'show_flower_notice', 1 ), 1 ); ?>>
                            Visa texten på blommornas detaljsidor
                        </label>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Spara ändringar' ); ?>
        </form>
    </div>
    <?php
}


// Register settings for the flower archive headings and notice.
function lillablomsterboden_register_flower_options() {
    register_setting(
        'flower_settings',
        'flower_page_title',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'Våra blommor',
        )
    );

    register_setting(
        'flower_settings',
        'featured_flowers_title',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'Populära val',
        )
    );

    register_setting(
        'flower_settings',
        'flower_notice',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
            'default'           => 'Våra blommor och arrangemang kan anpassas efter dina önskemål för att skapa något personligt och unikt. Priserna är vägledande och kan variera beroende på säsong, blomval och omfattning. Kontakta oss gärna för mer information.',
        )
    );

    register_setting(
        'flower_settings',
        'show_flower_notice',
        array(
            'type'              => 'boolean',
            'sanitize_callback' => 'absint',
            'default'           => 1,
        )
    );
}
add_action( 'admin_init', 'lillablomsterboden_register_flower_options' );
