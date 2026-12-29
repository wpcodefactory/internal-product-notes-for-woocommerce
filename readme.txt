=== Product Notes Tab & Private Admin Notes for WooCommerce ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: woocommerce, product notes, private notes, product tab, order notes
Requires at least: 4.8
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 3.3.1
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Keep private notes for your staff on every product, and show public notes to customers in a product tab, in the cart and at checkout.

== Description ==

Write down what your team must know about a product: the supplier code, the shelf, how to pack it. **Private notes** are for admins and shop managers only. **Public notes** are for your customers, for example care tips or delivery details.

### Main Features ###

* Add **as many notes as you want** to each product.
* Add notes **per variation**.
* Show public notes in a **product tab**, with your own tab title, for all products or per product.
* Show notes in the **product meta**, in other places on the **product page**, and on **shop pages**.
* Show notes in the **cart** and at **checkout**, in the classic pages and in the cart and checkout blocks.
* Show public notes to **logged-in customers** only.
* Private notes in the store are visible to admins and shop managers only.
* Use the **visual editor** in notes.
* Set how the notes look: line breaks, links, shortcodes, HTML.
* Use the `[alg_wc_product_notes]` **shortcode** in your own pages.

### Premium Version ###

With [Product Notes for WooCommerce Pro](https://wpfactory.com/item/product-notes-for-woocommerce/) your notes follow the product to the order and the parcel:

* **Labels with a color** for private notes: Supplier, Shelf, Packing, Fragile, or your own.
* **Notes on packing slips and invoices** of the PDF Invoices plugin by WPFactory, variations included.
* **One note for a whole category or tag.**
* **Packing check**: staff tick the notes of an order before they can complete it.
* Notes on the **order page**, saved with the order if you want.
* Notes in **admin emails** and **customer emails** (public notes only).
* Notes in the **products list**, in admin **search**, and in **quick edit** and **bulk edit**.
* **Export and import** notes with the WooCommerce CSV tools.
* Notes in documents of the "WooCommerce PDF Invoices & Packing Slips" plugin, and in the "Dokan" vendor form.

### Good to Know ###

* The plugin works with the WooCommerce **High-Performance Order Storage (HPOS)**.
* [Documentation](https://wpfactory.com/docs/product-notes-tab/)
* [Support and ideas](https://wpfactory.com/contact-us/)

== Installation ==

1. Upload the entire plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Go to "WPFactory > Product Notes" for the settings.
4. Open a product. The "Private notes" and "Public notes" boxes are on the edit page.

== Frequently Asked Questions ==

= Can customers see private notes? =

No. Private notes show only to admins and shop managers, also when you turn them on for store pages.

= Where do I write a note for one variation? =

Turn on "Note per variation" in the settings. The note field is then in the "Variations" tab of the product.

= I have updated the plugin. Why does my store look the same? =

New display options stay off in stores that already use the plugin. To show notes in the cart and checkout blocks, turn on "Improved display" in "WPFactory > Product Notes > Advanced".

= Can I use a shortcode? =

Yes: `[alg_wc_product_notes private_or_public="public"]`. Add `product_id="123"` to show the notes of another product.

== Changelog ==

= 3.3.1 - 29/12/2026 =
* Fix - The `[alg_wc_product_notes]` shortcode follows the "Logged users only" option of public notes.
* Fix - Saving a variation keeps all its notes, e.g., notes from an import. If you empty the field, the next note takes its place.
* Fix - Pro: The export writes no HTML for a note that starts with a label name.

= 3.3.0 - 28/12/2026 =
* New - "Improved display" option added ("Advanced"): shows notes in the cart and checkout blocks, shows the note of the variable product together with the note of the variation, and keeps the formatting of the visual editor. Off for current stores, on for new installs.
* New - Pro: Labels with a color for private notes, e.g., Supplier, Shelf, Packing, Fragile, or your own.
* New - Pro: Notes on packing slips and invoices of the "PDF Invoices" plugin by WPFactory, variations included.
* New - Pro: One note for a whole category or tag.
* New - Pro: Packing check. Staff tick the notes of an order before they can complete it. Off by default.
* New - Pro: Import and export can keep each note separate, with its label.
* Improved - New settings page design, with clearer texts.
* Improved - The delete tools ask before they delete.
* Improved - Pro: The tool that adds notes to old orders works in parts, so it does not time out in large stores.
* Fix - Security - The `[alg_wc_product_notes]` shortcode shows private notes to admins and shop managers only.
* Fix - Pro: Notes are now saved in orders from the checkout block.
* Fix - Pro: Export and import keep line breaks and quotes.
* Fix - Pro: An edit in the "Dokan" vendor form keeps the other notes of the product.
* Tested up to: 7.2.
* Dev - WPFactory Cross-Selling - Library updated (to v1.2.4).
* Dev - WPFactory Key Manager - Library updated (to v1.1.3).

= 3.2.3 - 23/11/2026 =
* WC tested up to: 11.3.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).

= 3.2.2 - 30/09/2026 =
* Fix - "Too few arguments to function Alg_WC_PN_Display_Frontend::display_in_checkout()" error fixed.

= 3.2.1 - 28/09/2026 =
* Dev - Inline CSS escaped.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.6).
* Requires PHP: 7.0.

= 3.2.0 - 09/09/2026 =
* Dev - Security - Output escaped.
* Dev - Security - Input sanitized.
* Dev - Security - Nonces added.
* Dev - Security - SQL queries prepared.
* Dev - Coding standards improved.
* Dev - Code refactoring.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.5).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* Tested up to: 7.1.
* WC tested up to: 11.1.
* Requires at least: 4.8.

