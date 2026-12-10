<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

function cc_render_page_sections( $page_id, $is_front_page = false ) {

        // Fetch only the sections explicitly assigned to this page

    $args = array(
        'post_type'      => 'page_sections',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order', 
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => '_assigned_page_id',   // The custom meta key we registered
                'value'   => $page_id,              // Must match the current page ID
                'compare' => '=',
            ),
        ),
    );

    $sections_query = new WP_Query( $args );

    if ( $sections_query->have_posts() ) { ?>

        <div class="sections-container<?php echo $is_front_page ? ' home' : ''; ?>"><?php // Layout wrapper

        while ( $sections_query->have_posts() ) : $sections_query->the_post();

            cc_render_page_section( get_the_ID(), $is_front_page );

        endwhile;

        echo '</div>'; // End layout wrapper

        wp_reset_postdata();
    }
}

function cc_render_page_section( $post_id, $is_front_page, $depth = 0 ) {

    $depth_class = ( $depth > 0 ) ? 'is-child-section depth-' . $depth : 'is-parent-section'; ?>

    <div class="section <?php echo esc_attr( $depth_class ); ?>">
        <?php if ( has_post_thumbnail( $post_id ) ) { ?>
        <div class="section-image">
            <img src="<?php echo esc_url( get_the_post_thumbnail_url( $post_id, array(200,200) ) ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" />
        </div>
        <?php } ?>
        <div class="section-text"><?php
        
            if ( $depth === 0 ) {

                echo "<h4>" . esc_html( get_the_title( $post_id ) ) . "</h4>";
            }
            else {

                echo "<h6>" . esc_html( get_the_title( $post_id ) ) . "</h6>";
            }

            $content = get_post_field( 'post_content', $post_id );
            
            if (strlen($content) > 0) echo apply_filters( 'the_content', $content ); ?>
        </div>
    </div><!-- section --><?php 

    // Query for any child sections assigned to this specific section

    $child_args = array(
        'post_type'      => 'page_sections',
        'posts_per_page' => -1,
        'post_parent'    => $post_id,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    );

    $child_sections = get_posts( $child_args );

    if ( ! empty( $child_sections ) ) { ?>

        <div class="child-sections-container<?php echo $is_front_page ? ' home' : ''; ?>"><?php // Child layout wrapper

        foreach ( $child_sections as $child ) { // Recursively render each child (and any sub-children)

            cc_render_page_section( $child->ID, $is_front_page, $depth + 1 );
        }

        echo '</div>'; // End child layout wrapper
    }
}
