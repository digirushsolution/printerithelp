@extends('layouts.app')

@section('content')
    <section class="banner_hp_printing">
        <div class="container main-box">
            <div class="heading-box">Are You Facing – Lexmark Printer Driver Issue?</div>

            <div class="row">
                <!-- Step Form -->
                <div class="col-lg-7">
                    <div class="step-indicator mb-4">
                        <div id="step1" class="step active">1</div>
                        <div id="line1" class="line"></div>
                        <div id="step2" class="step">2</div>
                        <div class="line"></div>
                        <div id="step3" class="step">3</div>
                    </div>

                    <div id="step-one" class="question-box">
                        <h5 class="text-center fw-bold mb-4">Select Your <span style="color:#007bba;">HP</span> Printer
                            Series</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Desk Jet" class="form-check-input me-2">
                                    Desk Jet
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Envy Series" class="form-check-input me-2">
                                    Envy Series
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Tango" class="form-check-input me-2"> Tango
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Design Jet" class="form-check-input me-2">
                                    Design Jet
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Other" class="form-check-input me-2"> Other
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Office Jet" class="form-check-input me-2">
                                    Office Jet
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Laser Jet" class="form-check-input me-2">
                                    Laser Jet
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Page Wide" class="form-check-input me-2">
                                    Page Wide
                                </label>
                                <label class="radio-box">
                                    <input type="radio" name="series" value="Smart Tank" class="form-check-input me-2">
                                    Smart Tank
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

                        <!-- Step 2: User Details -->
                        <div id="step-two" class="form-box d-none">
                            <h5 class="text-center fw-bold mb-4">Enter Your Details</h5>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Enter your Email">
                            </div>
                            <div class="input-group mb-3">
                                <select class="form-select" style="max-width: 100px;">
                                    <option selected>+1 US</option>
                                    <option value="+91">+91 IN</option>
                                    <option value="+44">+44 UK</option>
                                </select>
                                <input type="text" class="form-control" placeholder="Enter Your Phone no.">
                            </div>
                            <div class="text-center">
                                <button class="common_btn">Submit</button>
                            </div>
                        </div>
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
                <div class="col-lg-6 col-md-6">
                    <div class="about_img">
                        <img src="{{ asset('public/assets/images/installation_printer2.jpg') }}" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 ">
                    <h2>Lexmark Printer</h2>
                    <p>Are you looking for reliable solutions for your Lexmark printer? At Printer IT Help, we provide end-to-end support, from installation and driver updates to resolving printing errors and Wi-Fi connectivity issues. Whether your Lexmark printer is offline, jammed, or displaying an unknown error code, our experts provide fast, step-by-step guidance to help you resolve the issue quickly and efficiently. Trust our team for reliable service that gets your Lexmark printer up and running smoothly and efficiently without any stress or downtime.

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
                    <h2>Contact for Lexmark Printer Assistance</h2>
                    <p>Need immediate support with your Lexmark printer? Contact our dedicated Lexmark printer helpline for quick and practical solutions. Whether you have problems with setup, driver installation, wireless connectivity, or print quality, our experienced support team is ready to assist you. We provide step-by-step guidance to solve even the most complex printer problems, so you can get back to work without unnecessary delays. Don't let technical problems hinder your work—contact us today for professional, hassle-free Lexmark printer support you can rely on.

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
                <p>We provide full-service support for Lexmark printers, including installation, driver updates, error resolution, wireless setup, regular maintenance, and troubleshooting to ensure smooth and efficient performance of the printer.


</p>
            </div>
            <div class="row pt-lg-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Lexmark Printer Driver Support
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Ensure your Lexmark printer works without interruption by keeping its drivers up to date. We help you identify, download, and install the correct driver for your specific model and operating system. Whether a new installation or an update, our expert support helps prevent compatibility issues and improve your printer's speed and performance.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-sm-0">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Lexmark Wireless Printer Setup
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black  text-center">
                               Setting up a Lexmark wireless printer can be tricky—but we make it easy. Our team will help you connect your printer to a secure Wi-Fi network, configure wireless settings, and test connectivity. Enjoy cable-free printing on all devices with a reliable, intuitive setup tailored to your network environment and printer model.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3 mt-lg-0">

                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Lexmark Printer Installation Help
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black  text-center">Got a new Lexmark printer? We'll handle setup from start to finish. Our step-by-step support ensures quick and error-free installation, including driver setup, software configuration, and alignment testing. Get your printer ready to use immediately—whether you're connecting via USB, Wi-Fi, or the network.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">

                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black  text-center">Fix Lexmark Printer Errors
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Error messages can disrupt your workflow—but we're here to resolve them quickly. From paper jams and spooler errors to hardware failures and code issues, our team identifies the cause and walks you through the solution. Count on us to get your Lexmark printer back up and running quickly and efficiently.

                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Lexmark Printer Offline Issues

