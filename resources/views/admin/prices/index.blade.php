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
    .mobile-prices-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-price-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with name and order */
    .mobile-price-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-price-name {
        font-weight: 600;
        font-size: 1.1rem;
        color: #212529;
    }
    
    .mobile-price-order {
        background: #e9ecef;
        color: #495057;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    /* Type badge */
    .mobile-price-type {
        margin-bottom: 0.75rem;
    }
    
    /* Info grid */
    .mobile-price-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-bottom: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
    }
    
    .mobile-price-item {
        display: flex;
        flex-direction: column;
    }
    
    .mobile-price-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-price-value {
        font-size: 1rem;
        color: #212529;
        font-weight: 600;
    }
    
    .mobile-price-value.price {
        color: #28a745;
    }
    
    /* Features section */
    .mobile-features {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .mobile-features-title {
        font-size: 0.8rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .mobile-features-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .mobile-feature-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.5rem;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 0.75rem;
        color: #495057;
    }
    
    .mobile-feature-badge i {
        margin-right: 0.25rem;
        font-size: 0.8rem;
    }
    
    .mobile-feature-badge.featured i { color: #28a745; }
    .mobile-feature-badge.urgent i { color: #ffc107; }
    .mobile-feature-badge.highlighted i { color: #007bff; }
    
    /* Status toggle */
    .mobile-status {
        margin-bottom: 1rem;
    }
    
    .mobile-status form {
        width: 100%;
    }
    
    .mobile-status button {
        width: 100%;
        padding: 0.5rem;
        font-size: 0.9rem;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
    }
    
    .mobile-status .btn-success {
        background: #28a745;
        color: white;
    }
    
    .mobile-status .btn-danger {
        background: #dc3545;
        color: white;
    }
    
    /* Action buttons */
    .mobile-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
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
    
    .mobile-action-btn.edit {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
    }
    
    .mobile-action-btn.edit:hover {
        background: #e0a800;
    }
    
    .mobile-action-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-action-btn.delete:hover {
        background: #c82333;
    }
    
    .mobile-action-form {
        flex: 1;
    }
    
    .mobile-action-form button {
        width: 100%;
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
    
    /* Badge styles */
    .badge.bg-info {
        background: #17a2b8;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        display: inline-block;
    }
    
    .badge.bg-success {
        background: #28a745;
        color: white;
    }
    
    .badge.bg-warning {
        background: #ffc107;
        color: #212529;
    }
    
    .badge.bg-primary {
        background: #007bff;
        color: white;
    }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-prices-container {
        display: none;
    }
}
</style>
@endpush

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Price Management</h1>
        <a href="{{ route('admin.prices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Price
        </a>
    </div>

    {{-- Mobile Prices Container - Add this after the Add New Price button --}}
<div class="mobile-prices-container">
    @forelse($prices as $price)
    <div class="mobile-price-card">
        {{-- Card Header --}}
        <div class="mobile-price-header">
            <div class="mobile-price-name">{{ $price->name }}</div>
            <span class="mobile-price-order">#{{ $price->sort_order }}</span>
        </div>
        
        {{-- Type Badge --}}
        <div class="mobile-price-type">
            <span class="badge bg-info text-capitalize">{{ $price->type }}</span>
        </div>
        
        {{-- Price Grid --}}
        <div class="mobile-price-grid">
            <div class="mobile-price-item">
                <span class="mobile-price-label">Price</span>
                <span class="mobile-price-value price">Rs. {{ number_format($price->price, 2) }}</span>
            </div>
            <div class="mobile-price-item">
                <span class="mobile-price-label">Duration</span>
                <span class="mobile-price-value">{{ $price->duration_days ?? '-' }} days</span>
            </div>
        </div>
        
        {{-- Features Section --}}
        @if($price->featured || $price->urgent || $price->highlighted)
        <div class="mobile-features">
            <div class="mobile-features-title">Features</div>
            <div class="mobile-features-list">
                @if($price->featured)
                <span class="mobile-feature-badge featured">
                    <i class="bi bi-star-fill text-success"></i> Featured
                </span>
                @endif
                @if($price->urgent)
                <span class="mobile-feature-badge urgent">
                    <i class="bi bi-exclamation-circle-fill text-warning"></i> Urgent
                </span>
                @endif
                @if($price->highlighted)
                <span class="mobile-feature-badge highlighted">
                    <i class="bi bi-highlighter text-primary"></i> Highlighted
                </span>
                @endif
            </div>
        </div>
        @endif
        
        {{-- Status Toggle --}}
        <div class="mobile-status">
            <form action="{{ route('admin.prices.toggle-status', $price) }}" method="POST">
                @csrf
                <button type="submit" class="{{ $price->is_active ? 'btn-success' : 'btn-danger' }}">
                    {{ $price->is_active ? 'Active' : 'Inactive' }}
                </button>
            </form>
        </div>
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            <a href="{{ route('admin.prices.edit', $price) }}" class="mobile-action-btn edit">
                <i class="bi bi-pencil"></i> Edit
            </a>
            
            <form action="{{ route('admin.prices.destroy', $price) }}" method="POST" class="mobile-action-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="mobile-action-btn delete" onclick="return confirm('Are you sure?')">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-currency-dollar"></i>
        <h5>No prices found</h5>
        <p class="text-muted">Click "Add New Price" to create your first price plan</p>
    </div>
    @endforelse
</div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Duration</th>
                        <!--    <th>Max Listings</th> -->
                            <th>Features</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prices as $price)
                        <tr>
                            <td>{{ $price->sort_order }}</td>
                            <td>{{ $price->name }}</td>
                            <td>
                                <span class="badge bg-info text-capitalize">{{ $price->type }}</span>
                            </td>
                            <td>Rs. {{ number_format($price->price, 2) }}</td>
                            <td>{{ $price->duration_days ?? '-' }} days</td>
                         <!--   <td>{{ $price->max_listings ?? '-' }}</td>  -->
                            <td>
                                @if($price->featured)
                                    <span class="badge bg-success me-1">Featured</span>
                                @endif
                                @if($price->urgent)
                                    <span class="badge bg-warning me-1">Urgent</span>
                                @endif
                                @if($price->highlighted)
                                    <span class="badge bg-primary">Highlighted</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.prices.toggle-status', $price) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $price->is_active ? 'btn-success' : 'btn-danger' }}">
                                        {{ $price->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('admin.prices.edit', $price) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.prices.destroy', $price) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                 {{-- Add this after your table if you have pagination --}}
@if(method_exists($prices, 'links'))
<div class="card-footer d-none d-md-block">
    {{ $prices->links() }}
</div>
@endif


            </div>
        </div>
    </div>
</div>
@endsection