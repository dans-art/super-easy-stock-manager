<?php

/**
 * Plugin Name: Super Easy Stock Manager
 * Description: Stock Management with ease!
 * Version: 1.5
 * Author: Dan's Art
 * Author URI: http://dev.dans-art.ch
 *
 * Requires PHP: 7.4
 * Requires at least: 5.4.0
 * WC requires at least: 4.7.0
 * WC tested up to: 11.3.1
 * Requires Plugins: woocommerce
 *
 * Text Domain: super-easy-stock-manager
 * Domain Path: /languages
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @todo: Add read only function for visitors?
 * @todo: Add options menu in backend -> About the plugin, how to setup and Donation
 * 
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Load the classes and tools
 */
require_once('plugins/da-template-handler.php');
require_once('include/tools/sesm-helper.php');
require_once('include/classes/sesm.php');
require_once('include/classes/sesm-ajax.php');

//Define constants
define('SESM_MAIN_DIR', plugin_dir_path(__FILE__));
define('SESM_MAIN_URL', plugin_dir_url(__FILE__));

add_action('init', function () {
    $sesm = new Super_Easy_Stock_Manager();
});

/**
 * Declares the compatibility with the High-Performance Order Storage (HPOS) of WooCommerce.
 * The plugin only works with products, it doesn't read or write orders.
 */
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});
