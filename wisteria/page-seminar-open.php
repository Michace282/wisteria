<?php
/**
 * Template Name: Seminar Detail
 */

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();

        $subtitle          = function_exists('get_field') ? get_field('seminar_subtitle') : '';
        $gallery           = function_exists('get_field') ? get_field('seminar_gallery') : [];
        $date              = function_exists('get_field') ? get_field('seminar_date') : '';
        $time              = function_exists('get_field') ? get_field('seminar_time') : '';
        $location          = function_exists('get_field') ? get_field('seminar_location') : '';
        $price             = function_exists('get_field') ? get_field('seminar_price') : '';
        $program           = function_exists('get_field') ? get_field('seminar_program') : [];
        $outcomes          = function_exists('get_field') ? get_field('seminar_outcomes') : [];
        $audience          = function_exists('get_field') ? get_field('seminar_audience') : '';
        $speaker_name      = function_exists('get_field') ? get_field('seminar_speaker_name') : '';
        $speaker_role      = function_exists('get_field') ? get_field('seminar_speaker_role') : '';
        $speaker_photo     = function_exists('get_field') ? get_field('seminar_speaker_photo') : '';
        $cta_label         = function_exists('get_field') ? get_field('seminar_cta_label') : '';
        $cta_link          = function_exists('get_field') ? get_field('seminar_cta_link') : '';
        $payment_label     = function_exists('get_field') ? get_field('seminar_payment_label') : '';
        $payment_link      = function_exists('get_field') ? get_field('seminar_payment_link') : '';
        $fallback_gallery  = [
            get_template_directory_uri() . '/img/seminar-open-1.jpg',
            get_template_directory_uri() . '/img/seminar-open-2.jpg',
            get_template_directory_uri() . '/img/seminar-open-3.jpg',
        ];
        ?>
        <main class="page page--seminar-open">
          <section class="seminar-open">
            <div class="seminar-open__container">

              <div class="seminar-open__gallery">
                <?php
                $display_gallery = [];
                if ($gallery && is_array($gallery)) {
                    foreach ($gallery as $image) {
                        $display_gallery[] = $image['url'] ?? '';
                    }
                } else {
                    $display_gallery = $fallback_gallery;
                }

                foreach ($display_gallery as $idx => $url) :
                    if (!$url) {
                        continue;
                    }
                    ?>
                    <img class="seminar-open__photo" src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr(get_the_title() . ' photo ' . ($idx + 1)); ?>">
                <?php endforeach; ?>
              </div>

              <h1 class="seminar-open__title"><?php the_title(); ?></h1>
              <?php if ($subtitle) : ?>
                <p class="seminar-open__subtitle"><?php echo esc_html($subtitle); ?></p>
              <?php endif; ?>

              <div class="seminar-open__info">
                <div class="seminar-open__info-left">
                  <?php if ($date) : ?>
                    <div class="seminar-open__info-item">📅 <?php echo esc_html($date); ?></div>
                  <?php endif; ?>
                  <?php if ($time) : ?>
                    <div class="seminar-open__info-item">🕘 <?php echo esc_html($time); ?></div>
                  <?php endif; ?>
                  <?php if ($location) : ?>
                    <div class="seminar-open__info-item">📍 <?php echo esc_html($location); ?></div>
                  <?php endif; ?>
                </div>

                <?php if ($price) : ?>
                  <div class="seminar-open__price">
                    <span class="seminar-open__price-icon">💰</span>
                    <span class="seminar-open__price-text"><?php echo esc_html($price); ?></span>
                  </div>
                <?php endif; ?>
              </div>

              <div class="seminar-open__content">

                <div class="seminar-program">
                  <h2 class="seminar-program__title"><?php esc_html_e('ПРОГРАМА СЕМІНАРУ:', 'wisteria'); ?></h2>

                  <?php if ($program && is_array($program)) : ?>
                    <div class="seminar-program__block">
                      <ul class="seminar-program__list">
                        <?php foreach ($program as $item) : ?>
                          <?php if (empty($item['item'])) {
                              continue;
                          } ?>
                          <li><?php echo esc_html($item['item']); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php else : ?>
                    <p><?php esc_html_e('Програма буде додана найближчим часом.', 'wisteria'); ?></p>
                  <?php endif; ?>

                  <?php if ($audience) : ?>
                    <p class="seminar-program__note">
                      <?php echo esc_html($audience); ?>
                    </p>
                  <?php endif; ?>

                  <?php if ($outcomes && is_array($outcomes)) : ?>
                    <div class="seminar-program__block">
                      <h3 class="seminar-program__label"><?php esc_html_e('Що ви отримаєте:', 'wisteria'); ?></h3>
                      <ul class="seminar-program__list">
                        <?php foreach ($outcomes as $item) : ?>
                          <?php if (empty($item['item'])) {
                              continue;
                          } ?>
                          <li><?php echo esc_html($item['item']); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>
                </div>

                <aside class="seminar-speaker">
                  <div class="seminar-speaker__photo-wrap">
                    <?php
                    $speaker_url = '';
                    if (is_array($speaker_photo) && isset($speaker_photo['url'])) {
                        $speaker_url = $speaker_photo['url'];
                    } elseif (is_numeric($speaker_photo)) {
                        $speaker_url = wp_get_attachment_image_url((int) $speaker_photo, 'medium');
                    }

                    if ($speaker_url) :
                      ?>
                      <img class="seminar-speaker__photo" src="<?php echo esc_url($speaker_url); ?>" alt="<?php echo esc_attr($speaker_name ?: get_the_title()); ?>">
                    <?php else : ?>
                      <img class="seminar-speaker__photo" src="<?php echo esc_url(get_template_directory_uri() . '/img/seminar-1.png'); ?>" alt="">
                    <?php endif; ?>
                  </div>

                  <?php if ($speaker_name) : ?>
                    <div class="seminar-speaker__name"><?php echo esc_html($speaker_name); ?></div>
                  <?php endif; ?>
                  <?php if ($speaker_role) : ?>
                    <div class="seminar-speaker__role"><?php echo esc_html($speaker_role); ?></div>
                  <?php endif; ?>

                  <?php if ($cta_label || $cta_link) : ?>
                    <a class="seminar-speaker__btn seminar-speaker__btn--primary" href="<?php echo $cta_link ? esc_url($cta_link) : '#'; ?>">
                      <?php echo esc_html($cta_label ?: __('Зареєструватися', 'wisteria')); ?>
                    </a>
                  <?php endif; ?>
                  <?php if ($payment_label || $payment_link) : ?>
                    <a class="seminar-speaker__btn seminar-speaker__btn--secondary" href="<?php echo $payment_link ? esc_url($payment_link) : '#'; ?>">
                      <?php echo esc_html($payment_label ?: __('Перейти до оплати', 'wisteria')); ?>
                    </a>
                  <?php endif; ?>
                </aside>

              </div>

              <div class="seminar-open__body">
                <?php the_content(); ?>
              </div>
            </div>
          </section>
        </main>
        <?php
    endwhile;
endif;

get_footer();
