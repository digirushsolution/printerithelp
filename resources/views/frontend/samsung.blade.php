@extends('layouts.app')

@section('content')
    <section class="banner_hp_printing">
        <div class="container main-box">
            <div class="heading-box">Are You Facing – Samsung Printer Driver Issue?</div>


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
                                        <input type="radio" name="series" value="Xpress Series" class="form-check-input me-2">  Xpress Series

                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="Pro Xpress Series" class="form-check-input me-2">Pro Xpress Series
                                    </label>
                                  
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="Others" class="form-check-input me-2">Others
                                    </label>
                                      
                                   
                                </div>
                                <div class="col-md-6">
                                       <label class="radio-box">
                                        <input type="radio" name="series" value="Multi Xpress Series" class="form-check-input me-2">Multi Xpress Series
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="SL Series" class="form-check-input me-2"> SL Series
                                    </label>
                     
                                </div>
                        
                            </div>
                            <div class="text-center mt-4">
                                <button class="common_btn" id="nextToSeries">Next</button>
                            </div>
                        </div>

                            <!-- Step 1: Select Series -->
                            <div id="step-one" class="question-box d-none">
                                <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;">Samsung</span> Printer Issues</h5>
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Offline" class="form-check-input me-2" checked> Samsung Printer Offline
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Not Printing" class="form-check-input me-2"> 
                                                 Samsung Printer Not Printing
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Paper Jam" class="form-check-input me-2"> 
                                                                        Samsung Printer Paper Jam
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Setup Issue" class="form-check-input me-2" checked>
                                                                        Samsung Printer Setup Issue
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Driver" class="form-check-input me-2"> 
                                                                        Samsung Printer Driver
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Issue After Windows Update" class="form-check-input me-2"> 
                                                                        Samsung Printer Issue After Windows Update
                                                                    
                                        </label>
                                    </div>
                                      <div class="col-md-6 ">
                                       
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Not Connecting to Wifi" class="form-check-input me-2"> 
                                                                       
                                                                        Samsung Printer Not Connecting to Wifi
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Job Stuck in Queue" class="form-check-input me-2"> Samsung Printer Job Stuck in Queue      
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer in error State" class="form-check-input me-2"> 
                                                                        Samsung Printer in error State
                                                                          
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Other Issues" class="form-check-input me-2"> 
                                                                      
                                                                        Samsung Printer Other Issues
              
                                        </label>
                                         <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Samsung Printer Code Error and Messages" class="form-check-input me-2" checked>
                                                                       
                                                                        Samsung Printer Code Error and Messages
                                                                    
                                                                    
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
                <div class="col-lg-6 col-md-6">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/installation_printer2.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 ">
                    <h2>Samsung Printer</h2>
                    <p>Looking for reliable solutions for your Samsung printer? Our expert Printer IT Help is here to assist with all your printing needs—from setup and driver installation to troubleshooting paper jams and connectivity issues. Whether your Samsung printer isn't responding or you're experiencing wireless configuration issues, we provide quick, step-by-step guidance to help you get back on track. Trust our team to deliver fast, effective fixes and keep your Samsung printer performing at its best.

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
                    <h2>Contact for Samsung Printer Assistance</h2>
                    <p>Need quick help with your Samsung printer? Call our Samsung printer helpline for expert guidance. From setup and driver installations to resolving print errors and connectivity issues, our team provides end-to-end solutions to get your printer working like new.
                    </p>

                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/installation_printer3.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our_services_main py_8">
        <div class="container">
            <div class="services_main">
                <h2>Our Services</h2>
                <p>We provide expert Samsung printer solutions, including installation, error resolution, and ongoing printer maintenance—experience smooth performance with fast and dependable service.
