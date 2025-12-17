<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * @package WooCommerce\Templates
 */

defined('ABSPATH') || exit;

get_header();

$menu_items = wc_get_account_menu_items();
$icons      = [
    'dashboard'        => '📄',
    'orders'           => '👜',
    'downloads'        => '⬇️',
    'edit-address'     => '📍',
    'payment-methods'  => '💳',
    'edit-account'     => '✏️',
    'customer-logout'  => '⟵',
];

$active_endpoint = function_exists('WC') && isset(WC()->query) ? WC()->query->get_current_endpoint() : '';
$active_label    = $menu_items[$active_endpoint] ?? __('Дані професіонала', 'wisteria');
?>
<main class="account-page">
  <div class="container account-container">
    <h1 class="account-title"><?php esc_html_e('Особистий кабінет', 'wisteria'); ?></h1>

    <button class="account-mobile-trigger" type="button" data-account-menu-open aria-label="<?php esc_attr_e('Відкрити меню', 'wisteria'); ?>">
      <span class="account-mobile-trigger__left">
        <span class="account-mobile-trigger__icon" aria-hidden="true">📄</span>
        <span class="account-mobile-trigger__text"><?php echo esc_html($active_label); ?></span>
      </span>
      <span class="account-mobile-trigger__chev" aria-hidden="true">⌄</span>
    </button>

    <section class="account-layout">
      <aside class="account-nav">
        <div class="account-nav__card">
          <?php foreach ($menu_items as $endpoint => $label) : ?>
            <?php
            $icon = $icons[$endpoint] ?? '•';
            $url  = wc_get_account_endpoint_url($endpoint);
            $classes = trim('account-nav__item ' . wc_get_account_menu_item_classes($endpoint));
            ?>
            <a class="<?php echo esc_attr($classes); ?>" href="<?php echo esc_url($url); ?>">
              <span class="account-nav__ico" aria-hidden="true"><?php echo esc_html($icon); ?></span>
              <?php echo esc_html($label); ?>
            </a>
          <?php endforeach; ?>

          <a class="account-nav__item" href="<?php echo esc_url(home_url('/wishlist/')); ?>">
            <span class="account-nav__ico" aria-hidden="true">♡</span>
            <?php esc_html_e('Список бажань', 'wisteria'); ?>
          </a>
        </div>
      </aside>

      <div class="account-content">
        <?php
        do_action('woocommerce_account_content');
        ?>
      </div>
    </section>
  </div>
</main>
<?php
get_footer();
