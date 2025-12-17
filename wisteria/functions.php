<?php
/**
 * Wisteria WordPress theme bootstrap.
 */

if (!defined('ABSPATH')) {
    exit;
}

function wisteria_theme_setup(): void {
    load_theme_textdomain('wisteria', get_template_directory() . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Primary menu', 'wisteria'),
        'footer'  => __('Footer menu', 'wisteria'),
    ]);
}
add_action('after_setup_theme', 'wisteria_theme_setup');

function wisteria_widgets_init(): void {
    register_sidebar([
        'name'          => __('Shop Filters', 'wisteria'),
        'id'            => 'shop-filters',
        'description'   => __('Widgets shown in the product filters column.', 'wisteria'),
        'before_widget' => '<div id="%1$s" class="filters__block %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="filters__block-header"><span class="filters__block-title">',
        'after_title'   => '</span></div>',
    ]);
}
add_action('widgets_init', 'wisteria_widgets_init');

function wisteria_register_assets(): void {
    $theme      = wp_get_theme();
    $version    = $theme->get('Version') ?: time();
    $theme_dir  = get_template_directory_uri();

    wp_enqueue_style(
        'wisteria-style',
        get_stylesheet_uri(),
        [],
        $version
    );

    wp_enqueue_style(
        'wisteria-fonts',
        'https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&family=Montserrat+Alternates:wght@300;400;500;600;700&family=Noto+Serif+Yi&family=Playfair+Display:wght@400;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'wisteria-main',
        $theme_dir . '/css/style.css',
        ['wisteria-style', 'wisteria-fonts'],
        $version
    );

    $initial_lang = 'ua';
    if (function_exists('pll_current_language')) {
        $slug = pll_current_language('slug');
        if ($slug) {
            $initial_lang = substr($slug, 0, 2);
        }
    } elseif (function_exists('determine_locale')) {
        $initial_lang = substr(determine_locale(), 0, 2);
    }

    if (!in_array($initial_lang, ['ua', 'en'], true)) {
        $initial_lang = 'ua';
    }

    wp_enqueue_script(
        'wisteria-i18n',
        $theme_dir . '/js/i18n.js',
        [],
        $version,
        true
    );

    wp_add_inline_script('wisteria-i18n', 'window.currentLang = "' . esc_js($initial_lang) . '";', 'before');

    wp_enqueue_script(
        'wisteria-main',
        $theme_dir . '/js/main.js',
        [],
        $version,
        true
    );

    wp_localize_script(
        'wisteria-main',
        'wisteriaTheme',
        [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'cartUrl' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#',
        ]
    );
}
add_action('wp_enqueue_scripts', 'wisteria_register_assets');

function wisteria_primary_menu_item_class(array $classes, $item, $args): array {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $classes[] = 'header-nav__item';
    }

    return $classes;
}
add_filter('nav_menu_css_class', 'wisteria_primary_menu_item_class', 10, 3);

function wisteria_primary_menu_link_class(array $atts, $item, $args): array {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $existing        = $atts['class'] ?? '';
        $atts['class']   = trim($existing . ' header-nav__link');
    }

    return $atts;
}
add_filter('nav_menu_link_attributes', 'wisteria_primary_menu_link_class', 10, 3);

function wisteria_primary_menu_fallback(): void {
    $pages = get_pages(['sort_column' => 'menu_order']);
    if (!$pages) {
        return;
    }

    echo '<ul class="header-nav__list">';
    foreach ($pages as $page) {
        echo '<li class="header-nav__item">';
        echo '<a class="header-nav__link" href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html(get_the_title($page->ID)) . '</a>';
        echo '</li>';
    }
    echo '</ul>';
}

function wisteria_register_polylang_strings(): void {
    if (!function_exists('pll_register_string')) {
        return;
    }

    $strings = [
        'search_placeholder' => 'Пошук',
        'footer_privacy'     => 'Політика конфіденційності',
    ];

    foreach ($strings as $key => $string) {
        pll_register_string($key, $string, 'Wisteria Theme');
    }
}
add_action('init', 'wisteria_register_polylang_strings');

function wisteria_translate(string $text): string {
    if (function_exists('pll__')) {
        return pll__($text);
    }

    return $text;
}

function wisteria_register_acf_options(): void {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => __('Wisteria Settings', 'wisteria'),
            'menu_title' => __('Wisteria Settings', 'wisteria'),
            'menu_slug'  => 'wisteria-settings',
            'capability' => 'manage_options',
            'redirect'   => false,
        ]);
    }
}
add_action('acf/init', 'wisteria_register_acf_options');

function wisteria_option(string $field) {
    if (!function_exists('get_field')) {
        return null;
    }

    return get_field($field, 'option');
}

function wisteria_render_pagination(?WP_Query $query = null): void {
    $query = $query instanceof WP_Query ? $query : $GLOBALS['wp_query'];
    if (!$query || $query->max_num_pages <= 1) {
        return;
    }

    $links = paginate_links([
        'total'     => (int) $query->max_num_pages,
        'current'   => max(1, (int) get_query_var('paged')),
        'mid_size'  => 2,
        'prev_text' => '←',
        'next_text' => '→',
        'type'      => 'list',
    ]);

    if ($links) {
        echo '<nav class="pagination" aria-label="' . esc_attr__('Posts pagination', 'wisteria') . '">' . $links . '</nav>';
    }
}

