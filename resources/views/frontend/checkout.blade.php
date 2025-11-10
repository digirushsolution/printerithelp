@extends('layouts.app')

@section('content')
    <section class="checkout_page py_8">
        <div class="container">
            <div class="row">
                <!-- Billing Details -->
                <div class="col-md-7 mb-4">
                    <h4 class="mb-3">Billing details</h4>

                    <form action="{{ route('save.order') }}" method="POST">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" class="form-control" id="name"
                                    value="{{ Auth::user()->name ?? '' }}" placeholder="Name" readonly />
                            </div>
                            <div class="col">
                                <input type="email" class="form-control" id="email"
                                    value="{{ Auth::user()->email ?? '' }}" placeholder="Email" readonly />
                            </div>
                        </div>


                        <div class="mb-3">
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address"
                                name="address" value="{{ old('address') }}" placeholder="House number and street name" />
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" class="form-control @error('country') is-invalid @enderror"
                                    id="country" name="country" value="{{ old('country') }}"
                                    placeholder="Enter Country" />
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col">
                                <input type="text" class="form-control @error('state') is-invalid @enderror"
                                    id="state" name="state" value="{{ old('state') }}" placeholder="Enter State" />
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col">
                                <input type="text" class="form-control @error('city') is-invalid @enderror"
                                    id="city" name="city" value="{{ old('city') }}" placeholder="Enter City" />
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip"
                                name="zip" value="{{ old('zip') }}" placeholder="Postcode / ZIP" />
                            @error('zip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <textarea class="form-control @error('notes') is-invalid @enderror" name="notes" id="notes" rows="4"
                                placeholder="Notes about your order, e.g. special notes for delivery.">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                </div>

                <!-- Your Order -->
                <div class="col-md-5">
                    <div class="p-4 border">
                        <h5 class="mb-3">Your Order</h5>
                        <table class="table mb-3">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $package->package_name }}</td>
                                    <td class="text-end">&#8377; {{ $package->price }}</td>
                                </tr>

                                <tr>
                                    <th>Total</th>
                                    <td class="text-end fw-bold">&#8377; {{ $package->price }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <button class="common_btn -100" type="submit">PLACE ORDER</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function save_order() {
            var name = document.getElementById('name').value;
            var email = document.getElementById('email').value;
            var phone = document.getElementById('phone').value;
            var house_number = document.getElementById('house_number').value;
            var country = document.getElementById('country').value;
            var state = document.getElementById('state').value;
            var city = document.getElementById('city').value;
            var zip = document.getElementById('zip').value;
            var notes = document.getElementById('notes').value;
            var package = {{ $package->id }};
            console.log(name, email, phone, house_number, country, state, city, zip, notes);
            $.ajax({
                type: 'POST',
                url: '/save-order',
                data: {
                    _token: '{{ csrf_token() }}',
                    name: name,
                    email: email,
                    phone: phone,
                    house_number: house_number,
                    country: country,
                    state: state,
                    package: package
                },
                success: function(response) {
                    alert('order saved successfully');
                },
                error: function(xhr) {
                    alert('something went wrong!');
                    console.log(xhr.responseText);
                }

            });

        }


        $(document).ready(function() {
            // Avoid multiple bindings
            $(document).off('submit', '#contactForm').on('submit', '#contactForm', function(e) {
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
                    success: function(response) {
                        alert('✅ Enquiry Sent Successfully!');
                        form[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                let input = form.find('[name="' + key + '"]');
                                if (input.length) {
                                    input.after('<small class="text-danger">' + value[
                                        0] + '</small>');
                                }
                            });
                        } else {
                            alert('❌ Something went wrong. Please try again.');
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text('Enquire Now');
                    }
                });
            });
        });
    </script>
@endsection
