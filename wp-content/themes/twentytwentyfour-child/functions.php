<?php
/**
 * Functions and definitions for Twenty Twenty-Four Child Theme
 *
 * @package TwentyTwentyFour_Child
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue parent and child theme styles
 */
function twentytwentyfour_child_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
        'twentytwentyfour-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );
    
    // Enqueue child theme stylesheet
    wp_enqueue_style(
        'twentytwentyfour-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('twentytwentyfour-parent-style'),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue team showcase JavaScript on single team member pages
    if (is_singular('team_member')) {
        wp_enqueue_script(
            'team-showcase-js',
            get_stylesheet_directory_uri() . '/js/team-showcase.js',
            array('jquery'),
            wp_get_theme()->get('Version'),
            true
        );
    }
    
    // Enqueue team showcase filter JavaScript on pages with team showcase shortcode
    global $post;
    if (isset($post->post_content) && has_shortcode($post->post_content, 'team_showcase')) {
        wp_enqueue_script(
            'team-showcase-filter-js',
            get_stylesheet_directory_uri() . '/js/team-showcase-filter.js',
            array('jquery'),
            wp_get_theme()->get('Version'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'twentytwentyfour_child_enqueue_styles');

/**
 * Add theme support for post thumbnails if not already supported
 */
function twentytwentyfour_child_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'twentytwentyfour_child_setup');