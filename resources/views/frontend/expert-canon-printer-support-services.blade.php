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
                                        <input type="radio" name="series" value="E-Series" class="form-check-input me-2">  E-Series

                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="G-Series" class="form-check-input me-2">G-Series
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="GM-Series" class="form-check-input me-2"> GM-Series
                                    </label>
                                    <label class="radio-box">
                                        <input type="radio" name="series" value="GX- Series" class="form-check-input me-2">GX- Series
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="MG-Series" class="form-check-input me-2">MG-Series
                                    </label>
                                          <label class="radio-box">
                                        <input type="radio" name="series" value="Pro-Series" class="form-check-input me-2">    Pro-Series
                                    </label>
                                   
                                </div>
                                <div class="col-md-6">
                                       <label class="radio-box">
                                        <input type="radio" name="series" value="MX-Series" class="form-check-input me-2">MX-Series
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="TR-Series" class="form-check-input me-2">TR-Series
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="TS-Series" class="form-check-input me-2">TS-Series
                                    </label>
                                         <label class="radio-box">
                                        <input type="radio" name="series" value="iB-Series" class="form-check-input me-2"> iB-Series
                                    </label>
                                             <label class="radio-box">
                                        <input type="radio" name="series" value="iX-Series" class="form-check-input me-2">iX-Series
                                    </label>
                              <label class="radio-box">
                                        <input type="radio" name="series" value="Other" class="form-check-input me-2">Other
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
                                            <input type="radio" name="brand" value="Canon Printer Offline" class="form-check-input me-2" checked> Canon Printer Offline
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Not Printing" class="form-check-input me-2"> 
                                                 Canon Printer Not Printing
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Paper Jam" class="form-check-input me-2"> 
                                                                        Canon Printer Paper Jam
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Setup Issue" class="form-check-input me-2" checked>
                                                                        Canon Printer Setup Issue
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Driver" class="form-check-input me-2"> 
                                                                        Canon Printer Driver
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Issue After Windows Update" class="form-check-input me-2"> 
                                                                        Canon Printer Issue After Windows Update
                                                                    
                                        </label>
                                    </div>
                                      <div class="col-md-6 ">
                                       
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Not Connecting to Wifi" class="form-check-input me-2"> 
                                                                       
                                                                        Canon Printer Not Connecting to Wifi
                                                                    
                                                                    
                                        </label>
                                        <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Job Stuck in Queue" class="form-check-input me-2"> Canon Printer Job Stuck in Queue      
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value=" Canon Printer in error State" class="form-check-input me-2"> 
                                                                        Canon Printer in error State
                                                                          
                                                                    
                                        </label>
                                                 <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Other Issues" class="form-check-input me-2"> 
                                                                      
                                                                        Canon Printer Other Issues
              
                                        </label>
                                         <label class="radio-box me-3">
                                            <input type="radio" name="brand" value="Canon Printer Code Error and Messages" class="form-check-input me-2" checked>                                                          
                                                                        Canon Printer Code Error and Messages
                                                                    
                                                                    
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
                        <img src="{{ asset('public/assets/images/canon_printer2.jpg') }}" alt="install canon printer">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <h2>Why Choose Printer IT Help for Canon Printer Support?</h2>
                    <p>Printer IT Help provides professional and reliable Canon printer support for home and business users.
                        Our team of experienced technicians can help you with any Canon printer installation,
                        troubleshooting, or maintenance issues. We ensure that your Canon printer runs smoothly and without
                        interruptions by providing top-quality service.
                    </p>
                    <p>Our support includes step-by-step installation guidance to install your Canon printer precisely so it
                        can integrate well with other devices. If you face problems, call our experts for quick, effective
                        troubleshooting. Moreover, your Canon printer support phone number is available 24/7, and you can
                        get dedicated assistance whenever you want.
                        Choose us for our expertise, prompt service, and commitment to customer satisfaction. Trust Printer
                        IT Help to keep your Canon printer running smoothly for a hassle-free printing experience.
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
                    <a href="{{url('service/'. $isue->slug)}}">
                        <div class="issue-box">
                            <img src="{{ asset('public/'. $isue->icon) }}" alt=""
                                class="support_icon">
                            <a href="#" class="services_main_under"> {{$isue->service_name}}</a>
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
                    <h2>Comprehensive Canon Printer Troubleshooting and Maintenance</h2>
                    <p>At Printer IT Help, we specialize in providing detailed services on Canon printer troubleshooting and
                        maintenance so that they do not create problems for home and business users. If your Canon printer
                        is making errors, having connectivity issues, or performing slowly, our experts will promptly
                        resolve the issues to get your printer back on track.
                    </p>
                    <p>For committed help with any Brother printer issue, call our Support Number at [Toll-Free Number]. Do
                        you require immediate assistance? Use the website's Live Chat Assistance tool to speak with one of
                        our experts. Our <a href="{{ route('brother-printer-support') }}">Brother Printer Online
                            Support</a> is also available to provide you with quick and effective solutions from the comfort
                        of your home or office. Contact us through our social media channels for prompt responses and
                        effective fixes. We are dedicated to offering the most excellent support for Brother printers.
                    </p>

                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/canon_printer3.jpg') }}" alt="canon printer support">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our_services_main py_8">
        <div class="container">
            <div class="services_main">
                <h2> Step-by-Step Guidance to Install Your Canon Printer</h2>
                <p> Here is a step-by-step guide on installing your Canon printer quickly and efficiently, with a smooth
                    installation process and quick functionality. Follow these steps for a practical installation
                    experience.
                </p>
            </div>

            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Preparing for Canon Printer Installation</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Before you start the installation, ensure you have all the
                                necessary components, including the Canon printer, installation CD, power cable, and
                                connection cables (USB or Wi-Fi).
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Connecting Your Canon Printer</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Connect the Canon printer to your computer for USB
                                installation using the provided USB cable. For wireless setup, follow the Wi-Fi setup
                                instructions in your printer manual to connect it to your network.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Installing Printer Drivers</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Download the latest Canon printer drivers from the official
                                Canon website or use the installation CD. Run the installation wizard to ensure your Canon
                                printer is compatible with your computer.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Testing the Printer Setup</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Once installed, test the printer by printing a test page.
                                This helps ensure that everything is connected properly and that your Canon printer
                                functions correctly.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Troubleshooting Common Installation Issues</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">If your Canon printer doesn’t work immediately, check for
                                common issues such as incorrect driver installation or connectivity problems. Our Canon
                                printer support phone number is available to assist with troubleshooting.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center"> Continuous Support and Assistance</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">You can contact our Canon printer support team for
                                installation queries or additional setup assistance. We are available 24/7 to resolve your
                                issue quickly and efficiently.
                                Contact Printer IT Help today for hassle-free Canon printer installation and expert support!

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main_section py_8" style="background-image: url(public/assets/images/canon_printer4.jpg);">
        <div class="container">
            <div class="main_content_under">
                <h2>Install Your Canon Printer in No Time with Our Professional Help!</h2>
                <p>Get your Canon printer installed quickly and efficiently with expert help from Printer IT Help. Our team
                    provides step-by-step guidance for seamless setup, ensuring optimal performance with ease.</p>
            </div>
        </div>
    </section>

    <!-- //faq schema for expert canon 10Oct,25 -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do I install my Canon printer with Printer IT Help?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Printer IT Help guides you through the steps of installing a Canon printer. Our experts ensure smooth installation for both USB and wireless connections."
      }
    },
    {
      "@type": "Question",
      "name": "My Canon printer is not printing. What should I do?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If your Canon printer fails to print, call Printer IT Help for troubleshooting. We will help you to identify common problems such as connectivity, ink, or driver issues."
      }
    },
    {
      "@type": "Question",
      "name": "Can I get phone support to help with my Canon printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Reach Printer IT Help at our dedicated Canon printer support phone number to get urgent help for any issue or printer-related query."
      }
    },
    {
      "@type": "Question",
      "name": "Can the Printer IT Help resolve connection issues with my Canon printer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The Printer IT Help can provide quality support to solve the Canon printer's connectivity issue involving Wi-Fi setup or network configurations."
      }
    },
    {
      "@type": "Question",
      "name": "What kind of printer maintenance services does Printer IT Help offer for Canon printer companies?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Printer IT Help services include regular checks, software upgrading, and troubleshooting services to keep your Canon Printer going optimally."
      }
    }
  ]
}
</script>

    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently asked Questions</h2>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <div class="img_accodian">
                        <img src="{{ asset('public/assets/images/canon_printer5.jpg') }}"
                            alt="canon printer support phone number">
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
                                        How do I install my Canon printer with Printer IT Help?
                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">Printer IT Help guides you through the steps of
                                        installing a Canon printer. Our experts ensure smooth installation for both USB and
                                        wireless connections.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                        My Canon printer is not printing. What should I do?
                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">If your Canon printer fails to print, call
                                        Printer IT Help for troubleshooting. We will help you to identify common problems
                                        such as connectivity, ink, or driver issues.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                        Can I get phone support to help with my Canon printer?
                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Reach Printer IT Help at our dedicated Canon
                                        printer support phone number to get urgent help for any issue or printer-related
                                        query.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                        Can the Printer IT Help resolve connection issues with my Canon printer?
                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">The Printer IT Help can provide quality support
                                        to solve the Canon printer's connectivity issue involving Wi-Fi setup or network
                                        configurations.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                        What kind of printer maintenance services does Printer IT Help offer for Canon
                                        printer companies?
                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Printer IT Help services include regular checks,
                                        software upgrading, and troubleshooting services to keep your Canon Printer going
                                        optimally.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
