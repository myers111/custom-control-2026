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

$hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
$parent_id = wp_get_post_parent_id( $post_id );
$cta_caption = get_post_meta( $post_id, '_cta_caption', true );
$cta_button = get_post_meta( $post_id, '_cta_button', true );

$home = 'Home';
$title = get_the_title( $post_id ); ?>

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <?php if ( strcasecmp( $home, $title ) !== 0 ) : ?>
        <div class="breadcrumb">
          <?php echo esc_html( $home ); ?> /
          <?php if ( $parent_id ) : ?>
            <?php echo esc_html( get_the_title( $parent_id ) ); ?> /
          <?php endif; ?>
          <span><?php echo esc_html( $title ); ?></span>
        </div>
      <?php endif; ?>
      <?php if ( $cta_caption ) : ?>
        <h1><?php echo esc_html( $cta_caption ); ?></h1>
      <?php endif; ?>
      <?php if ( has_excerpt() ) : ?>
        <p><?php echo esc_html( get_the_excerpt() ); ?></p>
      <?php endif; ?>
      <?php if ($cta_button) : ?>
        <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary"><?php echo $cta_button; ?> &rarr;</a>
      <?php endif; ?>
    </div>
  </div>
</section>
