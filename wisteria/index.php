<?php
get_header();
?>
<main class="main">
  <div class="container content">
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('content__article'); ?>>
          <h1 class="content__title"><?php the_title(); ?></h1>
          <div class="content__body">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p><?php esc_html_e('No content found.', 'wisteria'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php
get_footer();
