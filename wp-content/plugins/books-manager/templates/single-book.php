<?php
// In books-manager.php, add this hook:
add_filter('single_template', 'bm_single_book_template');
function bm_single_book_template($template) {
    if (is_singular('book')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-book.php';
        if (file_exists($plugin_template)) return $plugin_template;
    }
    return $template;
}