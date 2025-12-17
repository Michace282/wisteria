<footer class="site-footer">
    <div class="container site-footer__inner">
        <div class="site-footer__branding">&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></div>
        <nav class="site-footer__nav" aria-label="<?php esc_attr_e('Footer Menu', 'wisteria'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
                'menu_class'     => 'menu menu--footer',
            ]);
            ?>
        </nav>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
