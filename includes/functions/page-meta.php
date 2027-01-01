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

    wp_nonce_field( 'save_properties', 'properties_nonce' );

    $image_id  = get_post_meta( $post->ID, '_secondary_image_id', true );
    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
    $image_title = $image_id ? get_the_title( $image_id ) : '';
    ?>
    <div id="secondary-image-wrapper" class="cc-properties-meta">
        <button type="button" class="button hide-if-no-js" id="set-secondary-image" style="<?php echo $image_url ? 'display:none;' : 'width:100%;'; ?>"
            >Set secondary image
        </button>
         <div id="secondary-image-preview" style="<?php echo $image_url ? '' : 'display:none;'; ?> position:relative;width:fit-content; max-width:100%; margin:0 auto;border:2px dotted #000;padding:5px;">
            <a href="#" 
                id="change-secondary-image" 
                class="wp-style-tooltip" 
                aria-label="<?php echo "Replace " . esc_attr( $image_title ); ?>" 
                data-tooltip="<?php echo "Replace " . esc_attr( $image_title ); ?>" 
                style="display:block;">
                <img src="<?php echo esc_url( $image_url ); ?>" 
                    alt=""
                    style="max-width:100% height:100px; display:block;" />
            </a>
            <button type="button"
                id="remove-secondary-image"
                aria-label="<?php esc_attr_e( 'Remove', 'textdomain' ); ?>"
                data-tooltip="<?php esc_attr_e( 'Remove', 'textdomain' ); ?>"
                style="position:absolute; top:2px; right:2px; border:none; border-radius:5%; background:rgba(224, 230, 236, 0.85); color:#000; font-size:26px; line-height:0.7em; cursor:pointer; display:flex; align-items:center; justify-content:center; padding:3px;">
                &times;
            </button>
        </div>

        <input type="hidden" id="secondary_image_id" name="secondary_image_id" value="<?php echo esc_attr( $image_id ); ?>" />
    </div><?php

    $fields = array(
        array(
            'name'        => 'cta_message',
            'meta_key'    => '_cta_message',
            'label'       => 'Message',
            'placeholder' => 'None',
            'type'        => 'textarea',
            'value'       => get_post_meta( $post->ID, '_cta_message', true ),
        ),
        array(
            'name'        => 'cta_button',
            'meta_key'    => '_cta_button',
            'label'       => 'Button Text',
            'placeholder' => 'None',
            'type'        => 'text',
            'value'       => get_post_meta( $post->ID, '_cta_button', true ),
        ),
    ); ?>

    <span class="cc-meta-heading">Contact Us</span>
    <div class="cc-meta-table">
        <?php foreach ( $fields as $field ) :
            $display_text = ! empty( $field['value'] ) ? $field['value'] : $field['placeholder']; ?>
            <div class="cc-meta-row" data-cc-popover-wrapper data-placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>">
                <span class="cc-meta-label"><?php echo esc_html( $field['label'] ); ?></span>
                <button type="button" class="cc-popover-trigger" aria-expanded="false">
                    <span class="cc-trigger-text"><?php echo esc_html( $display_text ); ?></span>
                    <span class="cc-edit-icon" aria-hidden="true">
                        <svg xmlns="http://w3.org" viewBox="0 0 24 24" width="24" height="24" focusable="false">
                            <path d="m19 7-3-3-8.5 8.5-1 4 4-1L19 7Zm-7 11.5H5V20h7v-1.5Z"></path>
                        </svg>
                    </span>
                </button>

                <div class="cc-popover-box" hidden>
                    <div class="cc-popover-header">
                        <strong><?php echo esc_html( $field['label'] ); ?></strong>
                        <button type="button" class="cc-popover-close" aria-label="Close">
                            <span class="dashicons dashicons-no-alt"></span>
                        </button>
                    </div>

                    <?php if ( 'textarea' === $field['type'] ) : ?>
                        <textarea
                            name="<?php echo esc_attr( $field['name'] ); ?>"
                            rows="4"
                            class="widefat cc-popover-input"
                            placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
                        ><?php echo esc_textarea( $field['value'] ); ?></textarea>
                    <?php else : ?>
                        <input
                            type="text"
                            name="<?php echo esc_attr( $field['name'] ); ?>"
                            value="<?php echo esc_attr( $field['value'] ); ?>"
                            class="widefat cc-popover-input"
                            placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
                        />
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
    (function() {
        var wrappers = document.querySelectorAll('[data-cc-popover-wrapper]');

        function closeAllPopovers(exceptWrapper) {
            wrappers.forEach(function(item) {
                if (item === exceptWrapper) return;
                var box = item.querySelector('.cc-popover-box');
                var btn = item.querySelector('.cc-popover-trigger');
                if (box && !box.hidden) {
                    box.hidden = true;
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        wrappers.forEach(function(wrapper) {
            var trigger = wrapper.querySelector('.cc-popover-trigger');
            var triggerText = wrapper.querySelector('.cc-trigger-text');
            var popover = wrapper.querySelector('.cc-popover-box');
            var closeBtn = wrapper.querySelector('.cc-popover-close');
            var input = wrapper.querySelector('.cc-popover-input');
            var placeholder = wrapper.getAttribute('data-placeholder');

            function openPopover() {
                closeAllPopovers(wrapper);

                var rowRect = wrapper.getBoundingClientRect();
                var sidebar = wrapper.closest('.interface-interface-skeleton__sidebar, #postbox-container-1, .postbox');
                var anchorLeft = sidebar ? sidebar.getBoundingClientRect().left : rowRect.left;
                var popWidth = 280;
                var gap = 16;

                var left = anchorLeft - popWidth - gap;
                var top = rowRect.top - 12;

                if (left < 16) {
                    left = Math.max(16, window.innerWidth - popWidth - 16);
                    top = rowRect.bottom + 6;
                }

                popover.style.top = Math.max(40, top) + 'px';
                popover.style.left = left + 'px';
                popover.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                input.focus();
            }

            function closePopover() {
                popover.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            }

            wrapper.addEventListener('click', function(e) {
                if (popover.contains(e.target)) return;
                e.stopPropagation();
                if (popover.hidden) {
                    openPopover();
                } else {
                    closePopover();
                }
            });

            closeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                closePopover();
            });

            input.addEventListener('input', function() {
                var val = input.value.trim();
                triggerText.textContent = val ? val : placeholder;
            });

            if (input.tagName === 'INPUT') {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        closePopover();
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (!popover.hidden && !wrapper.contains(e.target)) {
                    closePopover();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !popover.hidden) {
                    closePopover();
                }
            });
        });

        window.addEventListener('resize', function() {
            closeAllPopovers(null);
        });
    })();
    </script><?php
}

