<?php

/**
 * The main template for the frontend of the super-easy-stock-manager
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
?>
<div id="sesm_container">
    <section id="sesm_buttons" style="display: none;">
        <button data-do="get_product">
            <span class="sesm_icon"><i class="dashicons dashicons-editor-help" aria-hidden="true"></i></span>
            <span class="sesm_icon_line"></span>
        </button>
        <button data-do="add_quantities">
            <span class="sesm_icon"><i class="dashicons dashicons-archive" aria-hidden="true"></i></span>
        </button>
        <button data-do="update_price">
            <span class="sesm_icon"><i class="dashicons dashicons-tag" aria-hidden="true"></i></span>
        </button>
    </section>
    <div id="selection-indicator"></div>
    <section id="sesm_input">
        <div>
            <input id="sesm_sku_input" style="display: none;" type="text" placeholder="<?php esc_attr_e("Scan a barcode or add a SKU number and press enter", "super-easy-stock-manager"); ?>" />
            <div id="sesm_sku_input_loader" class="input_loading"></div>
        </div>
        <div class="sesm_options">
            <div class="quant_flex_group stock_mode_group" role="radiogroup" aria-label="<?php esc_attr_e("Stock mode", "super-easy-stock-manager"); ?>" style="display: none;">
                <label>
                    <input type="radio" name="sesm_stock_mode" value="add" checked />
                    <?php esc_html_e("Add / remove", "super-easy-stock-manager"); ?>
                </label>
                <label>
                    <input type="radio" name="sesm_stock_mode" value="set" />
                    <?php esc_html_e("New amount", "super-easy-stock-manager"); ?>
                </label>
            </div>
            <div class="quant_flex_group sesm_input add_quantities" style="display: none;">
                <button id="remove_quant_btn" class="options_button">
                    <i class="dashicons dashicons-minus" aria-hidden="true"></i>
                </button>
                <input id="sesm_quant" type="text" inputmode="decimal" class="sesm_input add_quantities" value="1" placeholder="<?php esc_attr_e("Enter quantity to add or remove", "super-easy-stock-manager"); ?>" data-placeholder-add="<?php esc_attr_e("Enter quantity to add or remove", "super-easy-stock-manager"); ?>" data-placeholder-set="<?php esc_attr_e("Enter the new stock amount", "super-easy-stock-manager"); ?>" />
                <button id="add_quant_btn" class="options_button">
                    <i class="dashicons dashicons-plus" aria-hidden="true"></i>
                </button>
            </div>

            <div class="price_flex_group" style="display: none;">
                <div>
                    <input id="sesm_price_reg" class="sesm_input update_price" type="text" inputmode="decimal" placeholder="<?php esc_attr_e("Price regular", "super-easy-stock-manager"); ?>" />
                </div>
                <div>
                    <input id="sesm_price_sale" class="sesm_input update_price sale" type="text" inputmode="decimal" placeholder="<?php esc_attr_e("Price sale", "super-easy-stock-manager"); ?>" />
                </div>
            </div>
        </div>
    </section>
    <section id="sesm_history">
    </section>
    <div id="mobile-scan-container">
        <button id="scan-button" class="scan-button-style">
            <i class="dashicons dashicons-camera" aria-hidden="true"></i>
        </button>
        <button id="scan-button-active" class="scan-button-style">
            <i class="dashicons dashicons-no-alt" aria-hidden="true"></i>
        </button>
        <div id="scanner-container" width="100%" height="5em"></div>
    </div>
</div>