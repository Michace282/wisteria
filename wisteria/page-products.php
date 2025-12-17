<?php
/**
 * Template Name: Products
 */

get_header();
?>
<main class="page-products">
  <div class="container">

    <h1 class="page-products__title"><?php echo esc_html(get_the_title(get_queried_object_id())); ?></h1>

    <div class="page-products__layout">

      <aside class="filters filters--desktop">
        <?php if (is_active_sidebar('shop-filters')) : ?>
          <?php dynamic_sidebar('shop-filters'); ?>
        <?php else : ?>
          <div class="filters__block">
            <div class="filters__block-header">
              <span class="filters__block-title"><?php esc_html_e('Фільтри', 'wisteria'); ?></span>
            </div>
            <p><?php esc_html_e('Додайте віджети до області "Shop Filters", щоб показати налаштування пошуку.', 'wisteria'); ?></p>
          </div>
        <?php endif; ?>
      </aside>

      <div class="page-products__content">
        <?php
        if (function_exists('woocommerce_output_all_notices')) {
            woocommerce_output_all_notices();
        }

        if (shortcode_exists('products')) {
            echo do_shortcode('[products paginate="true" columns="3" limit="9"]');
        } else {
            echo '<p>' . esc_html__('WooCommerce products shortcode is unavailable.', 'wisteria') . '</p>';
        }
        ?>
      </div>

    </div>
  </div>
</main>
<?php
get_footer();
