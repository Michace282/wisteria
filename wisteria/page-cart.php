<?php
/**
 * Template Name: Cart
 */

get_header();
?>
<main class="cart-page">
  <div class="container cart-container">
    <div class="cart-title-row">
      <h1 class="cart-title"><?php echo esc_html(get_the_title(get_queried_object_id())); ?></h1>
      <?php if (function_exists('WC') && WC()->cart) : ?>
        <span class="cart-title__badge" aria-hidden="true" data-cart-badge><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
      <?php endif; ?>
    </div>

    <section class="cart-layout">
      <div class="cart-left">
        <?php
        if (function_exists('woocommerce_output_all_notices')) {
            woocommerce_output_all_notices();
        }

        if (shortcode_exists('woocommerce_cart')) {
            echo do_shortcode('[woocommerce_cart]');
        } elseif (function_exists('wc_get_template')) {
            wc_get_template('cart/cart.php');
        } else {
            echo '<p>' . esc_html__('WooCommerce is required for the cart.', 'wisteria') . '</p>';
        }
        ?>
      </div>
    </section>
  </div>
</main>
<?php
get_footer();
