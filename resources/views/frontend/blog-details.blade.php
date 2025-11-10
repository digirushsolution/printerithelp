@extends('layouts.app')


@section('content')
    <section class="about_banner py_8"
        style=" background-image: url({{ asset('public/assets/images/banner_bg_about.jpg') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="blog_banner">
                        <h1>{{ $blog->title }}</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="single_blog_page py_8">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="under_single_blog">
                        <div class="img_single">
                            <img src="{{ asset('public/' . $blog->banner) }}" alt="{{ $blog->banner_alt }}">
                        </div>
                        <div class="single_content">
                            <p>{!! $blog->description !!}</p>
                        </div>


                    </div>
                    <div class="feedback-container">
                        <p><strong>Was this article helpful?</strong></p>
                        <div id="buttonGroup">
                            <button id="yesBtn" class="common_btn feedback-btn"><i class="fa-solid fa-check"></i>
                                Yes</button>
                            <button id="noBtn" class="common_btn feedback-btn">✘ No</button>
                        </div>

                        <div id="yesResponse" class="response-box response-success">
                            Thanks 👍 for your feedback
                        </div>
                        <div id="noResponse" class="response-box response-error">
                            Watch detailed video here (<a href="{{ $blog->video_url }}"
                                target="_blank">{{ $blog->video_url }} </a>)
                        </div>
                    </div>
                    <div class="flex_botton_inline">
                        <div class="btn_bll">
                            <a href="tel:18888752997" class="common_btn">Contact US</a>
                        </div>
                        <div class="btn_bll">
                            <a href="javascript:void(0);" onclick="parent.LiveChatWidget.call('maximize')"
                                class="common_btn">Live Chat</a>
                        </div>
                        <div class="btn_bll">
                            <a href="{{ route('virtual_chat') }}" class="common_btn">Virtual Assistance</a>
                        </div>
                        <div class="btn_bll">
                            <a href="javascript:void(0);" onclick="openIframeModal('{{ route('iframe_index') }}');"
                                class="common_btn">Download Drivers</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="recent_blogs">
                        <div class="blog-container">
                            <div class="blog-header">
                                <button class="menu-btn">&#9776;</button>
                                <h2>Recent Blogs</h2>
                            </div>

                            <div class="blog-list">
                                @foreach ($blogs as $blog_latest)
                                    <div class="blog-item"
                                        onclick="window.location.href='{{ url('blog/' . $blog_latest->slug) }}'"
                                        style="cursor:pointer;">
                                        <img src="{{ asset('public/' . $blog_latest->banner) }}"
                                            alt="Canon Customer Support">
                                        <p style="font-weight:bold;">
                                            {{ strlen($blog_latest->title) > 31 ? substr($blog_latest->title, 0, 49) . '...' : $blog_latest->title . '...' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="img_recently">
                        <img src="{{ asset('public/assets/images/printing_main_bloging.jpg') }}"
                            alt="{{ $blog_latest->banner_alt }}" alt="install_canon_printer">
                    </div>

                    <div class="form_banner form_recent_form">

                        <div class="position-relative z-1">
                            @include('frontend.forms.services_form', [
                                'service' => 'canon_service',
                                'page' => 'CANON',
                            ])
                        </div>
                        </form>
                    </div>


                    <div class="button_all"
                        style="background-image: url({{ asset('public/assets/images/about_bannner_bloginggg.png') }});">
                        <div class="flex_firstly">
                            <div class="btn_main_downloads">
                                <a href="tel:18888752997" class="common_btn">Contact US</a>
                            </div>
                            <div class="btn_main_downloads">
                                <a href="javascript:void(0);" onclick="parent.LiveChatWidget.call('maximize')"
                                    class="common_btn">Live Chat</a>
                            </div>
                        </div>
                        <div class="flex_firstly">
                            <div class="btn_main_downloads">
                                <a href="{{ route('virtual_chat') }}" class="common_btn">Virtual Assistance</a>
                            </div>
                            <div class="btn_main_downloads">
                                <a href="javascript:void(0);" onclick="openIframeModal('{{ route('iframe_index') }}');"
                                    class="common_btn">Download Drivers</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- //iframe -->
        <div id="iframeModal"
            style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                        background-color: rgba(0, 0, 0, 0.7); z-index: 9999; justify-content: center; align-items: center;">
            <div
                style="position: relative; width: 90%; max-width: 400px; height: 80%; background: #fff; border-radius: 10px; overflow: hidden;">
                <button onclick="closeIframeModal()"
                    style="position: absolute; top: 10px; right: 10px; z-index: 10000; background: #ff5a5a; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">X</button>
                <iframe id="driversIframe" src=""
                    style="width: 95%; height: 98%; border: none;margin-top:5%;justify-content:center;"></iframe>
            </div>
        </div>

    </section>
    <script>
        function openIframeModal(url) {
            const modal = document.getElementById('iframeModal');
            const iframe = document.getElementById('driversIframe');
            iframe.src = url;
            modal.style.display = 'flex';
        }

        function closeIframeModal() {
            const modal = document.getElementById('iframeModal');
            const iframe = document.getElementById('driversIframe');
            iframe.src = '';
            modal.style.display = 'none';
        }
    </script>
    <script>
        $(document).ready(function() {
            // Avoid multiple bindings
            $(document).off('submit', '#contactForm').on('submit', '#contactForm', function(e) {
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');
                let formData = new FormData(this);
                let submitBtn = form.find('button[type="submit"]');

                // Clear previous errors
                form.find('.text-danger').remove();
                submitBtn.prop('disabled', true).text('Submitting...');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    success: function(response) {
                        alert('✅ Enquiry Sent Successfully!');
                        form[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                let input = form.find('[name="' + key + '"]');
                                if (input.length) {
                                    input.after('<small class="text-danger">' + value[
                                        0] + '</small>');
                                }
                            });
                        } else {
                            alert('❌ Something went wrong. Please try again.');
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text('Enquire Now');
                    }
                });
            });
        });
    </script>
@endsection
