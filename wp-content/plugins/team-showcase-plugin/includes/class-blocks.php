<?php
/**
 * Gutenberg Blocks for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Showcase Blocks class
 */
class Team_Showcase_Blocks {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'register_blocks'));
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_block_editor_assets'));
    }

    /**
     * Register Gutenberg blocks
     */
    public function register_blocks() {
        // Check if Gutenberg is active
        if (!function_exists('register_block_type')) {
            return;
        }

        // Register Team Showcase block
        register_block_type('team-showcase/team-grid', array(
            'editor_script' => 'team-showcase-blocks',
            'editor_style' => 'team-showcase-blocks-editor',
            'style' => 'team-showcase-public',
            'render_callback' => array($this, 'render_team_showcase_block'),
            'attributes' => array(
                'columns' => array(
                    'type' => 'number',
                    'default' => 3,
                ),
                'limit' => array(
                    'type' => 'number',
                    'default' => -1,
                ),
                'showBio' => array(
                    'type' => 'boolean',
                    'default' => true,
                ),
                'bioLimit' => array(
                    'type' => 'number',
                    'default' => 100,
                ),
                'showFilter' => array(
                    'type' => 'boolean',
                    'default' => false,
                ),
                'showDepartmentTabs' => array(
                    'type' => 'boolean',
                    'default' => false,
                ),
                'role' => array(
                    'type' => 'string',
                    'default' => '',
                ),
                'department' => array(
                    'type' => 'string',
                    'default' => '',
                ),
                'orderBy' => array(
                    'type' => 'string',
                    'default' => 'menu_order',
                ),
                'order' => array(
                    'type' => 'string',
                    'default' => 'ASC',
                ),
                'layout' => array(
                    'type' => 'string',
                    'default' => 'grid',
                ),
                'customClass' => array(
                    'type' => 'string',
                    'default' => '',
                ),
            ),
        ));

        // Register Team Filter block
        register_block_type('team-showcase/team-filters', array(
            'editor_script' => 'team-showcase-blocks',
            'editor_style' => 'team-showcase-blocks-editor',
            'style' => 'team-showcase-public',
            'render_callback' => array($this, 'render_team_filter_block'),
            'attributes' => array(
                'showSearch' => array(
                    'type' => 'boolean',
                    'default' => false,
                ),
                'showRoleFilter' => array(
                    'type' => 'boolean',
                    'default' => true,
                ),
                'showDepartmentFilter' => array(
                    'type' => 'boolean',
                    'default' => true,
                ),
                'showDepartmentTabs' => array(
                    'type' => 'boolean',
                    'default' => false,
                ),
                'ajaxContainer' => array(
                    'type' => 'string',
                    'default' => '#team-showcase-results',
                ),
            ),
        ));
    }

    /**
     * Enqueue block editor assets
     */
    public function enqueue_block_editor_assets() {
        // Enqueue block JavaScript
        wp_enqueue_script(
            'team-showcase-blocks',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/js/blocks.js',
            array('wp-blocks', 'wp-i18n', 'wp-element', 'wp-components', 'wp-editor'),
            TEAM_SHOWCASE_VERSION,
            true
        );

        // Enqueue block editor CSS
        wp_enqueue_style(
            'team-showcase-blocks-editor',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/css/blocks-editor.css',
            array('wp-edit-blocks'),
            TEAM_SHOWCASE_VERSION
        );

        // Localize script with data
        wp_localize_script('team-showcase-blocks', 'teamShowcaseBlocks', array(
            'roles' => $this->get_roles_for_select(),
            'departments' => $this->get_departments_for_select(),
        ));
    }

    /**
     * Render Team Showcase block
     */
    public function render_team_showcase_block($attributes) {
        $shortcode_atts = array(
            'columns' => $attributes['columns'] ?? 3,
            'limit' => $attributes['limit'] ?? -1,
            'show_bio' => $attributes['showBio'] ? 'true' : 'false',
            'bio_limit' => $attributes['bioLimit'] ?? 100,
            'show_filter' => $attributes['showFilter'] ? 'true' : 'false',
            'role' => $attributes['role'] ?? '',
            'department' => $attributes['department'] ?? '',
            'orderby' => $attributes['orderBy'] ?? 'menu_order',
            'order' => $attributes['order'] ?? 'ASC',
            'layout' => $attributes['layout'] ?? 'grid',
            'class' => $attributes['customClass'] ?? '',
        );

        // Convert attributes to shortcode string
        $shortcode_string = '[team_showcase';
        foreach ($shortcode_atts as $key => $value) {
            if (!empty($value) || $value === '0' || $value === 0) {
                $shortcode_string .= ' ' . $key . '="' . esc_attr($value) . '"';
            }
        }
        $shortcode_string .= ']';

        return do_shortcode($shortcode_string);
    }

    /**
     * Render Team Filter block
     */
    public function render_team_filter_block($attributes) {
        $shortcode_atts = array(
            'show_search' => $attributes['showSearch'] ? 'true' : 'false',
            'show_role_filter' => $attributes['showRoleFilter'] ? 'true' : 'false',
            'show_department_filter' => $attributes['showDepartmentFilter'] ? 'true' : 'false',
            'show_department_tabs' => $attributes['showDepartmentTabs'] ? 'true' : 'false',
            'ajax_container' => $attributes['ajaxContainer'] ?? '#team-showcase-results',
        );

        // Convert attributes to shortcode string
        $shortcode_string = '[team_showcase_filters';
        foreach ($shortcode_atts as $key => $value) {
            if (!empty($value) || $value === 'false') {
                $shortcode_string .= ' ' . $key . '="' . esc_attr($value) . '"';
            }
        }
        $shortcode_string .= ']';

        return do_shortcode($shortcode_string);
    }

    /**
     * Get roles for select options
     */
    private function get_roles_for_select() {
        $roles = get_terms(array(
            'taxonomy' => 'team_role',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        $options = array(
            array('value' => '', 'label' => __('All Roles', 'team-showcase'))
        );

        if (!is_wp_error($roles) && !empty($roles)) {
            foreach ($roles as $role) {
                $options[] = array(
                    'value' => $role->slug,
                    'label' => $role->name,
                );
            }
        }

        return $options;
    }

    /**
     * Get departments for select options
     */
    private function get_departments_for_select() {
        $departments = get_terms(array(
            'taxonomy' => 'team_department',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        $options = array(
            array('value' => '', 'label' => __('All Departments', 'team-showcase'))
        );

        if (!is_wp_error($departments) && !empty($departments)) {
            foreach ($departments as $department) {
                $options[] = array(
                    'value' => $department->slug,
                    'label' => $department->name,
                );
            }
        }

        return $options;
    }
}