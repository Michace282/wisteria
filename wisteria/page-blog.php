<?php
/**
 * Template Name: Blog Listing
 */

get_header();

$page_title = get_the_title(get_queried_object_id());
$paged      = max(1, (int) get_query_var('paged'));
$posts_q    = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 9,
    'paged'          => $paged,
]);
?>
<main class="page page--blog">
  <section class="blog">
    <div class="container">
      <h1 class="blog__title"><?php echo esc_html($page_title); ?></h1>

      <div class="blog__grid">
        <?php if ($posts_q->have_posts()) : ?>
          <?php while ($posts_q->have_posts()) : $posts_q->the_post(); ?>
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

      <?php wisteria_render_pagination($posts_q); ?>
      <?php wp_reset_postdata(); ?>
    </div>
  </section>
</main>
<?php
get_footer();
