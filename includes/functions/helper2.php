<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

function cc_get_hero_banner( $page_id ) {

    $hero_bg = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : '';

    $hero_banner = '<section class="hero-banner"' . ( $hero_bg ? echo 'style="background-image: url(\'' . esc_url($hero_bg) . '\')"' : '' ) . '>';
    $hero_banner .= '<div class="container">';
    $hero_banner .= '<div class="hero-content">';

    $hero_banner .= '<div class="breadcrumb">';
    $hero_banner .= '<div class="container">';
    $hero_banner .= '<div class="container">';

<section class="hero-banner" style="<?php echo $hero_bg ? 'background-image: url(' . esc_url($hero_bg) . ');' : ''; ?>">
  <div class="container">
    <div class="hero-content">
      <div class="breadcrumb">
        Home /
        <?php if ($parent_id) : ?>
          <?php echo esc_html(get_the_title($parent_id)); ?> /
        <?php endif; ?>
        <span><?php the_title(); ?></span>
      </div>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
      <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="btn-primary">Discuss Your Project &rarr;</a>

    $hero_banner .= '<div class="container">';
    $hero_banner .= '<div class="container">';
    $hero_banner .= '</div>';
    $hero_banner .= '</div>';
    $hero_banner .= '</section>';

    echo $hero_banner;
}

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

        $output = $parent_id === 0 ? '' : '<ul>';

        foreach ( $items_by_parent[ $parent_id ] as $item ) {

            $output .= $parent_id === 0 ? '<div class="footer-col">' : '';

            $output .= $parent_id === 0 ? '<h4>' : '<li>';
            $output .= ( $item->url === '#' ? esc_html( $item->title ) : sprintf( '<a href="%s" class="footer-link">%s</a>', esc_url( $item->url ), esc_html( $item->title ) ) );
            $output .= $parent_id === 0 ? '</h4>' : '</li>';

            // Recursively append any sub-menu items

            $output .= $build_tree( $item->ID );

            $output .= $parent_id === 0 ? '</div>' : '';
        }

        $output .= $parent_id === 0 ? '' : '</ul>';

        return $output;
    };

    // Start from top-level items (parent ID 0)

    echo $build_tree( 0 );
}
