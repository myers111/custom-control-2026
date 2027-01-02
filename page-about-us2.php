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

while ( have_posts() ) : the_post();

    $hero_bg       = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
    $secondary_img = get_post_meta( get_the_ID(), '_ccmfr_secondary_image_url', true );
?>

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <div class="breadcrumb">Home / <span><?php the_title(); ?></span></div>
      <h1>About Custom Control MFR</h1>
      <p>
        <?php
        if ( has_excerpt() ) {
            echo esc_html( get_the_excerpt() );
        } else {
            echo 'Single-source industrial automation engineering, UL 508A / 698A panel fabrication, and modular power building integration—built to perform.';
        }
        ?>
      </p>
      <a href="<?php echo esc_url( home_url( '/services/engineering' ) ); ?>" class="btn-primary">Explore Our Capabilities &rarr;</a>
    </div>
  </div>
</section>

<section class="section-light">
  <div class="container">
    <div class="split-grid">
      <div class="secondary-image-box">
        <?php if ( $secondary_img ) : ?>
          <img src="<?php echo esc_url( $secondary_img ); ?>" alt="Custom Control MFR Overland Park Facility">
        <?php else : ?>
          <div class="image-placeholder-box">
            <p>Upload a facility photo in the <strong>Secondary Overview Image</strong> field on this page.</p>
          </div>
        <?php endif; ?>
      </div>

      <div class="page-copy">
        <div class="section-eyebrow">Our Facility &amp; Capabilities</div>
        <h2 class="section-title">Overland Park, KS Production Headquarters</h2>

        <?php if ( trim( get_the_content() ) !== '' ) : ?>
          <div class="editor-content">
            <?php the_content(); ?>
          </div>
        <?php else : ?>
          <p class="lead-paragraph">Operating out of our 10,000-square-foot production facility in Overland Park, Kansas, Custom Control MFR designs, builds, and tests industrial control systems and modular equipment centers for mission-critical operations nationwide.</p>
        <?php endif; ?>

        <ul class="feature-checklist">
          <li>
            <strong>UL 508A &amp; 698A Certified Panel Shop</strong>
            <span>Strictly audited industrial and hazardous-location panel fabrication meeting the highest safety standards.</span>
          </li>
          <li>
            <strong>Turnkey Single-Source Manufacturing</strong>
            <span>Structural metal enclosure management, electrical integration, and PLC/SCADA programming under one roof.</span>
          </li>
          <li>
            <strong>Nationwide Transport &amp; Delivery</strong>
            <span>Complete modular E-Houses and control skids pre-wired and factory tested for rapid field commissioning.</span>
          </li>
        </ul>
      </div>
    </div>

    <div class="cards-grid-3">
      <div class="industrial-card">
        <div>
          <h3>UL-Certified Panel Shop</h3>
          <p>Full-scale UL 508A and 698A custom control enclosure layout, precision wiring, labeling, and thermal management.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/assembly-packaging' ) ); ?>" class="card-link">Assembly &amp; Packaging &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>Turnkey Engineering &amp; SCADA</h3>
          <p>Cohesive electrical schematic design paired with multi-platform PLC logic, HMI screens, and SCADA telemetry.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/programming' ) ); ?>" class="card-link">PLC &amp; SCADA Programming &rarr;</a>
      </div>

      <div class="industrial-card">
        <div>
          <h3>Rigorous FAT Testing</h3>
          <p>100% Factory Acceptance Testing and full I/O simulation before shipment ensures zero on-site startup delays.</p>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/field-commissioning' ) ); ?>" class="card-link">Field Commissioning &rarr;</a>
      </div>
    </div>
  </div>
</section>

<?php
endwhile;

get_footer();
