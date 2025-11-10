<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $metatitle ?? 'PrinterItHelp')</title>
    <meta name="description" content="@yield('description', $metaDescription ?? 'PrinterItHelp provides IT-related solutions, offering expert advice, troubleshooting, and printer help services. Explore our wide range of IT services for businesses and individuals.')">
    <meta name="keywords" content="@yield('keywords', $metaKeywords ?? 'IT services, printer help, troubleshooting, printer repair, IT support, tech solutions')">
    <meta name="author" content="PrinterItHelp Team">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <meta property="og:title" content="{{ $metatitle ?? 'PrinterItHelp' }}">
    <meta property="og:description"
        content="{{ $metaDescription ?? 'PrinterItHelp provides IT-related solutions, offering expert advice, troubleshooting, and printer help services. Explore our wide range of IT services for businesses and individuals.' }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('public/assets/images/png/og-image.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    <meta name="send-otp-url" content="{{ url('/send-otp') }}">
    <meta name="verify-otp-url" content="{{ url('/verify-otp') }}">

    <meta name="send-otp-service" content="{{ route('sendOtpService') }}">
    <meta name="verify-otp-service" content="{{ route('verifyService') }}">
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-P85S95CC');
    </script>
    <!-- End Google Tag Manager -->
    <style>
        #toast-container>.toast {
            background-color: #51A351 !important;
            color: #fff !important;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            font-weight: bold;
            opacity: 1 !important;
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WBXQRHK0TH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-WBXQRHK0TH');
    </script>

    <meta name="google-site-verification" content="gucpAlq0x_fS-n9S8DmOa15trzwLn7mx0u4Ven1HE4s" />

    <meta name="msvalidate.01" content="E19DEA7C98146D53281BE3022CCEA861" />

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    <!-- Favicon for the website -->
    <link rel="shortcut icon" href="{{ asset('public/assets/images/png/favicon.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <link rel="canonical" href="{{ url()->full() }}">
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>

    @yield('heads')
    <style>
        #contacts-list {
            overflow-y: auto;
            width: 300px;
            height: 500px;
            background-color: #ECECEC;
            border-radius: 0.75rem;
            border: 1px solid #D4D4D4;
            font-family: 'Inter';

        }

        #contacts-list h2 {
            padding: 20px;
        }

        .contact-container {

            height: 50px;
            display: flex;
            padding: 5px 0;
            cursor: pointer;
            border-bottom: 1px solid #D4D4D4;
        }

        .contact-container:hover {
            background-color: #007DF9;
            color: #fff;
            font-weight: bold;
        }

        .contact-name {
            padding: 0 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
        }

        /* toaster message */
        #toast-container>.toast {
            background-color: #51A351 !important;
            color: rgb(247, 247, 247) !important;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            font-weight: bold;
            opacity: 1 !important;
        }

        /*----------cart section-------------*/
        section.cart_section .card-shadow {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        section.cart_section .check-icon {
            color: #00b894;
        }

        section.cart_section.chat-btn {

            background: white;
            color: #0d6efd;
        }

        section.cart_section.chat-btn:hover {
            background: #0d6efd;
            color: white;
        }

        .checkout_btn button {
            border: none;
        }

        section.cart_section img {
            width: 100%;
            max-width: 24px;
        }

        /* Optional: override icon colors */
    </style>

    <!-- //organization schema code 10oct,25 -->
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Printer IT Help",
  "url": "https://printerithelp.com/",
  "logo": "https://printerithelp.com/public/assets/images/png/page-logo.png",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "",
      "contactType": "technical support",
      "email": "contact@printerithelp.com",
      "areaServed": "US",
      "availableLanguage": "en"
    }
  ]
}
</script>
</head>

