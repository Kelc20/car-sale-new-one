@extends('layouts.admin')

@section('title', 'Category Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">Category Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-lg"></i> Add Category
    </button>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search categories...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-funnel"></i> All Categories
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">All Categories</a></li>
                        <li><a class="dropdown-item" href="#">Cars</a></li>
                        <li><a class="dropdown-item" href="#">Motorcycles</a></li>
                        <li><a class="dropdown-item" href="#">Van</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Mobile Categories Container - Add this after the filter card --}}
<div class="mobile-categories-container">
    @forelse($categories as $cat)
    <div class="mobile-category-card">
        {{-- Category Header --}}
        <div class="mobile-category-header">
            <div class="mobile-category-name">{{ $cat->name }}</div>
            <button class="btn btn-sm btn-link mobile-toggle-btn" onclick="toggleSubcategories(this)">
                <i class="bi bi-chevron-right"></i> View
            </button>
        </div>
        
        {{-- Stats --}}
        <div class="mobile-stats">
            <div class="mobile-stat-item">
                <div class="mobile-stat-label">Posts</div>
                <div class="mobile-stat-value">{{ $cat->posts_count ?? 0 }}</div>
            </div>
            <div class="mobile-stat-item">
                <div class="mobile-stat-label">Subcategories</div>
                <div class="mobile-stat-value">{{ $cat->subcategories->count() }}</div>
            </div>
        </div>
        
        {{-- Subcategories (Initially Hidden) --}}
        <div class="mobile-subcategories hidden" id="subcat-{{ $cat->id }}">
            @forelse($cat->subcategories as $sub)
            <div class="mobile-subcategory-item">
                <div class="mobile-subcategory-info">
                    <span class="mobile-subcategory-name">{{ $sub->name }}</span>
                    <span class="mobile-subcategory-posts">{{ $sub->posts_count ?? 0 }}</span>
                </div>
                <div class="mobile-subcategory-actions">
                    <button class="mobile-subcategory-btn" data-bs-toggle="modal" data-bs-target="#editSubcategoryModal{{ $sub->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="mobile-subcategory-btn" onclick="return confirm('Delete this subcategory?')"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-2 text-muted small">
                No subcategories yet
            </div>
            @endforelse
        </div>
        
        {{-- Category Actions --}}
        <div class="mobile-category-actions">
            <button class="mobile-category-btn add-sub" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal" 
                    onclick="setSelectedCategory({{ $cat->id }})">
                <i class="bi bi-plus-lg"></i> Add
            </button>
            
            <button class="mobile-category-btn edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
                <i class="bi bi-pencil"></i> Edit
            </button>
            
            <form action="{{ route('admin.vehicle-categories.destroy', $cat->id) }}" method="POST" style="flex:1;">
                @csrf
                @method('DELETE')
                <button class="mobile-category-btn delete" onclick="return confirm('Delete this category? This will also delete all subcategories.')">
                    <i class="bi bi-trash"></i> Del
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-folder"></i>
        <h5>No categories found</h5>
        <p class="text-muted">Click "Add Category" to create your first category</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination - Only show if using pagination --}}
    @if(method_exists($categories, 'links'))
    <div class="d-flex justify-content-between align-items-center mt-4">
        <span class="text-muted small">
            Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() ?? 0 }} categories
        </span>
        <div>
            @if($categories->previousPageUrl())
                <a href="{{ $categories->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Prev</a>
            @else
                <button class="btn btn-outline-secondary btn-sm me-2" disabled>Prev</button>
            @endif
            
            @if($categories->nextPageUrl())
                <a href="{{ $categories->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next</a>
            @else
                <button class="btn btn-outline-secondary btn-sm" disabled>Next</button>
            @endif
        </div>
    </div>
    @endif
</div>

