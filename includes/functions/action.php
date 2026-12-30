<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

function cc_theme_enqueue_admin_styles() {

    wp_enqueue_style( 'admin', CC_THEME_URI . 'includes/style/admin.css' );
}
add_action( 'admin_enqueue_scripts', 'cc_theme_enqueue_admin_styles' );

function cc_theme_enqueue_styles() {

    wp_enqueue_style( 'main-styles', get_stylesheet_uri() );

    wp_enqueue_style( 'global', CC_THEME_URI . 'includes/style/global.css' );
    wp_enqueue_style( 'header', CC_THEME_URI . 'includes/style/header.css' );
    wp_enqueue_style( 'footer', CC_THEME_URI . 'includes/style/footer.css' );

    wp_enqueue_style( 'front-page', CC_THEME_URI . 'includes/style/front-page.css' );
    wp_enqueue_style( 'page', CC_THEME_URI . 'includes/style/page.css' );
    wp_enqueue_style( 'page', CC_THEME_URI . 'includes/style/contact-us.css' );
    wp_enqueue_style( 'page', CC_THEME_URI . 'includes/style/about-us.css' );
}
add_action( 'wp_enqueue_scripts', 'cc_theme_enqueue_styles' );

function cc_theme_setup() {

    register_nav_menus( array(
        'primary-menu' => __( 'Primary Menu', 'text-domain' ),
    ) );
}
add_action( 'init', 'cc_theme_setup' );

function cc_theme_setup_features() {

    // CRITICAL: This line forces WordPress to display the Featured Image button
    add_theme_support( 'post-thumbnails' ); 

    add_theme_support('title-tag');
    add_post_type_support('page', 'excerpt');

    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Your existing editor styles setup from earlier
    add_theme_support( 'editor-styles' ); 
    add_editor_style( 'style-editor.css' ); 
}
add_action( 'after_setup_theme', 'cc_theme_setup_features' );

