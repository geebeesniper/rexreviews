<?php
/*
Plugin Name: Rexreviews
Description: Elementor widgets for WooCommerce product reviews & ratings, with variation support.
Version: 1.3.0
Author: PeterGPT
Author URI: https://www.menslaveai.com/
*/

if (!defined('ABSPATH')) exit;

final class Rexreviews {

    public static function init() {
        add_action('elementor/widgets/register', [__CLASS__, 'register_widgets']);
        // REMOVED: Structured data output (Google SEO feeding)
        // add_action('wp_head', [__CLASS__, 'output_structured_data']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [__CLASS__, 'settings_link']);
        add_action('admin_menu', [__CLASS__, 'add_settings_page']);
        add_filter('comments_clauses', [__CLASS__, 'filter_reviews_for_variation'], 10, 2);
        add_action('woocommerce_product_review_comment_form_args', [__CLASS__, 'variation_hidden_field']);
    }

    public static function register_widgets($widgets_manager) {
        require_once __DIR__ . '/widgets/class-rexreviews-rating-widget.php';
        require_once __DIR__ . '/widgets/class-rexreviews-listonly-widget.php';
        require_once __DIR__ . '/widgets/class-rexreviews-writeonly-widget.php';
        $widgets_manager->register(new \Rexreviews_Rating_Widget());
        $widgets_manager->register(new \Rexreviews_Review_List_Widget());
        $widgets_manager->register(new \Rexreviews_Write_Review_Widget());
    }

    // REMOVED: output_structured_data() method and all schema logic

    public static function settings_link($links) {
        $settings_url = admin_url('admin.php?page=rexreviews_settings');
        $links[] = '<a href="' . esc_url($settings_url) . '">Settings</a>';
        return $links;
    }

    public static function add_settings_page() {
        add_menu_page(
            'Rexreviews Settings',
            'Rexreviews',
            'manage_options',
            'rexreviews_settings',
            [__CLASS__, 'settings_page_html'],
            'dashicons-star-filled'
        );
    }

    public static function settings_page_html() {
        ?>
        <div class="wrap">
            <h1>Rexreviews Plugin Settings</h1>
            <p>There are no settings available yet. The plugin auto-respects all WooCommerce review settings. For feature requests visit <a href="https://www.menslaveai.com/" target="_blank">menslaveai.com</a>.</p>
            <ul>
                <li>To show product ratings, reviews, or review form, use Elementor’s “Rexreviews” widgets in your product templates.</li>
            </ul>
        </div>
        <?php
    }

    public static function filter_reviews_for_variation($clauses, $query) {
        if (!is_admin() && is_product() && get_query_var('variation_id')) {
            global $wpdb;
            $variation_id = intval(get_query_var('variation_id'));
            $clauses['where'] .= $wpdb->prepare(" AND comment_post_ID = %d", $variation_id);
        }
        return $clauses;
    }

    public static function variation_hidden_field($args) {
        if (isset($_GET['variation_id']) && is_product()) {
            $args['fields']['variation_id'] = '<input type="hidden" name="variation_id" value="' . esc_attr($_GET['variation_id']) . '" />';
        }
        return $args;
    }

    public static function reviews_enabled($product) {
        $global = get_option('woocommerce_enable_reviews', 'yes') === 'yes';
        if (!$global) return false;
        if ($product && !$product->get_reviews_allowed()) return false;
        return true;
    }

    public static function ratings_required() {
        return get_option('woocommerce_review_rating_required', 'yes') === 'yes';
    }

    public static function only_verified_owners() {
        return get_option('woocommerce_review_rating_verification_label', 'yes') === 'yes';
    }
}
add_action('plugins_loaded', ['Rexreviews', 'init']);

// REMOVED: Backend star rating field for product reviews (meta box and save logic)
