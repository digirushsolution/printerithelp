@extends('layouts.app')

@section('title', $vlog->meta_title)
 
@section('description', $vlog->meta_description )
 
@section('keywords', $vlog->meta_keywords ?? ' vlog, article')

@section('content')
    <section class="about_banner py_8"
        style=" background-image: url({{ asset('public/assets/images/banner_bg_about.jpg') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="blog_banner">
                        <h1>Vlog - {{ $vlog->title }}</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="video_detailed py_8">
        <div class="container">
            <div class="row g-4">

                <!-- Left: Video -->
                <div class="col-md-8">
                    <div class="video-box" id="videoContainer">
                        <div class="play-overlay" id="playButton" onclick="playVideo('{{ $vlog->video_url }}')" style="background: url('{{ asset('storage/app/public/' . $vlog->meta_img) }}'); background-size: cover; background-position: center;">
                            <img src="{{ asset('public/assets/images/play_red.png') }}" alt="Play">
                        </div>
                    </div>
                    <div class="text_video_detail">
                        <div class="ahead_detail_video">
                            <!-- <h2>{{ $vlog->title }}</h2> -->
                            <p>{!! $vlog->description !!}</p>
                        </div>
                    </div>

                    <style>
.tags-share-section {
    padding: 20px;
    border-top: 1px solid #eee;
    margin-top: 30px;
    font-family: Arial, sans-serif;
}

.tags-section h4,
.share-section h4 {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #333;
}

/* Tag Buttons */
.tag-button {
    display: inline-block;
    background: #f4f4f4;
    color: #333;
    padding: 6px 14px;
    margin: 5px 5px 0 0;
    border-radius: 20px;
    font-size: 14px;
    transition: all 0.3s ease;
    cursor: pointer;
}
.tag-button:hover {
    background: #3c90b4;
    color: #fff;
}

/* Social Icons */
.social_icon_main .follow_us {
    display: flex;
    gap: 12px;
}

.social_icon_main a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f4f4f4;
    color: #333;
    font-size: 18px;
    transition: all 0.3s ease;
    text-decoration: none;
}
.social_icon_main a:hover {
    background: #3c90b4;
    color: #fff;
}
</style>

<div class="tags-share-section">
    <!-- Tags Section -->
    <div class="tags-section">
        <h4>TAGS:</h4>
        @if($vlog->tags)
        @php
            $tags = explode(',', $vlog->tags);
        @endphp
        @foreach($tags as $tag)
            <span class="tag-button">{{ trim($tag) }}</span>
        @endforeach
    @else
        <span>No tags</span>
    @endif
        
    </div>

    <!-- Share Section (Now below tags) -->
    <div class="share-section">
        <h4 class="mt-4">SHARE:</h4>
        <div class="social_icon_main">
            <div class="follow_us">
                <a href="https://www.youtube.com/@PrinterITHelp"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://x.com/printer_it_help"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.facebook.com/printerithelp/"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/printerithelp/"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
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
                                Read full blog here:  (<a href="{{$vlog->blog_link}}" target="_blank"><span style="color: white">{{ $vlog->blog_link }}</span></a>)
                           </div>
                       </div>

                </div>



                <!-- Right: Sidebar -->
                <div class="col-md-4">

                    <!-- Fix Epson -->

                    <div class="printer-box">
                        <div class="video_detail_logog">
                            <a href="{{ route('home') }}"> <img src="{{ asset('public/assets/images/png/page-logo.png') }}"
                                    alt="Brother"></a>
                        </div>
                        <h6>The <strong>3</strong> steps solution to an error-free <strong>Printer</strong></h6>

                        <div class="step-btn">
                            <img src="https://img.icons8.com/ios-filled/50/00677f/chat.png" alt="Chat">
                            Chat with Technician
                        </div>
                        <div class="step-btn">
                            <img src="https://img.icons8.com/ios-filled/50/00677f/help.png" alt="Discuss">
                            Discuss your Problem
                        </div>
                        <div class="step-btn">
                            <img src="https://img.icons8.com/ios-filled/50/00677f/checked.png" alt="Solution">
                            Get solution over chat
                        </div>

                        <a href="javascript:void(0);" onclick="parent.LiveChatWidget.call('maximize')"
                            class="chat-now-main">Chat Now</a>
                    </div>
                    @php
                   $service = \App\Models\Service::where('status', 'active')->latest()->limit(8)->get();
                    @endphp

                    <div class="fix-epson-box">
                        <h6>Fix Your Printer Issue Now</h6>
                        <ul>
                            @foreach ($service as $sdata)
                            <li><a href="{{url('service', $sdata->slug)}}"><span class="arrow">→</span> {{$sdata->service_name}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Recent Posts -->
                    <div class="recent-post-box">
                        <h6>Recent Posts</h6>
                        @foreach ($recent_posts as $post)
                            <div class="recent-post">
                                <a href="{{ url('vlog', $post->slug) }}">
                                <img src="{{ asset('storage/app/public/' . $post->meta_img) }}" alt="{{ $post->title }}"
                                    class="profile" onerror="this.src='{{ asset('public/images/dummy.webp') }}'"></a>
                                <div>
                                    <a href="{{ url('vlog', $post->slug) }}">{{ $post->title }}</a>
                                    <small>{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</small>
                                </div>
                            </div>
                        @endforeach


                    </div>
                </div>

            </div>


    </section>

    <script>
        function playVideo(videoUrl) {
            const container = document.getElementById("videoContainer");
            const button = document.getElementById("playButton");

            // Extract video ID from YouTube URL
            const videoId = videoUrl.split('v=')[1];
            const embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;

            // Create iframe
            const iframe = document.createElement("iframe");
            iframe.src = embedUrl;
            iframe.width = "100%";
            iframe.height = "400";
            iframe.allow = "autoplay; encrypted-media";
            iframe.allowFullscreen = true;
            iframe.frameBorder = 0;

            // Show iframe and remove button
            container.appendChild(iframe);
            button.remove();
        }
    </script>
@endsection
