@extends('layouts.admin')

@section('title', 'Shop Requests - Admin Panel')

@section('content')
<div class="container-fluid">
    <h2 class="page-title mb-4">Shop Requests</h2>
    
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Total Shops</h6>
                    <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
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
                    <h6 class="card-title">Approved</h6>
                    <h3 class="mb-0">{{ $stats['approved'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Rejected</h6>
                    <h3 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter and Search with Bin Link -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search shops..." id="searchInput" value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="statusFilter">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.bin') }}" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> View Bin 
                        @if(isset($stats['trashed']) && $stats['trashed'] > 0)
                            <span class="badge bg-danger">{{ $stats['trashed'] }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Shops Container - Add this after stats cards --}}
<div class="mobile-shops-container">
    @forelse($shops as $shop)
    @php
        $endDate = $shop->status == 'approved' && $shop->end_date ? \Carbon\Carbon::parse($shop->end_date) : null;
        $now = \Carbon\Carbon::now();
        $daysLeft = $endDate ? $now->diffInDays($endDate, false) : null;
        
        $pendingExtension = \App\Models\Payment::where('shop_id', $shop->id)
            ->whereIn('type', ['extend', 'shop_extension', 'shop_ext'])
            ->where('status', 'pending')
            ->latest()
            ->first();
        
        $approvedExtension = \App\Models\Payment::where('shop_id', $shop->id)
            ->whereIn('type', ['extend', 'shop_extension', 'shop_ext'])
            ->where('status', 'approved')
            ->latest()
            ->first();
    @endphp
    
    <div class="mobile-shop-card">
        {{-- Card Header --}}
        <div class="mobile-card-header">
            <div>
                <div class="mobile-shop-name">{{ $shop->shop_name }}</div>
                <div class="mobile-shop-location">
                    <i class="bi bi-geo-alt"></i> {{ $shop->city }}, {{ $shop->state }}
                </div>
            </div>
            <span class="mobile-shop-id">#{{ $shop->id }}</span>
        </div>
        
        {{-- Status Badge --}}
        <div class="mb-2">
            @if($shop->status == 'pending')
                <span class="badge bg-warning">Pending</span>
            @elseif($shop->status == 'approved')
                <span class="badge bg-success">Approved</span>
            @elseif($shop->status == 'rejected')
                <span class="badge bg-danger">Rejected</span>
            @endif
        </div>
        
        {{-- Owner Section --}}
        <div class="mobile-owner-section">
            <div class="mobile-owner-item">
                <i class="bi bi-person"></i>
                <span><strong>Owner:</strong> {{ $shop->owner_name }}</span>
            </div>
            <div class="mobile-owner-item">
                <i class="bi bi-telephone"></i>
                <span><strong>Phone:</strong> {{ $shop->phone }}</span>
            </div>
        </div>
        
        {{-- Info Grid --}}
        <div class="mobile-info-grid">
            <div class="mobile-info-item">
                <div class="mobile-info-label">Category</div>
                <div class="mobile-info-value">{{ $shop->category->name ?? 'N/A' }}</div>
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Payment</div>
                @if($shop->payment)
                    @if($shop->payment->status == 'pending')
                        <span class="payment-badge pending">Pending</span>
                    @elseif($shop->payment->status == 'approved')
                        <span class="payment-badge paid">Paid</span>
                    @elseif($shop->payment->status == 'rejected')
                        <span class="payment-badge rejected">Rejected</span>
                    @endif
                @else
                    <span class="payment-badge none">No Payment</span>
                @endif
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Duration</div>
                <div class="mobile-info-value">{{ $shop->payment->duration_days ?? 'N/A' }} days</div>
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Amount</div>
                <div class="mobile-info-value amount">
                    @if($shop->payment)
                        Rs {{ number_format($shop->payment->amount, 2) }}
                    @else
                        N/A
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Expiry Section --}}
        @if($shop->status == 'approved')
        <div class="mobile-expiry-section">
            <div class="mobile-expiry-row">
                <span class="mobile-info-label">End Date</span>
                <span class="fw-bold">{{ $endDate ? $endDate->format('M d, Y') : 'Not set' }}</span>
            </div>
            @if($endDate)
            <div class="mobile-expiry-row">
                <span class="mobile-info-label">Status</span>
                @if($daysLeft > 0)
                    <span class="mobile-days-left {{ $daysLeft <= 7 ? 'warning' : 'success' }}">
                        {{ round($daysLeft) }} days left
                    </span>
                @elseif($daysLeft < 0)
                    <span class="mobile-days-left danger">
                        Expired {{ abs(round($daysLeft)) }} days ago
                    </span>
                @else
                    <span class="mobile-days-left warning">Expires today</span>
                @endif
            </div>
            @endif
        </div>
        @endif
        
        {{-- Extension Section --}}
        @if($shop->status == 'approved' && ($pendingExtension || $approvedExtension))
        <div class="mobile-extension-section">
            @if($pendingExtension)
                <div class="mobile-extension-header">
                    <span class="fw-bold"><i class="bi bi-arrow-repeat"></i> Extension Pending</span>
                    <span class="badge bg-warning">{{ $pendingExtension->duration_days }} days</span>
                </div>
                <div class="mobile-extension-details">
                    <div>Amount: Rs {{ number_format($pendingExtension->amount, 2) }}</div>
                    <div>Requested: {{ $pendingExtension->created_at->format('M d, Y') }}</div>
                </div>
                <button class="mobile-extension-btn view-extension-btn"
                        data-extension-id="{{ $pendingExtension->id }}"
                        data-shop-id="{{ $shop->id }}"
                        data-shop-name="{{ $shop->shop_name }}"
                        data-days="{{ $pendingExtension->duration_days }}"
                        data-amount="{{ $pendingExtension->amount }}"
                        data-current-expiry="{{ $shop->end_date ? \Carbon\Carbon::parse($shop->end_date)->format('Y-m-d') : '' }}"
                        data-payment-slip="{{ $pendingExtension->payment_slip_id ? asset('storage/' . \App\Models\Image::find($pendingExtension->payment_slip_id)->path) : '' }}"
                        data-created="{{ $pendingExtension->created_at->format('M d, Y') }}">
                    <i class="bi bi-eye"></i> View Extension
                </button>
            @elseif($approvedExtension)
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-check-circle-fill text-success"></i> Extended</span>
                    <span class="badge bg-success">{{ $approvedExtension->duration_days }} days</span>
                </div>
                <div class="small text-muted mt-1">
                    {{ $approvedExtension->approved_at ? \Carbon\Carbon::parse($approvedExtension->approved_at)->format('M d, Y') : '' }}
                </div>
            @endif
        </div>
        @endif
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            <a href="{{ route('admin.shop-requests.show', $shop->id) }}" class="mobile-action-btn view">
                <i class="bi bi-eye"></i> View
            </a>
            
            @if($shop->status == 'pending')
                <button class="mobile-action-btn approve approve-shop" data-id="{{ $shop->id }}">
                    <i class="bi bi-check-circle"></i> Approve
                </button>
                <button class="mobile-action-btn reject reject-shop" data-id="{{ $shop->id }}">
                    <i class="bi bi-x-circle"></i> Reject
                </button>
            @endif
            
            <form action="{{ route('admin.shops.softDelete', $shop->id) }}" method="POST" class="mobile-action-form" 
                  onsubmit="return confirm('Are you sure you want to move this shop to bin?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="mobile-action-btn delete">
                    <i class="bi bi-trash"></i> Bin
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-shop"></i>
        <h5>No shop requests found</h5>
        <p class="text-muted">Shop requests will appear here when users submit them</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if(method_exists($shops, 'links') && $shops->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $shops->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
    
 <!-- Shops Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover">
<thead>
    <tr>
        <th>ID</th>
        <th>Shop Name</th>
        <th>Owner</th>
        <th>Category</th>
        <th>Contact</th>
        <th>Duration</th>
        <th>Amount</th>
        <th>End Date</th> <!-- New column -->
        <th>Status</th>
        <th>Payment</th>
        <th>Extension</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
    @forelse($shops as $shop)
    <tr>
        <td>{{ $shop->id }}</td>
        <td>
            <strong>{{ $shop->shop_name }}</strong>
            <br>
            <small class="text-muted">{{ $shop->city }}, {{ $shop->state }}</small>
        </td>
        <td>{{ $shop->owner_name }}</td>
        <td>{{ $shop->category->name ?? 'N/A' }}</td>
        <td>{{ $shop->phone }}</td>
        <td>
            @if($shop->payment)
                {{ $shop->payment->duration_days ?? 'N/A' }} days
            @else
                <span class="text-muted">N/A</span>
            @endif
        </td>
        <td>
            @if($shop->payment)
                Rs {{ number_format($shop->payment->amount, 2) }}
            @else
                <span class="text-muted">N/A</span>
            @endif
        </td>
        <td>
            @if($shop->status == 'approved' && $shop->end_date)
                @php
                    $endDate = \Carbon\Carbon::parse($shop->end_date);
                    $now = \Carbon\Carbon::now();
                    $daysLeft = $now->diffInDays($endDate, false);
                @endphp
                
                <div class="d-flex flex-column">
                    <span class="fw-bold">{{ $endDate->format('M d, Y') }}</span>
                    @if($daysLeft > 0)
                        <span class="badge bg-{{ $daysLeft <= 7 ? 'warning' : 'success' }} mt-1">
                            {{ round($daysLeft) }} days left
                        </span>
                    @elseif($daysLeft < 0)
                        <span class="badge bg-danger mt-1">
                            Expired {{ abs(round($daysLeft)) }} days ago
                        </span>
                    @else
                        <span class="badge bg-info mt-1">Expires today</span>
                    @endif
                </div>
            @elseif($shop->status == 'approved' && !$shop->end_date)
                <span class="badge bg-secondary">Not set</span>
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td>
            @if($shop->status == 'pending')
                <span class="badge bg-warning">Pending</span>
            @elseif($shop->status == 'approved')
                <span class="badge bg-success">Approved</span>
            @elseif($shop->status == 'rejected')
                <span class="badge bg-danger">Rejected</span>
            @endif
        </td>
        <td>
            @if($shop->payment)
                @if($shop->payment->status == 'pending')
                    <span class="badge bg-warning">Payment Pending</span>
                @elseif($shop->payment->status == 'approved')
                    <span class="badge bg-success">Paid</span>
                @elseif($shop->payment->status == 'rejected')
                    <span class="badge bg-danger">Payment Rejected</span>
                @endif
            @else
                <span class="badge bg-secondary">No Payment</span>
            @endif
        </td>
        <td>
            @if($shop->status == 'approved')
                @php
                    $pendingExtension = \App\Models\Payment::where('shop_id', $shop->id)
                        ->whereIn('type', ['extend', 'shop_extension', 'shop_ext'])
                        ->where('status', 'pending')
                        ->latest()
                        ->first();
                    
                    $approvedExtension = \App\Models\Payment::where('shop_id', $shop->id)
                        ->whereIn('type', ['extend', 'shop_extension', 'shop_ext'])
                        ->where('status', 'approved')
                        ->latest()
                        ->first();
                @endphp
                
                @if($pendingExtension)
                    <button class="btn btn-sm btn-warning view-extension-btn" 
                            data-extension-id="{{ $pendingExtension->id }}"
                            data-shop-id="{{ $shop->id }}"
                            data-shop-name="{{ $shop->shop_name }}"
                            data-days="{{ $pendingExtension->duration_days }}"
                            data-amount="{{ $pendingExtension->amount }}"
                            data-current-expiry="{{ $shop->end_date ? \Carbon\Carbon::parse($shop->end_date)->format('Y-m-d') : '' }}"
                            data-payment-slip="{{ $pendingExtension->payment_slip_id ? asset('storage/' . \App\Models\Image::find($pendingExtension->payment_slip_id)->path) : '' }}"
                            data-created="{{ $pendingExtension->created_at->format('M d, Y') }}">
                        <i class="bi bi-arrow-repeat"></i> Pending
                    </button>
                @elseif($approvedExtension)
                    <span class="badge bg-success" title="Extended on {{ $approvedExtension->approved_at ? \Carbon\Carbon::parse($approvedExtension->approved_at)->format('M d, Y') : '' }}">
                        <i class="bi bi-check-circle"></i> Extended
                    </span>
                @else
                    <span class="text-muted">-</span>
                @endif
            @else
                <span class="text-muted">-</span>
            @endif
        </td>
        <td>
    <div class="btn-group" role="group">
        <a href="{{ route('admin.shop-requests.show', $shop->id) }}" class="btn btn-sm btn-info" title="View Details">
            <i class="bi bi-eye"></i>
        </a>
        
        @if($shop->status == 'pending')
            <button class="btn btn-sm btn-success approve-shop" title="Approve" data-id="{{ $shop->id }}">
                <i class="bi bi-check-circle"></i>
            </button>
            <button class="btn btn-sm btn-danger reject-shop" title="Reject" data-id="{{ $shop->id }}">
                <i class="bi bi-x-circle"></i>
            </button>
        @endif
        
        <!-- Use a proper form for deletion -->
        <form action="{{ route('admin.shops.softDelete', $shop->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to move this shop to bin?');">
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
        <td colspan="12" class="text-center py-4">No shop requests found.</td>
    </tr>
    @endforelse
</tbody>
</table>
        </div>
        
        <div class="mt-3">
            {{ $shops->links() }}
        </div>
    </div>
</div>
</div>

<!-- Shop Details Modal -->
<div class="modal fade" id="shopDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Shop Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="shopDetailsContent">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAction">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Extension Details Modal -->
<div class="modal fade" id="extensionDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Extension Request Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong>Shop Information</strong>
                            </div>
                            <div class="card-body">
                                <p><strong>Shop Name:</strong> <span id="modal-shop-name"></span></p>
                                <p><strong>Shop ID:</strong> <span id="modal-shop-id"></span></p>
                                <p><strong>Current Expiry:</strong> <span id="modal-current-expiry"></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong>Extension Details</strong>
                            </div>
                            <div class="card-body">
                                <p><strong>Request Date:</strong> <span id="modal-request-date"></span></p>
                                <p><strong>Extension Days:</strong> <span id="modal-extension-days" class="badge bg-info fs-6"></span></p>
                                <p><strong>Amount Paid:</strong> Rs <span id="modal-amount"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>New Expiry Calculation</strong>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <div class="p-3 border rounded">
                                    <small class="text-muted">Current Expiry</small>
                                    <h5 id="calc-current-expiry"></h5>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-plus-circle-fill text-success fs-2"></i>
                                <h5><span id="calc-days"></span> days</h5>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="p-3 border rounded bg-success text-white">
                                    <small>New Expiry</small>
                                    <h5 id="calc-new-expiry"></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Payment Slip</strong>
                    </div>
                    <div class="card-body text-center">
                        <a href="#" id="modal-payment-slip" target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-file-earmark-pdf"></i> View Payment Slip
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="approveExtensionBtn">
                    <i class="bi bi-check-circle me-2"></i>Approve Extension
                </button>
                <button type="button" class="btn btn-danger" id="rejectExtensionBtn">
                    <i class="bi bi-x-circle me-2"></i>Reject
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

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
    .mobile-shops-container {
        display: block !important;
        margin-top: 1rem;
    }
    
    /* Mobile card styling */
    .mobile-shop-card {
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
    
    .mobile-shop-id {
        font-weight: 600;
        font-size: 0.9rem;
        color: #6c757d;
        background: #e9ecef;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
    }
    
    .mobile-shop-name {
        font-weight: 600;
        font-size: 1.1rem;
        color: #212529;
        margin-bottom: 0.25rem;
    }
    
    .mobile-shop-location {
        font-size: 0.8rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .mobile-shop-location i {
        font-size: 0.8rem;
    }
    
    /* Owner and contact section */
    .mobile-owner-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-owner-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .mobile-owner-item:last-child {
        margin-bottom: 0;
    }
    
    .mobile-owner-item i {
        width: 18px;
        color: #6c757d;
    }
    
    /* Category and payment grid */
    .mobile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-info-item {
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 6px;
    }
    
    .mobile-info-label {
        font-size: 0.65rem;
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
    
    .mobile-info-value.amount {
        color: #28a745;
        font-weight: 600;
    }
    
    /* Duration and expiry section */
    .mobile-expiry-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-expiry-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .mobile-expiry-row:last-child {
        margin-bottom: 0;
    }
    
    .mobile-days-left {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
    }
    
    .mobile-days-left.warning {
        background: #fff3cd;
        color: #856404;
    }
    
    .mobile-days-left.success {
        background: #d4edda;
        color: #155724;
    }
    
    .mobile-days-left.danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    /* Extension section */
    .mobile-extension-section {
        background: #e3f2fd;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-extension-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .mobile-extension-details {
        font-size: 0.85rem;
    }
    
    .mobile-extension-btn {
        width: 100%;
        padding: 0.5rem;
        font-size: 0.85rem;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        margin-top: 0.5rem;
    }
    
    /* Action buttons */
    .mobile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.75rem;
        border-top: 1px solid #e9ecef;
        padding-top: 1rem;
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
    
    .mobile-action-btn i {
        margin-right: 0.25rem;
    }
    
    .mobile-action-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-action-btn.view {
        background: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    
    .mobile-action-btn.approve {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .mobile-action-btn.reject {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-action-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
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
    .badge.bg-secondary { background: #6c757d; color: white; }
    .badge.bg-info { background: #17a2b8; color: white; }
    
    /* Payment badge */
    .payment-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .payment-badge.pending {
        background: #ffc107;
        color: #212529;
    }
    
    .payment-badge.paid {
        background: #28a745;
        color: white;
    }
    
    .payment-badge.rejected {
        background: #dc3545;
        color: white;
    }
    
    .payment-badge.none {
        background: #6c757d;
        color: white;
    }
    
    /* Empty state */
    .mobile-empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }
    
    .mobile-empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-shops-container {
        display: none;
    }
}
</style>
@endpush

<script>
$(document).ready(function() {
    let currentShopId = null;
    let currentAction = null;
    let currentExtensionId = null;  // Move these to outer scope
    let currentExtensionShopId = null;  // Move these to outer scope
    
    // Approve shop
    $('.approve-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'approve';
        $('#confirmTitle').text('Approve Shop');
        $('#confirmMessage').text('Are you sure you want to approve this shop?');
        $('#confirmAction').removeClass('btn-danger').addClass('btn-success');
        $('#confirmModal').modal('show');
    });
    
    // Reject shop
    $('.reject-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'reject';
        $('#confirmTitle').text('Reject Shop');
        $('#confirmMessage').text('Are you sure you want to reject this shop?');
        $('#confirmAction').removeClass('btn-success').addClass('btn-danger');
        $('#confirmModal').modal('show');
    });
    
    // Delete shop (Move to Bin)
    $('.delete-shop').click(function() {
        currentShopId = $(this).data('id');
        currentAction = 'soft-delete';
        $('#confirmTitle').text('Move Shop to Bin');
        $('#confirmMessage').text('Are you sure you want to move this shop to bin? You can restore it later from the bin.');
        $('#confirmAction').removeClass('btn-success').addClass('btn-danger');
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
        
        // Store in global variables
        currentExtensionId = extensionId;
        currentExtensionShopId = shopId;
        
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
        
        // Show modal
        $('#extensionDetailsModal').modal('show');
    });
    
    // Helper function to format date
    function formatDate(date) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }
    
    // Approve Extension button click
    $('#approveExtensionBtn').click(function() {
        if (!currentExtensionId) {
            alert('No extension ID found');
            return;
        }
        
        console.log('=== APPROVE EXTENSION CLICKED ===');
        console.log('Extension ID:', currentExtensionId);
        console.log('Shop ID:', currentExtensionShopId);
        console.log('Days:', $('#modal-extension-days').text());
        
        $('#confirmTitle').text('Approve Extension Request');
        $('#confirmMessage').html(`
            <p>Are you sure you want to approve this extension request?</p>
            <div class="alert alert-success">
                <strong>Extension ID: ${currentExtensionId}</strong><br>
                <strong>Shop ID: ${currentExtensionShopId}</strong><br>
                <strong>This will add ${$('#modal-extension-days').text()} to the shop's expiry date.</strong>
            </div>
        `);
        $('#confirmAction').removeClass('btn-danger').addClass('btn-success').text('Approve Extension');
        
        // Set action for confirm modal
        currentAction = 'approve-extension';
        
        $('#extensionDetailsModal').modal('hide');
        $('#confirmModal').modal('show');
    });
    
    // Reject Extension button click
    $('#rejectExtensionBtn').click(function() {
        if (!currentExtensionId) {
            alert('No extension ID found');
            return;
        }
        
        $('#confirmTitle').text('Reject Extension Request');
        $('#confirmMessage').html(`
            <p>Are you sure you want to reject this extension request?</p>
            <p class="text-danger">Extension ID: ${currentExtensionId}</p>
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
        
        console.log('=== CONFIRM ACTION CLICKED ===');
        console.log('Current Action:', currentAction);
        console.log('Extension ID:', currentExtensionId);
        console.log('Shop ID:', currentExtensionShopId);
        console.log('Shop ID (original):', currentShopId);
        
        if (currentAction === 'approve-extension') {
            // Handle extension approval
            if (!currentExtensionId) {
                alert('No extension ID found');
                $btn.prop('disabled', false).text(originalText);
                $('#confirmModal').modal('hide');
                return;
            }
            
            const url = '/admin/shop-extensions/' + currentExtensionId + '/approve';
            console.log('Sending AJAX to:', url);
            console.log('With data:', {
                _token: '{{ csrf_token() }}',
                shop_id: currentExtensionShopId
            });
            
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    shop_id: currentExtensionShopId
                },
                success: function(response) {
                    console.log('✅ SUCCESS RESPONSE:', response);
                    showAlert('success', response.message || 'Extension approved successfully!');
                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr, status, error) {
                    console.log('❌ ERROR - Status:', xhr.status);
                    console.log('❌ ERROR - Status Text:', xhr.statusText);
                    console.log('❌ ERROR - Response:', xhr.responseJSON);
                    console.log('❌ ERROR - Response Text:', xhr.responseText);
                    console.log('❌ ERROR - Error:', error);
                    
                    let errorMsg = 'Error approving extension';
                    
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            errorMsg = response.message || errorMsg;
                        } catch (e) {
                            errorMsg = 'Server error: ' + xhr.responseText.substring(0, 100);
                        }
                    } else {
                        errorMsg = 'Network error: ' + error;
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
            if (!currentExtensionId) {
                alert('No extension ID found');
                $btn.prop('disabled', false).text(originalText);
                $('#confirmModal').modal('hide');
                return;
            }
            
            const url = '/admin/shop-extensions/' + currentExtensionId + '/reject';
            console.log('Sending AJAX to:', url);
            
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log('✅ SUCCESS RESPONSE:', response);
                    showAlert('success', response.message || 'Extension rejected successfully!');
                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr, status, error) {
                    console.log('❌ ERROR - Status:', xhr.status);
                    console.log('❌ ERROR - Response:', xhr.responseJSON);
                    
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
        } else {
            // Handle shop actions (approve/reject/delete)
            if (!currentShopId || !currentAction) return;
            
            let url = '';
            let method = 'POST';
            
            if (currentAction === 'approve') {
                url = '/admin/shop-requests/' + currentShopId + '/approve';
                method = 'POST';
            } else if (currentAction === 'reject') {
                url = '/admin/shop-requests/' + currentShopId + '/reject';
                method = 'POST';
           } else if (currentAction === 'soft-delete') {
    url = '{{ route("admin.shops.softDelete", "") }}/' + currentShopId;
    method = 'DELETE';
}
            
            console.log('Shop action URL:', url);
            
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
        $('.custom-alert').remove();
        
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
        
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status && status !== 'all') url += 'status=' + encodeURIComponent(status);
        
        window.location.href = url;
    });
    
    $('#searchInput').keypress(function(e) {
        if (e.which === 13) $('#searchBtn').click();
    });
    
    $('#statusFilter').change(function() {
        let status = $(this).val();
        let search = $('#searchInput').val();
        let url = '{{ route("admin.shop-requests.index") }}?';
        
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status && status !== 'all') url += 'status=' + encodeURIComponent(status);
        
        window.location.href = url;
    });
});
</script>
@endpush