jQuery(function($) {
    $('#bm-filter-btn').on('click', function() {
        const genre  = $('#bm-genre').val();
        const author = $('#bm-search').val();

        $.ajax({
            url: bm_ajax.url,
            type: 'POST',
            data: {
                action: 'bm_filter_books',
                nonce:  bm_ajax.nonce,
                genre:  genre,
                author: author,
                paged:  1
            },
            beforeSend: function() { $('#bm-books-container').css('opacity', '0.5'); },
            success: function(res) {
                if (res.success) {
                    $('#bm-books-container').html(res.data.html).css('opacity', '1');
                }
            }
        });
    });
});