<?php
/**
 * Login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * @package WooCommerce\Templates
 * @version 8.1.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_customer_login_form');
?>
<div class="account-login">
  <?php if (function_exists('woocommerce_output_all_notices')) : ?>
    <div class="auth-notices"><?php woocommerce_output_all_notices(); ?></div>
  <?php endif; ?>

  <div class="account-login__col account-login__col--login">
    <h2><?php esc_html_e('Вхід', 'wisteria'); ?></h2>

    <form class="auth-form woocommerce-form woocommerce-form-login login" method="post">
      <?php do_action('woocommerce_login_form_start'); ?>

      <label class="field">
        <span class="field__label"><?php esc_html_e('Email або логін', 'wisteria'); ?></span>
        <input type="text" class="field__input" name="username" autocomplete="username"
               placeholder="<?php esc_attr_e('Email або логін', 'wisteria'); ?>"
               value="<?php echo !empty($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>">
      </label>

      <label class="field">
        <span class="field__label"><?php esc_html_e('Пароль', 'wisteria'); ?></span>
        <input class="field__input" type="password" name="password" autocomplete="current-password"
               placeholder="<?php esc_attr_e('Пароль', 'wisteria'); ?>">
      </label>

      <?php do_action('woocommerce_login_form'); ?>

      <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>

      <button type="submit" class="btn btn--primary" name="login" value="<?php esc_attr_e('Log in', 'woocommerce'); ?>">
        <?php esc_html_e('Увійти', 'wisteria'); ?>
      </button>

      <div class="auth-bottom">
        <?php if ('yes' === get_option('woocommerce_enable_myaccount_registration')) : ?>
          <a class="auth-link" href="#register"><?php esc_html_e('Ще немає акаунта?', 'wisteria'); ?></a>
        <?php endif; ?>
        <a class="auth-link" href="<?php echo esc_url(wp_lostpassword_url()); ?>"><?php esc_html_e('Забули пароль?', 'wisteria'); ?></a>
      </div>

      <?php do_action('woocommerce_login_form_end'); ?>
    </form>
  </div>

  <?php if ('yes' === get_option('woocommerce_enable_myaccount_registration')) : ?>
    <div class="account-login__col account-login__col--register" id="register">
      <h2><?php esc_html_e('Реєстрація', 'wisteria'); ?></h2>

      <form method="post" class="auth-form woocommerce-form woocommerce-form-register register">
        <?php do_action('woocommerce_register_form_start'); ?>

        <?php if ('no' === get_option('woocommerce_registration_generate_username')) : ?>
          <label class="field">
            <span class="field__label"><?php esc_html_e('Ім’я користувача', 'wisteria'); ?></span>
            <input type="text" class="field__input" name="username" autocomplete="username"
                   value="<?php echo !empty($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>">
          </label>
        <?php endif; ?>

        <label class="field">
          <span class="field__label"><?php esc_html_e('Email', 'wisteria'); ?></span>
          <input type="email" class="field__input" name="email" autocomplete="email"
                 value="<?php echo !empty($_POST['email']) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>">
        </label>

        <?php if ('no' === get_option('woocommerce_registration_generate_password')) : ?>
          <label class="field">
            <span class="field__label"><?php esc_html_e('Пароль', 'wisteria'); ?></span>
            <input type="password" class="field__input" name="password" autocomplete="new-password">
          </label>
        <?php endif; ?>

        <?php do_action('woocommerce_register_form'); ?>
        <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>

        <button type="submit" class="btn btn--primary" name="register" value="<?php esc_attr_e('Register', 'woocommerce'); ?>">
          <?php esc_html_e('Зареєструватися', 'wisteria'); ?>
        </button>
        <?php do_action('woocommerce_register_form_end'); ?>
      </form>
    </div>
  <?php endif; ?>
</div>
<?php
do_action('woocommerce_after_customer_login_form');
