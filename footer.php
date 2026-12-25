<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
} 

if ( have_posts() ) {

  the_post();

  $post_id = get_the_ID();

  $cta_message = get_post_meta( $post_id, '_cta_message_id', true );
  $cta_button = get_post_meta( $post_id, '_cta_button_id', true );

  if ( $cta_message ) { ?>
    <section class="cta-strip">
      <div class="container cta-strip-inner">
        <h2><?php echo esc_html( $cta_message ); ?></h2>
        <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary"><?php echo $cta_button ? esc_html( $cta_button ) : "Contact Us"; ?> &rarr;</a>
      </div>
    </section><?php 
  }
} ?>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <!-- White Box Containing Logo & Address -->
      <div class="footer-brand-card"><?php
        if (has_custom_logo()) {
            $custom_logo_id = get_theme_mod('custom_logo');
            $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
            echo '<img src="' . esc_url($logo[0]) . '" title="' . esc_attr(get_bloginfo('name')) . '">';
        } ?>
        <div class="footer-address">
          <p><strong>11200 W. 93rd Street</strong></p>
          <p><strong>Overland Park, KS 66214</strong></p>
          <p>+1 (913) 722-0343</p>
          <p>sales@customcontrolmfr.com</p>
        </div>
      </div>
      <?php cc_menu_sitemap(); ?>
      <div class="footer-bottom">
        &copy; <?php echo date('Y'); ?> Custom Control Mfr. All Rights Reserved.
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
