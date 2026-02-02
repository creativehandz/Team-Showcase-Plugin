<?php
/**
 * Custom Post Type registration for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Member Custom Post Type class
 */
class Team_Showcase_Post_Type {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'register_post_type'), 10);
        add_action('init', array($this, 'register_taxonomy'), 10);
        add_filter('enter_title_here', array($this, 'change_title_placeholder'));
        add_filter('post_updated_messages', array($this, 'updated_messages'));
    }

    /**
     * Register the team_member custom post type
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Team Members', 'Post type general name', 'team-showcase'),
            'singular_name'         => _x('Team Member', 'Post type singular name', 'team-showcase'),
            'menu_name'             => _x('Team Members', 'Admin Menu text', 'team-showcase'),
            'name_admin_bar'        => _x('Team Member', 'Add New on Toolbar', 'team-showcase'),
            'add_new'               => __('Add New', 'team-showcase'),
            'add_new_item'          => __('Add New Team Member', 'team-showcase'),
            'new_item'              => __('New Team Member', 'team-showcase'),
            'edit_item'             => __('Edit Team Member', 'team-showcase'),
            'view_item'             => __('View Team Member', 'team-showcase'),
            'all_items'             => __('All Team Members', 'team-showcase'),
            'search_items'          => __('Search Team Members', 'team-showcase'),
            'parent_item_colon'     => __('Parent Team Members:', 'team-showcase'),
            'not_found'             => __('No team members found.', 'team-showcase'),
            'not_found_in_trash'    => __('No team members found in Trash.', 'team-showcase'),
            'featured_image'        => _x('Team Member Photo', 'Overrides the "Featured Image" phrase', 'team-showcase'),
            'set_featured_image'    => _x('Set team member photo', 'Overrides the "Set featured image" phrase', 'team-showcase'),
            'remove_featured_image' => _x('Remove team member photo', 'Overrides the "Remove featured image" phrase', 'team-showcase'),
            'use_featured_image'    => _x('Use as team member photo', 'Overrides the "Use as featured image" phrase', 'team-showcase'),
            'archives'              => _x('Team Member archives', 'The post type archive label', 'team-showcase'),
            'insert_into_item'      => _x('Insert into team member', 'Overrides the "Insert into post" phrase', 'team-showcase'),
            'uploaded_to_this_item' => _x('Uploaded to this team member', 'Overrides the "Uploaded to this post" phrase', 'team-showcase'),
            'filter_items_list'     => _x('Filter team members list', 'Screen reader text for the filter links', 'team-showcase'),
            'items_list_navigation' => _x('Team members list navigation', 'Screen reader text for the pagination', 'team-showcase'),
            'items_list'            => _x('Team members list', 'Screen reader text for the items list', 'team-showcase'),
        );

        $args = array(
            'labels'             => $labels,
            'description'        => __('Team member profiles for your organization.', 'team-showcase'),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_nav_menus'  => true,
            'show_in_admin_bar'  => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => array(
                'slug'       => 'team-member',
                'with_front' => false,
            ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-groups',
            'supports'           => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt',
                'custom-fields',
                'revisions',
                'page-attributes',
            ),
            'taxonomies'         => array('team_role', 'team_department'),
            'rest_base'          => 'team-members',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
        );

        register_post_type('team_member', $args);
    }

    /**
     * Register custom taxonomies for team members
     */
    public function register_taxonomy() {
        // Team Role taxonomy
        $role_labels = array(
            'name'              => _x('Team Roles', 'taxonomy general name', 'team-showcase'),
            'singular_name'     => _x('Team Role', 'taxonomy singular name', 'team-showcase'),
            'search_items'      => __('Search Team Roles', 'team-showcase'),
            'all_items'         => __('All Team Roles', 'team-showcase'),
            'edit_item'         => __('Edit Team Role', 'team-showcase'),
            'update_item'       => __('Update Team Role', 'team-showcase'),
            'add_new_item'      => __('Add New Team Role', 'team-showcase'),
            'new_item_name'     => __('New Team Role Name', 'team-showcase'),
            'menu_name'         => __('Team Roles', 'team-showcase'),
        );

        $role_args = array(
            'hierarchical'      => false,
            'labels'            => $role_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'team-role'),
        );

        register_taxonomy('team_role', array('team_member'), $role_args);

        // Team Department taxonomy
        $dept_labels = array(
            'name'              => _x('Departments', 'taxonomy general name', 'team-showcase'),
            'singular_name'     => _x('Department', 'taxonomy singular name', 'team-showcase'),
            'search_items'      => __('Search Departments', 'team-showcase'),
            'all_items'         => __('All Departments', 'team-showcase'),
            'parent_item'       => __('Parent Department', 'team-showcase'),
            'parent_item_colon' => __('Parent Department:', 'team-showcase'),
            'edit_item'         => __('Edit Department', 'team-showcase'),
            'update_item'       => __('Update Department', 'team-showcase'),
            'add_new_item'      => __('Add New Department', 'team-showcase'),
            'new_item_name'     => __('New Department Name', 'team-showcase'),
            'menu_name'         => __('Departments', 'team-showcase'),
        );

        $dept_args = array(
            'hierarchical'      => true,
            'labels'            => $dept_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'department'),
        );

        register_taxonomy('team_department', array('team_member'), $dept_args);
    }

    /**
     * Change the title placeholder text
     */
    public function change_title_placeholder($title) {
        $screen = get_current_screen();
        
        if ('team_member' === $screen->post_type) {
            $title = __('Enter team member name', 'team-showcase');
        }
        
        return $title;
    }

    /**
     * Custom post updated messages
     */
    public function updated_messages($messages) {
        $post             = get_post();
        $post_type        = get_post_type($post);
        $post_type_object = get_post_type_object($post_type);

        $messages['team_member'] = array(
            0  => '', // Unused. Messages start at index 1.
            1  => __('Team member updated.', 'team-showcase'),
            2  => __('Custom field updated.', 'team-showcase'),
            3  => __('Custom field deleted.', 'team-showcase'),
            4  => __('Team member updated.', 'team-showcase'),
            /* translators: %s: date and time of the revision */
            5  => isset($_GET['revision']) ? sprintf(__('Team member restored to revision from %s', 'team-showcase'), wp_post_revision_title((int) $_GET['revision'], false)) : false,
            6  => __('Team member published.', 'team-showcase'),
            7  => __('Team member saved.', 'team-showcase'),
            8  => __('Team member submitted.', 'team-showcase'),
            9  => sprintf(
                __('Team member scheduled for: <strong>%1$s</strong>.', 'team-showcase'),
                date_i18n(__('M j, Y @ G:i', 'team-showcase'), strtotime($post->post_date))
            ),
            10 => __('Team member draft updated.', 'team-showcase')
        );

        if ($post_type_object->publicly_queryable && 'team_member' === $post_type) {
            $permalink = get_permalink($post->ID);

            $view_link = sprintf(' <a href="%s">%s</a>', esc_url($permalink), __('View team member', 'team-showcase'));
            $messages[$post_type][1] .= $view_link;
            $messages[$post_type][6] .= $view_link;
            $messages[$post_type][9] .= $view_link;

            $preview_permalink = add_query_arg('preview', 'true', $permalink);
            $preview_link = sprintf(' <a target="_blank" href="%s">%s</a>', esc_url($preview_permalink), __('Preview team member', 'team-showcase'));
            $messages[$post_type][8]  .= $preview_link;
            $messages[$post_type][10] .= $preview_link;
        }

        return $messages;
    }

    /**
     * Get all team members
     * 
     * @param array $args Query arguments
     * @return WP_Query
     */
    public static function get_team_members($args = array()) {
        $defaults = array(
            'post_type'      => 'team_member',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        );

        $args = wp_parse_args($args, $defaults);
        return new WP_Query($args);
    }

    /**
     * Get team members by role
     * 
     * @param string $role Role slug
     * @param array $args Additional query arguments
     * @return WP_Query
     */
    public static function get_team_members_by_role($role, $args = array()) {
        $defaults = array(
            'post_type'      => 'team_member',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'     => '_team_member_role',
                    'value'   => $role,
                    'compare' => '='
                )
            ),
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        );

        $args = wp_parse_args($args, $defaults);
        return new WP_Query($args);
    }
}