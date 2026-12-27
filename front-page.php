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

$hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : ''; ?>

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url($hero_bg) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <h1>Turnkey Industrial Controls, Custom Panels &amp; Modular Power Buildings</h1>
      <p>From precision PLC/SCADA integration to fully outfitted portable E-Houses with MCCs and switchgear—engineered, built, and tested under one roof.</p>
      <a href="<?php echo esc_url(home_url('/services/engineering')); ?>" class="btn-primary">Explore Our Capabilities &rarr;</a>
    </div>
  </div>
</section>

<div class="trust-strip">
  <div class="container">
    <span>&#10003; UL 508A / 698A Listed Panel Shop</span>
    <span>&#10003; Custom E-House &amp; Switchgear Integration</span>
    <span>&#10003; Multi-Platform PLC &amp; SCADA Programming</span>
  </div>
</div>

<section class="section-light">
  <div class="container">
    <div class="section-eyebrow">Core Capabilities</div>
    <h2 class="section-title">Single-Source Automation &amp; Power Distribution</h2>

    <div class="cards-grid-3">
      <div class="industrial-card">
        <div>
          <h3>Custom Control Panels</h3>
          <p>UL-listed PLC, relay, and VFD enclosures engineered and wired for maximum reliability and clean field maintenance.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/services/assembly-packaging')); ?>" class="card-link">View Panel Assembly &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>SCADA &amp; PLC Programming</h3>
          <p>Custom automation architecture, HMI interfaces, and real-time telemetry across Rockwell, Siemens, Ignition, and AVEVA platforms.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/services/programming')); ?>" class="card-link">Explore Programming &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>Modular Equipment Centers</h3>
          <p>Turnkey construction management of portable metal enclosures pre-integrated with MCC lineups, switchgear, and HVAC.</p>
        </div>
        <a href="<?php echo esc_url(home_url('/industries/equipment-centers')); ?>" class="card-link">See Equipment Centers &rarr;</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer();