</p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Samsung Printer Helpline Number
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Need immediate help? Call our Samsung printer helpline number to resolve common issues, such as paper jams, wireless connectivity problems, driver issues, and error messages, quickly.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Samsung Printer Help Desk
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black  text-center">
                              Contact our Samsung printer help desk for expert assistance. Whether you're installing a new device or troubleshooting an existing one, we guide you step-by-step to fix it all.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Service Plans for Samsung Printers
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black  text-center">Please choose from our flexible service plans for Samsung printers. From one-time fixes to routine maintenance and driver updates, we help you avoid downtime and keep your printer running efficiently.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Phone Assistance for Samsung Printers
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Experiencing printer glitches? Get instant help from our Samsung printer phone team. We'll walk you through solutions for hardware failures, driver problems, and more—over the phone.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Samsung Printer Installation Help

</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Just bought a new Samsung printer? Let our installation experts walk you through the setup process. From Wi-Fi connectivity to device integration, we'll ensure your printer is ready for use.


                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Samsung Printer Maintenance Solutions

</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Keep your Samsung printer in top shape with our maintenance solutions. We offer cleaning, software updates, and hardware checks to ensure long-term performance and durability.

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_section py_8" style="background-image: url(public/assets/images/installation_printer4.jpg);">
        <div class="container">
            <div class="main_content_under">
                <h2>Why Choose Samsung Printers?</h2>
                <p>Samsung printers are known for their advanced technology, print quality, and efficiency. Whether for home or office, Samsung offers models that combine speed, user-friendliness, and reliability. With features like wireless printing, energy-saving modes, and excellent resolution, Samsung printers are built to deliver consistent results. Choose Samsung for innovation and dependable performance.
</p>
            </div>
        </div>
    </section>

    <!-- faq schema for  samsumg-printer 10oct,25 -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Why is my Samsung printer not connecting to Wi-Fi?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This may be due to incorrect network settings or outdated firmware. Reconnect the printer to your Wi-Fi using the control panel and ensure your router is working properly."
      }
    },
    {
      "@type": "Question",
      "name": "How do I fix paper jams in my Samsung printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Turn off the printer, open all access doors, and gently remove any stuck paper. Avoid tearing it. Check the rollers for debris or misaligned sheets."
      }
    },
    {
      "@type": "Question",
      "name": "Why is my Samsung printer printing blank pages?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Blank prints could mean low ink, empty toner, or a clogged printhead. Try running a cleaning cycle or replacing the toner/ink cartridge."
      }
    },
    {
      "@type": "Question",
      "name": "What does the error code 'U1-2320' mean on my Samsung printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This error usually relates to internal hardware or communication failure. Restart the printer and, if needed, reinstall drivers or contact Samsung support."
      }
    },
    {
      "@type": "Question",
      "name": "How do I update drivers for my Samsung printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Visit Samsung’s official support page, enter your printer model, and download the latest drivers."
      }
    }
  ]
}
</script>


    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questionsds </h2>

            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/assets/images/installation_printer5.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="accordian_main">
                        <div id="faqAccordion" class="accordion accordion-flush">
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse1" aria-expanded="true"
                                        aria-controls="flush-collapse1">
                                       Why is my Samsung printer not connecting to Wi-Fi?

                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">This may be due to incorrect network settings or outdated firmware. Reconnect the printer to your Wi-Fi using the control panel and ensure your router is working properly.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                      How do I fix paper jams in my Samsung printer?

                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Turn off the printer, open all access doors, and gently remove any stuck paper. Avoid tearing it. Check the rollers for debris or misaligned sheets.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                     Why is my Samsung printer printing blank pages?

                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Blank prints could mean low ink, empty toner, or a clogged printhead. Try running a cleaning cycle or replacing the toner/ink cartridge.

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                      What does the error code “U1-2320” mean on my Samsung printer?

                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">This error usually relates to internal hardware or communication failure. Restart the printer and, if needed, reinstall drivers or contact Samsung support.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        How do I update drivers for my Samsung printer?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Visit Samsung’s official support page, enter your printer model, and download the latest drivers compatible with your operating system. Install and restart your system.
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
