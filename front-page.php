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

$hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : ''; ?>

<!-- Hero Section -->
<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <h1>Turnkey Industrial Controls, Custom Panels &amp; Modular Power Buildings</h1>
      <p>From precision PLC/SCADA integration to fully outfitted portable E-Houses with MCCs and switchgear—engineered, built, and tested under one roof.</p>
      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_hero_cta', '/services/engineering' ) ); ?>" class="btn-primary">Explore Our Capabilities &rarr;</a>
    </div>
  </div>
</section>

<!-- Trust Strip -->
<div class="trust-strip">
  <div class="container">
    <span>&#10003; UL 508A / 698A Listed Panel Shop</span>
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
        <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_cap_panels', '/services/assembly-packaging' ) ); ?>" class="card-link">Panel Engineering &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>SCADA &amp; PLC Programming</h3>
          <p>Multi-platform automation logic (Ignition, Rockwell, Siemens, AVEVA) featuring real-time data acquisition, alarming, and HMI design.</p>
        </div>
        <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_cap_scada', '/services/programming' ) ); ?>" class="card-link">Automation Services &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>Modular Equipment Centers</h3>
          <p>Pre-fabricated, climate-controlled portable power houses and skids, pre-integrated with MCCs, low/medium voltage switchgear, and PLC systems.</p>
        </div>
        <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_cap_ecenters', '/industries/equipment-centers' ) ); ?>" class="card-link">Explore Modular Centers &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- Proven Engineering Across Critical Sectors (Industries & Services Grid) -->
<section class="section-dark">
  <div class="container">
    <div class="section-eyebrow section-eyebrow-light">Industries We Serve</div>
    <h2 class="section-title">Proven Engineering Across Critical Sectors</h2>

    <div class="sectors-grid">
      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_aviation', '/industries/aviation-fueling' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
        </svg>
        <span>Aviation Fueling</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_ecenters', '/industries/equipment-centers' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="3" y="4" width="18" height="16" rx="1"/>
          <path d="M9 4v16M15 4v16M3 10h18"/>
        </svg>
        <span>Equipment Centers</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_food', '/industries/food-processing' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M4 20h16M6 20V9l6-4 6 4v11M10 14h4v6h-4z"/>
        </svg>
        <span>Food Processing</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_gas', '/industries/natural-gas' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M12 2c2.5 3.5 6 6.8 6 11a6 6 0 1 1-12 0c0-4.2 3.5-7.5 6-11z"/>
        </svg>
        <span>Natural Gas</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_microgrid', '/industries/microgrid' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <circle cx="12" cy="12" r="3"/>
          <path d="M12 3v6M12 15v6M3 12h6M15 12h6M5.6 5.6l4.3 4.3M14.1 14.1l4.3 4.3M18.4 5.6l-4.3 4.3M9.9 14.1l-4.3 4.3"/>
        </svg>
        <span>Microgrid</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_ind_power', '/industries/power' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
        </svg>
        <span>Power</span>
      </a>
    </div>

    <div class="section-eyebrow section-eyebrow-light services-grid-label">Core Disciplinary Services</div>

    <div class="sectors-grid">
      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_engineering', '/services/engineering' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
        </svg>
        <span>Engineering</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_programming', '/services/programming' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="2" y="3" width="20" height="14" rx="2"/>
          <path d="M8 21h8M12 17v4M8 9l-2 2 2 2M16 9l2 2-2 2"/>
        </svg>
        <span>Programming</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_assembly', '/services/assembly-packaging' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="4" y="2" width="16" height="20" rx="1"/>
          <path d="M8 6h8M8 10h8M8 14h4"/>
        </svg>
        <span>Assembly &amp; Packaging</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_network', '/services/network-design' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <rect x="9" y="2" width="6" height="5" rx="1"/>
          <rect x="2" y="17" width="6" height="5" rx="1"/>
          <rect x="16" y="17" width="6" height="5" rx="1"/>
          <path d="M12 7v5M5 17v-5h14v5"/>
        </svg>
        <span>Network Design</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_admin', '/services/project-administration' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
          <rect x="9" y="3" width="6" height="4" rx="1"/>
          <path d="M9 12h6M9 16h6"/>
        </svg>
        <span>Project Administration</span>
      </a>

      <a href="<?php echo esc_url( ccmfr_get_homepage_link( 'ccmfr_link_srv_commissioning', '/services/field-commissioning' ) ); ?>" class="sector-tile">
        <svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
          <circle cx="12" cy="12" r="9"/>
          <path d="M9 12l2 2 4-4"/>
        </svg>
        <span>Field Commissioning</span>
      </a>
    </div>
  </div>
</section>

<?php get_footer();
