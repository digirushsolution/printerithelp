@extends('layouts.app')

@section('content')
    <section class="banner_hp_printing">
        <div class="container main-box">
            <div class="heading-box">Are You Facing – {{ $service->brand == 'hp' ? 'HP' :ucfirst($service->brand) }} Printer Driver Issue?</div>
            <div class="row">
                <!-- Step Form -->
               <div class="col-lg-7">
    <div class="step-indicator mb-4">
        <div id="step8" class="step active">1</div>
        <div class="line" id="line8"></div>
        <div id="step9" class="step">2</div>
        <div class="line"></div>
        <div id="step10" class="step">3</div>
    </div>

    <!-- Step 1: Select Series -->
    <div id="step-eight" class="question-box">
        <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;">Printer</span> Series</h5>
        <div class="row">
             @php
                                $chunks = $brandSeries->chunk(ceil(($brandSeries->count() ?: 1) / 2));
                            @endphp

                            <div class="col-md-6">
                                @if (isset($chunks[0]))
                                    @foreach ($chunks[0] as $series)
                                        <label class="radio-box">
                                            <input type="radio" name="series" value="{{ $series->series_name }}"
                                                class="form-check-input me-2">
                                            {{ $series->series_name }}
                                        </label>
                                    @endforeach
                                @endif
                            </div>

                            <div class="col-md-6">
                                @if (isset($chunks[1]))
                                    @foreach ($chunks[1] as $series)
                                        <label class="radio-box">
                                            <input type="radio" name="series" value="{{ $series->series_name }}"
                                                class="form-check-input me-2">
                                            {{ $series->series_name }}
                                        </label>
                                    @endforeach
                                @endif
                            </div>

                            @if ($brandSeries->isEmpty())
                                <p>No series available.</p>
                            @endif
        </div>
        <div class="text-center mt-4">
            <button class="common_btn" id="nextBtnservice">Next</button>
        </div>
    </div>

    <!-- Step 2: User Details -->
    <div id="step-nine" class="form-box d-none">

        <form id="series-form" action="{{ route('series.inquery.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="series" id="selected-series">

            <h5 class="text-center fw-bold mb-4">Enter Your Details</h5>

            <div class="mb-3">
                <input type="email" name="email" class="form-control inputEmail" placeholder="Enter your Email">
                <div class="invalid-feedback"></div>
            </div>
            <small class="text-danger" id="email-error"></small>

            <div class="otp-section d-none mb-3">
                <input type="text" class="form-control otp-input" placeholder="Enter OTP">
                <button type="button" class="btn btn-secondary mt-2 verify-otp-btn">Verify OTP</button>
                <div class="otp-status text-danger mt-2"></div>
            </div>

            <div class="sending-status mt-2"></div>

            <div class="input-group mb-3">
                <select class="form-select" name="code" style="max-width: 100px;">
                    @foreach ($codes as $code)
                        <option value="{{ $code->code }}">{{ $code->country . ' ' . $code->code }}</option>
                    @endforeach
                </select>
                <input type="text" class="form-control" name="phone" placeholder="Enter Your Phone no.">
            </div>

            <small class="text-danger" id="phone-error"></small>

            <div class="text-center">
                <button type="submit" class="common_btn" id="submitBtninqueryservice" disabled>Submit</button>
            </div>
        </form>


    </div>
</div>

                <!-- Virtual Assistance Box -->
                <div class="col-lg-5 d-flex align-items-center">
                    <div class="assist-box w-100">
                        <h5>Our Experts are available for</h5>
                        <h4>Virtual Assistance (24/7)</h4>
                        <img src="{{ asset('public/assets/images/calling.png') }}" alt="page-logo">
                        <div>
                            <a href="{{ route('virtual_chat') }}">
                                <button class="common_btn mt-3">Get in Touch</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contain_ban">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="img_banner_main">
                        <img src="{{ asset('public/assets/images/PRINTER_IT_HELP_10-07-25.jpg') }}" alt="mail-icon">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="single_service_detail py_8 pb-0">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-6 col-lg-8">
                    <div class="content_une_service">
                        {!! $service->description !!}

                    </div>

                    <div class="fleX_blogging">
                        <div class="common_btn text-center">
                            <a href="tel:8888752997" class="common_btn w-100">Call Now</a>
                        </div>
                        <div class="common_common_btn text-center">
                            <a href="javascript:void(0);" onclick="parent.LiveChatWidget.call('maximize')"
                                class="common_btn w-100">Live Chat</a>
                        </div>
                        <div class="btn_main_downloads">
                            <a href="javascript:void(0);" onclick="openIframeModal('{{ route('iframe_index') }}');"
                                class="common_btn">Download Drivers</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4">
                    <div class="right_sticky">
                        <div class="cricut-support-box">
                            <div class="consultation-btn">
                                <a class="btn-consultation">Services
                                    <span>&#9654;</span></a>
                            </div>
@php
    use Illuminate\Support\Str;

    $urlSegment = request()->segment(1); // e.g. 'expert-canon-printer-support-services'

    // List of known printer brands (add all you use)
    $brands = ['hp', 'canon', 'epson', 'brother', 'ricoh', 'samsung', 'lexmark'];

    // Find matching brand
    $matchedBrand = null;
    foreach ($brands as $b) {
        if (Str::contains($urlSegment, $b)) {
            $matchedBrand = $b;
            break;
        }
    }
