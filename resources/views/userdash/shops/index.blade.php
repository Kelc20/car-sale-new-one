<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shops - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <style>
        /* Additional styles for shops page */
        .shop-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            height: 100%;
        }
        
        .shop-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-color: #ff6b00;
        }
        
        .shop-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .shop-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .shop-category {
            display: inline-block;
            background: #f0f7ff;
            color: #0066cc;
            padding: 0.2rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .shop-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-active {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-expired {
            background: #e2e3e5;
            color: #383d41;
        }
        
        .shop-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        .shop-info-item i {
            color: #ff6b00;
            width: 20px;
            font-size: 1rem;
        }
        
        .shop-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding-top: 1rem;
            margin-top: 1rem;
            border-top: 1px solid #f0f0f0;
            font-size: 0.8rem;
            color: #888;
        }
        
        .shop-meta i {
            margin-right: 0.25rem;
            color: #ff6b00;
        }
        
        .btn-action {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-action i {
            margin-right: 0.25rem;
        }
        
        .btn-outline-orange {
            color: #ff6b00;
            border-color: #ff6b00;
        }
        
        .btn-outline-orange:hover {
            background-color: #ff6b00;
            color: white;
        }
        
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #e0e0e0;
            background: white;
            color: #666;
        }
        
        .filter-tab:hover {
            border-color: #ff6b00;
            color: #ff6b00;
        }
        
        .filter-tab.active {
            background: #ff6b00;
            color: white;
            border-color: #ff6b00;
        }
        
        .filter-tab .badge {
            background: rgba(0,0,0,0.1);
            color: inherit;
            margin-left: 0.5rem;
        }
        
        .filter-tab.active .badge {
            background: rgba(255,255,255,0.3);
            color: white;
        }
        
        .search-box {
            background: white;
            border-radius: 25px;
            padding: 0.5rem 1rem;
            border: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .search-box i {
            color: #999;
            margin-right: 0.5rem;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            width: 100%;
            outline: none;
            font-size: 0.9rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
            border: 2px dashed #e0e0e0;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #ff6b00;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .empty-state h4 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .empty-state p {
            color: #888;
            margin-bottom: 1.5rem;
        }
        
        .btn-orange {
            background: #ff6b00;
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-orange:hover {
            background: #e65c00;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    @include('userdash.partials.sidebar')
        
    <div class="content-area">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h1>My Shops & Services</h1>
            <p>Manage all your registered automotive shops and services</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>Total Shops</h3>
                        <h2>{{ $stats['total'] }}</h2>
                    </div>
                    <div class="stat-icon orange">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>Approved</h3>
                        <h2>{{ $stats['approved'] }}</h2>
                    </div>
                    <div class="stat-icon green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>Pending</h3>
                        <h2>{{ $stats['pending'] }}</h2>
                    </div>
                    <div class="stat-icon yellow">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-content">
                        <h3>Active Now</h3>
                        <h2>{{ $stats['active'] }}</h2>
                    </div>
                    <div class="stat-icon blue">
                        <i class="bi bi-broadcast"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <button class="filter-tab {{ !request('status') ? 'active' : '' }}" onclick="filterShops('all')">
                    All <span class="badge">{{ $stats['total'] }}</span>
                </button>
                <button class="filter-tab {{ request('status') == 'pending' ? 'active' : '' }}" onclick="filterShops('pending')">
                    Pending <span class="badge">{{ $stats['pending'] }}</span>
                </button>
                <button class="filter-tab {{ request('status') == 'approved' ? 'active' : '' }}" onclick="filterShops('approved')">
                    Approved <span class="badge">{{ $stats['approved'] }}</span>
                </button>
                <button class="filter-tab {{ request('status') == 'rejected' ? 'active' : '' }}" onclick="filterShops('rejected')">
                    Rejected <span class="badge">{{ $stats['rejected'] }}</span>
                </button>
            </div>

            <!-- Add New Button -->
        
        </div>

        <!-- Search Box -->
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchShops" placeholder="Search shops by name, location or category..." value="{{ request('search') }}">
        </div>

        <!-- Shops Grid -->
        @if($shops->count() > 0)
            <div class="row g-4" id="shopsGrid">
                @foreach($shops as $shop)
                    <div class="col-lg-4 col-md-6 shop-item" 
                         data-name="{{ strtolower($shop->shop_name) }}"
                         data-category="{{ strtolower($shop->category->name ?? '') }}"
                         data-city="{{ strtolower($shop->city) }}"
                         data-status="{{ $shop->status }}">
                        <div class="shop-card">
                            <div class="shop-header">
                                <div>
                                    <h4 class="shop-name">{{ $shop->shop_name }}</h4>
                                    <span class="shop-category">{{ $shop->category->name ?? 'Uncategorized' }}</span>
                                </div>
                                @php
                                    $statusClass = '';
                                    $statusText = '';
                                    
                                    if ($shop->status == 'pending') {
                                        $statusClass = 'status-pending';
                                        $statusText = 'Pending';
                                    } elseif ($shop->status == 'approved') {
                                        $statusClass = 'status-approved';
                                        $statusText = 'Approved';
                                    } elseif ($shop->status == 'rejected') {
                                        $statusClass = 'status-rejected';
                                        $statusText = 'Rejected';
                                    }
                                @endphp
                                <span class="shop-status {{ $statusClass }}">{{ $statusText }}</span>
                            </div>

                            <!-- Shop Info -->
                            <div class="shop-info">
                                <div class="shop-info-item">
                                    <i class="bi bi-person"></i>
                                     <span>{{ $shop->owner_name }}</span>
                                </div>
                                <div class="shop-info-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>{{ $shop->city }}, {{ $shop->state }}</span>
                                </div>
                                <div class="shop-info-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>{{ $shop->phone }}</span>
                                </div>
                                <div class="shop-info-item">
                                    <i class="bi bi-envelope"></i>
                                    <span>{{ $shop->email }}</span>
                                </div>
                            </div>

                            <!-- Meta Information -->
                            <div class="shop-meta">
                                <span><i class="bi bi-calendar3"></i> {{ $shop->created_at->format('M d, Y') }}</span>
                                @if($shop->years_in_business)
                                    <span><i class="bi bi-briefcase"></i> {{ $shop->years_in_business }}+ years</span>
                                @endif
                            </div>

                            <!-- Status Badges -->
                            @if($shop->status == 'approved')
                                <div class="mt-2 mb-2">
                                    @php
                                        $isActive = $shop->start_date && $shop->end_date && 
                                                    now() >= $shop->start_date && now() <= $shop->end_date;
                                    @endphp
                                    
                                    @if($isActive)
                                        <span class="badge bg-info status-active">
                                            <i class="bi bi-check-circle-fill me-1"></i>Active
                                        </span>
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-clock"></i> 
                                            Valid until: {{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}
                                        </small>
                                    @else
                                        <span class="badge bg-secondary status-expired">
                                            <i class="bi bi-exclamation-circle me-1"></i>Expired
                                        </span>
                                        @if($shop->end_date && $shop->end_date < now())
                                            <small class="text-danger d-block mt-1">
                                                <i class="bi bi-calendar-x"></i>
                                                Expired on {{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}
                                            </small>
                                        @endif
                                    @endif
                                </div>
                            @endif
<!-- Action Buttons -->
<div class="d-flex gap-2 mt-3">
    <a href="{{ route('user.shops.show', $shop->id) }}" class="btn btn-sm btn-outline-primary flex-fill btn-action">
        <i class="bi bi-eye"></i> View
    </a>
    
    @if(in_array($shop->status, ['pending', 'rejected']))
        <a href="{{ route('user.shops.edit', $shop->id) }}" class="btn btn-sm btn-outline-warning flex-fill btn-action">
            <i class="bi bi-pencil"></i> Edit
        </a>
    @endif
    
    @if($shop->status == 'approved')
        @php
            $endDate = $shop->end_date ? \Carbon\Carbon::parse($shop->end_date) : null;
            $startDate = $shop->start_date ? \Carbon\Carbon::parse($shop->start_date) : null;
            $now = \Carbon\Carbon::now();
            $isActive = $startDate && $endDate && $now >= $startDate && $now <= $endDate;
            
            // Check for pending extension - try different type values
            $pendingExtension = \App\Models\Payment::where('shop_id', $shop->id)
                ->where('status', 'pending')
                ->where(function($q) {
                    $q->where('type', 'shop_extension')
                      ->orWhere('type', 'shop_ext')
                      ->orWhere('type', 'extend')
                      ->orWhere('type', 'extension');
                })
                ->latest()
                ->first();
            
            // Debug - output what type was found
            if($pendingExtension) {
                \Log::info('Found pending extension for shop ' . $shop->id . ' with type: ' . $pendingExtension->type);
            }
        @endphp
        
        @if(!$isActive && !$pendingExtension)
            <button class="btn btn-sm btn-outline-success flex-fill btn-action" onclick="renewShop({{ $shop->id }})">
                <i class="bi bi-arrow-repeat"></i> Renew
            </button>
        @endif
        
        <!-- Extend Button with JavaScript check -->
        <button type="button" 
                class="btn btn-sm btn-outline-success flex-fill btn-action extend-btn"
                data-shop-id="{{ $shop->id }}"
                data-shop-name="{{ $shop->shop_name }}"
                data-has-pending="{{ $pendingExtension ? 'true' : 'false' }}"
                data-pending-date="{{ $pendingExtension ? $pendingExtension->created_at->format('M d, Y') : '' }}">
            <i class="bi bi-arrow-repeat"></i> 
            @if($endDate)
                @php $daysLeft = $now->diffInDays($endDate, false); @endphp
                @if($daysLeft < 0)
                    Renew (Expired)
                @elseif($daysLeft <= 7)
                    Extend ({{ round($daysLeft) }} days left)
                @else
                    Extend
                @endif
            @else
                Activate
            @endif
        </button>
    @endif
    
    <a href="{{ route('frontend.shops.show', $shop->id) }}" class="btn btn-sm btn-outline-orange flex-fill btn-action" target="_blank">
        <i class="bi bi-box-arrow-up-right"></i> Live
    </a>
</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $shops->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <i class="bi bi-shop"></i>
                <h4>No Shops Found</h4>
                <p>You haven't added any shops yet. Start by adding your first shop!</p>
                <a href="{{ route('shop.create') }}" class="btn btn-orange">
                    <i class="bi bi-plus-circle me-2"></i>Add Your First Shop
                </a>
            </div>
        @endif
    </div>
<!-- Pending Extension Warning Modal -->
<div class="modal fade" id="pendingExtensionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Pending Extension Request
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-hourglass-split text-warning" style="font-size: 4rem;"></i>
                <h5 class="mt-3" id="pendingShopName"></h5>
                <p class="text-muted mb-2">
                    You already have a pending extension request submitted on <strong id="pendingRequestDate"></strong>.
                </p>
                <p class="small">Please wait for admin approval before submitting another request.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK, Got It</button>
                <a href="#" id="viewShopLink" class="btn btn-outline-secondary">View Shop Details</a>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Extension Modal -->
<div class="modal fade" id="confirmExtensionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Extend Shop Duration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-shop text-success" style="font-size: 4rem;"></i>
                <h5 class="mt-3" id="confirmShopName"></h5>
                <p class="text-muted mb-2">
                    You are about to extend your shop duration.
                </p>
                <p class="mb-0">Would you like to proceed?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="proceedExtendLink" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>Yes, Proceed
                </a>
            </div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
<script>
$(document).ready(function() {
    let currentShopId = null;
    let currentAction = null;
    let currentExtensionId = null;
    let currentExtensionShopId = null;
    
    // Approve shop
    $('.approve-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'approve';
        $('#confirmTitle').text('Approve Shop');
        $('#confirmMessage').text('Are you sure you want to approve this shop?');
        $('#confirmAction').removeClass('btn-danger').addClass('btn-success').text('Confirm');
        $('#confirmModal').modal('show');
    });
    
    // Reject shop
    $('.reject-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'reject';
        $('#confirmTitle').text('Reject Shop');
        $('#confirmMessage').text('Are you sure you want to reject this shop?');
        $('#confirmAction').removeClass('btn-success').addClass('btn-danger').text('Confirm');
        $('#confirmModal').modal('show');
    });
    
    // Delete shop (Move to Bin)
    $('.delete-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'soft-delete';
        $('#confirmTitle').text('Move Shop to Bin');
        $('#confirmMessage').text('Are you sure you want to move this shop to bin? You can restore it later from the bin.');
        $('#confirmAction').removeClass('btn-success').addClass('btn-danger').text('Confirm');
        $('#confirmModal').modal('show');
    });
    
    // View Extension Details
    $(document).on('click', '.view-extension-btn', function() {
        const extensionId = $(this).data('extension-id');
        const shopId = $(this).data('shop-id');
        const shopName = $(this).data('shop-name');
        const days = $(this).data('days');
        const amount = $(this).data('amount');
        const currentExpiry = $(this).data('current-expiry');
        const paymentSlip = $(this).data('payment-slip');
        const requestDate = $(this).data('created');
        
        // Set modal values
        $('#modal-shop-name').text(shopName);
        $('#modal-shop-id').text(shopId);
        $('#modal-current-expiry').text(currentExpiry || 'Not set');
        $('#modal-request-date').text(requestDate);
        $('#modal-extension-days').text(days + ' days');
        $('#modal-amount').text(parseFloat(amount).toFixed(2));
        
        // Calculate new expiry
        if (currentExpiry && currentExpiry !== '') {
            const currentDate = new Date(currentExpiry);
            const newDate = new Date(currentDate);
            newDate.setDate(currentDate.getDate() + parseInt(days));
            
            $('#calc-current-expiry').text(formatDate(currentDate));
            $('#calc-days').text('+' + days);
            $('#calc-new-expiry').text(formatDate(newDate));
        } else {
            const newDate = new Date();
            newDate.setDate(newDate.getDate() + parseInt(days));
            
            $('#calc-current-expiry').text('Not set');
            $('#calc-days').text('+' + days);
            $('#calc-new-expiry').text(formatDate(newDate) + ' (from today)');
        }
        
        // Set payment slip link
        if (paymentSlip && paymentSlip !== '') {
            $('#modal-payment-slip').attr('href', paymentSlip).show();
        } else {
            $('#modal-payment-slip').hide();
        }
        
        // Store extension data for approval/rejection
        currentExtensionId = extensionId;
        currentExtensionShopId = shopId;
        
        // Show modal
        $('#extensionDetailsModal').modal('show');
    });
    
    // Helper function to format date
    function formatDate(date) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }
    
    // Approve Extension
    $('#approveExtensionBtn').click(function() {
        if (!currentExtensionId) return;
        
        $('#confirmTitle').text('Approve Extension Request');
        $('#confirmMessage').html(`
            <p>Are you sure you want to approve this extension request?</p>
            <div class="alert alert-success">
                <strong>This will add ${$('#modal-extension-days').text()} to the shop's expiry date.</strong>
            </div>
        `);
        $('#confirmAction').removeClass('btn-danger').addClass('btn-success').text('Approve Extension');
        
        // Set action for confirm modal
        currentAction = 'approve-extension';
        
        $('#extensionDetailsModal').modal('hide');
        $('#confirmModal').modal('show');
    });
    
    // Reject Extension
    $('#rejectExtensionBtn').click(function() {
        if (!currentExtensionId) return;
        
        $('#confirmTitle').text('Reject Extension Request');
        $('#confirmMessage').html(`
            <p>Are you sure you want to reject this extension request?</p>
            <p class="text-danger">This action cannot be undone.</p>
        `);
        $('#confirmAction').removeClass('btn-success').addClass('btn-danger').text('Reject Extension');
        
        // Set action for confirm modal
        currentAction = 'reject-extension';
        
        $('#extensionDetailsModal').modal('hide');
        $('#confirmModal').modal('show');
    });
    
    // Confirm Action Handler
    $('#confirmAction').click(function() {
        const $btn = $(this);
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Processing...');
        
        if (currentAction === 'approve-extension') {
            // Handle extension approval
            $.ajax({
                url: '/admin/shop-extensions/' + currentExtensionId + '/approve',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    shop_id: currentExtensionShopId
                },
                success: function(response) {
                    showAlert('success', 'Extension approved successfully! Shop expiry date updated.');
                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr) {
                    let errorMsg = 'Error approving extension';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    showAlert('error', errorMsg);
                    $('#confirmModal').modal('hide');
                },
                complete: function() {
                    $btn.prop('disabled', false).text(originalText);
                }
            });
        } 
        else if (currentAction === 'reject-extension') {
            // Handle extension rejection
            $.ajax({
                url: '/admin/shop-extensions/' + currentExtensionId + '/reject',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    showAlert('success', 'Extension rejected successfully!');
                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr) {
                    let errorMsg = 'Error rejecting extension';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    showAlert('error', errorMsg);
                    $('#confirmModal').modal('hide');
                },
                complete: function() {
                    $btn.prop('disabled', false).text(originalText);
                }
            });
        }
        else {
            // Handle shop actions (approve/reject/delete)
            let url = '';
            let method = 'POST';
            
            if (currentAction === 'approve') {
                url = '/admin/shop-requests/' + currentShopId + '/approve';
                method = 'POST';
            } else if (currentAction === 'reject') {
                url = '/admin/shop-requests/' + currentShopId + '/reject';
                method = 'POST';
            } else if (currentAction === 'soft-delete') {
                url = '/admin/shop-requests/' + currentShopId + '/soft-delete';
                method = 'DELETE';
            }
            
            $.ajax({
                url: url,
                type: method,
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    showAlert('success', 'Action completed successfully!');
                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr) {
                    let errorMessage = 'Something went wrong';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showAlert('error', errorMessage);
                    $('#confirmModal').modal('hide');
                },
                complete: function() {
                    $btn.prop('disabled', false).text(originalText);
                }
            });
        }
    });
    
    // Function to show alerts
    function showAlert(type, message) {
        // Remove any existing alerts
        $('.custom-alert').remove();
        
        // Create alert element
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        
        const alertHtml = `
            <div class="custom-alert alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 9999; min-width: 300px;">
                <div class="d-flex align-items-center">
                    <i class="bi ${icon} me-2"></i>
                    <strong>${type === 'success' ? 'Success!' : 'Error!'}</strong>
                </div>
                <p class="mb-0 mt-1">${message}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(alertHtml);
        
        setTimeout(function() {
            $('.custom-alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 3000);
    }
    
    // Search functionality
    $('#searchBtn').click(function() {
        let search = $('#searchInput').val();
        let status = $('#statusFilter').val();
        let url = '{{ route("admin.shop-requests.index") }}?';
        
        if (search) {
            url += 'search=' + encodeURIComponent(search) + '&';
        }
        
        if (status && status !== 'all') {
            url += 'status=' + encodeURIComponent(status);
        }
        
        window.location.href = url;
    });
    
    // Allow enter key for search
    $('#searchInput').keypress(function(e) {
        if (e.which === 13) {
            $('#searchBtn').click();
        }
    });
    
    // Filter
    $('#statusFilter').change(function() {
        let status = $(this).val();
        let search = $('#searchInput').val();
        let url = '{{ route("admin.shop-requests.index") }}?';
        
        if (search) {
            url += 'search=' + encodeURIComponent(search) + '&';
        }
        
        if (status && status !== 'all') {
            url += 'status=' + encodeURIComponent(status);
        }
        
        window.location.href = url;
    });
});
</script>

   
</body>
</html>