=== WooCommerce View in Room ===
Contributors: codex
Tags: woocommerce, product gallery, wall art, room preview, photography
Requires at least: 6.5
Tested up to: 6.8
Requires PHP: 8.0
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a synchronized 2D room-preview card and modal for WooCommerce wall-art products.

== Description ==

WooCommerce View in Room displays a "See It in Your Space" card on WooCommerce product pages with product imagery. It uses the product's existing featured image, gallery images, and variation images automatically and mirrors the active product image inside a configured room scene.

The plugin is intentionally focused on 2D room previews. It does not implement AR, WebXR, 3D models, customer room upload, AI image generation, downloads, cart logic, or external APIs.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New > Upload Plugin.
2. Activate WooCommerce View in Room.
3. Confirm WooCommerce is active.
4. Go to WooCommerce > Settings > Products > View in Room.
5. Select a default room-background image from the Media Library.
6. Edit a product and optionally enable or disable View in Room in the Product data panel. If no product-specific choice is saved, products with featured/gallery/variation images render dynamically.

== Global Settings ==

Go to WooCommerce > Settings > Products > View in Room.

Settings include the default room background, heading, description, button label, artwork left/top position, artwork width, artwork height, fit mode, frame colour, frame thickness, automatic placement, and uninstall cleanup preference.

== Product Settings ==

Edit a product and open Product data > View in Room.

Enable the feature to force the card on, disable it to hide the card, or leave it untouched to render dynamically for products with featured/gallery/variation images. You can also override the room background, artwork left/top position, width, height, fit mode, frame, heading, description, and button label for that product.

== Shortcode ==

Use `[woocommerce_view_in_room]` on a single-product page.

Use `[woocommerce_view_in_room product_id="123"]` to render a specific product.

For Elementor, Divi, Gutenberg, and custom product templates, place the shortcode in the desired column. The plugin does not force a global three-column layout.

== Testing ==

Simple products: add a featured image and gallery images, enable View in Room, view the product page, and confirm thumbnail/arrows update the room artwork.

Variable products: add variation images, select variations on the frontend, and confirm the room artwork updates. Reset the variation and confirm the parent/gallery image returns.

== CSS Customization ==

Useful selectors: `.wcvir-room-card`, `.wcvir-room-card-title`, `.wcvir-room-scene`, `.wcvir-room-background`, `.wcvir-room-artwork`, `.wcvir-button`, `.wcvir-modal`, `.wcvir-dialog`.

Useful variables: `--wcvir-art-x`, `--wcvir-art-y`, `--wcvir-art-width`, `--wcvir-frame-color`, `--wcvir-frame-thickness`, `--wcvir-card-border`, `--wcvir-card-muted`.

== Known Limitations ==

Automatic placement uses standard WooCommerce hooks. Use the shortcode for exact page-builder placement.

Heavily customized galleries may require theme-specific integration even though the plugin listens to WooCommerce events and uses a scoped MutationObserver fallback.

== Changelog ==

= 1.0.0 =
* Initial release.

= 1.0.1 =
* Hardens artwork frame positioning and cache-busts frontend assets.

= 1.0.2 =
* Updates room card text and button colors to #9d968a.

= 1.0.3 =
* Overrides theme button hover color with #9d968a.

= 1.0.4 =
* Fixes modal room artwork sizing so the selected image covers the popup frame.

= 1.0.5 =
* Expands modal artwork coordinates to cover the full wall-frame area.
