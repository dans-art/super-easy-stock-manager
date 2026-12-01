=== Super Easy Stock Manager ===
Contributors: dansart
Donate link: https://paypal.me/dansart13
Tags: woocommerce, stock, inventory, barcode, price
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.5
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Update WooCommerce stock and prices in seconds: scan a barcode or type a SKU, and the change is saved. Works with a barcode scanner or your phone.

== Description ==
Super Easy Stock Manager is a fast, focused screen for updating your WooCommerce stock and prices. No digging through the product editor: choose what you want to change, scan the product's barcode (or type its SKU), and the change is saved right away.

It is built for daily work in a shop or warehouse: receiving deliveries, counting inventory, or adjusting prices on the shelf.

= Features =
* **Change the stock** – add or remove a quantity, or set the stock to an exact amount.
* **Change the price** – set the regular price and the sale price in one step.
* **Look up a product** – see the stock, prices, image, weight, attributes and short description of any product by its SKU.
* **Works with simple products and variations** – each variation is found by its own SKU.
* **Barcode scanner ready** – designed for USB and Bluetooth scanners that type the SKU and press Enter.
* **Phone camera scanner** – on mobile, scan barcodes and QR codes with the built-in camera.
* **Clear feedback** – every result shows what changed, for example the stock before and after.
* **Keyboard friendly** – change the amount with the + and - buttons or with your keyboard.
* **Safe** – only users who are allowed to edit products can use it, and every request is checked with a nonce.
* **Lightweight** – scripts and styles are loaded only on the page with the shortcode. Compatible with WooCommerce High-Performance Order Storage (HPOS).

= Requirements =
* WooCommerce 11.3.1 or higher
* Products need a SKU, which is what the barcode contains.

If you like the plugin, please leave a review or buy me a coffee. Thanks!

== Installation ==
1. Upload the plugin files to the /wp-content/plugins/super-easy-stock-manager directory, or install the plugin through the "Plugins" screen in WordPress.
2. Activate the plugin through the "Plugins" screen in WordPress.
3. Create a page (for example "Stock") and add the shortcode [sesm] to it.
4. Open the page while logged in as a Shop Manager or Administrator, and start scanning.

== Screenshots ==
1. The get product screen. A single input field to search for a product. Below are the three types of WooCommerce products.
2. The update stock screen. With the + and - buttons, or by keyboard, you set the amount to add, remove or set, and scan the SKU to confirm the change.
3. The update price screen. You can set the regular as well as the sale price.
4. The get product screen on a smartphone. With the camera button at the bottom you can use the camera as a scanner.
5. The get product screen on a smartphone with the scanner open.

== Frequently Asked Questions ==
= Who can use the stock manager? =
Every user with the "edit_products" capability, which by default are Shop Managers and Administrators. Other visitors only see a notice, so the page can stay public.

= Does it work with the product ID as well? =
No, it is intended to be used with the SKU only.

= How do I generate barcodes? =
Use a plugin like "Barcode Printing for WooCommerce" to print barcodes that contain the SKU of your products.

= Do I need a barcode scanner? =
No. You can type the SKU, or use the camera of your phone or tablet.

= Can I style the frontend? =
Sure, just override the existing CSS with rules in your theme stylesheet.

= Are other shop systems than WooCommerce supported? =
Currently no.

== Upgrade Notice ==
= 1.5 =
Requires WordPress 7.0 and WooCommerce 11.3.1. The amount tab now lets you choose between adding / removing a quantity and setting the stock.

== Changelog ==
= [1.5] 2026-12-01 =
- Added: Switch in the amount tab to either add / remove the quantity (like before 1.4) or set the stock to it
- Added: The result shows how the stock was changed
- Added: Declared compatibility with the High-Performance Order Storage (HPOS) of WooCommerce
- Tested up to WP 7.1 and WooCommerce 11.3.1
- Changed: Requires WordPress 7.0 and WooCommerce 11.3.1 or higher
- Security: Added a nonce check to the Ajax requests
- Fixed: Escaping, sanitizing and translation issues reported by Plugin Check
- Fixed: Price changes did not update the active price (_price) and the price lookup table of WooCommerce
- Fixed: Invalid prices were not reported as an error
- Fixed: A sale price higher than the current regular price was accepted
- Fixed: SKUs containing &, " or ' were not found
- Fixed: Only the first attribute of a variation was shown on its own line
- Fixed: The short description could be cut in the middle of a word or HTML tag
- Fixed: A stock of 0 was shown as "-"
- The minified stylesheet is loaded, unless WP_DEBUG is on
- Fixed: The stock could not be set to 0
- Fixed: Negative stock amounts were saved as positive amounts, decimal amounts were shown rounded
- Fixed: Numbers with a comma as decimal separator were rejected or rounded
- Fixed: The SKU lookup for the lookup table notice did not work with SKUs containing letters
- Fixed: Updated templates and scripts could be loaded from the browser cache after an update
- Scripts and styles are loaded only on pages with the [sesm] shortcode
- Replaced the Font Awesome icons (loaded from a CDN) with the Dashicons of WordPress
- License changed to GPLv3 or later
- The minus button does not go below 0 anymore

= [1.4.1] 2026-01-20 =
- Fixed: Style was not correctly enqueued
- Tested up to WP 6.9

= [1.4] 2023-12-28 =
- Update stock sets the given amount instead of updating it
- Style improvements

= [1.3.6] 2022-12-21 =
- Added numeric keyboard input for mobile devices
- Fixed container height on mobile
- Added link to edit a product

= [1.3.4] 2022-11-29 =
- Fixed: Cached product price was not updated
- Added 2 new language strings
- Style adjustments

= [1.3.3] 2022-11-29 =
- Readme and Header information updated

= [1.3.2] 2022-11-26 =
- Added: Improved security and input validation
- Changed textdomain to super-easy-stock-manager
- Added 3 new language strings
- Removed old code and templates
- Added tooltip error if invalid characters are given
- Updated Tested up to
- Added style for the tooltip

= [1.3.1] 2022-11-23 =
- Added: Check to make sure WooCommerce is installed

= [1.3] 2022-11-23 =
- Style fixes
- Added Mobile QR/Barcode scanner
- Cleaned code
- Various small improvements

= [1.2] 2022-11-22 =
- Style fixes. Added support for various themes
- Added checks for the input value
- Removed old code