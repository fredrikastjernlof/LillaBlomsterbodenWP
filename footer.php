<footer>
    <nav class="footer-nav" aria-label="Sidfotsmeny">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'footer',
            'container'      => false,
            'fallback_cb'    => false,
        ));
        ?>
    </nav>
    <p>&copy; Fredrika Stjernlöf 2026.</p>
</footer>

<?php wp_footer(); ?>
</body>

</html>