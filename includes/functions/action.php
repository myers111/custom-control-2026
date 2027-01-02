<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

function cc_admin_enqueue_styles() {

    wp_enqueue_style( 'admin', CC_THEME_URI . 'includes/style/admin.css' );
}
add_action( 'admin_enqueue_scripts', 'cc_admin_enqueue_styles' );

function cc_admin_enqueue_scripts( $hook ) {
    
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) return;

    $screen = get_current_screen();
    if ( ! $screen || 'page' !== $screen->post_type ) return;

    wp_enqueue_script(
        'cc-admin-meta-popover',
        get_template_directory_uri() . '/includes/js/page-admin.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'cc_admin_enqueue_scripts');

function cc_enqueue_styles() {

    wp_enqueue_style( 'main-styles', get_stylesheet_uri() );

    wp_enqueue_style( 'global', CC_THEME_URI . 'includes/style/global.css' );
    wp_enqueue_style( 'header', CC_THEME_URI . 'includes/style/header.css' );
    wp_enqueue_style( 'footer', CC_THEME_URI . 'includes/style/footer.css' );

    wp_enqueue_style( 'front-page', CC_THEME_URI . 'includes/style/front-page.css' );
    wp_enqueue_style( 'page', CC_THEME_URI . 'includes/style/page.css' );
    wp_enqueue_style( 'contact-us', CC_THEME_URI . 'includes/style/contact-us.css' );
    wp_enqueue_style( 'about-us', CC_THEME_URI . 'includes/style/about-us.css' );
}
add_action( 'wp_enqueue_scripts', 'cc_enqueue_styles' );

function cc_enqueue_assets() {
    
    wp_enqueue_style('cc-fonts', 'https://googleapis.com', array(), null);
    wp_enqueue_style('cc-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'cc_enqueue_assets');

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

/* Pull Child Items Dynamically from Primary Menu */
if ( ! function_exists( 'cc_get_submenu_items' ) ) {
    function cc_get_submenu_items( $parent_title, $location = 'primary-menu' ) {

        $locations = get_nav_menu_locations();
        if ( empty( $locations[ $location ] ) ) {
            return array();
        }

        $menu_items = wp_get_nav_menu_items( $locations[ $location ] );
        if ( ! $menu_items ) {
            return array();
        }

        $parent_id = 0;
        foreach ( $menu_items as $item ) {
            if ( (int) $item->menu_item_parent === 0 && strcasecmp( trim( $item->title ), trim( $parent_title ) ) === 0 ) {
                $parent_id = (int) $item->ID;
                break;
            }
        }

        if ( ! $parent_id ) {
            return array();
        }

        $children = array();
        foreach ( $menu_items as $item ) {
            if ( (int) $item->menu_item_parent === $parent_id ) {
                $children[] = array(
                    'title' => $item->title,
                    'url'   => $item->url,
                );
            }
        }

        return $children;
    }
}

/* Match Inline SVG Icons to Dynamic Menu Titles */
if ( ! function_exists( 'cc_get_sector_icon' ) ) {
    function cc_get_sector_icon( $title ) {
        $key = strtolower( $title );

        if ( strpos( $key, 'aviation' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>';
        }
        if ( strpos( $key, 'equipment' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="1"/><path d="M9 4v16M15 4v16M3 10h18"/></svg>';
        }
        if ( strpos( $key, 'food' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20h16M6 20V9l6-4 6 4v11M10 14h4v6h-4z"/></svg>';
        }
        if ( strpos( $key, 'gas' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c2.5 3.5 6 6.8 6 11a6 6 0 1 1-12 0c0-4.2 3.5-7.5 6-11z"/></svg>';
        }
        if ( strpos( $key, 'microgrid' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 3v6M12 15v6M3 12h6M15 12h6M5.6 5.6l4.3 4.3M14.1 14.1l4.3 4.3M18.4 5.6l-4.3 4.3M9.9 14.1l-4.3 4.3"/></svg>';
        }
        if ( strpos( $key, 'power' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
        }
        if ( strpos( $key, 'engineering' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
        }
        if ( strpos( $key, 'program' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4M8 9l-2 2 2 2M16 9l2 2-2 2"/></svg>';
        }
        if ( strpos( $key, 'assembly' ) !== false || strpos( $key, 'packag' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="1"/><path d="M8 6h8M8 10h8M8 14h4"/></svg>';
        }
        if ( strpos( $key, 'network' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="9" y="2" width="6" height="5" rx="1"/><rect x="2" y="17" width="6" height="5" rx="1"/><rect x="16" y="17" width="6" height="5" rx="1"/><path d="M12 7v5M5 17v-5h14v5"/></svg>';
        }
        if ( strpos( $key, 'admin' ) !== false || strpos( $key, 'project' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h6"/></svg>';
        }
        if ( strpos( $key, 'commission' ) !== false || strpos( $key, 'field' ) !== false ) {
            return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>';
        }

        // Default icon for any new menu items added later
        return '<svg class="sector-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12h6M12 9v6"/></svg>';
    }
}
