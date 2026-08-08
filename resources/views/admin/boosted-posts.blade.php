@extends('layouts.admin')

@section('title', 'Boosted Posts - Admin Panel')
<style>
    /* Status Badge Styles - Using Bootstrap 5 compatible classes */
    .badge.bg-pending { 
        background-color: #ffc107 !important; 
        color: #000 !important; 
    }
    .badge.bg-approved, 
    .badge.bg-active { 
        background-color: #198754 !important; 
        color: #fff !important; 
    }
    .badge.bg-rejected { 
        background-color: #dc3545 !important; 
        color: #fff !important; 
    }
    .badge.bg-suspended { 
        background-color: #6c757d !important; 
        color: #fff !important; 
    }
    .badge.bg-expired { 
        background-color: #6c757d !important; 
        color: #fff !important; 
    }
    .badge.bg-premium { 
        background-color: #0d6efd !important; 
        color: #fff !important; 
    }
    .badge.bg-standard { 
        background-color: #6c757d !important; 
        color: #fff !important; 
    }
    
    /* Progress bar styling */
    .progress {
        border-radius: 4px;
        overflow: hidden;
        background-color: #e9ecef;
        height: 20px;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
    }
    
    .progress-bar {
        transition: width 0.3s ease;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 20px;
        color: white;
        text-shadow: 0 1px 1px rgba(0,0,0,0.2);
    }
    
    .progress-bar.bg-success {
        background-color: #28a745 !important;
    }
    
    .progress-bar.bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
        text-shadow: 0 1px 1px rgba(255,255,255,0.3);
    }
    
    .progress-bar.bg-danger {
        background-color: #dc3545 !important;
    }
    
    /* Payment slip modal styles */
    #paymentSlipContent img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .view-slip-btn:hover {
        transform: scale(1.1);
        transition: transform 0.2s;
    }
    
    /* Post title and user cell styling */
    .post-title-cell,
    .user-cell {
        min-width: 150px;
    }
    
    /* Table cell alignment */
    .table td {
        vertical-align: middle;
    }
    
    /* Badge container for status with days left */
    .badge {
        padding: 0.5rem 0.65rem;
        font-weight: 500;
        white-space: normal;
        text-align: center;
        line-height: 1.2;
    }
    
    .badge small {
        font-size: 0.7rem;
        display: block;
        margin-top: 2px;
        opacity: 0.9;
    }

    /* Custom Notification Styles */
.custom-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    min-width: 300px;
    max-width: 400px;
    padding: 16px 20px;
    border-radius: 8px;
    background: white;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 9999;
    animation: slideInRight 0.3s ease forwards;
    border-left: 4px solid;
}

.custom-notification.success {
    border-left-color: #28a745;
}

.custom-notification.error {
    border-left-color: #dc3545;
}

.custom-notification.warning {
    border-left-color: #ffc107;
}

.custom-notification.info {
    border-left-color: #17a2b8;
}

.notification-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.custom-notification.success .notification-icon {
    background: #28a745;
    color: white;
}

.custom-notification.error .notification-icon {
    background: #dc3545;
    color: white;
}

.custom-notification.warning .notification-icon {
    background: #ffc107;
    color: #212529;
}

.custom-notification.info .notification-icon {
    background: #17a2b8;
    color: white;
}

.notification-content {
    flex: 1;
}

.notification-title {
    font-weight: 600;
    margin-bottom: 4px;
    font-size: 14px;
}

.custom-notification.success .notification-title {
    color: #28a745;
}

.custom-notification.error .notification-title {
    color: #dc3545;
}

.notification-message {
    font-size: 13px;
    color: #6c757d;
    line-height: 1.4;
}

.notification-close {
    cursor: pointer;
    color: #adb5bd;
    font-size: 18px;
    transition: color 0.2s;
}

.notification-close:hover {
    color: #495057;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

/* Progress bar for auto-hide */
.notification-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: rgba(0,0,0,0.1);
    width: 100%;
}

.notification-progress-bar {
    height: 100%;
    width: 100%;
    animation: progressShrink 3s linear forwards;
}

