<?php
/**
 * Plugin Name: Books Manager
 * Description: Custom post type for Books with access restriction
 * Version: 1.0
 */

// Register CPT
add_action('init', 'bm_register_books_cpt');
function bm_register_books_cpt() {
    register_post_type('book', [
        'labels'      => ['name' => 'Books', 'singular_name' => 'Book'],
        'public'      => true,
        'has_archive' => true,
        'supports'    => ['title', 'editor', 'thumbnail'],
        'menu_icon'   => 'dashicons-book-alt',
        'rewrite'     => ['slug' => 'books'],
    ]);
}

// Access restriction
add_action('template_redirect', 'bm_restrict_books_access');
function bm_restrict_books_access() {
    if ((is_singular('book') || is_post_type_archive('book')) 
        && !is_user_logged_in()) {
        // Option A: redirect to login
        wp_redirect(wp_login_url(get_permalink()));
        exit;
        // Option B (message instead): include a template with the message
    }
}

// Enqueue assets
add_action('wp_enqueue_scripts', 'bm_enqueue_assets');
function bm_enqueue_assets() {
    wp_enqueue_style('bm-style', plugin_dir_url(__FILE__) . 'assets/books-style.css');
    wp_enqueue_script('bm-js', plugin_dir_url(__FILE__) . 'assets/books.js', ['jquery'], null, true);
    wp_localize_script('bm-js', 'bm_ajax', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('bm_filter_nonce'),
    ]);
}

require_once plugin_dir_path(__FILE__) . 'books-shortcode.php';
require_once plugin_dir_path(__FILE__) . 'books-ajax.php';