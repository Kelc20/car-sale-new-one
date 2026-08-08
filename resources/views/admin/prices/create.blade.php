@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create New Price</h1>
        <a href="{{ route('admin.prices.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Prices
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Price Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.prices.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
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
                                        <option value="package" {{ old('type') == 'package' ? 'selected' : '' }}>Package</option>
                                        <option value="extend" {{ old('type') == 'extend' ? 'selected' : '' }}>Extend</option>
                                        <option value="single_post" {{ old('type') == 'single_post' ? 'selected' : '' }}>Single Post</option>
                                        <option value="single_ad" {{ old('type') == 'single_ad' ? 'selected' : '' }}>Single Ad</option>
                                        <option value="promotion" {{ old('type') == 'promotion' ? 'selected' : '' }}>Promotion</option>
                                        <option value="shop" {{ old('type') == 'shop' ? 'selected' : '' }}>Shop</option>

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
                                               id="price" name="price" value="{{ old('price') }}" required>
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
                                           id="duration_days" name="duration_days" value="{{ old('duration_days') }}">
                                    <small class="text-muted">Leave empty for promotions that don't affect duration</small>
                                    @error('duration_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="allowed-categories-section" style="display: none;">
                            <label class="form-label">Allowed Categories (For Packages)</label>
                            <div class="row">
                                @php
                                    $categories = ['post', 'ad'];
                                    $oldCategories = old('allowed_categories', []);
                                @endphp
                                @foreach($categories as $category)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input allowed-category-checkbox" 
                                                   type="checkbox" 
                                                   name="allowed_categories[]" 
                                                   value="{{ $category }}"
                                                   id="category_{{ $category }}"
                                                   data-category="{{ $category }}"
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

                        <div class="mb-3" id="category-limits-section" style="display: none;">
                            <label class="form-label">Category-Specific Limits</label>
                            <small class="text-muted d-block mb-2">Set maximum listings for each category (leave empty for unlimited)</small>
                            
                            <div id="category-limits-container">
                                @php
                                    $categories = ['post', 'ad', ];
                                @endphp
                                
                                <div class="row">
                                    @foreach($categories as $category)
                                    <div class="col-md-6 mb-3">
                                        <div class="input-group">
                                            <span class="input-group-text text-capitalize" style="width: 150px;">
                                                {{ str_replace('_', ' ', $category) }}
                                            </span>
                                            <input type="number" 
                                                   min="0" 
                                                   class="form-control category-limit-input"
                                                   name="category_limits[{{ $category }}]"
                                                   id="limit_{{ $category }}"
                                                   placeholder="Unlimited"
                                                   disabled>
                                            <span class="input-group-text">listings</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}">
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
                                               {{ old('featured') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="featured">
                                            Featured Listing
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" 
                                               name="urgent" id="urgent" value="1"
                                               {{ old('urgent') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="urgent">
                                            Urgent Badge
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" 
                                               name="highlighted" id="highlighted" value="1"
                                               {{ old('highlighted') ? 'checked' : '' }}>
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
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.prices.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Price
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Information</h5>
                </div>
                <div class="card-body">
                    <h6>Price Types:</h6>
                    <ul class="mb-3">
                        <li><strong>Package:</strong> Bundle of listings with duration</li>
                        <li><strong>Extend:</strong> Extend existing listing duration</li>
                        <li><strong>Single Post:</strong> One-time vehicle listing</li>
                        <li><strong>Single Ad:</strong> One-time advertisement</li>
                        <li><strong>Promotion:</strong> Additional features for listings</li>
                    </ul>

                    <h6>Features:</h6>
                    <ul>
                        <li><strong>Featured:</strong> Appears in featured section</li>
                        <li><strong>Urgent:</strong> Shows urgent badge on listing</li>
                        <li><strong>Highlighted:</strong> Highlighted background color</li>
                    </ul>

                    <h6>Categories:</h6>
                    <ul class="small">
                        <li><strong>Post:</strong> Regular vehicle listing</li>
                        <li><strong>Ad:</strong> Advertisement banner/spot</li>
                        <li><strong>Broker Post:</strong> Vehicle listing by broker</li>
                        <li><strong>Broker Ad:</strong> Advertisement by broker</li>
                        <li><strong>Commercial:</strong> Commercial vehicle listing</li>
                    </ul>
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
    const allowedCategoriesSection = document.getElementById('allowed-categories-section');
    const categoryLimitsSection = document.getElementById('category-limits-section');
    const categoryCheckboxes = document.querySelectorAll('.allowed-category-checkbox');
    const limitInputs = document.querySelectorAll('.category-limit-input');
    
    function toggleSections() {
        const type = typeSelect.value;
        
        // Show sections only for packages
        if (type === 'package') {
            allowedCategoriesSection.style.display = 'block';
            categoryLimitsSection.style.display = 'block';
            
            // Enable/disable limit inputs based on checked categories
            updateLimitInputs();
        } else {
            allowedCategoriesSection.style.display = 'none';
            categoryLimitsSection.style.display = 'none';
        }
    }
    
    function updateLimitInputs() {
        categoryCheckboxes.forEach(checkbox => {
            const category = checkbox.getAttribute('data-category');
            const limitInput = document.getElementById(`limit_${category}`);
            
            if (checkbox.checked) {
                limitInput.disabled = false;
                limitInput.required = false; // Make optional
            } else {
                limitInput.disabled = true;
                limitInput.value = ''; // Clear value if category not allowed
            }
        });
    }
    
    toggleSections();
    
    typeSelect.addEventListener('change', toggleSections);
    
    categoryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateLimitInputs);
    });
    
    @if(old('category_limits'))
        @foreach(old('category_limits', []) as $category => $limit)
            const oldLimitInput = document.getElementById('limit_{{ $category }}');
            if (oldLimitInput) {
                oldLimitInput.value = '{{ $limit }}';
            }
        @endforeach
    @endif
});
</script>
@endpush