= 3.1.3 - 23/05/2026 =
* Tested up to: 7.0.
* WC tested up to: 10.7.

= 3.1.2 - 12/09/2025 =
* WC tested up to: 10.1.

= 3.1.1 - 09/05/2025 =
* Fix - Translation loading fixed.
* Dev - Security - Shortcodes - Output escaped.
* Dev - Key Manager - Library updated.
* Dev - Code refactoring.
* WC tested up to: 9.8.
* Tested up to: 6.8.

= 3.1.0 - 27/11/2024 =
* Dev - Frontend Options - "Checkout" option added.
* Dev - Recommendations - Library updated.
* Dev - Coding standards improved.
* WC tested up to: 9.4.
* Tested up to: 6.7.
* Plugin name updated.

= 3.0.0 - 28/10/2024 =
* Dev - Plugin settings moved to the "WPFactory" menu.
* Dev - "Recommendations" added.
* Dev - "Key Manager" added.
* Dev - Code refactoring.
* WC tested up to: 9.3.
* WooCommerce added to the "Requires Plugins" (plugin header).

= 2.9.6 - 31/07/2024 =
* WC tested up to: 9.1.
* Tested up to: 6.6.

= 2.9.5 - 08/05/2024 =
* Dev - PHP 8.2 compatibility - "Creation of dynamic property is deprecated" notice fixed.
* WC tested up to: 8.8.
* Tested up to: 6.5.

= 2.9.4 - 03/10/2023 =
* Plugin author updated.

= 2.9.3 - 26/09/2023 =
* WC tested up to: 8.1.
* Plugin icon, banner updated.

= 2.9.2 - 29/08/2023 =
* Dev – "High-Performance Order Storage (HPOS)" compatibility.
* Dev - Developers - `alg_wc_pn_do_display` filter added.
* WC tested up to: 8.0.
* Tested up to: 6.3.

= 2.9.1 - 18/06/2023 =
* WC tested up to: 7.8.
* Tested up to: 6.2.

= 2.9.0 - 31/08/2022 =
* Dev - Frontend Options - "Cart" option added.
* Dev - Deploy script added.
* WC tested up to: 6.8.
* Tested up to: 6.0.

= 2.8.0 - 18/05/2022 =
* Dev - Admin settings - "Advanced Options" subsection renamed to "Tools". Descriptions updated.
* Dev - Tools - Products - Delete - Code refactoring.
* Dev - Tools - "Orders" tools added ("Add" and "Delete").
* Dev - Backend Options - Admin orders - Code refactoring.
* WC tested up to: 6.5.

= 2.7.2 - 19/04/2022 =
* Dev - Backend Options - Admin products list column - CSS added.
* WC tested up to: 6.4.

= 2.7.1 - 04/04/2022 =
* Fix - "Call to undefined method `Alg_WC_Product_Notes_Emails::display_in_email()` in ..." error fixed.

