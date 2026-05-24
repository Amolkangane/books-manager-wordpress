<?php
/**
 * books-ajax.php - AJAX handler for book filtering
 */

add_action('wp_ajax_bm_filter_books',        'bm_filter_books_handler');
add_action('wp_ajax_nopriv_bm_filter_books', 'bm_filter_books_handler');

function bm_filter_books_handler() {

    // Verify nonce
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'bm_filter_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed.' ) );
    }

    $genre  = isset( $_POST['genre'] )  ? sanitize_text_field( $_POST['genre'] )  : '';
    $author = isset( $_POST['author'] ) ? sanitize_text_field( $_POST['author'] ) : '';
    $paged  = isset( $_POST['paged'] )  ? absint( $_POST['paged'] )               : 1;

    $args = array(
        'post_type'      => 'book',
        'posts_per_page' => 5,
        'paged'          => $paged,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $meta_query = array();

    if ( ! empty( $genre ) ) {
        $meta_query[] = array(
            'key'     => 'book_genre',
            'value'   => $genre,
            'compare' => '=',
        );
    }

    if ( ! empty( $author ) ) {
        $meta_query[] = array(
            'key'     => 'book_author',
            'value'   => $author,
            'compare' => 'LIKE',
        );
    }

    if ( ! empty( $meta_query ) ) {
        $args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $meta_query );
    }

    $query = new WP_Query( $args );

    $genre_cover = array(
        'Fiction'     => array( 'class' => 'bm-cover-fiction',    'icon' => '&#128214;' ),
        'Non-Fiction' => array( 'class' => 'bm-cover-nonfiction', 'icon' => '&#127758;' ),
        'Sci-Fi'      => array( 'class' => 'bm-cover-sci-fi',     'icon' => '&#128640;' ),
        'Fantasy'     => array( 'class' => 'bm-cover-fantasy',    'icon' => '&#129497;' ),
        'Mystery'     => array( 'class' => 'bm-cover-mystery',    'icon' => '&#128269;' ),
        'Biography'   => array( 'class' => 'bm-cover-biography',  'icon' => '&#128100;' ),
    );

    ob_start();

    if ( $query->have_posts() ) {

        echo '<div class="bm-grid">';

        while ( $query->have_posts() ) {
            $query->the_post();

            $author_val = get_field( 'book_author' );
            $genre_val  = get_field( 'book_genre' );
            $pub_date   = get_field( 'book_published_date' );

            if ( empty( $author_val ) ) {
                $author_val = get_post_meta( get_the_ID(), 'book_author', true );
            }
            if ( empty( $genre_val ) ) {
                $genre_val = get_post_meta( get_the_ID(), 'book_genre', true );
            }
            if ( empty( $pub_date ) ) {
                $pub_date = get_post_meta( get_the_ID(), 'book_published_date', true );
            }

            $cover_info  = isset( $genre_cover[ $genre_val ] )
                ? $genre_cover[ $genre_val ]
                : array( 'class' => 'bm-cover-default', 'icon' => '&#128218;' );

            $badge_class = 'bm-badge-' . sanitize_html_class( $genre_val );

            $cover_html = '';
            if ( has_post_thumbnail() ) {
                $cover_html = get_the_post_thumbnail( get_the_ID(), 'medium', array( 'loading' => 'lazy' ) );
            } else {
                $cover_html  = '<div class="bm-cover-placeholder ' . esc_attr( $cover_info['class'] ) . '">';
                $cover_html .= '<div class="bm-card-badge-wrap">';
                $cover_html .= '<span class="bm-badge ' . esc_attr( $badge_class ) . '">' . esc_html( $genre_val ) . '</span>';
                $cover_html .= '</div>';
                $cover_html .= '<span class="bm-cover-icon">' . $cover_info['icon'] . '</span>';
                $cover_html .= '<span class="bm-cover-title">' . get_the_title() . '</span>';
                $cover_html .= '</div>';
            }

            $author_html = '';
            if ( ! empty( $author_val ) ) {
                $author_html = '<div class="bm-card-author">' . esc_html( $author_val ) . '</div>';
            }

            $date_html = '';
            if ( ! empty( $pub_date ) ) {
                $date_html  = '<div class="bm-card-date">';
                $date_html .= '<svg viewBox="0 0 24 24" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';
                $date_html .= esc_html( $pub_date );
                $date_html .= '</div>';
            }

            echo '<div class="bm-card">';
            echo '<div class="bm-card-cover">' . $cover_html . '</div>';
            echo '<div class="bm-card-body">';
            echo '<div class="bm-card-genre"><span class="bm-badge ' . esc_attr( $badge_class ) . '">' . esc_html( $genre_val ) . '</span></div>';
            echo '<a class="bm-card-title" href="' . get_permalink() . '">' . get_the_title() . '</a>';
            echo $author_html;
            echo $date_html;
            echo '<a class="bm-read-link" href="' . get_permalink() . '">Read more &rarr;</a>';
            echo '</div>';
            echo '</div>';
        }

        echo '</div>'; // .bm-grid

        // Pagination
        if ( $query->max_num_pages > 1 ) {
            echo '<div class="bm-pagination">';
            echo paginate_links( array(
                'base'      => '#%_%',
                'format'    => '?paged=%#%',
                'current'   => $paged,
                'total'     => $query->max_num_pages,
                'prev_text' => '&larr;',
                'next_text' => '&rarr;',
                'type'      => 'plain',
            ) );
            echo '</div>';
        }

    } else {

        echo '<div class="bm-empty">';
        echo '<span class="bm-empty-icon">&#128218;</span>';
        echo '<h3>No books found</h3>';
        echo '<p>Try adjusting your search or filter criteria.</p>';
        echo '</div>';

    }

    wp_reset_postdata();

    $html = ob_get_clean();

    wp_send_json_success( array(
        'html'  => $html,
        'found' => $query->found_posts,
        'count' => $query->post_count,
    ) );
}