<?php
/**
 * Front page template.
 */

get_header();

$has_acf = function_exists('get_field');

$hero_title       = $has_acf ? get_field('hero_title', 'option') : '';
$hero_text        = $has_acf ? get_field('hero_text', 'option') : '';
$hero_cta         = $has_acf ? get_field('hero_cta', 'option') : null;
$hero_slides      = $has_acf ? (get_field('hero_slides', 'option') ?: []) : [];
$hero_promo_title = $has_acf ? get_field('hero_promo_title', 'option') : '';
$hero_promo_cta   = $has_acf ? get_field('hero_promo_cta', 'option') : null;

$bestsellers_heading = $has_acf ? get_field('bestsellers_heading', 'option') : __('Bestsellers', 'wisteria');
$bestsellers_cta     = $has_acf ? get_field('bestsellers_cta', 'option') : null;
$bestsellers_count   = $has_acf ? (int) (get_field('bestsellers_count', 'option') ?: 8) : 8;
$bestsellers_override = $has_acf ? get_field('bestsellers_override_products', 'option') : [];

$new_arrivals_heading = $has_acf ? get_field('new_arrivals_heading', 'option') : __('New arrivals', 'wisteria');
$new_arrivals_cta     = $has_acf ? get_field('new_arrivals_cta', 'option') : null;
$new_arrivals_count   = $has_acf ? (int) (get_field('new_arrivals_count', 'option') ?: 8) : 8;

$hair_title    = $has_acf ? get_field('hair_block_title', 'option') : '';
$hair_text     = $has_acf ? get_field('hair_block_text', 'option') : '';
$hair_image    = $has_acf ? get_field('hair_block_image', 'option') : null;
$hair_cta      = $has_acf ? get_field('hair_block_cta', 'option') : null;
$hair_products = $has_acf ? get_field('hair_block_products', 'option') : [];

$trio_blocks = $has_acf ? (get_field('trio_blocks', 'option') ?: []) : [];

$faq_teasers       = $has_acf ? get_field('faq_teaser_items', 'option') : [];
$faq_teaser_count  = $has_acf ? (int) (get_field('faq_teaser_count', 'option') ?: 3) : 3;
$faq_view_all_link = $has_acf ? get_field('faq_view_all_link', 'option') : null;

$consumables_categories = $has_acf ? (get_field('consumables_categories', 'option') ?: []) : [];

$world_heading     = $has_acf ? get_field('world_heading', 'option') : __('У світі Wisteria', 'wisteria');
$world_posts_ids   = $has_acf ? get_field('world_posts', 'option') : [];
$world_posts_count = $has_acf ? (int) (get_field('world_posts_count', 'option') ?: 3) : 3;

$testimonials_title       = $has_acf ? get_field('testimonials_title', 'option') : __('Testimonials', 'wisteria');
$testimonials_cover_image = $has_acf ? get_field('testimonials_cover_image', 'option') : null;
$testimonials_items       = $has_acf ? get_field('testimonials_items', 'option') : [];
$testimonials_count       = $has_acf ? (int) (get_field('testimonials_count', 'option') ?: 3) : 3;

$newsletter_heading    = $has_acf ? get_field('newsletter_heading', 'option') : __('Subscribe to our newsletter', 'wisteria');
$newsletter_subheading = $has_acf ? get_field('newsletter_subheading', 'option') : __('Stay in the loop with the latest drops and offers.', 'wisteria');
$newsletter_button     = $has_acf ? get_field('newsletter_button_label', 'option') : __('Subscribe', 'wisteria');

$bestseller_products = [];
$new_arrival_products = [];
$hair_product_cards = [];

if (function_exists('wc_get_products')) {
    if (!empty($bestsellers_override)) {
        $bestseller_products = wisteria_get_products_from_ids($bestsellers_override);
    }

    if (!$bestseller_products) {
        $bestseller_products = wisteria_query_products([
            'limit'   => $bestsellers_count,
            'orderby' => 'total_sales',
            'order'   => 'DESC',
        ]);
    }

    if (!empty($hair_products)) {
        $hair_product_cards = wisteria_get_products_from_ids($hair_products);
    }

    $new_arrival_products = wisteria_query_products([
        'limit'   => $new_arrivals_count,
        'orderby' => 'date',
        'order'   => 'DESC',
    ]);
}

