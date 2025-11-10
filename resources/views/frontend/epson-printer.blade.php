@extends('layouts.app')
@section('content')
    <section class="banner_hp_printing">
        <div class="container main-box">
            <div class="heading-box">Are You Facing – HP Printer Driver Issue?</div>


            <div class="row">
                <!-- Step Form -->
                    <div class="col-lg-7">
                        <div class="step-indicator mb-4">
                            <div id="step1" class="step active">1</div>
                            <div class="line" id="line1"></div>
                            <div id="step2" class="step">2</div>
                            <div class="line" id="line2"></div>
                            <div id="step3" class="step">3</div>
                            <div class="line"></div>
                            <div id="step4" class="step">4</div>
                        </div>
 
                        <!-- Step 0: Select Brand -->
                        <div id="step-zero" class="question-box">
                            <h5 class="text-center fw-bold mb-4">Select Printer <span style="color:#007bba;">Series</span></h5>
                            <div class="row">
                                    <div class="col-md-6">
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="Eco Tank" class="form-check-input me-2">  Eco Tank

                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="Work Force" class="form-check-input me-2">Work Force
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="Sure Color" class="form-check-input me-2"> Sure Color
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="Expression" class="form-check-input me-2"> Expression
                                    </label>
                               
                                        <label class="radio-box">
                                        <input type="radio" name="series" value="Other" class="form-check-input me-2"> Other
                                    </label>
                                </div>
                                <div class="col-md-6">
                                       <label class="radio-box">
                                        <input type="radio" name="series" value="Dot Matrix" class="form-check-input me-2"> Dot Matrix
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="All-In-One" class="form-check-input me-2"> All-In-One
                                    </label>
                                              <label class="radio-box">
                                        <input type="radio" name="series" value="Impact Series" class="form-check-input me-2"> Impact Series
                                    </label>
                                          <label class="radio-box">
                                        <input type="radio" name="series" value="Stylus Series" class="form-check-input me-2">Stylus Series
                                    </label>
                         
                     
                                </div>
                        
                            </div>
                            <div class="text-center mt-4">
                                <button class="common_btn" id="nextToSeries">Next</button>
                            </div>
                        </div>

                            <!-- Step 1: Select Series -->
                            <div id="step-one" class="question-box d-none">
                                <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;">Canon</span> Printer Issues</h5>
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Offline" class="form-check-input me-2" checked> Epson Printer Offline
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Not Printing" class="form-check-input me-2"> 
                                                 Epson Printer Not Printing
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Paper Jam" class="form-check-input me-2"> 
                                                                        Epson Printer Paper Jam
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Setup Issue" class="form-check-input me-2" checked>
                                                                        Epson Printer Setup Issue
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Driver" class="form-check-input me-2"> 
                                                                        Epson Printer Driver
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Issue After Windows Update" class="form-check-input me-2"> 
                                                                        Epson Printer Issue After Windows Update
                                                                    
                                        </label>
                                    </div>
                                      <div class="col-md-6 ">
                                       
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Not Connecting to Wifi" class="form-check-input me-2"> 
                                                                       
                                                                        Epson Printer Not Connecting to Wifi
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Job Stuck in Queue" class="form-check-input me-2"> Epson Printer Job Stuck in Queue      
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer in error State" class="form-check-input me-2"> 
                                                                        Epson Printer in error State
                                                                          
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Other Issues" class="form-check-input me-2"> 
                                                                      
                                                                        Epson Printer Other Issues
              
                                        </label>
                                         <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Epson Printer Code Error and Messages" class="form-check-input me-2" checked>
                                                                       
                                                                        Epson Printer Code Error and Messages
                                                                    
                                                                    
                                        </label>
                                    </div>
                                </div>
                                <div class="text-center mt-4">
                                    <button class="common_btn" id="nextBtn">Next</button>
                                </div>
                            </div>

    <!-- Step 2: User Details -->
            <div id="step-two" class="form-box d-none">

                       <form id="series-form" action="{{ route('series.inquery.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="series" id="selected-series">
                            <input type="hidden" name="brand" id="selected-brand">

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
                                <button type="submit" class="common_btn" id="submitBtninqueryservice">Submit</button>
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
                                <button class=" common_btn mt-3">Get in Touch</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="about_section py_8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/epson_printer2.jpg') }}" alt="epson printer support">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <h2>Epson Printer: Powering Precision and Efficiency</h2>
                    <p>Epson printers integrate innovative technology with high performance to deliver flawless print
                        quality. They always offer vibrant, sharp results when printing photos, documents, or graphics.
                        Their energy-efficient features and low maintenance assure lasting reliability for all your needs.
                        Epson printers are ideally suited for home offices and businesses, offering constant, top-tier
                        performance. Trust Epson for your printing solutions and experience the perfect blend of quality and
                        value.</p>

                    <div class="about_us_btn">
                        <div class="d-flex justify-content-lg-start justify-content-center mb-3">
                            <a href="{{ route('contact') }}" class="common_btn">Contact us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="select_brand_issue py_8 pt-0">
        <div class="container">
            <h2 class="text-center mb-4 title">Select the Type of Printer Issue</h2>
            <div class="row g-4">
                @foreach ($issue as $isue)
                    <div class="col-md-3">
                        <a href="{{ url('service/' . $isue->slug) }}">
                            <div class="issue-box">
                                <img src="{{ asset('public/' . $isue->icon) }}" alt=""
                                    class="support_icon">
                                <a href="#" class="services_main_under"> {{ $isue->service_name }}</a>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    <section class="about_section color_second py_8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-sm-12 ">

                    <h2>Epson Printers Support Help</h2>
                    <p>Epson is very reliable and produces excellent quality output; hence, it is one of the most favorite
                        products for use in the home and business. From everyday printing tasks for small offices to
                        professional photo and document production, Epson will cover you up. Their series caters to all
                        sorts of budgets and printing needs, from inkjet to laser to all-in-one. Epson wireless
                        connectivity, which allows printing directly from your smartphone, tablet, or computer, is another
                        fantastic feature. Whether printing extremely high volumes or producing oversized, big-format
                        customized prints, Epson perfectly combines value and performance. For those who also rely on HP
                        printers, our <a href="{{ route('hp-printer') }}">HP Printer Support</a> ensures seamless
                        installation, troubleshooting, and optimization to keep your printing tasks running smoothly.
                    </p>


                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/epson_printer3.jpg') }}" alt="epson printer setup">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our_services_main py_8">
        <div class="container">
            <div class="services_main">
                <h2> Our Services</h2>
                <p> Printer IT Help offers expert support and troubleshooting for all Epson printer models, ensuring optimal
                    performance. We provide reliable solutions for your printing needs, from setup to maintenance.
                </p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Complete Printer Support for Epson Printers</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Printer IT Help offers expert support and troubleshooting for
                                all Epson printer models, ensuring optimal performance. We provide reliable solutions for
                                your printing needs, from setup to maintenance.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Epson Printer Support</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">At Printer IT Help, we provide comprehensive support for all
                                Epson printers, including setup, troubleshooting, and repair services. Whether you need Help
                                with Epson printer setup, customer service inquiries, or technical assistance, our team
                                ensures your Printer operates smoothly.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Epson Printer Setup</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">We assist with the complete setup process for your Epson
                                printer, ensuring it's properly installed and ready for use. Our experts will guide you
                                through wireless connectivity, configuration, and more.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Epson Printer Customer Service</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Our customer service team can answer all your questions about
                                Epson printers, offer personalized solutions, and assist with any technical challenges.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Epson Printer Help</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Do you need Help with your Epson printer? Our support team is
                                always here to help, so if you are facing issues and need prompt solutions, let's get back
                                to printing quickly.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">

                        <div class="solu_title">
                            <h3 class="text-black text-center">Epson Printer Repair</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">
                                We have efficient repair services to restore your Epson printer to perfect working
                                conditions, thus preventing downtime.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_section py_8" style="background-image: url(public/assets/images/epson_printer4.jpg);">
        <div class="container">
            <div class="main_content_under">
                <h2>Why Choose Epson Printer?</h2>
                <p>Epson printers provide quality prints with reliability and innovative technology. Whether printing
                    documents, photos, or oversized formats, Epson delivers a clear, vivid outcome. Epson's energy-efficient
                    design with wireless connectivity makes for effortless printing from smartphones, tablets, and
                    computers. From performance to value, you get both in every print because Epson offers a wide range of
                    models suitable for needs and budgets.</p>
            </div>
        </div>
    </section>

    <!-- //faq schema for epson-printer 10oct,25 -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do I set up my Epson printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Follow the step-by-step guide included in the box to set up your Epson printer quickly. Use the on-screen instructions for wireless printers to connect to your Wi-Fi network."
      }
    },
    {
      "@type": "Question",
      "name": "Why isn't my Epson printer printing?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Check for issues like low ink, paper jams, or connectivity problems. If the issue persists, try restarting your Printer or contact customer support."
      }
    },
    {
      "@type": "Question",
      "name": "How do I connect my Epson printer to Wi-Fi?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Go to the Printer's settings and select the Wi-Fi setup option to connect to your network. Follow the prompts to complete the connection."
      }
    },
    {
      "@type": "Question",
      "name": "Can I print from my smartphone or tablet?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, Epson printers support wireless printing from mobile devices. Download the Epson iPrint app and follow the instructions to print directly from your smartphone or tablet."
      }
    },
    {
      "@type": "Question",
      "name": "What should I do if my Epson printer shows an error message?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "For troubleshooting steps, refer to the user manual for Epson's online support page. Most error messages can be resolved with simple fixes, such as restarting the Printer or checking for paper jams."
      }
    }
  ]
}
</script>


    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questions </h2>
             
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/assets/images/epson_printer5.jpg') }}"
                            alt="epson printer customer service">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="accordian_main">
                        <div id="faqAccordion" class="accordion accordion-flush">
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-black" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse1" aria-expanded="true"
                                        aria-controls="flush-collapse1">
                                        How do I set up my Epson printer?
                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">Follow the step-by-step guide included in the
                                        box to set up your Epson printer quickly. Use the on-screen instructions for
                                        wireless printers to connect to your Wi-Fi network.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                        Why isn't my Epson printer printing?

                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Check for issues like low ink, paper jams, or
                                        connectivity problems. If the issue persists, try restarting your Printer or contact
                                        customer support.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                        How do I connect my Epson printer to Wi-Fi?
                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Go to the Printer's settings and select the
                                        Wi-Fi setup option to connect to your network. Follow the prompts to complete the
                                        connection.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                        Can I print from my smartphone or tablet?

                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Yes, Epson printers support wireless printing
                                        from mobile devices. Download the Epson iPrint app and follow the instructions to
                                        print directly from your smartphone or tablet.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        What should I do if my Epson printer shows an error message?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">For troubleshooting steps, refer to the user
                                        manual for Epson's online support page. Most error messages can be resolved with
                                        simple fixes, such as restarting the Printer or checking for paper jams.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
