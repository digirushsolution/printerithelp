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
                                        <input type="radio" name="series" value="HL Series" class="form-check-input me-2">   HL Series

                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="DCP Series" class="form-check-input me-2"> DCP Series
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="DCP J Series" class="form-check-input me-2"> DCP J Series
                                    </label>
                          
                              
                                   
                                </div>
                                <div class="col-md-6">
                                       <label class="radio-box">
                                        <input type="radio" name="series" value="QL Series" class="form-check-input me-2">  QL Series
                                    </label>
                                                   <label class="radio-box">
                                        <input type="radio" name="series" value="MFC L Series" class="form-check-input me-2">MFC L Series
                                    </label>                     
                              <label class="radio-box">
                                        <input type="radio" name="series" value="Other" class="form-check-input me-2"> Other
                                    </label>
                     
                                </div>
                        
                            </div>
                            <div class="text-center mt-4">
                                <button class="common_btn" id="nextToSeries">Next</button>
                            </div>
                        </div>

                            <!-- Step 1: Select Series -->
                            <div id="step-one" class="question-box d-none">
                                <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;">Brother</span> Printer Issues</h5>
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Offline" class="form-check-input me-2" checked> Brother Printer Offline
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Not Printing" class="form-check-input me-2"> 
                                                 Brother Printer Not Printing
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Paper Jam" class="form-check-input me-2"> 
                                                                        Brother Printer Paper Jam
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Setup Issue" class="form-check-input me-2" checked>
                                                                        Brother Printer Setup Issue
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Driver" class="form-check-input me-2"> 
                                                                        Brother Printer Driver
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Issue After Windows Update" class="form-check-input me-2"> 
                                                                        Brother Printer Issue After Windows Update
                                                                    
                                        </label>
                                    </div>
                                      <div class="col-md-6 ">
                                       
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Not Connecting to Wifi" class="form-check-input me-2"> 
                                                                       
                                                                        Brother Printer Not Connecting to Wifi
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Job Stuck in Queue" class="form-check-input me-2"> Brother Printer Job Stuck in Queue      
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer in error State" class="form-check-input me-2"> 
                                                                        Brother Printer in error State
                                                                          
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Other Issues" class="form-check-input me-2"> 
                                                                      
                                                                        Brother Printer Other Issues
              
                                        </label>
                                         <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Brother Printer Code Error and Messages" class="form-check-input me-2" checked>
                                                                       
                                                                        Brother Printer Code Error and Messages
                                                                    
                                                                    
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
    </section>

    <section class="about_section py_8">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/brother_printer2.jpg') }}"
                            alt="brother printer support line">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 aos-init aos-animate" data-aos="fade-right"
                    data-aos-easing="linear" data-aos-duration="600">
                    <span>Why We’re the </span>
                    <h2>Best Choice for Brother Printer Support</h2>
                    <p>Printer IT Help takes great pride in being the most excellent option for Brother printer support.
                        Because we are available around the clock, you can contact us anytime for prompt assistance by
                        calling our Brother Printer Support Number. Thanks to our staff of experts who have handled a wide
                        range of Brother printer models, we guarantee that any problem is fixed promptly and effectively.
                    </p>
                    <p>We offer quick and dependable fixes to get your printer back up and running quickly since we
                        recognize how important it is to reduce downtime. With remote assistance, you may soon obtain
                        support from the comfort of your office or home. Whether you need help with installation,
                        troubleshooting, or performance optimization, our <a
                            href="{{ route('expert-canon-printer-support-services') }}">Canon Printer Support</a> provides
                        reliable solutions tailored to your needs. Our primary goal is your satisfaction, and we go above
                        and beyond to satisfy your needs and surpass your expectations.
                    </p>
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
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <span> Get in Touch with </span>
                    <h2>Our brother printer online support Team</h2>
                    <p>If you encounter any problems, our Brother Printer Online Support staff can always help. We are
                        available to you whether you require immediate assistance or continuous support. Contact our Brother
                        Printer Support Line at +1 8887684709 for prompt assistance. Do you prefer online aid? Please
                        email us at contact@printerithelp.com or use our website to chat with our professionals for quick fixes.
                    </p>
                    <p>For committed help with any Brother printer issue, call our Support Number at +1 8887684709. Do
                        you require immediate assistance? Use the website's Live Chat Assistance tool to speak with one of
                        our experts. Contact us through our social media channels for prompt responses and effective fixes.
                        We are dedicated to offering the most excellent support for Brother printers.
                    </p>

                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/brother_printer3.jpg') }}"
                            alt="brother printer online support">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our_services_main py_8">
        <div class="container">
            <div class="services_main">
                <h2>Our Services</h2>
                <p>We specialize in addressing a variety of Brother printer issues, including:
                </p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Printer Setup and Installation</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center"> Get your Brother printer configured quickly and correctly.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Troubleshooting and Repairs</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Resolve errors like paper jams, connectivity issues, or poor
                                print quality.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Driver Updates and Installation</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Ensure your printer has the latest drivers for optimal
                                performance.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Wireless Connectivity Issues</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Connect your Brother printer to Wi-Fi or your network
                                effortlessly.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">General Maintenance</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Keep your printer running smoothly with routine care and
                                updates.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Error Code Resolution</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Expert assistance in diagnosing and fixing standard Brother
                                printer error codes for hassle-free operation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_section py_8" style="background-image: url(public/assets/images/brother_printer4.jpg);">
        <div class="container">
            <div class="main_content_under">
                <h2>Print Without Limits: Expert Brother Printer Support at Your Service!</h2>
                <p>Say goodbye to printer headaches and hello to hassle-free printing! Whether you need a quick fix or
                    ongoing support, we’ve covered your Brother printer. Let us take the stress off your shoulders—give us a
                    call, and we’ll handle the rest. Your productivity is our priority!
                </p>
            </div>
        </div>
    </section>

    <!-- //faq schema for brother-printer 10oct,25 -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What should I do if my Brother printer isn't printing?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The first thing to do if your Brother printer isn't printing is to see whether it has error warnings or blinking lights. Verify that the printer is linked to your computer or network, then look for low ink levels or paper jams. You can contact our Brother Printer Support Line for expert troubleshooting if the problem continues."
      }
    },
    {
      "@type": "Question",
      "name": "How can I set up my PC to print from a Brother printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "It's simple to install your Brother printer! Use the installation CD with your printer or download the most recent drivers from the Brother website. If you have any questions or problems, our Brother Printer Online Support can help you remotely with the setup procedure."
      }
    },
    {
      "@type": "Question",
      "name": "If my Brother printer displays a paper jam issue, what should I do?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Turn off your Brother printer and look for stuck paper in the tray, within the printer, or close to the rollers if it displays a paper jam error. After carefully removing any paper, restart your printer. If the issue continues, please call our Brother Printer Support Number for more help."
      }
    },
    {
      "@type": "Question",
      "name": "How can I resolve my Brother printer's wireless printing problems?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If your Brother printer is having trouble connecting to your wireless network, ensure it is within range of your router and that your Wi-Fi credentials are accurate. Reconnecting the printer to the network could be necessary. Call our Brother Printer Support Line for prompt assistance if you need troubleshooting help or thorough instructions."
      }
    },
    {
      "@type": "Question",
      "name": "How can I receive technical support for my Brother printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our Brother Printer Support Number is open 24/7 so that you can contact our knowledgeable professionals. Brother Printer Online Support is also available by email or live chat, and we'll walk you through fixing your printer problems step-by-step."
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
                        <img src="{{ asset('public/assets/images/brother_printer5.jpg') }}"
                            alt="brother printer support number">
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
                                        What should I do if my Brother printer isn't printing?
                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">The first thing to do if your Brother printer
                                        isn't printing is to see whether it has error warnings or blinking lights. Verify
                                        that the printer is linked to your computer or network, then look for low ink levels
                                        or paper jams. You can contact our Brother Printer Support Line for expert
                                        troubleshooting if the problem continues.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                        How can I set up my PC to print from a Brother printer?
                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">It's simple to install your Brother printer! Use
                                        the installation CD with your printer or download the most recent drivers from the
                                        Brother website. If you have any questions or problems, our Brother Printer Online
                                        Support can help you remotely with the setup procedure. </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                        If my Brother printer displays a paper jam issue, what should I do?

                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Turn off your Brother printer and look for stuck
                                        paper in the tray, within the printer, or close to the rollers if it displays a
                                        paper jam error. After carefully removing any paper, restart your printer. If the
                                        issue continues, please call our Brother Printer Support Number for more help.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                        How can I resolve my Brother printer's wireless printing problems?
                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">If your Brother printer is having trouble
                                        connecting to your wireless network, ensure it is within range of your router and
                                        that your Wi-Fi credentials are accurate. Reconnecting the printer to the network
                                        could be necessary. Call our Brother Printer Support Line for prompt assistance if
                                        you need troubleshooting help or thorough instructions.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        How can I receive technical support for my Brother printer?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Our Brother Printer Support Number is open 24/7
                                        so that you can contact our knowledgeable professionals. Brother Printer Online
                                        Support is also available by email or live chat, and we'll walk you through fixing
                                        your printer problems step-by-step.
                                        ?</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
