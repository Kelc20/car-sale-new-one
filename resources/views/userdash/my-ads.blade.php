<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Advertisements - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="logo">
            <h2>Logo</h2>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('index') }}" class="nav-item">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('my-ads') }}" class="nav-item active">
                <i class="bi bi-megaphone"></i>
                <span>My Ads</span>
            </a>
                     <a href="{{ route('messages') }}" class="nav-item {{ request()->routeIs('messages') ? 'active' : '' }}">
    <i class="bi bi-chat-dots"></i>
    <span>Messages</span>
    @if(isset($unreadCount) && $unreadCount > 0)
        <span class="badge" style="background-color: red; color: white;">{{ $unreadCount }}</span>
    @endif
</a>
            <a href="{{ route('profile.edit') }}" class="nav-item">
                <i class="bi bi-person-circle"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('favorite') }}" class="nav-item">
                <i class="bi bi-heart"></i>
                <span>Favorite</span>
            </a>
            <a href="{{ route('boosted-posts2') }}" class="nav-item ">
                <i class="bi bi-rocket"></i>
                <span>Boosted Posts</span>
            </a>
            <a href="{{ route('user.offers') }}" class="nav-item">
                <i class="bi bi-chat-left-quote"></i>
                <span>Received Offers</span>
            </a>
        </nav>
         <div class="logout-section">
            <a href="{{ route('settings') }}" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="{{ route('help-support') }}"  class="nav-item">
                <i class="bi bi-question-circle"></i>
                <span>Help & Support</span>
            </a>
           <div class="user-profile" style="margin-left: 10px;">
                <!-- Dynamic user image with name -->
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="User">
                <div class="user-info">
                    <!-- Dynamic user name -->
                    <h6>{{ auth()->user()->name }}</h6>
                    <!-- Dynamic user role with proper formatting -->
                    @php
                        $role = auth()->user()->role;
                        $roleDisplay = ucfirst($role); // Capitalize first letter
                        
                        // Add prefix based on role
                        if($role === 'seller' || $role === 'broker') {
                            $roleDisplay = $roleDisplay . ' Account';
                        } elseif($role === 'buyer') {
                            $roleDisplay = 'Buyer Account';
                        } else {
                            $roleDisplay = $roleDisplay . ' Account';
                        }
                    @endphp
                    <p>{{ $roleDisplay }}</p>
                </div>
            </div>
        </div>
    </div>
            
        </div>
    </div>

    
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="main-content">
  
        <header class="top-header">
            <div class="search-bar">
                <input type="text" placeholder="Search" class="form-control">
                <i class="bi bi-search"></i>
            </div>
            <div class="header-right">
                <div class="notification-icon">
                    <i class="bi bi-bell"></i>
                    <span class="notification-badge"></span>
                </div>
                
            </div>
        </header>

   
        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>My Advertisements</h2>
                    <p>Manage and track your vehicle listings</p>
                </div>
                <button class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Ad
                </button>
            </div>

 
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop" alt="Vehicle">
                        </div>
                        <div class="vehicle-details">
                            <h4>2022 Honda Civic LX</h4>
                            <h3>Rs 47,500,000</h3>
                            <div class="vehicle-meta">
                                <span><i class="bi bi-calendar"></i> 2022</span>
                                <span><i class="bi bi-speedometer2"></i> 15,000 mi</span>
                                <span><i class="bi bi-geo-alt"></i> Colombo</span>
                            </div>
                            <div class="vehicle-stats">
                                <span>Posted 3 days ago</span>
                            </div>
                            <div class="vehicle-engagement">
                                <span><i class="bi bi-eye"></i> 234 views</span>
                                <span><i class="bi bi-chat"></i> 12 Inquiries</span>
                            </div>
                            <div class="vehicle-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-rocket"></i> Boost
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteAd(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop" alt="Vehicle">
                        </div>
                        <div class="vehicle-details">
                            <h4>2022 Honda Civic LX</h4>
                            <h3>Rs 47,500,000</h3>
                            <div class="vehicle-meta">
                                <span><i class="bi bi-calendar"></i> 2022</span>
                                <span><i class="bi bi-speedometer2"></i> 15,000 mi</span>
                                <span><i class="bi bi-geo-alt"></i> Colombo</span>
                            </div>
                            <div class="vehicle-stats">
                                <span>Posted 3 days ago</span>
                            </div>
                            <div class="vehicle-engagement">
                                <span><i class="bi bi-eye"></i> 234 views</span>
                                <span><i class="bi bi-chat"></i> 12 Inquiries</span>
                            </div>
                            <div class="vehicle-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-rocket"></i> Boost
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteAd(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop" alt="Vehicle">
                        </div>
                        <div class="vehicle-details">
                            <h4>2022 Honda Civic LX</h4>
                            <h3>Rs 47,500,000</h3>
                            <div class="vehicle-meta">
                                <span><i class="bi bi-calendar"></i> 2022</span>
                                <span><i class="bi bi-speedometer2"></i> 15,000 mi</span>
                                <span><i class="bi bi-geo-alt"></i> Colombo</span>
                            </div>
                            <div class="vehicle-stats">
                                <span>Posted 3 days ago</span>
                            </div>
                            <div class="vehicle-engagement">
                                <span><i class="bi bi-eye"></i> 234 views</span>
                                <span><i class="bi bi-chat"></i> 12 Inquiries</span>
                            </div>
                            <div class="vehicle-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-rocket"></i> Boost
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteAd(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop" alt="Vehicle">
                        </div>
                        <div class="vehicle-details">
                            <h4>2022 Honda Civic LX</h4>
                            <h3>Rs 47,500,000</h3>
                            <div class="vehicle-meta">
                                <span><i class="bi bi-calendar"></i> 2022</span>
                                <span><i class="bi bi-speedometer2"></i> 15,000 mi</span>
                                <span><i class="bi bi-geo-alt"></i> Colombo</span>
                            </div>
                            <div class="vehicle-stats">
                                <span>Posted 3 days ago</span>
                            </div>
                            <div class="vehicle-engagement">
                                <span><i class="bi bi-eye"></i> 234 views</span>
                                <span><i class="bi bi-chat"></i> 12 Inquiries</span>
                            </div>
                            <div class="vehicle-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-rocket"></i> Boost
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteAd(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop" alt="Vehicle">
                        </div>
                        <div class="vehicle-details">
                            <h4>2022 Honda Civic LX</h4>
                            <h3>Rs 47,500,000</h3>
                            <div class="vehicle-meta">
                                <span><i class="bi bi-calendar"></i> 2022</span>
                                <span><i class="bi bi-speedometer2"></i> 15,000 mi</span>
                                <span><i class="bi bi-geo-alt"></i> Colombo</span>
                            </div>
                            <div class="vehicle-stats">
                                <span>Posted 3 days ago</span>
                            </div>
                            <div class="vehicle-engagement">
                                <span><i class="bi bi-eye"></i> 234 views</span>
                                <span><i class="bi bi-chat"></i> 12 Inquiries</span>
                            </div>
                            <div class="vehicle-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-warning">
                                    <i class="bi bi-rocket"></i> Boost
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteAd(this)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
</body>
</html>