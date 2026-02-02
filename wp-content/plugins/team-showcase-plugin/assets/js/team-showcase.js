/**
 * Team Showcase Plugin JavaScript
 * 
 * @package TeamShowcase
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // Team Showcase main object
    var TeamShowcase = {
        
        // Initialize the plugin
        init: function() {
            console.log('🚀 TeamShowcase Plugin JavaScript Initializing...');
            this.bindEvents();
            this.initFilters();
            this.initAnimations();
            this.initImageModals();
            console.log('✅ TeamShowcase Plugin JavaScript Initialized');
        },

        // Bind events
        bindEvents: function() {
            // Filter form submission
            $(document).on('submit', '.team-showcase-filters .filter-form', this.handleFilterSubmit);
            
            // Filter reset
            $(document).on('click', '.filter-reset', this.handleFilterReset);
            
            // Real-time search
            $(document).on('input', '.team-showcase-filters input[name="search"]', 
                $.debounce(500, this.handleFilterChange)
            );
            
            // Filter dropdowns
            $(document).on('change', '.team-showcase-filters select', this.handleFilterChange);
            
            // Department tabs
            $(document).on('click', '.department-tab', this.handleDepartmentTab);
            
            // Card hover effects
            $(document).on('mouseenter', '.team-member-card', this.handleCardHover);
            $(document).on('mouseleave', '.team-member-card', this.handleCardLeave);
            
            // Bio toggle functionality - using vanilla JavaScript
            this.initBioToggles();
        },

        // Initialize filter functionality
        initFilters: function() {
            var self = this;
            
            // Check if there are filter forms on the page
            $('.team-showcase-filters').each(function() {
                var $form = $(this);
                var container = $form.data('container') || '#team-showcase-results';
                
                // Store container reference
                $form.data('results-container', container);
                
                // Set up filter state from URL parameters
                self.initFilterState($form);
            });
        },

        // Initialize filter state from URL
        initFilterState: function($form) {
            var urlParams = new URLSearchParams(window.location.search);
            
            // Set form values from URL parameters
            urlParams.forEach(function(value, key) {
                var $field = $form.find('[name="' + key + '"]');
                if ($field.length) {
                    $field.val(value);
                }
            });
        },

        // Handle filter form submission
        handleFilterSubmit: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $wrapper = $form.closest('.team-showcase-filters');
            
            TeamShowcase.performAjaxFilter($wrapper);
        },

        // Handle filter reset
        handleFilterReset: function(e) {
            e.preventDefault();
            
            var $form = $(this).closest('.filter-form');
            $form[0].reset();
            
            var $wrapper = $form.closest('.team-showcase-filters');
            TeamShowcase.performAjaxFilter($wrapper);
        },

        // Handle real-time filter changes
        handleFilterChange: function() {
            var $field = $(this);
            var $wrapper = $field.closest('.team-showcase-filters');
            
            TeamShowcase.performAjaxFilter($wrapper);
        },

        // Handle department tab clicks
        handleDepartmentTab: function(e) {
            e.preventDefault();
            
            var $tab = $(this);
            var $wrapper = $tab.closest('.team-showcase-filters');
            var department = $tab.data('department') || '';
            
            console.log('🔄 Department tab clicked:', department);
            
            // Update tab active state
            $wrapper.find('.department-tab').removeClass('active');
            $tab.addClass('active');
            
            // Update hidden field
            var $departmentInput = $wrapper.find('input[name="department"]');
            if ($departmentInput.length === 0) {
                // Create hidden input if it doesn't exist
                $wrapper.find('.filter-form').append('<input type="hidden" name="department" value="' + department + '" />');
            } else {
                $departmentInput.val(department);
            }
            
            console.log('🔍 Department value set to:', department);
            
            // Perform filter
            TeamShowcase.performAjaxFilter($wrapper);
        },

        // Perform AJAX filtering
        performAjaxFilter: function($wrapper) {
            var $form = $wrapper.find('.filter-form');
            var $loading = $wrapper.find('.filter-loading');
            var resultsSelector = $wrapper.data('results-container') || '#team-showcase-results';
            var $resultsContainer = $(resultsSelector);
            
            // If results container doesn't exist, look for team showcase grid after the filters
            if ($resultsContainer.length === 0) {
                $resultsContainer = $wrapper.nextAll('.team-showcase-wrapper').first().find('.team-showcase-grid');
                if ($resultsContainer.length === 0) {
                    $resultsContainer = $('.team-showcase-grid').first();
                }
            }
            
            console.log('🎯 Target container:', resultsSelector, 'Found:', $resultsContainer.length);
            
            if ($resultsContainer.length === 0) {
                console.error('❌ No results container found!');
                TeamShowcase.showError('No results container found');
                return;
            }
            
            // Show loading
            $loading.show();
            
            // Get form data
            var formData = {
                action: 'filter_team_members',
                nonce: team_showcase_ajax.nonce,
                search: $form.find('[name="search"]').val() || '',
                role: $form.find('[name="role"]').val() || '',
                department: $form.find('[name="department"]').val() || '',
                page: 1,
                per_page: 12
            };

            console.log('🚀 AJAX Filter Data:', formData);

            // Make AJAX request
            $.ajax({
                url: team_showcase_ajax.ajax_url,
                type: 'POST',
                data: formData,
                dataType: 'json',
                
                success: function(response) {
                    $loading.hide();
                    console.log('✅ AJAX Success:', response);
                    
                    if (response.success && response.data) {
                        // Update results
                        $resultsContainer.html(response.data.html);
                        
                        // Animate new results
                        TeamShowcase.animateResults($resultsContainer);
                        
                        // Update URL without page reload
                        TeamShowcase.updateURL($form);
                        
                        // Trigger custom event
                        $(document).trigger('teamShowcaseFiltered', [response.data]);
                        
                    } else {
                        console.error('❌ AJAX Error Response:', response);
                        TeamShowcase.showError(team_showcase_ajax.strings.error);
                    }
                },
                
                error: function(xhr, status, error) {
                    $loading.hide();
                    console.error('❌ AJAX Request Failed:', xhr, status, error);
                    TeamShowcase.showError('AJAX Error: ' + status + ' - ' + error);
                }
            });
        },

        // Update URL parameters
        updateURL: function($form) {
            var params = new URLSearchParams();
            
            $form.find('input, select').each(function() {
                var $field = $(this);
                var name = $field.attr('name');
                var value = $field.val();
                
                if (value && value !== 'all' && value !== '') {
                    params.set(name, value);
                }
            });
            
            var newURL = window.location.pathname;
            if (params.toString()) {
                newURL += '?' + params.toString();
            }
            
            window.history.replaceState({}, '', newURL);
        },

        // Show error message
        showError: function(message) {
            var $error = $('<div class="filter-error" style="color: #dc3232; text-align: center; padding: 15px; background: #f8f9fa; border: 1px solid #dc3232; border-radius: 4px; margin: 15px 0;">' + message + '</div>');
            
            // Show error temporarily
            $('.team-showcase-filters').after($error);
            
            setTimeout(function() {
                $error.fadeOut(function() {
                    $error.remove();
                });
            }, 5000);
        },

        // Handle card hover
        handleCardHover: function() {
            $(this).addClass('hovered');
        },

        // Handle card leave
        handleCardLeave: function() {
            $(this).removeClass('hovered');
        },

        // Initialize bio toggles with vanilla JavaScript
        initBioToggles: function() {
            var self = this;
            
            console.log('🚀 Initializing Bio Toggles...');
            
            // Count existing toggles on page
            var existingToggles = document.querySelectorAll('.bio-toggle');
            console.log('📊 Found ' + existingToggles.length + ' bio toggle buttons on page');
            
            // Log each toggle found
            existingToggles.forEach(function(button, index) {
                console.log('🔘 Toggle ' + (index + 1) + ':', {
                    button: button,
                    container: button.closest('.bio-container'),
                    remaining: button.closest('.bio-container') ? button.closest('.bio-container').querySelector('.bio-remaining') : null
                });
                button.setAttribute('aria-expanded', 'false');
            });
            
            // Set up event delegation for bio toggles
            document.addEventListener('click', function(e) {
                console.log('🖱️ Document click detected:', e.target);
                
                if (e.target.classList.contains('bio-toggle') || e.target.closest('.bio-toggle')) {
                    console.log('✅ Bio toggle clicked!');
                    e.preventDefault();
                    e.stopPropagation(); // Prevent event bubbling
                    
                    var button = e.target.classList.contains('bio-toggle') ? 
                                e.target : e.target.closest('.bio-toggle');
                    
                    // Check if this handler should handle this click
                    if (!button.hasAttribute('data-handler-assigned')) {
                        button.setAttribute('data-handler-assigned', 'plugin');
                    }
                    
                    if (button.getAttribute('data-handler-assigned') === 'plugin') {
                        self.handleBioToggleVanilla(button);
                    }
                } else {
                    console.log('❌ Not a bio toggle');
                }
            });
            
            console.log('✅ Bio toggle event delegation set up');
        },

        // Handle bio toggle with vanilla JavaScript
        handleBioToggleVanilla: function(button) {
            console.log('🔘 Bio Toggle Clicked (Plugin)');
            
            var container = button.closest('.bio-container');
            var remaining = container.querySelector('.bio-remaining');
            var readMore = button.querySelector('.read-more');
            var readLess = button.querySelector('.read-less');
            var isExpanded = button.getAttribute('aria-expanded') === 'true';
            
            // Prevent multiple rapid clicks
            if (button.hasAttribute('data-processing')) {
                console.log('⚠️ Toggle already processing, ignoring click');
                return;
            }
            
            button.setAttribute('data-processing', 'true');
            
            console.log('📊 Toggle State:', {
                isExpanded: isExpanded,
                remainingElement: remaining,
                remainingText: remaining ? remaining.textContent : 'NOT FOUND',
                remainingDisplay: remaining ? remaining.style.display : 'N/A',
                containerHTML: container ? container.innerHTML : 'NO CONTAINER'
            });
            
            if (isExpanded) {
                console.log('📉 Collapsing bio...');
                // Collapse
                remaining.classList.remove('expanded');
                readMore.style.display = 'inline';
                readLess.style.display = 'none';
                button.setAttribute('aria-expanded', 'false');
                
                // Hide after animation
                setTimeout(function() {
                    if (button.getAttribute('aria-expanded') === 'false') {
                        remaining.style.display = 'none';
                        console.log('✅ Bio collapsed and hidden');
                    }
                    button.removeAttribute('data-processing');
                }, 300);
            } else {
                console.log('📈 Expanding bio...');
                console.log('📄 Full remaining text:', remaining.textContent);
                console.log('🎯 Text length:', remaining.textContent.length);
                
                // Expand
                remaining.style.display = 'inline';
                
                // Force reflow then add expanded class
                remaining.offsetHeight;
                remaining.classList.add('expanded');
                
                readMore.style.display = 'none';
                readLess.style.display = 'inline';
                button.setAttribute('aria-expanded', 'true');
                
                setTimeout(function() {
                    button.removeAttribute('data-processing');
                }, 300);
                
                console.log('✅ Bio expanded, final state:', {
                    display: remaining.style.display,
                    hasExpandedClass: remaining.classList.contains('expanded'),
                    opacity: window.getComputedStyle(remaining).opacity,
                    transform: window.getComputedStyle(remaining).transform,
                    visibleText: remaining.textContent
                });
            }
        },

        // Initialize animations
        initAnimations: function() {
            // Fade in cards on page load
            $('.team-member-card').each(function(index) {
                var $card = $(this);
                
                setTimeout(function() {
                    $card.addClass('fade-in');
                }, index * 100);
            });
        },

        // Animate filter results
        animateResults: function($container) {
            var $cards = $container.find('.team-member-card');
            
            // Remove animation classes
            $cards.removeClass('fade-in');
            
            // Add animation with staggered delay
            $cards.each(function(index) {
                var $card = $(this);
                
                setTimeout(function() {
                    $card.addClass('fade-in');
                }, index * 50);
            });
            
            // Re-initialize bio toggles for new content
            this.initBioToggles();
            
            // Re-initialize image modals for new content
            this.initImageModals();
        },

        // Initialize image modals for team photos
        initImageModals: function() {
            console.log('🖼️ Initializing Image Modals (Plugin)...');
            
            var images = document.querySelectorAll('.team-member-card img:not([data-modal-enabled])');
            console.log('🔍 Found ' + images.length + ' new images to enable modals');
            
            var self = this;
            images.forEach(function(img) {
                self.setupImageModal(img);
            });
        },

        // Setup individual image modal
        setupImageModal: function(img) {
            if (img.hasAttribute('data-modal-enabled')) {
                return;
            }
            
            img.setAttribute('data-modal-enabled', 'true');
            img.style.cursor = 'pointer';
            img.title = 'Click to view larger image';
            
            img.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var imgSrc = this.src || this.getAttribute('src');
                var imgAlt = this.alt || this.getAttribute('alt') || 'Team member photo';
                
                TeamShowcase.createImageModal(imgSrc, imgAlt);
            });
        },

        // Create image modal
        createImageModal: function(imgSrc, imgAlt) {
            console.log('🖱️ Creating image modal...');
            
            var modal = document.createElement('div');
            modal.className = 'image-modal-overlay';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.9);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 10000;
                cursor: pointer;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            
            var modalContent = document.createElement('div');
            modalContent.style.cssText = `
                position: relative; 
                max-width: 90%; 
                max-height: 90%;
                transform: scale(0.8);
                transition: transform 0.3s ease;
            `;
            
            var img = document.createElement('img');
            img.src = imgSrc;
            img.alt = imgAlt;
            img.style.cssText = `
                max-width: 100%;
                max-height: 100vh;
                width: auto;
                height: auto;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
                object-fit: contain;
            `;
            
            var closeBtn = document.createElement('button');
            closeBtn.innerHTML = '&times;';
            closeBtn.setAttribute('aria-label', 'Close image modal');
            closeBtn.style.cssText = `
                position: absolute;
                top: -15px;
                right: -15px;
                background: rgba(255, 255, 255, 0.95);
                border: none;
                border-radius: 50%;
                width: 45px;
                height: 45px;
                font-size: 24px;
                font-weight: bold;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #333;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                transition: all 0.2s ease;
                z-index: 10001;
            `;
            
            modalContent.appendChild(img);
            modalContent.appendChild(closeBtn);
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Animate modal in
            setTimeout(function() {
                modal.style.opacity = '1';
                modalContent.style.transform = 'scale(1)';
            }, 10);
            
            // Close modal function
            function closeModal() {
                modal.style.opacity = '0';
                modalContent.style.transform = 'scale(0.8)';
                
                setTimeout(function() {
                    if (modal.parentNode) {
                        modal.parentNode.removeChild(modal);
                    }
                }, 300);
            }
            
            // Event handlers
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            
            closeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                closeModal();
            });
            
            // ESC key handler
            var escHandler = function(e) {
                if (e.key === 'Escape') {
                    closeModal();
                    document.removeEventListener('keydown', escHandler);
                }
            };
            document.addEventListener('keydown', escHandler);
        },

        // Load more functionality (for pagination)
        loadMore: function(page, $container) {
            var $wrapper = $('.team-showcase-filters');
            var $form = $wrapper.find('.filter-form');
            var $loading = $wrapper.find('.filter-loading');
            
            $loading.show();
            
            var formData = {
                action: 'filter_team_members',
                nonce: team_showcase_ajax.nonce,
                search: $form.find('[name="search"]').val() || '',
                role: $form.find('[name="role"]').val() || '',
                department: $form.find('[name="department"]').val() || '',
                page: page,
                per_page: 12
            };

            $.ajax({
                url: team_showcase_ajax.ajax_url,
                type: 'POST',
                data: formData,
                dataType: 'json',
                
                success: function(response) {
                    $loading.hide();
                    
                    if (response.success && response.data) {
                        // Append new results
                        $container.append(response.data.html);
                        
                        // Animate new cards
                        var $newCards = $container.find('.team-member-card:not(.fade-in)');
                        TeamShowcase.animateResults($newCards);
                        
                    } else {
                        TeamShowcase.showError(team_showcase_ajax.strings.error);
                    }
                },
                
                error: function() {
                    $loading.hide();
                    TeamShowcase.showError(team_showcase_ajax.strings.error);
                }
            });
        }
    };

    // Debounce utility function
    $.debounce = function(delay, fn) {
        var timer = null;
        return function() {
            var context = this;
            var args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function() {
                fn.apply(context, args);
            }, delay);
        };
    };

    // Initialize when document is ready
    $(document).ready(function() {
        console.log('📄 Document ready, starting TeamShowcase...');
        TeamShowcase.init();
        
        // Also try direct initialization for bio toggles
        setTimeout(function() {
            console.log('⏰ Delayed bio toggle check...');
            var toggles = document.querySelectorAll('.bio-toggle');
            console.log('🔍 Found ' + toggles.length + ' bio toggles after delay');
            
            // Remove this direct handler setup to avoid conflicts
            // The event delegation should handle everything
            
        }, 1000);
    });

    // Expose TeamShowcase object globally
    window.TeamShowcase = TeamShowcase;
    
    // Global debugging function
    window.debugBioToggles = function() {
        console.log('🔍 Bio Toggle Debug Info:');
        console.log('📊 Bio containers:', document.querySelectorAll('.bio-container').length);
        console.log('📊 Bio toggles:', document.querySelectorAll('.bio-toggle').length);
        console.log('📊 Bio remaining:', document.querySelectorAll('.bio-remaining').length);
        console.log('📊 Read more spans:', document.querySelectorAll('.read-more').length);
        
        var containers = document.querySelectorAll('.bio-container');
        containers.forEach(function(container, index) {
            console.log('Container ' + (index + 1) + ':', container.innerHTML);
        });
    };

})(jQuery);