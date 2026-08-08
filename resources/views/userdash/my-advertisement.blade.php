<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Advertisements</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    
    <style>
        /* Additional styles for advertisements page - matching packages page */
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
        }
        
       .main-content {
    padding: 20px 30px;
    margin-left: 150px; /* adjust to match your sidebar width */
    width: calc(100% - 150px);
}

        
        /* Header Styles - matching packages page */
        .page-header {
            background: white;
            padding: 30px 50px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 25px;
        }
        
        .page-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .btn-new-ad {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 25px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-new-ad:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Table Card - matching packages page card style */
      .section-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    padding: 25px;
    width: 100%;
}

        
       .section-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #2c3e50;
    text-align: left;
}
        
        /* Table Styles  */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        
        .table {
            margin-bottom: 0;
            width: 100%;
        }
        
        .table thead th {
            background: #f8fafd;
            border-bottom: 2px solid #e9ecef;
            color: #2c3e50;
            font-weight: 600;
            font-size: 1rem;
            padding: 15px 12px;
            text-align: left;
            white-space: nowrap;
        }
        
        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
            color: #4a5568;
            font-size: 0.98rem;
            text-align: left;
        }
        
        .table tbody tr:hover {
            background-color: #f8fafd;
            transition: all 0.3s ease;
        }
        
        /* Badge Styles - matching received-offers page */
        .badge-custom {
            padding: 5px 10px;
            font-weight: 500;
            font-size: 0.75rem;
            border-radius: 4px;
            display: inline-block;
        }
        
        .badge-approved {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-package {
            background: #e0f2fe;
            color: #0369a1;
        }
        
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-paid {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-active {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-expired {
            background: #f1f5f9;
            color: #64748b;
        }
        
        .badge-scheduled {
            background: #cffafe;
            color: #0891b2;
        }
        
        .badge-secondary {
            background: #e2e8f0;
            color: #64748b;
        }
        
        .duration-badge {
            background: #f8f9fa;
            color: #7f8c8d;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        /* Amount Styles */
        .amount-free {
            background: #e0f2fe;
            color: #0369a1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .amount-paid {
            font-weight: 600;
            color: #059669;
            font-size: 0.85rem;
        }
        
        /* Action Button - matching received-offers page */
        .btn-view {
            background: white;
            border: 1px solid #e2e8f0;
            color: #4a5568;
            padding: 5px 12px;
            font-size: 0.8rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .btn-view:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        .btn-view i {
            font-size: 0.85rem;
            margin-right: 3px;
        }
        
        /* Pagination - matching received-offers page */
        .pagination-info {
            color: #718096;
            font-size: 0.9rem;
        }
        
        .pagination {
            gap: 5px;
        }
        
        .page-link {
            border: 1px solid #e2e8f0;
            color: #4a5568;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 0.85rem;
        }
        
        .page-item.active .page-link {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        /* Border top for pagination */
        .border-top {
            border-top: 1px solid #eaeef2 !important;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
        }
        
        .empty-state h5 {
            margin-top: 20px;
            color: #6c757d;
        }
        
        .empty-state p {
            color: #95a5a6;
            margin-bottom: 25px;
        }
        
        /* Text colors */
        .text-muted-small {
            color: #718096;
            font-size: 0.75rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        padding: 15px;
        width: 100%;
    }
    
    .page-header {
        padding: 20px 15px;
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }
    
    .btn-new-ad {
        width: 100%;
        text-align: center;
    }
    
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards */
    .mobile-cards {
        display: block !important;
    }
    
    .pagination-info {
        text-align: center;
        margin-bottom: 15px;
    }
    
    .d-flex.justify-content-between.align-items-center.mt-4 {
        flex-direction: column;
    }
}
        /* Modal Design Improvement */
.modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.modal-header {
    background: #f8fafd;
    border-bottom: 1px solid #e9ecef;
}

.modal-title {
    font-weight: 600;
    color: #2c3e50;
}

/* Info Card Inside Modal */
.info-card {
    background: #f9fbff;
    padding: 18px;
    border-radius: 10px;
    border: 1px solid #e6eef8;
}

.info-card h6 {
    font-weight: 600;
    margin-bottom: 15px;
    color: #34495e;
    font-size: 15px;
}

/* Info Rows */
.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 1px dashed #e1e8f0;
}

.info-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #6c757d;
    font-size: 14px;
}

.info-value {
    font-size: 14px;
    color: #2c3e50;
    text-align: right;
}

/* Improve modal footer */
.modal-footer {
    border-top: 1px solid #e9ecef;
    background: #f8fafd;
}

/* Extend Modal Styles */
.price-card {
    cursor: pointer;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
    border-radius: 8px;
    margin-bottom: 10px;
}

.price-card:hover {
    border-color: #28a745;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
}

.price-card.selected {
    border-color: #28a745;
    background-color: #f0fff0;
}

.price-card .card-body {
    padding: 12px;
}

.price-card .card-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
}

.price-card .price {
    color: #28a745;
    font-weight: bold;
    font-size: 16px;
}

.extension-badge {
    background: #e0f2fe;
    color: #0369a1;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
    display: inline-block;
}
/* Code validation styles */
.code-validation {
    font-size: 14px;
    margin-top: 5px;
}
.code-valid {
    color: #28a745;
}
.code-invalid {
    color: #dc3545;
}
/* Payment section styles - like advertise page */
.payment-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 20px;
    border: 2px dashed #dee2e6;
}

.payment-section-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #495057;
}