</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">If your Lexmark printer appears to be offline, don't worry—we can help you resolve this issue. Our experts troubleshoot network issues, driver problems, and system settings that may be preventing your printer from communicating. We'll reconnect it to your system and ensure stable, uninterrupted printing for both wired and wireless configurations.


                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12 mt-3">
                    <div class="service_clr_card2">
                        <div class="solu_title">
                            <h3 class="text-black text-center">Routine Maintenance for Lexmark Printers
</h3>
                        </div>
                        <div class="solu_description">
                            <p class="text-black text-center">Avoid costly repairs with regular maintenance. We offer cleaning, firmware updates, printhead checks and hardware inspections to extend the life of your Lexmark printer and improve its print quality. Regular servicing keeps your device running efficiently, minimising errors and ensuring consistent performance for both personal and business printing needs.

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
                <h2>Why Choose Lexmark Printers?</h2>
                <p>Lexmark printers are built for speed, reliability, and advanced performance. Whether for personal use or demanding office tasks, these printers offer sharp print quality, energy efficiency, and strong security features. Their intuitive software integration and durable hardware ensure long-term value and minimal downtime. From wireless functionality to professional-quality output, Lexmark is the go-to trusted solution. At Printer IT Help, we suggest Lexmark to customers who need dependable printing solutions that produce solid results and durability.
</p>
            </div>
        </div>
    </section>

    <!-- faq schema for lexmark-printer  10oct,25 -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Why is my Lexmark printer offline?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This may be due to a lost network connection or incorrect location of the printer. Reconnect your printer and restart both the printer and PC."
      }
    },
    {
      "@type": "Question",
      "name": "How can I fix the Lexmark printer error code 1203?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This usually indicates a cartridge problem. Remove the cartridge, clean the contacts and reinsert them. If that doesn't work, try resetting the printer."
      }
    },
    {
      "@type": "Question",
      "name": "Why is my Lexmark printer not printing black ink?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "This could be due to low toner, clogged nozzles, or a driver problem. Clean the printhead and check for any pending driver updates."
      }
    },
    {
      "@type": "Question",
      "name": "How do I reset my Lexmark printer to factory settings?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Open the printer menu, go to Settings and select 'Restore Factory Defaults'. Confirm the reset to clear all custom settings."
      }
    },
    {
      "@type": "Question",
      "name": "Where can I download Lexmark printer drivers?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Visit the official Lexmark website, enter your printer model, and download the latest driver compatible with your operating system."
      }
    }
  ]
}
</script>


    <section class="accordian_services py_8">
        <div class="container">
            <div class="heading_frequently">
                <h2>Frequently Asked Questions – Lexmark Printers
</h2>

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
                                     Why is my Lexmark printer offline?

                                    </button>
                                </h2>
                                <div id="flush-collapse1" class="accordion-collapse collapse show"
                                    data-bs-parent="#faqAccordion" style="">
                                    <div class="accordion-body text-black">This may be due to a lost network connection or incorrect location of the printer. Reconnect your printer and restart both the printer and PC.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false"
                                        aria-controls="flush-collapse2">
                                      How can I fix the Lexmark printer error code 1203?

                                    </button>
                                </h2>
                                <div id="flush-collapse2" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">This usually indicates a cartridge problem. Remove the cartridge, clean the contacts and reinsert them. If that doesn't work, try resetting the printer.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false"
                                        aria-controls="flush-collapse3">
                                       Why is my Lexmark printer not printing black ink?


                                    </button>
                                </h2>
                                <div id="flush-collapse3" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">This could be due to low toner, clogged nozzles, or a driver problem. Clean the printhead and check for any pending driver updates.

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false"
                                        aria-controls="flush-collapse4">
                                   How do I reset my Lexmark printer to factory settings?

                                    </button>
                                </h2>
                                <div id="flush-collapse4" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Open the printer menu, go to Settings and select "Restore Factory Defaults". Confirm the reset to clear all custom settings.
</div>
                                </div>
                            </div>
                            <div class="accordion-item bg-light">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-medium text-black" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false"
                                        aria-controls="flush-collapse5">
                                     Where can I download Lexmark printer drivers?

                                    </button>
                                </h2>
                                <div id="flush-collapse5" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-black">Visit the official Lexmark website, enter your printer model, and download the latest driver compatible with your operating system.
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
