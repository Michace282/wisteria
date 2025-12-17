<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');

    register_nav_menus(
        [
            'primary' => __('Primary Menu', 'wisteria'),
            'footer'  => __('Footer Menu', 'wisteria'),
        ]
    );
});

add_action('wp_enqueue_scripts', function () {
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'wisteria-google-fonts',
        'https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&family=Montserrat+Alternates:wght@300;400;500;600;700&family=Noto+Serif+Yi&family=Playfair+Display:wght@400;600&display=swap',
        [],
        null
    );

    $main_css = get_template_directory() . '/css/style.css';
    $main_css_ver = file_exists($main_css) ? filemtime($main_css) : $theme_version;

    wp_enqueue_style(
        'wisteria-style',
        get_stylesheet_uri(),
        ['wisteria-google-fonts'],
        $theme_version
    );

    wp_enqueue_style(
        'wisteria-main',
        get_template_directory_uri() . '/css/style.css',
        ['wisteria-style'],
        $main_css_ver
    );

    $main_js = get_template_directory() . '/js/main.js';
    if (file_exists($main_js)) {
        wp_enqueue_script(
            'wisteria-main',
            get_template_directory_uri() . '/js/main.js',
            ['jquery'],
            filemtime($main_js),
            true
        );
    }

    $i18n_js = get_template_directory() . '/js/i18n.js';
    if (file_exists($i18n_js)) {
        wp_enqueue_script(
            'wisteria-i18n',
            get_template_directory_uri() . '/js/i18n.js',
            ['jquery'],
            filemtime($i18n_js),
            true
        );
    }

    $newsletter_js = get_template_directory() . '/js/newsletter.js';
    if ($newsletter_js && file_exists($newsletter_js)) {
        wp_enqueue_script(
            'wisteria-newsletter',
            get_template_directory_uri() . '/js/newsletter.js',
            [],
            filemtime($newsletter_js),
            true
        );

        wp_localize_script(
            'wisteria-newsletter',
            'wisteriaNewsletter',
            [
                'ajaxUrl'  => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('wisteria_newsletter_nonce'),
                'success'  => __('Thank you for subscribing! Check your inbox for updates.', 'wisteria'),
                'invalid'  => __('Please enter a valid email address.', 'wisteria'),
                'error'    => __('Something went wrong. Please try again later.', 'wisteria'),
                'duplicate'=> __('You are already subscribed with this email.', 'wisteria'),
            ]
        );
    }
});

require get_template_directory() . '/inc/acf-fields.php';
require get_template_directory() . '/inc/newsletter.php';
require get_template_directory() . '/inc/template-tags.php';
