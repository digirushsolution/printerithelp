
$(document).ready(function () {
    // Avoid multiple bindings
    $(document).off('submit', '#contactForm').on('submit', '#contactForm', function (e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr('action');
        let formData = new FormData(this);
        let submitBtn = form.find('button[type="submit"]');

        // Clear previous errors
        form.find('.text-danger').remove();
        submitBtn.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function (response) {
                alert('✅ Enquiry Sent Successfully!');
                form[0].reset();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        let input = form.find('[name="' + key + '"]');
                        if (input.length) {
                            input.after('<small class="text-danger">' + value[0] + '</small>');
                        }
                    });
                } else {
                    alert('❌ Something went wrong. Please try again.');
                }
            },
            complete: function () {
                submitBtn.prop('disabled', false).text('Enquire Now');
            }
        });
    });
});

