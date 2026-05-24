<?php
add_action('wp_ajax_bm_filter_books', 'bm_filter_books_handler');
add_action('wp_ajax_nopriv_bm_filter_books', 'bm_filter_books_handler');

function bm_filter_books_handler() {
    check_ajax_referer('bm_filter_nonce', 'nonce');

    $genre  = isset($_POST['genre'])  ? sanitize_text_field($_POST['genre'])  : '';
    $author = isset($_POST['author']) ? sanitize_text_field($_POST['author']) : '';
    $paged  = isset($_POST['paged'])  ? absint($_POST['paged'])               : 1;

    $args = ['post_type' => 'book', 'posts_per_page' => 5, 'paged' => $paged];

    if ($genre) {
        $args['meta_query'][] = ['key' => 'book_genre', 'value' => $genre, 'compare' => '='];
    }
    if ($author) {
        $args['meta_query'][] = ['key' => 'book_author', 'value' => $author, 'compare' => 'LIKE'];
    }

    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            $a = get_field('book_author');
            $g = get_field('book_genre');
    ?>
        <div class="bm-card">
            <div class="bm-cover"></div>
            <span class="bm-badge"><?php echo esc_html($g); ?></span>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p class="bm-author"><?php echo esc_html($a); ?></p>
        </div>
    <?php endwhile;
    endif; wp_reset_postdata();
    wp_send_json_success(['html' => ob_get_clean()]);
}