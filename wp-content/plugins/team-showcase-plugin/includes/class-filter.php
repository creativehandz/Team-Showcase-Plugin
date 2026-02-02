<?php
/**
 * Advanced filtering functionality for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Showcase Filter class
 */
class Team_Showcase_Filter {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_ajax_filter_team_members', array($this, 'ajax_filter_team_members'));
        add_action('wp_ajax_nopriv_filter_team_members', array($this, 'ajax_filter_team_members'));
        add_shortcode('team_showcase_filters', array($this, 'filter_shortcode'));
    }

    /**
     * AJAX handler for filtering team members
     */
    public function ajax_filter_team_members() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'team_showcase_nonce')) {
            wp_send_json_error(__('Security check failed', 'team-showcase'));
            return;
        }

        try {
            // Get filter parameters
            $search = sanitize_text_field($_POST['search'] ?? '');
            $role = sanitize_text_field($_POST['role'] ?? '');
            $department = sanitize_text_field($_POST['department'] ?? '');
            $page = max(1, intval($_POST['page'] ?? 1));
            $per_page = max(1, min(50, intval($_POST['per_page'] ?? 12)));

            error_log('🔍 Team Showcase Filter AJAX - Params: ' . json_encode([
                'search' => $search,
                'role' => $role,
                'department' => $department,
                'page' => $page,
                'per_page' => $per_page
            ]));

            // Build query arguments
        $query_args = array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'posts_per_page' => $per_page,
            'paged' => $page,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'meta_query' => array(),
            'tax_query' => array(),
        );

        // Add search filter
        if (!empty($search)) {
            $query_args['s'] = $search;
            
            // Also search in meta fields
            $query_args['meta_query'][] = array(
                'relation' => 'OR',
                array(
                    'key' => '_team_member_role',
                    'value' => $search,
                    'compare' => 'LIKE',
                ),
                array(
                    'key' => '_team_member_short_bio',
                    'value' => $search,
                    'compare' => 'LIKE',
                ),
                array(
                    'key' => '_team_member_skills',
                    'value' => $search,
                    'compare' => 'LIKE',
                ),
            );
        }

        // Add role filter
        if (!empty($role) && 'all' !== $role) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_role',
                'field' => 'slug',
                'terms' => $role,
            );
        }

        // Add department filter
        if (!empty($department) && 'all' !== $department) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_department',
                'field' => 'slug',
                'terms' => $department,
            );
        }

        // Execute query
        $team_query = new WP_Query($query_args);

        // Prepare response
        $response = array(
            'success' => true,
            'data' => array(
                'members' => array(),
                'found_posts' => $team_query->found_posts,
                'max_pages' => $team_query->max_num_pages,
                'current_page' => $page,
            ),
        );

        // Generate team member HTML
        if ($team_query->have_posts()) {
            ob_start();
            
            while ($team_query->have_posts()) {
                $team_query->the_post();
                $this->render_team_member_ajax();
            }
            
            $response['data']['html'] = ob_get_clean();
            wp_reset_postdata();
        } else {
            $response['data']['html'] = '<div class="no-results"><p>' . __('No team members found matching your criteria.', 'team-showcase') . '</p></div>';
        }

        error_log('✅ Team Showcase Filter AJAX - Success: Found ' . $team_query->found_posts . ' posts');
        wp_send_json($response);
        
        } catch (Exception $e) {
            error_log('❌ Team Showcase Filter AJAX Error: ' . $e->getMessage());
            wp_send_json_error('Filter error: ' . $e->getMessage());
        }
    }

    /**
     * Render team member for AJAX response
     */
    private function render_team_member_ajax() {
        $post_id = get_the_ID();
        $meta = Team_Showcase_Meta_Boxes::get_team_member_meta($post_id);

        echo '<div class="team-member-card" data-id="' . $post_id . '">';

        // Photo
        if (has_post_thumbnail()) {
            echo '<div class="team-member-photo">';
            echo '<a href="' . esc_url(get_permalink()) . '">';
            the_post_thumbnail('medium', array(
                'alt' => esc_attr(get_the_title()),
                'loading' => 'lazy',
            ));
            echo '</a>';
            echo '</div>';
        } else {
            echo '<div class="team-member-photo placeholder">';
            echo '<div class="placeholder-avatar">';
            echo '<span class="dashicons dashicons-admin-users"></span>';
            echo '</div>';
            echo '</div>';
        }

        // Content
        echo '<div class="team-member-content">';

        // Name
        echo '<h3 class="team-member-name">';
        echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
        echo '</h3>';

        // Role
        if (!empty($meta['role'])) {
            echo '<p class="team-member-role">' . esc_html($meta['role']) . '</p>';
        }

        // Short Bio
        if (!empty($meta['short_bio'])) {
            echo '<div class="team-member-bio">';
            $this->render_bio_with_toggle($meta['short_bio'], 100);
            echo '</div>';
        }

        // Experience
        if (!empty($meta['experience'])) {
            echo '<p class="team-member-experience">';
            echo sprintf(
                _n('%d year of experience', '%d years of experience', $meta['experience'], 'team-showcase'),
                $meta['experience']
            );
            echo '</p>';
        }

        // Social Links - simplified version without get_social_links method
        // You can expand this later if needed
        
        echo '</div>'; // .team-member-content
        echo '</div>'; // .team-member-card
    }

    /**
     * Render bio with read more/less toggle
     */
    private function render_bio_with_toggle($bio, $char_limit = 100) {
        $bio = esc_html($bio);
        
        // Debug: Log the original bio (for AJAX)
        error_log('🔍 AJAX Bio length: ' . strlen($bio));
        error_log('🔍 AJAX Bio: ' . $bio);
        error_log('🔍 AJAX Character limit: ' . $char_limit);
        
        // If bio is short enough, show it all
        if (strlen($bio) <= $char_limit) {
            echo '<p>' . $bio . '</p>';
            error_log('✅ AJAX Bio is short, showing complete text');
            return;
        }
        
        // Find a good break point (ideally at a word boundary)
        $preview = substr($bio, 0, $char_limit);
        $last_space = strrpos($preview, ' ');
        
        // Use word boundary if it's reasonable, otherwise use character limit
        if ($last_space !== false && $last_space > $char_limit * 0.7) {
            $preview = substr($bio, 0, $last_space);
            $remaining = substr($bio, $last_space + 1); // Skip the space
        } else {
            $remaining = substr($bio, $char_limit);
        }
        
        // Debug: Log the split (for AJAX)
        error_log('📝 AJAX Preview: ' . $preview);
        error_log('📝 AJAX Remaining: ' . $remaining);
        
        echo '<div class="bio-container">';
        echo '<p class="bio-text">';
        echo '<span class="bio-preview">' . trim($preview) . '</span>';
        echo '<span class="bio-remaining" style="display: none;">' . trim($remaining) . '</span>';
        echo '</p>';
        echo '<button class="bio-toggle" type="button" aria-expanded="false">';
        echo '<span class="read-more">' . __('Read more', 'team-showcase') . '</span>';
        echo '<span class="read-less" style="display: none;">' . __('Read less', 'team-showcase') . '</span>';
        echo '</button>';
        echo '</div>';
        
        error_log('✅ AJAX Bio toggle HTML generated');
    }

    /**
     * Filter form shortcode
     */
    public function filter_shortcode($atts) {
        $atts = shortcode_atts(array(
            'show_search' => 'false', // Changed default to false
            'show_role_filter' => 'true',
            'show_department_filter' => 'true',
            'show_department_tabs' => 'false',
            'ajax_container' => '#team-showcase-results',
        ), $atts);

        ob_start();

        echo '<div class="team-showcase-filters" data-container="' . esc_attr($atts['ajax_container']) . '">';
        echo '<form class="filter-form" method="get">';
        
        // Department tabs (if enabled)
        if ('true' === $atts['show_department_tabs']) {
            $this->render_department_tabs();
        }

        // Search field
        if ('true' === $atts['show_search']) {
            echo '<div class="filter-group search-group">';
            echo '<label for="team-search">' . __('Search Team Members', 'team-showcase') . '</label>';
            echo '<input type="text" id="team-search" name="search" placeholder="' . esc_attr__('Search by name, role, or skills...', 'team-showcase') . '" />';
            echo '</div>';
        }

        // Role filter
        if ('true' === $atts['show_role_filter']) {
            $roles = Team_Showcase_Shortcode::get_team_roles();
            
            if (!empty($roles)) {
                echo '<div class="filter-group role-group">';
                echo '<label for="team-role">' . __('', 'team-showcase') . '</label>';
                echo '<select id="team-role" name="role">';
                echo '<option value="all">' . __('All Roles', 'team-showcase') . '</option>';
                
                foreach ($roles as $role) {
                    echo '<option value="' . esc_attr($role->slug) . '">' . esc_html($role->name) . '</option>';
                }
                
                echo '</select>';
                echo '</div>';
            }
        }

        // Department filter (only if tabs are not being used)
        if ('true' === $atts['show_department_filter'] && 'true' !== $atts['show_department_tabs']) {
            $departments = Team_Showcase_Shortcode::get_team_departments();
            
            if (!empty($departments)) {
                echo '<div class="filter-group department-group">';
                echo '<label for="team-department">' . __('Filter by Department', 'team-showcase') . '</label>';
                echo '<select id="team-department" name="department">';
                echo '<option value="all">' . __('All Departments', 'team-showcase') . '</option>';
                
                foreach ($departments as $department) {
                    echo '<option value="' . esc_attr($department->slug) . '">' . esc_html($department->name) . '</option>';
                }
                
                echo '</select>';
                echo '</div>';
            }
        }

        // Filter buttons
        echo '<div class="filter-actions">';
        echo '<button type="submit" class="filter-submit">' . __('Filter', 'team-showcase') . '</button>';
        echo '<button type="reset" class="filter-reset">' . __('Clear', 'team-showcase') . '</button>';
        echo '</div>';

        echo '</form>';

        // Loading indicator
        echo '<div class="filter-loading" style="display: none;">';
        echo '<span class="spinner"></span>';
        echo '<span class="loading-text">' . __('Loading...', 'team-showcase') . '</span>';
        echo '</div>';

        echo '</div>'; // .team-showcase-filters

        return ob_get_clean();
    }

    /**
     * Get filter parameters from URL
     */
    public static function get_filter_params() {
        return array(
            'search' => sanitize_text_field($_GET['search'] ?? ''),
            'role' => sanitize_text_field($_GET['role'] ?? ''),
            'department' => sanitize_text_field($_GET['department'] ?? ''),
            'page' => max(1, intval($_GET['paged'] ?? 1)),
        );
    }

    /**
     * Render department tabs
     */
    private function render_department_tabs() {
        $departments = Team_Showcase_Shortcode::get_team_departments();
        
        if (empty($departments)) {
            return;
        }

        $current_department = sanitize_text_field($_GET['department'] ?? '');

        echo '<div class="department-tabs">';
        echo '<div class="tab-navigation">';
        
        // "All" tab
        $all_active = empty($current_department) ? ' active' : '';
        echo '<button type="button" class="department-tab' . $all_active . '" data-department="">';
        echo esc_html__('All', 'team-showcase');
        echo '</button>';
        
        // Department tabs
        foreach ($departments as $department) {
            $active = ($current_department === $department->slug) ? ' active' : '';
            echo '<button type="button" class="department-tab' . $active . '" data-department="' . esc_attr($department->slug) . '">';
            echo esc_html($department->name);
            echo '</button>';
        }
        
        echo '</div>'; // .tab-navigation
        echo '<input type="hidden" name="department" value="' . esc_attr($current_department) . '" />';
        echo '</div>'; // .department-tabs
    }
}