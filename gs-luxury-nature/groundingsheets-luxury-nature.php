<?php
/**
 * Plugin Name: GroundingSheets Luxury Nature
 * Description: Nature-inspired homepage sections for GroundingSheets.ie with dynamic WooCommerce product listings.
 * Version: 1.0.0
 * Author: GroundingSheets Ireland
 * Text Domain: gs-luxury-nature
 */
if (!defined('ABSPATH')) { exit; }

define('GS_LUXURY_NATURE_VERSION', '1.0.0');

function gs_luxury_nature_enqueue_assets() {
    if (is_admin()) { return; }
    wp_enqueue_style(
        'gs-luxury-nature',
        plugins_url('assets/css/gs-luxury-nature.css', __FILE__),
        array(),
        GS_LUXURY_NATURE_VERSION
    );
}
add_action('wp_enqueue_scripts', 'gs_luxury_nature_enqueue_assets');

function gs_luxury_nature_home_shortcode($atts = array()) {
    $atts = shortcode_atts(array('category' => 'grounding-sheets', 'products' => 4), $atts, 'gs_luxury_home');
    $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
    ob_start(); ?>
    <main class="gsln-home">
      <section class="gsln-hero">
        <div class="gsln-hero__copy">
          <p class="gsln-eyebrow">GROUNDING SHEETS · DELIVERED ACROSS IRELAND</p>
          <h1>Sleep connected to the earth.</h1>
          <p class="gsln-hero__intro">Discover grounding sheets made with conductive silver fibre, designed to connect your sleep space with the earth.</p>
          <div class="gsln-actions">
            <a class="gsln-button gsln-button--primary" href="<?php echo esc_url($shop_url); ?>">Shop grounding sheets</a>
            <a class="gsln-button gsln-button--secondary" href="<?php echo esc_url(home_url('/how-it-works/')); ?>">How it works</a>
          </div>
          <ul class="gsln-trust"><li>Ireland-wide delivery</li><li>Secure checkout</li><li>Helpful customer support</li></ul>
        </div>
        <div class="gsln-hero__visual" role="img" aria-label="Illustration of a calm natural bedroom">
          <div class="gsln-sun"></div><div class="gsln-hill gsln-hill--back"></div><div class="gsln-hill gsln-hill--front"></div>
          <div class="gsln-room"><div class="gsln-plant"><i></i><i></i><i></i></div>
            <div class="gsln-bed"><div class="gsln-bed__head"></div><div class="gsln-bed__mattress"></div><div class="gsln-bed__duvet"></div><div class="gsln-bed__pillow"></div><div class="gsln-bed__leg gsln-bed__leg--left"></div><div class="gsln-bed__leg gsln-bed__leg--right"></div></div>
          </div><span class="gsln-visual-caption">A calmer, more natural sleep space</span>
        </div>
      </section>
      <section class="gsln-benefits" aria-label="Product highlights">
        <article><span class="gsln-benefit-icon">01</span><h2>Conductive silver fibre</h2><p>A fitted sheet woven with conductive fibres.</p></article>
        <article><span class="gsln-benefit-icon">02</span><h2>Simple connection</h2><p>A connection lead links the sheet to a properly earthed socket point.</p></article>
        <article><span class="gsln-benefit-icon">03</span><h2>Made for everyday use</h2><p>A simple addition to your existing bedtime routine.</p></article>
      </section>
      <?php if (class_exists('WooCommerce')) : ?>
      <section class="gsln-products">
        <div class="gsln-section-heading"><div><p class="gsln-eyebrow">THE COLLECTION</p><h2>Find your grounding sheet</h2></div><a href="<?php echo esc_url($shop_url); ?>">View all products →</a></div>
        <?php
        $category = sanitize_title($atts['category']);
        $limit = max(1, min(12, absint($atts['products'])));
        echo do_shortcode('[products limit="' . esc_attr($limit) . '" columns="4" category="' . esc_attr($category) . '" orderby="menu_order" order="ASC"]');
        ?>
      </section>
      <?php endif; ?>
    </main>
    <?php return ob_get_clean();
}
add_shortcode('gs_luxury_home', 'gs_luxury_nature_home_shortcode');
