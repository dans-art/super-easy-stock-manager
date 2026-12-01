<?php

/**
 * Plugin Name: Super Easy Stock Manager
 * Class description: Main Class.
 * Author: Dan's Art
 * Author URI: http://dev.dans-art.ch
 *
 */
class Super_Easy_Stock_Manager extends Super_Easy_Stock_Manager_Helper
{

    /**
     * Adds the Ajax Functions
     * Enqueues Scripts
     */
    public $template_handler = null;
    public function __construct()
    {
        //Set paths for the template handler
        $this->template_handler = new DaTemplateHandlerClass;
        $this->template_handler->set_paths(SESM_MAIN_DIR . 'templates', 'sesm/templates');
        $this->addActions();
        $this->add_shortcodes();
        $this->enqueue_script_n_styles();
    }
    /**
     * Registers the scripts and styles. They get enqueued only on pages with the [sesm] shortcode.
     *
     * @return void
     */
    public function enqueue_script_n_styles()
    {
        add_action('wp_enqueue_scripts', function () {
            $this->register_script_n_styles();

            // Enqueue early on pages with the shortcode in the content, so the styles are in the head
            $post = get_post();
            $content_has_shortcode = $post instanceof WP_Post && has_shortcode($post->post_content, 'sesm');
            if (is_singular() && $content_has_shortcode) {
                $this->enqueue_frontend_assets();
            }
        }, 10);
    }

    /**
     * Registers the scripts and styles and passes the data for the JavaScript.
     * Loads the minified files, unless WP_DEBUG is on.
     *
     * @return void
     */
    public function register_script_n_styles()
    {
        $script = (WP_DEBUG === true) ? 'sesm-app.js' : 'sesm-app.min.js';
        $style = (WP_DEBUG === true) ? 'sesm-main.css' : 'sesm-main.min.css';
        $version = $this->load_version();
        wp_register_script('sesm-scanner-script', SESM_MAIN_URL . 'include/lib/html5-qrcode.min.js', [], $version, true);
        wp_register_script('sesm-main-script', SESM_MAIN_URL . 'scripts/' . $script, ['jquery', 'wp-i18n', 'sesm-scanner-script'], $version, true);
        wp_set_script_translations('sesm-main-script', 'super-easy-stock-manager', SESM_MAIN_DIR . "languages");

        $data = [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('sesm-ajax'),
            'pluginRoot' => SESM_MAIN_URL,
            'version' => $version,
        ];
        wp_add_inline_script('sesm-main-script', 'window.sesmData = ' . wp_json_encode($data) . ';', 'before');

        // The icons are the Dashicons of WordPress, which are not loaded in the frontend by default
        wp_register_style('sesm-main-style', SESM_MAIN_URL . 'style/' . $style, ['dashicons'], $version);
    }

    /**
     * Enqueues the registered scripts and styles of the frontend.
     *
     * @return void
     */
    public function enqueue_frontend_assets()
    {
        if (!current_user_can('edit_products')) {
            return;
        }
        wp_enqueue_script('sesm-main-script');
        wp_enqueue_style('sesm-main-style');
    }

    /**
     * Loads the Frontend Template
     *
     * @return string
     */
    public function getFrontend()
    {
        // Enqueue here as well, for shortcodes outside of the post content (widgets, page builders, ...)
        $this->enqueue_frontend_assets();

        return $this->template_handler->load_template_to_var('frontend');
    }
    /**
     * Executes the main shortcode
     * @todo add capability check
     *
     * @return void
     */
    public function do_shortcode_sesm()
    {
        if (!current_user_can('edit_products')) {
            return __('You are not allowed to edit products. Please contact the system administrator and request the required rights.', 'super-easy-stock-manager');
        }
        if (!function_exists('wc_get_product_id_by_sku')) {
            return __('WooCommerce seems not to be installed. Please Install or activate WooCommerce to use this plugin', 'super-easy-stock-manager');
        }
        return $this->getFrontend();
    }

    /**
     * Main Method for handling the Ajax Calls
     *
     * @return void Sends the JSON response and exits
     */
    public function sesmAjax()
    {
        $ajax = new Super_Easy_Stock_Manager_Ajax();
        if (!is_user_logged_in()) {
            $this->send_json($ajax->errorJson(__('You are not logged in. Please sign-in to use this function', 'super-easy-stock-manager')));
        }
        if (!function_exists('wc_get_product_id_by_sku')) {
            $this->send_json($ajax->errorJson(__('WooCommerce seems not to be installed. Please Install or activate WooCommerce to use this plugin', 'super-easy-stock-manager')));
        }
        if (!current_user_can('edit_products')) {
            $this->send_json($ajax->errorJson(__('You are not allowed to edit products!', 'super-easy-stock-manager')));
        }
        if (!check_ajax_referer('sesm-ajax', 'nonce', false)) {
            $this->send_json($ajax->errorJson(__('The security check failed. Please reload the page and try again.', 'super-easy-stock-manager')));
        }

        // Read and sanitize all input once, after the nonce check
        $request = [];
        foreach (['quantity', 'stock_mode', 'price', 'price_sale'] as $key) {
            $request[$key] = isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
        }
        $ajax->set_request($request);

        $do = isset($_POST['do']) ? sanitize_key(wp_unslash($_POST['do'])) : 'get_product';
        // Raw for the lookup, the Ajax class escapes it for the output
        $sku = isset($_POST['sku']) ? sanitize_text_field(wp_unslash($_POST['sku'])) : '';
        switch ($do) {
            case 'add_quantities':
                $this->send_json($ajax->updateProduct('stock', $sku));
                break;
            case 'update_price':
                $this->send_json($ajax->updateProduct('price', $sku));
                break;
            default:
                $this->send_json($ajax->getProduct($sku));
                break;
        }
    }

    /**
     * Sends a JSON response of the Ajax class and exits.
     *
     * @param string $json JSON encoded response
     * @return void
     */
    public function send_json($json)
    {
        wp_send_json(json_decode($json, true));
    }
}
