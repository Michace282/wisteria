<?php
if (!defined('ABSPATH')) {
    exit;
}

function wisteria_get_link_attrs($link)
{
    if (!$link || empty($link['url'])) {
        return null;
    }

    return [
        'url'    => esc_url($link['url']),
        'title'  => isset($link['title']) ? esc_html($link['title']) : '',
        'target' => isset($link['target']) ? esc_attr($link['target']) : '_self',
    ];
}

function wisteria_render_cta($link, $classes = 'button')
{
    $attrs = wisteria_get_link_attrs($link);
    if (!$attrs) {
        return '';
    }

    return sprintf(
        '<a class="%s" href="%s" target="%s">%s</a>',
        esc_attr($classes),
        $attrs['url'],
        $attrs['target'],
        $attrs['title']
    );
}

function wisteria_get_products_from_ids($ids)
{
    $products = [];
    if (!$ids) {
        return $products;
    }

    foreach ($ids as $id) {
        $product = wc_get_product($id);
        if ($product) {
            $products[] = $product;
        }
    }

    return $products;
}

function wisteria_query_products($args)
{
    $defaults = [
        'status' => 'publish',
        'limit'  => 8,
    ];

    return wc_get_products(wp_parse_args($args, $defaults));
}

function wisteria_render_product_card($product)
{
    if (!$product) {
        return;
    }

    $product_data = $product instanceof WC_Product ? $product : wc_get_product($product);
    if (!$product_data) {
        return;
    }

    wc_setup_product_data($product_data);
    ?>
    <li class="product-card">
        <a class="product-card__thumb" href="<?php echo esc_url($product_data->get_permalink()); ?>">
            <?php
            $image_id = $product_data->get_image_id();
            if ($image_id) {
                echo wp_get_attachment_image($image_id, 'medium', false, ['loading' => 'lazy']);
            }
            ?>
        </a>
        <div class="product-card__body">
            <h3 class="product-card__title">
                <a href="<?php echo esc_url($product_data->get_permalink()); ?>"><?php echo esc_html($product_data->get_name()); ?></a>
            </h3>
            <div class="product-card__price"><?php echo wp_kses_post($product_data->get_price_html()); ?></div>
            <div class="product-card__actions">
                <?php woocommerce_template_loop_add_to_cart(); ?>
            </div>
        </div>
    </li>
    <?php
    wc_reset_product_data();
}

function wisteria_render_post_card($post)
{
    if (!$post) {
        return;
    }

    $permalink = get_permalink($post);
    $title = get_the_title($post);
    ?>
    <article class="card">
        <?php if (has_post_thumbnail($post)) : ?>
            <a class="card__thumb" href="<?php echo esc_url($permalink); ?>">
                <?php echo get_the_post_thumbnail($post, 'medium', ['loading' => 'lazy']); ?>
            </a>
        <?php endif; ?>
        <div class="card__body">
            <h3 class="card__title"><a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a></h3>
            <p class="card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt($post), 20)); ?></p>
        </div>
    </article>
    <?php
}

function wisteria_get_relationship_posts($ids, $fallback_args)
{
    $posts = [];

    if (!empty($ids)) {
        $posts = get_posts([
            'post__in'       => (array) $ids,
            'orderby'        => 'post__in',
            'posts_per_page' => -1,
        ]);
    }

    if ($posts) {
        return $posts;
    }

    return get_posts($fallback_args);
}

function wisteria_prepare_faq_teasers($teasers, $fallback_count)
{
    if (!empty($teasers)) {
        return array_map(function ($item) {
            $linked = isset($item['faq_item']) && $item['faq_item'] ? $item['faq_item'] : null;
            return [
                'question' => $linked ? get_the_title($linked) : ($item['question'] ?? ''),
                'answer'   => $linked ? get_the_excerpt($linked) : ($item['answer'] ?? ''),
                'url'      => $linked ? get_permalink($linked) : '',
            ];
        }, $teasers);
    }

    $faq_posts = get_posts([
        'post_type'      => 'faq',
        'posts_per_page' => $fallback_count,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    return array_map(function ($post) {
        return [
            'question' => get_the_title($post),
            'answer'   => wp_trim_words(get_the_excerpt($post), 24),
            'url'      => get_permalink($post),
        ];
    }, $faq_posts);
}
