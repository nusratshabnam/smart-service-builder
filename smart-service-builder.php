<?php
/**
 * Plugin Name: Smart Service Builder
 * Plugin URI: https://yourwebsite.com/smart-service-builder
 * Description: A dynamic service configurator with multi-step forms and live price calculation
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smart-service-builder
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Plugin Class
 */
final class Smart_Service_Builder {

    /**
     * Plugin version
     */
    const VERSION = '1.0.0';

    /**
     * The single instance of the class
     */
    protected static $_instance = null;

    /**
     * Main instance
     */
    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
    }

    /**
     * Define plugin constants
     */
    private function define_constants() {
        define('SSB_VERSION', self::VERSION);
        define('SSB_PLUGIN_DIR', plugin_dir_path(__FILE__));
        define('SSB_PLUGIN_URL', plugin_dir_url(__FILE__));
        define('SSB_PLUGIN_BASENAME', plugin_basename(__FILE__));
    }

    /**
     * Include required files
     */
    private function includes() {
        // Core includes
        require_once SSB_PLUGIN_DIR . 'includes/class-ssb-post-type.php';
        require_once SSB_PLUGIN_DIR . 'includes/class-ssb-database.php';
        
        // Admin includes
        if (is_admin()) {
            require_once SSB_PLUGIN_DIR . 'admin/class-ssb-admin.php';
            require_once SSB_PLUGIN_DIR . 'admin/class-ssb-meta-boxes.php';
        }
        
        // Public includes
        require_once SSB_PLUGIN_DIR . 'public/class-ssb-shortcode.php';
        require_once SSB_PLUGIN_DIR . 'public/class-ssb-ajax.php';
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Activation & Deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        // Initialize components
        add_action('plugins_loaded', array($this, 'init'));
    }

    /**
     * Initialize plugin components
     */
    public function init() {
        // Initialize classes
        SSB_Post_Type::instance();
        SSB_Database::instance();
        
        if (is_admin()) {
            SSB_Admin::instance();
            SSB_Meta_Boxes::instance();
        }
        
        SSB_Shortcode::instance();
        SSB_Ajax::instance();

        // Load text domain
        load_plugin_textdomain('smart-service-builder', false, dirname(SSB_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Plugin activation
     */
    public function activate() {
        SSB_Database::create_tables();
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
}

/**
 * Returns the main instance of Smart_Service_Builder
 */
function SSB() {
    return Smart_Service_Builder::instance();
}

// Initialize the plugin
SSB();
