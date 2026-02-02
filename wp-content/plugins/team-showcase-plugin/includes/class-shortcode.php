<?php
/**
 * Shortcode functionality for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Showcase Shortcode class
 */
class Team_Showcase_Shortcode {

    /**
     * Constructor
     */
    public function __construct() {
        add_shortcode('team_showcase', array($this, 'team_showcase_shortcode'));
    }

    /**
     * Team showcase shortcode
     */
    public function team_showcase_shortcode($atts) {
        $atts = shortcode_atts(array(
            'limit' => -1,
            'columns' => 3,
            'role' => '',
            'department' => '',
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'show_bio' => 'true',
            'show_filter' => 'false',
            'layout' => 'grid',
            'class' => '',
            'bio_limit' => 100, // Character limit for bio preview
        ), $atts);

        // Check for URL parameters and override shortcode attributes if present
        if (isset($_GET['role']) && !empty($_GET['role'])) {
            $atts['role'] = sanitize_text_field($_GET['role']);
        }
        
        if (isset($_GET['department']) && !empty($_GET['department'])) {
            $atts['department'] = sanitize_text_field($_GET['department']);
        }

        // Build query arguments
        $query_args = array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'posts_per_page' => intval($atts['limit']),
            'orderby' => sanitize_text_field($atts['orderby']),
            'order' => strtoupper($atts['order']) === 'DESC' ? 'DESC' : 'ASC',
            'meta_query' => array(),
            'tax_query' => array(),
        );

        // Add role filter
        if (!empty($atts['role'])) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_role',
                'field' => 'slug',
                'terms' => sanitize_text_field($atts['role']),
            );
        }

        // Add department filter
        if (!empty($atts['department'])) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_department',
                'field' => 'slug',
                'terms' => sanitize_text_field($atts['department']),
            );
        }

        // Execute query
        $team_query = new WP_Query($query_args);

        if (!$team_query->have_posts()) {
            return '<p class="team-showcase-no-results">' . __('No team members found.', 'team-showcase') . '</p>';
        }

        // Start output buffering
        ob_start();

        // Output wrapper
        $columns = max(1, min(6, intval($atts['columns'])));
        $wrapper_classes = array(
            'team-showcase-wrapper',
            'layout-' . sanitize_html_class($atts['layout']),
            'columns-' . $columns,
        );

        if (!empty($atts['class'])) {
            $wrapper_classes[] = sanitize_html_class($atts['class']);
        }

        echo '<div class="' . implode(' ', $wrapper_classes) . '">';
        
        // Show filter dropdown if enabled
        if ('true' === $atts['show_filter']) {
            $this->render_filter_dropdown($atts);
        }
        
        echo '<div class="team-showcase-grid">';

        // Loop through team members
        while ($team_query->have_posts()) {
            $team_query->the_post();
            $this->render_team_member($atts);
        }

        echo '</div>'; // .team-showcase-grid
        echo '</div>'; // .team-showcase-wrapper

        wp_reset_postdata();

        return ob_get_clean();
    }

    /**
     * Render individual team member
     */
    private function render_team_member($atts) {
        $post_id = get_the_ID();
        $meta = Team_Showcase_Meta_Boxes::get_team_member_meta($post_id);

        echo '<div class="team-member-card">';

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
        if ('true' === $atts['show_bio'] && !empty($meta['short_bio'])) {
            echo '<div class="team-member-bio">';
            $bio_limit = max(50, intval($atts['bio_limit'])); // Minimum 50 characters
            $this->render_bio_with_toggle($meta['short_bio'], $bio_limit);
            echo '</div>';
        }

        echo '</div>'; // .team-member-content
        echo '</div>'; // .team-member-card
    }

    /**
     * Get team roles for filtering
     */
    public static function get_team_roles() {
        $roles = get_terms(array(
            'taxonomy' => 'team_role',
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        return is_wp_error($roles) ? array() : $roles;
    }

    /**
     * Get team departments for filtering
     */
    public static function get_team_departments() {
        $departments = get_terms(array(
            'taxonomy' => 'team_department',
            'hide_empty' => true,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        return is_wp_error($departments) ? array() : $departments;
    }

    /**
     * Render bio with read more/less toggle
     */
    private function render_bio_with_toggle($bio, $char_limit = 100) {
        $bio = esc_html($bio);
        
        // Debug: Log the original bio
        error_log('🔍 Original bio length: ' . strlen($bio));
        error_log('🔍 Original bio: ' . $bio);
        error_log('🔍 Character limit: ' . $char_limit);
        
        // If bio is short enough, show it all
        if (strlen($bio) <= $char_limit) {
            echo '<p>' . $bio . '</p>';
            error_log('✅ Bio is short, showing complete text');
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
        
        // Debug: Log the split
        error_log('📝 Preview text: ' . $preview);
        error_log('📝 Preview length: ' . strlen($preview));
        error_log('📝 Remaining text: ' . $remaining);
        error_log('📝 Remaining length: ' . strlen($remaining));
        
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
        
        error_log('✅ Bio toggle HTML generated');
    }

    /**
     * Render filter dropdown
     */
    private function render_filter_dropdown($atts) {
        // Get all roles and departments
        $roles = $this->get_team_roles();
        $departments = $this->get_team_departments();
        
        if (empty($roles) && empty($departments)) {
            return;
        }

        $current_role = sanitize_text_field($_GET['role'] ?? $atts['role'] ?? '');
        $current_department = sanitize_text_field($_GET['department'] ?? $atts['department'] ?? '');

        echo '<div class="team-showcase-filters">';
        
        if (!empty($roles)) {
            echo '<div class="team-filter-group">';
            echo '<label for="team-role-filter">' . __('Filter by Role:', 'team-showcase') . '</label>';
            echo '<select id="team-role-filter" class="team-filter-dropdown" data-filter="role">';
            echo '<option value="">' . __('All Roles', 'team-showcase') . '</option>';
            
            foreach ($roles as $role) {
                $selected = ($current_role === $role->slug) ? ' selected' : '';
                echo '<option value="' . esc_attr($role->slug) . '"' . $selected . '>';
                echo esc_html($role->name);
                echo '</option>';
            }
            
            echo '</select>';
            echo '</div>';
        }
        
        if (!empty($departments)) {
            echo '<div class="team-filter-group">';
            echo '<label for="team-department-filter">' . __('Filter by Department:', 'team-showcase') . '</label>';
            echo '<select id="team-department-filter" class="team-filter-dropdown" data-filter="department">';
            echo '<option value="">' . __('All Departments', 'team-showcase') . '</option>';
            
            foreach ($departments as $department) {
                $selected = ($current_department === $department->slug) ? ' selected' : '';
                echo '<option value="' . esc_attr($department->slug) . '"' . $selected . '>';
                echo esc_html($department->name);
                echo '</option>';
            }
            
            echo '</select>';
            echo '</div>';
        }
        
        echo '</div>'; // .team-showcase-filters
    }
}