jQuery(function ($) {

    $('#rd-form').on('submit', function (e) {
        e.preventDefault();

        $.post(RD.ajax, {
            action: 'rd_submit',
            _ajax_nonce: RD.nonce,
            ...Object.fromEntries(new FormData(this))
        }).done(function () {
            Swal.fire({
                icon: 'success',
                title: RD.i18n.success,
                text: 'Donation submitted successfully'
            });
        }).fail(function () {
            Swal.fire({
                icon: 'error',
                title: RD.i18n.error
            });
        });

    });

});
