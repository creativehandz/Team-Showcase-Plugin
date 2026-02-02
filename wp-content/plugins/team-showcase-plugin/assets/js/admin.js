/**
 * Team Showcase Admin JavaScript
 * 
 * @package TeamShowcase
 * @since 1.0.0
 */

(function($) {
    'use strict';

    var TeamShowcaseAdmin = {
        
        init: function() {
            this.bindEvents();
            this.initCharacterCounter();
        },

        bindEvents: function() {
            // Media uploader for team member photos
            $(document).on('click', '.upload-photo-button', this.handleMediaUpload);
            $(document).on('click', '.remove-photo-button', this.handlePhotoRemoval);
        },

        initCharacterCounter: function() {
            // Character counter is handled in the meta boxes class PHP
            // This can be extended for additional JavaScript functionality
        },

        handleMediaUpload: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var $container = $button.closest('td');
            
            // Create media uploader
            var mediaUploader = wp.media({
                title: 'Select Team Member Photo',
                button: {
                    text: 'Use this photo'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            // Handle media selection
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                
                // Set featured image
                wp.media.featuredImage.set(attachment.id);
                
                // Update preview if exists
                var $preview = $container.find('.photo-preview img');
                if ($preview.length) {
                    $preview.attr('src', attachment.sizes.thumbnail.url);
                } else {
                    $container.append('<div class="photo-preview"><img src="' + attachment.sizes.thumbnail.url + '" alt="Team member photo" /></div>');
                }
                
                // Show remove button
                $container.find('.remove-photo-button').show();
            });

            // Open media uploader
            mediaUploader.open();
        },

        handlePhotoRemoval: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var $container = $button.closest('td');
            
            // Remove featured image
            wp.media.featuredImage.remove();
            
            // Remove preview
            $container.find('.photo-preview').remove();
            
            // Hide remove button
            $button.hide();
        }
    };

    // Initialize when document is ready
    $(document).ready(function() {
        TeamShowcaseAdmin.init();
    });

})(jQuery);