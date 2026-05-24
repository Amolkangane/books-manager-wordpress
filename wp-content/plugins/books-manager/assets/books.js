/**
 * books.js — AJAX filter + UI interactions
 */
(function ($) {
    'use strict';

    // ── AJAX Filter ────────────────────────────────────────
    $('#bm-filter-btn').on('click', function () {
        bm_do_filter();
    });

    // Filter on Enter key in search field
    $('#bm-search').on('keypress', function (e) {
        if (e.which === 13) bm_do_filter();
    });

    // Clear button
    $(document).on('click', '#bm-clear-btn', function () {
        $('#bm-search').val('');
        $('#bm-genre').val('');
        bm_do_filter();
    });

    // Genre change auto-filter
    $('#bm-genre').on('change', function () {
        bm_do_filter();
    });

    function bm_do_filter(paged) {
        paged = paged || 1;

        var genre  = $('#bm-genre').val();
        var author = $('#bm-search').val();
        var loader = $('#bm-loader');
        var container = $('#bm-books-container');

        // Show loader
        loader.addClass('is-loading');
        container.css({ opacity: '0.5', 'pointer-events': 'none' });

        $.ajax({
            url:  bm_ajax.url,
            type: 'POST',
            data: {
                action: 'bm_filter_books',
                nonce:  bm_ajax.nonce,
                genre:  genre,
                author: author,
                paged:  paged,
            },
            success: function (res) {
                loader.removeClass('is-loading');
                container.css({ opacity: '1', 'pointer-events': 'auto' });

                if (res.success && res.data.html !== undefined) {
                    container.html(res.data.html);

                    // Update result count text
                    if (res.data.found !== undefined) {
                        $('.bm-results-count').html(
                            'Showing <strong>' + res.data.count + '</strong> of <strong>' + res.data.found + '</strong> books'
                        );
                    }

                    // Smooth scroll to top of grid
                    $('html, body').animate({
                        scrollTop: $('#bm-filters').offset().top - 40
                    }, 300);
                }
            },
            error: function () {
                loader.removeClass('is-loading');
                container.css({ opacity: '1', 'pointer-events': 'auto' });
            }
        });
    }

    // ── Pagination via AJAX ────────────────────────────────
    $(document).on('click', '.bm-pagination .page-numbers:not(.current):not(.dots)', function (e) {
        e.preventDefault();
        var href  = $(this).attr('href') || '';
        var match = href.match(/\/page\/(\d+)/);
        var paged = match ? parseInt(match[1]) : 1;
        if (href.indexOf('prev') !== -1 || $(this).text().trim() === '←') {
            var cur = parseInt($('.bm-pagination .current').text()) || 1;
            paged = Math.max(1, cur - 1);
        }
        if (href.indexOf('next') !== -1 || $(this).text().trim() === '→') {
            var cur2 = parseInt($('.bm-pagination .current').text()) || 1;
            paged = cur2 + 1;
        }
        bm_do_filter(paged);
    });

}(jQuery));
