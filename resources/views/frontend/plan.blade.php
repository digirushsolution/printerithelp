@extends('layouts.app')

@section('content')
    <section class="about_banner py_8"
        style=" background-image: url({{ asset('public/assets/images/banner_bg_about.jpg') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="blog_banner">
                        <h1>Plans</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="pricing-section py_8">
        <div class="container">
            <!-- One Time Fix -->
            <section class="plan-section">
                <div class="label-box">One Time Fix</div>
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

            <!-- 365 Days Plans -->
            <section class="plan-section">
                <div class="label-box">365 Days Plans</div>
                <div class="card-container">
                    @foreach ($packages->skip(4) as $package)


                        <div class="card">
                            @if ($package->package_type == 'recommended')
                                <span class="badge recommended">RECOMMENDED</span>
                            @elseif($package->package_type == 'limited')
                                <span class="badge limited">LIMITED TIME</span>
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

                            <div class="rating-review-box">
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

            </section>
        </div>
    </main>


    <section class="remote_support pt-3 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="border_line">

                        <img src="{{ asset('public/assets/images/icon_twenty_fourbyseven.png') }}" alt="John Davidson"
                            class="profile">
                        <h3>24/7 Remote Support Available</h3>
                        <p>Get help anytime with our 24/7 remote support. Solve your tech issues quickly without leaving
                            your home or
                            office.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section_issue py_8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('public/assets/images/technial-image.png') }}" alt="">
                </div>
                <div class="col-md-6">
                    <h3>Resolve Your Issues Anytime, Day or Night</h3>
                    <p>No matter the hour, if you’re facing a technical issue, our expert support team is just a call
                        away—ready to
                        assist you whenever you need help.
                    </p>
                    <a href="{{ route('contact') }}" class="common_btn">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
    @if ($combined->isNotEmpty())
        @foreach ($combined as $index => $item)
            @if ($item['type'] === 'order')
                @php $order = $item['data']; @endphp
                <div class="notify-box popupBox" id="popupBox-{{ $index }}" style="display: none;">
                    <!-- //new button of cross -->
                    <button class="justify-content-end border border-none">X</button>
                    <!-- //new button of cross ends -->
                    <div class="printer-decor top-right"></div>
                    <div class="printer-decor bottom-left"></div>
                    <div class="notify-text">
                        <div class="notify-img">
                            <img src="{{ asset('public/assets/images/icons8-happy.gif') }}" alt="">
                        </div>
                        <div class="rating_pricing">
                            <span class="name">🎉 {{ ucfirst($order->user->name) }} just subscribed!</span>

                            @if ($order->package->price)
                                <span class="plan mb-1">💰 ${{ $order->package->price }} Plan</span>
                            @endif

                            @if ($order->created_at)
                                <span class="plan mb-1">🕒 {{ $order->created_at->diffForHumans() }}</span>
                            @endif

                            @if ($order->package->package_name)
                                <span class="plan mb-1">📦 {{ $order->package->package_name }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif ($item['type'] === 'review')
                @php $review = $item['data']; @endphp
                <div class="notify-box popupBox" id="popupBox-{{ $index }}" style="display: none;">
                    <!-- //new button of cross -->
                    <button class="justify-content-end border border-none">X</button>
                    <!-- //new button of cross ends -->
                    <div class="printer-decor top-right"></div>
                    <div class="printer-decor bottom-left"></div>
                    <div class="notify-text">
                        <div class="notify-img">
                            <img src="{{ asset('public/assets/images/icons8-happy.gif') }}" alt="">
                        </div>
                        <div class="rating_pricing">
                            <span class="name">⭐ {{ ucfirst($review->user->name) }} rated {{ $review->rating }} stars!</span>

                            @if ($review->package->package_name)
                                <span class="plan mb-1">📦 {{ $review->package->package_name }}</span>
                            @endif

                            @if ($review->created_at)
                                <span class="plan mb-1">🕒 {{ $review->created_at->diffForHumans() }}</span>
                            @endif

                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @else
       <div class="notify-box popupBox" id="popupBox-0">
            <!-- //new button of cross -->
            <button class="justify-content-end border border-none">X</button>
            <!-- //new button of cross ends -->
            <div class="printer-decor top-right"></div>
            <div class="printer-decor bottom-left"></div>
         <div class="flex_notify_main">
               <div class="notify-img">
                <img src="{{ asset('public/assets/images/icons8-happy.gif') }}" alt="">
            </div>
            <div class="notify-text">
                <span class="name">We appreciate your subscription</span>
                <span class="plan mb-2">$99 Plan</span>
                <span class="plan">Richard has subscribed to the plan successfully!</span>
            </div>
         </div>
        </div>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection