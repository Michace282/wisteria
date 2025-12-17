<?php
/**
 * Default single post template.
 */

$blog_template = get_template_directory() . '/page-blog-open.php';
if (file_exists($blog_template)) {
    include $blog_template;
    return;
}

get_header();
?>
<main class="main">
    <div class="container">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
                the_title('<h1>', '</h1>');
                the_content();
            }
        }
        ?>
    </div>
</main>
<?php
get_footer();
