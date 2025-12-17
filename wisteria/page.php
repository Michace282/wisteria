<?php
get_header();
?>
<main class="main">
  <div class="container content">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('content__article'); ?>>
        <?php
        $subtitle = function_exists('get_field') ? get_field('subtitle') : '';
        ?>
        <h1 class="content__title"><?php the_title(); ?></h1>
        <?php if ($subtitle) : ?>
          <p class="content__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
        <div class="content__body">
          <?php the_content(); ?>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>
<?php
get_footer();
