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

$hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
$industry_items = cc_get_submenu_items( 'Industries' );
$service_items  = cc_get_submenu_items( 'Services' );
?>

<!-- Hero Section -->
<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <h1>Turnkey Industrial Controls, Custom Panels &amp; Modular Power Buildings</h1>
      <p>From precision PLC/SCADA integration to fully outfitted portable E-Houses with MCCs and switchgear—engineered, built, and tested under one roof.</p>
      <a href="<?php echo esc_url( home_url( '/services/engineering' ) ); ?>" class="btn-primary">Explore Our Capabilities &rarr;</a>
    </div>
  </div>
</section>

<!-- Trust Strip -->
<div class="trust-strip">
  <div class="container">
    <span>&#10003; UL 508A Listed Panel Shop</span>
    <span>&#10003; Custom E-House &amp; Switchgear Integration</span>
    <span>&#10003; Multi-Platform PLC &amp; SCADA Programming</span>
  </div>
</div>

<!-- Core Capabilities Section -->
<section class="section-light">
  <div class="container">
    <div class="section-eyebrow">Our Core Capabilities</div>
    <h2 class="section-title">Single-Source Industrial Control &amp; Power Integration</h2>

    <div class="cards-grid-3">
      <div class="industrial-card">
        <div>
          <h3>Custom Control Panels</h3>
          <p>UL 508A and UL 698A intrinsically safe control panels, custom HMI consoles, and motor control centers engineered for hazardous environments.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/assembly-packaging' ) ); ?>" class="card-link">Panel Engineering &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>SCADA &amp; PLC Programming</h3>
          <p>Multi-platform automation logic (Ignition, Rockwell, Siemens, AVEVA) featuring real-time data acquisition, alarming, and HMI design.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/programming' ) ); ?>" class="card-link">Automation Services &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>Modular Equipment Centers</h3>
          <p>Pre-fabricated, climate-controlled portable power houses and skids, pre-integrated with MCCs, low/medium voltage switchgear, and PLC systems.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/industries/equipment-centers' ) ); ?>" class="card-link">Explore Modular Centers &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- Dynamic Industries & Services Section -->
<?php if ( ! empty( $industry_items ) || ! empty( $service_items ) ) : ?>
<section class="section-dark">
  <div class="container">
    <?php if ( ! empty( $industry_items ) ) : ?>
      <div class="section-eyebrow section-eyebrow-light">Industries We Serve</div>
      <h2 class="section-title">Proven Engineering Across Critical Sectors</h2>

      <div class="sectors-grid">
        <?php foreach ( $industry_items as $industry ) : ?>
          <a href="<?php echo esc_url( $industry['url'] ); ?>" class="sector-tile">
            <?php echo cc_get_sector_icon( $industry['title'] ); ?>
            <span><?php echo esc_html( $industry['title'] ); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ( ! empty( $service_items ) ) : ?>
      <div class="section-eyebrow section-eyebrow-light services-grid-label">Core Disciplinary Services</div>

      <div class="sectors-grid">
        <?php foreach ( $service_items as $service ) : ?>
          <a href="<?php echo esc_url( $service['url'] ); ?>" class="sector-tile">
            <?php echo cc_get_sector_icon( $service['title'] ); ?>
            <span><?php echo esc_html( $service['title'] ); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section><?php

endif;

get_footer();
