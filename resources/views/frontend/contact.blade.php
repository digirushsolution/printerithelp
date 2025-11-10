@extends('layouts.app')

@section('content')
<section class="contact-banner py_8"
   style="background: linear-gradient(rgb(60 144 180), rgb(60 144 180)), url(public/images/contact_banner1.jpg)">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-md-6">
            <h1>Get Support</h1>
            <h3>Get Your Issues Fixed Anytime of the Day</h3>
            <p>No matter what time of the day it is, if you’re facing any kind of technical issue, we’re always just
               a call away to help you.
            </p>
            <div class="btn_about_us_contact">
               <a href="{{ route('plan') }}" class="common_btn">See Membership</a>
            </div>
         </div>
         <div class="col-md-6">
            <div class="get_support_img">
               <img src="  {{ asset('public/assets/images/technical_contac-ban.png') }}" alt="">
            </div>
         </div>
      </div>
   </div>
</section>
<section class="py-5 bg-light">
   <div class=" pointer_events"></div>
   <div class="container bg-white py-md-5 py-4 px-md-5 px-4 position-relative box_shadow border_radius_6  ">
      <div class="row justify-content-between align-items-center">
         <div class="col-lg-6 col-12" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="600">
            <div class="">
               <h2 class="fw-semibold text-black fs_32">Contact Us for Expert Printer Support</h2>
               <p class="text-black fs_16 fw-normal mb-2">At <a href="{{ route('home') }}">Printer IT Help</a>,
                  we’re
                  here to provide you with reliable printer support and solutions.
                  <span class="d-xl-block"> Whether you need printer installation, troubleshooting, or
                  maintenance, our team of experts is ready to assist you.</span>
               </p>
               <div class="d-flex align-items-center gap-3">
                  <div class="email_circle d-flex justify-content-center align-items-center">
                     <a href="javascript:void(0)"><img src="{{ asset('public/assets/images/png/email.png') }}"
                        alt="epson printer support" class="icons"></a>
                  </div>
                  <a href="mailto:contact@printerithelp.com"
                     class="text_blue fs_16 fw-normal link">contact@printerithelp.com</a>
               </div>
               <div class="d-flex align-items-center gap-3 mt-3">
                  <div class="email_circle d-flex justify-content-center align-items-center">
                     <a href="javascript:void(0)"><img
                        src="{{ asset('public/assets/images/png/phone-call.png') }}"
                        alt="epson printer support" class="icons"></a>
                  </div>
                  <a href="tel:+1 8887684709" class="text_blue fs_16 fw-normal link">+1 8887684709</a>
               </div>
               <div class="d-flex align-items-center gap-3 mt-3">
                  <div class="email_circle d-flex justify-content-center align-items-center">
                     <a href="javascript:void(0)"><img
                        src="{{ asset('public/assets/images/png/location-pin.png') }}"
                        alt="brother printer support number" class="icons"></a>
                  </div>
                  <div>
                     <p class="fw-normal text-black fs_16 mt-2">1521 Concord Pike Wilmington,<span
                        class="d-block">DE 19803</span></p>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-lg-6 col-12 mt-4 mt-lg-0" data-aos="fade-left" data-aos-easing="linear"
            data-aos-duration="600">
            <script>
               @if (Session::has('success'))
                   toastr.success("{{ Session::get('success') }}");
               @endif
            </script>
                <div class="contact_form_page">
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
<section class="section_issue py_8">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-md-6">
            <img src=" {{ asset('public/assets/images/technial-image.png') }}" alt="">
         </div>
         <div class="col-md-6">
            <h3>Get Your Issues Fixed Anytime of the Day</h3>
            <p>No matter what time of the day it is, if you’re facing any kind of technical issue, we’re always just
               a call away to help you.
            </p>
            <div class="btn_about_us">
               <a href="{{ route('plan') }}" class="common_btn">See Membership</a>
            </div>
         </div>
      </div>
   </div>
</section>
<script src="public/assets/js/inqueryform.js"></script>
@endsection