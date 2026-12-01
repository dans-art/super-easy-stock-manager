<?php

/**
 * Plugin Name: Super Easy Stock Manager
 * Class description: The Ajax functions. Saves Porducts to the database.
 * Author: DansArt.
 * Author URI: http://dev.dans-art.ch
 *
 */
class Super_Easy_Stock_Manager_Ajax
{
    /**
     * The sanitized input of the Ajax request. Set by Super_Easy_Stock_Manager::sesmAjax() after the nonce check.
     *
     * @var array
     */
    protected $request = [];

    /**
     * Sets the sanitized input of the Ajax request
     *
     * @param array $request Input by field name
     * @return void
     */
    public function set_request(array $request)
    {
        $this->request = $request;
    }

    /**
     * Returns a value of the sanitized input
     *
     * @param string $key Field name
     * @return string Empty string if not set
     */
    public function get_request_value($key)
    {
        return isset($this->request[$key]) ? trim((string) $this->request[$key]) : '';
    }

    /**
     * Reads out a Product from the Database
     *
     * @param string $sku - Sku of product
     * 
     * @return string json fromated string
     */
    public function getProduct($sku)
    {
        $product = $this->loadProduct($sku);
        $result = array('template' => 'get', 'sku' => esc_html($sku));
        if (is_object($product)) {
            $product_infos = $this->get_product_infos($product);
            $return_data = array_merge($result, $product_infos);
            return json_encode($return_data);
        }
        return json_encode($product);
    }
    /**
     * Gets all the basic product infos. Like price, stock, title,...
     *
     * @param object $product
     * @return array
     */
    public function get_product_infos($product)
    {
        $result = [];
        if (is_object($product)) {
            $product_parent_id = ($product->get_parent_id()) ?: $product->get_id();
            $type = $product->get_type();
            $result['post_type'] = $this->getProductType($type);
            $stock_quantity = $product->get_stock_quantity();
            $result['title'] = esc_html($product->get_name());
            $result['stock_quantity'] = ($stock_quantity === null) ? '-' : wc_format_decimal($stock_quantity, false, true);
            $result['price'] = $product->get_price() ?: "-";
            $result['currency'] = get_woocommerce_currency();
            $result['regular_price'] = $product->get_regular_price() ?: "-";
            $result['sale_price'] = $product->get_sale_price() ?: false;
            $plain_description = wp_strip_all_tags($product->get_short_description());
            $trimmed_description = wp_trim_words($plain_description, 40);
            $result['description'] = esc_html($trimmed_description);
            $result['image'] = $product->get_image('thumbnail');
            $result['weight'] = esc_html(wc_format_weight($product->get_weight()));
            $result['attributes'] = esc_html(wc_get_formatted_variation($product, true));
            $result['product_url'] = esc_url(get_edit_post_link($product_parent_id, 'raw'));
            $result['product_variations'] = $this->load_product_variations($product);
        }
        return $result;
    }
    /**
     * Updates a Product
     *
     * @param string $action - Action to do. Valid options: price, stock
     * @param string $sku - SKU of a product
     * 
     * @return void
     */
    public function updateProduct($action, $sku)
    {
        $result = array('sku' => esc_html($sku));
        $product = $this->loadProduct($sku);
        if (is_object($product)) {
            if ($product->get_type() === 'variable') {
                $result['template'] = 'error';
                $result['title'] = __('Warning', 'super-easy-stock-manager');
                $result['error'] = __('You can\'t change the values of that product, because it has variations. Please change the value of the variation itself.', 'super-easy-stock-manager');
                return json_encode($result);
            }
            $update = "";
            switch ($action) {
                case 'price':
                    $update = $this->updatePrices($product);
                    break;
                case 'stock':
                    $update = $this->updateStock($product);
                    break;
            }
            if (is_string($update)) {
                return $update;
            }
            //Reload the product after update
            $product = $this->loadProduct($sku);
            $product_infos = $this->get_product_infos($product);

            $result = array_merge($result, $product_infos, $update);
            return json_encode($result);
        }
        //If Product is not a object it will be a Array with the error message.
        return json_encode($product);
    }
    /**
     * Updates the stock of a product / variation
     * The input stock_mode "add" adds or removes the quantity, "set" sets the stock to the quantity.
     * On success, it returns;
     * template => "update"
     * manage_stock => true
     * change_txt => "The stock has been increased / decreased..."
     * direction => "increase" or "decrease"
     * save_status => $sku
     * from_quant => The quantity before the change
     * to_quant => The quantity after the change
     *
     * @param object $product - WC Product Object
     * 
     * @return array array with the values for template, change Text, etc.
     */
    public function updateStock($product)
    {
        $quantity = $this->get_request_value('quantity');
        $mode = ($this->get_request_value('stock_mode') === 'add') ? 'add' : 'set';

        if ($quantity === '') {
            return $this->errorJson();
        }
        if (!$this->validate_input($quantity, 'float')) {
            return $this->errorJson(__('Input must be a number', 'super-easy-stock-manager'));
        }
        $quantity = $this->to_float($quantity);

        $is_add_mode = $mode === 'add';
        if ($is_add_mode && $quantity == 0) {
            return $this->errorJson(__('The quantity to add or remove can\'t be 0', 'super-easy-stock-manager'));
        }
        if (!$is_add_mode && $quantity < 0) {
            return $this->errorJson(__('The stock can\'t be negative', 'super-easy-stock-manager'));
        }

        $result['manage_stock'] = $product->get_manage_stock();
        $result['template'] = 'updateStock';

        $manage_stock = $product->get_manage_stock();
        $old_quant = ($manage_stock === true) ? (float) $product->get_stock_quantity() : 0;
        if ($manage_stock !== true) {
            $product->set_manage_stock(true);
        }

        if ($is_add_mode) {
            $new_quant = $old_quant + $quantity;
            if ($quantity > 0) {
                /* translators: 1: Amount added to the stock, 2: New stock amount */
                $change_text = __('The stock has been increased by %1$s to %2$s', 'super-easy-stock-manager');
            } else {
                /* translators: 1: Amount removed from the stock, 2: New stock amount */
                $change_text = __('The stock has been decreased by %1$s to %2$s', 'super-easy-stock-manager');
            }
            $result['change_txt'] = sprintf($change_text, wc_stock_amount(abs($quantity)), wc_stock_amount($new_quant));
            $result['direction'] = ($quantity > 0) ? 'increase' : 'decrease';
        } else {
            $new_quant = $quantity;
            /* translators: %s: New stock amount */
            $result['change_txt'] = sprintf(__('The stock has been set to %s', 'super-easy-stock-manager'), wc_stock_amount($new_quant));
        }
        // Formatted without trailing zeros, e.g. "90" instead of "90.0"
        $result['from_quant'] = wc_format_decimal($old_quant, false, true);
        $result['to_quant'] = wc_format_decimal($new_quant, false, true);

        $product->set_stock_quantity($new_quant);
        //Saves the changes to the product / variation
        $result['save_status'] = $product->save();
        return $result;
    }

