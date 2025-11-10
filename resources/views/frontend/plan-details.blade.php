@extends('layouts.app')

@section('content')
    <section class="package_detail_page py_8">
        <div class="container">
            <div class="plan-box">
                <div class="plan-title">{{ $package_data->package_name ?? 'Package Name' }}</div>
                @php
                    $prices = is_array($package_data->price) ? $package_data->price : explode(',', $package_data->price);
                    $mainPrice = isset($prices[0]) ? number_format((float) $prices[0], 2) : '0.00';
                    $cutPrice = isset($prices[1]) ? number_format((float) $prices[1], 2) : null;
                @endphp

                <div class="plan-price">
                    ${{ $mainPrice }}
                    @if($cutPrice)
                        <span class="original-price" style="text-decoration: line-through; color: #999;">
                            ${{ $cutPrice }}
                        </span>
                    @endif
                </div>

                <div class="star-rating">
                    @php
                        $ratingData = $averageRating[$package_data->id] ?? null;
                        $avg = is_object($ratingData) ? $ratingData->avg_rating : $ratingData;
                        $rating = ceil((float) $avg);
                    @endphp

                    <div class="star-rating">
                        @for ($i = 0; $i < $rating; $i++)
                            <i class="fas fa-star text-warning"></i>
                        @endfor
                        @for ($i = $rating; $i < 5; $i++)
                            <i class="far fa-star text-warning"></i>
                        @endfor
                    </div>
                </div>
                <p>{!! $package_data->description !!}</p>

                <div class="add_to_cart mt-4">
                    <button class="common_btn" onclick="window.location.href='{{ route('cart', $package_data->id) }}'"><i
                            class="fa fa-shopping-cart" aria-hidden="true"></i> Add to Cart</button>
                </div>

                <!-- Bootstrap 5 Tabs -->
                <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc"
                            type="button" role="tab">Description</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button"
                            role="tab">Review</button>
                    </li>
                </ul>

                <div class="tab-content p-3 border border-top-0" id="myTabContent">
                    <div class="tab-pane fade show active" id="desc" role="tabpanel">
                        <p>{!! $package_data->description !!}</p>
                        <ul class="features">
                            @foreach (explode(',', $package_data->amenities) as $amenity)
                                <li>✓ {{ $amenity }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tab-pane fade" id="review" role="tabpanel">
                        <div class="write_review_btn mt-4">
                            @if (Auth::check())
                                <button class="common_btn " data-bs-toggle="modal" data-bs-target="#reviewModal"> Write a
                                    Review</button>
                            @else
                                <button class="common_btn " onclick="show_login_text()"> Write a Review</button>
                            @endif

                            <p class="mt-2" id="login_text" style="display:none;">To write a review, please <a
                                    href="{{ route('user.register') }}">register/login</a> first.</p>
                        </div>

                        <script>
                            function show_login_text() {
                                var textid = document.getElementById('login_text');
                                textid.style.display = "block";
                            }
                        </script>
                        @foreach ($rerviews as $review)
                            <div class="review-block mt-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-2 bg-primary text-white rounded-circle d-flex justify-content-center align-items-center"
                                        style="width: 35px; height: 35px;">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $review->user->name }}</div>

                                        @php
                                            $fullStars = floor($review->rating);
                                        @endphp

                                        <div class="text-muted" style="font-size: 12px;">
                                            @for ($i = 0; $i < $fullStars; $i++)
                                                <i class="fas fa-star text-warning"></i>
                                            @endfor
                                        </div>

                                    </div>
                                </div>
                                <div class="text-muted">
                                    {{ $review->comment }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="pricing-section  ">
        <div class="container">
            <h2 class="text-center title mb-4">Recent Packages</h2>

            <section class="plan-section">
                <div class="card-container">
                    @foreach ($packages->take(4) as $package)
                        <div class="card">
                            @if ($package->package_type == 'recommended')
                                <span class="badge recommended">RECOMMENDED</span>
                            @elseif($package->package_type == 'limited')
                                <span class="badge limited">LIMITED TIME OFFER</span>
                            @endif
                            <h3>{{ $package->package_name }}</h3>

                            @php
                                $priceArray = explode(',', $package->price);
                                $mainPrice = isset($priceArray[0]) ? number_format($priceArray[0], 2) : '0.00';
                                $cutPrice = isset($priceArray[1]) ? number_format($priceArray[1], 2) : null;
                            @endphp

                            <div class="price-box">
                                <span class="discounted-price">${{ $mainPrice }}</span>

                                @if ($cutPrice)
                                    <span class="original-price">${{ $cutPrice }}</span>
                                @endif
                            </div>


                            <p>{{ $package->short_description }}</p>
                            <a href="{{ url('plan-details', $package->id) }}" class="select-btn">Select Membership</a>
                            <div class="rating-review-box"></div>
                            @php
                                $ratingData = $averageRating[$package->id] ?? null;
                                $avg = $ratingData->avg_rating ?? 0;
                                $rating = ceil($avg);
                                $reviewCount = $ratingData->total_reviews ?? 0;
                                $displaySubscriberCount = ($subscriberCount ?? 0) > 0 ? $subscriberCount : rand(100, 200);
                            @endphp

                            <div class="rating-review-box">
                                <div class="stars">
                                    @for ($i = 0; $i < $rating; $i++)
                                        <i class="fas fa-star text-warning"></i>
                                    @endfor
                                    @for ($i = $rating; $i < 5; $i++)
                                        <i class="far fa-star text-warning"></i>
                                    @endfor
                                </div>

                                <div class="reviews">{{ $reviewCount }}+ Reviews</div>
                                <div class="reviewws">{{ $displaySubscriberCount }}+ already Subscribed</div>
                            </div>


                            <div class="features-toggle">
                                <div class="toggle-btn-wrapper">
                                    <button class="toggle-btn">Show More Features ▼</button>
                                </div>

                                <div class="feature-wrapper">
                                    <ul class="feature-list">
                                        @php
                                            $amenities = explode(',', $package->amenities);
                                        @endphp
                                        @foreach ($amenities as $amenity)
                                            <li>✓ {{ trim($amenity) }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>


        </div>
    </main>

    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal_dis">
            <div class="modal-content p-4">
                <div class="modal-header border-0">

                    <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <input type="hidden" id="user-id" data-user="{{ Auth::check() ? Auth::user()->id : 0 }}">
                    <input type="hidden" id="package-id" data-package="{{ $package_data->id }}">

                    <div id="starRating" class="star-rating mb-2">
                        <span class="star" data-value="1">&#9733;</span>
                        <span class="star" data-value="2">&#9733;</span>
                        <span class="star" data-value="3">&#9733;</span>
                        <span class="star" data-value="4">&#9733;</span>
                        <span class="star" data-value="5">&#9733;</span>
                    </div>

                    <div>Current Rating: <span class="rating-output" id="currentRating">0</span></div>
                    <textarea class="form-control mt-3" rows="4" id="review_data"
                        placeholder="Write your review..."></textarea>
                    <button class="common_btn btn-submit-review mt-3" onclick="submit_data()">Submit</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const stars = document.querySelectorAll('.star-rating .star');
        const ratingOutput = document.getElementById('currentRating');
        let selectedRating = 0;

        stars.forEach((star, idx) => {
            star.addEventListener('mouseenter', () => {
                highlightStars(idx + 1, 'hovered');
            });

            star.addEventListener('mouseleave', () => {
                highlightStars(selectedRating, 'selected');
            });

            star.addEventListener('click', () => {
                selectedRating = idx + 1;
                ratingOutput.textContent = selectedRating;
                highlightStars(selectedRating, 'selected');
            });
        });

        function highlightStars(count, className) {
            stars.forEach((star, i) => {
                star.classList.remove('hovered', 'selected');
                if (i < count) {
                    star.classList.add(className);
                }
            });
        }

        function submit_data() {
            let userId = document.getElementById("user-id").dataset.user;
            let packageId = document.getElementById("package-id").dataset.package;
            let selectedStars = document.querySelectorAll('#starRating .star.selected');
            let rating = selectedStars.length;
            let review = document.getElementById("review_data").value;

            if (userId == 0) {
                alert("You must be logged in to submit a review.");
                return;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('submit.review') }}', // Use named route or correct URL
                data: {
                    _token: '{{ csrf_token() }}',
                    user_id: userId,
                    package_id: packageId,
                    rating: rating,
                    review: review
                },
                success: function (response) {
                    alert('Review submitted successfully!');
                    $('#reviewModal').modal('hide');
                    location.reload(); // Optional: Refresh to show the review
                },
                error: function (xhr) {
                    alert('Something went wrong. Please try again.');
                    console.log(xhr.responseText);
                }
            });
        }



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