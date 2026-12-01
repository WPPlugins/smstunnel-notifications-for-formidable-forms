<?php
/**
 * Plugin Name: SMSTunnel Notifications for Formidable Forms
 * Plugin URI: https://smstunnel.io/integrations/formidable-forms
 * Description: Send SMS notifications via SMSTunnel when Formidable Forms are submitted. Adds SMS actions to Formidable Forms. Optional end-to-end encryption.
 * Version: 1.0.3
 * Author: SMSTunnel.io
 * Author URI: https://smstunnel.io
 * Text Domain: smstunnel-notifications-for-formidable-forms
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Requires Plugins: formidable
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @author Narcis Bodea <contact@narboweb.ro>
 * @copyright 2024-2025 NARBOWEB SRL
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SMSTUNNEL_FRM_VERSION', '1.0.3');
define('SMSTUNNEL_FRM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SMSTUNNEL_FRM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SMSTUNNEL_FRM_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main SMSTunnel Notifications for Formidable Forms Plugin Class
 */
class SMSTunnel_Formidable_Forms {

    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
        add_action('admin_notices', array($this, 'check_dependencies'));
        add_filter('plugin_row_meta', array($this, 'add_play_badge_to_plugin_row'), 10, 2);
    }

    /**
     * Initialize plugin
     */
    public function init() {
        // Check dependencies
        if (!$this->dependencies_met()) {
            return;
        }

        // Register form actions
        add_filter('frm_registered_form_actions', array($this, 'register_actions'));

        // Formidable Forms Lite switches off every action that is not on its Lite list
        // and shows an upgrade prompt instead. These actions are part of this free plugin,
        // so they go on that list.
        add_filter('frm_lite_form_actions', array($this, 'allow_actions_in_lite'));

        // Admin assets
        add_action('admin_enqueue_scripts', array($this, 'admin_assets'));
    }

    /**
     * Check if dependencies are met
     */
    private function dependencies_met() {
        return class_exists('FrmFormAction');
    }

    /**
     * Display admin notices for missing dependencies
     */
    public function check_dependencies() {
        // Only the people who can install and activate the missing plugins need these notices.
        if (!current_user_can('activate_plugins')) {
            return;
        }

        if (!class_exists('FrmFormAction')) {
            echo '<div class="notice notice-error"><p>';
            echo wp_kses(
                __('<strong>SMSTunnel Notifications for Formidable Forms</strong> requires <strong>Formidable Forms</strong> to be installed and activated.', 'smstunnel-notifications-for-formidable-forms'),
                array('strong' => array())
            );
            echo '</p></div>';
            return;
        }

        if (!function_exists('smstunnel_send_sms')) {
            echo '<div class="notice notice-warning is-dismissible"><p>';
            echo wp_kses(
                sprintf(
                    /* translators: %s: URL to SMSTunnel plugin page */
                    __('<strong>SMSTunnel Notifications for Formidable Forms</strong>: The SMSTunnel plugin is not active. SMS notifications will not be sent until you install and configure the <a href="%s" target="_blank">SMSTunnel</a> plugin.', 'smstunnel-notifications-for-formidable-forms'),
                    'https://smstunnel.io/integrations/smstunnel/'
                ),
                array(
                    'strong' => array(),
                    'a'      => array(
                        'href'   => array(),
                        'target' => array(),
                    ),
                )
            );
            echo '</p>';
            echo wp_kses_post(self::app_note());
            echo '</div>';
        }
    }

    /**
     * Official Google Play badge, linked to the SMSTunnel app.
     *
     * The image ships with the plugin, so nothing is loaded from a remote host.
     *
     * @param int $height Badge height in pixels.
     * @return string Escaped HTML.
     */
    private static function play_badge($height = 48) {
        $height = (int) $height;

        return '<a href="' . esc_url('https://play.google.com/store/apps/details?id=io.smstunnel.app') . '" target="_blank" rel="noopener noreferrer">'
            . '<img src="' . esc_url(plugins_url('images/google-play-badge.png', __FILE__)) . '"'
            . ' alt="' . esc_attr__('Get it on Google Play', 'smstunnel-notifications-for-formidable-forms') . '"'
            . ' width="' . (int) round($height * 646 / 250) . '" height="' . $height . '" style="vertical-align: middle;">'
            . '</a>';
    }

    /**
     * Short note about the phone app, followed by the badge.
     *
     * @return string Escaped HTML.
     */
    public static function app_note() {
        return '<p>' . esc_html__('You also need the SMSTunnel app on your phone.', 'smstunnel-notifications-for-formidable-forms') . ' ' . self::play_badge() . '</p>';
    }

    /**
     * Add the Google Play badge to this plugin's row on the Plugins page.
     *
     * @param string[] $links Links in the plugin row.
     * @param string   $file  Basename of the plugin in this row.
     * @return string[] Links in the plugin row.
     */
    public function add_play_badge_to_plugin_row($links, $file) {
        if (plugin_basename(__FILE__) === $file) {
            $links[] = self::play_badge(28);
        }
        return $links;
    }

    /**
     * Register form actions
     */
    public function register_actions($actions) {
        require_once SMSTUNNEL_FRM_PLUGIN_DIR . 'includes/class-sms-action.php';

        $actions['smstunnel_sms'] = 'SMSTunnel_Frm_SMS_Action';
        $actions['smstunnel_sms_2'] = 'SMSTunnel_Frm_SMS_2_Action';

        return $actions;
    }

    /**
     * Keep this plugin's actions usable in Formidable Forms Lite.
     *
     * @param string[] $actions Action keys that Lite allows.
     * @return string[] Action keys that Lite allows.
     */
    public function allow_actions_in_lite($actions) {
        $actions   = is_array($actions) ? $actions : array();
        $actions[] = 'smstunnel_sms';
        $actions[] = 'smstunnel_sms_2';
        return array_values(array_unique($actions));
    }

    /**
     * Enqueue admin assets
     *
     * The stylesheet is only needed where a form's actions are edited, which is
     * the main Formidable Forms screen (form list, builder and form settings).
     */
    public function admin_assets($hook) {
        if ('toplevel_page_formidable' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'smstunnel-frm-admin',
            SMSTUNNEL_FRM_PLUGIN_URL . 'css/admin.css',
            array(),
            SMSTUNNEL_FRM_VERSION
        );
    }
}

// Initialize plugin
SMSTunnel_Formidable_Forms::get_instance();
