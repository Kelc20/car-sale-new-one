@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Price: {{ $price->name }}</h1>
        <a href="{{ route('admin.prices.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Prices
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Price Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.prices.update', $price) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $price->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type *</label>
                                    <select class="form-control @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="package" {{ old('type', $price->type) == 'package' ? 'selected' : '' }}>Package</option>
                                        <option value="extend" {{ old('type', $price->type) == 'extend' ? 'selected' : '' }}>Extend</option>
                                        <option value="single_post" {{ old('type', $price->type) == 'single_post' ? 'selected' : '' }}>Single Post</option>
                                        <option value="single_ad" {{ old('type', $price->type) == 'single_ad' ? 'selected' : '' }}>Single Ad</option>
                                        <option value="promotion" {{ old('type', $price->type) == 'promotion' ? 'selected' : '' }}>Promotion</option>
                                        <option value="shop" {{ old('type', $price->type) == 'shop' ? 'selected' : '' }}>Shop</option>

                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price (Rs.) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rs.</span>
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', $price->price) }}" required>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="duration_days" class="form-label">Duration (Days)</label>
                                    <input type="number" min="1" class="form-control @error('duration_days') is-invalid @enderror" 
                                           id="duration_days" name="duration_days" value="{{ old('duration_days', $price->duration_days) }}">
                                    <small class="text-muted">Leave empty for promotions that don't affect duration</small>
                                    @error('duration_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="categories-section" style="{{ $price->type == 'package' ? 'display: block;' : 'display: none;' }}">
                            <label class="form-label">Allowed Categories (For Packages)</label>
                            <div class="row">
                                @php
                                    $categories = ['post', 'ad', 'broker_post', 'broker_ad', 'commercial'];
                                    $savedCategories = $price->allowed_categories;
    if (is_string($savedCategories)) {
        $savedCategories = json_decode($savedCategories, true) ?: explode(',', $savedCategories);
    }
    
    $oldCategories = old('allowed_categories', $savedCategories ?? []);
    
    
    $oldCategories = is_array($oldCategories) ? $oldCategories : [];
                                @endphp
                                @foreach($categories as $category)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="allowed_categories[]" 
                                                   value="{{ $category }}"
                                                   id="category_{{ $category }}"
                                                   {{ in_array($category, $oldCategories) ? 'checked' : '' }}>
                                            <label class="form-check-label text-capitalize" for="category_{{ $category }}">
                                                {{ str_replace('_', ' ', $category) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('allowed_categories')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_listings" class="form-label">Maximum Listings</label>
                                    <input type="number" min="1" class="form-control @error('max_listings') is-invalid @enderror" 
                                           id="max_listings" name="max_listings" value="{{ old('max_listings', $price->max_listings) }}">
                                    <small class="text-muted">For packages and single listings</small>
                                    @error('max_listings')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $price->sort_order) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Features</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" 
                                               name="featured" id="featured" value="1"
                                               {{ old('featured', $price->featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="featured">
                                            Featured Listing
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" 
                                               name="urgent" id="urgent" value="1"
                                               {{ old('urgent', $price->urgent) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="urgent">
                                            Urgent Badge
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" 
                                               name="highlighted" id="highlighted" value="1"
                                               {{ old('highlighted', $price->highlighted) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="highlighted">
                                            Highlighted
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $price->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       name="is_active" id="is_active" value="1"
                                       {{ old('is_active', $price->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.prices.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Price
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Price Details</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Created:</strong><br>
                        {{ $price->created_at->format('M d, Y h:i A') }}
                    </div>
                    <div class="mb-3">
                        <strong>Last Updated:</strong><br>
                        {{ $price->updated_at->format('M d, Y h:i A') }}
                    </div>
                    <div class="mb-3">
                        <strong>Current Status:</strong><br>
                        <span class="badge bg-{{ $price->is_active ? 'success' : 'danger' }}">
                            {{ $price->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    
                    <hr>
                    
                    <form action="{{ route('admin.prices.destroy', $price) }}" method="POST" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this price? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete This Price
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const categoriesSection = document.getElementById('categories-section');
    
    function toggleCategories() {
        if (typeSelect.value === 'package') {
            categoriesSection.style.display = 'block';
        } else {
            categoriesSection.style.display = 'none';
        }
    }
    
    // Initial toggle based on current value
    toggleCategories();
    
    // Toggle on change
    typeSelect.addEventListener('change', toggleCategories);
});
</script>
@endpush