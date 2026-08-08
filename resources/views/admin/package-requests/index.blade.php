@extends('layouts.admin')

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
    .mobile-requests-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-request-card {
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
    
    .mobile-request-id {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
        background: #e9ecef;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
    }
    
    /* User section */
    .mobile-user-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-user-name {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
        margin-bottom: 0.25rem;
    }
    
    .mobile-user-contact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    .mobile-user-contact i {
        font-size: 0.9rem;
        width: 16px;
    }
    
    /* Package section */
    .mobile-package-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-package-name {
        font-weight: 600;
        font-size: 1rem;
        color: #007bff;
        margin-bottom: 0.25rem;
    }
    
    .mobile-package-duration {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* Info grid */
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
        margin-bottom: 0.2rem;
    }
    
    .mobile-info-value {
        font-size: 0.9rem;
        color: #212529;
        font-weight: 600;
    }
    
    .mobile-info-value.amount {
        color: #28a745;
    }
    
    .mobile-info-value.expired {
        color: #dc3545;
    }
    
    /* Expiry info */
    .mobile-expiry-info {
        font-size: 0.75rem;
        margin-top: 0.25rem;
        padding: 0.25rem;
        background: #fff3cd;
        border-radius: 4px;
        color: #856404;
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
    .mobile-requests-container {
        display: none;
    }
}
</style>
@endpush


<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Package Requests Management</h1>
    </div>

    <!-- Stats Cards - Updated version -->
<div class="row mb-4">
    @php
        $total = $requests->total();
        $pending = $requests->where('status', 'pending')->count();
        $approved = $requests->where('status', 'approved')->count();
        $rejected = $requests->where('status', 'rejected')->count();
    @endphp
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5 class="card-title">Total Requests</h5>
                <h2 class="mb-0">{{ $total }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h5 class="card-title">Pending</h5>
                <h2 class="mb-0">{{ $pending }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5 class="card-title">Approved</h5>
                <h2 class="mb-0">{{ $approved }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger">
            <div class="card-body text-center">
                <h5 class="card-title">Rejected</h5>
                <h2 class="mb-0">{{ $rejected }}</h2>
            </div>
        </div>
    </div>
</div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Mobile Requests Container - Add this after stats cards --}}
<div class="mobile-requests-container">
    @forelse($requests as $request)
    <div class="mobile-request-card">
        {{-- Card Header --}}
        <div class="mobile-card-header">
            <span class="mobile-request-id">#{{ $request->id }}</span>
            @if($request->status == 'pending')
                <span class="badge bg-warning">Pending</span>
            @elseif($request->status == 'approved')
                <span class="badge bg-success">Approved</span>
            @elseif($request->status == 'rejected')
                <span class="badge bg-danger">Rejected</span>
            @elseif($request->status == 'expired')
                <span class="badge bg-secondary">Expired</span>
            @endif
        </div>
        
        {{-- User Section --}}
        <div class="mobile-user-section">
            <div class="mobile-user-name">{{ $request->name }}</div>
            <div class="mobile-user-contact">
                <i class="bi bi-envelope"></i> {{ $request->email }}
            </div>
            <div class="mobile-user-contact">
                <i class="bi bi-telephone"></i> {{ $request->contact_number }}
            </div>
        </div>
        
        {{-- Package Section --}}
        <div class="mobile-package-section">
            <div class="mobile-package-name">{{ $request->price->name }}</div>
            <div class="mobile-package-duration">
                <i class="bi bi-calendar"></i> {{ $request->price->duration_days }} days
            </div>
        </div>
        
        {{-- Info Grid --}}
        <div class="mobile-info-grid">
            <div class="mobile-info-item">
                <div class="mobile-info-label">Amount</div>
                @if($request->is_paid)
                    <div class="mobile-info-value amount">Rs. {{ number_format($request->amount_paid, 2) }}</div>
                @else
                    <div class="mobile-info-value"><span class="badge bg-info">FREE</span></div>
                @endif
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Submitted</div>
                <div class="mobile-info-value">{{ $request->created_at->format('Y-m-d') }}</div>
                <div class="mobile-info-value small">{{ $request->created_at->format('H:i') }}</div>
            </div>
        </div>
        
        {{-- Expiry Info for Approved/Expired --}}
        @if(($request->status == 'approved' || $request->status == 'expired') && $request->expires_at)
            <div class="mobile-expiry-info">
                <i class="bi bi-calendar"></i> 
                @if(now()->greaterThan($request->expires_at))
                    Expired on: {{ $request->expires_at->format('Y-m-d') }}
                @else
                    Expires: {{ $request->expires_at->format('Y-m-d') }}
                @endif
            </div>
        @endif
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            <a href="{{ route('admin.package-requests.show', $request->id) }}" 
               class="mobile-action-btn view">
                <i class="bi bi-eye"></i> View
            </a>
            
            @if($request->status == 'pending')
                <form action="{{ route('admin.package-requests.approve', $request->id) }}" 
                      method="POST" class="mobile-action-form">
                    @csrf
                    <button type="submit" class="mobile-action-btn approve" 
                            onclick="return confirm('Approve this request?')">
                        <i class="bi bi-check-lg"></i> Approve
                    </button>
                </form>
                
                <form action="{{ route('admin.package-requests.reject', $request->id) }}" 
                      method="POST" class="mobile-action-form">
                    @csrf
                    <button type="submit" class="mobile-action-btn reject" 
                            onclick="return confirm('Reject this request?')">
                        <i class="bi bi-x-lg"></i> Reject
                    </button>
                </form>
            @endif
            
            <form action="{{ route('admin.package-requests.destroy', $request->id) }}" 
                  method="POST" class="mobile-action-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="mobile-action-btn delete" 
                        onclick="return confirm('Delete this request?')">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-inbox"></i>
        <h5>No package requests found</h5>
        <p class="text-muted">Requests will appear here when users submit them</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if(method_exists($requests, 'links') && $requests->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User Details</th>
                            <th>Package</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                        <tr>
                            <td>{{ $request->id }}</td>
                            <td>
                                <strong>{{ $request->name }}</strong><br>
                                <small class="text-muted">{{ $request->email }}</small><br>
                                <small class="text-muted">{{ $request->contact_number }}</small>
                            </td>
                            <td>
                                <strong>{{ $request->price->name }}</strong><br>
                                <small class="text-muted">{{ $request->price->duration_days }} days</small>
                            </td>
                            <td>
                                @if($request->is_paid)
                                    <span class="text-success fw-bold">Rs.{{ number_format($request->amount_paid, 2) }}</span>
                                @else
                                    <span class="badge bg-info">FREE</span>
                                @endif
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($request->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                    @if($request->expires_at)
                                        @if(now()->greaterThan($request->expires_at))
                                            <br><small class="text-danger">Expired on: {{ $request->expires_at->format('Y-m-d') }}</small>
                                        @else
                                            <br><small class="text-muted">Exp: {{ $request->expires_at->format('Y-m-d') }}</small>
                                        @endif
                                    @endif
                                @elseif($request->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @elseif($request->status == 'expired')
                                    <span class="badge bg-secondary">Expired</span>
                                    @if($request->expires_at)
                                        <br><small class="text-muted">Expired: {{ $request->expires_at->format('Y-m-d') }}</small>
                                    @endif
                                @endif
                            </td>
                            <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" 
                                            data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.package-requests.show', $request->id) }}">
                                                <i class="fas fa-eye me-2"></i> View
                                            </a>
                                        </li>
                                        
                                        @if($request->status == 'pending')
                                            <li>
                                                <a class="dropdown-item text-success" href="#" 
                                                onclick="if(confirm('Approve?')){ document.getElementById('approve-form-{{ $request->id }}').submit(); }">
                                                    <i class="fas fa-check me-2"></i> Approve
                                                </a>
                                                <form id="approve-form-{{ $request->id }}" 
                                                    action="{{ route('admin.package-requests.approve', $request->id) }}" 
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" 
                                                onclick="if(confirm('Reject?')){ document.getElementById('reject-form-{{ $request->id }}').submit(); }">
                                                    <i class="fas fa-times me-2"></i> Reject
                                                </a>
                                                <form id="reject-form-{{ $request->id }}" 
                                                    action="{{ route('admin.package-requests.reject', $request->id) }}" 
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </li>
                                        @endif
                                        
                                        <!-- SIMPLE DELETE BUTTON - Always visible -->
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" 
                                            onclick="if(confirm('Delete this request?')){ document.getElementById('delete-form-{{ $request->id }}').submit(); }">
                                                <i class="fas fa-trash me-2"></i> Delete
                                            </a>
                                            <form id="delete-form-{{ $request->id }}" 
                                                action="{{ route('admin.package-requests.destroy', $request->id) }}" 
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination - Hide on mobile -->
@if(method_exists($requests, 'links'))
<div class="d-none d-md-flex justify-content-center mt-4">
    {{ $requests->links() }}
</div>
@endif
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #eaeaea;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #eaeaea;
    }
    
    .table td {
        vertical-align: middle;
        border-color: #f0f0f0;
    }
    
    .btn-group .btn {
        margin-right: 5px;
        border-radius: 5px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endsection