    /**
     * Updates the Price of a product / variation
     * On success, it returns;
     * template => "updatePrice"
     * post_type => $this->getProductType()
     * old_regular => float
     * old_sale => float
     * new_regular => float
     * new_sale => float
     * currency => get_woocommerce_currency();
     * css_regular => "hide" or empty
     * css_sale => "hide" or empty
     * save_status => $sku
     * 
     * @param object $product - WC Product Object
     * 
     * @return array array with the values for template, new price, old price etc.
     */
    public function updatePrices($product)
    {
        $result = array();
        $regular_price = $this->get_request_value('price');
        $sale_price = $this->get_request_value('price_sale');

        // Validate both prices before anything gets changed
        foreach ([$regular_price, $sale_price] as $price) {
            $is_invalid = $price !== '' && !$this->validate_input($price, 'float');
            if ($is_invalid) {
                return $this->errorJson(__('Input must be a number', 'super-easy-stock-manager'));
            }
        }

        $result['template'] = 'updatePrice';
        $result['from_regular'] = floatval($product->get_regular_price());
        $result['from_sale'] = floatval($product->get_sale_price());
        $result['regular_notice'] = '';
        $result['sale_notice'] = '';

        //Check if the sale price is smaller than the regular price
        if (!$this->salePriceIsSmallerThanRegular($product)) {
            $result['template'] = 'error';
            $result['title'] = __('Warning', 'super-easy-stock-manager');
            $result['error'] = __('Sale price has to be smaller than the regular price!', 'super-easy-stock-manager');
            return json_encode($result);
        }

        //try to update the prices
        $updateRegular = $this->checkAndUpdatePrice($product, 'regular');
        $updateSale = $this->checkAndUpdatePrice($product, 'sale');

        $result['to_regular'] = $updateRegular;
        $result['to_sale'] = $updateSale;

        if ($updateRegular === 0.0) {
            $result['regular_notice'] = __('Regular price set to 0', 'super-easy-stock-manager');
        }
        if ($updateSale === 0.0) {
            $result['sale_notice'] = __('Sale price set to 0', 'super-easy-stock-manager');
        }

        //If none of the prices has been changed, output error
        if ($updateRegular === null and $updateSale === null) {
            $noChange = __('Old and new prices are the same, nothing has been changed', 'super-easy-stock-manager');
            $result['regular_notice'] = $noChange;
            $result['sale_notice'] = '';
            return $result;
        }

        $result['save_status'] = $product->save();
        return $result;
    }