= 2.7.0 - 01/04/2022 =
* Fix - Backend Options - Customer emails - The option was incorrectly marked as a non-Pro. This is fixed now.
* Dev - Backend Options - "Visual editor" and "Textarea style" options added for the variation notes.
* Dev - Advanced - "Formatting Options" subsection added (Process shortcodes, Escape HTML, Replace line breaks, Convert plaintext URI to HTML links, Notes glue, Content).
* Dev - Frontend Options - Product tab - Formatting options moved to "Advanced > Formatting Options".
* Dev - Notes glue - Now defaults to `<br>` (was `PHP_EOL`) (including admin orders and shortcode).
* Dev - `content` parameter added (defaults to `%product_notes%`) (including shortcode).
* Dev - `do_shortcode` parameter added (defaults to `false`) (including shortcode).
* Dev - Admin settings descriptions updated.
* Dev - Code refactoring.
* WC tested up to: 6.3.

= 2.6.0 - 10/02/2022 =
* Dev - Backend Options - "Customer emails" option added (only to "Public notes").
* Dev - Advanced Options - "WPML > Use default language product ID" option added (defaults to `no`).
* WC tested up to: 6.2.
* Tested up to: 5.9.

= 2.5.2 - 27/10/2021 =
* Fix - Illegal function call in `Alg_WC_Product_Notes_Import_Export` class constructor fixed.
* Dev - Compatibility Options - "Product/Review CSV Import Export" plugin option added.
* WC tested up to: 5.8.

= 2.5.1 - 25/08/2021 =
* Dev - Backend Options - "Visual editor" option added.

= 2.5.0 - 17/08/2021 =
* Fix - Backend Options - Admin search - Properly checking if it's admin (i.e., vs frontend) search query now.
* Dev - Backend Options - Admin orders - "Save in order items meta" option added.
* Dev - General Options - "Note per variation" option added.
* Dev - Frontend Options - "Variation description" option added.
* WC tested up to: 5.6.
* Tested up to: 5.8.

= 2.4.0 - 15/07/2021 =
* Dev - "Dokan" plugin compatibility options added.
* Dev - Admin settings restyled: "Compatibility Options" subsection added, etc.
* Dev - Plugin is initialized on `plugins_loaded` action now.
* Dev - Code refactoring.
* WC tested up to: 5.5.

= 2.3.1 - 21/03/2021 =
* Dev - Sanitization - When saving, notes are sanitized as a standard `textarea` field in WooCommerce settings now (was `sanitize_textarea_field()`). This allows more HTML tags to be saved, e.g., `<img>`, etc.
* Dev - Sanitization - Settings - Frontend Options - Product tab - Tab content - Sanitized as a standard `textarea` field in WooCommerce settings now (was "raw").
* Dev - Sanitization - Settings - Frontend Options - Product tab - Notes glue - Sanitized with `wp_kses_post()` now (was "raw").
* WC tested up to: 5.1.
* Tested up to: 5.7.

= 2.3.0 - 02/03/2021 =
* Dev - Frontend Options - "Single product page" and "Shop pages" sections added.
* Dev - `alg_wc_pn_get_product_notes()` - `make_clickable` param added.
* Dev - Localisation - `load_plugin_textdomain()` function moved to the `init` action.
* Dev - Code refactoring.
* WC tested up to: 5.0.

= 2.2.1 - 05/01/2021 =
* Fix - Frontend Options - Product meta - Private notes are displayed only to admin now.
* Fix - Frontend Options - Product meta - "No break" issue fixed when both private and public notes are displayed.
* Dev - Frontend Options - "Logged users only" option added (only to "Public notes").

