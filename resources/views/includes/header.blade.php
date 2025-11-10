<div class="top_header">
    <div class="container">
        <div class="flex_top_header">
            <div class="content_top">
                <div class="left_facing_issue">
                    <p>FACING ISSUE WITH YOUR PRINTER ? </p>
                </div>
                <div class="btn_top_popup">
                    <button type="button" class="common_btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        BOOK FREE CONSULTATION
                    </button>
                </div>
            </div>

            <div class="call_number">
                <img src="{{ asset('public/assets/images/header_icons_2.jpg') }}" alt="printer_logo">
                <a href="tel: +1 8887684709" class="common_btn"> +1 8887684709</a>
            </div>
        </div>
    </div>
</div>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <!-- Mobile Right Side: Search + Button -->
            <div class="right-header d-lg-none">
                <input class="form-control custom-search form-control-sm" type="search" placeholder="Search blogs" />
            </div>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="logo_ahead_allprinter">
                <a href="{{ route('home') }}"> <img src="{{ asset('public/assets/images/png/page-logo.png') }}"
                        alt="Brother"></a>
            </div>
            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about.show') }}">ABOUT US</a></li>
                    <li class="nav-item dropdown  droping_printing">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button">
                            PRINTER SUPPORT
                        </a>
                        <ul class="dropdown-menu">
                            <div class="container-fluid py-4">
                                <div class="row">

                                    <!-- Left Side (Brand Buttons) -->
                                    <div class="col-lg-3 brand-box">
                                        <div class="row" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            <div class="row mb-2">
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link active brand-btn w-100" id="hp-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-hp" type="button"
                                                        role="tab" aria-controls="brand-hp"
                                                        aria-selected="true">HP</button>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link brand-btn w-100" id="canon-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-canon"
                                                        type="button" role="tab" aria-controls="brand-canon"
                                                        aria-selected="false">Canon</button>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link brand-btn w-100" id="epson-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-epson"
                                                        type="button" role="tab" aria-controls="brand-epson"
                                                        aria-selected="false">Epson</button>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link brand-btn w-100" id="brother-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-brother"
                                                        type="button" role="tab" aria-controls="brand-brother"
                                                        aria-selected="false">Brother</button>
                                                </div>
                                            </div>

                                            <div class="row mb-2">
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link brand-btn w-100" id="samsung-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-samsung"
                                                        type="button" role="tab" aria-controls="brand-samsung"
                                                        aria-selected="false">Samsung</button>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <button class="nav-link brand-btn w-100" id="lexmark-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-lexmark"
                                                        type="button" role="tab" aria-controls="brand-lexmark"
                                                        aria-selected="false">Lexmark</button>
                                                </div>
                                            </div>

                                            <div class="row mb-2">
                                                <div class="col-12">
                                                    <button class="nav-link brand-btn w-100" id="install-tab"
                                                        data-bs-toggle="pill" data-bs-target="#brand-install"
                                                        type="button" role="tab" aria-controls="brand-install"
                                                        aria-selected="false">Installation and Troubleshooting</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    @php
                                        $hp = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'hp')
                                            ->get();
                                        $canon = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'canon')
                                            ->get();
                                        $epson = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'epson')
                                            ->get();
                                        $brother = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'brother')
                                            ->get();
                                        $samsung = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'samsung')
                                            ->get();
                                        $lexmark = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'lexmark')
                                            ->get();
                                        $installation_troubleshooting = \App\Models\Service::where('status', 'active')
                                            ->where('brand', 'installation_troubleshooting')
                                            ->get();
                                    @endphp
                                    <!-- Right Side (Issues) -->
                                    <div class="col-lg-9 issue-box">
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <!-- HP Tab -->
                                            <div class="tab-pane fade show active" id="brand-hp" role="tabpanel"
                                                aria-labelledby="hp-tab">
                                                <div class="issue-title"><a href="{{ route('hp-printer') }}">HP
                                                        PRINTER</a></div>
                                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                    @forelse ($hp as $data)
                                                        <div class="col">
                                                            <div class="issue-card">
                                                                <a href="{{ route('printerservice',  ['brand' =>'hp-printer-support', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>

                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div>No HP services found</div>
                                                    @endforelse

                                                </div>
                                            </div>
                                            <!-- Other Tabs -->
                                            <div class="tab-pane fade" id="brand-canon" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-hp" role="tabpanel"
                                                    aria-labelledby="hp-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('expert-canon-printer-support-services') }}">CANON
                                                            PRINTER</a>
                                                    </div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($canon as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                                                   <a href="{{ route('printerservice',  ['brand' =>'expert-canon-printer-support-services', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div>No Canon services found.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="brand-epson" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-hp" role="tabpanel"
                                                    aria-labelledby="hp-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('epson-printer') }}">EPSON PRINTER</a>
                                                    </div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($epson as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                                                    <a href="{{ route('printerservice',  ['brand' =>'epson-printer', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div>No Epson services found.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="brand-brother" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-hp" role="tabpanel"
                                                    aria-labelledby="hp-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('brother-printer-support') }}">BROTHER
                                                            PRINTER</a>
                                                    </div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($brother as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                                                    <a href="{{ route('printerservice',  ['brand' =>'brother-printer-support', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                           
                                                        @empty
                                                            <div>No Brother services found.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="brand-lexmark" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-lexmark"
                                                    role="tabpanel" aria-labelledby="lexmark-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('lexmark-printer') }}">LEXMARK PRINTER</a>
                                                    </div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($lexmark as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                           <a href="{{ route('printerservice',  ['brand' =>'lexmark-printer', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div>No Lexmark services found.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="brand-samsung" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-samsung"
                                                    role="tabpanel" aria-labelledby="samsung-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('samsung-printer') }}">SAMSUNG PRINTER</a>
                                                    </div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($samsung as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                         <a href="{{ route('printerservice',  ['brand' =>'samsung-printer', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div>
                                                                No Samsung services found
                                                            </div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="brand-install" role="tabpanel">
                                                <div class="tab-pane fade show active" id="brand-install"
                                                    role="tabpanel" aria-labelledby="install-tab">
                                                    <div class="issue-title"><a
                                                            href="{{ route('printer-installation-troubleshooting-service') }}">INSTALLATION
                                                            PRINTER</a></div>
                                                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                                                        @forelse ($installation_troubleshooting as $data)
                                                            <div class="col">
                                                                <div class="issue-card">
                                 <a href="{{ route('printerservice',  ['brand' =>'printer-installation-troubleshooting-service', 'slug' => $data->slug]) }}">
                                                                    {{ $data->service_name }}
                                                                </a>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div>
                                                                No Installation services found.
                                                            </div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('plan') }}">PLANS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vlogs') }}">VLOGS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">GET SUPPORT</a></li>

                </ul>
                <div class="d-none d-lg-flex align-items-center gap-2">
                    <div class="search-wrapper" style="position: relative; z-index: 1000;">
                        <input class="form-control custom-search" id="globalSearchInputDesktop" type="search"
                            placeholder="Search blogs, services, vlogs">
                        <div id="searchResultsDesktop" class="search-dropdown-1"></div>

                    </div>
                    <input type="hidden" id="searchUrl" value="{{ route('global.search') }}">

                    @if (Auth::check())
                        <a class="text-white" href="{{ route('account') }}" title="Account Details"><i
                                class="fa fa-user"></i></a>
                    @else
                        <a class="text-white" href="{{ route(name: 'user.login') }}" title="Account Details"><i
                                class="fa fa-user"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
</header>
<!-- mobile_header -->

<div class="mobile_header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <!-- Mobile Right Side: Search + Button -->
            <div class="right-header d-lg-none">
                <input class="form-control custom-search" id="globalSearchInputMobile" type="search"
                    placeholder="Search blogs, services, vlogs">
                <div id="searchResultsMobile" class="search-dropdown-1"></div>

                <input type="hidden" id="searchUrl" value="{{ route('global.search') }}">
                @if (Auth::check())
                    <a class="text-white" href="{{ route('account') }}" title="Account Details"><i
                            class="fa fa-user"></i></a>
                @else
                    <a class="text-white" href="{{ route(name: 'user.login') }}" title="Account Details"><i
                            class="fa fa-user"></i></a>
                @endif
            </div>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about.show') }}">ABOUT US</a></li>
                    <li class="nav-item custom-dropdown position-relative">
                        <a href="#" class="nav-link toggle-services-menu d-flex align-items-center gap-2"
                            id="toggleServicesMenu">
                            <span>SERVICES</span>
                            <span class="toggle-icon">▼</span> <!-- ▼ -->
                        </a>
                        <ul class="services-submenu">
                            <li><a href="{{ route('hp-printer') }}">Hp Printer</a></li>
                            <li><a href="{{ route('expert-canon-printer-support-services') }}">Canon Printer</a></li>
                            <li><a href="{{ route('brother-printer-support') }}">Brother Printer</a></li>
                            <li><a href="{{ route('epson-printer') }}">Epson Printer</a></li>
                            <li><a href="{{ route('samsung-printer') }}">Samsung Printer</a></li>
                            <li><a href="{{ route('lexmark-printer') }}">Lexmark Printer</a></li>
                            <li><a href="{{ route('printer-installation-troubleshooting-service') }}">Installation and
                                    Troubleshooting</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('vlogs') }}">VLOGS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">GET SUPPORT</a></li>
                </ul>
                {{-- <!-- Mobile Right Side Search -->
                <div class="d-flex d-lg-none align-items-center gap-2 px-3 py-2">
                    <input class="form-control custom-search" id="globalSearchInputMobile" type="search"
                        placeholder="Search blogs, services, vlogs">
                    <div id="searchResultsMobile" class="search-dropdown-phone"></div>
                </div> --}}
            </div>
        </div>
    </nav>
</div>


<section class="button_fixed">
    <div class="container-fluid g-0">
        <div class="btn_main_contact_us">
            <a href="javascript:void(0);" class="team-btn" id="contactBtn">Contact Us</a>
            <div class="main_subscription_form" id="contactForm" style="display: none;">
                <div class="under_form_sestion">
                    <span class="close-form" id="closeForm">&times;</span>  <!-- Close button -->
                      @include('frontend.forms.services_form', [
                                'service' => 'canon_service',
                                'page' => 'CANON',
                            ])
                </div>
            </div>
        </div>
    </div>
</section>

<section class="number_fixed">
    <a href="tel: +1 8887684709" class="call-button" title="Call Us">
        <i class="phone-icon"><i class="fa-solid fa-phone"></i></i>
        <span> +1 8887684709</span>
    </a>
</section>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form_popup">
                    @include('frontend.forms.services_form', [
                        'service' => 'canon_service',
                        'page' => 'CANON',
                    ])
                </div>
            </div>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Prevent dropdown from closing on click inside
    document.querySelectorAll('.droping_printing .dropdown-menu').forEach(menu => {
        menu.addEventListener('click', function(e) {
            e.stopPropagation(); // stop click from closing the menu
        });
    });

    // Optional: Close menu when mouse leaves dropdown area
    const dropdown = document.querySelector('.droping_printing');
    dropdown.addEventListener('mouseleave', () => {
        dropdown.classList.remove('show');
        dropdown.querySelector('.dropdown-menu').classList.remove('show');
    });

    dropdown.addEventListener('mouseenter', () => {
        dropdown.classList.add('show');
        dropdown.querySelector('.dropdown-menu').classList.add('show');
    });
</script>

<script>
    $(document).ready(function() {
        let isServicesMenuOpen = false;

        $('#toggleServicesMenu').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const $submenu = $(this).closest('.custom-dropdown').find('.services-submenu');
            const $icon = $(this).find('.toggle-icon');

            if (!isServicesMenuOpen) {
                $('.services-submenu').slideUp();
                $('.toggle-icon').removeClass('rotate-up'); // reset others

                $submenu.stop(true, true).slideDown();
                $icon.addClass('rotate-up');
                isServicesMenuOpen = true;
            } else {
                $submenu.stop(true, true).slideUp();
                $icon.removeClass('rotate-up');
                isServicesMenuOpen = false;
            }
        });

        $(document).on('click', function() {
            $('.services-submenu').slideUp();
            $('.toggle-icon').removeClass('rotate-up');
            isServicesMenuOpen = false;
        });

        $('.services-submenu').on('click', function(e) {
            e.stopPropagation();
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        function bindSearch(inputId, resultId) {
            $(`#${inputId}`).on('keyup', function() {
                let query = $(this).val().trim();
                let searchUrl = $('#searchUrl').val();

                if (query.length > 0) {
                    $.ajax({
                        url: searchUrl,
                        method: 'GET',
                        data: {
                            query: query
                        },
                        success: function(data) {
                            let resultsBox = $(`#${resultId}`);
                            resultsBox.empty();

                            let html = '<ul>';

                            if (data.blogs.length > 0) {
                                html += '<li><strong>Blogs</strong></li>';
                                $.each(data.blogs, function(i, item) {
                                    html +=
                                        `<li><a href="${item.url}">${item.title}</a></li>`;
                                });
                            }

                            if (data.services.length > 0) {
                                html += '<li><strong>Services</strong></li>';
                                $.each(data.services, function(i, item) {
                                    html +=
                                        `<li><a href="${item.url}">${item.title}</a></li>`;
                                });
                            }

                            if (data.vlogs.length > 0) {
                                html += '<li><strong>Vlogs</strong></li>';
                                $.each(data.vlogs, function(i, item) {
                                    html +=
                                        `<li><a href="${item.url}">${item.title}</a></li>`;
                                });
                            }

                            html += '</ul>';

                            if (html === '<ul></ul>') {
                                resultsBox.html(
                                    '<div style="padding:10px; text-align:center; color:#999;">No results found.</div>'
                                ).show();
                            } else {
                                resultsBox.html(html).show();
                            }
                        },
                        error: function(xhr) {
                            console.error('AJAX error:', xhr.responseText);
                        }
                    });
                } else {
                    $(`#${resultId}`).hide();
                }
            });

            // Hide dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest(`#${inputId}, #${resultId}`).length) {
                    $(`#${resultId}`).hide();
                }
            });
        }

        // Bind both desktop and mobile
        bindSearch('globalSearchInputDesktop', 'searchResultsDesktop');
        bindSearch('globalSearchInputMobile', 'searchResultsMobile');
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactBtn = document.getElementById('contactBtn');
    const contactForm = document.getElementById('contactForm');
    const closeForm = document.getElementById('closeForm');
   
    // Toggle form on contact button click
    contactBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        contactForm.style.display = contactForm.style.display === 'none' ? 'block' : 'none';
    });
   
    // Close form on close button click
    closeForm.addEventListener('click', function() {
        contactForm.style.display = 'none';
    });
   
    // Close the form when clicking outside
    document.addEventListener('click', function(event) {
        if (!contactForm.contains(event.target) && event.target !== contactBtn) {
            contactForm.style.display = 'none';
        }
    });
   
    // Prevent form from closing when clicking inside it
    contactForm.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
</script>
<script src="public/assets/js/inqueryform.js"></script>
