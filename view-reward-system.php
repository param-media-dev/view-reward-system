<?php
/**
 * Plugin Name: View Reward System
 * Description: Reward-based credit system with automated video view delivery.
 * Version: 1.0
 * Author: Param Parmar
 * Text Domain: view-reward-system
 */

if (!defined('ABSPATH')) exit;

define('VRS_PATH', plugin_dir_path(__FILE__));
define('VRS_URL', plugin_dir_url(__FILE__));

require_once VRS_PATH . 'includes/class-vrs-activator.php';
require_once VRS_PATH . 'includes/class-vrs-deactivator.php';
require_once VRS_PATH . 'includes/class-vrs-db.php';
require_once VRS_PATH . 'includes/class-vrs-wallet.php';
require_once VRS_PATH . 'includes/class-vrs-tasks.php';
require_once VRS_PATH . 'includes/class-vrs-video.php';
require_once VRS_PATH . 'includes/class-vrs-admin.php';
require_once VRS_PATH . 'includes/class-vrs-rest.php';
require_once VRS_PATH . 'includes/class-vrs-shortcodes.php';

register_activation_hook(__FILE__, ['VRS_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['VRS_Deactivator', 'deactivate']);

class ViewRewardSystem {

    public function __construct() {

        new VRS_DB();
        new VRS_Wallet();
        new VRS_Tasks();
        new VRS_Video();
        new VRS_Admin();
        new VRS_REST();
        new VRS_Shortcodes();

        add_action('wp_enqueue_scripts', function () {
            wp_enqueue_style('vrs-style', VRS_URL . 'assets/css/style.css');
            wp_enqueue_script('vrs-timer', VRS_URL . 'assets/js/timer.js', ['jquery'], null, true);
        });
    }
}

new ViewRewardSystem();
