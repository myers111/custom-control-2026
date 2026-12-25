<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

function cc_menu_sitemap( $location_slug = 'primary-menu' ) {

    $locations = get_nav_menu_locations();

    // Check if the menu location exists and has a menu assigned
    if ( ! isset( $locations[ $location_slug ] ) ) return;

    $menu_items = wp_get_nav_menu_items( $locations[ $location_slug ] );

    if ( empty( $menu_items ) ) return;

    // Group menu items by their parent ID

    $items_by_parent = array();

    foreach ( $menu_items as $item ) {

        $items_by_parent[ $item->menu_item_parent ][] = $item;
    }

    // Recursive closure to output nested lists

    $build_tree = function( $parent_id ) use ( &$build_tree, $items_by_parent ) {

        if ( empty( $items_by_parent[ $parent_id ] ) ) return '';

        $output = $parent_id === 0 ? '<div class="footer-col">' : '<ul>';

        foreach ( $items_by_parent[ $parent_id ] as $item ) {

            $output .= $parent_id === 0 ? '<h4>' : '<li>';
            $output .= ( $item->url === '#' ? esc_html( $item->title ) : sprintf( '<a href="%s" class="footer-link">%s</a>', esc_url( $item->url ), esc_html( $item->title ) ) );
            $output .= $parent_id === 0 ? '</h4>' : '</li>';

            // Recursively append any sub-menu items

            $output .= $build_tree( $item->ID );
        }

        $output .= $parent_id === 0 ? '</div>' : '</ul>';

        return $output;
    };

    // Start from top-level items (parent ID 0)

    echo $build_tree( 0 );
}
/*
function cc_menu_sitemap( $location_slug = 'primary-menu' ) {

    $locations = get_nav_menu_locations();

    // Check if the menu location exists and has a menu assigned
    if ( ! isset( $locations[ $location_slug ] ) ) return;

    $menu_items = wp_get_nav_menu_items( $locations[ $location_slug ] );

    if ( empty( $menu_items ) ) return;

    // Group menu items by their parent ID

    $items_by_parent = array();

    foreach ( $menu_items as $item ) {

        $items_by_parent[ $item->menu_item_parent ][] = $item;
    }

    // Recursive closure to output nested lists

    $build_tree = function( $parent_id ) use ( &$build_tree, $items_by_parent ) {

        if ( empty( $items_by_parent[ $parent_id ] ) ) return '';

        $output = '<ul class="sitemap-list">';

        foreach ( $items_by_parent[ $parent_id ] as $item ) {

            $output .= '<li>';
            $output .= sprintf(
                '<a href="%s">%s</a>',
                esc_url( $item->url ),
                esc_html( $item->title )
            );

            // Recursively append any sub-menu items

            $output .= $build_tree( $item->ID );
            $output .= '</li>';
        }
        
        $output .= '</ul>';

        return $output;
    };

    // Start from top-level items (parent ID 0)
    echo $build_tree( 0 );
}
*/