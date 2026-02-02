<?php
/**
 * Meta boxes for Team Showcase plugin
 *
 * @package TeamShowcase
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Team Member Meta Boxes class
 */
class Team_Showcase_Meta_Boxes {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Add meta boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'team_member_details',
            __('Team Member Details', 'team-showcase'),
            array($this, 'team_member_details_callback'),
            'team_member',
            'normal',
            'high'
        );
    }

    /**
     * Remove default taxonomy meta boxes
     */
    public function remove_default_taxonomy_meta_boxes($page, $context, $object) {
        // Only remove on team_member edit pages
        if ($page !== 'team_member') {
            return;
        }
        
        // Remove all possible variations of the taxonomy meta boxes
        remove_meta_box('team_rolediv', 'team_member', 'side');
        remove_meta_box('team_rolediv', 'team_member', 'normal');
        remove_meta_box('team_rolediv', 'team_member', 'advanced');
        remove_meta_box('tagsdiv-team_role', 'team_member', 'side');
        remove_meta_box('tagsdiv-team_role', 'team_member', 'normal');
        remove_meta_box('tagsdiv-team_role', 'team_member', 'advanced');
        
        remove_meta_box('team_departmentdiv', 'team_member', 'side');
        remove_meta_box('team_departmentdiv', 'team_member', 'normal');
        remove_meta_box('team_departmentdiv', 'team_member', 'advanced');
        remove_meta_box('tagsdiv-team_department', 'team_member', 'side');
        remove_meta_box('tagsdiv-team_department', 'team_member', 'normal');
        remove_meta_box('tagsdiv-team_department', 'team_member', 'advanced');
    }

    /**
     * Team member details meta box callback
     */
    public function team_member_details_callback($post) {
        // Add nonce field
        wp_nonce_field('team_showcase_meta_nonce', 'team_showcase_meta_nonce_field');

        // Get current values
        $selected_roles = wp_get_post_terms($post->ID, 'team_role', array('fields' => 'ids'));
        $short_bio = get_post_meta($post->ID, '_team_member_short_bio', true);

        // Get all team roles
        $team_roles = get_terms(array(
            'taxonomy' => 'team_role',
            'hide_empty' => false,
        ));

        ?>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="team_member_role"><?php _e('Role/Position', 'team-showcase'); ?></label>
                </th>
                <td>
                    <select id="team_member_role" name="team_member_role" class="regular-text">
                        <option value=""><?php _e('Select a role...', 'team-showcase'); ?></option>
                        <?php foreach ($team_roles as $role) : ?>
                            <option value="<?php echo esc_attr($role->term_id); ?>" 
                                <?php selected(in_array($role->term_id, $selected_roles)); ?>>
                                <?php echo esc_html($role->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description"><?php _e('Select the team member\'s role from the Team Roles taxonomy.', 'team-showcase'); ?></p>
                    <?php if (empty($team_roles)) : ?>
                        <p class="description" style="color: #d63638;">
                            <?php 
                            printf(
                                __('No team roles found. <a href="%s">Add team roles</a> first.', 'team-showcase'),
                                admin_url('edit-tags.php?taxonomy=team_role&post_type=team_member')
                            ); 
                            ?>
                        </p>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="team_member_short_bio"><?php _e('Short Bio', 'team-showcase'); ?></label>
                </th>
                <td>
                    <textarea id="team_member_short_bio" name="team_member_short_bio" rows="4" cols="50" class="large-text"><?php echo esc_textarea($short_bio); ?></textarea>
                    <p class="description"><?php _e('Brief description of the team member (max 200 characters recommended).', 'team-showcase'); ?></p>
                </td>
            </tr>
        </table>
        <?php
    }



    /**
     * Save meta box data
     */
    public function save_meta_boxes($post_id) {
        // Check if this is an autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check nonce
        if (!isset($_POST['team_showcase_meta_nonce_field']) || 
            !wp_verify_nonce($_POST['team_showcase_meta_nonce_field'], 'team_showcase_meta_nonce')) {
            return;
        }

        // Check post type
        if (!isset($_POST['post_type']) || 'team_member' !== $_POST['post_type']) {
            return;
        }

        // Check user capabilities
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save team role taxonomy (legacy support for old meta box)
        if (isset($_POST['team_member_role']) && !empty($_POST['team_member_role'])) {
            $role_id = intval($_POST['team_member_role']);
            wp_set_post_terms($post_id, array($role_id), 'team_role', false);
        }

        // Save other meta fields
        $meta_fields = array(
            'team_member_short_bio',
        );

        foreach ($meta_fields as $field) {
            if (isset($_POST[$field])) {
                $value = $this->sanitize_meta_field($field, $_POST[$field]);
                update_post_meta($post_id, '_' . $field, $value);
            }
        }
    }

    /**
     * Sanitize meta field values
     */
    private function sanitize_meta_field($field, $value) {
        switch ($field) {
            case 'team_member_short_bio':
                return sanitize_textarea_field($value);
            
            default:
                return sanitize_text_field($value);
        }
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_scripts($hook) {
        global $post;
        
        // Only load on team member edit pages
        if ('post.php' !== $hook && 'post-new.php' !== $hook) {
            return;
        }
        
        if (empty($post) || 'team_member' !== $post->post_type) {
            return;
        }

        // Character counter for short bio
        wp_add_inline_script('jquery', '
            jQuery(document).ready(function($) {
                var $shortBio = $("#team_member_short_bio");
                var $counter = $("<p class=\"description character-counter\">Characters: <span class=\"count\">0</span>/200</p>");
                
                $shortBio.after($counter);
                
                $shortBio.on("input", function() {
                    var length = $(this).val().length;
                    $counter.find(".count").text(length);
                    
                    if (length > 200) {
                        $counter.addClass("over-limit").css("color", "#dc3232");
                    } else {
                        $counter.removeClass("over-limit").css("color", "#666");
                    }
                });
                
                // Trigger on load
                $shortBio.trigger("input");
            });
        ');
    }

    /**
     * Get team member meta data
     */
    public static function get_team_member_meta($post_id) {
        // Get role from taxonomy
        $role_terms = wp_get_post_terms($post_id, 'team_role');
        $role = !empty($role_terms) ? $role_terms[0]->name : '';
        
        return array(
            'role' => $role,
            'short_bio' => get_post_meta($post_id, '_team_member_short_bio', true),
        );
    }


}