function wisteria_auth_login_form(): void {
    if (is_user_logged_in()) {
        return;
    }

    $redirect = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/');
    ?>
    <form class="auth-form woocommerce-form woocommerce-form-login login" method="post" autocomplete="on">
        <?php do_action('woocommerce_login_form_start'); ?>
        <label class="field">
            <span class="field__label"><?php esc_html_e('Email', 'wisteria'); ?></span>
            <input class="field__input" type="text" name="username" autocomplete="username"
                   placeholder="<?php esc_attr_e('Email', 'wisteria'); ?>"
                   value="<?php echo isset($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required>
        </label>

        <label class="field">
            <span class="field__label"><?php esc_html_e('Password', 'wisteria'); ?></span>
            <input class="field__input" type="password" name="password" autocomplete="current-password"
                   placeholder="<?php esc_attr_e('Пароль', 'wisteria'); ?>" required>
        </label>

        <?php do_action('woocommerce_login_form'); ?>

        <input type="hidden" name="redirect" value="<?php echo esc_url($redirect); ?>">
        <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>

        <button class="btn btn--primary" type="submit" name="login" value="<?php esc_attr_e('Log in', 'woocommerce'); ?>">
            <?php esc_html_e('Увійти', 'wisteria'); ?>
        </button>

        <?php do_action('woocommerce_login_form_end'); ?>
    </form>
    <?php
}

function wisteria_auth_register_form(): void {
    if (is_user_logged_in()) {
        return;
    }

    if (function_exists('wc_registration_enabled') && !wc_registration_enabled()) {
        echo '<p>' . esc_html__('Registration is disabled.', 'wisteria') . '</p>';
        return;
    }

    $generate_username = function_exists('get_option') ? get_option('woocommerce_registration_generate_username') !== 'no' : false;
    $generate_password = function_exists('get_option') ? get_option('woocommerce_registration_generate_password') !== 'no' : false;
    ?>
    <form class="auth-form woocommerce-form woocommerce-form-register register" method="post" autocomplete="on">
        <?php do_action('woocommerce_register_form_start'); ?>

        <?php if (!$generate_username) : ?>
            <label class="field">
                <span class="field__label"><?php esc_html_e('Ім’я', 'wisteria'); ?></span>
                <input class="field__input" type="text" name="username"
                       placeholder="<?php esc_attr_e('Ім’я', 'wisteria'); ?>"
                       value="<?php echo isset($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" required>
            </label>
        <?php endif; ?>

        <label class="field">
            <span class="field__label"><?php esc_html_e('Email', 'wisteria'); ?></span>
            <input class="field__input" type="email" name="email" autocomplete="email"
                   placeholder="<?php esc_attr_e('Email', 'wisteria'); ?>"
                   value="<?php echo isset($_POST['email']) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" required>
        </label>

        <?php if (!$generate_password) : ?>
            <label class="field">
                <span class="field__label"><?php esc_html_e('Пароль', 'wisteria'); ?></span>
                <input class="field__input" type="password" name="password" autocomplete="new-password"
                       placeholder="<?php esc_attr_e('Пароль', 'wisteria'); ?>" required>
            </label>
        <?php endif; ?>

        <?php do_action('woocommerce_register_form'); ?>
        <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>

        <button class="btn btn--primary" type="submit" name="register" value="<?php esc_attr_e('Register', 'woocommerce'); ?>">
            <?php esc_html_e('Зареєструватися', 'wisteria'); ?>
        </button>

        <?php do_action('woocommerce_register_form_end'); ?>
    </form>
    <?php
}

function wisteria_auth_reset_form(): void {
    if (is_user_logged_in()) {
        return;
    }

    $action_url = function_exists('wc_lostpassword_url') ? wc_lostpassword_url() : wp_lostpassword_url();
    ?>
    <form method="post" class="auth-form woocommerce-ResetPassword lost_reset_password" action="<?php echo esc_url($action_url); ?>">
        <?php do_action('woocommerce_lostpassword_form_start'); ?>
        <p><?php esc_html_e('Введіть ваш email або логін, щоб відновити пароль.', 'wisteria'); ?></p>

        <label class="field">
            <span class="field__label"><?php esc_html_e('Email або логін', 'wisteria'); ?></span>
            <input class="field__input" type="text" name="user_login" autocomplete="username"
                   placeholder="<?php esc_attr_e('Email або логін', 'wisteria'); ?>" required>
        </label>

        <?php do_action('woocommerce_lostpassword_form'); ?>
        <input type="hidden" name="wc_reset_password" value="true">
        <?php wp_nonce_field('lost_password', 'woocommerce-lost-password-nonce'); ?>

        <button class="btn btn--primary" type="submit">
            <?php esc_html_e('Відновити', 'wisteria'); ?>
        </button>

        <?php do_action('woocommerce_lostpassword_form_end'); ?>
    </form>
    <?php
}
