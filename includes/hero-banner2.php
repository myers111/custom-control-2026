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

$post_id = get_the_ID();

$hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url($post_id, 'full') : '';
$parent_id = wp_get_post_parent_id($post_id);

$replace_map = ['-' => ' ', '_' => ' '];

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url($hero_bg) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <div class="breadcrumb">
        Home /
        <?php if ($parent_id) : ?>
          <?php echo esc_html( strtr( get_post_field( 'post_name', $parent_id ), $replace_map ) ); ?> /
        <?php endif; ?>
        <span><?php strtr( get_post_field( 'post_name', $post_id ), $replace_map ); ?></span>
      </div>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
      <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary">Discuss Your Project &rarr;</a>
    </div>
  </div>
</section>
