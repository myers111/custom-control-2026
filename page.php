<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

while (have_posts()) : the_post();

  cc_hero_banner();

  $secondary_img = get_post_meta(get_the_ID(), '_ccmfr_secondary_image_url', true); ?>

  <section class="section-light">
    <div class="container">
      <?php if ($secondary_img) : ?>
        <div class="split-grid">
          <div class="secondary-image-box">
            <img src="<?php echo esc_url($secondary_img); ?>" alt="<?php the_title_attribute(); ?>">
          </div>
          <div class="page-copy">
            <div class="section-eyebrow">Overview &amp; Capabilities</div>
            <?php the_content(); ?>
          </div>
        </div>
      <?php else : ?>
        <div class="page-copy">
          <?php the_content(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section><?php

  cc_cta_banner();

endwhile;

get_footer();