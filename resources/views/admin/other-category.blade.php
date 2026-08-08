@extends('layouts.admin')

@section('title', 'Other Category Management - Admin Panel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Other Category Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOtherCategoryModal">
        <i class="bi bi-plus"></i> Add Category
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search categories..." id="searchCategory">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Other Categories Container - Add this after the search input --}}
<div class="mobile-other-categories-container">
    @forelse($otherCategories as $cat)
    <div class="mobile-other-category-card">
        {{-- Category Header --}}
        <div class="mobile-other-category-header">
            <div class="mobile-other-category-name">{{ $cat->name }}</div>
            <button class="btn btn-sm btn-link mobile-other-toggle-btn" onclick="toggleOtherSubcategories(this)">
                <i class="bi bi-chevron-right"></i> View Subs
            </button>
        </div>
        
        {{-- Stats --}}
        <div class="mobile-other-stats">
            <div class="mobile-other-stat-item">
                <div class="mobile-other-stat-label">Posts</div>
                <div class="mobile-other-stat-value">{{ $cat->posts_count ?? 0 }}</div>
            </div>
            <div class="mobile-other-stat-item">
                <div class="mobile-other-stat-label">Subcategories</div>
                <div class="mobile-other-stat-value">{{ $cat->subcategories->count() }}</div>
            </div>
        </div>
        
        {{-- Subcategories (Initially Hidden) --}}
        <div class="mobile-other-subcategories hidden" id="other-subcat-{{ $cat->id }}">
            @forelse($cat->subcategories as $sub)
            <div class="mobile-other-subcategory-item">
                <div class="mobile-other-subcategory-info">
                    <span class="mobile-other-subcategory-name">{{ $sub->name }}</span>
                </div>
                <div class="mobile-other-subcategory-actions">
                    <button class="mobile-other-subcategory-btn edit" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editOtherSubcategoryModal{{ $sub->id }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="{{ route('admin.other-subcategory.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="mobile-other-subcategory-btn delete" onclick="return confirm('Delete this subcategory?')">
                            <i class="bi bi-trash"></i>
                        </button>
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
        <div class="mobile-other-category-actions">
            <button class="mobile-other-category-btn add" 
                    data-bs-toggle="modal" 
                    data-bs-target="#addOtherSubcategoryModal"
                    onclick="setOtherCategory({{ $cat->id }})">
                <i class="bi bi-plus-lg"></i> Add Sub
            </button>
            
            <button class="mobile-other-category-btn edit" 
                    data-bs-toggle="modal" 
                    data-bs-target="#editOtherCategoryModal{{ $cat->id }}">
                <i class="bi bi-pencil"></i> Edit
            </button>
            
            <form action="{{ route('admin.other-category.destroy', $cat->id) }}" method="POST" style="flex:1;">
                @csrf
                @method('DELETE')
                <button class="mobile-other-category-btn delete" onclick="return confirm('Delete this category? This will also delete all subcategories.')">
                    <i class="bi bi-trash"></i> Del
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="mobile-other-empty-state">
        <i class="bi bi-folder"></i>
        <h5>No categories found</h5>
        <p class="text-muted">Click "Add Category" to create your first category</p>
    </div>
    @endforelse
</div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Posts</th>
                        <th>Subcategories</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($otherCategories as $cat)
                        <tr>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td><span class="badge badge-count">{{ $cat->posts_count ?? 0 }}</span></td>
                            <td><span class="badge badge-count">{{ $cat->subcategories->count() }}</span></td>
                            <td>
                                <!-- Add Subcategory -->

                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addOtherSubcategoryModal">

                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addOtherSubcategoryModal{{ $cat->id }}">

                                    <i class="bi bi-plus"></i>
                                </button>

                                <!-- Edit Category -->
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editOtherCategoryModal{{ $cat->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <!-- Delete -->
                                <form action="{{ route('admin.other-category.destroy', $cat->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Subcategories row -->
                        <tr class="subcategory-row">
                            <td colspan="4" style="padding: 0; border: none;">
                                <div class="subcategory-list p-2">
                                    @foreach($cat->subcategories as $sub)
                                        <div class="subcategory-item d-flex justify-content-between align-items-center p-1 border-bottom">
                                            <span>{{ $sub->name }}</span>
                                            <div>
                                                <!-- Edit Subcategory -->
                                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editOtherSubcategoryModal{{ $sub->id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <!-- Delete Subcategory -->
                                                <form action="{{ route('admin.other-subcategory.destroy', $sub->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Edit Subcategory Modal -->
                                        <div class="modal fade" id="editOtherSubcategoryModal{{ $sub->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Subcategory - {{ $sub->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('admin.other-subcategory.update', $sub->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Select Category</label>
                                                                <select class="form-select" name="other_category_id">
                                                                    @foreach($otherCategories as $catOption)
                                                                        <option value="{{ $catOption->id }}" {{ $sub->other_category_id == $catOption->id ? 'selected' : '' }}>
                                                                            {{ $catOption->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Subcategory Name</label>
                                                                <input type="text" name="name" class="form-control" value="{{ $sub->name }}" required>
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
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Category Modal -->
                        <div class="modal fade" id="editOtherCategoryModal{{ $cat->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Category - {{ $cat->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.other-category.update', $cat->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Category Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->

<!-- Add Category Modal -->
<div class="modal fade" id="addOtherCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.other-category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>

            </form>

        </div>
    </div>
</div>



<!-- Add Subcategory Modal -->
<div class="modal fade" id="addOtherSubcategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Subcategory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.other-subcategory.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Select Category</label>
                        <select name="other_category_id" class="form-select">
                            @foreach ($otherCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subcategory Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Subcategory</button>
                </div>

            </form>

        </div>
    </div>
</div>


@endsection

@push('scripts')
<script src="{{ asset('assests/js/script.js') }}"></script>
@endpush

@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-other-categories-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-other-category-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Category header */
    .mobile-other-category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-other-category-name {
        font-weight: 600;
        font-size: 1.1rem;
        color: #212529;
    }
    
    /* Stats section */
    .mobile-other-stats {
        display: flex;
        gap: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .mobile-other-stat-item {
        flex: 1;
        text-align: center;
    }
    
    .mobile-other-stat-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-other-stat-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #007bff;
    }
    
    /* Subcategories section */
    .mobile-other-subcategories {
        margin-bottom: 1rem;
    }
    
    .mobile-other-subcategory-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px dashed #e9ecef;
    }
    
    .mobile-other-subcategory-item:last-child {
        border-bottom: none;
    }
    
    .mobile-other-subcategory-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .mobile-other-subcategory-name {
        font-size: 0.9rem;
        color: #495057;
    }
    
    .mobile-other-subcategory-actions {
        display: flex;
        gap: 0.25rem;
    }
    
    .mobile-other-subcategory-btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 4px;
        color: #495057;
    }
    
    .mobile-other-subcategory-btn i {
        font-size: 0.8rem;
    }
    
    .mobile-other-subcategory-btn.edit:hover {
        background: #ffc107;
        color: white;
        border-color: #ffc107;
    }
    
    .mobile-other-subcategory-btn.delete:hover {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    /* Category actions */
    .mobile-other-category-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid #e9ecef;
    }
    
    .mobile-other-category-btn {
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
    
    .mobile-other-category-btn i {
        margin-right: 0.25rem;
    }
    
    .mobile-other-category-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-other-category-btn.add {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .mobile-other-category-btn.add:hover {
        background: #218838;
    }
    
    .mobile-other-category-btn.edit {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
    }
    
    .mobile-other-category-btn.edit:hover {
        background: #e0a800;
    }
    
    .mobile-other-category-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-other-category-btn.delete:hover {
        background: #c82333;
    }
    
    /* Toggle subcategories button */
    .mobile-other-toggle-btn {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        color: #007bff;
        font-size: 0.85rem;
        padding: 0.5rem 0;
        margin-top: 0.5rem;
    }
    
    .mobile-other-toggle-btn i {
        margin-right: 0.5rem;
        transition: transform 0.2s;
    }
    
    .mobile-other-toggle-btn.active i {
        transform: rotate(90deg);
    }
    
    /* Hidden subcategories */
    .mobile-other-subcategories.hidden {
        display: none;
    }
    
    /* Empty state */
    .mobile-other-empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }
    
    .mobile-other-empty-state i {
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
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-other-categories-container {
        display: none;
    }
}
</style>
<link rel="stylesheet" href="{{ asset('assests/css/styles.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assests/js/script.js') }}"></script>
<script>
function toggleOtherSubcategories(button) {
    const card = button.closest('.mobile-other-category-card');
    const subcategories = card.querySelector('.mobile-other-subcategories');
    const icon = button.querySelector('i');
    
    if (subcategories.classList.contains('hidden')) {
        subcategories.classList.remove('hidden');
        button.innerHTML = '<i class="bi bi-chevron-down"></i> Hide Subs';
    } else {
        subcategories.classList.add('hidden');
        button.innerHTML = '<i class="bi bi-chevron-right"></i> View Subs';
    }
}

function setOtherCategory(categoryId) {
    // This function sets the selected category in the add subcategory modal
    const selectElement = document.querySelector('select[name="other_category_id"]');
    if (selectElement) {
        selectElement.value = categoryId;
    }
}

// Fix for duplicate add subcategory buttons issue
document.addEventListener('DOMContentLoaded', function() {
    // Remove duplicate add subcategory buttons
    const addSubBtns = document.querySelectorAll('[data-bs-target="#addOtherSubcategoryModal"]');
    if (addSubBtns.length > 1) {
        // Keep only the first one, remove others
        for (let i = 1; i < addSubBtns.length; i++) {
            if (!addSubBtns[i].closest('.mobile-other-category-card')) {
                addSubBtns[i].remove();
            }
        }
    }
    
    // Also fix the duplicate modal IDs
    const modals = document.querySelectorAll('#addOtherSubcategoryModal');
    if (modals.length > 1) {
        for (let i = 1; i < modals.length; i++) {
            modals[i].remove();
        }
    }
});
</script>
@endpush