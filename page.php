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

cc_get_hero_banner();

while (have_posts()) : the_post();

    $hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : '';
    $secondary_img = get_post_meta(get_the_ID(), '_ccmfr_secondary_image_url', true);
    $parent_id = wp_get_post_parent_id(get_the_ID()); ?>

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url($hero_bg) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <div class="breadcrumb">
        Home /
        <?php if ($parent_id) : ?>
          <?php echo esc_html(get_the_title($parent_id)); ?> /
        <?php endif; ?>
        <span><?php the_title(); ?></span>
      </div>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
      <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary">Discuss Your Project &rarr;</a>
    </div>
  </div>
</section>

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

endwhile;

get_footer();