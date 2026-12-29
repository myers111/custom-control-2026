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

    $hero_bg     = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
    $form_status = isset( $_GET['inquiry'] ) ? sanitize_text_field( wp_unslash( $_GET['inquiry'] ) ) : '';
?>

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url( $hero_bg ) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <div class="breadcrumb">Home / <span><?php the_title(); ?></span></div>
      <h1>Contact Our Engineering Team</h1>
      <p>
        <?php
        if ( has_excerpt() ) {
            echo esc_html( get_the_excerpt() );
        } else {
            echo 'Have a spec sheet, single-line diagram, or RFQ ready? Connect directly with our industrial automation and power specialists.';
        }
        ?>
      </p>
      <a href="#rfq-form" class="btn-primary">Request a Project Consultation &darr;</a>
    </div>
  </div>
</section>

<section id="rfq-form" class="section-light">
  <div class="container">
    <div class="section-eyebrow">Get In Touch</div>
    <h2 class="section-title">Discuss Your Project or Request a Quote</h2>

    <?php if ( $form_status === 'sent' ) : ?>
      <div class="form-alert form-alert-success">
        <strong>Thank you!</strong> Your project inquiry has been received. One of our engineers will review your details and follow up shortly.
      </div>
    <?php elseif ( $form_status === 'error' ) : ?>
      <div class="form-alert form-alert-error">
        <strong>Submission Error:</strong> Please verify all required fields and try again, or call our Overland Park office directly.
      </div>
    <?php endif; ?>

    <div class="contact-grid">
      <!-- Left Column: RFQ & Project Inquiry Form -->
      <div class="contact-form-card">
        <h3>RFQ &amp; Project Inquiry Form</h3>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" enctype="multipart/form-data" class="ccmfr-rfq-form">
          <input type="hidden" name="action" value="ccmfr_submit_rfq">
          <?php wp_nonce_field( 'ccmfr_rfq_action', 'ccmfr_rfq_nonce' ); ?>

          <div class="form-row-2">
            <div class="form-group">
              <label for="rfq_name">Full Name *</label>
              <input type="text" id="rfq_name" name="rfq_name" required placeholder="Jane Doe">
            </div>
            <div class="form-group">
              <label for="rfq_company">Company Name *</label>
              <input type="text" id="rfq_company" name="rfq_company" required placeholder="Acme Industrial">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="rfq_email">Email Address *</label>
              <input type="email" id="rfq_email" name="rfq_email" required placeholder="jdoe@company.com">
            </div>
            <div class="form-group">
              <label for="rfq_phone">Phone Number</label>
              <input type="tel" id="rfq_phone" name="rfq_phone" placeholder="(913) 555-0100">
            </div>
          </div>

          <div class="form-group">
            <label for="rfq_project_type">Project Scope / Category</label>
            <select id="rfq_project_type" name="rfq_project_type">
              <option value="Custom Control Panels (UL 508A / 698A)">Custom Control Panels (UL 508A / 698A)</option>
              <option value="PLC / HMI / SCADA Programming">PLC / HMI / SCADA Programming</option>
              <option value="Modular Equipment Center (MCC & Switchgear)">Modular Equipment Center (MCC &amp; Switchgear)</option>
              <option value="Turnkey System (Engineering + Build + Commissioning)">Turnkey System (Engineering + Build + Commissioning)</option>
              <option value="Other / General Inquiry">Other / General Inquiry</option>
            </select>
          </div>

          <div class="form-group">
            <label for="rfq_attachment">Upload Specs / Single-Line Drawings <span class="label-hint">(PDF, DWG, DXF, ZIP &bull; Max 15MB)</span></label>
            <input type="file" id="rfq_attachment" name="rfq_attachment" accept=".pdf,.dwg,.dxf,.zip,.doc,.docx,.xls,.xlsx">
          </div>

          <div class="form-group">
            <label for="rfq_message">Message / Project Description *</label>
            <textarea id="rfq_message" name="rfq_message" rows="5" required placeholder="Include target delivery timeline, voltage/enclosure requirements, PLC/SCADA platform preferences, or industry details..."></textarea>
          </div>

          <button type="submit" class="btn-primary btn-full">Submit Project Inquiry &rarr;</button>
        </form>
      </div>

      <!-- Right Column: Headquarters Info, Hours & Map -->
      <div class="contact-sidebar">
        <div class="info-card">
          <h4>Overland Park Headquarters</h4>
          <p><strong>Custom Control MFR</strong></p>
          <p>Overland Park, KS 66210</p>
          <p class="info-item"><strong>Phone:</strong> <a href="tel:+18009959999">+1 (800) 995-9999</a></p>
          <p class="info-item"><strong>Email:</strong> <a href="mailto:sales@customcontrolmfr.com">sales@customcontrolmfr.com</a></p>
          <p class="info-item"><strong>Certifications:</strong> UL 508A &amp; UL 698A Listed Panel Shop</p>
        </div>

        <div class="info-card">
          <h4>Business &amp; Shop Hours</h4>
          <p><strong>Monday – Friday:</strong> 7:00 AM – 5:00 PM CST</p>
          <p><strong>Saturday – Sunday:</strong> Closed (Scheduled Field Commissioning Available)</p>
        </div>

        <div class="map-card">
          <iframe
            title="Custom Control MFR Location - Overland Park, KS"
            src="https://google.com"
            width="100%"
            height="230"
            style="border:0; display:block;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
endwhile;

get_footer();