@endphp

@if ($matchedBrand)
    <div class="support-list">
        <h3>Fix Your {{ ucfirst($matchedBrand) }} Printer Now</h3>
        <ul>
            @foreach ($allservice as $data)
                @if (Str::contains($data->slug, $matchedBrand))
                    <li><a href="{{ url('service', $data->slug) }}">{{ $data->service_name }}</a></li>
                @endif
            @endforeach
        </ul>
    </div>
@endif

                        </div>
                        <div class="form_service_single">
                            @include('frontend.forms.services_form', [
                                'service' => $service->service_name,
                                'page' => 'SERVICE',
                            ])
                        </div>
                        <section class="reviews">
                            <h2>Client Reviews</h2>
                            <div class="review-carousel">
                                <div class="review-card">
                                    <div class="review-header">
                                        <img src="{{ asset('public/assets/images/testimonial_1.jpg') }}" alt="Sarah M."
                                            class="profile">
                                        <div class="review-info">
                                            <h4>Sarah M., Chicago, IL</h4>
                                            <div class="stars">★★★★★</div>
                                        </div>
                                    </div>
                                    <p class="review-text">
                                        I had constant printer spooler problems with my HP printer, and All Printer Setup
                                        sorted it out instantly. Their support staff was extremely friendly and online late
                                        at night when I desperately needed assistance. <strong>I highly recommend All
                                            Printer Setup.</strong>
                                    </p>
                                </div>

                                <div class="review-card">
                                    <div class="review-header">
                                        <img src="{{ asset('public/assets/images/testimonial_2.jpg') }}" alt="Daniel R."
                                            class="profile">
                                        <div class="review-info">
                                            <h4>Daniel R., Dallas, TX</h4>
                                            <div class="stars">★★★★★</div>
                                        </div>
                                    </div>
                                    <p class="review-text">
                                        My Canon printer repeatedly disconnects from Wi-Fi. I rang All Printer Setup and
                                        received immediate assistance. They guided me through the repair step by step —
                                        top-notch printer connectivity service and fantastic service in general.
                                    </p>
                                </div>

                                <div class="review-card">
                                    <div class="review-header">
                                        <img src="{{ asset('public/assets/images/testimonial_3.jpg') }}" alt="Melissa T."
                                            class="profile">
                                        <div class="review-info">
                                            <h4>Melissa T., San Diego, CA</h4>
                                            <div class="stars">★★★★★</div>
                                        </div>
                                    </div>
                                    <p class="review-text">
                                        Our office Epson printer needed regular maintenance, and these guys made it
                                        hassle-free. Their printer maintenance service is smooth, fast, and affordable.
                                        We'll keep using All Printer Setup for all our printer support services.
                                    </p>
                                </div>
                                <!-- Add more reviews here -->
                            </div>
                        </section>

                    </div>

                </div>
            </div>
        </div>
        <div id="iframeModal"
            style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                        background-color: rgba(0, 0, 0, 0.7); z-index: 9999; justify-content: center; align-items: center;">
            <div
                style="position: relative; width: 90%; max-width: 400px; height: 80%; background: #fff; border-radius: 10px; overflow: hidden;">
                <button onclick="closeIframeModal()"
                    style="position: absolute; top: 10px; right: 10px; z-index: 10000; background: #ff5a5a; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">X</button>
                <iframe id="driversIframe" src=""
                    style="width: 95%; height: 98%; border: none;margin-top:5%;justify-content:center;"></iframe>
            </div>
        </div>
    </section>

    <section class="accordian_services py_8 pt-0">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questions </h2>
               
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/' . $service->banner_image) }}" alt="Banner">
                    </div>
                </div>
                
                <!-- //FAQ schema code coming from services table 10oct,25 -->
                 @if($schema)
                    <script type="application/ld+json">
                        {!! $schema !!}
                    </script>
                @endif
                

                <div class="col-md-6 mb-3">
                    <div class="accordian_main">
                        <div id="faqAccordion" class="accordion accordion-flush">
                            <div class="accordion" id="faqAccordion">
                                @foreach ($faq as $key => $faqs)
                                    @php
                                        $collapseId = 'flush-collapse' . $key;
                                    @endphp
                                    <div class="accordion-item bg-light">
                                        <h2 class="accordion-header" id="heading{{ $key }}">
                                            <button class="accordion-button collapsed text-black" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="false" aria-controls="{{ $collapseId }}">
                                                {{ $faqs->question }}
                                            </button>
                                        </h2>
                                        <div id="{{ $collapseId }}" class="accordion-collapse collapse"
                                            data-bs-parent="#faqAccordion">
                                            <div class="accordion-body text-black">
                                                {{ $faqs->answer }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function openIframeModal(url) {
            const modal = document.getElementById('iframeModal');
            const iframe = document.getElementById('driversIframe');
            iframe.src = url;
            modal.style.display = 'flex';
        }

        function closeIframeModal() {
            const modal = document.getElementById('iframeModal');
            const iframe = document.getElementById('driversIframe');
            iframe.src = '';
            modal.style.display = 'none';
        }
    </script>



@endsection
