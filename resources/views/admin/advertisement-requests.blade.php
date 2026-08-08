@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Advertisement Requests</h1>
        <!-- Add a link to the bin -->
        <a href="{{ route('admin.bin') }}" class="btn btn-outline-danger">
            <i class="bi bi-trash"></i> View Bin
            @php
                $binCount = \App\Models\AdvertiseRequest::onlyTrashed()->count();
            @endphp
            @if($binCount > 0)
                <span class="badge bg-danger">{{ $binCount }}</span>
            @endif
        </a>
    </div>

    <!-- Statistics Cards - All in one row with auto width -->
<div class="row mb-4">
    <div class="col">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div>
                    <h6 class="card-title">Total</h6>
                    <h2 class="mb-0">{{ $totalRequests }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div>
                    <h6 class="card-title">Pending</h6>
                    <h2 class="mb-0">{{ $pendingCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div>
                    <h6 class="card-title">Approved</h6>
                    <h2 class="mb-0">{{ $approvedCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div>
                    <h6 class="card-title">Rejected</h6>
                    <h2 class="mb-0">{{ $rejectedCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <div>
                    <h6 class="card-title">Expired</h6>
                    <h2 class="mb-0">{{ $expiredCount }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Filter Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.advertisement-requests.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Status</label>
                    <select name="payment_status" class="form-select">
                        <option value="">All Payments</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="free" {{ request('payment_status') == 'free' ? 'selected' : '' }}>Free</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Company, Email or Phone" value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

        <!-- Mobile Cards Container - Add this after statistics cards -->
    <div class="mobile-ads-container">
        @forelse($requests as $item)
        <div class="mobile-ad-card">
            {{-- Card Header --}}
            <div class="mobile-card-header">
                <div>
                    <div class="mobile-id">#{{ $item->id }} - {{ $item->company_name }}</div>
                    <div class="mobile-company">by {{ $item->user->name ?? 'N/A' }}</div>
                </div>
                <span class="badge {{ $item->status == 'pending' ? 'bg-warning' : ($item->status == 'approved' ? 'bg-success' : 'bg-danger') }}">
                    {{ ucfirst($item->status) }}
                </span>
            </div>
            
            {{-- Info Grid --}}
            <div class="mobile-info-grid">
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Ad Type</span>
                    <span class="mobile-info-value">{{ str_replace('-', ' ', ucfirst($item->ad_type)) }}</span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Duration</span>
                    <span class="mobile-info-value">{{ $item->duration_days }} days</span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Date</span>
                    <span class="mobile-info-value">{{ $item->created_at->format('Y-m-d') }}</span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Payment Status</span>
                    <span class="mobile-info-value">
                        @if($item->payment_status == 'free')
                            <span class="badge bg-info">Package</span>
                        @elseif($item->payment_status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </span>
                </div>
            </div>
            
            {{-- Contact Section --}}
            <div class="mobile-contact-section">
                <div class="mobile-contact-item">
                    <i class="bi bi-envelope"></i>
                    <span>{{ $item->email }}</span>
                </div>
                <div class="mobile-contact-item">
                    <i class="bi bi-telephone"></i>
                    <span>{{ $item->phone }}</span>
                </div>
            </div>
            
            {{-- Payment/Amount Section --}}
            <div class="mobile-payment-section">
                <div>
                    <span class="mobile-info-label">Amount</span>
                    @if($item->amount > 0)
                        <div class="mobile-amount">Rs. {{ number_format($item->amount, 2) }}</div>
                    @else
                        <span class="mobile-free">FREE</span>
                    @endif
                </div>
                <div>
                    <span class="mobile-info-label">Status</span>
                    <div>
                        @if($item->payment_status == 'free')
                            <span class="badge bg-info">Package</span>
                        @elseif($item->payment_status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </div>
                </div>
            </div>
            
            {{-- Action Buttons --}}
            <div class="mobile-actions">
                <a href="{{ route('admin.advertisement-requests.show', $item->id) }}" 
                   class="mobile-action-btn" title="View Details">
                    <i class="bi bi-eye"></i> View
                </a>
                
                <form action="{{ route('admin.advertisements.softDelete', $item->id) }}" 
                      method="POST" 
                      class="mobile-action-form" 
                      onsubmit="return confirm('Are you sure you want to move this advertisement to bin? You can restore it later from the bin.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="mobile-action-btn" title="Move to Bin">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
            <h5>No advertisement requests found</h5>
            <p class="text-muted">There are no advertisement requests to display.</p>
        </div>
        @endforelse
        
        {{-- Mobile Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $requests->links() }}
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company</th>
                            <th>Contact</th>
                            <th>Ad Type</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th> <!-- Changed from "Action" to "Actions" -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $item)
                        <tr>
                            <td>#{{ $item->id }}</td>
                            <td>
                                <strong>{{ $item->company_name }}</strong><br>
                                <small>{{ $item->user->name ?? 'N/A' }}</small>
                            </td>
                            <td>
                                {{ $item->email }}<br>
                                <small>{{ $item->phone }}</small>
                            </td>
                            <td>{{ str_replace('-', ' ', ucfirst($item->ad_type)) }}</td>
                            <td>{{ $item->duration_days }} days</td>
                            <td>
                                @if($item->amount > 0)
                                    Rs. {{ number_format($item->amount, 2) }}
                                @else
                                    <span class="badge bg-info">FREE</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($item->status == 'approved')
                                    @if($item->end_date && $item->end_date < now())
                                        <span class="badge bg-secondary">Expired</span>
                                    @else
                                        <span class="badge bg-success">Approved</span>
                                    @endif
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($item->payment_status == 'free')
                                    <span class="badge bg-info">Package</span>
                                @elseif($item->payment_status == 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.advertisement-requests.show', $item->id) }}" 
                                       class="btn btn-sm btn-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- DELETE BUTTON - Move to Bin -->
                                    <form action="{{ route('admin.advertisements.softDelete', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline" 
                                          onsubmit="return confirm('Are you sure you want to move this advertisement to bin? You can restore it later from the bin.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Move to Bin">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                <h5>No advertisement requests found</h5>
                                <p class="text-muted">There are no advertisement requests to display.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add this JavaScript for AJAX delete (optional - for better UX) -->
@push('scripts')

@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-ads-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-ad-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with ID and status */
    .mobile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-id {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
    }
    
    .mobile-company {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    /* Card info grid */
    .mobile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-info-item {
        display: flex;
        flex-direction: column;
    }
    
    .mobile-info-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-info-value {
        font-size: 0.9rem;
        color: #212529;
        font-weight: 500;
    }
    
    /* Contact section */
    .mobile-contact-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
    }
    
    .mobile-contact-item:last-child {
        margin-bottom: 0;
    }
    
    .mobile-contact-item i {
        width: 20px;
        color: #6c757d;
        margin-right: 0.5rem;
    }
    
    /* Payment and amount section */
    .mobile-payment-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .mobile-amount {
        font-weight: 600;
        color: #28a745;
    }
    
    .mobile-free {
        background: #17a2b8;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    /* Action buttons */
    .mobile-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    
    .mobile-action-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem;
        font-size: 0.85rem;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 6px;
        color: #495057;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .mobile-action-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-action-btn i {
        margin-right: 0.25rem;
    }
    
    .mobile-action-form {
        flex: 1;
    }
    
    .mobile-action-form button {
        width: 100%;
    }
    
    /* Badge styles */
    .badge.bg-warning { background: #ffc107; color: #212529; }
    .badge.bg-success { background: #28a745; color: white; }
    .badge.bg-danger { background: #dc3545; color: white; }
    .badge.bg-info { background: #17a2b8; color: white; }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-ads-container {
        display: none;
    }
}
</style>
@endpush


<script>
$(document).ready(function() {
    // Handle delete with AJAX (optional)
    $('.delete-ad-btn').click(function(e) {
        e.preventDefault();
        
        const $form = $(this).closest('form');
        const $btn = $(this);
        const $row = $btn.closest('tr');
        
        if (!confirm('Are you sure you want to move this advertisement to bin? You can restore it later from the bin.')) {
            return false;
        }
        
        // Disable button and show loading
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            success: function(response) {
                showAlert('success', 'Advertisement moved to bin successfully!');
                $row.fadeOut(500, function() {
                    $(this).remove();
                    // Check if table is empty
                    if ($('tbody tr').length === 0) {
                        location.reload(); // Reload to show empty state
                    }
                });
            },
            error: function(xhr) {
                let errorMsg = 'Error moving to bin';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                showAlert('error', errorMsg);
                $btn.prop('disabled', false).html('<i class="bi bi-trash"></i>');
            }
        });
    });
    
    function showAlert(type, message) {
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
});
</script>
@endpush

<style>
.stat-card {
    transition: transform 0.2s;
    border: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.stat-icon {
    font-size: 2.5rem;
    opacity: 0.3;
}
.btn-group .btn {
    margin-right: 2px;
}
</style>
@endsection