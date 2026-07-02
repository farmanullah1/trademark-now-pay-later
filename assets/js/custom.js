$(document).ready(function () {
    // Initialize jQuery Validation for any forms that exist on loaded pages
    if ($('form').length > 0) {
        $('form').validate({
            errorClass: 'form-error',
            validClass: 'form-valid',
            highlight: function (element) {
                $(element).addClass('input-error');
            },
            unhighlight: function (element) {
                $(element).removeClass('input-error');
            }
        });
    }

    // Interactive class counters (for Pricing/Apply logic)
    $('#class-increase').on('click', function () {
        let span = $(this).siblings('span');
        let current = parseInt(span.text());
        span.text(current + 1);
        $('#class-decrease').prop('disabled', false);
    });

    $('#class-decrease').on('click', function () {
        let span = $(this).siblings('span');
        let current = parseInt(span.text());
        if (current > 1) {
            span.text(current - 1);
        }
        if (current - 1 === 1) {
            $(this).prop('disabled', true);
        }
    });
});