<!-- Top Bar -->
<div class="top-bar">
    <div class="container-fluid px-5">
        <div class="d-flex justify-content-end align-items-center">
            @auth
                <!-- Logged in User Dropdown -->
                <div class="dropdown">
                    <button class="btn dropdown-toggle text-white top-bar-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white; border: none; background: transparent; padding-right: 0;">
                        <i class="fa-solid fa-user me-2"></i>{{ auth()->user()->name }}
                        @if(auth()->user()->role === 'seller')
                            <span class="badge bg-success ms-1">Seller</span>
                        @elseif(auth()->user()->role === 'broker')
                            <span class="badge bg-warning ms-1">Broker</span>
                        @elseif(auth()->user()->role === 'admin')
                            <span class="badge bg-danger ms-1">Admin</span>
                        @else
                            <span class="badge bg-info ms-1">Buyer</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <!-- Dashboard link for NON-ADMIN users only -->
                        @if(auth()->user()->role !== 'admin')
                            <li>
                                <a class="dropdown-item" href="{{ route('index') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <!-- Admin Dashboard Link (only for admin users) -->
                        @if(auth()->user()->role === 'admin')
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.index') }}">
                                    <i class="fas fa-crown me-2"></i> Admin Dashboard
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <!-- Login / Register for guests -->
                <a href="{{ route('login') }}" class="nav-link text-white me-4">
                    <i class="fa-solid fa-user me-2"></i>Login / Register
                </a>
            @endauth

            @php
                // Direct database query
                $categories = \App\Models\OtherCategory::orderBy('name')->get();
            @endphp
            
            @if($categories->count() > 0)
                <div class="dropdown ms-3">
                    <button class="btn dropdown-toggle text-white top-bar-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white; border: none; background: transparent; padding-right: 0;">
                        Other Services
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <!-- Add "All Shops" link -->
                        <li>
                            <a class="dropdown-item fw-bold" href="{{ route('frontend.shops.index') }}">
                                <i class="fas fa-store me-2"></i> All Shops & Services
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        
                        <!-- Category links -->
                        @foreach($categories as $category)
                            <li>
                                <a class="dropdown-item" href="{{ route('frontend.shops.index', ['category' => $category->id]) }}">
                                    <i class="fas fa-tag me-2" style="color: #ff6b00;"></i>
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                        
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-success" href="{{ route('shop.create') }}">
                                <i class="fas fa-plus-circle me-2"></i> List your Shop
                            </a>
                        </li>
                    </ul>
                </div>
            @else
                <div class="text-white">No categories found</div>
            @endif
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-cyan">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Logo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('blog_page') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('events') }}">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('brokers') }}">Brokers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('car_valuation') }}">Valuation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact_us') }}">Contact Us</a>
                </li>
            </ul>
            <div class="header-buttons">
                <a href="{{ route('get_advice') }}" class="btn btn-outline-light">
                    <i class="fas fa-comment-dots"></i> Get Advice
                </a>
                        
                @auth
    <a href="{{ route('post-ad.create') }}" class="btn btn-warning">
        <i class="fas fa-plus-circle"></i> Post Ad
    </a>
@else
    <a href="{{ route('login') }}" class="btn btn-warning">
        <i class="fas fa-plus-circle"></i> Post Ad
    </a>
@endauth
            </div>
        </div>
    </div>
</nav>