.price-card {
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
    background: white;
}

.price-card:hover {
    border-color: #28a745;
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(40,167,69,0.1);
}

.price-card.selected {
    border-color: #28a745;
    background: rgba(40,167,69,0.05);
}

.price-amount {
    font-size: 20px;
    font-weight: bold;
    color: #28a745;
}

.price-per-day {
    font-size: 12px;
    color: #6c757d;
}

.total-display {
    background: linear-gradient(45deg, #28a745, #20c997);
    color: white;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
}

.total-display h3 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 0;
}

/* Show mobile cards only on mobile */
.mobile-cards {
    display: none;
}

/* Mobile card styles */
.mobile-cards .ad-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.mobile-cards .ad-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.mobile-cards .ad-card-id {
    font-weight: 600;
    color: #667eea;
}

.mobile-cards .ad-card-company {
    font-weight: 600;
    margin-bottom: 12px;
}

.mobile-cards .ad-card-company small {
    display: block;
    font-size: 0.8rem;
    color: #6c757d;
}

.mobile-cards .ad-card-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px dashed #f0f0f0;
}

.mobile-cards .ad-card-label {
    color: #6c757d;
    font-size: 0.85rem;
}

.mobile-cards .ad-card-value {
    font-size: 0.9rem;
    font-weight: 500;
    text-align: right;
}

.mobile-cards .ad-card-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 15px;
    padding-top: 10px;
    border-top: 1px solid #e9ecef;
}

.mobile-cards .ad-card-actions .btn {
    flex: 1;
    min-width: calc(50% - 4px);
    padding: 8px 5px;
    font-size: 0.8rem;
}
/* Mobile sidebar styles - add this inside your existing style tag */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        position: fixed;
        z-index: 1000;
        width: 280px;
        height: 100vh;
        background: white;
        left: 0;
        top: 0;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .mobile-toggle {
        display: flex !important;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 999;
        background: #0D8ABC;
        border: none;
        color: white;
        width: 45px;
        height: 45px;
        border-radius: 8px;
        font-size: 24px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }
}

/* Make sure mobile toggle is hidden on desktop */
@media (min-width: 769px) {
    .mobile-toggle {
        display: none !important;
    }
}

    </style>
