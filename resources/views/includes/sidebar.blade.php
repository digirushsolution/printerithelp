<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div></div>
        <div>
            <h4 class="logo-text">Printer It Help</h4>
        </div>
        <div class="toggle-icon ms-auto"><i class="bi bi-arrow-bar-left"></i></div>
    </div>



    <ul class="metismenu" id="menu">
@if (Auth::user()->role == 'super_admin')


 <ul>
            <li> <a href="{{ route('access-controls.index') }}"><i class='bx bx-radio-circle'></i>Access
                    Control</a>
            </li>
        </ul>
        @else
        <li>
            <a href="{{ route('admindashboard') }}">
                <div class="parent-icon"><i class="bi bi-house-door-fill"></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li class="menu-label">Pages</li>

        <li>
            <a href="{{ route('customer-inquery') }}">
                <div class="parent-icon"><i class="bi bi-telephone-fill"></i></div>
                <div class="menu-title">Customer Inqury</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users') }}">
                <div class="parent-icon"><i class="bi bi-person-fill"></i></div>
                <div class="menu-title">User's</div>
            </a>
        </li>

        <li>
            <a href="{{ route('blog-category') }}">
                <div class="parent-icon"><i class="bi bi-tags-fill"></i></div>
                <div class="menu-title">Blog Category</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.blog') }}">
                <div class="parent-icon"><i class="bi bi-journal-richtext"></i></div>
                <div class="menu-title">Blogs</div>
            </a>
        </li>

        <li>
            <a href="{{ route('vlog.index') }}">
                <div class="parent-icon"><i class="bi bi-camera-video-fill"></i></div>
                <div class="menu-title">Vlogs</div>
            </a>
        </li>



        <li>
            <a href="{{ route('plans.list') }}">
                <div class="parent-icon"><i class="bi bi-box-seam"></i></div>
                <div class="menu-title">Package</div>
            </a>
        </li>

        <li>
            <a href="{{ route('reviews.list') }}">
                <div class="parent-icon"><i class="bi bi-chat-left-dots-fill"></i></div>
                <div class="menu-title">Reviews</div>
            </a>
        </li>

        <li>
            <a href="{{ route('services.index') }}">
                <div class="parent-icon"><i class="bi bi-gear-fill"></i></div>
                <div class="menu-title">Services</div>
            </a>
        </li>

        <li>
            <a href="{{ route('brand_series.index') }}">
                <div class="parent-icon"><i class="bi bi-grid-fill"></i></div>
                <div class="menu-title">Brand Series</div>
            </a>
        </li>

        <li>
            <a href="{{ route('faqs.index') }}">
                <div class="parent-icon"><i class="bi bi-question-circle-fill"></i></div>
                <div class="menu-title">FAQs</div>
            </a>
        </li>

        <li>
            <a href="{{ route('tags.index') }}">
                <div class="parent-icon"><i class='bx bx-cookie'></i>
                </div>
                <div class="menu-title">Tags</div>
            </a>
        </li>


        <li>
            <a href="{{ route('settingg.index') }}">
                <div class="parent-icon"><i class="bi bi-sliders"></i></div>
                <div class="menu-title">Settings</div>
            </a>
        </li>

 @endif


    </ul>
</div>
