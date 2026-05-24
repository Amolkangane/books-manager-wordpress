<?php
add_shortcode('books_list', 'bm_books_list_shortcode');
function bm_books_list_shortcode($atts) {
    if (!is_user_logged_in()) {
        return '<div class="bm-login-wall">
            <p>You must be logged in to view this content. 
            <a href="' . wp_login_url(get_permalink()) . '">Log in</a> or 
            <a href="' . wp_registration_url() . '">Register</a>.</p>
        </div>';
    }

    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
    $args  = [
        'post_type'      => 'book',
        'posts_per_page' => 5,
        'paged'          => $paged,
        'post_status'    => 'publish',
    ];

    // Genre filter (from URL param or AJAX)
    if (!empty($_GET['genre'])) {
        $args['meta_query'] = [[
            'key'     => 'book_genre',
            'value'   => sanitize_text_field($_GET['genre']),
            'compare' => '=',
        ]];
    }

    $query = new WP_Query($args);
    ob_start();
    ?>
    <div class="bm-filters" id="bm-filters">
        <input type="text" id="bm-search" placeholder="Search by author..." />
        <select id="bm-genre">
            <option value="">All Genres</option>
            <option value="Fiction">Fiction</option>
            <option value="Non-Fiction">Non-Fiction</option>
            <option value="Sci-Fi">Sci-Fi</option>
            <option value="Fantasy">Fantasy</option>
            <option value="Mystery">Mystery</option>
            <option value="Biography">Biography</option>
        </select>
        <button id="bm-filter-btn">Filter ↗</button>
    </div>

    <div id="bm-books-container">
    <?php if ($query->have_posts()) : ?>
        <div class="bm-grid">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
            <?php
            $author = get_field('book_author');   // ACF field
            $genre  = get_field('book_genre');    // ACF field
            ?>
            <div class="bm-card">
                <div class="bm-cover"></div>
                <span class="bm-badge bm-badge-<?php echo sanitize_html_class(strtolower($genre)); ?>"><?php echo esc_html($genre); ?></span>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="bm-author"><?php echo esc_html($author); ?></p>
            </div>
        <?php endwhile; ?>
        </div>

        <div class="bm-pagination">
            <?php echo paginate_links(['total' => $query->max_num_pages, 'current' => $paged]); ?>
        </div>
    <?php else : ?>
        <p>No books found.</p>
    <?php endif; wp_reset_postdata(); ?>
    </div>
    <?php
    return ob_get_clean();
}