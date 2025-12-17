<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" id="siteHeader">
    <div class="header-top">
      <div class="container header-top__inner">
        <?php if (function_exists('has_custom_logo') && has_custom_logo()) : ?>
          <?php
          $logo_id = get_theme_mod('custom_logo');
          $logo    = wp_get_attachment_image($logo_id, 'full', false, ['class' => 'header-logo__img']);
          ?>
          <a class="header-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Wisteria home', 'wisteria'); ?>">
            <?php echo $logo; ?>
          </a>
        <?php else : ?>
          <a class="header-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Wisteria home', 'wisteria'); ?>">
            <img class="header-logo__img" src="<?php echo esc_url(get_template_directory_uri() . '/img/logo-wisteria.png'); ?>" alt="<?php bloginfo('name'); ?>">
          </a>
        <?php endif; ?>
  
        <form class="header-search header-search--desktop" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search">
          <label class="sr-only" for="q-desktop">Search</label>
          <input
            id="q-desktop"
            class="header-search__input"
            type="search"
            name="s"
            data-i18n-placeholder="search_placeholder"
            placeholder="<?php echo esc_attr(wisteria_translate('Пошук')); ?>"
            autocomplete="off"
            value="<?php echo esc_attr(get_search_query()); ?>"
          >
          <button class="header-search__btn" type="submit" aria-label="Search">
            <span class="header-search__btn-icon" aria-hidden="true">🔍</span>
          </button>
        </form>
  
        <div class="header-controls">
          <div class="lang-switch" aria-label="Language switch">
            <?php if (function_exists('pll_the_languages')) : ?>
              <?php $languages = pll_the_languages(['raw' => 1]); ?>
              <?php if ($languages) : ?>
                <?php $first = true; ?>
                <?php foreach ($languages as $lang) : ?>
                  <?php if (!$first) : ?>
                    <span class="lang-switch__divider" aria-hidden="true">|</span>
                  <?php endif; ?>
                  <?php $first = false; ?>
                  <a
                    class="lang-switch__btn <?php echo $lang['current_lang'] ? 'lang-switch__btn--active' : ''; ?>"
                    href="<?php echo esc_url($lang['url']); ?>"
                    lang="<?php echo esc_attr($lang['slug']); ?>"
                    data-lang="<?php echo esc_attr($lang['slug']); ?>"
                  ><?php echo esc_html($lang['name']); ?></a>
                <?php endforeach; ?>
              <?php else : ?>
                <button
                  type="button"
                  class="lang-switch__btn lang-switch__btn--active"
                  data-lang="ua"
                  data-i18n="lang_ua"
                >укр</button>

                <span class="lang-switch__divider" aria-hidden="true">|</span>

                <button
                  type="button"
                  class="lang-switch__btn"
                  data-lang="en"
                  data-i18n="lang_en"
                >eng</button>
              <?php endif; ?>
            <?php else : ?>
              <button
                type="button"
                class="lang-switch__btn lang-switch__btn--active"
                data-lang="ua"
                data-i18n="lang_ua"
              >укр</button>
    
              <span class="lang-switch__divider" aria-hidden="true">|</span>
    
              <button
                type="button"
                class="lang-switch__btn"
                data-lang="en"
                data-i18n="lang_en"
              >eng</button>
            <?php endif; ?>
          </div>
  
          <div class="header-icons" aria-label="User actions">
            <?php if (function_exists('wc_get_page_permalink')) : ?>
              <a class="header-icon" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" aria-label="<?php esc_attr_e('Account', 'wisteria'); ?>">
                <span class="header-icon__glyph">👤</span>
              </a>
            <?php else : ?>
              <button class="header-icon" type="button" aria-label="<?php esc_attr_e('Account', 'wisteria'); ?>" data-open-auth="login">
                <span class="header-icon__glyph">👤</span>
              </button>
            <?php endif; ?>
  
            <a class="header-icon" href="<?php echo esc_url(home_url('/wishlist/')); ?>" aria-label="<?php esc_attr_e('Favorites', 'wisteria'); ?>">
              <span class="header-icon__glyph" aria-hidden="true">♡</span>
            </a>
            
  
            <a class="header-icon header-icon--cart" href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>" aria-label="<?php esc_attr_e('Cart', 'wisteria'); ?>">
              <span class="header-icon__glyph" aria-hidden="true">🛍</span>
              <span class="header-icon__badge" aria-label="Cart items"><?php echo function_exists('WC') && WC()->cart ? intval(WC()->cart->get_cart_contents_count()) : 0; ?></span>
            </a>
            
  
            <button class="header-burger header-burger--desktop" type="button" aria-label="Menu" aria-expanded="false" aria-controls="headerNav">
              <span class="burger-lines" aria-hidden="true">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
                <span class="burger-line"></span>
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>
  
    <div class="header-pinkbar">
      <div class="container header-pinkbar__inner">
        <button class="header-burger header-burger--mobile" type="button" aria-label="Menu" aria-expanded="false" aria-controls="headerNav">
          <span class="burger-lines" aria-hidden="true">
            <span class="burger-line"></span>
            <span class="burger-line"></span>
            <span class="burger-line"></span>
          </span>
        </button>
  
        <form class="header-search header-search--mobile" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search">
          <label class="sr-only" for="q-mobile">Search</label>
          <input
            id="q-mobile"
            class="header-search__input header-search__input--mobile"
            type="search"
            name="s"
            data-i18n-placeholder="search_placeholder"
            placeholder="<?php echo esc_attr(wisteria_translate('Пошук')); ?>"
            autocomplete="off"
            value="<?php echo esc_attr(get_search_query()); ?>"
          >
          <button class="header-search__btn header-search__btn--mobile" type="submit" aria-label="Search">
            <span class="header-search__btn-icon" aria-hidden="true">🔍</span>
          </button>
        </form>
      </div>
    </div>
  
    <nav class="header-nav" id="headerNav" aria-label="Primary navigation">
      <div class="container">
        <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => '',
          'menu_class'     => 'header-nav__list',
          'fallback_cb'    => 'wisteria_primary_menu_fallback',
        ]);
        ?>
      </div>
    </nav>
  </header>
