# GroundingSheets Luxury Nature

A lightweight WordPress plugin that adds a bright, nature-inspired homepage section to GroundingSheets.ie.

## Features
- Shortcode: `[gs_luxury_home]`
- Responsive layout and light botanical colour palette
- Dynamic WooCommerce product listing (when WooCommerce is active)
- Does not replace or modify products, orders, checkout, or existing pages

## Installation
1. Upload the `gs-luxury-nature` directory to `wp-content/plugins/`, or install the packaged ZIP from **Plugins → Add New → Upload Plugin**.
2. Activate **GroundingSheets Luxury Nature**.
3. Add `[gs_luxury_home]` to a WordPress page.
4. Review the page before setting it as the site's homepage.

Optional shortcode attributes:
- `category` (default: `grounding-sheets`)
- `products` (default: `4`, maximum: `12`)

Example: `[gs_luxury_home category="earthing" products="4"]`

## Compatibility
WordPress 6.x and WooCommerce. The shortcode still renders the hero and benefits when WooCommerce is not active.

## Development
The plugin uses standard WordPress hooks and enqueues its own stylesheet only on the public-facing site.
