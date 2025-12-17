<?php
/**
 * Template Name: Blog Article
 * Template Post Type: post, page
 */

get_header();
?>
<main class="page page--blog-open">
  <section class="blog-open">
    <div class="blog-open__container">
      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
          <?php $subtitle = function_exists('get_field') ? get_field('subtitle') : ''; ?>
          <h1 class="blog-open__page-title"><?php the_title(); ?></h1>
          <?php if ($subtitle) : ?>
            <p class="content__subtitle"><?php echo esc_html($subtitle); ?></p>
          <?php endif; ?>

          <div class="blog-open__hero">
            <?php
            $hero = get_the_post_thumbnail_url(get_the_ID(), 'full');
            if ($hero) :
              ?>
              <img src="<?php echo esc_url($hero); ?>" alt="<?php the_title_attribute(); ?>" class="blog-open__hero-img">
            <?php else : ?>
              <img src="<?php echo esc_url(get_template_directory_uri() . '/img/blog-open-intro.jpg'); ?>" alt="" class="blog-open__hero-img">
            <?php endif; ?>
          </div>

          <div class="blog-open__meta">
            <span class="blog-open__meta-date"><?php echo esc_html(get_the_date('d.m.Y')); ?></span>
            <span class="blog-open__meta-sep">|</span>
            <span class="blog-open__meta-author"><?php echo esc_html(get_the_author()); ?></span>
            <?php
            $categories = get_the_category();
            if ($categories) :
              ?>
              <span class="blog-open__meta-sep">|</span>
              <?php foreach ($categories as $idx => $cat) : ?>
                <?php if ($idx > 0) : ?><span class="blog-open__meta-sep">,</span><?php endif; ?>
                <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" class="blog-open__meta-tag"><?php echo esc_html($cat->name); ?></a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <section class="blog-open__text">
            <?php the_content(); ?>
          </section>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php
get_footer();