<body>

    <script src="//code.jivosite.com/widget/lXd20BXaXQ" async></script>


    <!-- Google Tag Manager (noscript) 03oct,25-->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P85S95CC" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    @include('includes.header')

    @yield('content')

    @include('includes.footer')
    <!-- modal -->

    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="form_banner modal_form">
                    @include('frontend.forms.services_form', [
                        'service' => 'canon_service',
                        'page' => 'CANON',
                    ])
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel2">Modal 2</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Hide this modal and show the first with the button below.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" data-bs-target="#exampleModalToggle" data-bs-toggle="modal"
                        data-bs-dismiss="modal">Back to first</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Files -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });
    </script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="public/assets/js/inqueryform.js"></script>

    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nextBtn = document.getElementById('nextBtnservice');
            const selectedSeriesInput = document.getElementById('selected-series');
            const form = document.getElementById('series-form');
            const submitBtn = document.getElementById('submitBtninqueryservice');

            // Step 8 → Step 9
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedSeries = document.querySelector('input[name="series"]:checked');
                if (!selectedSeries) {
                    alert("Please select a printer series.");
                    return;
                }

                selectedSeriesInput.value = selectedSeries.value;

                document.getElementById('step-eight').classList.add('d-none');
                document.getElementById('step-nine').classList.remove('d-none');

                document.getElementById('step8').classList.remove('active');
                document.getElementById('step9').classList.add('active');
            });

            // Step 9 → AJAX Submit → Step 10
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                submitBtn.disabled = true;
                submitBtn.innerText = "Submitting...";

                const formData = new FormData(form);
                const url = form.action;

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) return response.json().then(err => Promise.reject(err));
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            document.getElementById('step-nine').classList.add('d-none');
                            const step3 = document.createElement('div');
                            step3.id = 'step-ten';
                            step3.classList.add('text-center');
                            step3.innerHTML =
                                `<h5 class="fw-bold">Thank you! Your inquiry has been submitted.</h5>`;
                            document.querySelector('.col-lg-7').appendChild(step3);

                            document.getElementById('step9').classList.remove('active');
                            document.getElementById('step10').classList.add('active');
                        }
                    })
                    .catch(error => {
                        // Clear previous phone error
                        document.getElementById('phone-error').textContent = '';
                        document.getElementById('email-error').textContent = '';

                        if (error.errors) {
                            if (error.errors.phone) {
                                document.getElementById('phone-error').textContent = error.errors.phone[
                                    0];
                            }
                            if (error.errors.email) {
                                document.getElementById('email-error').textContent = error.errors.email[
                                    0];
                            }
                        } else if (error.error) {
                            // Custom validation error from server (e.g., Numverify check)
                            document.getElementById('phone-error').textContent = error.error;
                        } else {
                            // Fallback error
                            document.getElementById('phone-error').textContent =
                                "Something went wrong. Please try again.";
                        }

                        submitBtn.disabled = false;
                        submitBtn.innerText = "Submit";
                    });

            });
        });


        document.addEventListener('DOMContentLoaded', function() {

            const nextToSeries = document.getElementById('nextToSeries');
            const nextBtn = document.getElementById('nextBtn');
            const selectedBrandInput = document.querySelector('input[name="brand"]:checked');
            const selectedSeriesInput = document.getElementById('selected-series');
            const selectedBrandHidden = document.getElementById('selected-brand');
            const form = document.getElementById('series-form');
            const submitBtn = document.getElementById('submitBtninqueryservice');

            // Step 0 → Step 1
            nextToSeries.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedserice = document.querySelector('input[name="series"]:checked');


                // Update heading & hidden input
                selectedSeriesInput.value = selectedserice.value;

                // Move to Step 1
                document.getElementById('step-zero').classList.add('d-none');
                document.getElementById('step-one').classList.remove('d-none');
                document.getElementById('step1').classList.remove('active');
                document.getElementById('step2').classList.add('active');
            });


            // Step 1 → Step 2
            nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const selectedbrand = document.querySelector('input[name="brand"]:checked');

                selectedBrandHidden.value = selectedbrand.value;
                document.getElementById('step-one').classList.add('d-none');
                document.getElementById('step-two').classList.remove('d-none');
                document.getElementById('step2').classList.remove('active');
                document.getElementById('step3').classList.add('active');
            });

            // Step 2 → Submit → Step 3
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                submitBtn.disabled = true;
                submitBtn.innerText = "Submitting...";

                const formData = new FormData(form);
                const url = form.action;

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) return response.json().then(err => Promise.reject(err));
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            document.getElementById('step-two').classList.add('d-none');
                            const step3 = document.createElement('div');
                            step3.id = 'step-three';
                            step3.classList.add('text-center');
                            step3.innerHTML =
                                `<h5 class="fw-bold">Thank you! Your inquiry has been submitted.</h5>`;
                            document.querySelector('.col-lg-7').appendChild(step3);

                            document.getElementById('step3').classList.remove('active');
                            document.getElementById('step4').classList.add('active');
                        }
                    })
                    .catch(error => {
                        console.log(error);
                        // Clear previous phone error
                        document.getElementById('phone-error').textContent = '';
                        document.getElementById('email-error').textContent = '';

                        if (error.errors) {
                            if (error.errors.phone) {
                                document.getElementById('phone-error').textContent = error.errors.phone[
                                    0];
                            }
                            if (error.errors.email) {
                                document.getElementById('email-error').textContent = error.errors.email[
                                    0];
                            }
                        } else if (error.error) {
                            // Custom validation error from server (e.g., Numverify check)
                            document.getElementById('phone-error').textContent = error.error;
                        } else {
                            // Fallback error
                            document.getElementById('phone-error').textContent =
                                "Something went wrong. Please try again.";
                        }

                        submitBtn.disabled = false;
                        submitBtn.innerText = "Submit";
                    });
            });
        });

        // new code of subscription popup 22oct,25
        const boxes = document.querySelectorAll('.popupBox');
        let currentIndex = 0;
        let isPaused = false; // <-- pause flag

        // Function to show popup
        function showPopup(index) {
            if (isPaused) return; // if paused, don't show anything

            boxes.forEach((box) => {
                box.style.display = 'none';
            });

            const currentBox = boxes[index];
            currentBox.style.display = 'block';
            currentBox.classList.add('show');

            // Hide automatically after 8s
            setTimeout(() => {
                currentBox.classList.remove('show');
                currentBox.style.display = 'none';
            }, 8000);
        }

        // When user clicks "X"
        boxes.forEach((box) => {
            const closeBtn = box.querySelector('button');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    box.classList.remove('show');
                    box.style.display = 'none';

                    // Pause for 40 seconds
                    isPaused = true;
                    setTimeout(() => {
                        isPaused = false;
                    }, 40000);
                });
            }
        });

        // Start popup rotation after 39 seconds
        setTimeout(() => {
            showPopup(currentIndex);

            setInterval(() => {
                if (!isPaused) {
                    currentIndex = (currentIndex + 1) % boxes.length;
                    showPopup(currentIndex);
                }
            }, 8000);
        }, 39000);


        document.addEventListener("DOMContentLoaded", function() {

            const yesBtn = document.getElementById("yesBtn");
            const noBtn = document.getElementById("noBtn");
            const yesResponse = document.getElementById("yesResponse");
            const noResponse = document.getElementById("noResponse");
            const buttonGroup = document.getElementById("buttonGroup");

            yesBtn.addEventListener("click", function() {
                yesResponse.style.display = "block";
                noResponse.style.display = "none";
                buttonGroup.style.display = "none";
            });

            noBtn.addEventListener("click", function() {
                noResponse.style.display = "block";
                yesResponse.style.display = "none";
                buttonGroup.style.display = "none";
            });
        });



        $(document).ready(function() {

            $('.slick-slider').slick({
                fade: true,
                speed: 1000,
                autoplay: true,
                autoplaySpeed: 3000,
                arrows: false,
                dots: true,
            });
        });
    </script>

    <script>
        $('.responsive').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 3,
            slidesToScroll: 2,
            responsive: [{
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    </script>

    <script>
        $('.testimonial').slick({
            dots: true,
            infinite: true,
            speed: 300,
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [{
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    </script>

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @elseif (session('error'))
            toastr.error("{{ session('error') }}");
        @elseif (session('info'))
            toastr.info("{{ session('info') }}");
        @elseif (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>



    <script>
        let allOpen = false;

        document.querySelectorAll('.toggle-btn').forEach(button => {
            button.addEventListener('click', () => {
                const allWrappers = document.querySelectorAll('.feature-wrapper');
                const allButtons = document.querySelectorAll('.toggle-btn');

                if (!allOpen) {
                    // Open all
                    allWrappers.forEach(wrapper => {
                        wrapper.style.height = wrapper.scrollHeight + 'px';
                        wrapper.addEventListener('transitionend', function setAutoHeight() {
                            wrapper.style.height = 'auto';
                            wrapper.removeEventListener('transitionend', setAutoHeight);
                        });
                    });
                    allButtons.forEach(btn => btn.textContent = "Hide More Features ▲");
                    allOpen = true;
                } else {
                    // Close all
                    allWrappers.forEach(wrapper => {
                        wrapper.style.height = wrapper.scrollHeight + 'px'; // Force recalc
                        requestAnimationFrame(() => {
                            wrapper.style.height = '0px';
                        });
                    });
                    allButtons.forEach(btn => btn.textContent = "Show More Features ▼");
                    allOpen = false;
                }
            });
        });
    </script>

    <!-- add -->

    <script></script>

    <!-- feedback users -->



    <script>
        $(document).ready(function() {
            $('.review-carousel').slick({
                dots: true,
                arrows: false,
                infinite: true,
                speed: 500,
                autoplay: true,
                autoplaySpeed: 3000,
                slidesToShow: 1,
                adaptiveHeight: true
            });
        });
    </script>


    <script></script>




    {{-- service form submit --}}
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function showMessage(el, message, cls = 'text-info') {
                el.removeClass('text-success text-danger text-info')
                    .addClass(cls)
                    .html(message)
                    .show();

                setTimeout(() => {
                    el.fadeOut(300, () => {
                        el.text('').removeClass(cls).show();
                    });
                }, 5000);
            }

            $('.inquiry-form').each(function() {
                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const successBox = form.find('.success-box');
                const errorBox = form.find('.ajax-error-box');
                const sendingStatus = form.find('.otp-send-status');
                const otpStatus = form.find('.otp-status');

                let isOtpVerified = false;
                let isPhoneValid = false;

                // Disable submit initially
                submitBtn.prop('disabled', true);

                function updateSubmitButtonState() {
                    submitBtn.prop('disabled', !(isOtpVerified && isPhoneValid));
                }

                // OTP SEND
                form.find('.email-input').on('blur', function() {
                    const email = $(this).val().trim();
                    const otpSection = form.find('.otp-section');

                    if (!email || form.data('otp-sent') === email) return;

                    sendingStatus
                        .html('<i class="fa fa-spinner fa-spin"></i> Sending OTP...')
                        .removeClass('text-danger text-success')
                        .show();

                    const sendOtpUrl = $('meta[name="send-otp-url"]').attr('content');

                    $.post(sendOtpUrl, {
                        email
                    }, function(res) {
                        form.data('otp-sent', email);
                        otpSection.removeClass('d-none');
                        otpStatus.hide().text('');
                        isOtpVerified = false;
                        updateSubmitButtonState();
                        showMessage(sendingStatus, res.message, 'text-success');
                    }).fail(function(xhr) {
                        const errors = xhr.responseJSON?.errors || {};
                        const msg = xhr.responseJSON?.message || 'Failed to send OTP.';

                        showMessage(sendingStatus, msg, 'text-danger');

                        if (errors.email) {
                            form.find('.email-input').addClass('is-invalid');
                            form.find('.email-input').siblings('.invalid-feedback').text(
                                errors.email[0]).show();
                        } else {
                            form.find('.email-input').removeClass('is-invalid');
                            form.find('.email-input').siblings('.invalid-feedback').text('')
                                .hide();
                        }
                    });
                });

                // OTP VERIFY
                form.find('.verify-otp-btn').on('click', function() {
                    const email = form.find('.email-input').val().trim();
                    const otp = form.find('.otp-input').val().trim();

                    if (!otp) {
                        showMessage(otpStatus, 'Please enter OTP.', 'text-danger');
                        return;
                    }

                    const verifyOtpUrl = $('meta[name="verify-otp-url"]').attr('content');

                    $.post(verifyOtpUrl, {
                        email,
                        otp
                    }, function(res) {
                        showMessage(otpStatus, res.message, 'text-success');
                        isOtpVerified = true;
                        updateSubmitButtonState();
                    }).fail(function(xhr) {
                        const msg = xhr.responseJSON?.message || 'Invalid OTP.';
                        showMessage(otpStatus, msg, 'text-danger');
                        isOtpVerified = false;
                        updateSubmitButtonState();
                    });
                });

                // FORM SUBMIT
                form.on('submit', function(e) {
                    e.preventDefault();

                    const phoneInput = form.find('input[name="phone"]');
                    const phoneError = form.find('.phone-error');
                    const phoneVal = phoneInput.val().trim();

                    if (!isOtpVerified) {
                        showMessage(otpStatus, 'Please verify your email OTP before submitting.',
                            'text-danger');
                        return;
                    }

                    errorBox.addClass('d-none').text('');
                    phoneError.text('').addClass('d-none');
                    phoneInput.removeClass('is-invalid');

                    // Validate phone number
                    if (!/^\d{10}$/.test(phoneVal)) {
                        isPhoneValid = false;
                        updateSubmitButtonState();
                        phoneError.text('Please enter a valid 10-digit phone number.').removeClass(
                            'd-none');
                        phoneInput.addClass('is-invalid');
                        submitBtn.text('Enquire Now');
                        return;
                    } else {
                        isPhoneValid = true;
                        updateSubmitButtonState();
                    }

                    const formData = form.serialize();
                    submitBtn.text('Submitting...');
                    successBox.text('').hide();
                    form.find('.invalid-feedback').text('');
                    form.find('.form-control, .form-select').removeClass('is-invalid');

                    $.post(form.attr('action'), formData)
                        .done(function(res) {
                            toastr.success(res.message || 'Form submitted successfully.');
                            form[0].reset();
                            form.find('.otp-section').addClass('d-none');
                            otpStatus.hide().text('');
                            form.removeData('otp-sent');
                            isOtpVerified = false;
                            isPhoneValid = false;
                            updateSubmitButtonState();
                            errorBox.addClass('d-none').text('');
                            submitBtn.text('Enquire Now');
                            submitBtn.prop('disabled', true);
                        })
                        .fail(function(xhr) {
                            submitBtn.text('Enquire Now');
                            errorBox.addClass('d-none').text('');

                            const response = xhr.responseJSON;

                            if (xhr.status === 422) {
                                if (response.errors) {
                                    let allMessages = '';
                                    $.each(response.errors, function(field, msgs) {
                                        const input = form.find(`[name="${field}"]`);
                                        input.addClass('is-invalid');
                                        input.siblings('.invalid-feedback').text(msgs[
                                            0]);
                                        allMessages += msgs[0] + '<br>';
                                    });
                                    errorBox.removeClass('d-none').html(allMessages);
                                } else if (response.error) {
                                    // ✅ This block handles single error messages
                                    errorBox.removeClass('d-none').html(response.error);
                                    toastr.error(response.error);

                                    if (response.error.toLowerCase().includes('phone')) {
                                        phoneInput.addClass('is-invalid');
                                        phoneError.text(response.error).removeClass('d-none');
                                    }
                                }
                            } else {
                                const msg = response?.message ||
                                    'Something went wrong. Please try again.';
                                errorBox.removeClass('d-none').text(msg);
                                toastr.error(msg);
                            }
                        });
                });

                // Reset validation on input change
                form.find('.form-control, .form-select').on('input change', function() {
                    $(this).removeClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text('');
                    errorBox.addClass('d-none').text('');

                    if ($(this).attr('name') === 'phone') {
                        const phoneVal = $(this).val().trim();
                        isPhoneValid = /^\d{10}$/.test(phoneVal);
                        updateSubmitButtonState();
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            const form = $('#series-form');
            const sendingStatus = form.find('.sending-status');
            const otpStatus = form.find('.otp-status');
            let isOtpVerified = false;

            // ❗ Disable submit button initially using .common_btn
            form.find('.common_btn').prop('disabled', true);

            function showMessage(el, msg, className) {
                el.removeClass('text-danger text-success')
                    .addClass(className)
                    .text(msg)
                    .show();

                // Automatically hide the message after 5 seconds
                setTimeout(() => {
                    el.fadeOut();
                }, 5000);
            }

            function updateSubmitButtonState() {
                // ✅ Enable/Disable based on OTP verification
                form.find('.common_btn').prop('disabled', !isOtpVerified);
            }

            // OTP SEND on blur
            form.find('.inputEmail').on('blur', function() {
                const email = $(this).val().trim();
                const otpSection = form.find('.otp-section');

                if (!email || form.data('otp-sent') === email) return;

                sendingStatus
                    .html('<i class="fa fa-spinner fa-spin"></i> Sending OTP...')
                    .removeClass('text-danger text-success')
                    .show();

                const sendOtpUrl = $('meta[name="send-otp-service"]').attr('content');

                $.post(sendOtpUrl, {
                    email
                }, function(res) {
                    form.data('otp-sent', email);
                    otpSection.removeClass('d-none');
                    otpStatus.hide().text('');
                    isOtpVerified = false;
                    updateSubmitButtonState();
                    showMessage(sendingStatus, res.message, 'text-success');
                }).fail(function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    const msg = xhr.responseJSON?.message || 'Failed to send OTP.';
                    showMessage(sendingStatus, msg, 'text-danger');

                    if (errors.email) {
                        form.find('.inputEmail').addClass('is-invalid');
                        form.find('.inputEmail').siblings('.invalid-feedback').text(errors.email[0])
                            .show();
                    } else {
                        form.find('.inputEmail').removeClass('is-invalid');
                        form.find('.inputEmail').siblings('.invalid-feedback').text('').hide();
                    }
                });
            });

            // OTP VERIFY
            form.find('.verify-otp-btn').on('click', function() {
                const email = form.find('.inputEmail').val().trim();
                const otp = form.find('.otp-input').val().trim();

                if (!otp) {
                    showMessage(otpStatus, 'Please enter OTP.', 'text-danger');
                    return;
                }

                const verifyOtpUrl = $('meta[name="verify-otp-service"]').attr('content');

                $.post(verifyOtpUrl, {
                    email,
                    otp
                }, function(res) {
                    showMessage(otpStatus, res.message, 'text-success');
                    isOtpVerified = true;
                    updateSubmitButtonState();
                }).fail(function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Invalid OTP.';
                    showMessage(otpStatus, msg, 'text-danger');
                    isOtpVerified = false;
                    updateSubmitButtonState();
                });
            });
        });
    </script>



</body>

</html>
