@extends('layouts.admin')

@section('title', 'Post Management - Admin Panel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">Post Management</h2>
</div>

{{-- Success/Error Messages --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter and Search Card --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchInput" placeholder="Search posts...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <select class="form-select" id="statusFilter">
                    <option value="">All Posts</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Post Table Card --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                    <tr>
                        <th>Post Title</th>
                        <th>Type</th>
                        <th>User</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Payment Status</th>  
                        <th>Duration</th>
                        <th>Extension Request</th>  
                        <th>Actions</th>
                    </tr>
                </thead>
              <tbody id="postTableBody">
    @forelse($postAds as $postAd)
<tr class="post-row" data-status="{{ $postAd->status }}">
    <td>
        <div class="post-title-cell">
            <strong>{{ $postAd->make }} {{ $postAd->model }} ({{ $postAd->year }})</strong>
            <small class="d-block text-muted">{{ $postAd->category->name ?? 'Vehicle' }}</small>
        </div>
    </td>
    <td>
        <span class="badge 
            {{ $postAd->type == 'sell' ? 'badge-sell' : ($postAd->type == 'buy' ? 'badge-buy' : 'badge-rent') }}">
            {{ ucfirst($postAd->type) }}
        </span>
    </td>
    <td>
        <div class="user-cell">
            <strong>{{ '@' . $postAd->user->name }}</strong>
            <small class="d-block text-muted">{{ $postAd->user->email }}</small>
        </div>
    </td>
    <td>{{ $postAd->created_at->format('m/d/Y') }}</td>
    <td>
        <span class="badge 
            {{ $postAd->status == 'approved' ? 'badge-approved' : ($postAd->status == 'rejected' ? 'badge-rejected' : 'badge-pending') }}">
            {{ ucfirst($postAd->status) }}
        </span>
    </td>
    
   <td>
        @if($postAd->payments)
            <span class="badge {{ $postAd->payments->status == 'completed' ? 'bg-success' : ($postAd->payments->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                {{ ucfirst($postAd->payments->status) }}
            </span>
            <small class="d-block text-muted mt-1">LKR {{ number_format($postAd->payments->amount, 2) }}</small>
        @else
            <span class="badge bg-secondary">No Payment</span>
        @endif
    </td>
    <td>
        @if($postAd->start_date && $postAd->end_date)
            <div class="duration-cell">
                <small class="d-block">
                    <i class="bi bi-calendar-check me-1"></i>
                    <strong>Start:</strong> {{ \Carbon\Carbon::parse($postAd->start_date)->format('m/d/Y') }}
                </small>
                <small class="d-block mt-1">
                    <i class="bi bi-calendar-x me-1"></i>
                    <strong>End:</strong> {{ \Carbon\Carbon::parse($postAd->end_date)->format('m/d/Y') }}
                </small>
                @php
                    $now = \Carbon\Carbon::now();
                    $endDate = \Carbon\Carbon::parse($postAd->end_date);
                    $daysLeft = $now->diffInDays($endDate, false);
                @endphp
                @if($postAd->status == 'approved')
                    <small class="d-block mt-1 
                        @if($daysLeft < 0) text-danger 
                        @elseif($daysLeft < 7) text-warning 
                        @else text-success @endif">
                        <i class="bi bi-clock me-1"></i>
                        @if($daysLeft < 0)
                            Expired {{ abs($daysLeft) }} days ago
                        @else
                            {{ $daysLeft }} days left
                        @endif
                    </small>
                @endif
            </div>
        @elseif($postAd->status == 'approved')
            <span class="badge bg-warning text-dark">No end date set</span>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
  <td>
    @php
        $pendingExtension = $postAd->extensionRequests->first();
    @endphp
    
    @if($pendingExtension)
        <div class="extension-request-cell">
            <span class="badge bg-info text-white mb-1">
                <i class="bi bi-arrow-repeat me-1"></i>Extension Pending
            </span>
            <small class="d-block text-muted">
                +{{ $pendingExtension->duration_days }} days
            </small>
            <small class="d-block text-muted">
                LKR {{ number_format($pendingExtension->amount, 2) }}
            </small>
            
            {{-- Show payment slip indicator if exists --}}
            @if($pendingExtension->paymentSlip)
                <small class="d-block text-success mt-1" title="Payment Slip Uploaded">
                    <i class="bi bi-file-earmark-check me-1"></i>
                    Slip Uploaded
                </small>
                <small class="d-block text-muted small">
                    {{ basename($pendingExtension->paymentSlip->path) }}
                </small>
            @else
                <small class="d-block text-warning mt-1">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    No Slip
                </small>
            @endif
            
            <button class="btn btn-sm btn-outline-primary mt-2 view-extension-btn" 
                    data-id="{{ $pendingExtension->id }}"
                    data-post-id="{{ $postAd->id }}"
                    title="View Extension Request">
                <i class="bi bi-eye"></i> View Details
            </button>
        </div>
    @elseif($postAd->status == 'approved' && $postAd->end_date)
        @php
            $daysLeft = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($postAd->end_date), false);
        @endphp
        @if($daysLeft < 7 && $daysLeft >= 0)
            <span class="badge bg-warning text-dark">
                <i class="bi bi-exclamation-triangle me-1"></i>Expiring Soon
            </span>
        @elseif($daysLeft < 0)
            <span class="badge bg-danger">
                <i class="bi bi-clock-history me-1"></i>Expired
            </span>
        @else
            <span class="text-muted">—</span>
        @endif
    @else
        <span class="text-muted">—</span>
    @endif
</td>
    <td>
        <button class="btn btn-sm btn-light view-post-btn" 
                data-id="{{ $postAd->id }}" 
                title="View Details">
            <i class="bi bi-eye"></i>
        </button>
        @if($postAd->status == 'pending')
        <button class="btn btn-sm btn-light edit-post-btn" 
                data-id="{{ $postAd->id }}" 
                data-status="{{ $postAd->status }}" 
                title="Change Status">
            <i class="bi bi-check-circle"></i>
        </button>
        @endif
        <form action="{{ route('admin.posts.destroy', $postAd->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-light" title="Move to Bin" onclick="return confirm('Are you sure you want to move this post to the bin?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="text-center py-4 text-muted"> <!-- Updated colspan to 8 -->
        No posts found
    </td>
</tr>
@endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <p class="text-muted mb-0">
                Showing {{ $postAds->firstItem() }} to {{ $postAds->lastItem() }} of {{ $postAds->total() }} posts
            </p>
            {{ $postAds->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- Mobile Posts Container --}}
<div class="mobile-posts-container">
    @forelse($postAds as $postAd)
        @php
            $now = \Carbon\Carbon::now();
            $endDate = $postAd->end_date ? \Carbon\Carbon::parse($postAd->end_date) : null;
            $daysLeft = $endDate ? $now->diffInDays($endDate, false) : null;
            $pendingExtension = $postAd->extensionRequests->first();
        @endphp
        <div class="mobile-post-card" data-status="{{ $postAd->status }}">
            {{-- Card Header --}}
            <div class="mobile-card-header">
                <div>
                    <div class="mobile-title">{{ $postAd->make }} {{ $postAd->model }} ({{ $postAd->year }})</div>
                    <div class="mobile-category">{{ $postAd->category->name ?? 'Vehicle' }}</div>
                </div>
                <span class="badge {{ $postAd->status == 'approved' ? 'badge-approved' : ($postAd->status == 'rejected' ? 'badge-rejected' : 'badge-pending') }}">
                    {{ ucfirst($postAd->status) }}
                </span>
            </div>
            
            {{-- Info Grid --}}
            <div class="mobile-info-grid">
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Type</span>
                    <span class="mobile-info-value">
                        <span class="badge {{ $postAd->type == 'sell' ? 'badge-sell' : ($postAd->type == 'buy' ? 'badge-buy' : 'badge-rent') }}">
                            {{ ucfirst($postAd->type) }}
                        </span>
                    </span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">User</span>
                    <span class="mobile-info-value">{{ '@' . $postAd->user->name }}</span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">Date</span>
                    <span class="mobile-info-value">{{ $postAd->created_at->format('m/d/Y') }}</span>
                </div>
                <div class="mobile-info-item">
                    <span class="mobile-info-label">User Email</span>
                    <span class="mobile-info-value small">{{ $postAd->user->email }}</span>
                </div>
            </div>
            
            {{-- Payment & Duration Section --}}
            <div class="mobile-payment-section">
                <div>
                    <div class="mobile-info-label">Payment</div>
                    @if($postAd->payments)
                        <div>
                            <span class="badge {{ $postAd->payments->status == 'completed' ? 'bg-success' : ($postAd->payments->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($postAd->payments->status) }}
                            </span>
                            <span class="mobile-payment-amount">LKR {{ number_format($postAd->payments->amount, 2) }}</span>
                        </div>
                    @else
                        <span class="badge bg-secondary">No Payment</span>
                    @endif
                </div>
                <div class="mobile-duration">
                    @if($postAd->start_date && $postAd->end_date)
                        <span>{{ \Carbon\Carbon::parse($postAd->start_date)->format('m/d') }} - {{ \Carbon\Carbon::parse($postAd->end_date)->format('m/d') }}</span>
                        @if($postAd->status == 'approved' && $daysLeft !== null)
                            <span class="{{ $daysLeft < 0 ? 'text-danger' : ($daysLeft < 7 ? 'text-warning' : 'text-success') }}">
                                {{ $daysLeft < 0 ? 'Expired' : $daysLeft . ' days left' }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
            
            {{-- Extension Request --}}
            @if($pendingExtension)
                <div class="mobile-extension">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-info text-white">
                            <i class="bi bi-arrow-repeat"></i> Extension Pending
                        </span>
                        <small>+{{ $pendingExtension->duration_days }} days</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small>LKR {{ number_format($pendingExtension->amount, 2) }}</small>
                        @if($pendingExtension->paymentSlip)
                            <small class="text-success">
                                <i class="bi bi-file-earmark-check"></i> Slip Uploaded
                            </small>
                        @else
                            <small class="text-warning">
                                <i class="bi bi-exclamation-triangle"></i> No Slip
                            </small>
                        @endif
                    </div>
                </div>
            @endif
            
            {{-- Action Buttons --}}
            <div class="mobile-actions">
                <button class="mobile-action-btn view-post-btn" data-id="{{ $postAd->id }}" title="View Details">
                    <i class="bi bi-eye"></i> View
                </button>
                
                @if($postAd->status == 'pending')
                    <button class="mobile-action-btn edit-post-btn" 
                            data-id="{{ $postAd->id }}" 
                            data-status="{{ $postAd->status }}" 
                            title="Change Status">
                        <i class="bi bi-check-circle"></i> Status
                    </button>
                @endif
                
                <form action="{{ route('admin.posts.destroy', $postAd->id) }}" method="POST" class="mobile-action-form">
                    @csrf
                    @method('DELETE')
                    <button class="mobile-action-btn" title="Move to Bin" onclick="return confirm('Are you sure you want to move this post to the bin?')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
            
            {{-- View Extension Button if exists --}}
            @if($pendingExtension)
                <div class="mt-2">
                    <button class="btn btn-sm btn-outline-primary w-100 view-extension-btn" 
                            data-id="{{ $pendingExtension->id }}"
                            data-post-id="{{ $postAd->id }}">
                        <i class="bi bi-eye"></i> View Extension Details
                    </button>
                </div>
            @endif
        </div>
    @empty
        <div class="text-center py-4 text-muted">
            No posts found
        </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    <div class="mt-3">
        {{ $postAds->links('pagination::bootstrap-5') }}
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
    .mobile-posts-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-post-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with title and status */
    .mobile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-title {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
        flex: 1;
    }
    
    .mobile-category {
        font-size: 0.75rem;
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
    
    /* Payment and duration section */
    .mobile-payment-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .mobile-payment-amount {
        font-weight: 600;
        color: #28a745;
    }
    
    .mobile-duration {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        font-size: 0.75rem;
    }
    
    /* Extension request section */
    .mobile-extension {
        background: #e3f2fd;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        font-size: 0.85rem;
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
    
    /* Badge colors */
    .badge-sell { background: #007bff; color: white; }
    .badge-buy { background: #17a2b8; color: white; }
    .badge-rent { background: #6c757d; color: white; }
    .badge-approved { background: #28a745; color: white; }
    .badge-pending { background: #ffc107; color: #212529; }
    .badge-rejected { background: #dc3545; color: white; }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-posts-container {
        display: none;
    }
}
</style>
@endpush

<div class="modal fade" id="postDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Post Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBodyContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Status Modal --}}
<div class="modal fade" id="editStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Post Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" id="statusSelect" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    
                    {{-- Rejection Reason Field (Hidden by default) --}}
                    <div class="mb-3" id="rejectionReasonField" style="display: none;">
                        <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Please explain why this post is being rejected..."></textarea>
                        <small class="text-muted">This reason will be sent to the user via email.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-trash3 text-danger" style="font-size: 48px;"></i>
                </div>
                <h5 class="mb-2">Delete Post</h5>
                <p class="text-muted mb-4">Are you sure you want to delete this post? This action cannot be undone.</p>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-footer border-0 justify-content-center gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- Extension Request Modal --}}
<div class="modal fade" id="extensionRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    Extension Request Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="extensionModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-info" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer" id="extensionModalFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Approve Extension Modal --}}
<div class="modal fade" id="approveExtensionModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-check-circle me-2"></i>
                    Approve Extension
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="approveExtensionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Are you sure you want to approve this extension request?</p>
                    <p class="mb-0 text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        The ad's end date will be extended by the requested duration.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Approve
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Reject Extension Modal --}}
<div class="modal fade" id="rejectExtensionModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-x-circle me-2"></i>
                    Reject Extension
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectExtensionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Are you sure you want to reject this extension request?</p>
                    <div class="mb-3">
                        <label class="form-label">Reason (Optional)</label>
                        <textarea name="rejection_reason" class="form-control" rows="2" placeholder="Enter rejection reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i> Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // View Post Details
    document.querySelectorAll('.view-post-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('postDetailsModal'));
            
            fetch(`/admin/posts/${postId}`)
                .then(response => response.json())
                .then(post => {
                    document.getElementById('modalBodyContent').innerHTML = generatePostDetailsHTML(post);
                    modal.show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Failed to load post details');
                });
        });
    });

    // Edit Post Status
    document.querySelectorAll('.edit-post-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.id;
            const currentStatus = this.dataset.status;
            const form = document.getElementById('statusForm');
            
            form.action = `/admin/posts/${postId}/status`;
            form.querySelector('select[name="status"]').value = currentStatus;
            
            const modal = new bootstrap.Modal(document.getElementById('editStatusModal'));
            modal.show();
        });
    });

    // Delete Post
    document.querySelectorAll('.delete-post-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.id;
            const form = document.getElementById('deleteForm');
            form.action = `/admin/posts/${postId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        });
    });

    // Search and Filter
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusValue = statusFilter.value.toLowerCase();
        const rows = document.querySelectorAll('.post-row');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.dataset.status.toLowerCase();
            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusValue || status === statusValue;
            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);

    function generatePostDetailsHTML(post) {
    let paymentHTML = '';
    
    // Add Payment Information if exists
    if (post.payment) {
        const payment = post.payment;
        paymentHTML = `
            <div class="mb-4">
                <h6 class="mb-3">
                    <i class="bi bi-credit-card me-2"></i>
                    Payment Information
                </h6>
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payment Amount</label>
                                    <div class="h6 text-success fw-bold">LKR ${parseFloat(payment.amount).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Price Plan</label>
                                    <div class="h6">${payment.price_name}</div>
                                    <small class="text-muted">LKR ${parseFloat(payment.price_per_day).toLocaleString()}/day</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Duration</label>
                                    <div class="h6">${payment.duration_days} days</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payment Period</label>
                                    <div class="h6 small">
                                        ${new Date(payment.start_date).toLocaleDateString()} - ${new Date(payment.end_date).toLocaleDateString()}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payment Status</label>
                                    <div>
                                        <span class="badge ${payment.status === 'completed' ? 'bg-success' : (payment.status === 'pending' ? 'bg-warning' : 'bg-danger')}">
                                            ${payment.status}
                                        </span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payer Name</label>
                                    <div class="h6">${payment.name}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payer Contact</label>
                                    <div class="h6 small">${payment.contact_no}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payment Code</label>
                                    <div class="h6 small">${payment.payment_code_used || 'Not used'}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payer Email</label>
                                    <div class="small">${payment.email}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Payer Address</label>
                                    <div class="small">${payment.address}</div>
                                </div>
                            </div>
                        </div>
                        
                        ${payment.payment_slip ? `
                        <div class="mt-3 pt-3 border-top">
                            <label class="form-label small text-muted mb-2">Payment Slip</label>
                            <div class="d-flex align-items-center">
                                <a href="${payment.payment_slip.url}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                    <i class="bi bi-file-earmark-pdf me-2"></i> View Payment Slip
                                </a>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    Uploaded: ${new Date(payment.created_at).toLocaleString()}
                                </small>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
            <hr>
        `;
    } else {
        paymentHTML = `
            <div class="mb-4">
                <h6 class="mb-3">
                    <i class="bi bi-credit-card me-2"></i>
                    Payment Information
                </h6>
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center py-3">
                            <i class="bi bi-info-circle me-2 text-muted"></i>
                            <span class="text-muted">No payment information available for this post</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        `;
    }
    
    // Return the complete HTML with payment section first
    return `
        <div class="post-details-content">
            <div class="mb-4">
                <h6 class="mb-2">${post.make} ${post.model} (${post.year})</h6>
                <div class="mb-3">
                    <span class="badge bg-${post.type === 'sell' ? 'primary' : (post.type === 'buy' ? 'info' : 'secondary')} me-2">${post.type}</span>
                    <span class="badge bg-${post.status === 'approved' ? 'success' : (post.status === 'rejected' ? 'danger' : 'warning')}">${post.status}</span>
                </div>
                <div class="row text-muted small">
                    <div class="col-6">
                        <div>Posted by <strong>@${post.user.name}</strong></div>
                    </div>
                    <div class="col-6 text-end">
                        <div>Date: <strong>${new Date(post.created_at).toLocaleDateString()}</strong></div>
                    </div>
                </div>
            </div>

            <!-- Payment Information Section (will show only if payment exists) -->
            ${paymentHTML}

            <!-- Description -->
            <div class="mb-4">
                <h6 class="mb-3">Description</h6>
                <p class="text-muted small">${post.description || 'No description provided'}</p>
            </div>

            <!-- Price Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Price</label>
                        <div class="h6">
                            ${
                                post.type === 'buy' 
                                ? `LKR ${parseFloat(post.min_price).toLocaleString()} - ${parseFloat(post.max_price).toLocaleString()}`
                                : post.price 
                                    ? 'LKR ' + parseFloat(post.price).toLocaleString() 
                                    : 'N/A'
                            }
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Location</label>
                        <div class="h6">${post.contact_location || 'N/A'}</div>
                    </div>
                </div>
            </div>

            ${post.type === 'buy' && post.buyer_requirements && post.buyer_requirements.length > 0 ? `
            <div class="mb-4">
                <h6 class="mb-3">Buyer Requirements</h6>
                <ul class="list-unstyled">
                    ${post.buyer_requirements.map(req => `<li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2 small"></i>${req}</li>`).join('')}
                </ul>
            </div>
            ` : ''}

            <!-- Vehicle Information -->
            <div class="mb-4">
                <h6 class="mb-3">Vehicle Information</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label small text-muted">Make</label><div class="small">${post.make}</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Mileage</label><div class="small">${post.mileage || 'N/A'} km</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Fuel Type</label><div class="small">${post.fuel_type || 'N/A'}</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Exterior Color</label><div class="small">${post.exterior_color || 'N/A'}</div></div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label small text-muted">Model</label><div class="small">${post.model}</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Year</label><div class="small">${post.year}</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Transmission</label><div class="small">${post.transmission || 'N/A'}</div></div>
                        <div class="mb-3"><label class="form-label small text-muted">Interior Color</label><div class="small">${post.interior_color || 'N/A'}</div></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="mb-3"><label class="form-label small text-muted">Engine Size</label><div class="small">${post.engine_size || 'N/A'}</div></div></div>
                    <div class="col-md-6"><div class="mb-3"><label class="form-label small text-muted">Condition</label><div class="small">${post.condition || 'N/A'}</div></div></div>
                    ${post.no_of_seats ? `
                    <div class="col-md-6"><div class="mb-3"><label class="form-label small text-muted">Seats</label><div class="small">${post.no_of_seats}</div></div></div>
                    ` : ''}
                </div>
            </div>

            <!-- Contact Information -->
            <div class="mb-4">
                <h6 class="mb-3">Contact Information</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-2"><strong>Name:</strong> ${post.contact_name || 'N/A'}</div>
                        <div class="mb-2"><strong>Phone:</strong> ${post.contact_phone || 'N/A'}</div>
                        <div class="mb-2"><strong>Email:</strong> ${post.contact_email || 'N/A'}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2"><strong>Location:</strong> ${post.contact_location || 'N/A'}</div>
                        <div class="mb-2"><strong>Province:</strong> ${post.contact_province || 'N/A'}</div>
                        <div class="mb-2"><strong>District:</strong> ${post.contact_district || 'N/A'}</div>
                    </div>
                </div>
            </div>

           ${post.features && post.features.length > 0 ? `
            <div class="mb-4">
                <h6 class="mb-3">Features</h6>
                <div class="d-flex flex-wrap gap-2">
                    ${post.features.map(f => `
                        <span class="badge bg-light text-dark border" style="font-size:0.82rem; padding:6px 12px;">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>${f}
                        </span>
                    `).join('')}
                </div>
            </div>
            ` : ''}

            ${post.images && post.images.length > 0 ? `
            <div class="mb-4">
                <h6 class="mb-3">Images (${post.images.length})</h6>
                <div class="row g-2">
                    ${post.images.map(img => `
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="position-relative">
                                <img src="/storage/${img.path}" alt="Vehicle" class="img-fluid rounded" style="object-fit: cover; height: 150px; width: 100%; cursor: pointer;" onclick="window.open('/storage/${img.path}', '_blank')">
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
            ` : ''}
        </div>
    `;
}
});


// View Extension Request
document.addEventListener('click', function(e) {
    if (e.target.closest('.view-extension-btn')) {
        const btn = e.target.closest('.view-extension-btn');
        const extensionId = btn.dataset.id;
        const postId = btn.dataset.postId;
        
        const modal = new bootstrap.Modal(document.getElementById('extensionRequestModal'));
        
        // Fetch extension details
        fetch(`/admin/extensions/${extensionId}`)
            .then(response => response.json())
            .then(data => {
                const modalBody = document.getElementById('extensionModalBody');
                const modalFooter = document.getElementById('extensionModalFooter');
                
                modalBody.innerHTML = `
                    <div class="extension-details">
                        <div class="mb-3">
                            <label class="form-label small text-muted">Post</label>
                            <div class="h6">${data.post_make} ${data.post_model} (${data.post_year})</div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Current End Date</label>
                                    <div class="h6">${new Date(data.current_end_date).toLocaleDateString()}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Requested Days</label>
                                    <div class="h6 text-info">+${data.duration_days} days</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">New End Date</label>
                                    <div class="h6 text-success">${new Date(data.new_end_date).toLocaleDateString()}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Amount</label>
                                    <div class="h6">LKR ${parseFloat(data.amount).toLocaleString()}</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Payer Information</label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div><strong>${data.name}</strong></div>
                                    <div class="small">${data.contact_no}</div>
                                    <div class="small">${data.email}</div>
                                </div>
                            </div>
                        </div>
                        ${data.payment_slip ? `
                        <div class="mb-3">
                            <label class="form-label small text-muted">Payment Slip</label>
                            <div>
                                <a href="${data.payment_slip.url}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>View Slip
                                </a>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                `;
                
                modalFooter.innerHTML = `
                    <button type="button" class="btn btn-success" onclick="approveExtension(${extensionId}, ${postId})">
                        <i class="bi bi-check-circle me-1"></i> Approve
                    </button>
                    <button type="button" class="btn btn-danger" onclick="rejectExtension(${extensionId})">
                        <i class="bi bi-x-circle me-1"></i> Reject
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                `;
                
                modal.show();
            })
            .catch(err => {
                console.error(err);
                alert('Failed to load extension details');
            });
    }
});

