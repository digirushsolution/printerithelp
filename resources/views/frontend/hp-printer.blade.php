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
                                        <input type="radio" name="series" value="HP Envy" class="form-check-input me-2">   HP Envy
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="HP Deskjet" class="form-check-input me-2"> HP Deskjet
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="HP Laserjet" class="form-check-input me-2"> HP Laserjet
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="HP Designjet" class="form-check-input me-2"> HP Designjet
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="HP SmartTank" class="form-check-input me-2">   HP SmartTank
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="Other" class="form-check-input me-2"> Other
                                    </label>
                                </div>
                                <div class="col-md-6">
                                       <label class="radio-box">
                                        <input type="radio" name="series" value="HP Photosmart" class="form-check-input me-2">  HP Photosmart
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="Hp Tango" class="form-check-input me-2"> Hp Tango
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="HP Latex" class="form-check-input me-2"> HP Latex
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="HP Indigo" class="form-check-input me-2">  HP Indigo
                                    </label>
                                             <label class="radio-box">
                                        <input type="radio" name="series" value="HP Sprocket" class="form-check-input me-2">    HP Sprocket
                                    </label>
                          
                               
                                </div>
                        
                            </div>
                            <div class="text-center mt-4">
                                <button class="common_btn" id="nextToSeries">Next</button>
                            </div>
                        </div>

                            <!-- Step 1: Select Series -->
                            <div id="step-one" class="question-box d-none">
                                <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;"></span> Printer Issues</h5>
                               
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Offline" class="form-check-input me-2" checked> HP Printer Offline
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Not Printing" class="form-check-input me-2"> 
                                                 HP Printer Not Printing
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Paper Jam" class="form-check-input me-2"> 
                                                                        HP Printer Paper Jam
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Setup Issue" class="form-check-input me-2" checked>
                                                                        HP Printer Setup Issue
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Driver" class="form-check-input me-2"> 
                                                                        HP Printer Driver
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Issue After Windows Update" class="form-check-input me-2"> 
                                                                        HP Printer Issue After Windows Update
                                                                    
                                        </label>
                                    </div>
                                      <div class="col-md-6 ">
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Code Error and Messages" class="form-check-input me-2" checked>
                                                                       
                                                                        HP Printer Code Error and Messages
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Not Connecting to Wifi" class="form-check-input me-2"> 
                                                                       
                                                                        HP Printer Not Connecting to Wifi
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Job Stuck in Queue" class="form-check-input me-2"> HP Printer Job Stuck in Queue      
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer in error State" class="form-check-input me-2"> 
                                                                        HP Printer in error State
                                                                          
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="HP Printer Other Issues" class="form-check-input me-2"> 
                                                                      
                                                                        HP Printer Other Issues
                                                                    
                                                                     
                                                                    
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
                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/hp__printer1.jpg') }}"
                            alt="hp printer support phone number">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <span>About Us</span>
                    <h2>HP Printer Support</h2>
                    <p>Get fast, expert support with our HP Printer and Epson Printer solutions. Whether it's installation,
                        setup, driver issues, or troubleshooting print quality problems, our dedicated team is ready to
                        assist. We help resolve common issues like paper jams, connectivity problems, and error messages
                        quickly and efficiently. Our team also guides updating firmware, configuring network settings, and
                        optimizing printer performance. Don't let printer issues slow you down—contact HP Printer and <a
                            href="{{ route('epson-printer') }}">Epson Printer support</a> for reliable solutions and get
                        your printer back to working like new!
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
                        <a href="{{ route('printerservice',  ['brand' =>'hp-printer-support', 'slug' => $isue->slug]) }}">
                            <div class="issue-box">
                                <img src="{{ asset('public/' . $isue->icon) }}" alt=""
                                    class="support_icon">
                                <a href="{{ route('printerservice',  ['brand' =>'hp-printer-support', 'slug' => $isue->slug]) }}" class="services_main_under"> {{ $isue->service_name }}</a>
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
                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                    <h2>Contact HP Printer Support for Fast and Reliable Solutions</h2>
                    <p>Need help with your HP printer? Contact our HP Printer Support phone number for quick and
                        professional assistance. Whether you're experiencing issues with printer setup, connectivity, or
                        print quality, our experienced technicians are ready to help. We provide troubleshooting solutions
                        for everyday problems like paper jams, error messages, slow printing, and more. Our support team can
                        guide you through driver installations, software updates, and network configurations to ensure your
                        printer functions optimally. Don't let technical issues slow you down—call our HP Printer Support
                        phone number now for immediate assistance and get back to printing without delays!
                    </p>

                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/hp__printer2.jpg') }}" alt="hp printer support number">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our_services_main py_8">
        <div class="container">
            <div class="services_main">
                <h2> Our Services</h2>
                <p>Our services provide expert solutions for printer setup, troubleshooting, and maintenance. We ensure
                    your printers run smoothly with fast, reliable support for all major brands.
                </p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">HP Printer Support Phone Number</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Need urgent HP printer support? Simply call our HP Printer
                                Support Telephone Number for fast expert fixes. We are here to facilitate your installation,
                                troubleshoot issues, and resolve frequently encountered printer problems. Get instant help
                                from our printer experts to get your printer fixed when dealing with connectivity issues,
                                paper jam problems, or error codes.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">HP Printer Support Number</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Need help with your HP printer? Dial our HP Printer Support
                                Number for direct access to professional assistance. Our support team will guide you through
                                any issue with the printer so you get the right solution without delay. From setting up your
                                printer to handling advanced technical issues, our HP printer support team is here to assist
                                you every step of the way.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Plans for HP Printer Support</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Our plans on HP printer support are flexible enough for home
                                users and businesses. We will troubleshoot, maintain, update your drivers, and configure
                                networks on your HP printers. By having our support plans, you will have priority services
                                to ensure your printer stays in good running condition, with no unwanted downtime.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">HP Printer Phone Support</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Get fast, reliable solutions with our HP Printer Phone
                                Support. Our expert technicians are just a call away to help you resolve any issues with
                                your HP printer. Whether you're facing hardware failures, software errors, or connectivity
                                challenges, our HP printer phone support team provides real-time guidance, ensuring minimal
                                disruption to your workflow.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">HP Printer Installation Assistance</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Struggling with setting up your new HP printer? Call our HP
                                Printer Installation Assistance number to get step-by-step help from our experts. Whether
                                it's connecting to Wi-Fi, configuring print settings, or integrating with your devices, we
                                ensure smooth setup and quick resolution of any installation concerns.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center"> HP Printer Maintenance Services</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Ensure your HP printer is always performing at its best with
                                our Maintenance Services. Our team offers regular checks, cleaning, and software updates to
                                prevent common printer issues and extend the lifespan of your device. We offer both one-time
                                and subscription-based maintenance plans tailored to your needs.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_section py_8" style="background-image: url(public/assets/images/hp__printer4.jpg);">
        <div class="container">
            <div class="main_content_under">
                <h2>Why Choose HP Printer?</h2>
                <p>HP printers are known for their reliability, high-quality print output, and innovative features. Whether
                    you need a printer for home use, office tasks, or professional printing, HP offers a wide range of
                    models designed to meet your needs. HP printers are equipped with user-friendly interfaces, fast
                    printing speeds, and energy-efficient technologies. Additionally, HP provides excellent customer
                    support, regular updates, and a variety of services, ensuring a seamless printing experience. Choose HP
                    for durable, efficient, and high-performance printing solutions.</p>
            </div>
        </div>
    </section>

    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questions  </h2>
              
            </div>

            <!-- //faq schema for hp printer support 10oct,25 -->
             <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do I set up my HP printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "To set up your HP printer, unpack the device, connect it to a power source, install the ink cartridges, and load paper into the tray. Then, download the necessary drivers from the HP support website and follow the on-screen instructions for wireless setup."
      }
    },
    {
      "@type": "Question",
      "name": "Why is my HP printer not printing?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If your HP printer isn't printing, ensure it's connected to your computer or Wi-Fi network. Also, check for low ink, paper jams, or any errors in the print queue. Restart both the printer and computer and check the print settings."
      }
    },
    {
      "@type": "Question",
      "name": "How can I fix HP printer connectivity issues?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Make sure your printer is connected to the correct network for connectivity issues. Restart the printer and the router, and check that the wireless settings are correctly configured. If using USB, ensure the cable is properly connected."
      }
    },
    {
      "@type": "Question",
      "name": "How do I resolve a paper jam in my HP printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "To fix a paper jam, open the printer's access panel and gently pull out the jammed paper, ensuring no small pieces remain inside. Afterward, reload the paper correctly and try printing again."
      }
    },
    {
      "@type": "Question",
      "name": "What should I do if my HP printer shows an error message?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Error messages usually indicate issues like paper jams, low ink, or network problems. For troubleshooting steps, refer to the printer's manual or visit the HP support website for more detailed solutions. If the issue persists, contact HP support for further assistance."
      }
    }
  ]
}
</script>


            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/assets/images/hp__printer3.jpg') }}" alt="plans support hp printer">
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
                                        How do I set up my HP printer?
                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">To set up your HP printer, unpack the device,
                                        connect it to a power source, install the ink cartridges, and load paper into the
                                        tray. Then, download the necessary drivers from the HP support website and follow
                                        the on-screen instructions for wireless setup.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                        Why is my HP printer not printing?
                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">If your HP printer isn't printing, ensure it's
                                        connected to your computer or Wi-Fi network. Also, check for low ink, paper jams, or
                                        any errors in the print queue. Restart both the printer and computer and check the
                                        print settings.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                        How can I fix HP printer connectivity issues?
                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Make sure your printer is connected to the
                                        correct network for connectivity issues. Restart the printer and the router, and
                                        check that the wireless settings are correctly configured. If using USB, ensure the
                                        cable is properly connected.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                        How do I resolve a paper jam in my HP printer?

                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">To fix a paper jam, open the printer's access
                                        panel and gently pull out the jammed paper, ensuring no small pieces remain inside.
                                        Afterward, reload the paper correctly and try printing again.</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        What should I do if my HP printer shows an error message?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Error messages usually indicate issues like
                                        paper
                                        jams, low ink, or network problems. For troubleshooting steps, refer to the
                                        printer's manual or visit the HP support website for more detailed solutions. If the
                                        issue persists, contact HP support for further assistance.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
