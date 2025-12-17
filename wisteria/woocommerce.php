<?php
get_header();
?>
<main class="main">
  <div class="container">
    <?php
    if (function_exists('woocommerce_content')) {
        woocommerce_content();
    }
    ?>
  </div>
</main>
<?php
get_footer();
