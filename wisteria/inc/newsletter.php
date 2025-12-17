<?php
if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    $labels = [
        'name'               => __('Newsletter subscribers', 'wisteria'),
        'singular_name'      => __('Subscriber', 'wisteria'),
        'menu_name'          => __('Newsletter', 'wisteria'),
        'add_new'            => __('Add Subscriber', 'wisteria'),
        'add_new_item'       => __('Add New Subscriber', 'wisteria'),
        'edit_item'          => __('Edit Subscriber', 'wisteria'),
        'new_item'           => __('New Subscriber', 'wisteria'),
        'view_item'          => __('View Subscriber', 'wisteria'),
        'search_items'       => __('Search Subscribers', 'wisteria'),
        'not_found'          => __('No subscribers found', 'wisteria'),
        'not_found_in_trash' => __('No subscribers found in Trash', 'wisteria'),
    ];

    register_post_type('newsletter_subscriber', [
        'labels'              => $labels,
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'supports'            => ['title'],
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'] + get_post_type_capabilities((object) ['capability_type' => 'post']),
        'map_meta_cap'        => true,
        'menu_icon'           => 'dashicons-email',
    ]);
});

add_action('wp_ajax_wisteria_subscribe', 'wisteria_handle_newsletter');
add_action('wp_ajax_nopriv_wisteria_subscribe', 'wisteria_handle_newsletter');

function wisteria_handle_newsletter()
{
    if (!check_ajax_referer('wisteria_newsletter_nonce', 'nonce', false)) {
        wp_send_json_error(['message' => __('Invalid security token. Please refresh the page and try again.', 'wisteria')], 400);
    }

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!$email || !is_email($email)) {
        wp_send_json_error(['message' => __('Invalid email address.', 'wisteria')], 400);
    }

    $existing = get_posts([
        'post_type'      => 'newsletter_subscriber',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => 'email',
                'value'   => $email,
                'compare' => '=',
            ],
        ],
    ]);

    if ($existing) {
        wp_send_json_success(['message' => __('You are already subscribed with this email address.', 'wisteria')]);
    }

    $subscriber_id = wp_insert_post([
        'post_type'   => 'newsletter_subscriber',
        'post_status' => 'publish',
        'post_title'  => $email,
    ], true);

    if (is_wp_error($subscriber_id)) {
        wp_send_json_error(['message' => __('Unable to save your subscription. Please try again later.', 'wisteria')], 500);
    }

    add_post_meta($subscriber_id, 'email', $email, true);
    add_post_meta($subscriber_id, 'subscribed_at', current_time('mysql'));

    wp_send_json_success(['message' => __('Thank you for subscribing!', 'wisteria')]);
}

add_filter('manage_newsletter_subscriber_posts_columns', function ($columns) {
    $columns['email'] = __('Email', 'wisteria');
    $columns['subscribed_at'] = __('Subscribed at', 'wisteria');
    return $columns;
});

add_action('manage_newsletter_subscriber_posts_custom_column', function ($column, $post_id) {
    if ('email' === $column) {
        echo esc_html(get_post_meta($post_id, 'email', true));
    }

    if ('subscribed_at' === $column) {
        $date = get_post_meta($post_id, 'subscribed_at', true);
        echo esc_html($date ? $date : get_post_time(get_option('date_format') . ' ' . get_option('time_format'), false, $post_id));
    }
}, 10, 2);

add_filter('manage_edit-newsletter_subscriber_sortable_columns', function ($columns) {
    $columns['subscribed_at'] = 'subscribed_at';
    return $columns;
});

add_action('pre_get_posts', function ($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ('newsletter_subscriber' !== $query->get('post_type')) {
        return;
    }

    $orderby = $query->get('orderby');
    if ('subscribed_at' === $orderby) {
        $query->set('meta_key', 'subscribed_at');
        $query->set('orderby', 'meta_value');
    }
});
