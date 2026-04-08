<?php
/**
 * Default Index Template (required by WordPress)
 * フロントページは front-page.php が使用されます
 */
get_header();
?>

  <section class="page-hero">
    <div class="floating-shape floating-shape--1"></div>
    <div class="floating-shape floating-shape--2"></div>
    <div class="container">
      <h1 class="page-hero__title fade-in"><?php the_title(); ?></h1>
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width: 800px;">
      <div class="fade-in" style="color: var(--color-text-secondary); line-height: 2; font-size: 0.9375rem;">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