$world_posts = wisteria_get_relationship_posts(
    $world_posts_ids,
    [
        'post_type'      => 'post',
        'posts_per_page' => $world_posts_count,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]
);

$testimonials_posts = wisteria_get_relationship_posts(
    $testimonials_items,
    [
        'post_type'      => 'testimonial',
        'posts_per_page' => $testimonials_count,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]
);

$faq_items = wisteria_prepare_faq_teasers($faq_teasers, $faq_teaser_count);
?>
<main class="site-main">
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__content">
                <?php if ($hero_title) : ?>
                    <h1 class="hero__title"><?php echo esc_html($hero_title); ?></h1>
                <?php endif; ?>
                <?php if ($hero_text) : ?>
                    <p class="hero__text"><?php echo esc_html($hero_text); ?></p>
                <?php endif; ?>
                <?php echo wisteria_render_cta($hero_cta, 'button button--primary'); ?>
            </div>

            <?php if ($hero_slides) : ?>
                <div class="hero__slides" aria-label="Hero background slider">
                    <?php foreach ($hero_slides as $slide) :
                        $image = $slide['background'] ?? null;
                        if (!$image) {
                            continue;
                        }
                        ?>
                        <div class="hero__slide" style="background-image: url('<?php echo esc_url($image['url']); ?>');"></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($hero_promo_title || $hero_promo_cta) : ?>
                <div class="hero__promo">
                    <?php if ($hero_promo_title) : ?>
                        <h3 class="hero__promo-title"><?php echo esc_html($hero_promo_title); ?></h3>
                    <?php endif; ?>
                    <?php echo wisteria_render_cta($hero_promo_cta, 'button button--ghost'); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section section--products">
        <div class="container section__header">
            <h2 class="section__title"><?php echo esc_html($bestsellers_heading); ?></h2>
            <?php echo wisteria_render_cta($bestsellers_cta, 'link'); ?>
        </div>
        <div class="container">
            <?php if ($bestseller_products) : ?>
                <ul class="products-grid">
                    <?php foreach ($bestseller_products as $product) : ?>
                        <?php wisteria_render_product_card($product); ?>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><?php esc_html_e('No bestsellers found yet.', 'wisteria'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section section--products section--light">
        <div class="container section__header">
            <h2 class="section__title"><?php echo esc_html($new_arrivals_heading); ?></h2>
            <?php echo wisteria_render_cta($new_arrivals_cta, 'link'); ?>
        </div>
        <div class="container">
            <?php if ($new_arrival_products) : ?>
                <ul class="products-grid">
                    <?php foreach ($new_arrival_products as $product) : ?>
                        <?php wisteria_render_product_card($product); ?>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><?php esc_html_e('No new arrivals available right now.', 'wisteria'); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($hair_title || $hair_text || $hair_image) : ?>
        <section class="section section--hair">
            <div class="container section__header">
                <div>
                    <h2 class="section__title"><?php echo esc_html($hair_title); ?></h2>
                    <?php if ($hair_text) : ?>
                        <p class="section__subtitle"><?php echo esc_html($hair_text); ?></p>
                    <?php endif; ?>
                    <?php echo wisteria_render_cta($hair_cta, 'button button--secondary'); ?>
                </div>
                <?php if ($hair_image) : ?>
                    <div class="section__media">
                        <?php echo wp_get_attachment_image($hair_image['ID'], 'large', false, ['loading' => 'lazy']); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($hair_product_cards) : ?>
                <div class="container">
                    <ul class="products-grid">
                        <?php foreach ($hair_product_cards as $product) : ?>
                            <?php wisteria_render_product_card($product); ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if ($trio_blocks) : ?>
        <section class="section section--trio">
            <div class="container trio-grid">
                <?php foreach ($trio_blocks as $block) :
                    $image = $block['image'] ?? null;
                    ?>
                    <article class="trio-card">
                        <?php if ($image) : ?>
                            <div class="trio-card__media">
                                <?php echo wp_get_attachment_image($image['ID'], 'medium', false, ['loading' => 'lazy']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="trio-card__body">
                            <h3 class="trio-card__title"><?php echo esc_html($block['title'] ?? ''); ?></h3>
                            <p class="trio-card__text"><?php echo esc_html($block['text'] ?? ''); ?></p>
                            <?php echo wisteria_render_cta($block['link'] ?? null, 'button button--ghost'); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($faq_items) : ?>
        <section class="section section--faq">
            <div class="container section__header">
                <h2 class="section__title"><?php esc_html_e('FAQ', 'wisteria'); ?></h2>
                <?php
                if ($faq_view_all_link) {
                    echo wisteria_render_cta($faq_view_all_link, 'link');
                } elseif (post_type_exists('faq')) {
                    echo wisteria_render_cta([
                        'url'   => get_post_type_archive_link('faq'),
                        'title' => __('View all', 'wisteria'),
                    ], 'link');
                }
                ?>
            </div>
            <div class="container faq-list">
                <?php foreach ($faq_items as $item) : ?>
                    <article class="faq-card">
                        <h3 class="faq-card__question"><?php echo esc_html($item['question']); ?></h3>
                        <p class="faq-card__answer"><?php echo esc_html($item['answer']); ?></p>
                        <?php if (!empty($item['url'])) : ?>
                            <a class="link" href="<?php echo esc_url($item['url']); ?>"><?php esc_html_e('Read more', 'wisteria'); ?></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($consumables_categories) : ?>
        <section class="section section--consumables">
            <div class="container section__header">
                <h2 class="section__title"><?php esc_html_e('Витратні матеріали', 'wisteria'); ?></h2>
            </div>
            <div class="container consumables-grid">
                <?php foreach ($consumables_categories as $item) :
                    $term   = $item['product_category'] ?? null;
                    $title  = $item['title'] ?: ($term ? $term->name : '');
                    $link   = $item['link'] ?: (
                        $term ? ['url' => get_term_link($term), 'title' => $term->name, 'target' => '_self'] : null
                    );
                    $image  = $item['cover_image'] ?? null;
                    ?>
                    <article class="consumable-card">
                        <?php if ($image) : ?>
                            <div class="consumable-card__media">
                                <?php echo wp_get_attachment_image($image['ID'], 'medium', false, ['loading' => 'lazy']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="consumable-card__body">
                            <h3 class="consumable-card__title"><?php echo esc_html($title); ?></h3>
                            <?php echo wisteria_render_cta($link, 'link'); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($world_posts) : ?>
        <section class="section section--world">
            <div class="container section__header">
                <h2 class="section__title"><?php echo esc_html($world_heading); ?></h2>
            </div>
            <div class="container world-grid">
                <?php foreach ($world_posts as $post) : ?>
                    <?php wisteria_render_post_card($post); ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($testimonials_posts) : ?>
        <section class="section section--testimonials">
            <div class="container section__header">
                <h2 class="section__title"><?php echo esc_html($testimonials_title); ?></h2>
            </div>
            <?php if ($testimonials_cover_image) : ?>
                <div class="container testimonials__cover">
                    <?php echo wp_get_attachment_image($testimonials_cover_image['ID'], 'large', false, ['loading' => 'lazy']); ?>
                </div>
            <?php endif; ?>
            <div class="container testimonials-grid">
                <?php foreach ($testimonials_posts as $post) : ?>
                    <article class="testimonial-card">
                        <h3 class="testimonial-card__title"><?php echo esc_html(get_the_title($post)); ?></h3>
                        <div class="testimonial-card__content"><?php echo wpautop(wp_kses_post(get_the_excerpt($post))); ?></div>
                        <a class="link" href="<?php echo esc_url(get_permalink($post)); ?>"><?php esc_html_e('Read full story', 'wisteria'); ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="section section--newsletter">
        <div class="container newsletter">
            <div class="newsletter__copy">
                <h2 class="newsletter__title"><?php echo esc_html($newsletter_heading); ?></h2>
                <p class="newsletter__text"><?php echo esc_html($newsletter_subheading); ?></p>
            </div>
            <form class="newsletter__form" data-newsletter-form>
                <label class="sr-only" for="newsletter-email"><?php esc_html_e('Email', 'wisteria'); ?></label>
                <input id="newsletter-email" type="email" name="email" placeholder="you@example.com" required>
                <button type="submit" class="button button--primary"><?php echo esc_html($newsletter_button); ?></button>
                <div class="newsletter__message" data-newsletter-message aria-live="polite"></div>
            </form>
        </div>
    </section>
</main>
<?php
get_footer();
