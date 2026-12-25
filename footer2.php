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

$cta_message = get_post_meta( $post->ID, '_cta_message_id', true );
$cta_button = $cta_message ? get_post_meta( $post->ID, '_cta_button_id', true ) : '';

if ( $cta_message ) { ?>
  <section class="cta-strip">
    <div class="container cta-strip-inner">
      <h2><?php echo esc_html( $cta_message ); ?></h2>
      <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary"><?php $cta_button ? echo esc_url( $cta_button ) : 'Contact Us' ?></a>
    </div>
  </section><?php 
} ?>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <!-- White Box Containing Logo & Address -->
      <div class="footer-brand-card">
        <?php
        if (has_custom_logo()) {
            $custom_logo_id = get_theme_mod('custom_logo');
            $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
            echo '<img src="' . esc_url($logo[0]) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
        }
        ?>
        <div class="footer-address">
          <p><strong>Overland Park, KS &bull; Headquarters</strong></p>
          <p>+1 (800) 995-9999</p>
          <p>sales@customcontrolmfr.com</p>
          <p>UL 508A / 698A Listed Panel Shop</p>
        </div>
      </div>

      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/services/engineering')); ?>">Engineering</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/programming')); ?>">Programming</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/assembly-packaging')); ?>">Assembly &amp; Packaging</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/network-design')); ?>">Network Design</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/project-administration')); ?>">Project Administration</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/field-commissioning')); ?>">Field Commissioning</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Industries</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/industries/aviation-fueling')); ?>">Aviation Fueling</a></li>
          <li><a href="<?php echo esc_url(home_url('/industries/equipment-centers')); ?>">Equipment Centers</a></li>
          <li><a href="<?php echo esc_url(home_url('/industries/food-processing')); ?>">Food Processing</a></li>
          <li><a href="<?php echo esc_url(home_url('/industries/natural-gas')); ?>">Natural Gas</a></li>
          <li><a href="<?php echo esc_url(home_url('/industries/microgrid')); ?>">Microgrid</a></li>
          <li><a href="<?php echo esc_url(home_url('/industries/power')); ?>">Power</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>About Us</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/about-us')); ?>">Our Facility &amp; Team</a></li>
          <li><a href="<?php echo esc_url(home_url('/about-us')); ?>">UL 508A Certifications</a></li>
          <li><a href="<?php echo esc_url(home_url('/about-us')); ?>">Quality &amp; FAT Testing</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Contact Us</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/contact-us')); ?>">Submit an RFQ</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact-us')); ?>">Engineering Inquiry</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      &copy; <?php echo date('Y'); ?> Custom Control Mfr. All Rights Reserved.
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