.custom-notification.success .notification-progress-bar {
    background: #28a745;
}

.custom-notification.error .notification-progress-bar {
    background: #dc3545;
}

@keyframes progressShrink {
    from {
        width: 100%;
    }
    to {
        width: 0%;
    }
}
</style>
@section('content')
<h2 class="page-title mb-4">Boosted Posts</h2>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Active Promotions</h6>
                <h3 class="mb-0">{{ $stats['active'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title">Pending</h6>
                <h3 class="mb-0">{{ $stats['pending'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Expiring Soon</h6>
                <h3 class="mb-0">{{ $stats['expiring'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="card-title">Expired</h6>
                <h3 class="mb-0">{{ $stats['expired'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search for boost requests..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" id="filterBtn">
                        <i class="bi bi-funnel"></i> All Requests
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item filter-item" href="#" data-status="all">All Requests</a></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="active">Active Promotions</a></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="pending">Pending</a></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="expired">Expired</a></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="suspended">Suspended</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="approved">All Approved</a></li>
                        <li><a class="dropdown-item filter-item" href="#" data-status="rejected">Rejected</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Post Title</th>
                        <th>Boost Type</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Promotion Period</th>
                       
                        <th>Actions</th>
                        <th>Payment Slip</th>
                    </tr>
                </thead>
                <tbody id="requestsTable">
@forelse($payments as $payment)
    @php
        $vehicleAd = $payment->vehicleAd;
        $user = $payment->user;
        $price = $payment->price;
        
        // Get payment slip from images table
        $paymentSlip = \App\Models\Image::where('related_id', $payment->id)
            ->where('related_table', 'payments')
            ->where('type', 'payment_slip')
            ->first();
        
        // Parse dates to Carbon instances
        $startDate = $payment->start_date ? \Carbon\Carbon::parse($payment->start_date) : null;
        $endDate = $payment->end_date ? \Carbon\Carbon::parse($payment->end_date) : null;
        
        // Calculate promotion status
        $isActive = $payment->status === 'approved' && $payment->is_active;
        $isExpired = $endDate && now() > $endDate;
        $daysRemaining = 0;
        $progress = 0;
        
        if ($isActive && $startDate && $endDate) {
            $now = now();
            if ($now <= $endDate) {
                $daysRemaining = $endDate->diffInDays($now);
                $totalDays = $startDate->diffInDays($endDate);
                $daysPassed = $startDate->diffInDays($now);
                $progress = $totalDays > 0 ? min(100, ($daysPassed / $totalDays) * 100) : 0;
            }
        }
        
        // Determine status badge
       // Determine status badge
if ($payment->status === 'pending') {
    $statusClass = 'pending'; 
    $statusText = 'Pending';
} elseif ($payment->status === 'approved') {
    if ($isExpired) {
        $statusClass = 'expired'; 
        $statusText = 'Expired';
    } elseif (!$payment->is_active) {
        $statusClass = 'suspended';  
        $statusText = 'Suspended';
    } else {
        $statusClass = 'active'; 
        $statusText = 'Active';
    }
} elseif ($payment->status === 'rejected') {
    $statusClass = 'rejected';  
} else {
    $statusClass = 'secondary';
    $statusText = ucfirst($payment->status);
}
    @endphp
    <tr class="post-row" 
        data-post-id="{{ $payment->id }}"
        data-vehicle-id="{{ $vehicleAd->id ?? '' }}"
        data-post-title="{{ $vehicleAd->make ?? '' }} {{ $vehicleAd->model ?? '' }}"
        data-post-type="{{ $price->name ?? 'Promotion' }}"
        data-post-user="{{ $user->name ?? 'N/A' }}"
        data-post-user-email="{{ $user->email ?? 'N/A' }}"
        data-post-date="{{ $payment->created_at->format('m/d/Y') }}"
        data-post-status="{{ $payment->status }}"
        data-post-amount="{{ $payment->amount }}"
        data-post-duration="{{ $payment->duration_days }} days"
        data-post-address="{{ $payment->address }}"
        data-post-contact="{{ $payment->contact_no }}"
        data-post-description="{{ $payment->description }}"
        data-start-date="{{ $payment->start_date  }}"
        data-end-date="{{ $endDate ? $endDate->format('Y-m-d') : '' }}">
        <td>{{ $payment->id }}</td>
        <td>
            <div class="post-title-cell">
                <strong>{{ $vehicleAd->make ?? 'N/A' }} {{ $vehicleAd->model ?? 'N/A' }}</strong>
                <small class="d-block text-muted">{{ $vehicleAd->year ?? '' }}</small>
            </div>
        </td>
        <td>
            @if($price)
                <span class="badge bg-primary">
                    {{ $price->name }}
                </span>
            @else
                <span class="badge badge-secondary">N/A</span>
            @endif
        </td>
        <td>
            <div class="user-cell">
                <strong>{{ $user->name ?? 'N/A' }}</strong>
                <small class="d-block text-muted">{{ $user->email ?? 'N/A' }}</small>
            </div>
        </td>
        <td>Rs {{ number_format($payment->amount, 2) }}</td>
        <td>
            <span class="badge bg-info">
                {{ $payment->duration_days }} days
            </span>
        </td>
        <td>
            <span class="badge badge-{{ $statusClass }}">
                {{ $statusText }}
                @if($isActive && $daysRemaining > 0)
                    <br><small>{{ $daysRemaining }} days left</small>
                @endif
            </span>
        </td>
        <td>
            @if($startDate && $endDate)
                <div class="small">
                    <div><strong>Start:</strong> {{ $startDate->format('M d, Y') }}</div>
                    <div><strong>End:</strong> {{ $endDate->format('M d, Y') }}</div>
                </div>
            @else
                <span class="text-muted small">Not started</span>
            @endif
        </td>
        
        <td>
           <button class="btn btn-sm btn-light view-post-btn"
    data-bs-toggle="modal" 
    data-bs-target="#postDetailsModal"
    data-post-id="{{ $payment->id }}"
    data-vehicle-id="{{ $vehicleAd ? $vehicleAd->id : '' }}"
    data-post-title="{{ ($vehicleAd ? $vehicleAd->make : '') . ' ' . ($vehicleAd ? $vehicleAd->model : '') }}"
    data-post-type="{{ $price ? $price->name : 'Promotion' }}"
    data-post-user="{{ $user ? $user->name : 'N/A' }}"
    data-post-user-email="{{ $user ? $user->email : 'N/A' }}"
    data-post-date="{{ $payment->created_at ? $payment->created_at->format('m/d/Y') : 'N/A' }}"
    data-post-status="{{ $payment->status }}"
    data-post-amount="{{ $payment->amount }}"
    data-post-duration="{{ $payment->duration_days }} days"
    data-post-address="{{ $payment->address }}"
    data-post-contact="{{ $payment->contact_no }}"
    data-post-description="{{ $payment->description }}"
    data-start-date="{{ $payment->start_date ? $startDate->format('Y-m-d') : '' }}"
    data-end-date="{{ $endDate ? $endDate->format('Y-m-d') : '' }}"
    data-payment-code="{{ $payment->payment_code_used ?? 'N/A' }}"
    data-remind-date="{{ $payment->remind_date ? \Carbon\Carbon::parse($payment->remind_date)->format('Y-m-d') : '' }}">
    <i class="bi bi-eye"></i>
</button>
            @if($payment->status == 'pending')
                <button class="btn btn-sm btn-success approve-btn" data-id="{{ $payment->id }}" title="Approve">
                    <i class="bi bi-check-circle"></i>
                </button>
                <button class="btn btn-sm btn-danger reject-btn" data-id="{{ $payment->id }}" title="Reject">
                    <i class="bi bi-x-circle"></i>
                </button>
            @endif
            
            @if($payment->status == 'approved')
                @if($isActive && !$isExpired)
                    <button class="btn btn-sm btn-warning suspend-btn" data-id="{{ $payment->id }}" title="Suspend">
                        <i class="bi bi-pause-circle"></i>
                    </button>
                @elseif(!$payment->is_active && !$isExpired)
                    <button class="btn btn-sm btn-info resume-btn" data-id="{{ $payment->id }}" title="Resume">
                        <i class="bi bi-play-circle"></i>
                    </button>
                @endif
                
                @if($isExpired)
                    <button class="btn btn-sm btn-secondary" title="Expired" disabled>
                        <i class="bi bi-clock-history"></i>
                    </button>
                @endif
            @endif
                <button class="btn btn-sm btn-danger delete-promotion-btn" 
                            data-id="{{ $payment->id }}"
                            data-title="{{ ($vehicleAd ? $vehicleAd->make : '') . ' ' . ($vehicleAd ? $vehicleAd->model : '') }}"
                            title="Delete Promotion">
                        <i class="bi bi-trash"></i>
                    </button>

        </td>
        <td>
            @if($paymentSlip)
                <button class="btn btn-sm btn-info view-slip-btn" 
                        data-payment-id="{{ $payment->id }}"
                        title="View Payment Slip">
                    <i class="bi bi-receipt"></i>
                </button>
            @else
                <span class="text-muted small">No slip</span>
            @endif



        </td>
    </tr>
@empty
    <tr>
        <td colspan="12" class="text-center py-4">No promotion requests found.</td>
    </tr>
@endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Showing {{ $payments->count() }} of {{ $payments->total() }} boost requests</span>
            <div>
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Post Details Modal -->
<div class="modal fade" id="postDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Promotion Request Details</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="post-details-content">
                    <div class="mb-4">
                        <h6 id="modalPostTitle" class="mb-2"></h6>
                        <div class="mb-3">
                            <span id="modalPostType" class="badge me-2"></span>
                            <span id="modalPostStatus" class="badge"></span>
                        </div>
                        <div class="row text-muted small">
                            <div class="col-6">
                                <div>Requested by <strong id="modalPostUser"></strong></div>
                                <div>Email: <strong id="modalPostUserEmail"></strong></div>
                            </div>
                            <div class="col-6 text-end">
                                <div>Request Date: <strong id="modalPostDate"></strong></div>
                                <div>Request ID: <strong id="modalPostId"></strong></div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Promotion Timeline -->
                    <div class="mb-4">
                        <h6 class="mb-3">Promotion Timeline</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Duration</label>
                                    <div class="h6" id="modalDuration"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Start Date</label>
                                    <div class="h6" id="modalStartDate">-</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">End Date</label>
                                    <div class="h6" id="modalEndDate">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Progress</label>
                            <div id="modalProgress"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Days Remaining</label>
                            <div class="h6" id="modalDaysRemaining">-</div>
                        </div>
                    </div>

                    <hr>

                    <!-- Payment Information -->
                    <div class="mb-4">
                        <h6 class="mb-3">Payment Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Amount</label>
                                    <div class="h6" id="modalAmount"></div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Contact Number</label>
                                    <div class="h6" id="modalContact"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Email</label>
                                    <div class="h6" id="modalEmail"></div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Payment Code</label>
                                    <div class="h6" id="modalPaymentCode">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Address</label>
                            <div class="h6" id="modalAddress"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Description</label>
                            <div class="h6" id="modalDescription"></div>
                        </div>
                    </div>

                    <!-- Vehicle Details -->
                    <div class="mb-4" id="vehicleDetailsSection" style="display: none;">
                        <hr>
                        <h6 class="mb-3">Vehicle Details</h6>
                        <div id="vehicleDetails">
                            <!-- Vehicle details will be loaded via AJAX -->
                        </div>
                    </div>

                    <!-- Payment Slip -->
                    <div class="mb-4" id="paymentSlipSection" style="display: none;">
                        <hr>
                        <h6 class="mb-3">Payment Slip</h6>
                        <div id="paymentSlipImage">
                            <!-- Payment slip will be loaded via AJAX -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="modalRejectBtn" style="display: none;">
                    <i class="bi bi-x-circle"></i> Reject
                </button>
                <button type="button" class="btn btn-success" id="modalApproveBtn" style="display: none;">
                    <i class="bi bi-check-circle"></i> Approve
                </button>
                <button type="button" class="btn btn-warning" id="modalSuspendBtn" style="display: none;">
                    <i class="bi bi-pause-circle"></i> Suspend
                </button>
                <button type="button" class="btn btn-info" id="modalResumeBtn" style="display: none;">
                    <i class="bi bi-play-circle"></i> Resume
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Slip Modal (MISSING FROM YOUR CODE) -->
<div class="modal fade" id="paymentSlipModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-receipt me-2"></i>Payment Slip - Request #<span id="slipPaymentId"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="paymentSlipContent">
                    <!-- Payment slip will be loaded here -->
                </div>
                <div id="paymentSlipLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Loading payment slip...</p>
                </div>
                <div id="paymentSlipError" class="alert alert-danger" style="display: none;">
                    Error loading payment slip
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="downloadSlipBtn" style="display: none;" download>
                    <i class="bi bi-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Action Confirmation Modal -->
<div class="modal fade" id="actionConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-question-circle text-primary" style="font-size: 48px;" id="confirmIcon"></i>
                </div>
                <h5 class="mb-2" id="confirmTitle"></h5>
                <p class="text-muted mb-4" id="confirmMessage"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmActionBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 48px;"></i>
                </div>
                <h5 class="mb-2">Delete Promotion</h5>
                <p class="text-muted mb-2" id="deleteConfirmMessage">
                    Are you sure you want to delete this promotion?
                </p>
                <p class="small text-danger mb-4">
                    This action cannot be undone. All promotion data including payment slips will be permanently removed.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Permanently</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-pending { background-color: #ffc107; color: #000; }
    .badge-approved { background-color: #198754; color: #fff; }
    .badge-rejected { background-color: #dc3545; color: #fff; }
    .badge-suspended { background-color: #6c757d; color: #fff; }
    .badge-premium { background-color: #0d6efd; color: #fff; }
    .badge-standard { background-color: #6c757d; color: #fff; }
    .badge-expired { background-color: #6c757d; color: #fff; }
    .badge-active { background-color: #198754; color: #fff; }
    
    /* Progress bar styling */
    .progress {
        border-radius: 4px;
        overflow: hidden;
    }
    .progress-bar {
        transition: width 0.3s ease;
    }
    
    /* Payment slip modal styles */
    #paymentSlipContent img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .view-slip-btn:hover {
        transform: scale(1.1);
        transition: transform 0.2s;
    }
</style>
@endpush


@push('scripts')
<script>
$(document).ready(function() {
    console.log('=== JQUERY READY ===');
    
    let currentPaymentId = null;
    let currentAction = null;

    // View Post Details
    $('.view-post-btn').on('click', function(e) {
        e.preventDefault();
        
        const $this = $(this);
        const postId = $this.data('post-id');
        const postTitle = $this.data('post-title') || 'N/A';
        const postUser = $this.data('post-user') || 'N/A';
        const postUserEmail = $this.data('post-user-email') || 'N/A';
        const postDate = $this.data('post-date') || 'N/A';
        const postStatus = $this.data('post-status') || 'unknown';
        const postType = $this.data('post-type') || 'Promotion';
        const postAmount = $this.data('post-amount') || '0';
        const postDuration = $this.data('post-duration') || '0 days';
        const postContact = $this.data('post-contact') || 'N/A';
        const postAddress = $this.data('post-address') || 'N/A';
        const postDescription = $this.data('post-description') || 'No description';
        const startDate = $this.data('start-date') || '';
        const endDate = $this.data('end-date') || '';
        const paymentCode = $this.data('payment-code') || 'N/A';
        
        function formatDate(dateString) {
            if (!dateString || dateString === '') return '-';
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return dateString;
            return date.toLocaleDateString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric'
            });
        }
        
        $('#modalPostTitle').text(postTitle);
        $('#modalPostUser').text(postUser);
        $('#modalPostUserEmail').text(postUserEmail);
        $('#modalPostDate').text(postDate);
        $('#modalPostId').text(postId);
        $('#modalAmount').text('Rs ' + parseFloat(postAmount).toFixed(2));
        $('#modalDuration').text(postDuration);
        $('#modalContact').text(postContact);
        $('#modalEmail').text(postUserEmail);
        $('#modalAddress').text(postAddress);
        $('#modalDescription').text(postDescription);
        $('#modalPaymentCode').text(paymentCode);
        $('#modalStartDate').text(formatDate(startDate));
        $('#modalEndDate').text(formatDate(endDate));
        
        $('#modalPostType').removeClass().addClass('badge bg-primary me-2').text(postType);
        
        let statusClass = 'secondary';
        if (postStatus === 'pending') statusClass = 'warning';
        else if (postStatus === 'approved') statusClass = 'success';
        else if (postStatus === 'rejected') statusClass = 'danger';
        
        $('#modalPostStatus').removeClass().addClass('badge badge-' + statusClass).text(postStatus.toUpperCase());
        
        const today = new Date();
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (startDate && endDate && !isNaN(start.getTime()) && !isNaN(end.getTime())) {
            const totalDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            const daysPassed = Math.ceil((today - start) / (1000 * 60 * 60 * 24));
            const daysRemaining = Math.ceil((end - today) / (1000 * 60 * 60 * 24));
            const progress = totalDays > 0 ? Math.min(100, (daysPassed / totalDays) * 100) : 0;
            
            $('#modalProgress').html(`
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar ${progress > 80 ? 'bg-danger' : progress > 50 ? 'bg-warning' : 'bg-success'}" 
                        role="progressbar" style="width: ${progress}%" aria-valuenow="${progress}" 
                        aria-valuemin="0" aria-valuemax="100">${Math.round(progress)}%</div>
                </div>
            `);
            $('#modalDaysRemaining').text(daysRemaining > 0 ? `${daysRemaining} days` : 'Ended');
        } else {
            $('#modalProgress').html('<span class="text-muted">-</span>');
            $('#modalDaysRemaining').text('-');
        }
        
        new bootstrap.Modal(document.getElementById('postDetailsModal')).show();
    });

    // View payment slip
    $(document).on('click', '.view-slip-btn', function(e) {
        e.preventDefault();
        const paymentId = $(this).data('payment-id');
        $('#slipPaymentId').text(paymentId);
        loadPaymentSlipModal(paymentId);
        $('#paymentSlipModal').modal('show');
    });

    // Filter requests
    $('.filter-item').click(function(e) {
        e.preventDefault();
        const status = $(this).data('status');
        $('#filterBtn').html(`<i class="bi bi-funnel"></i> ${$(this).text()}`);
        filterRequests(status);
    });

    // Search requests
    $('#searchBtn').click(function() {
        const searchTerm = $('#searchInput').val();
        searchRequests(searchTerm);
    });

    // Action buttons - Approve, Reject, Suspend, Resume
    $(document).on('click', '.approve-btn', function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Approve Request', 'Are you sure you want to approve this promotion request?', 'check-circle', 'success');
        currentAction = 'approve';
    });

    $(document).on('click', '.reject-btn', function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Reject Request', 'Are you sure you want to reject this promotion request?', 'x-circle', 'danger');
        currentAction = 'reject';
    });

    $(document).on('click', '.suspend-btn', function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Suspend Promotion', 'Are you sure you want to suspend this active promotion?', 'pause-circle', 'warning');
        currentAction = 'suspend';
    });

    $(document).on('click', '.resume-btn', function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Resume Promotion', 'Are you sure you want to resume this suspended promotion?', 'play-circle', 'info');
        currentAction = 'resume';
    });

    // DELETE BUTTON HANDLER - Using dedicated delete modal
    $(document).on('click', '.delete-promotion-btn', function(e) {
        e.preventDefault();
        const paymentId = $(this).data('id');
        const title = $(this).data('title') || 'this promotion';
        
        console.log('Delete clicked for promotion:', paymentId, title);
        
        // Store payment ID in the confirm button
        $('#confirmDeleteBtn').data('payment-id', paymentId);
        $('#deleteConfirmMessage').text(`Are you sure you want to delete the promotion for "${title}"?`);
        
        // Show delete modal
        $('#deleteConfirmModal').modal('show');
    });

    // Handle delete confirmation
$('#confirmDeleteBtn').click(function() {
    const paymentId = $(this).data('payment-id');
    
    console.log('Delete confirmed for payment ID:', paymentId); // Debug log
    
    if (!paymentId) {
        showCustomNotification('error', 'Invalid payment ID');
        $('#deleteConfirmModal').modal('hide');
        return;
    }
    
    // Hide modal
    $('#deleteConfirmModal').modal('hide');
    
    // Show loading on button
    const $deleteBtn = $(`.delete-promotion-btn[data-id="${paymentId}"]`);
    const originalHtml = $deleteBtn.html();
    $deleteBtn.html('<span class="spinner-border spinner-border-sm" role="status"></span>').prop('disabled', true);
    
    // Get CSRF token
    const token = $('meta[name="csrf-token"]').attr('content');
    
    console.log('Sending delete request for ID:', paymentId); // Debug log
    
    // Perform delete
    $.ajax({
        url: '/admin/boosted-posts/' + paymentId,
        type: 'POST',
        data: {
            _token: token,
            _method: 'DELETE'
        },
        dataType: 'json',
        success: function(response) {
            console.log('Delete success response:', response); // Debug log
            
            if (response.success) {
                // Remove row with animation
                $(`tr[data-post-id="${paymentId}"]`).fadeOut(500, function() {
                    $(this).remove();
                    if ($('#requestsTable tr').length === 0) {
                        $('#requestsTable').html('<tr><td colspan="12" class="text-center py-4">No promotion requests found.</td></tr>');
                    }
                });
                showCustomNotification('success', 'Promotion deleted successfully');
            } else {
                showCustomNotification('error', response.message || 'Failed to delete promotion');
                $deleteBtn.html(originalHtml).prop('disabled', false);
            }
        },
        error: function(xhr, status, error) {
            console.error('Delete error - Full response:', xhr); // Debug log
            console.error('Status:', status);
            console.error('Error:', error);
            
            let errorMessage = 'Something went wrong';
            
            // Try to get error message from response
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
            } else if (xhr.status === 404) {
                errorMessage = 'Promotion not found';
            } else if (xhr.status === 403) {
                errorMessage = 'You do not have permission to delete this promotion';
            } else if (xhr.status === 500) {
                errorMessage = 'Server error. Please check logs.';
            }
            
            showCustomNotification('error', errorMessage);
            $deleteBtn.html(originalHtml).prop('disabled', false);
        }
    });
});

    // Modal action buttons
    $('#modalApproveBtn').click(function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Approve Request', 'Are you sure you want to approve this promotion request?', 'check-circle', 'success');
        currentAction = 'approve';
    });

    $('#modalRejectBtn').click(function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Reject Request', 'Are you sure you want to reject this promotion request?', 'x-circle', 'danger');
        currentAction = 'reject';
    });

    $('#modalSuspendBtn').click(function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Suspend Promotion', 'Are you sure you want to suspend this active promotion?', 'pause-circle', 'warning');
        currentAction = 'suspend';
    });

    $('#modalResumeBtn').click(function() {
        currentPaymentId = $(this).data('id');
        showConfirmation('Resume Promotion', 'Are you sure you want to resume this suspended promotion?', 'play-circle', 'info');
        currentAction = 'resume';
    });

    // Confirm action for approve/reject/suspend/resume
    $('#confirmActionBtn').click(function() {
        if (!currentPaymentId || !currentAction) {
            showCustomNotification('error', 'Invalid action');
            $('#actionConfirmModal').modal('hide');
            return;
        }
        
        performAction(currentPaymentId, currentAction);
    });

    function showConfirmation(title, message, icon, color) {
        $('#confirmTitle').text(title);
        $('#confirmMessage').text(message);
        
        let iconClass = 'bi-question-circle';
        if (icon === 'trash') iconClass = 'bi-trash';
        else if (icon === 'check-circle') iconClass = 'bi-check-circle';
        else if (icon === 'x-circle') iconClass = 'bi-x-circle';
        else if (icon === 'pause-circle') iconClass = 'bi-pause-circle';
        else if (icon === 'play-circle') iconClass = 'bi-play-circle';
        
        $('#confirmIcon').removeClass().addClass(`bi ${iconClass} text-${color}`);
        $('#confirmActionBtn').removeClass().addClass(`btn btn-${color}`);
        $('#actionConfirmModal').modal('show');
    }

    function performAction(paymentId, action) {
        const $btn = $(`.${action}-btn[data-id="${paymentId}"]`);
        const originalHtml = $btn.html();
        $btn.html('<span class="spinner-border spinner-border-sm" role="status"></span>').prop('disabled', true);
        
        $.ajax({
            url: '/admin/boosted-posts/' + paymentId + '/' + action,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                $('#actionConfirmModal').modal('hide');
                if (response.success) {
                    location.reload();
                } else {
                    showCustomNotification('error', response.message || 'Action failed');
                    $btn.html(originalHtml).prop('disabled', false);
                }
            },
            error: function(xhr) {
                $('#actionConfirmModal').modal('hide');
                showCustomNotification('error', xhr.responseJSON?.message || 'Something went wrong');
                $btn.html(originalHtml).prop('disabled', false);
            }
        });
    }

    function loadPaymentSlipModal(paymentId) {
        $('#paymentSlipLoading').show();
        $('#paymentSlipContent').html('');
        $('#paymentSlipError').hide();
        $('#downloadSlipBtn').hide();
        
        $.ajax({
            url: '/admin/boosted-posts/slip/' + paymentId,
            type: 'GET',
            success: function(response) {
                $('#paymentSlipLoading').hide();
                if (response.has_slip) {
                    $('#paymentSlipContent').html(response.html);
                    const imgSrc = $('#paymentSlipContent').find('img').attr('src');
                    if (imgSrc) {
                        $('#downloadSlipBtn').attr('href', imgSrc).show();
                    }
                } else {
                    $('#paymentSlipContent').html('<div class="alert alert-info">No payment slip uploaded for this payment.</div>');
                }
            },
            error: function() {
                $('#paymentSlipLoading').hide();
                $('#paymentSlipError').show();
            }
        });
    }

    function filterRequests(status) {
        $.ajax({
            url: '{{ route("admin.boosted-posts.filter") }}',
            type: 'GET',
            data: { status: status },
            success: function(response) {
                $('#requestsTable').html(response);
            },
            error: function() {
                showCustomNotification('error', 'Error filtering requests');
            }
        });
    }

    function searchRequests(searchTerm) {
        $.ajax({
            url: '{{ route("admin.boosted-posts.search") }}',
            type: 'GET',
            data: { search: searchTerm },
            success: function(response) {
                $('#requestsTable').html(response);
            },
            error: function() {
                showCustomNotification('error', 'Error searching requests');
            }
        });
    }

    // Custom notification function
    function showCustomNotification(type, message, duration = 3000) {
        $('.custom-notification').remove();
        
        if ($('#notification-container').length === 0) {
            $('body').append('<div id="notification-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>');
        }
        
        let icon = type === 'success' ? '✓' : '✗';
        let title = type === 'success' ? 'Success' : 'Error';
        
        const notificationId = 'notif-' + Date.now();
        const notificationHtml = `
            <div id="${notificationId}" class="custom-notification ${type}">
                <div class="notification-icon">${icon}</div>
                <div class="notification-content">
                    <div class="notification-title">${title}</div>
                    <div class="notification-message">${message}</div>
                </div>
                <div class="notification-close" onclick="closeNotification('${notificationId}')">×</div>
                <div class="notification-progress">
                    <div class="notification-progress-bar" style="animation-duration: ${duration}ms;"></div>
                </div>
            </div>
        `;
        
        $('#notification-container').append(notificationHtml);
        
        setTimeout(function() {
            closeNotification(notificationId);
        }, duration);
    }

    window.closeNotification = function(notificationId) {
        const $notification = $('#' + notificationId);
        if ($notification.length) {
            $notification.css('animation', 'slideOutRight 0.3s ease forwards');
            setTimeout(function() {
                $notification.remove();
            }, 300);
        }
    };
});
</script>
@endpush