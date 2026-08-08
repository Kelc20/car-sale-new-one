@extends('layouts.admin')

@section('title', 'Advertisement Extension Requests')

@section('content')

@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-extensions-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-extension-card {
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
    
    /* User section */
    .mobile-user-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-user-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
    }
    
    .mobile-user-item:last-child {
        margin-bottom: 0;
    }
    
    .mobile-user-item i {
        width: 20px;
        color: #6c757d;
        margin-right: 0.5rem;
    }
    
    /* Date section */
    .mobile-date-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .mobile-current-date {
        font-size: 0.85rem;
    }
    
    .mobile-current-date .badge {
        font-size: 0.75rem;
    }
    
    .mobile-expired {
        color: #dc3545;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    
    /* Extension details */
    .mobile-extension-details {
        background: #e3f2fd;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-extension-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .mobile-extension-row:last-child {
        margin-bottom: 0;
    }
    
    .mobile-days-badge {
        background: #17a2b8;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .mobile-amount {
        font-weight: 600;
        color: #28a745;
    }
    
    /* Payment slip section */
    .mobile-slip-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.5rem;
        padding-top: 0.5rem;
        border-top: 1px dashed #dee2e6;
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
    
    .mobile-action-btn.view-btn {
        background: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    
    .mobile-action-btn.view-btn:hover {
        background: #138496;
    }
    
    /* Badge styles */
    .badge.bg-warning { background: #ffc107; color: #212529; }
    .badge.bg-success { background: #28a745; color: white; }
    .badge.bg-danger { background: #dc3545; color: white; }
    .badge.bg-info { background: #17a2b8; color: white; }
    .badge.bg-secondary { background: #6c757d; color: white; }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-extensions-container {
        display: none;
    }
}
</style>
@endpush

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Advertisement Extension Requests</h1>
        <a href="{{ route('admin.advertisement-requests.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Advertisements
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Extensions</h6>
                    <h2 class="mb-0">{{ $totalExtensions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title">Pending</h6>
                    <h2 class="mb-0">{{ $pendingExtensions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Approved</h6>
                    <h2 class="mb-0">{{ $approvedExtensions }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6 class="card-title">Rejected</h6>
                    <h2 class="mb-0">{{ $rejectedExtensions }}</h2>
                </div>
            </div>
        </div>
    </div>

    

    <!-- Filter Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.advertisement-extensions.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Filter by Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by company, email or user name" 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

        <!-- Mobile Cards Container - Add this after statistics cards -->
    <div class="mobile-extensions-container">
        @forelse($extensions as $item)
        <div class="mobile-extension-card">
            {{-- Card Header --}}
            <div class="mobile-card-header">
                <div>
                    <div class="mobile-id">#{{ $item->id }} - {{ $item->company_name }}</div>
                    <div class="mobile-company">{{ $item->email }}</div>
                </div>
                <span class="badge {{ $item->extension_status == 'pending' ? 'bg-warning' : ($item->extension_status == 'approved' ? 'bg-success' : 'bg-danger') }}">
                    {{ ucfirst($item->extension_status) }}
                </span>
            </div>
            
            {{-- User Info --}}
            <div class="mobile-user-section">
                <div class="mobile-user-item">
                    <i class="bi bi-person"></i>
                    <span><strong>{{ $item->user->name ?? 'N/A' }}</strong></span>
                </div>
                @if($item->user->email ?? false)
                <div class="mobile-user-item">
                    <i class="bi bi-envelope"></i>
                    <span>{{ $item->user->email }}</span>
                </div>
                @endif
            </div>
            
            {{-- Current End Date --}}
            <div class="mobile-date-section">
                <div>
                    <span class="mobile-info-label">Current End Date</span>
                    <div class="mobile-current-date">
                        @if($item->end_date)
                            <span class="badge bg-secondary">
                                {{ $item->end_date->format('Y-m-d') }}
                            </span>
                            @if($item->end_date->isPast())
                                <div class="mobile-expired">
                                    <i class="bi bi-exclamation-triangle"></i> Expired
                                </div>
                            @endif
                        @else
                            <span class="badge bg-light">N/A</span>
                        @endif
                    </div>
                </div>
                <div>
                    <span class="mobile-info-label">Requested</span>
                    <div class="small">{{ $item->updated_at->format('Y-m-d') }}</div>
                </div>
            </div>
            
            {{-- Extension Details --}}
            <div class="mobile-extension-details">
                <div class="mobile-extension-row">
                    <span class="mobile-info-label">Extension Days</span>
                    <span class="mobile-days-badge">{{ $item->extended_days }} days</span>
                </div>
                <div class="mobile-extension-row">
                    <span class="mobile-info-label">Amount</span>
                    @if($item->payment)
                        <span class="mobile-amount">Rs. {{ number_format($item->payment->amount, 2) }}</span>
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </div>
                
                {{-- Payment Slip --}}
                <div class="mobile-slip-section">
                    <span class="mobile-info-label">Payment Slip</span>
                    @if($item->payment && $item->payment->paymentSlip)
                        <a href="{{ asset('storage/' . $item->payment->paymentSlip->path) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-image"></i> View
                        </a>
                    @else
                        <span class="badge bg-secondary">No Slip</span>
                    @endif
                </div>
            </div>
            
            {{-- Action Buttons --}}
            <div class="mobile-actions">
                <a href="{{ route('admin.advertisement-extensions.show', $item->id) }}" 
                   class="mobile-action-btn view-btn">
                    <i class="bi bi-eye"></i> View Details
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
            <h5>No extension requests found</h5>
            <p class="text-muted">There are no advertisement extension requests to display.</p>
        </div>
        @endforelse
        
        {{-- Mobile Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $extensions->links() }}
        </div>
    </div>

    <!-- Extensions Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company</th>
                            <th>User</th>
                            <th>Current End Date</th>
                            <th>Extension Days</th>
                            <th>Amount</th>
                            <th>Payment Slip</th>
                            <th>Status</th>
                            <th>Requested</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($extensions as $item)
                        <tr>
                            <td>#{{ $item->id }}</td>
                            <td>
                                <strong>{{ $item->company_name }}</strong><br>
                                <small class="text-muted">{{ $item->email }}</small>
                            </td>
                            <td>
                                {{ $item->user->name ?? 'N/A' }}<br>
                                <small class="text-muted">{{ $item->user->email ?? '' }}</small>
                            </td>
                            <td>
                                @if($item->end_date)
                                    <span class="badge bg-secondary">
                                        {{ $item->end_date->format('Y-m-d') }}
                                    </span>
                                    @if($item->end_date->isPast())
                                        <br><small class="text-danger">Expired</small>
                                    @endif
                                @else
                                    <span class="badge bg-light">N/A</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $item->extended_days }} days</span>
                            </td>
                            <td>
                                @if($item->payment)
                                    Rs. {{ number_format($item->payment->amount, 2) }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($item->payment && $item->payment->paymentSlip)
                                    <a href="{{ asset('storage/' . $item->payment->paymentSlip->path) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-image"></i> View
                                    </a>
                                @else
                                    <span class="badge bg-secondary">No Slip</span>
                                @endif
                            </td>
                            <td>
                                @if($item->extension_status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($item->extension_status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($item->extension_status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $item->updated_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.advertisement-extensions.show', $item->id) }}" 
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                <h5>No extension requests found</h5>
                                <p class="text-muted">There are no advertisement extension requests to display.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $extensions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection