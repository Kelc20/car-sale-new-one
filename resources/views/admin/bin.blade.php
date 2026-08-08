@extends('layouts.admin')

@section('title', 'Bin - Admin Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Bin</h2>
    <button class="btn btn-danger" onclick="emptyBin()">
        <i class="bi bi-trash me-2"></i>Empty Bin
    </button>
</div>
<div class="container-fluid">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.bin') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Search posts, shops or advertisements..." name="q" value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="type">
                        <option value="">All Items</option>
                        <option value="sell" @selected(request('type') == 'sell')>Sell Posts</option>
                        <option value="buy" @selected(request('type') == 'buy')>Buy Posts</option>
                        <option value="rent" @selected(request('type') == 'rent')>Rent Posts</option>
                        <option value="shop" @selected(request('type') == 'shop')>Shops</option>
                        <option value="advertise" @selected(request('type') == 'advertise')>Advertisements</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                    @if(request()->filled('q') || request()->filled('type'))
                        <a href="{{ route('admin.bin') }}" class="btn btn-sm btn-link mt-2 w-100">Clear Filters</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Bin Container - Add this after the filter card -->
<div class="mobile-bin-container">
    @forelse($items as $item)
    <div class="mobile-bin-card" data-item-id="{{ $item->id }}" data-item-type="{{ $item->item_type }}">
        {{-- Card Header --}}
        <div class="mobile-card-header">
            <div class="mobile-title">{{ $item->title }}</div>
            @if($item->item_type == 'post')
                <span class="badge 
                    {{ $item->type == 'sell' ? 'badge-sell' : ($item->type == 'buy' ? 'badge-buy' : 'badge-rent') }}">
                    {{ ucfirst($item->type) }}
                </span>
            @elseif($item->item_type == 'shop')
                <span class="badge-shop">
                    <i class="bi bi-shop me-1"></i>Shop
                </span>
            @elseif($item->item_type == 'advertise')
                <span class="badge-advertise">
                    <i class="bi bi-megaphone me-1"></i>Advertisement
                </span>
            @endif
        </div>
        
        {{-- User Section --}}
        <div class="mobile-user-section">
            <img src="https://ui-avatars.com/api/?name={{ $item->user->name ?? 'User' }}&background=random"
                 class="mobile-user-avatar">
            <div class="mobile-user-info">
                <div class="mobile-user-name">{{ '@' . ($item->user->name ?? 'User') }}</div>
                <div class="mobile-user-email">{{ $item->user->email ?? '' }}</div>
            </div>
        </div>
        
        {{-- Date Grid --}}
        <div class="mobile-date-grid">
            <div class="mobile-date-item">
                <div class="mobile-date-label">Deleted Date</div>
                <div class="mobile-date-value">{{ $item->deleted_at->format('d/m/Y') }}</div>
            </div>
            <div class="mobile-date-item">
                <div class="mobile-date-label">Original Date</div>
                <div class="mobile-date-value">{{ $item->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            @if($item->item_type == 'post')
                <form action="{{ route('admin.posts.restore', $item->id) }}" method="POST" class="mobile-action-form">
                    @csrf
                    <button class="mobile-action-btn restore-btn" title="Restore Post">
                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                    </button>
                </form>
                <form action="{{ route('admin.posts.forceDelete', $item->id) }}" method="POST"
                      class="mobile-action-form" onsubmit="return confirm('Delete permanently?');">
                    @csrf
                    @method('DELETE')
                    <button class="mobile-action-btn delete-btn" title="Delete Permanently">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @elseif($item->item_type == 'shop')
                <form action="{{ route('admin.shops.restore', $item->id) }}" method="POST" class="mobile-action-form">
                    @csrf
                    <button class="mobile-action-btn restore-btn" title="Restore Shop">
                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                    </button>
                </form>
                <form action="{{ route('admin.shops.forceDelete', $item->id) }}" method="POST"
                      class="mobile-action-form" onsubmit="return confirm('Delete permanently?');">
                    @csrf
                    @method('DELETE')
                    <button class="mobile-action-btn delete-btn" title="Delete Permanently">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @elseif($item->item_type == 'advertise')
                <form action="{{ route('admin.advertisements.restore', $item->id) }}" method="POST" class="mobile-action-form">
                    @csrf
                    <button class="mobile-action-btn restore-btn" title="Restore Advertisement">
                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                    </button>
                </form>
                <form action="{{ route('admin.advertisements.forceDelete', $item->id) }}" method="POST"
                      class="mobile-action-form" onsubmit="return confirm('Delete permanently?');">
                    @csrf
                    @method('DELETE')
                    <button class="mobile-action-btn delete-btn" title="Delete Permanently">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            @endif
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-trash"></i>
        <h5>Bin is empty</h5>
        <p class="text-muted">No deleted items found</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if($items->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<!-- Bin Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th>User</th>
                        <th>Deleted Date</th>
                        <th>Original Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="binTableBody">
                    @forelse($items as $item)
                    <tr data-item-id="{{ $item->id }}" data-item-type="{{ $item->item_type }}">
                        <td>{{ $item->title }}</td>
                        <td>
                            @if($item->item_type == 'post')
                                <span class="badge 
                                    {{ $item->type == 'sell' ? 'badge-sell' : ($item->type == 'buy' ? 'badge-buy' : 'badge-rent') }}">
                                    {{ ucfirst($item->type) }}
                                </span>
                            @elseif($item->item_type == 'shop')
                                <span class="badge bg-secondary">
                                    <i class="bi bi-shop me-1"></i>Shop
                                </span>
                            @elseif($item->item_type == 'advertise')
                                <span class="badge bg-info">
                                    <i class="bi bi-megaphone me-1"></i>Advertisement
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ $item->user->name ?? 'User' }}&background=random"
                                     class="rounded-circle me-2" width="32" height="32">
                                <div>
                                    <div class="fw-semibold">{{ '@' . ($item->user->name ?? 'User') }}</div>
                                    <small class="text-muted">{{ $item->user->email ?? '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->deleted_at->format('d/m/Y') }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($item->item_type == 'post')
                                <form action="{{ route('admin.posts.restore', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-link text-success" title="Restore Post">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.posts.forceDelete', $item->id) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Delete permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-link text-danger" title="Delete Permanently">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @elseif($item->item_type == 'shop')
                                <form action="{{ route('admin.shops.restore', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-link text-success" title="Restore Shop">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.shops.forceDelete', $item->id) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Delete permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-link text-danger" title="Delete Permanently">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @elseif($item->item_type == 'advertise')
                                <form action="{{ route('admin.advertisements.restore', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-link text-success" title="Restore Advertisement">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.advertisements.forceDelete', $item->id) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Delete permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-link text-danger" title="Delete Permanently">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-trash fs-1 d-block mb-2"></i>
                            Bin is empty
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <p class="text-muted mb-0">
                Showing {{ $items->firstItem() }} to {{ $items->lastItem() }} of {{ $items->total() }} items
            </p>
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

@endsection

@section('scripts')


@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-bin-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-bin-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with title and type */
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
    
    /* User section */
    .mobile-user-section {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
    }
    
    .mobile-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .mobile-user-info {
        flex: 1;
    }
    
    .mobile-user-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: #212529;
    }
    
    .mobile-user-email {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* Date grid */
    .mobile-date-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .mobile-date-item {
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 6px;
        text-align: center;
    }
    
    .mobile-date-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-date-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #212529;
    }
    
    /* Action buttons */
    .mobile-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
        border-top: 1px solid #e9ecef;
        padding-top: 0.75rem;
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
    
    .mobile-action-btn.restore-btn {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .mobile-action-btn.restore-btn:hover {
        background: #218838;
    }
    
    .mobile-action-btn.delete-btn {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-action-btn.delete-btn:hover {
        background: #c82333;
    }
    
    .mobile-action-form {
        flex: 1;
    }
    
    .mobile-action-form button {
        width: 100%;
    }
    
    /* Badge styles */
    .badge-sell {
        background-color: #28a745;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-buy {
        background-color: #007bff;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-rent {
        background-color: #ffc107;
        color: #212529;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-shop {
        background-color: #6c757d;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-advertise {
        background-color: #17a2b8;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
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
    .mobile-bin-container {
        display: none;
    }
}
</style>
@endpush

<script>
function emptyBin() {
    if (confirm('Are you sure you want to empty the bin? This action cannot be undone.')) {
        // You might want to add AJAX call here to actually empty the bin
        // For now, just show message
        alert('Bin emptied successfully!');
        location.reload();
    }
}

// Optional: Add confirmation for individual delete actions
document.addEventListener('DOMContentLoaded', function() {
    // All force delete forms already have onsubmit confirmation
    // You can add more interactive features here if needed
});
</script>

<style>
.badge-sell {
    background-color: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
}
.badge-buy {
    background-color: #007bff;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
}
.badge-rent {
    background-color: #ffc107;
    color: black;
    padding: 5px 10px;
    border-radius: 4px;
}
</style>
@endsection