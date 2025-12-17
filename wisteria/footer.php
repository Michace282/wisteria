<footer class="site-footer">

      <!-- ===================ФУТЕР=================== -->
<section class="footer-instagram">
          <div class="container footer-instagram__container">
  
              <div class="footer-instagram__label">
                  Instagram
              </div>
  
              <div class="footer-instagram__list">
                <?php
                $instagram_items = wisteria_option('instagram_gallery');
                $fallback_images = [
                    'instagram-0.jpg',
                    'instagram-1.jpg',
                    'instagram-2.jpg',
                    'instagram-3.jpg',
                    'instagram-4.jpg',
                    'instagram-5.jpg',
                ];

                if ($instagram_items && is_array($instagram_items)) :
                    foreach ($instagram_items as $item) :
                        $image      = $item['image'] ?? '';
                        $image_url  = '';
                        $image_id   = is_array($image) && isset($image['ID']) ? $image['ID'] : (is_numeric($image) ? (int) $image : 0);
                        $image_url  = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : ($image['url'] ?? '');
                        $image_link = $item['link'] ?? '';

                        if (!$image_url) {
                            continue;
                        }
                        ?>
                        <a href="<?php echo $image_link ? esc_url($image_link) : '#'; ?>" class="footer-instagram__item">
                            <img src="<?php echo esc_url($image_url); ?>" alt="" class="footer-instagram__img">
                        </a>
                        <?php
                    endforeach;
                else :
                    foreach ($fallback_images as $filename) :
                        ?>
                        <a href="#" class="footer-instagram__item">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/' . $filename); ?>" alt="" class="footer-instagram__img">
                        </a>
                        <?php
                    endforeach;
                endif;
                ?>
              </div>
          </div>
      </section>
  
      <!-- =================== ОСНОВНАЯ ЧАСТЬ ФУТЕРА =================== -->
      <div class="container site-footer__top">
  
          <div class="site-footer__col site-footer__col--logo">
              <div class="footer-logo">
                  <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Wisteria home', 'wisteria'); ?>">
                    <?php if (function_exists('has_custom_logo') && has_custom_logo()) : ?>
                      <?php
                      $logo_id = get_theme_mod('custom_logo');
                      echo wp_get_attachment_image($logo_id, 'full', false, ['class' => 'footer-logo__img']);
                      ?>
                    <?php else : ?>
                      <img src="<?php echo esc_url(get_template_directory_uri() . '/img/logo-wisteria.png'); ?>" alt="<?php bloginfo('name'); ?>" class="footer-logo__img">
                    <?php endif; ?>
                  </a>
              </div>
              <p class="site-footer__text">
                  Профессиональная косметика и<br>
                  препараты для эстетической медицины.
              </p>
          </div>
  
          <div class="site-footer__col">
              <div class="footer-title">Онлайн-магазин</div>
              <ul class="footer-menu">
                  <li><a href="#">Мезопрепараты</a></li>
                  <li><a href="#">Филлеры</a></li>
                  <li><a href="#">Ботулотоксины</a></li>
                  <li><a href="#">Препараты для волос</a></li>
                  <li><a href="#">Альгинатные маски</a></li>
                  <li><a href="#">Витаминные комплексы</a></li>
              </ul>
          </div>
  
          <div class="site-footer__col">
              <div class="footer-title">Про компанию</div>
              <ul class="footer-menu">
                  <li><a href="#">Контакты</a></li>
                  <li><a href="#">Партнёрам</a></li>
                  <li><a href="#">Бренды</a></li>
                  <li><a href="#">Блог</a></li>
                  <li><a href="#">Реквизиты и оферта</a></li>
              </ul>
          </div>
  
          <div class="site-footer__col site-footer__col--account">
              <div class="footer-title">Личный кабинет</div>
              <ul class="footer-menu">
                  <li><a href="#" data-open-auth="login">Вход</a></li>
                  <li><a href="#" data-open-auth="register">Регистрация</a></li>
                  <li><a href="<?php echo esc_url(function_exists('wc_get_account_endpoint_url') ? wc_get_account_endpoint_url('orders') : '#'); ?>">Мои заказы</a></li>
                  <li><a href="<?php echo esc_url(home_url('/wishlist/')); ?>">Избранное</a></li>
                  <li><a href="#" data-open-auth="reset">Забули пароль?</a></li>
              </ul>
  
              <div class="footer-social">
                  <?php
                  $footer_socials = wisteria_option('footer_social_links');
                  if ($footer_socials && is_array($footer_socials)) :
                      foreach ($footer_socials as $social) :
                          $label = $social['label'] ?? '';
                          $url   = $social['url'] ?? '';
                          if (!$label || !$url) {
                              continue;
                          }
                          ?>
                          <a href="<?php echo esc_url($url); ?>" class="footer-social__item"><?php echo esc_html($label); ?></a>
                          <?php
                      endforeach;
                  else :
                      ?>
                      <a href="#" class="footer-social__item">VK</a>
                      <a href="#" class="footer-social__item">IG</a>
                      <a href="#" class="footer-social__item">YT</a>
                  <?php endif; ?>
              </div>
  
              <div class="footer-payments">
                <?php
                $payment_icons = wisteria_option('footer_payment_icons');
                if ($payment_icons && is_array($payment_icons)) :
                    foreach ($payment_icons as $icon) :
                        $img      = $icon['image'] ?? '';
                        $image_id = is_array($img) && isset($img['ID']) ? (int) $img['ID'] : (is_numeric($img) ? (int) $img : 0);
                        $img_url  = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : ($img['url'] ?? '');
                        $link     = $icon['link'] ?? '';
                        if (!$img_url) {
                            continue;
                        }
                        ?>
                        <a class="pay-img-btn" href="<?php echo $link ? esc_url($link) : '#'; ?>">
                            <img src="<?php echo esc_url($img_url); ?>" alt="">
                        </a>
                        <?php
                    endforeach;
                else :
                    ?>
                    <span class="pay-img-btn">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/apple-pay.png'); ?>" alt="">
                    </span>
                    <span class="pay-img-btn">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/google-pay.png'); ?>" alt="">
                    </span>
                <?php endif; ?>
              </div>
              </div>
  
      </div>
  
      <!-- =================== НИЖНЯЯ ЧАСТЬ =================== -->
      <div class="site-footer__bottom">
          <div class="container site-footer__bottom-inner">
              <?php
              $privacy_link = wisteria_option('footer_privacy_link');
              if ($privacy_link) {
                  $privacy_url = is_numeric($privacy_link) ? get_permalink($privacy_link) : $privacy_link;
              } else {
                  $privacy_url = '#';
              }
              ?>
              <a href="<?php echo esc_url($privacy_url); ?>" class="site-footer__privacy"><?php echo esc_html(wisteria_translate('Політика конфіденційності')); ?></a>
              <div class="site-footer__copy">
                  © <span data-current-year><?php echo esc_html(gmdate('Y')); ?></span> WISTERIA
              </div>
          </div>
      </div>
    </footer>

