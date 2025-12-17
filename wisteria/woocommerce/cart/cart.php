<?php
/**
 * Cart Page
 *
 * Mirrors the Wisteria cart layout while keeping WooCommerce cart mechanics.
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart');

$cart = WC()->cart;

if ($cart && $cart->is_empty()) {
    echo '<main class="cart-page"><div class="container cart-container">';
    wc_print_notices();
    echo '<p>' . esc_html__('Корзина порожня.', 'wisteria') . '</p>';
    echo '<a class="cart-continue" href="' . esc_url(wc_get_page_permalink('shop')) . '">' . esc_html__('Продовжити покупки', 'wisteria') . '</a>';
    echo '</div></main>';
    return;
}
?>

<main class="cart-page">
  <div class="container cart-container">
    <div class="cart-title-row">
      <h1 class="cart-title"><?php esc_html_e('Корзина', 'wisteria'); ?></h1>
      <?php if ($cart) : ?>
        <span class="cart-title__badge" aria-hidden="true" data-cart-badge><?php echo (int) $cart->get_cart_contents_count(); ?></span>
      <?php endif; ?>
    </div>

    <section class="cart-layout">
      <div class="cart-left">
        <div class="cart-head">
          <div class="cart-head__col cart-head__col--product"><?php esc_html_e('Товар', 'wisteria'); ?></div>
          <div class="cart-head__col cart-head__col--qty"><?php esc_html_e('Кількість', 'wisteria'); ?></div>
          <div class="cart-head__col cart-head__col--price"><?php esc_html_e('Ціна', 'wisteria'); ?></div>
          <div class="cart-head__col cart-head__col--actions"></div>
        </div>

        <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
          <?php wc_print_notices(); ?>
          <div class="cart-list" id="cartList">
            <?php foreach ($cart->get_cart() as $cart_item_key => $cart_item) :
                $product   = $cart_item['data'];
                if (!$product || !$product->exists()) {
                    continue;
                }
                $product_id = $cart_item['product_id'];
                $permalink  = apply_filters('woocommerce_cart_item_permalink', $product->is_visible() ? $product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                $thumbnail  = apply_filters('woocommerce_cart_item_thumbnail', $product->get_image(), $cart_item, $cart_item_key);
                $product_name = apply_filters('woocommerce_cart_item_name', $product->get_name(), $cart_item, $cart_item_key);
                ?>
                <article class="cart-item" data-id="<?php echo esc_attr($product_id); ?>" data-price="<?php echo esc_attr($product->get_price()); ?>">
                  <div class="cart-item__product">
                    <a class="cart-item__img" href="<?php echo esc_url($permalink ?: '#'); ?>">
                      <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                    <div class="cart-item__meta">
                      <h3 class="cart-item__name">
                        <?php if (!$permalink) : ?>
                          <?php echo esc_html($product_name); ?>
                        <?php else : ?>
                          <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($product_name); ?></a>
                        <?php endif; ?>
                      </h3>
                      <?php echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                      <?php if ($product->backorders_require_notification() && $product->is_on_backorder($cart_item['quantity'])) : ?>
                        <p class="cart-item__stock backorder_notification"><?php esc_html_e('Доступно під замовлення', 'wisteria'); ?></p>
                      <?php elseif ($product->is_in_stock()) : ?>
                        <p class="cart-item__stock"><?php esc_html_e('Товар в наявності!', 'wisteria'); ?></p>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="cart-item__qty">
                    <div class="qty" data-qty>
                      <?php
                      $product_quantity = woocommerce_quantity_input(
                          [
                              'input_name'  => "cart[{$cart_item_key}][qty]",
                              'input_value' => $cart_item['quantity'],
                              'max_value'   => $product->get_max_purchase_quantity(),
                              'min_value'   => '0',
                          ],
                          $product,
                          false
                      );
                      echo $product_quantity; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                      ?>
                    </div>
                  </div>

                  <div class="cart-item__price">
                    <span class="cart-item__price-val" data-line-price>
                      <?php echo WC()->cart->get_product_subtotal($product, $cart_item['quantity']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </span>
                  </div>

                  <div class="cart-item__actions">
                    <?php
                    echo apply_filters(
                        'woocommerce_cart_item_remove_link',
                        sprintf(
                            '<a href="%s" class="icon-btn icon-btn--trash" aria-label="%s" data-product_id="%s" data-product_sku="%s">🗑</a>',
                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                            esc_attr__('Видалити товар', 'wisteria'),
                            esc_attr($product_id),
                            esc_attr($product->get_sku())
                        ),
                        $cart_item_key
                    );
                    ?>
                  </div>
                </article>
            <?php endforeach; ?>
          </div>

          <button type="submit" class="button" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>" style="display:none">&nbsp;</button>
          <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
        </form>

        <a class="cart-continue" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('ПРОДОВЖИТИ ПОКУПКИ', 'wisteria'); ?></a>
      </div>

      <aside class="cart-right">
        <div class="cart-summary">
          <h2 class="cart-summary__title">
            <?php printf(esc_html__('В корзині %s товари:', 'wisteria'), (int) $cart->get_cart_contents_count()); ?>
          </h2>

          <div class="cart-summary__rows">
            <div class="sum-row">
              <span class="sum-row__label"><?php esc_html_e('Товари:', 'wisteria'); ?></span>
              <span class="sum-row__value" data-sum-products><?php echo wp_kses_post(wc_price($cart->get_subtotal())); ?></span>
            </div>
            <div class="sum-row">
              <span class="sum-row__label"><?php esc_html_e('Знижка на товари:', 'wisteria'); ?></span>
              <span class="sum-row__value sum-row__value--zero" data-sum-discount><?php echo wp_kses_post(wc_price($cart->get_discount_total())); ?></span>
            </div>
            <div class="sum-row">
              <span class="sum-row__label"><?php esc_html_e('Доставка:', 'wisteria'); ?></span>
              <span class="sum-row__value sum-row__value--zero" data-sum-shipping>
                <?php
                $shipping_total = $cart->get_shipping_total();
                echo $shipping_total ? wp_kses_post(wc_price($shipping_total)) : esc_html__('—', 'wisteria');
                ?>
              </span>
            </div>
            <div class="sum-row sum-row--total">
              <span class="sum-row__label"><?php esc_html_e('Всього:', 'wisteria'); ?></span>
              <span class="sum-row__value" data-sum-total><?php echo wp_kses_post($cart->get_total()); ?></span>
            </div>
          </div>

          <a class="cart-summary__btn" href="<?php echo esc_url(wc_get_checkout_url()); ?>"><?php esc_html_e('ОФОРМИТИ ЗАМОВЛЕННЯ', 'wisteria'); ?></a>
        </div>
      </aside>
    </section>
  </div>
</main>

<?php do_action('woocommerce_after_cart'); ?>
