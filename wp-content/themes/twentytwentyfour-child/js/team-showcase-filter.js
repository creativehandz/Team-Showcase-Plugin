/**
 * Team Showcase Filter functionality
 */
(function($) {
    'use strict';

    var TeamShowcaseFilter = {
        
        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            // Handle filter dropdown changes
            $(document).on('change', '.team-filter-dropdown', this.handleFilterChange);
        },

        handleFilterChange: function() {
            var currentUrl = new URL(window.location.href);
            var filterType = $(this).data('filter');
            var filterValue = $(this).val();

            // Update URL parameters
            if (filterValue) {
                currentUrl.searchParams.set(filterType, filterValue);
            } else {
                currentUrl.searchParams.delete(filterType);
            }

            // Reload page with new parameters
            window.location.href = currentUrl.toString();
        }
    };

    // Initialize when document is ready
    $(document).ready(function() {
        TeamShowcaseFilter.init();
    });

})(jQuery);