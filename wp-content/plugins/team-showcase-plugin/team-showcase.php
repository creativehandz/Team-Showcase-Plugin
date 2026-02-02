<?php
/**
 * Team Showcase Plugin
 *
 * @package TeamShowcase
 * @author 2Creative
 * @since 1.0.0
 *
 * @wordpress-plugin
 * Plugin Name: Team Showcase Plugin
 * Plugin URI: https://2creative.com/team-showcase-plugin
 * Description: Professional team showcase plugin with custom post types, shortcodes, REST API endpoints, and advanced filtering for WordPress. Features responsive grid layouts, role-based filtering, and custom meta fields.
 * Version: 1.0.0
 * Author: 2Creative
 * Author URI: https://2creative.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: team-showcase
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('TEAM_SHOWCASE_VERSION', '1.0.0');
define('TEAM_SHOWCASE_PLUGIN_FILE', __FILE__);
define('TEAM_SHOWCASE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('TEAM_SHOWCASE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TEAM_SHOWCASE_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('TEAM_SHOWCASE_TEXT_DOMAIN', 'team-showcase');

/**
 * Main Team Showcase Plugin Class
 */
class Team_Showcase_Plugin {

    /**
     * Plugin instance
     *
     * @var Team_Showcase_Plugin
     */
    private static $instance = null;

    /**
     * Plugin version
     *
     * @var string
     */
    public $version = '1.0.0';

    /**
     * Initialize the plugin
     */
    private function __construct() {
        $this->load_dependencies();
        $this->set_locale();
        $this->init_hooks();
        $this->init_classes();
    }

    /**
     * Get plugin instance
     *
     * @return Team_Showcase_Plugin
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Load plugin dependencies
     */
    private function load_dependencies() {
        // Core classes
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-activator.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-post-type.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-meta-boxes.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-shortcode.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-filter.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-rest-api.php';
        require_once TEAM_SHOWCASE_PLUGIN_PATH . 'includes/class-blocks.php';
    }

    /**
     * Set the plugin locale for internationalization
     */
    private function set_locale() {
        add_action('plugins_loaded', array($this, 'load_textdomain'));
    }

    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'team-showcase',
            false,
            dirname(TEAM_SHOWCASE_PLUGIN_BASENAME) . '/languages/'
        );
    }

    /**
     * Initialize plugin hooks
     */
    private function init_hooks() {
        // Activation and deactivation hooks
        register_activation_hook(TEAM_SHOWCASE_PLUGIN_FILE, array('Team_Showcase_Activator', 'activate'));
        register_deactivation_hook(TEAM_SHOWCASE_PLUGIN_FILE, array('Team_Showcase_Activator', 'deactivate'));

        // Plugin loaded hook
        add_action('plugins_loaded', array($this, 'on_plugins_loaded'));

        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_public_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // Add plugin action links
        add_filter('plugin_action_links_' . TEAM_SHOWCASE_PLUGIN_BASENAME, array($this, 'add_action_links'));
    }

    /**
     * Initialize plugin classes
     */
    private function init_classes() {
        // Initialize post type
        new Team_Showcase_Post_Type();

        // Initialize meta boxes
        new Team_Showcase_Meta_Boxes();

        // Initialize shortcode
        new Team_Showcase_Shortcode();

        // Initialize filter functionality
        new Team_Showcase_Filter();

        // Initialize REST API
        new Team_Showcase_REST_API();

        // Initialize Gutenberg blocks
        new Team_Showcase_Blocks();
    }

    /**
     * Actions to perform when plugins are loaded
     */
    public function on_plugins_loaded() {
        // Check if required WordPress version
        if (version_compare(get_bloginfo('version'), '5.0', '<')) {
            add_action('admin_notices', array($this, 'wp_version_notice'));
        }

        // Check PHP version
        if (version_compare(PHP_VERSION, '7.4.0', '<')) {
            add_action('admin_notices', array($this, 'php_version_notice'));
        }
    }

    /**
     * Enqueue public assets
     */
    public function enqueue_public_assets() {
        // Enqueue CSS
        wp_enqueue_style(
            'team-showcase-public',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/css/team-showcase.css?v2',
            array(),
            TEAM_SHOWCASE_VERSION
        );

        // Enqueue JavaScript
        wp_enqueue_script(
            'team-showcase-public',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/js/team-showcase.js',
            array('jquery'),
            TEAM_SHOWCASE_VERSION,
            true
        );

        // Localize script for AJAX
        wp_localize_script('team-showcase-public', 'team_showcase_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('team_showcase_nonce'),
            'rest_url' => rest_url('2creative/v1/'),
            'strings' => array(
                'loading' => __('Loading...', 'team-showcase'),
                'no_results' => __('No team members found.', 'team-showcase'),
                'error' => __('Error loading data. Please try again.', 'team-showcase'),
            ),
        ));
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on team member edit pages
        $screen = get_current_screen();
        if (!$screen || 'team_member' !== $screen->post_type) {
            return;
        }

        // Admin CSS
        wp_enqueue_style(
            'team-showcase-admin',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            TEAM_SHOWCASE_VERSION
        );

        // Admin JavaScript
        wp_enqueue_script(
            'team-showcase-admin',
            TEAM_SHOWCASE_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'media-upload', 'thickbox'),
            TEAM_SHOWCASE_VERSION,
            true
        );

        // Enqueue media uploader
        wp_enqueue_media();
        wp_enqueue_style('thickbox');
    }

    /**
     * Add plugin action links
     */
    public function add_action_links($links) {
        $settings_link = '<a href="' . admin_url('edit.php?post_type=team_member') . '">' . __('Manage Team', 'team-showcase') . '</a>';
        $docs_link = '<a href="https://2creative.com/docs/team-showcase" target="_blank">' . __('Documentation', 'team-showcase') . '</a>';
        
        array_unshift($links, $settings_link, $docs_link);
        return $links;
    }

    /**
     * WordPress version notice
     */
    public function wp_version_notice() {
        echo '<div class="notice notice-error"><p>';
        echo sprintf(
            __('Team Showcase Plugin requires WordPress version 5.0 or higher. You are using version %s.', 'team-showcase'),
            get_bloginfo('version')
        );
        echo '</p></div>';
    }

    /**
     * PHP version notice
     */
    public function php_version_notice() {
        echo '<div class="notice notice-error"><p>';
        echo sprintf(
            __('Team Showcase Plugin requires PHP version 7.4 or higher. You are using version %s.', 'team-showcase'),
            PHP_VERSION
        );
        echo '</p></div>';
    }

    /**
     * Get plugin option
     */
    public static function get_option($key, $default = null) {
        $options = get_option('team_showcase_options', array());
        return isset($options[$key]) ? $options[$key] : $default;
    }

    /**
     * Update plugin option
     */
    public static function update_option($key, $value) {
        $options = get_option('team_showcase_options', array());
        $options[$key] = $value;
        update_option('team_showcase_options', $options);
    }
}

/**
 * Initialize the plugin
 */
function team_showcase_init() {
    return Team_Showcase_Plugin::get_instance();
}

// Start the plugin
team_showcase_init();

// Uninstall hook
if (function_exists('register_uninstall_hook')) {
    register_uninstall_hook(__FILE__, array('Team_Showcase_Activator', 'uninstall'));
}