function cc_enqueue_assets() {
    
    wp_enqueue_style('cc-fonts', 'https://googleapis.com', array(), null);
    wp_enqueue_style('cc-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'cc_enqueue_assets');

function cc_create_section_post_type() {
    
    $labels = array(
        'name'               => _x( 'Page Sections', 'post type general name' ),
        'singular_name'      => _x( 'Page Section', 'post type singular name' ),
        'menu_name'          => _x( 'Page Sections', 'admin menu' ),
        'name_admin_bar'     => _x( 'Page Section', 'add new on admin bar' ),
        'add_new'            => _x( 'Add New', 'section' ),
        'add_new_item'       => __( 'Add New Section' ),
        'new_item'           => __( 'New Section' ),
        'edit_item'          => __( 'Edit Section' ),
        'view_item'          => __( 'View Section' ),
        'all_items'          => __( 'All Sections' ),
        'search_items'       => __( 'Search Sections' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'sections' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => true, // Allows parent-child relationships
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-layout', // Layout icon in admin dashboard
        'show_in_rest'       => true, // Enables Gutenberg editor if desired
        'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ) // page-attributes allows ordering
    );

    register_post_type( 'page_sections', $args );
}
add_action( 'init', 'cc_create_section_post_type' );

//Allow SVG uploads for administrators only

add_filter( 'upload_mimes', function ( $mimes ) {

    if ( current_user_can( 'manage_options' ) ) {

        $mimes['svg']  = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';
    }

    return $mimes;
} );

// Fix WordPress MIME type check for SVGs (prevents upload errors in newer WP versions)

add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename, $mimes ) {

    $ext = pathinfo( $filename, PATHINFO_EXTENSION );

    if ( in_array( strtolower( $ext ), [ 'svg', 'svgz' ], true ) && current_user_can( 'manage_options' ) ) {

        $data['ext']  = strtolower( $ext );
        $data['type'] = 'image/svg+xml';
    }

    return $data;
}, 10, 4 );

// Fix SVG preview sizing in the Media Library grid

add_action( 'admin_head', function () {
    
    echo '<style>
        .attachment .thumbnail img[src$=".svg"],
        .attachment .thumbnail img[src$=".svgz"] {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
} );

function cc_handle_rfq_submission() {

    $redirect_url = wp_get_referer() ? wp_get_referer() : home_url( '/contact-us' );

    if ( ! isset( $_POST['ccmfr_rfq_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ccmfr_rfq_nonce'] ) ), 'ccmfr_rfq_action' ) ) {

        wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect_url ) );

        exit;
    }

    $name = isset( $_POST['rfq_name'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_name'] ) ) : '';
    $company = isset( $_POST['rfq_company'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_company'] ) ) : '';
    $email = isset( $_POST['rfq_email'] ) ? sanitize_email( wp_unslash( $_POST['rfq_email'] ) ) : '';
    $phone = isset( $_POST['rfq_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_phone'] ) ) : '';
    $project_type = isset( $_POST['rfq_project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['rfq_project_type'] ) ) : '';
    $message = isset( $_POST['rfq_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['rfq_message'] ) ) : '';

    if ( empty( $name ) || empty( $company ) || ! is_email( $email ) || empty( $message ) ) {

        wp_safe_redirect( add_query_arg( 'inquiry', 'error', $redirect_url ) );

        exit;
    }

    $attachments = array();
    $uploaded_file = '';

    if ( ! empty( $_FILES['rfq_attachment']['name'] ) ) {

        require_once ABSPATH . 'wp-admin/includes/file.php';

        $upload = wp_handle_upload( $_FILES['rfq_attachment'], array( 'test_form' => false ) );

        if ( isset( $upload['file'] ) && ! isset( $upload['error'] ) ) {

            $uploaded_file = $upload['file'];
            $attachments[] = $uploaded_file;
        }
    }

    $to = get_option( 'admin_email' );
    $subject = sprintf( 'New RFQ Inquiry: %s (%s)', $company, $project_type );
    $body = "Name: {$name}\n" . "Company: {$company}\n" . "Email: {$email}\n" . "Phone: {$phone}\n" . "Project Scope: {$project_type}\n\n" . "Project Description:\n{$message}\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    $sent = wp_mail( $to, $subject, $body, $headers, $attachments );

    if ( ! empty( $uploaded_file ) && file_exists( $uploaded_file ) ) {

        unlink( $uploaded_file );
    }

    $status = $sent ? 'sent' : 'error';

    wp_safe_redirect( add_query_arg( 'inquiry', $status, $redirect_url ) );
}
add_action( 'admin_post_nopriv_cc_handle_rfq_submission', 'cc_handle_rfq_submission' );
add_action( 'admin_post_cc_handle_rfq_submission', 'cc_handle_rfq_submission' );

/* Customizer Settings for Homepage Card & Sector Page Links */

if ( ! function_exists( 'ccmfr_customize_register' ) ) {
    function ccmfr_customize_register( $wp_customize ) {
        $wp_customize->add_section( 'ccmfr_homepage_links', array(
            'title'       => __( 'Homepage Card & Sector Links', 'custom-control-mfr' ),
            'description' => __( 'Choose which WordPress page each homepage card and sector tile links to. Leave unselected to use the default slug.', 'custom-control-mfr' ),
            'priority'    => 130,
        ) );

        $link_fields = array(
            'ccmfr_link_hero_cta'         => 'Hero Button (Explore Capabilities)',
            'ccmfr_link_cap_panels'       => 'Capability 1: Custom Control Panels',
            'ccmfr_link_cap_scada'        => 'Capability 2: SCADA & PLC Programming',
            'ccmfr_link_cap_ecenters'     => 'Capability 3: Modular Equipment Centers',
            'ccmfr_link_ind_aviation'     => 'Industry: Aviation Fueling',
            'ccmfr_link_ind_ecenters'     => 'Industry: Equipment Centers',
            'ccmfr_link_ind_food'         => 'Industry: Food Processing',
            'ccmfr_link_ind_gas'          => 'Industry: Natural Gas',
            'ccmfr_link_ind_microgrid'    => 'Industry: Microgrid',
            'ccmfr_link_ind_power'        => 'Industry: Power',
            'ccmfr_link_srv_engineering'  => 'Service: Engineering',
            'ccmfr_link_srv_programming'  => 'Service: Programming',
            'ccmfr_link_srv_assembly'     => 'Service: Assembly & Packaging',
            'ccmfr_link_srv_network'      => 'Service: Network Design',
            'ccmfr_link_srv_admin'        => 'Service: Project Administration',
            'ccmfr_link_srv_commissioning'=> 'Service: Field Commissioning',
        );

        foreach ( $link_fields as $setting_id => $label ) {
            $wp_customize->add_setting( $setting_id, array(
                'default'           => 0,
                'sanitize_callback' => 'absint',
            ) );

            $wp_customize->add_control( $setting_id, array(
                'label'   => __( $label, 'custom-control-mfr' ),
                'section' => 'ccmfr_homepage_links',
                'type'    => 'dropdown-pages',
            ) );
        }
    }
    add_action( 'customize_register', 'ccmfr_customize_register' );
}

if ( ! function_exists( 'ccmfr_get_homepage_link' ) ) {
    function ccmfr_get_homepage_link( $setting_id, $default_path ) {
        $page_id = absint( get_theme_mod( $setting_id, 0 ) );
        if ( $page_id > 0 && get_post_status( $page_id ) === 'publish' ) {
            return get_permalink( $page_id );
        }
        return home_url( $default_path );
    }
}