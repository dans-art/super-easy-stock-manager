<?php

/**
 * Plugin Name: Super Easy Stock Manager
 * Class description: Various helper methods.
 * Author: Dan's Art
 * Author URI: http://dev.dans-art.ch
 *
 */

class Super_Easy_Stock_Manager_Helper
{
    /**
     * Loads the translation of the plugin.
     * Located at: plugins/super-easy-stock-manager/languages/
     *
     * @return void
     */
    public function sesmLoadTextdomain()
    {
        load_textdomain('super-easy-stock-manager', SESM_MAIN_DIR . '/languages/super-easy-stock-manager-' . get_user_locale() . '.mo');
    }

    /**
     * Adds the Actions to WP to load Textdomain and register ajax
     *
     * @return void
     */
    public function addActions()
    {
        //load language 
        add_action('init', [$this, 'sesmLoadTextdomain']);
        //register Ajax
        add_action('wp_ajax_sesm-ajax', [$this, 'sesmAjax']);
        add_action('wp_ajax_nopriv_sesm-ajax', [$this, 'sesmAjax']);
    }
    public function add_shortcodes()
    {
        add_shortcode('sesm', [$this, 'do_shortcode_sesm']);
    }
        /**
     * Loads the current plugin version.
     */
    public function load_version()
    {
        if (!function_exists('get_file_data')) {
            return 000;
        }
        $plugin_meta = get_file_data(SESM_MAIN_DIR . 'super-easy-stock-manager.php', array('Version'), 'plugin');
        return (!empty($plugin_meta[0])) ? $plugin_meta[0] : "001";
    }
}
