@extends('layouts.app')

@section('content')
    <section class="printer_help_itbannner">
        <div class="slick-slider-banner">
            <div class="element element-1">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-6 col-sm-12">
                            <div class="under_banner_content">
                                <span>Printer IT Help</span>
                                <h1>Expert Printer Setup and Support Services in the USA</h1>
                                <p>Printer IT Help offers reliable printer setup and support services for Epson, HP, Canon,
                                    and Brother printer setup and support services. We ensure smooth working performance for
                                    home and business users, from installation to troubleshooting.
                                </p>
                                <div class="flex_banner_images">
                                    <img src="{{ asset('public/assets/images/printer_google_1.png') }}"
                                        alt="install_epson_printer" class="support_icon">
                                    <img src="{{ asset('public/assets/images/google_logo_8.webp') }}"
                                        alt="hp_printer_phone_support" class="support_icon">
                                    <img src="{{ asset('public/assets/images/google_logo_9.png') }}"
                                        alt="install_canon_printer" class="support_icon">
                                    <img src="{{ asset('public/assets/images/printer_google_4.png') }}"
                                        alt="epson_printer_support" class="support_icon">
                                </div>
                                <div class="d-flex justify-content-lg-start justify-content-center gap-2">
                                    <a class="book_btn common_btn text-white" data-bs-toggle="modal"
                                        href="#exampleModalToggle">Book Appointment</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-6 col-sm-12">
                            @include('frontend.forms.services_form', [
                                'service' => 'canon_service',
                                'page' => 'CANON',
                            ])
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="printer-brands py_8 pb-0">
        <div class="container">
            <div class="printer_brands_heaidng">
                <h2>Choose Your Printer Brand</h2>
                <p>Find Your Perfect Printing Partner: Explore Top Printer Brands!</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-3 mb-3">
                <a href="{{ route('hp-printer') }}">  
                      <div class="brand-card">
                        <img src="{{ asset('public/assets/images/hp_logo.png') }}" alt="">
                    </div></a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('expert-canon-printer-support-services') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/canon_logo.png') }}" alt="">
                    </div></a>
                </div>
                <div class="col-md-3 mb-3">
                  <a href="{{ route('epson-printer') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/epson_logo.png') }}" alt="">
                    </div></a>  
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('brother-printer-support') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/brother_logo.png') }}" alt="">
                    </div></a>  
                </div>
                <div class="col-md-3 mb-3">
                   <a href="{{ route('samsung-printer') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/samsung_logo.png') }}" alt="">
                    </div></a>  
                </div>
                <div class="col-md-3 mb-3">
                   <a href="{{ route('lexmark-printer') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/lexmark.png') }}" alt="">
                    </div></a>  
                </div>
                <div class="col-md-3 mb-3">
                   <a href="{{ route('printer-installation-troubleshooting-service') }}"><div class="brand-card">
                        <img src="{{ asset('public/assets/images/troubleshooting.png') }}" alt="">
                    </div></a>  
                </div>
            </div>
        </div>
    </section>

    <section class="select_issue_brands py_8 pb-0">
        <div class="container">
            <div id="issuesSection" class="section active">
                <h2>Please Select Your Printer Issue</h2>
            <div class="row justify-content-center">
                      <div class="grid issues">
        
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-driver-icon.png') }}" alt=""> Printer
                        Driver
                    </div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-offline-icon.png') }}" alt=""> Printer
                        Offline
                    </div>
                   
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-not-connecting-to-wifi-icon.png') }}"
                            alt="">
                        Printer wifi setup</div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-setup-issue-icon.png') }}" alt="">Printer
                        Setup
                        Issue</div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-paper-jam-icon.png') }}" alt="">Printer
                        Paper Jam
                    </div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-not-printing-icon.png') }}"
                            alt="">Printer not
                        printing</div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/printer-code-errors-and-messages-icon.png') }}"
                            alt="">Printer Code Errors And Messages</div>
                    <div class="card" onclick="showBrands()"> <img
                            src="{{ asset('public/assets/images/other-icon.png') }}" alt="">Other
                    </div>
                </div>
            </div>
            </div>

            <!-- BRAND SECTION -->
            <div id="brandSection" class="section">
                <div class="flx_brands">
                    <h2>Select Your Brand</h2>
                    <div class="back-container">
                        <div class="back-btn" onclick="goBack()">← Back</div>
                    </div>

                </div>
                <div class="grid brands">
                    <div class="card" onclick="goToBrand('hp')"> <a href="{{ route('hp-printer') }}"> <img
                                src="{{ asset('public/assets/images/hp_logo.png') }}" alt=""></a></div>
                    <div class="card" onclick="goToBrand('canon')"> <a
                            href="{{ route('expert-canon-printer-support-services') }}"><img
                                src="{{ asset('public/assets/images/canon_logo.png') }}" alt=""></a></div>
                    <div class="card" onclick="goToBrand('brother')"><a href="{{ route('brother-printer-support') }}">
                            <img src="{{ asset('public/assets/images/brother_logo.png') }}" alt=""></a></div>
                    <div class="card" onclick="goToBrand('epson')"> <a href="{{ route('epson-printer') }}"><img
                                src="{{ asset('public/assets/images/epson_logo.png') }}" alt=""></a></div>
                    <div class="card" onclick="goToBrand('lexmark')"> <a href="{{ route('lexmark-printer') }}"><img
                                src="{{ asset('public/assets/images/lexmark.png') }}" alt=""></a></div>
                    <div class="card" onclick="goToBrand('samsung')"> <a href="{{ route('samsung-printer') }}"><img
                                src="{{ asset('public/assets/images/samsung_logo.png') }}" alt=""></a></div>

                </div>
            </div>
        </div>
    </section>

    <section class="about_section py_8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/about.jpg') }}" alt="install_canon_printer">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <h2>Printer IT Help: Trusted Experts for Reliable Printer Support Services</h2>
                    <p>At Printer IT Help, we are your go-to experts for seamless printer setup and support services across
                        the USA. Whether you need to install an Epson printer, configure a Canon printer, or troubleshoot an
                        HP printer, we ensure efficient solutions tailored to your specific needs. Our experienced team
                        specializes in handling significant brands like Epson, HP, Canon, and Brother, providing reliable
                        <a href="{{ route('epson-printer') }}">Epson printer support</a> and assistance through our HP
                        printer
                        phone support. For quick help, contact
                        our Brother printer support number for fast, professional service. With a commitment to quality and
                        customer satisfaction, we simplify complex printer tasks, ensuring optimal performance for both home
                        and business users. Let Printer IT Help make your printing experience hassle-free and efficient.
                    </p>
                    <div class="about_us_btn">
                        <div class="d-flex justify-content-lg-start justify-content-center mb-3">
                            <a href="{{ route('contact') }} " class="common_btn">Contact US</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="why_choose_us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="content-box">
                        <h2 class="section-heading">Why Choose Printer </h2>
                        <p class="section-content">
                            Our Technical team of certified and experienced printer experts provides solutions to all kinds
                            of printer issues. We provide troubleshooting guides for almost all top printer brands,
                            including HP, Canon, Brother, Epson, Panasonic, Zebra, Samsung, Fujitsu, Xerox, etc. We are
                            available 24/7 to answer your queries in real-time as a printer can show errors anytime.
                            <br><br>
                            With Printer It Help, you’ve expert help right at your fingertips whenever and wherever you want.
                            Just give us a call any time of the day, and we’ll ensure that your printer issue gets solved as
                            soon as possible.
                        </p>
                    </div>

                </div>
                <div class="col-md-6 mb-3">
                    <div class="video-container">
                        <iframe width="100%" height="315"
                            src="https://www.youtube.com/embed/7vzAed5WjmE?autoplay=1&mute=1&controls=1"
                            title="Solve your printers issue with Printer Tales" frameborder="0"
                            allow="autoplay; encrypted-media" allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_home_page contact_bg_img position-relative py_8">
        <div class="footer_bg_layer"></div>
        <div class="container bg-light box_shadow border_radius_6 position-relative p-sm-4 p-3">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12 d-flex justify-content-center aos-init aos-animate" data-aos="fade-right"
                    data-aos-easing="linear" data-aos-duration="600">
                    <div class="overflow-hidden mx-auto">
                        <img src="{{ asset('public/assets/images/service-printer.jpg') }}" alt="epson_printer_support"
                            class="about_img border_radius_6 w-100">
                    </div>
                </div>
                <div class="col-lg-6 col-12 mt-4 mt-lg-0 aos-init aos-animate" data-aos="fade-left"
                    data-aos-easing="linear" data-aos-duration="600">
                    <h2 class="text-center text-lg-start fw-semibold text-black mb-3">Industry-Specific Technical Support
                        for All Your Printer Needs</h2>
                    <p>We have dedicated printer support services tailored for various industries to make printing seamless.
                        Whether in health, education, or business, our team will expertly assist you in setting up,
                        configuring, and troubleshooting any printer from top brands such as HP, Epson, Canon, and Brother.
                        We understand every industry's requirements and can provide reliable solutions for installing the
                        printer and <a
                            href="{{ route('printer-installation-troubleshooting-service') }}">troubleshooting</a>
                        your printing tasks. After-sales Leave the technical support to us while
                        you attend to what is essential to you.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="why_choose_us py_8">
        <div class="container">
            <div class="heading_why_choose">
                <h2>Why Printer IT Help is Your
                    Trusted Choice for Expert Printer Services Expert Technicians
                </h2>
                <p>Our certified technicians have extensive experience providing efficient and reliable printer
                    installation, support, and repairs for all major brands, including HP, Epson, Canon, and Brother.
                </p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/Services.png') }}"
                                        alt="brother_printer_support_number">
                                </div>
                                <div class="solu_title">
                                    <h5>Tailored Solutions for Your Needs</h5>
                                </div>
                                <div class="solu_description">
                                    <p>Every printer is unique, and so are your needs. Printer IT Help provides customized
                                        solutions that address specific issues and improve the performance of your printer,
                                        ensuring you get the most out of your device.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/Fast_Responsive_Time.png') }}"
                                        alt="install_epson_printer">
                                </div>
                                <div class="solu_title">
                                    <h5>Fast Response Time</h5>
                                </div>
                                <div class="solu_description">
                                    <p>We know how time-sensitive any printer issue may be. Our team's fast responses and
                                        solutions ensure minimal downtime and seamless operations for our home and business
                                        users.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/solution.png') }}"
                                        alt="hp_printer_phone_support">
                                </div>
                                <div class="solu_title">
                                    <h5>Comprehensive Services</h5>
                                </div>
                                <div class="solu_description">
                                    <p>From printer installation to ongoing troubleshooting and maintenance, we offer a full
                                        range of services that meet your specific needs, whether at home or in a business
                                        environment.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/affordable_price.png') }}"
                                        alt="install_canon_printer">
                                </div>
                                <div class="solu_title">
                                    <h5>Affordable Pricing</h5>
                                </div>
                                <div class="solu_description">
                                    <p>We provide high-quality printer services at competitive prices, ensuring you receive
                                        the best value for your money without compromising service quality or customer
                                        satisfaction.

                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/support.png') }}"
                                        alt="epson_printer_support">
                                </div>
                                <div class="solu_title">
                                    <h5>Industry-Specific Support</h5>
                                </div>
                                <div class="solu_description">
                                    <p>Whether you are in healthcare, education, or retail, we offer tailored printer
                                        support services designed to meet your industry's unique requirements for optimal
                                        performance.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mb-3">
                    <div class="our_solution_category">
                        <div class="choose_cards_box">
                            <div class="choose_card">
                                <div class="hover_color_bubble"></div>
                                <div class="img_why_choose">
                                    <img src="{{ asset('public/assets/images/custmore_Satisfication.png') }}"
                                        alt="brother_printer_support_number">
                                </div>
                                <div class="solu_title">
                                    <h5>Customer Satisfaction</h5>
                                </div>
                                <div class="solu_description">
                                    <p>Our primary focus is customer satisfaction. We go the extra mile to ensure every
                                        service is performed efficiently and provide solutions that keep your printers
                                        working at peak efficiency.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




  <main class="pricing-section  ">
        <div class="container">
           <div class="row align-items-center mb-4">
                <div class="sec-title-two pull-left">
                    <h2 class="title">Flexible Plans for Reliable Printer Support </h2>
                </div>
            </div>

            <section class="plan-section">
                <div class="card-container">
                    @foreach ($packages as $package)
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

