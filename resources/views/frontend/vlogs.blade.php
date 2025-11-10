@extends('layouts.app')

@section('content')
    <section class="about_banner py_8"
        style=" background-image: url({{ asset('public/assets/images/banner_bg_about.jpg') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="blog_banner">
                        <h1>Vlogs</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="video_main_ban">
    <div class="container py-5">
        <h2 class="text-center mb-4">Welcome To PrinterIt Vlogs ..</h2>
        <div class="row g-4">

            @forelse($vlogs as $vlog)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow">
                        <a href="{{ url('vlog', $vlog->slug) }}" class="card-img-top">
                            @if ($vlog->meta_img)
                                <img src="{{ asset('storage/app/public/' . $vlog->meta_img) }}"
                                    alt="{{ $vlog->title }}" class="profile">
                            @else
                                <img src="{{ asset('public/assets/images/about_bott.jpg') }}" alt="{{ $vlog->title }}"
                                    class="profile">
                            @endif
                        </a>
                        <div class="card-body">
                            <small class="text-muted">
                                <i class="bi bi-calendar3"></i>
                                {{ \Carbon\Carbon::parse($vlog->created_at)->format('M d, Y') }}
                                &nbsp; By {{ $vlog->meta_title ?? 'Admin' }}
                            </small>
                            <h5 class="card-title mt-2">
                                <a href="{{ url('vlog', $vlog->slug) }}"
                                    class="text-decoration-none text-dark">{{ $vlog->title }}</a>
                            </h5>
                            <p class="card-text">
                                {{ Str::limit($vlog->short_description, 100) }}
                            </p>
                        </div>
                        <div class="btn_video">
                            <a href="{{ url('vlog', $vlog->slug) }}" class="common_btn">See More</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">No vlogs available at the moment.</div>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection
