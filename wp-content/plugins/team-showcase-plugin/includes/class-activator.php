<?php
/**
 * Activation hooks for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Showcase Activation class
 */
class Team_Showcase_Activator {

    /**
     * Plugin activation tasks
     */
    public static function activate() {
        // Create custom post type
        if (class_exists('Team_Showcase_Post_Type')) {
            $post_type = new Team_Showcase_Post_Type();
            $post_type->register_post_type();
            $post_type->register_taxonomy();
        }

        // Flush rewrite rules to ensure custom post type URLs work
        flush_rewrite_rules();

        // Set default plugin options
        self::set_default_options();

        // Create database table for analytics (if needed in future)
        // self::create_analytics_table();
    }

    /**
     * Plugin deactivation tasks
     */
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Set default plugin options
     */
    private static function set_default_options() {
        $default_options = array(
            'version' => '1.0.0',
            'grid_columns' => 3,
            'enable_filtering' => true,
            'show_bio' => true,
            'photo_size' => 'medium',
            'date_installed' => current_time('mysql'),
        );

        add_option('team_showcase_options', $default_options);
    }

    /**
     * Plugin uninstall cleanup
     */
    public static function uninstall() {
        // Only run if uninstall constant is defined
        if (!defined('WP_UNINSTALL_PLUGIN')) {
            return;
        }

        // Delete all team member posts
        $posts = get_posts(array(
            'post_type' => 'team_member',
            'numberposts' => -1,
            'post_status' => 'any',
        ));

        foreach ($posts as $post) {
            wp_delete_post($post->ID, true);
        }

        // Delete taxonomies
        $terms = get_terms(array(
            'taxonomy' => array('team_role', 'team_department'),
            'hide_empty' => false,
        ));

        foreach ($terms as $term) {
            wp_delete_term($term->term_id, $term->taxonomy);
        }

        // Delete plugin options
        delete_option('team_showcase_options');

        // Clear any cached data
        wp_cache_flush();
    }
}