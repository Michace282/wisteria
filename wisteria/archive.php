<?php
/**
 * Archive template (categories, tags, dates).
 */

get_header();

$title       = get_the_archive_title();
$description = get_the_archive_description();
?>
<main class="page page--blog">
  <section class="blog">
    <div class="container">
      <h1 class="blog__title"><?php echo esc_html($title); ?></h1>
      <?php if ($description) : ?>
        <div class="blog__description"><?php echo wp_kses_post($description); ?></div>
      <?php endif; ?>

      <div class="blog__grid">
        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <?php
            $categories  = get_the_category();
            $category    = $categories ? $categories[0]->name : '';
            $image_url   = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $fallback    = get_template_directory_uri() . '/img/news-1.jpg';
            $display_url = $image_url ?: $fallback;
            ?>
            <article class="news-card-page">
              <div class="news-card-page__image-wrap">
                <a href="<?php the_permalink(); ?>">
                  <img src="<?php echo esc_url($display_url); ?>" alt="<?php the_title_attribute(); ?>" class="news-card-page__image">
                </a>
              </div>

              <div class="news-card-page__meta">
                <span class="news-card-page__meta-date"><?php echo esc_html(get_the_date('d.m.Y')); ?></span>
                <span class="news-card-page__meta-separator">|</span>
                <span class="news-card-page__meta-author"><?php echo esc_html(get_the_author()); ?></span>
                <?php if ($category) : ?>
                  <span class="news-card-page__meta-separator">|</span>
                  <span class="news-card-page__meta-tag"><?php echo esc_html($category); ?></span>
                <?php endif; ?>
              </div>

              <h3 class="news-card-page__title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>

              <p class="news-card-page__excerpt">
                <?php echo esc_html(get_the_excerpt()); ?>
              </p>

              <a href="<?php the_permalink(); ?>" class="news-card-page__more"><?php echo esc_html(wisteria_translate('Переглянути все')); ?> →</a>
            </article>
          <?php endwhile; ?>
        <?php else : ?>
          <p><?php esc_html_e('Статті скоро з’являться.', 'wisteria'); ?></p>
        <?php endif; ?>
      </div>

      <?php wisteria_render_pagination(); ?>
    </div>
  </section>
</main>
<?php
get_footer();
