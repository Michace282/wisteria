<?php
/**
 * Template for WooCommerce product archives.
 */

defined('ABSPATH') || exit;

get_header('shop');
?>
<main class="page-products">
  <div class="container">
    <h1 class="page-products__title"><?php woocommerce_page_title(); ?></h1>

    <div class="page-products__layout">
      <aside class="filters filters--desktop">
        <?php if (is_active_sidebar('shop-filters')) : ?>
          <?php dynamic_sidebar('shop-filters'); ?>
        <?php endif; ?>
      </aside>

      <div class="page-products__content">
        <?php
        do_action('woocommerce_before_main_content');

        if (woocommerce_product_loop()) {
            do_action('woocommerce_before_shop_loop');
            woocommerce_product_loop_start();

            if (wc_get_loop_prop('total')) {
                while (have_posts()) {
                    the_post();
                    wc_get_template_part('content', 'product');
                }
            }

            woocommerce_product_loop_end();
            do_action('woocommerce_after_shop_loop');
        } else {
            do_action('woocommerce_no_products_found');
        }

        do_action('woocommerce_after_main_content');
        ?>
      </div>
    </div>
  </div>
</main>
<?php
get_footer('shop');
