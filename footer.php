
<footer>
    <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
        <div class="footer-widgets">
            <?php dynamic_sidebar( 'footer-widgets' ); ?>
        </div>
    <?php endif; ?>

    <nav class="footer-nav" aria-label="Sidfotsmeny">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
            )
        );
        ?>
    </nav>

    <p>&copy; Fredrika Stjernlöf <?php echo esc_html( wp_date( 'Y' ) ); ?>.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
