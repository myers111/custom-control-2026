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
        'Theme Properties',
        'cc_render_meta_box',
        'page', // Change to 'page' or custom post type if needed
        'side',
        'low'
    );
}
add_action('add_meta_boxes', 'cc_add_meta_box');

// Meta Box HTML Layout
function cc_render_meta_box( $post ) {

    wp_nonce_field( 'secondary_image_nonce_action', 'secondary_image_nonce' );
    $image_id = get_post_meta( $post->ID, '_secondary_image_id', true );
    $image_src = $image_id ? wp_get_attachment_image_src( $image_id, 'thumbnail' )[0] : ''; ?>

    <div id="secondary-image-container">
        <img src="<?php echo esc_url( $image_src ); ?>" style="max-width:100%; height:auto; display: <?php echo $image_id ? 'block' : 'none'; ?>; margin-bottom: 10px;" id="secondary-img-preview" />
        <input type="hidden" name="secondary_image_id" id="secondary_image_id" value="<?php echo esc_attr( $image_id ); ?>" />
        <button type="button" class="button" id="upload_secondary_image_btn">Select Secondary Image</button>
        <button type="button" class="button-link" id="remove_secondary_image_btn" style="display: <?php echo $image_id ? 'inline-block' : 'none'; ?>; color: #b32d2e;">Remove</button>
    </div><?php
}

// Save the Image ID Data when the post is updated
function cc_save_post( $post_id ) {

    if ( ! isset( $_POST['secondary_image_nonce'] ) || ! wp_verify_nonce( $_POST['secondary_image_nonce'], 'secondary_image_nonce_action' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( isset( $_POST['secondary_image_id'] ) ) {
        update_post_meta( $post_id, '_secondary_image_id', sanitize_text_field( $_POST['secondary_image_id'] ) );
    }
}
add_action( 'save_post', 'cc_save_post' );

function cc_enqueue_media_uploader_js( $hook ) {

    if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
        return;
    }
    wp_enqueue_media(); ?>

    <script>
    jQuery(document).ready(function($){
        var file_frame;
        $('#upload_secondary_image_btn').on('click', function(e){
            e.preventDefault();
            if ( file_frame ) { file_frame.open(); return; }
            file_frame = wp.media.frames.file_frame = wp.media({
                title: 'Select Secondary Image',
                button: { text: 'Use this image' },
                multiple: false
            });
            file_frame.on('select', function() {
                var attachment = file_frame.state().get('selection').first().toJSON();
                $('#secondary-img-preview').attr('src', attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url).show();
                $('#secondary_image_id').val(attachment.id);
                $('#remove_secondary_image_btn').show();
            });
            file_frame.open();
        });
        $('#remove_secondary_image_btn').on('click', function(e){
            e.preventDefault();
            $('#secondary-img-preview').attr('src', '').hide();
            $('#secondary_image_id').val('');
            $(this).hide();
        });
    });
    </script><?php
}
add_action( 'admin_enqueue_scripts', 'cc_enqueue_media_uploader_js' );