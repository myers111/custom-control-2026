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

if ( have_posts() ) :
    
	while ( have_posts() ) : the_post();

        wp_nonce_field('phrase_nonce_action', 'phrase_nonce');
        $phrase = get_post_meta(get_the_ID(), '_phrase', true);

        $thumbnail = has_post_thumbnail();

        if ( strlen($phrase) > 0 || $thumbnail ) : ?>

            <div id="banner" class="banner<?php echo $thumbnail ? " background-image\" style='background-image: url(\"" . get_the_post_thumbnail_url() . "\");'" : "\""; ?>>
                <?php if ( strlen($phrase) > 0 ) { echo  "<span>" . $phrase . "</span>"; } ?>
            </div><!-- #banner --><?php

        endif;
/*
        $content = get_the_content();

        if (strlen($content) > 0) echo '<div id="content" class="content">' . $content . '</div>';

        cc_render_page_sections( get_the_ID(), true ); // Render the sections assigned to this page, passing true for the front page flag
*/
    endwhile;

endif;

get_footer();