// Approve Extension function
window.approveExtension = function(extensionId, postId) {
    const modal = new bootstrap.Modal(document.getElementById('approveExtensionModal'));
    const form = document.getElementById('approveExtensionForm');
    form.action = `/admin/extensions/${extensionId}/approve`;
    modal.show();
};

// Reject Extension function
window.rejectExtension = function(extensionId) {
    const modal = new bootstrap.Modal(document.getElementById('rejectExtensionModal'));
    const form = document.getElementById('rejectExtensionForm');
    form.action = `/admin/extensions/${extensionId}/reject`;
    modal.show();
};
// Show/hide rejection reason field based on status selection
document.getElementById('statusSelect').addEventListener('change', function() {
    const rejectionField = document.getElementById('rejectionReasonField');
    const reasonTextarea = document.querySelector('textarea[name="rejection_reason"]');
    
    if (this.value === 'rejected') {
        rejectionField.style.display = 'block';
        reasonTextarea.setAttribute('required', 'required');
    } else {
        rejectionField.style.display = 'none';
        reasonTextarea.removeAttribute('required');
        reasonTextarea.value = ''; // Clear the value when not needed
    }
});

// Also update the edit button click handler to reset the form
document.querySelectorAll('.edit-post-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.id;
        const currentStatus = this.dataset.status;
        const form = document.getElementById('statusForm');
        const statusSelect = document.getElementById('statusSelect');
        const rejectionField = document.getElementById('rejectionReasonField');
        const reasonTextarea = document.querySelector('textarea[name="rejection_reason"]');
        
        form.action = `/admin/posts/${postId}/status`;
        statusSelect.value = currentStatus;
        
        // Hide rejection field by default
        rejectionField.style.display = 'none';
        reasonTextarea.removeAttribute('required');
        reasonTextarea.value = '';
        
        // If current status is rejected, show the field
        if (currentStatus === 'rejected') {
            rejectionField.style.display = 'block';
            reasonTextarea.setAttribute('required', 'required');
        }
        
        const modal = new bootstrap.Modal(document.getElementById('editStatusModal'));
        modal.show();
    });
});
</script>
@endpush