    /**
     * Sets the new regular or sale price on the product, if it is different from the current one.
     * The input must be validated before. The product has to be saved afterwards.
     *
     * @param WC_Product $product
     * @param string $type "regular" or "sale"
     * @return float|null The new price, null if nothing changed
     */
    public function checkAndUpdatePrice($product, $type)
    {
        $field_name = ($type === 'regular') ? 'price' : 'price_sale';
        $price = $this->get_request_value($field_name); //The regular or the sale price
        if ($price === '') {
            return null;
        }
        $new_price = wc_format_decimal($this->to_float($price));
        $old_price = ($type === 'regular') ? $product->get_regular_price() : $product->get_sale_price();

        //Check if old and new price are the same
        $is_same_price = $old_price !== '' && (float) $old_price === (float) $new_price;
        if ($is_same_price) {
            return null;
        }

        if ($type === 'regular') {
            $product->set_regular_price($new_price);
        } else {
            $product->set_sale_price($new_price);
        }
        return (float) $new_price;
    }

    /**
     * Check if the sale price is smaller than the regular price.
     * Uses the current regular price of the product, if no new one is given.
     *
     * @param WC_Product $product
     * @return bool
     */
    public function salePriceIsSmallerThanRegular($product)
    {
        $regular_input = $this->get_request_value('price');
        $sale_input = $this->get_request_value('price_sale');
        if ($sale_input === '') {
            return true;
        }

        $regular_price = ($regular_input !== '') ? $this->to_float($regular_input) : (float) $product->get_regular_price();
        $sale_price = $this->to_float($sale_input);

        //Check if the sale price is smaller than the regular price
        $both_set = $regular_price > 0 && $sale_price > 0;
        if ($both_set && $sale_price > $regular_price) {
            return false;
        }
        return true;
    }

