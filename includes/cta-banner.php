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

$cta_message = get_post_meta( $post_id, '_cta_message', true );

if ( $cta_message ) :

  $cta_button = get_post_meta( $post_id, '_cta_button', true ); ?>

  <section class="cta-strip">
    <div class="container cta-strip-inner">
      <h2><?php echo esc_html( $cta_message ); ?></h2>
      <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary"><?php echo $cta_button ? esc_html( $cta_button ) : "Contact Us"; ?> &rarr;</a>
    </div>
  </section><?php

endif;