{{-- Categories Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Posts</th>
                        <th>Subcategories</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    
@foreach ($categories as $cat)
<tr class="category-row">
    <td>
        <button class="btn btn-sm btn-link category-toggle" data-bs-toggle="collapse" data-bs-target="#cat{{ $cat->id }}">
            <i class="bi bi-chevron-down"></i>
        </button>
        <strong>{{ $cat->name }}</strong>
    </td>

    <td><span class="badge badge-count">{{ $cat->posts_count ?? 0 }}</span></td>

    <td><span class="badge badge-count">{{ $cat->subcategories->count() }}</span></td>

    <td>
        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addSubcategoryModal">
            <i class="bi bi-plus-lg"></i>
        </button>

        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
            <i class="bi bi-pencil"></i>
        </button>

        <form action="{{ route('admin.vehicle-categories.destroy', $cat->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-light"><i class="bi bi-trash"></i></button>
        </form>
    </td>
</tr>

                    {{-- Subcategories --}}
                   <tr class="collapse subcategory-row" id="cat{{ $cat->id }}">
    <td colspan="4">
        <div class="subcategory-list">

            @foreach ($cat->subcategories as $sub)
            <div class="subcategory-item">
                <span>{{ $sub->name }}</span>
                <span class="badge badge-count-gray">{{ $sub->posts_count ?? 0 }}</span>

                <div class="subcategory-actions">
                    <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editSubcategoryModal{{ $sub->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-light"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @endforeach

        </div>
    </td>
</tr>
@endforeach

                    {{-- Other categories --}}
                    
                            
                </tbody>
            </table>
        </div>
    </div>

    {{-- Update the existing card footer --}}
<div class="card-footer d-none d-md-block">
    <div class="d-flex justify-content-between align-items-center">
        @if(method_exists($categories, 'total'))
            <span class="text-muted">Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() ?? 0 }} categories</span>
        @else
            <span class="text-muted">Showing {{ count($categories) }} categories</span>
        @endif
        
        <div>
            @if(method_exists($categories, 'previousPageUrl') && $categories->previousPageUrl())
                <a href="{{ $categories->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Previous</a>
            @else
                <button class="btn btn-outline-secondary btn-sm me-2" disabled>Previous</button>
            @endif
            
            @if(method_exists($categories, 'nextPageUrl') && $categories->nextPageUrl())
                <a href="{{ $categories->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next</a>
            @else
                <button class="btn btn-outline-secondary btn-sm" disabled>Next</button>
            @endif
        </div>
    </div>
</div>
</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.vehicle-categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="EnterCategory Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Images</label>
                        <div class="d-flex gap-2">
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <img id="preview" src="#" alt="" class="img-fluid mt-2" style="display:none; width:130px; height:auto; border-radius:8px;">
                            
                        </div>
                        <button type="button" class="btn btn-link text-decoration-none mt-2 ps-0">
                            <i class="bi bi-download"></i> Add Another Image
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Describe the category"></textarea>
                    </div>
                   <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Category</button> 
            </div>
                </form>
            </div>
            

            
        </div>
    </div>
</div>
{{-- edit Category Modal --}}
@foreach($categories as $cat)
<div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category - {{ $cat->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.vehicle-categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $cat->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- edit SubCategory Modal --}}
@foreach ($categories as $cat)
    @foreach ($cat->subcategories as $sub)
        <div class="modal fade" id="editSubcategoryModal{{ $sub->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Subcategory - {{ $sub->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.subcategories.update', $sub->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Subcategory Name</label>
                                <input type="text" class="form-control" name="name" value="{{ $sub->name }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Parent Category</label>
                                <select class="form-select" name="vehicle_category_id">
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}" 
                                            {{ $sub->vehicle_category_id == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Subcategory</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endforeach
@endforeach






{{-- Add Subcategory Modal --}}
<div class="modal fade" id="addSubcategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Subcategory to Residential</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.subcategories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    <div class="mb-3">
                        <label class="form-label">Select Category</label>
                        <select class="form-select" name="vehicle_category_id">
    @foreach ($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subcategory Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter subcategory name">
                    </div>
                    <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Subcategory</button>

            </div>
                </form>
            </div>
           
        </div>
    </div>
</div>
@endsection



@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-categories-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-category-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Category header */
    .mobile-category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-category-name {
        font-weight: 600;
        font-size: 1.1rem;
        color: #212529;
    }
    
    /* Stats section */
    .mobile-stats {
        display: flex;
        gap: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .mobile-stat-item {
        flex: 1;
        text-align: center;
    }
    
    .mobile-stat-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-stat-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #007bff;
    }
    
    /* Subcategories section */
    .mobile-subcategories {
        margin-bottom: 1rem;
    }
    
    .mobile-subcategory-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px dashed #e9ecef;
    }
    
    .mobile-subcategory-item:last-child {
        border-bottom: none;
    }
    
    .mobile-subcategory-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .mobile-subcategory-name {
        font-size: 0.9rem;
        color: #495057;
    }
    
    .mobile-subcategory-posts {
        background: #e9ecef;
        color: #495057;
        padding: 0.2rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .mobile-subcategory-actions {
        display: flex;
        gap: 0.25rem;
    }
    
    .mobile-subcategory-btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 4px;
        color: #495057;
    }
    
    .mobile-subcategory-btn i {
        font-size: 0.8rem;
    }
    
    /* Category actions */
    .mobile-category-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid #e9ecef;
    }
    
    .mobile-category-btn {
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
    
    .mobile-category-btn i {
        margin-right: 0.25rem;
    }
    
    .mobile-category-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-category-btn.add-sub {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .mobile-category-btn.add-sub:hover {
        background: #218838;
    }
    
    .mobile-category-btn.edit {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
    }
    
    .mobile-category-btn.edit:hover {
        background: #e0a800;
    }
    
    .mobile-category-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-category-btn.delete:hover {
        background: #c82333;
    }
    
    /* Toggle subcategories button */
    .mobile-toggle-btn {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        color: #007bff;
        font-size: 0.85rem;
        padding: 0.5rem 0;
        margin-top: 0.5rem;
    }
    
    .mobile-toggle-btn i {
        margin-right: 0.5rem;
        transition: transform 0.2s;
    }
    
    .mobile-toggle-btn.active i {
        transform: rotate(90deg);
    }
    
    /* Hidden subcategories */
    .mobile-subcategories.hidden {
        display: none;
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
    
    .badge-count {
        background: #007bff;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.75rem;
    }
    
    .badge-count-gray {
        background: #6c757d;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
    }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-categories-container {
        display: none;
    }
}
</style>
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
@endpush



@push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
<script>
function toggleSubcategories(button) {
    const card = button.closest('.mobile-category-card');
    const subcategories = card.querySelector('.mobile-subcategories');
    const icon = button.querySelector('i');
    
    if (subcategories.classList.contains('hidden')) {
        subcategories.classList.remove('hidden');
        button.innerHTML = '<i class="bi bi-chevron-down"></i> Hide';
    } else {
        subcategories.classList.add('hidden');
        button.innerHTML = '<i class="bi bi-chevron-right"></i> View';
    }
}

function setSelectedCategory(categoryId) {
    // This function sets the selected category in the add subcategory modal
    const selectElement = document.querySelector('select[name="vehicle_category_id"]');
    if (selectElement) {
        selectElement.value = categoryId;
    }
}

function previewImage(event) {
    const preview = document.getElementById('preview');
    if (preview) {
        preview.style.display = 'block';
        preview.src = URL.createObjectURL(event.target.files[0]);
    }
}
</script>
@endpush