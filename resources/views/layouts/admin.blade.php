<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin Panel')</title>

{{-- jQuery (required for Summernote) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- Bootstrap --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

{{-- Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

{{-- Custom CSS --}}
<link rel="stylesheet" href="{{ asset('admin/css/styles.css') }}">

@stack('styles')

<meta name="csrf-token" content="{{ csrf_token() }}">


<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>


</head>

<body>
<div class="wrapper">

{{-- Sidebar --}}
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h3 class="logo">Logo</h3>
    </div>

    <ul class="list-unstyled components">

        {{-- Dashboard --}}
      <li>
            <a href="{{ route('admin.index') }}" class="{{ Request::routeIs('admin.index') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
        </li>

        {{-- Posts --}}
        @php
            $isPostsActive = Request::routeIs(['admin.postads.index', 'admin.boosted.posts', 'admin.advertisement','admin.shop-requests', 'admin.bin']);
        @endphp
        <li class="{{ $isPostsActive ? 'active-parent' : '' }}">
            <a href="#postsMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isPostsActive ? 'active' : '' }}" aria-expanded="{{ $isPostsActive ? 'true' : 'false' }}">
                <i class="bi bi-file-earmark-text"></i> Posts
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
            {{-- Add 'show' class to keep dropdown open if any sub-route is active --}}
            <div class="collapse {{ $isPostsActive ? 'show' : '' }}" id="postsMenu">
                <ul class="list-unstyled ps-3">
                    <li><a href="{{ route('admin.postads.index') }}" class="{{ Request::routeIs('admin.postads.index') ? 'active' : '' }}"><i class="bi bi-file-earmark"></i> All Post</a></li>
                    <li><a href="{{ route('admin.boosted-posts') }}" class="{{ Request::routeIs('admin.boosted-posts') ? 'active' : '' }}"><i class="bi bi-rocket"></i> Boosted Posts</a></li>
                    <li><a href="{{ route('admin.shop-requests.index') }}" class="{{ Request::routeIs('admin.shop-requests.index') ? 'active' : '' }}"> <i class="bi bi-shop"></i> Shop Requests</a></li>

                    {{-- Advertisement Requests with Submenu --}}
@php
    $isAdActive = Request::routeIs(['admin.advertisement-requests.*', 'admin.advertisement-extensions.*']);
@endphp
<li class="submenu-item {{ $isAdActive ? 'active-parent' : '' }}">
    <a href="#advertisementMenu" data-bs-toggle="collapse" class="sidebar-toggle submenu-toggle {{ $isAdActive ? 'active' : '' }}" aria-expanded="{{ $isAdActive ? 'true' : 'false' }}">
        <i class="bi bi-megaphone"></i> Advertisements
        <i class="bi bi-chevron-right ms-auto"></i>
    </a>
    <div class="collapse {{ $isAdActive ? 'show' : '' }}" id="advertisementMenu">
        <ul class="list-unstyled ps-4">
            <li>
                <a href="{{ route('admin.advertisement-requests.index') }}" 
                   class="{{ Request::routeIs('admin.advertisement-requests.*') && !Request::routeIs('admin.advertisement-extensions.*') ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i> All Requests
                </a>
            </li>
            <li>
                <a href="{{ route('admin.advertisement-extensions.index') }}" 
                   class="{{ Request::routeIs('admin.advertisement-extensions.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Extension Requests
                    @php
                        use App\Models\AdvertiseRequest;
                        $pendingExtensions = AdvertiseRequest::where('extension_status', 'pending')
                            ->whereNotNull('extended_days')
                            ->count();
                    @endphp
                    @if($pendingExtensions > 0)
                        <span class="badge bg-warning text-dark float-end">{{ $pendingExtensions }}</span>
                    @endif
                </a>
            </li>
        </ul>
    </div>
</li>
                    <li><a href="{{ route('admin.bin') }}" class="{{ Request::routeIs('admin.bin.index') ? 'active' : '' }}"><i class="bi bi-trash"></i> Bin</a></li>
                </ul>
            </div>
        </li>

        {{-- Users --}}
        @php
            $isUsersActive = Request::routeIs(['admin.user.management', 'admin.broker.approvals', 'admin.advice.requests']);
        @endphp
        <li class="{{ $isUsersActive ? 'active-parent' : '' }}">
            <a href="#usersMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isUsersActive ? 'active' : '' }}" aria-expanded="{{ $isUsersActive ? 'true' : 'false' }}">
                <i class="bi bi-people"></i> Users
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
         
            <div class="collapse {{ $isUsersActive ? 'show' : '' }}" id="usersMenu">
                <ul class="list-unstyled ps-3">
                    <li><a href="{{ route('admin.user.management') }}" class="{{ Request::routeIs('admin.user.management') ? 'active' : '' }}"><i class="bi bi-person"></i> All Users</a></li>
                  
                    <li><a href="{{ route('admin.broker.approvals') }}" class="{{ Request::routeIs('admin.broker.approvals') ? 'active' : '' }}">
                        <i class="bi bi-person-check"></i> Brokers
                    </a></li>
                    <li><a href="{{ route('admin.advice.requests') }}" class="{{ Request::routeIs('admin.advice.requests') ? 'active' : '' }}"><i class="bi bi-chat-left-dots"></i> Advice Requests</a></li>
                </ul>
            </div>
        </li>

        {{-- Blog --}}
        @php
            $isBlogActive = Request::routeIs(['admin.blog.management', 'admin.blog.drafts', 'admin.deleted.posts']);
        @endphp
        <li class="{{ $isBlogActive ? 'active-parent' : '' }}">
            <a href="#blogMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isBlogActive ? 'active' : '' }}" aria-expanded="{{ $isBlogActive ? 'true' : 'false' }}">
                <i class="bi bi-journal-text"></i> Blog
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
            <div class="collapse {{ $isBlogActive ? 'show' : '' }}" id="blogMenu">
                <ul class="list-unstyled ps-3">
                    <li><a href="{{ route('admin.blog.management') }}" class="{{ Request::routeIs('admin.blog.management') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Blogs</a></li>
                    <li><a href="{{ route('admin.blog.drafts') }}" class="{{ Request::routeIs('admin.blog.drafts') ? 'active' : '' }}"><i class="bi bi-file-earmark-richtext"></i> Draft</a></li>
                    <li><a href="{{ route('admin.deleted.posts') }}" class="{{ Request::routeIs('admin.deleted.posts') ? 'active' : '' }}"><i class="bi bi-trash"></i> Bin</a></li>
                </ul>
            </div>
        </li>

        {{-- Events --}}
        @php
            $isEventsActive = Request::routeIs(['admin.event.applications', 'admin.events.index', 'admin.events.bin']);
        @endphp
        <li class="{{ $isEventsActive ? 'active-parent' : '' }}">
            <a href="#eventsMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isEventsActive ? 'active' : '' }}" aria-expanded="{{ $isEventsActive ? 'true' : 'false' }}">
                <i class="bi bi-calendar-event"></i> Events
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
            <div class="collapse {{ $isEventsActive ? 'show' : '' }}" id="eventsMenu">
                <ul class="list-unstyled ps-3">
                    <li><a href="{{ route('admin.event.applications') }}" class="{{ Request::routeIs('admin.event.applications') ? 'active' : '' }}"><i class="bi bi-file-earmark-check"></i> Applications</a></li>
                    <li><a href="{{ route('admin.events.index') }}" class="{{ Request::routeIs('admin.events.index') ? 'active' : '' }}"><i class="bi bi-calendar2-check"></i> Manage</a></li>
                    <li><a href="{{ route('admin.events.bin') }}" class="{{ Request::routeIs('admin.events.bin') ? 'active' : '' }}"><i class="bi bi-trash"></i> Bin</a></li>
                </ul>
            </div>
        </li>

        {{-- Categories --}}
        @php
            $isCategoriesActive = Request::routeIs(['admin.vehicle-categories.index', 'admin.other.category']);
        @endphp
        <li class="{{ $isCategoriesActive ? 'active-parent' : '' }}">
            <a href="#categoriesMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isCategoriesActive ? 'active' : '' }}" aria-expanded="{{ $isCategoriesActive ? 'true' : 'false' }}">
                <i class="bi bi-tag"></i> Categories
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
            <div class="collapse {{ $isCategoriesActive ? 'show' : '' }}" id="categoriesMenu">
                <ul class="list-unstyled ps-3">
                  <li><a href="{{ route('admin.vehicle-categories.index') }}" class="{{ Request::routeIs('admin.vehicle-categories.index') ? 'active' : '' }}"><i class="bi bi-tag"></i> Vehicle</a></li>
                   <li><a href="{{ route('admin.other.category') }}" class="{{ Request::routeIs('admin.other.category') ? 'active' : '' }}"><i class="bi bi-tag"></i> Other</a></li> 
                </ul>
            </div>
        </li>

    <!--    @php
            $isCategoriesActive = Request::routeIs(['admin.prices.index', 'admin.prices.create']);
        @endphp
        <li class="{{ $isCategoriesActive ? 'active-parent' : '' }}">
            <a href="#categoriesMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isCategoriesActive ? 'active' : '' }}" aria-expanded="{{ $isCategoriesActive ? 'true' : 'false' }}">
                <i class="bi bi-tag"></i> Prices
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
            <div class="collapse {{ $isCategoriesActive ? 'show' : '' }}" id="categoriesMenu">
                <ul class="list-unstyled ps-3">
                  <li><a href="{{ route('admin.prices.index') }}" class="{{ Request::routeIs('admin.prices.index') ? 'active' : '' }}"><i class="bi bi-tag"></i> Prices</a></li>
                   <li><a href="{{ route('admin.prices.create') }}" class="{{ Request::routeIs('admin.prices.create') ? 'active' : '' }}"><i class="bi bi-tag"></i> Add Prices</a></li> 
                </ul>
            </div>
        </li>  -->



            {{-- prices --}}
            @php
                $isPricesActive = Request::routeIs(['admin.prices.index', 'admin.prices.create']);
            @endphp
            <li class="{{ $isPricesActive ? 'active-parent' : '' }}">
                <a href="#pricesMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isPricesActive ? 'active' : '' }}" aria-expanded="{{ $isPricesActive ? 'true' : 'false' }}">
                    <i class="bi bi-currency-dollar"></i> Prices
                    <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <div class="collapse {{ $isPricesActive ? 'show' : '' }}" id="pricesMenu">
                    <ul class="list-unstyled ps-3">
                        <li><a href="{{ route('admin.prices.index') }}" class="{{ Request::routeIs('admin.prices.index') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> All Prices</a></li>
                        <li><a href="{{ route('admin.prices.create') }}" class="{{ Request::routeIs('admin.prices.create') ? 'active' : '' }}"><i class="bi bi-plus-circle"></i> Add New Price</a></li> 
                    </ul>
                </div>
            </li>

           {{-- Requests --}}
@php
    $isRequestsActive = Request::routeIs(['admin.package-requests.index', 'admin.package-requests.show', 'admin.package-requests.approve', 'admin.package-requests.reject']);
@endphp
<li class="{{ $isRequestsActive ? 'active-parent' : '' }}">
    <a href="#requestsMenu" data-bs-toggle="collapse" class="sidebar-toggle {{ $isRequestsActive ? 'active' : '' }}" aria-expanded="{{ $isRequestsActive ? 'true' : 'false' }}">
        <i class="bi bi-envelope-check"></i> Requests
        <i class="bi bi-chevron-right ms-auto"></i>
    </a>
    <div class="collapse {{ $isRequestsActive ? 'show' : '' }}" id="requestsMenu">
        <ul class="list-unstyled ps-3">
            <li><a href="{{ route('admin.package-requests.index') }}" class="{{ Request::routeIs('admin.package-requests.index') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> Package Requests</a></li>
        </ul>
    </div>
</li>




        {{-- Subscription --}}
    <!--    <li>
            <a href="{{ route('admin.subscription') }}" class="{{ Request::routeIs('admin.subscription') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Subscription
            </a>
        </li>  -->

        {{-- Testimonials --}}
@php
    $isTestimonialsActive = Request::routeIs(['admin.testimonials.index']);
@endphp
<li class="{{ $isTestimonialsActive ? 'active-parent' : '' }}">
    <a href="{{ route('admin.testimonials.index') }}" class="{{ $isTestimonialsActive ? 'active' : '' }}">
        <i class="bi bi-star-fill"></i> Reviews
    </a>
</li>

    </ul>

    {{-- Sidebar bottom --}}
    <div class="sidebar-footer">

     <!-- HOME BUTTON (Special) -->
    <a href="{{ route('home') }}" class="home-link-special">
        <i class="bi bi-house-door-fill"></i> HOME PAGE
    </a>

    <!-- LOGOUT BUTTON (Special) - THIS IS THE IMPORTANT PART -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    
    <a href="#" class="logout-link-special" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right"></i> LOGOUT
    </a>

        <a href="#" class="settings-link"><i class="bi bi-gear"></i> Settings</a>

        <div class="user-profile">
            <img src="https://ui-avatars.com/api/?name=Admin&background=6c757d&color=fff"
                 class="user-avatar">
            <div class="user-info">
                <div class="user-name">Admin</div>
                <div class="user-role">Administrator</div>
            </div>
            
        </div>
    </div>
</nav>

{{-- MAIN CONTENT --}}
<div id="content">

    {{-- Top Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white top-navbar">
        <div class="container-fluid">

            <button type="button" id="sidebarCollapse" class="btn btn-light d-lg-none">
                <i class="bi bi-list"></i>
            </button>

            <form class="d-flex search-form mx-auto">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <button class="btn btn-light notification-btn">
                <i class="bi bi-bell-fill"></i>
            </button>

        </div>
    </nav>

    {{-- Page Content --}}
    <div class="main-content">
        @yield('content')
    </div>

</div>


</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



{{-- Summernote JS --}}
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

{{-- Custom Scripts --}}
<script src="{{ asset('admin/js/script.js') }}"></script>

@stack('scripts')

<style>
    .home-link {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    color: #6c757d;
    text-decoration: none;
    transition: all 0.3s;
    border-radius: 5px;
    margin-bottom: 5px;
}

.home-link:hover {
    background-color: #f8f9fa;
    color: #0d6efd;
}

.home-link i {
    margin-right: 10px;
    font-size: 1.2rem;
}
    /* HOME BUTTON STYLE */
    .home-link-special {
        display: block;
        background: #4e73df;
        color: white;
        padding: 12px;
        margin: 10px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
    }
    
    .home-link-special:hover {
        background: #2e59d9;
        color: white;
    }
    
    /* LOGOUT BUTTON STYLE */
    .logout-link-special {
        display: block;
        background: #e74a3b;
        color: white;
        padding: 12px;
        margin: 10px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
    }
    
    .logout-link-special:hover {
        background: #be2617;
        color: white;
    }
    
    /* Hide the old logout icon */
    .logout-icon {
        display: none;
    }

</style>

</body>

</html>