= 2.2.0 - 22/12/2020 =
* Fix - Backend Options - Admin orders - Properly getting product ID now (fixes the issue with the variable products).
* Fix - Backend Options - Admin orders - Properly checking if product has notes now (fixes the issue when `private` notes were incorrectly checked for the `public` notes).
* Dev - Backend Options - Admin emails - Code refactoring (`$item['product_id']` instead of `$item->get_product_id()`).
* Dev - Backend Options - "WooCommerce PDF Invoices & Packing Slips" option added.
* Dev - Frontend Options - Product tab - "Tab content" option added (defaults to `%product_notes%`).
* Dev - Frontend Options - Product tab - "Notes glue" option added (defaults to `<br>`, was `PHP_EOL`).
* Dev - Frontend Options - Product tab - "Escape HTML" option added (defaults to `yes`).
* Dev - Frontend Options - Product tab - "Replace line breaks" option added (defaults to `yes`).
* Dev - Frontend Options - Product tab - Tab title per product - Better description in meta box.
* Dev - Frontend Options - Product meta - "Position" option added (defaults to `After product meta`).
* Dev - Admin notes edit - Restyled.
* Dev - JS files minified.
* Dev - Developers - `alg_wc_pn_get_product_notes` filter added.
* Dev - Developers - `alg_wc_pn_get_product_note_values` filter added.
* Dev - Developers - `alg_wc_pn_product_tab` filter added.
* WC tested up to: 4.8.
* Tested up to: 5.6.

= 2.1.0 - 08/08/2020 =
* Dev - Export - Bug fixed.
* Dev - Backend Options - "Quick edit" and "Bulk edit" options added (both default to `no`).
* Dev - Backend Options - "Export" and "Import" options added (both default to `no`).
* Dev - Admin settings - Typo fixed.
* Dev - Code refactoring.

= 2.0.0 - 08/08/2020 =
* Dev - "Multiple notes per product" functionality added.
* Dev - "Public notes" section added.
* Dev - Frontend - "Product meta" options added.
* Dev - Frontend - Product tab - "Tab title" (including "Tab title per product") and "Tab priority" options added.
* Dev - Backend - "Admin orders" option added.
* Dev - Shortcode renamed to `[alg_wc_product_notes]`.
* Dev - Function renamed to `alg_wc_pn_get_product_notes()`.
* Dev - "Enable plugin" option removed.
* Dev - Major code refactoring.
* Dev - Admin settings descriptions updated.
* Dev - Plugin renamed to "Product Notes for WooCommerce".
* Dev - Text domain changed to `product-notes-for-woocommerce`.
* WC tested up to: 4.3.
* Tested up to: 5.4.

= 1.3.1 - 09/03/2020 =
* Dev - Bulk and Quick edit added.
* Dev - Products column - Using filter param to get product ID now (i.e., instead of `get_the_ID()`).

= 1.3.0 - 23/02/2020 =
* Dev - "Admin search" options added.
* Dev - "Products column" option added.
* Dev - "Internal Product Notes" column added to the WooCommerce products exporter.

= 1.2.1 - 20/01/2020 =
* Dev - Admin emails - Setting `$plain_text` to `false` by default now (caused an issue with some themes).
* Dev - Admin emails - Code refactoring.
* WC tested up to: 3.9.

= 1.2.0 - 20/01/2020 =
* Dev - General Options - "Admin emails" option added.
* Dev - Code refactoring.
* WC tested up to: 3.8.
* Tested up to: 5.3.

= 1.1.3 - 25/10/2019 =
* Dev - `[alg_wc_internal_product_note]` shortcode added.
* Dev - `alg_wc_get_internal_product_note()` function added.
* WC tested up to: 3.7.

= 1.1.2 - 23/07/2019 =
* Fix - "Note added" time fixed for some notes (`addslashes()` added).
* Dev - "Delete all internal notes for all products" option added.

= 1.1.1 - 10/06/2019 =
* Dev - "Product note" option added to "WooCommerce products (CSV)" importer.
* Dev - Code refactoring.
* Tested up to: 5.2.

= 1.1.0 - 02/05/2019 =
* Fix - "Note added" time now updated only if note content was changed.
* Fix - Reset Settings - "Reset section settings" option fixed.
* Dev - "Note added" time now shown only if note content is not empty.
* Dev - Product tab - Changing double line-breaks in the text into HTML paragraphs (i.e., applying `wpautop()`).
* Dev - Style Options - "Textarea style" option added.
* Dev - Admin settings restyled and descriptions updated.
* Dev - "WC tested up to" updated.
* Dev - POT file added.

= 1.0.0 - 14/03/2019 =
* Initial Release.

== Upgrade Notice ==

= 3.3.0 =
Security: the shortcode now shows private notes to admins and shop managers only.

= 1.0.0 =
This is the first release of the plugin.
