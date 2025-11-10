@extends('layouts.app')

@section('content')
    <section class="cart_section">
        <div class="container py-5">
            <h2 class="fw-bold mb-4">Cart</h2>
            <div class="row g-4">

                <!-- Left Column -->
                <div class="col-lg-7">
                    <div class="card p-4 card-shadow">
                        <h5 class="fw-bold mb-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png" alt="icon" width="24"
                                class="me-2">
                            {{ $package_data->package_name }}
                        </h5>
                        <ul class="list-unstyled">
                            @foreach (explode(",", $package_data->amenities) as $amenity)
                                <li class="mb-2"><i class="bi bi-check2-circle check-icon me-2"></i> ✓ {{ $amenity }}</li>
                            @endforeach
                        </ul>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold fs-5">${{ $package_data->price }}</span>
                            <button class="btn chat-btn btn-primary" onclick="parent.LiveChatWidget.call('maximize')">Start
                                Chat</button>
                        </div>
                    </div>
                    <p class="mt-4 fs-5">What else can we help with?</p>
                </div>

                <!-- Right Column -->
                <div class="col-lg-5">
                    <div class="card p-4 card-shadow">
                        <h6 class="fw-bold mb-3">Order Summary</h6>

                        <div class="alert alert-success py-2 d-flex justify-content-between align-items-center">
                            <span class="small">Plan added to cart.</span>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>

                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $package_data->package_name }}</strong>
                                <strong>${{ $package_data->price }}</strong>
                            </div>
                            <p class="text-muted small mb-2">{{ $package_data->short_description }}
                            </p>
                        </div>

                        <ul class="list-unstyled mb-3">
                            <li class="d-flex justify-content-between"><span>Item(s)</span><span>1</span></li>
                            <li class="d-flex justify-content-between"><span>Sub
                                    Total</span><span>${{ $package_data->price }}</span></li>
                        </ul>

                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-3">
                            <span>Total</span><span>${{ $package_data->price }}</span>
                        </div>
                        <div class="checkout_btn">
                            @if (Auth::check())
                                <a href="{{ route('checkout', $package_data->id) }}"><button
                                        class="btn btn-primary w-100">Checkout</button></a>
                            @else
                                <a href="{{ route('user.login') }}"><button
                                        class="btn btn-primary w-100">Checkout</button></a>
                            @endif

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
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
</script>


@endsection