</head>
<body>
    
    
    <div class="main-content">
        @include('userdash.partials.sidebar')<br><br>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2" style="font-size: 1.2rem;"></i>
                <strong>Success!</strong>
            </div>
            <p class="mb-0 mt-1">{{ session('success') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.2rem;"></i>
                <strong>Error!</strong>
            </div>
            <p class="mb-0 mt-1">{{ session('error') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
        <!-- Header -->
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h2>My Advertisements</h2>
                <p class="text-muted">Manage your advertisement requests</p>
            </div>
            <a href="{{ route('advertise.create') }}" class="btn btn-new-ad text-white">
                <i class="bi bi-plus-circle me-2"></i>New Advertisement
            </a>
        </div>

        <!-- Table Card -->
        <div class="section-card">
            <h3 class="section-title">Advertisement Requests</h3>
            
            @if($requests->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-megaphone"></i>
                    <h5 class="mt-3">No Advertisements Yet</h5>
                    <p class="mb-4">You haven't submitted any advertisement requests.</p>
                    <a href="#" class="btn btn-new-ad text-white">
                        <i class="bi bi-plus-circle me-2"></i>Create Your First Ad
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Ad Type</th>
                                <th>Duration</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Ad Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $item)
                            @php
                                // Calculate ad status for approved ads
                                $adStatus = '';
                                $adStatusClass = '';
                                if($item->status == 'approved' && $item->start_date) {
                                    if(now()->lt($item->start_date)) {
                                        $adStatus = 'Scheduled';
                                        $adStatusClass = 'badge-scheduled';
                                    } elseif(now()->gte($item->start_date) && now()->lte($item->end_date)) {
                                        $adStatus = 'Active';
                                        $adStatusClass = 'badge-active';
                                    } elseif(now()->gt($item->end_date)) {
                                        $adStatus = 'Expired';
                                        $adStatusClass = 'badge-expired';
                                    }
                                } elseif($item->status == 'approved') {
                                    $adStatus = 'Pending';
                                    $adStatusClass = 'badge-pending';
                                } else {
                                    $adStatus = 'N/A';
                                    $adStatusClass = 'badge-secondary';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <span class="fw-semibold">#{{ $item->id }}</span>
                                </td>
                                <td>
                                    <strong>{{ $item->company_name }}</strong><br>
                                    <small class="text-muted">{{ $item->email }}</small>
                                </td>
                                <td>
                                    <span class="text-capitalize">{{ str_replace('-', ' ', $item->ad_type) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $item->duration_days }} days</span>
                                </td>
                                <td>
                                    @if($item->amount > 0)
                                        <span class="text-success fw-bold">Rs. {{ number_format($item->amount) }}</span>
                                    @else
                                        <span class="badge bg-info">FREE</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($item->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($item->status == 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->payment_status == 'free')
                                        <span class="badge bg-info">Package</span>
                                    @elseif($item->payment_status == 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($item->payment_status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'approved')
                                        <span class="badge {{ $adStatusClass }}">{{ $adStatus }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $adStatus }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $item->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                <div class="d-flex gap-2">
                                    <button type="button" 
                                        class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailsModal-{{ $item->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button type="button" 
                                        class="btn btn-outline-warning btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal-{{ $item->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    
                                   
                                    <!-- EXTEND BUTTON - Visible to all, but only functional for expired ads -->
                                    <button type="button" 
                                        class="btn btn-outline-success btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#extendModal-{{ $item->id }}"
                                        title="{{ $item->end_date && $item->end_date->isPast() ? 'Extend this advertisement' : 'Can only extend expired ads' }}"
                                        @if(!$item->end_date || !$item->end_date->isPast())
                                            disabled
                                        @endif>
                                        <i class="bi bi-clock-history"></i>
                                    </button>
                                    
                                    <button type="button" 
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="confirmDelete({{ $item->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                
                                <!-- Show extension status if any -->
                                @if($item->extension_status == 'pending')
                                    <div class="mt-1">
                                        <span class="badge bg-warning">Extension Pending</span>
                                    </div>
                                @elseif($item->extension_status == 'approved')
                                    <div class="mt-1">
                                        <span class="badge bg-success">Extended</span>
                                    </div>
                                @endif
                                
                                <!-- Delete Form (hidden) -->
                                <form id="delete-form-{{ $item->id }}" 
                                    action="{{ route('user.advertisements.destroy', $item->id) }}" 
                                    method="POST" 
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards View -->
<div class="mobile-cards">
    @foreach($requests as $item)
    <div class="ad-card">
        <div class="ad-card-header">
            <span class="ad-card-id">#{{ $item->id }}</span>
            <div>
                @if($item->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($item->status == 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($item->status == 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @endif
            </div>
        </div>
        
        <div class="ad-card-company">
            {{ $item->company_name }}
            <small>{{ $item->email }}</small>
        </div>
        
        <div class="ad-card-row">
            <span class="ad-card-label">Type:</span>
            <span class="ad-card-value">{{ str_replace('-', ' ', $item->ad_type) }}</span>
        </div>
        
        <div class="ad-card-row">
            <span class="ad-card-label">Duration:</span>
            <span class="ad-card-value">{{ $item->duration_days }} days</span>
        </div>
        
        <div class="ad-card-row">
            <span class="ad-card-label">Amount:</span>
            <span class="ad-card-value">
                @if($item->amount > 0)
                    Rs. {{ number_format($item->amount) }}
                @else
                    <span class="badge bg-info">FREE</span>
                @endif
            </span>
        </div>
        
        <div class="ad-card-row">
            <span class="ad-card-label">Payment:</span>
            <span class="ad-card-value">
                @if($item->payment_status == 'free') <span class="badge bg-info">Package</span>
                @elseif($item->payment_status == 'paid') <span class="badge bg-success">Paid</span>
                @else <span class="badge bg-warning">Pending</span> @endif
            </span>
        </div>
        
        <div class="ad-card-actions">
    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $item->id }}">
        <i class="bi bi-eye"></i> View
    </button>
    <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal-{{ $item->id }}">
        <i class="bi bi-pencil"></i> Edit
    </button>
    
    <!-- EXTEND BUTTON for mobile -->
    @if($item->status == 'approved' && $item->end_date && $item->end_date->isPast())
    <button type="button" 
        class="btn btn-outline-success btn-sm"
        data-bs-toggle="modal" 
        data-bs-target="#extendModal-{{ $item->id }}">
        <i class="bi bi-clock-history"></i> Extend
    </button>
    @endif
    
    <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete({{ $item->id }})">
        <i class="bi bi-trash"></i> Delete
    </button>
</div>
    </div>
    @endforeach
</div>

                @foreach($requests as $item)
                    <!-- Extend Modal - Only for expired ads -->
                    @if($item->status == 'approved' && $item->end_date && now()->gt($item->end_date))
                        @include('userdash.extend-advertisement', ['item' => $item])
                    @endif
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <div class="pagination-info">
                        Showing {{ $requests->firstItem() }} to {{ $requests->lastItem() }} of {{ $requests->total() }} entries
                    </div>
                    <div>
                        {{ $requests->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Details Modals -->
    @foreach($requests as $item)
    <div class="modal fade" id="detailsModal-{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-megaphone me-2"></i>Advertisement Details #{{ $item->id }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <!-- Company Details -->
                        <div class="col-md-6">
                            <div class="info-card">
                                <h6><i class="bi bi-building me-2"></i>Company Details</h6>
                                <div class="info-row">
                                    <span class="info-label">Company:</span>
                                    <span class="info-value">{{ $item->company_name }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value">{{ $item->email }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Phone:</span>
                                    <span class="info-value">{{ $item->phone }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Advertisement Details -->
                        <div class="col-md-6">
                            <div class="info-card">
                                <h6><i class="bi bi-card-text me-2"></i>Advertisement Details</h6>
                                <div class="info-row">
                                    <span class="info-label">Type:</span>
                                    <span class="info-value text-capitalize">{{ str_replace('-', ' ', $item->ad_type) }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Duration:</span>
                                    <span class="info-value">{{ $item->duration_days }} days</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Target:</span>
                                    <span class="info-value">{{ $item->target_audience ?? 'All Users' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Submitted:</span>
                                    <span class="info-value">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status and Payment -->
                        <div class="col-md-6">
                            <div class="info-card">
                                <h6><i class="bi bi-info-circle me-2"></i>Status</h6>
                                <div class="info-row">
                                    <span class="info-label">Request:</span>
                                    <span class="info-value">
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($item->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Payment:</span>
                                    <span class="info-value">
                                        @if($item->payment_status == 'free')
                                            <span class="badge bg-info">Free (Package)</span>
                                        @elseif($item->payment_status == 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </span>
                                </div>
                                
                                @if($item->status == 'approved' && $item->start_date)
                                <hr>
                                <div class="info-row">
                                    <span class="info-label">Start Date:</span>
                                    <span class="info-value">{{ $item->start_date->format('d/m/Y') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">End Date:</span>
                                    <span class="info-value">{{ $item->end_date->format('d/m/Y') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Current:</span>
                                    <span class="info-value">
                                        @if(now()->lt($item->start_date))
                                            <span class="badge bg-info">Scheduled</span>
                                        @elseif(now()->gte($item->start_date) && now()->lte($item->end_date))
                                            <span class="badge bg-success">Active</span>
                                        @elseif(now()->gt($item->end_date))
                                            <span class="badge bg-secondary">Expired</span>
                                        @endif
                                    </span>
                                </div>
                                @endif

                                @if($item->status == 'rejected' && $item->rejection_reason)
                                <hr>
                                <div class="info-row">
                                    <span class="info-label">Reason:</span>
                                    <span class="info-value text-danger">{{ $item->rejection_reason }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Details -->
                        @if($item->payment)
                        <div class="col-md-6">
                            <div class="info-card">
                                <h6><i class="bi bi-credit-card me-2"></i>Payment Details</h6>
                                <div class="info-row">
                                    <span class="info-label">Amount:</span>
                                    <span class="info-value text-success fw-bold">Rs. {{ number_format($item->payment->amount, 2) }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Payer:</span>
                                    <span class="info-value">{{ $item->payment->name }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Contact:</span>
                                    <span class="info-value">{{ $item->payment->contact_no }}</span>
                                </div>
                                
                                @if($item->payment->paymentSlip)
                                <div class="info-row">
                                    <span class="info-label">Slip:</span>
                                    <span class="info-value">
                                        <img src="{{ asset('storage/' . $item->payment->paymentSlip->path) }}" 
                                             style="max-width: 100px; max-height: 100px; border-radius: 5px; cursor: pointer;"
                                             onclick="window.open(this.src, '_blank')">
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Advertisement Image -->
                        @if($item->image)
                        <div class="col-12">
                            <div class="info-card">
                                <h6><i class="bi bi-image me-2"></i>Advertisement Image</h6>
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $item->image->path) }}" 
                                         style="max-height: 200px; border-radius: 8px; cursor: pointer;"
                                         onclick="window.open(this.src, '_blank')"
                                         class="img-fluid">
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Notes -->
                        @if($item->notes)
                        <div class="col-12">
                            <div class="info-card">
                                <h6><i class="bi bi-pencil me-2"></i>Additional Notes</h6>
                                <p class="mb-0">{{ $item->notes }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
<div class="modal fade" id="editModal-{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil-square me-2"></i>Edit Advertisement #{{ $item->id }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.advertisements.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        After editing, your advertisement will need admin approval again.
                        @if($item->status == 'approved')
                        <br><small>The current active period will continue after admin approval.</small>
                        @endif
                    </div>
                    
                    <div class="row g-3">
                        <!-- Company Details -->
                        <div class="col-md-6">
                            <label class="form-label">Company Name *</label>
                            <input type="text" name="company_name" class="form-control" 
                                   value="{{ $item->company_name }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" 
                                   value="{{ $item->email }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" 
                                   value="{{ $item->phone }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Address *</label>
                            <input type="text" name="address" class="form-control" 
                                   value="{{ $item->address ?? '' }}" required>
                        </div>
                        
                        <!-- Advertisement Details -->
                        <div class="col-md-6">
                            <label class="form-label">Ad Type *</label>
                            <select name="ad_type" class="form-select" required>
                                <option value="">Select Advertisement Type</option>
                                <option value="banner-top" {{ $item->ad_type == 'banner-top' ? 'selected' : '' }}>Top Banner</option>
                                <option value="banner-side" {{ $item->ad_type == 'banner-side' ? 'selected' : '' }}>Side Banner</option>
                                <option value="banner-bottom" {{ $item->ad_type == 'banner-bottom' ? 'selected' : '' }}>Bottom Banner</option>
                                <option value="sponsored-listing" {{ $item->ad_type == 'sponsored-listing' ? 'selected' : '' }}>Sponsored Listing</option>
                                <option value="newsletter" {{ $item->ad_type == 'newsletter' ? 'selected' : '' }}>Newsletter Advertisement</option>
                                <option value="social-media" {{ $item->ad_type == 'social-media' ? 'selected' : '' }}>Social Media Package</option>
                                <option value="video" {{ $item->ad_type == 'video' ? 'selected' : '' }}>Video Advertisement</option>
                            </select>
                        </div>
                        
                         <!-- 🔴 FIXED: Duration field is now READONLY - user cannot edit -->
                        <div class="col-md-6">
                            <label class="form-label">Duration (days) *</label>
                            <input type="number" name="duration_days" class="form-control bg-light" 
                                   value="{{ $item->duration_days }}" 
                                   min="1" max="365" 
                                   readonly 
                                   style="background-color: #e9ecef; cursor: not-allowed;">
                            <small class="text-muted">
                                <i class="bi bi-lock me-1"></i>
                                Duration cannot be changed after submission
                            </small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Target Audience</label>
                            <select name="target_audience" class="form-select">
                                <option value="">All Users (Default)</option>
                                <option value="buyers" {{ $item->target_audience == 'buyers' ? 'selected' : '' }}>Car Buyers</option>
                                <option value="sellers" {{ $item->target_audience == 'sellers' ? 'selected' : '' }}>Car Sellers</option>
                                <option value="brokers" {{ $item->target_audience == 'brokers' ? 'selected' : '' }}>Brokers</option>
                                <option value="dealers" {{ $item->target_audience == 'dealers' ? 'selected' : '' }}>Dealers</option>
                            </select>
                        </div>
                        
                        <!-- Current Image -->
                        @if($item->image)
                        <div class="col-12">
                            <label class="form-label">Current Advertisement Image</label>
                            <div>
                                <img src="{{ asset('storage/' . $item->image->path) }}" 
                                     style="max-height: 100px; border-radius: 5px;">
                            </div>
                        </div>
                        @endif
                        
                        <!-- New Image Upload -->
                        <div class="col-12">
                            <label class="form-label">Change Advertisement Image (optional)</label>
                            <input type="file" name="ad_image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        
                        <!-- Notes -->
                        <div class="col-12">
                            <label class="form-label">Additional Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ $item->notes }}</textarea>
                        </div>
                        
                        <!-- Read-only Info -->
                        <div class="col-12">
                            <div class="bg-light p-3 rounded">
                                <small class="text-muted d-block">
                                    <i class="bi bi-calendar me-1"></i> Submitted: {{ $item->created_at->format('M d, Y') }}
                                </small>
                                @if($item->status == 'approved' && $item->start_date)
                                <small class="text-muted d-block">
                                    <i class="bi bi-clock-history me-1"></i> Current Period: {{ $item->start_date->format('M d, Y') }} - {{ $item->end_date->format('M d, Y') }}
                                </small>
                                @endif
                                @if($item->payment)
                                <small class="text-muted d-block">
                                    <i class="bi bi-credit-card me-1"></i> Amount Paid: Rs. {{ number_format($item->payment->amount) }}
                                </small>
                                @endif
                                <small class="text-muted d-block mt-2">
                                    <i class="bi bi-info-circle me-1 text-warning"></i>
                                    <span class="text-dark">Original duration: {{ $item->duration_days }} days (cannot be changed)</span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-2"></i>Submit for Approval
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    @endforeach

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this advertisement? This action cannot be undone.')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const mobileToggle = document.getElementById('mobileToggle');
    
    if (!sidebar || !mobileToggle) return;
    
    // Create overlay if it doesn't exist
    let overlay = document.querySelector('.sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.style.cssText = 'display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:999;';
        document.body.appendChild(overlay);
    }
    
    // Toggle sidebar
    function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
        
        if (sidebar.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    
    // Close sidebar
    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }
    
    // Mobile toggle click
    mobileToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleSidebar();
    });
    
    // Overlay click
    overlay.addEventListener('click', closeSidebar);
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });
});
</script>
</body>
</html>