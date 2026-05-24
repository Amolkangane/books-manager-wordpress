<?php
/**
 * Books List Shortcode
 * Usage: [books_list]
 */

add_shortcode('books_list', 'bm_books_list_shortcode');

function bm_books_list_shortcode($atts) {

    // ── Access restriction ─────────────────────────────────
    if (!is_user_logged_in()) {
        return '
        <div class="bm-wrapper">
            <div class="bm-login-wall">
                <div class="bm-login-wall-icon">&#128274;</div>
                <h2>Members Only</h2>
                <p>You must be logged in to view this content.<br>Please log in or register to access the book collection.</p>
                <div class="bm-login-wall-actions">
                    <a href="' . esc_url(wp_login_url(get_permalink())) . '" class="bm-btn-primary">&#8594; Log In</a>
                    <a href="' . esc_url(wp_registration_url()) . '" class="bm-btn-secondary">Register</a>
                </div>
            </div>
        </div>';
    }

    // ── Pagination ─────────────────────────────────────────
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    // ── Build query args ───────────────────────────────────
    $args = array(
        'post_type'      => 'book',
        'posts_per_page' => 5,
        'paged'          => $paged,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    // Genre filter from URL
    if (!empty($_GET['genre'])) {
        $args['meta_query'] = array(
            array(
                'key'     => 'book_genre',
                'value'   => sanitize_text_field($_GET['genre']),
                'compare' => '=',
            )
        );
    }

    // Author search from URL
    if (!empty($_GET['bm_author'])) {
        $args['meta_query'][] = array(
            'key'     => 'book_author',
            'value'   => sanitize_text_field($_GET['bm_author']),
            'compare' => 'LIKE',
        );
    }

    $query = new WP_Query($args);

    // ── Genre cover & colour map ───────────────────────────
    $genre_cover = array(
        'Fiction'     => array('class' => 'bm-cover-fiction',    'icon' => '&#128214;'),
        'Non-Fiction' => array('class' => 'bm-cover-nonfiction', 'icon' => '&#127758;'),
        'Sci-Fi'      => array('class' => 'bm-cover-sci-fi',     'icon' => '&#128640;'),
        'Fantasy'     => array('class' => 'bm-cover-fantasy',    'icon' => '&#129497;'),
        'Mystery'     => array('class' => 'bm-cover-mystery',    'icon' => '&#128269;'),
        'Biography'   => array('class' => 'bm-cover-biography',  'icon' => '&#128100;'),
    );

    ob_start();
    ?>
    <div class="bm-wrapper">

        <!-- ── Page Header ──────────────────────────────── -->
        <div class="bm-page-header">
            <div class="bm-page-header-inner">
                <div class="bm-eyebrow">My Library</div>
                <h1>Book Collection</h1>
                <p>Curated reads, all in one place</p>
                <div>
                    <span class="bm-book-count-pill">
                        &#128218;
                        <?php
                        $total = wp_count_posts('book');
                        echo esc_html($total->publish);
                        ?> books
                    </span>
                </div>
            </div>
        </div>

        <div class="bm-container">
        <div class="bm-section">

            <!-- ── Filter Bar ───────────────────────────── -->
            <div class="bm-filters" id="bm-filters">
                <span class="bm-filters-label">Filter</span>

                <div class="bm-search-wrap">
                    <span class="bm-search-icon">&#128269;</span>
                    <input
                        type="text"
                        id="bm-search"
                        placeholder="Search by author or title&hellip;"
                        value="<?php echo esc_attr(isset($_GET['bm_author']) ? sanitize_text_field($_GET['bm_author']) : ''); ?>"
                        autocomplete="off"
                    />
                </div>

                <select id="bm-genre">
                    <option value="">All genres</option>
                    <?php
                    $genres = array('Fiction', 'Non-Fiction', 'Sci-Fi', 'Fantasy', 'Mystery', 'Biography');
                    $selected_genre = isset($_GET['genre']) ? sanitize_text_field($_GET['genre']) : '';
                    foreach ($genres as $genre) {
                        $sel = ($selected_genre === $genre) ? ' selected' : '';
                        echo '<option value="' . esc_attr($genre) . '"' . $sel . '>' . esc_html($genre) . '</option>';
                    }
                    ?>
                </select>

                <button class="bm-filter-btn" id="bm-filter-btn" type="button">
                    Filter &#8599;
                </button>

                <?php if (!empty($selected_genre) || !empty($_GET['bm_author'])) : ?>
                <button class="bm-clear-btn" id="bm-clear-btn" type="button">Clear</button>
                <?php endif; ?>
            </div>

            <!-- ── AJAX Loader bar ───────────────────────── -->
            <div class="bm-loader-bar" id="bm-loader"></div>

            <!-- ── Results bar ──────────────────────────── -->
            <div class="bm-results-bar">
                <span class="bm-results-count">
                    Showing <strong><?php echo esc_html($query->post_count); ?></strong>
                    of <strong><?php echo esc_html($query->found_posts); ?></strong> books
                </span>
                <span style="font-size:12px;color:#9C9085;">Newest first</span>
            </div>

            <!-- ── Books Container (AJAX target) ────────── -->
            <div id="bm-books-container">
            <?php if ($query->have_posts()) : ?>

                <div class="bm-grid">
                <?php while ($query->have_posts()) : $query->the_post();

                    $author   = get_field('book_author');
                    $genre    = get_field('book_genre');
                    $pub_date = get_field('book_published_date');

                    // Fallback if ACF fields not set
                    if (empty($author))   $author   = get_post_meta(get_the_ID(), 'book_author', true);
                    if (empty($genre))    $genre    = get_post_meta(get_the_ID(), 'book_genre', true);
                    if (empty($pub_date)) $pub_date = get_post_meta(get_the_ID(), 'book_published_date', true);

                    $cover_info = isset($genre_cover[$genre]) ? $genre_cover[$genre] : array('class' => 'bm-cover-default', 'icon' => '&#128218;');
                    $badge_class = 'bm-badge-' . sanitize_html_class($genre);
                ?>
                    <div class="bm-card">
                        <div class="bm-card-cover">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', array('loading' => 'lazy')); ?>
                            <?php else : ?>
                                <div class="bm-cover-placeholder <?php echo esc_attr($cover_info['class']); ?>">
                                    <div class="bm-card-badge-wrap">
                                        <span class="bm-badge <?php echo esc_attr($badge_class); ?>">
                                            <?php echo esc_html($genre); ?>
                                        </span>
                                    </div>
                                    <span class="bm-cover-icon"><?php echo $cover_info['icon']; ?></span>
                                    <span class="bm-cover-title"><?php the_title(); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="bm-card-body">
                            <div class="bm-card-genre">
                                <span class="bm-badge <?php echo esc_attr($badge_class); ?>">
                                    <?php echo esc_html($genre); ?>
                                </span>
                            </div>

                            <a class="bm-card-title" href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>

                            <?php if ($author) : ?>
                            <div class="bm-card-author"><?php echo esc_html($author); ?></div>
                            <?php endif; ?>

                            <?php if ($pub_date) : ?>
                            <div class="bm-card-date">
                                <svg viewBox="0 0 24 24" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <?php echo esc_html($pub_date); ?>
                            </div>
                            <?php endif; ?>

                            <a class="bm-read-link" href="<?php the_permalink(); ?>">
                                Read more &rarr;
                            </a>
                        </div>
                    </div>

                <?php endwhile; wp_reset_postdata(); ?>
                </div>

                <!-- ── Pagination ───────────────────────── -->
                <?php if ($query->max_num_pages > 1) : ?>
                <div class="bm-pagination">
                    <?php
                    echo paginate_links(array(
                        'base'      => get_pagenum_link(1) . '%_%',
                        'format'    => 'page/%#%/',
                        'current'   => $paged,
                        'total'     => $query->max_num_pages,
                        'prev_text' => '&larr;',
                        'next_text' => '&rarr;',
                        'type'      => 'plain',
                    ));
                    ?>
                </div>
                <?php endif; ?>

            <?php else : ?>
                <div class="bm-empty">
                    <span class="bm-empty-icon">&#128214;</span>
                    <h3>No books found</h3>
                    <p>Try adjusting your search or filter, or add some books from the dashboard.</p>
                </div>
            <?php endif; ?>
            </div>
            <!-- /#bm-books-container -->

        </div>
        </div>
        <!-- /.bm-container -->

    </div>
    <!-- /.bm-wrapper -->
    <?php
    return ob_get_clean();
}
