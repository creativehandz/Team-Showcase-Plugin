<?php
/**
 * REST API endpoints for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Showcase REST API class
 */
class Team_Showcase_REST_API {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }

    /**
     * Register REST API routes
     */
    public function register_routes() {
        $namespace = '2creative/v1';

        // Get all team members
        register_rest_route($namespace, '/team-members', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_members'),
            'permission_callback' => array($this, 'get_items_permissions_check'),
            'args' => $this->get_collection_params(),
        ));

        // Get single team member
        register_rest_route($namespace, '/team-members/(?P<id>\d+)', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_member'),
            'permission_callback' => array($this, 'get_item_permissions_check'),
            'args' => array(
                'id' => array(
                    'description' => __('Unique identifier for the team member.', 'team-showcase'),
                    'type' => 'integer',
                    'required' => true,
                ),
            ),
        ));

        // Get team members by role
        register_rest_route($namespace, '/team-members/role/(?P<role>[a-zA-Z0-9-]+)', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_members_by_role'),
            'permission_callback' => array($this, 'get_items_permissions_check'),
            'args' => array(
                'role' => array(
                    'description' => __('Role slug to filter by.', 'team-showcase'),
                    'type' => 'string',
                    'required' => true,
                ),
            ),
        ));

        // Get team members by department
        register_rest_route($namespace, '/team-members/department/(?P<department>[a-zA-Z0-9-]+)', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_members_by_department'),
            'permission_callback' => array($this, 'get_items_permissions_check'),
            'args' => array(
                'department' => array(
                    'description' => __('Department slug to filter by.', 'team-showcase'),
                    'type' => 'string',
                    'required' => true,
                ),
            ),
        ));

        // Get all roles
        register_rest_route($namespace, '/team-roles', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_roles'),
            'permission_callback' => array($this, 'get_items_permissions_check'),
        ));

        // Get all departments
        register_rest_route($namespace, '/team-departments', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_team_departments'),
            'permission_callback' => array($this, 'get_items_permissions_check'),
        ));
    }

    /**
     * Get team members
     */
    public function get_team_members($request) {
        $params = $request->get_params();
        
        $query_args = array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'posts_per_page' => $params['per_page'] ?? 10,
            'paged' => $params['page'] ?? 1,
            'orderby' => $params['orderby'] ?? 'menu_order',
            'order' => $params['order'] ?? 'ASC',
            'meta_query' => array(),
            'tax_query' => array(),
        );

        // Add search
        if (!empty($params['search'])) {
            $query_args['s'] = sanitize_text_field($params['search']);
        }

        // Add role filter
        if (!empty($params['role'])) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_role',
                'field' => 'slug',
                'terms' => sanitize_text_field($params['role']),
            );
        }

        // Add department filter
        if (!empty($params['department'])) {
            $query_args['tax_query'][] = array(
                'taxonomy' => 'team_department',
                'field' => 'slug',
                'terms' => sanitize_text_field($params['department']),
            );
        }

        $query = new WP_Query($query_args);

        $team_members = array();
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $team_members[] = $this->prepare_team_member_for_response(get_post());
            }
            wp_reset_postdata();
        }

        $response = rest_ensure_response($team_members);
        
        // Add pagination headers
        $total_posts = $query->found_posts;
        $max_pages = ceil($total_posts / $query_args['posts_per_page']);
        
        $response->header('X-WP-Total', $total_posts);
        $response->header('X-WP-TotalPages', $max_pages);

        return $response;
    }

    /**
     * Get single team member
     */
    public function get_team_member($request) {
        $id = (int) $request['id'];
        
        // Validate ID is positive integer
        if ($id <= 0) {
            return new WP_Error(
                'rest_invalid_param',
                __('Invalid team member ID. ID must be a positive integer.', 'team-showcase'),
                array('status' => 400)
            );
        }
        
        $post = get_post($id);

        // Check if post exists
        if (empty($post)) {
            return new WP_Error(
                'rest_team_member_invalid_id',
                __('Team member not found.', 'team-showcase'),
                array('status' => 404)
            );
        }

        // Check if it's the right post type
        if ('team_member' !== $post->post_type) {
            return new WP_Error(
                'rest_team_member_invalid_type',
                __('The specified ID does not belong to a team member.', 'team-showcase'),
                array('status' => 404)
            );
        }

        // Check if post is published
        if ('publish' !== $post->post_status) {
            return new WP_Error(
                'rest_team_member_not_published',
                __('Team member is not published.', 'team-showcase'),
                array('status' => 404)
            );
        }

        return rest_ensure_response($this->prepare_team_member_for_response($post));
    }

    /**
     * Get team members by role
     */
    public function get_team_members_by_role($request) {
        $role = $request['role'];
        
        $query_args = array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'tax_query' => array(
                array(
                    'taxonomy' => 'team_role',
                    'field' => 'slug',
                    'terms' => $role,
                ),
            ),
        );

        $query = new WP_Query($query_args);
        $team_members = array();
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $team_members[] = $this->prepare_team_member_for_response(get_post());
            }
            wp_reset_postdata();
        }

        return rest_ensure_response($team_members);
    }

    /**
     * Get team members by department
     */
    public function get_team_members_by_department($request) {
        $department = $request['department'];
        
        $query_args = array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'tax_query' => array(
                array(
                    'taxonomy' => 'team_department',
                    'field' => 'slug',
                    'terms' => $department,
                ),
            ),
        );

        $query = new WP_Query($query_args);
        $team_members = array();
        
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $team_members[] = $this->prepare_team_member_for_response(get_post());
            }
            wp_reset_postdata();
        }

        return rest_ensure_response($team_members);
    }

    /**
     * Get team roles
     */
    public function get_team_roles($request) {
        $roles = get_terms(array(
            'taxonomy' => 'team_role',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (is_wp_error($roles)) {
            return new WP_Error('rest_terms_error', __('Error retrieving team roles.', 'team-showcase'), array('status' => 500));
        }

        $formatted_roles = array();
        foreach ($roles as $role) {
            $formatted_roles[] = array(
                'id' => $role->term_id,
                'name' => $role->name,
                'slug' => $role->slug,
                'description' => $role->description,
                'count' => $role->count,
            );
        }

        return rest_ensure_response($formatted_roles);
    }

    /**
     * Get team departments
     */
    public function get_team_departments($request) {
        $departments = get_terms(array(
            'taxonomy' => 'team_department',
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (is_wp_error($departments)) {
            return new WP_Error('rest_terms_error', __('Error retrieving departments.', 'team-showcase'), array('status' => 500));
        }

        $formatted_departments = array();
        foreach ($departments as $department) {
            $formatted_departments[] = array(
                'id' => $department->term_id,
                'name' => $department->name,
                'slug' => $department->slug,
                'description' => $department->description,
                'count' => $department->count,
                'parent' => $department->parent,
            );
        }

        return rest_ensure_response($formatted_departments);
    }

    /**
     * Prepare team member for API response
     */
    private function prepare_team_member_for_response($post) {
        $meta = Team_Showcase_Meta_Boxes::get_team_member_meta($post->ID);
        
        // Get taxonomies
        $roles = wp_get_post_terms($post->ID, 'team_role', array('fields' => 'all'));
        $departments = wp_get_post_terms($post->ID, 'team_department', array('fields' => 'all'));

        // Get photo URL
        $photo_url = null;
        if (has_post_thumbnail($post->ID)) {
            $photo_url = get_the_post_thumbnail_url($post->ID, 'medium');
        }

        // Get role name (first role if multiple)
        $role_name = '';
        if (!empty($roles) && !is_wp_error($roles)) {
            $role_name = $roles[0]->name;
        }

        // Primary response format as requested
        $response = array(
            'id' => $post->ID,
            'name' => $post->post_title,
            'role' => $role_name,
            'short_bio' => $meta['short_bio'] ?? '',
            'photo_url' => $photo_url,
            'permalink' => get_permalink($post->ID),
        );

        // Extended data for more detailed responses
        $response['extended'] = array(
            'slug' => $post->post_name,
            'bio' => $post->post_content,
            'excerpt' => $post->post_excerpt,
            'date_created' => $post->post_date,
            'date_modified' => $post->post_modified,
            'meta' => array(
                'skills' => $meta['skills'] ?? '',
                'experience' => intval($meta['experience'] ?? 0),
                'email' => $meta['email'] ?? '',
                'phone' => $meta['phone'] ?? '',
            ),
            'roles' => array_map(function($role) {
                return array(
                    'id' => $role->term_id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                );
            }, $roles),
            'departments' => array_map(function($dept) {
                return array(
                    'id' => $dept->term_id,
                    'name' => $dept->name,
                    'slug' => $dept->slug,
                );
            }, $departments),
        );

        // Add featured image details
        if (has_post_thumbnail($post->ID)) {
            $image_id = get_post_thumbnail_id($post->ID);
            $image_data = wp_get_attachment_image_src($image_id, 'full');
            $response['extended']['featured_image'] = array(
                'id' => $image_id,
                'url' => $image_data[0] ?? '',
                'width' => $image_data[1] ?? 0,
                'height' => $image_data[2] ?? 0,
                'sizes' => array(
                    'thumbnail' => wp_get_attachment_image_src($image_id, 'thumbnail')[0] ?? '',
                    'medium' => wp_get_attachment_image_src($image_id, 'medium')[0] ?? '',
                    'large' => wp_get_attachment_image_src($image_id, 'large')[0] ?? '',
                    'full' => $image_data[0] ?? '',
                ),
            );
        }

        return $response;
    }

    /**
     * Check permissions for getting items
     */
    public function get_items_permissions_check($request) {
        return true; // Public endpoint
    }

    /**
     * Check permissions for getting item
     */
    public function get_item_permissions_check($request) {
        return true; // Public endpoint
    }

    /**
     * Get collection parameters
     */
    public function get_collection_params() {
        return array(
            'page' => array(
                'description' => __('Current page of the collection.', 'team-showcase'),
                'type' => 'integer',
                'default' => 1,
                'minimum' => 1,
            ),
            'per_page' => array(
                'description' => __('Maximum number of items to be returned in result set.', 'team-showcase'),
                'type' => 'integer',
                'default' => 10,
                'minimum' => 1,
                'maximum' => 100,
            ),
            'search' => array(
                'description' => __('Limit results to those matching a string.', 'team-showcase'),
                'type' => 'string',
            ),
            'role' => array(
                'description' => __('Filter by team role slug.', 'team-showcase'),
                'type' => 'string',
            ),
            'department' => array(
                'description' => __('Filter by department slug.', 'team-showcase'),
                'type' => 'string',
            ),
            'orderby' => array(
                'description' => __('Sort collection by attribute.', 'team-showcase'),
                'type' => 'string',
                'default' => 'menu_order',
                'enum' => array('date', 'title', 'menu_order', 'modified'),
            ),
            'order' => array(
                'description' => __('Order sort attribute ascending or descending.', 'team-showcase'),
                'type' => 'string',
                'default' => 'ASC',
                'enum' => array('ASC', 'DESC'),
            ),
        );
    }
}