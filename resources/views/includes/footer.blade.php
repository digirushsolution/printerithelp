<!-- ===========================<><><><><><><><><><><><><><><><><>============================ -->



<footer class="footer_bg_img position-relative py_8 pb-4">
    <div class="footer_bg_layer z-0 pointer_events"></div>
    <div class="container position-relative z-1">
        <div class="row ">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="footer_logo">
                    <a href="{{ route('home') }}"><img src="{{ asset('public/assets/images/png/page-logo.png') }}"
                            alt="page-logo"></a>
                </div>
                <p>Printer IT Help offers expert support for HP, Epson, Brother, and Canon printers. We ensure seamless
                    solutions for home and business users, from setup to troubleshooting and maintenance. Focus on what
                    matters while we handle your printer needs!</p>
                <div class="d-lg-flex gap-3 d-none social_icons_print">
                    <a href="https://www.instagram.com/printerithelp/"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/printerithelp"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.youtube.com/@PrinterITHelp"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://x.com/printer_it_help"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <ul class="services_foot left_me p-0 m-0">
                    <li class="text-white fs_22 fw-medium mb-2">Our Services</li>
                    <li><a href="{{route('hp-printer')}}">HP Printer Support</a></li>
                    <li><a href="{{route('expert-canon-printer-support-services')}}">Canon Printer Support</a></li>
                    <li><a href="{{route('epson-printer')}}">Epson Printer Support</a></li>
                    <li><a href="{{ route('samsung-printer') }}">Samsung Printer Support</a></li>

                    <li><a href="{{route('brother-printer-support')}}">Brother Printer Support</a></li>
                    <li><a href="{{ route('lexmark-printer') }}">Lexmark Printer Support</a></li>
                    <li><a href="{{route('printer-installation-troubleshooting-service')}}">Installation &
                            Troubleshooting</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <ul class="services_foot p-0 m-0 left_me">
                    <li class="text-white fs_18 fw-medium mb-2">Quick Links</li>
                    <li><a href="{{route('blog.list')}}">Blog</a></li>
                    <li><a href="{{route('vlogs')}}">Vlogs</a></li>
                </ul>
                <ul class="services_foot p-0 m-0 left_me">
                    <li class="text-white fs_18 fw-medium mb-2">Subscription</li>
                    <li><a href="{{route('plan')}}">Plans</a></li>

                </ul>
                <ul class="services_foot p-0 m-0 left_me">
                    <li class="text-white fs_18 fw-medium mb-2">Company Details</li>
                    <li><a href="{{ route('about.show') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Get Support</a></li>

                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 mt-3 mt-sm-0">
                <p class="text-white fs_18 fw-medium mb-2">Contact Us</p>
                {{-- <div class="d-flex gap-3 align-items-center pe-lg-5">
                    <img src="{{ asset('public/assets/images/png/location-pin.png') }}" alt="location-pin"
                        class="mail_icon">
                    <div>
                        <p class="text-white fw-medium fs_18 mb-0">Location</p>
                        <a href="javascript:void(0)" class="text-white fs_16 fw-normal">Lorem,
                            ipsum dolor.</a>
                    </div>
                </div> --}}
                <div class=" gap-3 align-items-center mt-3">

                    <div>
                        <img src="{{ asset('public/assets/images/png/email.png') }}" alt="mail-icon"
                            class="mail_icon me-2">
                        <span> <a href="mailto:contact@printerithelp.com"
                                class="text-white fs_16 fw-normal">contact@printerithelp.com</a></span>

                    </div>
                    <div class="mobile mt-3">

                        <a href="tel:+1 8887684709" class="text-white fs_16 fw-normal"><i
                                class="fa-solid fa-phone me-2"></i>+1 8887684709</a>
                    </div>
                    <div class="mobile mt-3">
                        <p class="text-white fs_16 fw-normal"> <i class="fa-solid fa-location-dot me-2"></i>1521 Concord
                            Pike Wilmington, DE 19803</a></p>

                    </div>
                </div>

                <h6 class="fw-bold mt-4 text-white">Subscribe Now</h6>
                <p>Don’t miss our future updates! Get Subscribed Today!</p>
               <form id="subscribeForm" action="{{ route('subscribed') }}" class="d-flex" method="POST">
    @csrf
    <div class="d-flex flex-column w-100 me-2">
        <input type="email" name="email" id="subscribeEmail" class="form-control me-2 p-2"
            placeholder="Your email">
        <small class="text-danger d-none" id="emailError"></small>
    </div>

    <button type="submit" id="subscribeBtn" class="btn btn-light text-white bt-sm p-2"
        style="height: 43px;">Subscribe</button>
</form>

            </div>
        </div>
    </div>
    <div class="footer_line mt-5 position-relative z-1"></div>



</footer>
<div class="bottom_footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="copyright">
                    <p>© 2025. Printer All Rights Reserved.</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="main_bottom_content text-white">
                    <ul>
                        <li><a href="{{route('refund-policy')}}"> Refund Policy</a></li>
                        <li><a href="{{route('terms-policy')}}"> Terms & Condition</a></li>
                        <li><a href="{{route('privacy-policy')}}">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#subscribeForm').on('submit', function (e) {
            e.preventDefault();

            let email = $('#subscribeEmail').val();
            let token = $('input[name="_token"]').val();
            let $button = $('#subscribeBtn');

            // Reset error message
            $('#emailError').addClass('d-none').text('');
            $button.prop('disabled', true).text('Subscribe..');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: {
                    _token: token,
                    email: email
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.message);
                        $('#subscribeForm')[0].reset();
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.email) {
                            $('#emailError').removeClass('d-none').text(errors.email[0]);
                        }
                    } else {
                        alert('Something went wrong. Please try again.');
                    }
                },
                complete: function () {
                    // Re-enable button after AJAX finishes (success or error)
                    $button.prop('disabled', false).text('Subscribe');
                }
            });
        });
    });
</script>