// Save the attachment ID when the page is saved
function cc_save_page_meta( $post_id ) {

    if ( ! isset( $_POST['properties_nonce'] ) || ! wp_verify_nonce( $_POST['properties_nonce'], 'save_properties' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_page', $post_id ) ) return;

    if ( isset( $_POST['secondary_image_id'] ) && ! empty( $_POST['secondary_image_id'] ) ) {

        update_post_meta( $post_id, '_secondary_image_id', absint( $_POST['secondary_image_id'] ) );
    }
    else {

        delete_post_meta( $post_id, '_secondary_image_id' );
    }

    if (isset($_POST['cta_message'])) {

        update_post_meta( $post_id, '_cta_message', sanitize_textarea_field( wp_unslash( $_POST['cta_message'] ) ) );
    }
    else {
        
        delete_post_meta( $post_id, '_cta_message' );
    }

    if (isset($_POST['cta_button'])) {

        update_post_meta( $post_id, '_cta_button', sanitize_text_field( wp_unslash( $_POST['cta_button'] ) ) );
    }
    else {
        
        delete_post_meta( $post_id, '_cta_button' );
    }
}
add_action( 'save_post_page', 'cc_save_page_meta' );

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

    $inline_css = "
        .wp-style-tooltip {
            position: relative;
        }

        .wp-style-tooltip::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            background: #1e1e1e;
            color: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.4;
            padding: 4px 8px;
            border-radius: 2px;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.12s ease;
            z-index: 100000;
        }

        /* Keep the corner X tooltip from clipping off the right edge of the sidebar */
        .wp-style-tooltip.tooltip-align-right::after {
            left: auto;
            right: 0;
            transform: none;
        }

        .wp-style-tooltip:hover::after,
        .wp-style-tooltip:focus-visible::after {
            opacity: 1;
            visibility: visible;
        }
    ";

    wp_add_inline_style( 'wp-admin', $inline_css );
}
add_action( 'admin_enqueue_scripts', 'cc_secondary_image_scripts' );
