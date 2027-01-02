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
    </div>
    <div class="footer-bottom">
      &copy; <?php echo date('Y'); ?> Custom Control Mfr. All Rights Reserved.
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
