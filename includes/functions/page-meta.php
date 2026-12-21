<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

// Register the Meta Box

function cc_add_meta_box() {

    add_meta_box(
        'theme_properties_meta_box',
        'Properties',
        'cc_render_meta_box',
        'page', // Change to 'page' or custom post type if needed
        'side',
        'low'
    );
}
add_action('add_meta_boxes', 'cc_add_meta_box');

// Meta Box HTML Layout
function cc_render_meta_box( $post ) {

    wp_nonce_field( 'save_secondary_image', 'secondary_image_nonce' );

    $image_id  = get_post_meta( $post->ID, '_secondary_image_id', true );
    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
    $image_title = $image_id ? get_the_title( $image_id ) : '';
    ?>
    <div id="secondary-image-wrapper" style="width:100%; text-align:center;">
        <button type="button" class="button hide-if-no-js" id="set-secondary-image" style="<?php echo $image_url ? 'display:none;' : 'width:100%;'; ?>"
            >Set secondary image
        </button>
         <div id="secondary-image-preview" style="<?php echo $image_url ? '' : 'display:none;'; ?> position:relative;border:2px dotted #000; padding:5px;">
            <a href="#" id="change-secondary-image" style="display:block;">
                <img src="<?php echo esc_url( $image_url ); ?>"
                    aria-label="<?php echo "Replace " . esc_attr( $image_title ); ?>" 
                    data-tooltip="<?php echo "Replace " . esc_attr( $image_title ); ?>" 
                    style="width:auto; height:100px; display:block;" />
            </a>
            <button type="button"
                id="remove-secondary-image"
                aria-label="<?php esc_attr_e( 'Remove', 'textdomain' ); ?>"
                data-tooltip="<?php esc_attr_e( 'Remove', 'textdomain' ); ?>"
                style="position:absolute; top:2px; right:2px; border:none; border-radius:5%; background:rgba(224, 230, 236, 0.85); color:#000; font-size:24px; line-height:1; cursor:pointer; display:flex; align-items:center; justify-content:center; padding:5px;">
                &times;
            </button>
        </div>

        <input type="hidden" id="secondary_image_id" name="secondary_image_id" value="<?php echo esc_attr( $image_id ); ?>" />
    </div>
    <?php
}

// Save the attachment ID when the page is saved
function cc_save_secondary_image( $post_id ) {

    if ( ! isset( $_POST['secondary_image_nonce'] ) ||
         ! wp_verify_nonce( $_POST['secondary_image_nonce'], 'save_secondary_image' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_page', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['secondary_image_id'] ) && ! empty( $_POST['secondary_image_id'] ) ) {
        update_post_meta( $post_id, '_secondary_image_id', absint( $_POST['secondary_image_id'] ) );
    } else {
        delete_post_meta( $post_id, '_secondary_image_id' );
    }
}
add_action( 'save_post_page', 'cc_save_secondary_image' );

// Enqueue WP Media scripts and handle the modal interaction
function cc_secondary_image_scripts( $hook ) {

    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }

    $screen = get_current_screen();
    if ( ! $screen || 'page' !== $screen->post_type ) {
        return;
    }

    wp_enqueue_media();

    $inline_js = "
    jQuery(document).ready(function($) {
        var mediaFrame;

        function openMediaModal(e) {
            e.preventDefault();

            if (mediaFrame) {
                mediaFrame.open();
                return;
            }

            mediaFrame = wp.media({
                title: 'Secondary Image',
                button: { text: 'Set secondary image' },
                library: { type: 'image' },
                multiple: false
            });

            mediaFrame.on('select', function() {
                var attachment = mediaFrame.state().get('selection').first().toJSON();
                var previewUrl = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;

                $('#secondary_image_id').val(attachment.id);
                $('#secondary-image-preview img').attr('src', previewUrl);
                $('#set-secondary-image').hide();
                $('#secondary-image-preview').show();
            });

            mediaFrame.open();
        }

        $('#set-secondary-image, #change-secondary-image').on('click', openMediaModal);

        $('#secondary-image-preview').on({
            'mouseenter': function() { $('#remove-secondary-image').show(); },
            'mouseleave': function() { $('#remove-secondary-image').hide(); }
        });

        $('#remove-secondary-image').on('click', function(e) {
            e.preventDefault();
            $('#secondary_image_id').val('');
            $('#secondary-image-preview').hide();
            $('#secondary-image-preview img').attr('src', '');
            $('#set-secondary-image').show();
        });
    });
    ";

    wp_add_inline_script( 'jquery-core', $inline_js );
}
add_action( 'admin_enqueue_scripts', 'cc_secondary_image_scripts' );