<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Packages - Broker Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <style>
        /* Additional styles for packages page */
        .package-card {
            border: 1px solid #eaeef2;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            background: white;
            transition: all 0.3s;
        }
        .package-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .package-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .package-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }
        .package-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #3498db;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }
        .feature-list li {
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        .feature-list li i {
            color: #27ae60;
            margin-right: 10px;
        }
        .badge-days {
            background: #f8f9fa;
            color: #7f8c8d;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .active-package {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .progress-custom {
            height: 8px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            margin-top: 10px;
        }
        .progress-custom .progress-bar {
            background: white;
            border-radius: 10px;
        }
    </style>
</head>
<body>
     
    <!-- Sidebar - EXACT same as favorite.blade.php -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <h2>Logo</h2>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('index') }}" class="nav-item">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('my-ads') }}" class="nav-item">
                <i class="bi bi-megaphone"></i>
                <span>My Ads</span>
            </a>

            <a href="{{ route('user.advertisements') }}" class="nav-item {{ request()->routeIs('user.advertisements') ? 'active' : '' }}">
                <i class="bi bi-badge-ad"></i>
                <span>My Advertisements</span>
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
            <a href="{{ route('boosted-posts2') }}" class="nav-item">
                <i class="bi bi-rocket"></i>
                <span>Boosted Posts</span>
            </a>
            <a href="{{ route('user.offers') }}" class="nav-item">
                <i class="bi bi-chat-left-quote"></i>
                <span>Received Offers</span>
            </a>

            <!-- My Packages - Only visible to broker role - ACTIVE -->
            @if(auth()->user() && auth()->user()->role === 'broker')
            <a href="{{ route('broker.packages') }}" class="nav-item active">
                <i class="bi bi-box-seam"></i>
                <span>My Packages</span>
            </a>
            @endif
        </nav>
        
        <div class="logout-section">
            <a href="{{ route('settings') }}" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="{{ route('help-support') }}" class="nav-item">
                <i class="bi bi-question-circle"></i>
                <span>Help & Support</span>
            </a>
            <div class="user-profile" style="margin-left: 10px;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}&background=0D8ABC&color=fff" alt="User">
                <div class="user-info">
                    <h6>{{ auth()->user()->name ?? 'User' }}</h6>
                    @php
                        $role = auth()->user()->role ?? 'user';
                        $roleDisplay = ucfirst($role);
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

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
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

        <!-- Content Area - DYNAMIC DATA FROM CONTROLLER -->
        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>My Packages</h2>
                    <p>Manage your active packages and purchase new ones</p>
                </div>
            </div>

            <!-- PENDING REQUESTS ALERT - DYNAMIC -->
            @if(isset($pendingRequests) && $pendingRequests->count() > 0)
            <div class="alert alert-warning mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-hourglass-half fa-2x me-3"></i>
                    <div>
                        <strong>Pending Request:</strong> 
                        You have {{ $pendingRequests->count() }} pending package request(s). 
                        Please wait for admin approval.
                    </div>
                </div>
            </div>
            @endif

            <!-- ACTIVE PACKAGES SECTION - DYNAMIC -->
            <div class="row mb-4">
                <div class="col-12">
                    <h4>Active Packages ({{ $activePackages->count() ?? 0 }})</h4>
                </div>
                
                @if(isset($activePackages) && $activePackages->count() > 0)
                    @foreach($activePackages as $purchase)
                        @php
                            $package = $purchase->price;
                            $daysRemaining = $purchase->expires_at ? now()->diffInDays($purchase->expires_at, false) : 0;
                            $progressPercentage = $package && $package->duration_days > 0 ? min(100, ($daysRemaining / $package->duration_days) * 100) : 0;
                           $limits = ['post' => $purchase->posts_used ?? 0, 'ad' => $purchase->ads_used ?? 0  ];
                            $packageLimits = $package ? json_decode($package->category_limits ?? '{}', true) : [];
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="active-package">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="text-white mb-0">{{ $package->name ?? 'Package' }}</h5>
                                    <span class="badge bg-light text-dark">{{ floor($daysRemaining) }} days left</span>
                                </div>
                                @if(isset($packageLimits['post']) && $packageLimits['post'] > 0)
                                <div class="mt-3">
                                    <small>Posts: {{ $limits['post'] ?? 0 }}/{{ $packageLimits['post'] == 9999 ? '∞' : $packageLimits['post'] }} used</small>
                                    @if($packageLimits['post'] != 9999)
                                    <div class="progress-custom">
                                        @php $postPercentage = $packageLimits['post'] > 0 ? min(100, (($limits['post'] ?? 0) / $packageLimits['post']) * 100) : 0; @endphp
                                        <div class="progress-bar" style="width: {{ $postPercentage }}%"></div>
                                    </div>
                                    @endif
                                </div>
                                @endif
                                
                                @if(isset($packageLimits['ad']) && $packageLimits['ad'] > 0)
                                <div class="mt-2">
                                    <small>Ads: {{ $limits['ad'] ?? 0 }}/{{ $packageLimits['ad'] == 9999 ? '∞' : $packageLimits['ad'] }} used</small>
                                    @if($packageLimits['ad'] != 9999)
                                    <div class="progress-custom">
                                        @php $adPercentage = $packageLimits['ad'] > 0 ? min(100, (($limits['ad'] ?? 0) / $packageLimits['ad']) * 100) : 0; @endphp
                                        <div class="progress-bar" style="width: {{ $adPercentage }}%"></div>
                                    </div>
                                    @endif
                                </div>
                                @endif
                                
                                <div class="mt-3">
                                    <span class="badge bg-success">Active</span>
                                    <small class="ms-2 text-white-50">Expires: {{ $purchase->expires_at ? $purchase->expires_at->format('M d, Y') : 'N/A' }}</small>
                                </div>
                                <small class="text-white-50">Purchased: {{ $purchase->created_at ? $purchase->created_at->format('M d, Y') : 'N/A' }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-secondary">
                            <i class="bi bi-info-circle me-2"></i> No active packages found.
                        </div>
                    </div>
                @endif
            </div>

            <!-- FREE TRIAL SECTION - DYNAMIC -->
@if(isset($freePackage) && $freePackage)
    @php 
        $freeLimits = json_decode($freePackage->category_limits ?? '{}', true);
        $freePosts = isset($freeLimits['post']) ? $freeLimits['post'] : 0;
        $freeAds = isset($freeLimits['ad']) ? $freeLimits['ad'] : 0;
    @endphp
    
    @if(isset($hasActiveFreePackage) && $hasActiveFreePackage)
    <div class="alert alert-success mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle fa-2x me-3"></i>
            <div>
                <strong>Free Package Active!</strong><br>
                {{ $freePosts }} Posts • {{ $freeAds }} Ads
            </div>
        </div>
    </div>
    @elseif(isset($hasPendingFreeRequest) && $hasPendingFreeRequest)
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-hourglass-half fa-2x me-3"></i>
            <div>
                <strong>Free Package Request Pending</strong><br>
                Your request is waiting for admin approval.
            </div>
        </div>
    </div>
    @elseif(isset($hasUsedFreePackageBefore) && $hasUsedFreePackageBefore)
    <div class="alert alert-secondary mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-gift fa-2x me-3"></i>
            <div>
                <strong>Free Trial Used</strong><br>
                You've already used your free trial. Please purchase a paid package.
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-warning mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-gift fa-2x me-3"></i>
            <div>
                <strong>Free Trial Available!</strong><br>
                Get {{ $freePosts }} Posts and {{ $freeAds }} Ads for FREE. Limited to one per broker.
            </div>
            <button class="btn btn-success ms-auto" data-bs-toggle="modal" data-bs-target="#freePackageModal">
                Request Free Package
            </button>
        </div>
    </div>
    @endif
@endif

            <!-- AVAILABLE PACKAGES SECTION - DYNAMIC -->
            <div class="row mb-4">
                <div class="col-12">
                    <h4>Available Packages ({{ $packages->total() ?? 0 }})</h4>
                </div>
                
                @if(isset($packages) && $packages->count() > 0)
                    @foreach($packages as $package)
                        @php $limits = json_decode($package->category_limits ?? '{}', true); @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="package-card">
                                <div class="package-header">
                                    <span class="package-name">{{ $package->name }}</span>
                                    <span class="badge-days">{{ $package->duration_days }} Days</span>
                                    @if($package->is_popular ?? false)
                                        <span class="badge bg-danger ms-2">POPULAR</span>
                                    @endif
                                </div>
                                <div class="package-price">Rs.{{ number_format($package->price, 2) }}</div>
                                <ul class="feature-list">
                                    @foreach($limits as $key => $value)
                                        @if($value > 0)
                                            <li>
                                                <i class="bi bi-check-circle"></i> 
                                                {{ $value == 9999 ? 'Unlimited' : $value }} {{ ucfirst(str_replace('_', ' ', $key)) }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                                <a href="{{ route('packages.show', $package->id) }}" class="btn btn-primary w-100">Purchase Now</a>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($packages->hasPages())
                    <div class="col-12 mt-3">
                        {{ $packages->links() }}
                    </div>
                    @endif
                @else
                    <div class="col-12">
                        <div class="alert alert-secondary">
                            <i class="bi bi-info-circle me-2"></i> No packages available at the moment.
                        </div>
                    </div>
                @endif
            </div>

            <!-- PURCHASE HISTORY SECTION - DYNAMIC -->
<div class="row">
    <div class="col-12">
        <h4>Purchase History</h4>
        
        <!-- Desktop: Table (hidden on mobile) -->
        <div class="table-responsive d-none d-md-block">
            <table class="table">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Purchase Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($purchaseHistory) && $purchaseHistory->count() > 0)
                        @foreach($purchaseHistory as $purchase)
                            @php 
                                $package = $purchase->price;
                                $today = now();
                                $expiryDate = $purchase->expires_at;
                                
                                // Check if package is expired
                                $isExpired = $expiryDate && $expiryDate < $today;
                                
                                // Determine status
                                if ($isExpired && $purchase->status == 'approved') {
                                    $status = 'expired';
                                    $badgeClass = 'bg-secondary';
                                    $statusDisplay = 'Expired';
                                } elseif ($purchase->status == 'approved') {
                                    $status = 'active';
                                    $badgeClass = 'bg-success';
                                    $statusDisplay = 'Active';
                                } elseif ($purchase->status == 'pending') {
                                    $badgeClass = 'bg-warning';
                                    $statusDisplay = 'Pending';
                                } elseif ($purchase->status == 'rejected') {
                                    $badgeClass = 'bg-danger';
                                    $statusDisplay = 'Rejected';
                                } else {
                                    $badgeClass = 'bg-secondary';
                                    $statusDisplay = ucfirst($purchase->status);
                                }
                            @endphp
                            <tr>
                                <td>{{ $package->name ?? 'N/A' }}</td>
                                <td>{{ $purchase->created_at ? $purchase->created_at->format('M d, Y') : 'N/A' }}</td>
                                <td>Rs.{{ number_format($purchase->amount_paid ?? 0, 2) }}</td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ $statusDisplay }}</span>
                                </td>
                                <td>
                                    {{ $expiryDate ? $expiryDate->format('M d, Y') : 'N/A' }}
                                    @if($isExpired)
                                        <span class="text-danger ms-1">(Expired)</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center">No purchase history found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Mobile: Cards (shown only on mobile) -->
        <div class="d-block d-md-none">
            @if(isset($purchaseHistory) && $purchaseHistory->count() > 0)
                @foreach($purchaseHistory as $purchase)
                    @php 
                        $package = $purchase->price;
                        $today = now();
                        $expiryDate = $purchase->expires_at;
                        
                        // Check if package is expired
                        $isExpired = $expiryDate && $expiryDate < $today;
                        
                        // Determine status
                        if ($isExpired && $purchase->status == 'approved') {
                            $status = 'expired';
                            $badgeClass = 'bg-secondary';
                            $statusDisplay = 'Expired';
                        } elseif ($purchase->status == 'approved') {
                            $status = 'active';
                            $badgeClass = 'bg-success';
                            $statusDisplay = 'Active';
                        } elseif ($purchase->status == 'pending') {
                            $badgeClass = 'bg-warning';
                            $statusDisplay = 'Pending';
                        } elseif ($purchase->status == 'rejected') {
                            $badgeClass = 'bg-danger';
                            $statusDisplay = 'Rejected';
                        } else {
                            $badgeClass = 'bg-secondary';
                            $statusDisplay = ucfirst($purchase->status);
                        }
                    @endphp
                    
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $package->name ?? 'N/A' }}</h5>
                                <span class="badge {{ $badgeClass }}">{{ $statusDisplay }}</span>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-6">
                                    <small class="text-muted">Purchase Date</small>
                                    <div>{{ $purchase->created_at ? $purchase->created_at->format('M d, Y') : 'N/A' }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Amount</small>
                                    <div>Rs.{{ number_format($purchase->amount_paid ?? 0, 2) }}</div>
                                </div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted">Expiry Date</small>
                                    <div>
                                        {{ $expiryDate ? $expiryDate->format('M d, Y') : 'N/A' }}
                                        @if($isExpired)
                                            <span class="badge bg-danger ms-2">Expired</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                    <p>No purchase history found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
        </div>
    </div>

    <!-- Free Package Request Modal - DYNAMIC -->
    <div class="modal fade" id="freePackageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Free Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ isset($freePackage) ? route('packages.request-free', $freePackage->id) : '#' }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="{{ auth()->user()->name ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ auth()->user()->email ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact_number" placeholder="Enter your phone number" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms" required>
                            <label class="form-check-label">
                                I agree this is limited to one per broker account
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script>
        // Mobile toggle sidebar
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>