<div class="btn_member_btn">
               <a href="{{ route('plan') }}" class="common_btn">See More</a>
           </div>
        </div>
    </main>

 

    <section class="latest_blog_sec py_8 pt-0">
        <div class="container">
            <div classs="latest_blog_heading">
                <h2 class="text-center" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="200">
                    Printer
                    It Help - Latest <span class="text_blue">Blogs</span> Update</h2>
            </div>
            <div class="row responsive pt-md-4 pt-1 justify-content-center">

                @php
                    $blogs = App\Models\Blog::orderBy('id', 'desc')->limit(6)->get();
                @endphp
                @foreach ($blogs as $blog)
                    <div class="col-4 px-md-3 px-sm-2 px-3" data-aos="zoom-in-up" data-aos-easing="linear"
                        data-aos-duration="600">
                        <div class="blogs_card">
                            <div class="overflow-hidden">
                                <img src="{{ asset('public/' . $blog->banner) }}" alt="{{ $blog->banner_alt }}"
                                    class="w-100 blog_img">
                            </div>
                            <div class="p-3">
                                <div class="latest_blog_underimg">

                                    <a href="{{ url('blog/' . $blog->slug) }}" class="fw-medium text-black">{{ \Carbon\Carbon::parse($blog->created_at)->format('d M Y') }}</a>
                                </div>
                                 @php
                                    $words = Str::words(strip_tags($blog->meta_description), 20, '...');
                                    $title = Str::words(strip_tags($blog->title ), 10, '...');
                                @endphp
                                <h3 class="text-black mt-3">{{ $title }}</h3>

                                <p class="text-black opacity-75 fw-normal">{{ $words }}</p>

                                <a href="{{ url('blog/' . $blog->slug) }}"><button class="common_btn text-white">Read
                                        More</button></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="banner">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo and Title -->
                <div class="col-md-3 d-flex align-items-center">
                    <div class="logo_botton">
                        <a href="#"> <img src="{{ asset('public/assets/images/png/page-logo.png') }}"
                                alt="page-logo"></a>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="savings">
                        <h5 class="mb-1 fw-bold">Savings. Support. Protection.</h5>
                        <h5 class="fw-bold">Complete package for 24/7 Online Fixes</h5>
                        <p class="mb-1">Unlimited access to 24/7 Assistance covers up to three of your PCs, Macs and
                            tablets
                        </p>
                        <p class="mb-0">This service includes PC tune-ups, virus and spyware removal, printer help,
                            networking support, email setup, data backup assistance, software installation, and much more.
                        </p>
                    </div>
                </div>
                <!-- Button -->
                <div class="col-md-3 text-md-end text-start mt-3 mt-md-0">
                    <div class="learn_more">
                        <a href="{{ url('about') }}" class="common_btn">Learn More</a>
                    </div>
                </div>
            </div>


        </div>
    </section>


    <section class="contact_bg_img py_8 pb-0">
        <div class="contact_bg_layer pointer_events"></div>
        <div class="container position-relative">
            <div class="row justify-content-between align-items-center pt-3">
                <div class="col-lg-6 col-12 aos-init aos-animate get_in_home" data-aos="fade-right"
                    data-aos-easing="linear" data-aos-duration="600">
                    <h2 class="fw-semibold mb-1"> Get in Touch with Printer IT Help: We're Here to Assist You
                    </h2>
                    <div class="form_line mb-3 mt-1"></div>
                    <p class=" fw-normal mb-3">At Printer IT Help, we are committed to providing exceptional <a
                            href="{{ route('contact') }}">customer service and support</a> for all your printer needs.
                        Whether
                        you need assistance with printer installation, troubleshooting, or ongoing maintenance, our team of
                        experts is here to help. We understand the importance of having your printers up and running
                        smoothly, so we offer fast, reliable, and personalized support.
                    </p>

                </div>
                <div class="col-lg-5 col-12 mt-md-4 mt-3 mt-lg-0 aos-init aos-animate" data-aos="fade-left"
                    data-aos-easing="linear" data-aos-duration="600">

                    <div class="bottom_foot_up">
                        @include('frontend.forms.services_form', [
                            'service' => 'canon_service',
                            'page' => 'CANON',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questions About Epson Printers</h2>
                <p>Get quick answers to common questions about your Epson printer. Below are the most frequently asked
                    questions to help you resolve issues and make the most of your Printer.
                </p>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/assets/images/epson_printer5.jpg') }}"
                            alt="epson printer customer service">
                    </div>
                </div>
                <!-- //faq schema for home page 10Oct,25 -->
                <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Do you provide printer support services across the USA?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, PrinterITHelp offers remote printer setup and troubleshooting services throughout the United States. Our certified experts are available to assist you anytime, anywhere."
      }
    },
    {
      "@type": "Question",
      "name": "Can you help me set up my printer for the first time?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely! We guide you through the entire installation—connecting to Wi-Fi, installing drivers, and ensuring your printer works from all your devices."
      }
    },
    {
      "@type": "Question",
      "name": "What printer brands do you support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We support major brands including HP, Epson, Canon, Brother, Samsung, and Lexmark. Whether it’s wired or wireless, our team can handle it."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to fix common printer issues?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most software and connectivity issues are resolved remotely within 15–30 minutes. For complex cases, we provide a clear timeline and step-by-step updates."
      }
    },
    {
      "@type": "Question",
      "name": "Do you charge for printer diagnostics or consultations?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our initial consultation is free. After diagnosing the issue, we’ll share a transparent quote before any paid work—no hidden fees."
      }
    }
  ]
}
</script>

                <div class="col-md-6 mb-3">
                    <div class="accordian_main">
                        <div id="faqAccordion" class="accordion accordion-flush">
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-black" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse1" aria-expanded="true"
                                        aria-controls="flush-collapse1">
                                        Do you provide printer support services across the USA?
                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">Yes, PrinterITHelp offers remote printer setup and troubleshooting services to customers across the United States. Our certified technicians can assist you online—no matter where you are.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                        Can you fix my printer remotely?

                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Absolutely! Most printer issues—like connection errors, driver problems, and print queue jams—can be fixed remotely through secure access. You don’t need to bring your printer anywhere.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                        What types of printers do you support?
                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">We provide expert support for all major printer brands, including HP, Epson, Canon, Brother, and Dell. Whether it’s a wireless, inkjet, or multifunction printer, we’ve got you covered.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                        How quickly can I get printer help?
                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Our support team is available 24/7. Once you contact us, a technician typically connects with you within minutes to start diagnosing and resolving your issue.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        Is there a service charge for remote printer troubleshooting?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">We offer free initial consultations. After assessing your issue, we’ll provide a transparent quote before starting any paid service—so you always know what to expect.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>

    </style>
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
                            <span class="name">⭐ {{ ucfirst($review->user->name) }} rated {{ $review->rating }}
                                stars!</span>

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

@endsection


@section('scripts')
    <script>
        const issuesSection = document.getElementById('issuesSection');
        const brandSection = document.getElementById('brandSection');

        function showBrands() {
            issuesSection.classList.remove('active');
            brandSection.classList.add('active');
        }

        function goBack() {
            brandSection.classList.remove('active');
            issuesSection.classList.add('active');
        }

        function goToBrand(brand) {
            // Redirect to brand page
            window.location.href = brand + ".html";
        }
    </script>
@endsection