    /**
     * Loads the Product with all its attributes and properties.
     * If no product was found, it will return a error array.
     * 
     * @param string $sku - The Products SKU
     * 
     * @return mixed array on error, WP_Product Object on success
     */
    public function loadProduct($sku)
    {
        $result = array();
        $result['title'] = __('Info', 'super-easy-stock-manager');

        if (empty($sku)) {
            $result['template'] = 'error';
            $result['sku'] = '';
            $result['error'] = __('No SKU provided', 'super-easy-stock-manager');
            return $result;
        }
        $product_id = wc_get_product_id_by_sku($sku);
        if ($product_id === 0) {
            $result['template'] = 'error';
            $result['sku'] = esc_html($sku);
            if ($this->checkSKU($sku)) {
                $result['error'] = __('Could not load the Product. Please update the lookup tables. <br/>(Woocommerce -> Status -> Tools -> Rebuild Lookup Tables)', 'super-easy-stock-manager');
            } else {
                /* translators: %s: SKU of the product */
                $result['error'] = sprintf(__('Product not found for SKU: %s', 'super-easy-stock-manager'), esc_html($sku));
            }
            return $result;
        } else {
            return wc_get_product($product_id);
        }
    }

    /**
     * Loads the siblings of a product variation.
     *
     * @param WC_Product $product
     * @return array The Product variations with quantity and attributes
     */
    public function load_product_variations($product)
    {
        $children_arr = [];
        if($product -> get_type() === 'variation'){
            $parent_id = $product -> get_parent_id();
            $parent = wc_get_product($parent_id);
            $children = $parent -> get_children();
            foreach($children as $child_id){
                $child = wc_get_product( $child_id );
                $attributes = wc_get_formatted_variation($child, true);

                
                $children_arr[$child -> get_id()] = array(
                    "stock" => esc_html(wc_format_decimal($child->get_stock_quantity(), false, true)) . '&nbsp;' . esc_html__('pcs', 'super-easy-stock-manager'),
                    "attributes" => esc_html($attributes)
                );
            }
        }
        return $children_arr;
    }
    /**
     * Checks if SKU is found in PostMeta. If true, the user has to update the lookup-tables.
     *
     * @param int $sku - The SKU
     * 
     * @return mixed false if not found, post_id on success.
     */
    public function checkSKU($sku)
    {
        $ids = get_posts([
            'post_type' => ['product', 'product_variation'],
            'post_status' => 'any',
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Only runs when the SKU is missing in the lookup table, to show a hint.
            'meta_key' => '_sku',
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- See above.
            'meta_value' => $sku,
            'fields' => 'ids',
            'posts_per_page' => 1,
            'no_found_rows' => true,
        ]);
        return !empty($ids) ? $ids[0] : false;
    }

    /**
     * Returns the product type as a translated string.
     *
     * @param string $type - Product Type
     * 
     * @return string Human readable product type
     */
    public function getProductType($type)
    {
        switch ($type) {
            case 'simple':
                return __('Simple Product', 'super-easy-stock-manager');
                break;

            case 'variable':
                return __('Product with Variations', 'super-easy-stock-manager');
                break;

            case 'variation':
                return __('Variation of Product', 'super-easy-stock-manager');
                break;

            default:
                return $type;
                break;
        }
    }

    /**
     * Retuns a json string with error message "No value set!" or a custom message if $msg is set
     * 
     * @param string $msg - Error message
     * @return string json fromated string
     */
    public function errorJson($msg = '')
    {
        $errorArr = array();
        $errorArr['title'] = __('Error', 'super-easy-stock-manager');
        $errorArr['template'] = 'error';
        $errorArr['error'] = (empty($msg)) ? __('No value set!', 'super-easy-stock-manager') : $msg;
        return json_encode($errorArr);
    }

    /**
     * Converts a validated number to float. Accepts a comma as decimal separator.
     *
     * @param string|int|float $input - The number
     * @return float
     */
    public function to_float($input)
    {
        return (float) str_replace(',', '.', (string) $input);
    }

    /**
     * Validates the input by type.
     *
     * @param string|int|float $input - The input string / number
     * @param string $type - The type to validate.
     * @return bool True if valid, false if not
     */
    public function validate_input($input, $type = 'string')
    {
        switch ($type) {
            case 'float':
                // Accepts a comma as decimal separator, like the input field does
                return is_numeric(str_replace(',', '.', (string) $input));
                break;
            case 'int':
                return is_numeric($input) && (string) (int) $input === (string) $input;
                break;

            default:
                //No type given, no validation done
                return true;
                break;
        }
    }
}