<?php if (!is_user_logged_in()) : ?>
<!-- AUTH MODAL -->
<div class="modal" id="authModal" aria-hidden="true">
  <div class="modal__overlay" data-close-modal></div>

  <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="authModalTitle" tabindex="-1">
    <button class="modal__close" type="button" aria-label="Закрити" data-close-modal>×</button>

    <div class="auth-tabs" role="tablist" aria-label="Авторизація">
      <button class="auth-tabs__btn" type="button" role="tab"
              aria-selected="true" aria-controls="authPanelLogin" id="authTabLogin"
              data-auth-tab="login">Вхід</button>

      <button class="auth-tabs__btn" type="button" role="tab"
              aria-selected="false" aria-controls="authPanelRegister" id="authTabRegister"
              data-auth-tab="register">Реєстрація</button>

      <button class="auth-tabs__btn" type="button" role="tab"
              aria-selected="false" aria-controls="authPanelReset" id="authTabReset"
              data-auth-tab="reset">Відновлення</button>
    </div>

    <h2 class="auth-title" id="authModalTitle">Реєстрація</h2>
    <p class="auth-subtitle">Косметолог</p>

    <?php if (function_exists('woocommerce_output_all_notices')) : ?>
      <div class="auth-notices">
        <?php woocommerce_output_all_notices(); ?>
      </div>
    <?php endif; ?>

    <div class="auth-panels">
      <section class="auth-panel" id="authPanelLogin" role="tabpanel" aria-labelledby="authTabLogin" hidden>
        <?php wisteria_auth_login_form(); ?>
        <div class="auth-bottom">
          <a class="auth-link" href="#" data-auth-switch="register">Ще не маєте акаунта?</a>
          <a class="auth-link" href="#" data-auth-switch="reset">Забули пароль?</a>
        </div>
      </section>


      <section class="auth-panel" id="authPanelRegister" role="tabpanel" aria-labelledby="authTabRegister">
        <?php wisteria_auth_register_form(); ?>
        <div class="auth-bottom">
          <a class="auth-link" href="#" data-auth-switch="login">Уже є акаунт?</a>
          <a class="auth-link" href="#" data-auth-switch="reset">Забули пароль?</a>
        </div>
      </section>

      <section class="auth-panel" id="authPanelReset" role="tabpanel" aria-labelledby="authTabReset" hidden>
        <?php wisteria_auth_reset_form(); ?>
        <div class="auth-bottom">
          <a class="auth-link" href="#" data-auth-switch="login">Повернутися до входу</a>
          <a class="auth-link" href="#" data-auth-switch="register">Створити акаунт</a>
        </div>
      </section>
    </div>
  </div>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
