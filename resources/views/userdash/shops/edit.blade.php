<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $shop->shop_name }} - Shop Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <style>
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
        }
        
        .form-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #ff6b00;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-title i {
            color: #ff6b00;
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-label .required {
            color: #dc3545;
            margin-left: 0.25rem;
        }
        
        .form-control, .form-select {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #ff6b00;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 0, 0.1);
        }
        
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px 0 0 8px;
            color: #ff6b00;
        }
        
        .btn-save {
            background: #ff6b00;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-save:hover {
            background: #e65c00;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #e0e0e0;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-cancel:hover {
            background: #e9ecef;
            color: #333;
        }
        
        .info-alert {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .info-alert i {
            color: #856404;
            font-size: 1.2rem;
        }
        
        .info-alert p {
            margin-bottom: 0;
            color: #856404;
            font-size: 0.9rem;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #f0f0f0;
            margin-top: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .form-card {
                padding: 1.5rem;
            }
            
            .btn-save, .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    @include('userdash.partials.sidebar')
        
    <div class="content-area">
        <!-- Breadcrumb -->
        <div class="welcome-banner" style="padding: 1rem 1.5rem;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 style="font-size: 1.5rem; margin-bottom: 0.25rem;">Edit Shop</h1>
                    <p style="margin-bottom: 0;">
                        <a href="{{ route('user.shops.index') }}" style="color: #ff6b00; text-decoration: none;">My Shops</a> 
                        <i class="bi bi-chevron-right" style="font-size: 0.8rem;"></i> 
                        <a href="{{ route('user.shops.show', $shop->id) }}" style="color: #ff6b00; text-decoration: none;">{{ $shop->shop_name }}</a>
                        <i class="bi bi-chevron-right" style="font-size: 0.8rem;"></i> 
                        Edit
                    </p>
                </div>
                <a href="{{ route('user.shops.show', $shop->id) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to Details
                </a>
            </div>
        </div>

        <!-- Info Alert -->
        <div class="info-alert">
            <i class="bi bi-info-circle-fill"></i>
            <p>After editing, your shop will be submitted for review again. You cannot edit approved shops without resubmitting for review.</p>
        </div>

        <!-- Edit Form -->
        <div class="form-card">
            <h5 class="form-title">
                <i class="bi bi-pencil-square"></i>
                Edit Shop Information
            </h5>

            <form id="editShopForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Shop Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Shop Name <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="shop_name" 
                               class="form-control @error('shop_name') is-invalid @enderror" 
                               value="{{ old('shop_name', $shop->shop_name) }}" 
                               required>
                        @error('shop_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Category <span class="required">*</span>
                        </label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $shop->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Owner Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Owner Name <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="owner_name" 
                               class="form-control @error('owner_name') is-invalid @enderror" 
                               value="{{ old('owner_name', $shop->owner_name) }}" 
                               required>
                        @error('owner_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Years in Business -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Years in Business <span class="required">*</span>
                        </label>
                        <input type="number" 
                               name="years_in_business" 
                               class="form-control @error('years_in_business') is-invalid @enderror" 
                               value="{{ old('years_in_business', $shop->years_in_business) }}" 
                               min="0"
                               required>
                        @error('years_in_business')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Email <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $shop->email) }}" 
                                   required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Phone <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" 
                                   name="phone" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $shop->phone) }}" 
                                   required>
                        </div>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Website -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-globe"></i></span>
                            <input type="url" 
                                   name="website" 
                                   class="form-control @error('website') is-invalid @enderror" 
                                   value="{{ old('website', $shop->website) }}">
                        </div>
                        @error('website')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Street Address -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">
                            Street Address <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="street_address" 
                               class="form-control @error('street_address') is-invalid @enderror" 
                               value="{{ old('street_address', $shop->street_address) }}" 
                               required>
                        @error('street_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- City -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            City <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="city" 
                               class="form-control @error('city') is-invalid @enderror" 
                               value="{{ old('city', $shop->city) }}" 
                               required>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- State -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            State <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="state" 
                               class="form-control @error('state') is-invalid @enderror" 
                               value="{{ old('state', $shop->state) }}" 
                               required>
                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ZIP Code -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            ZIP Code <span class="required">*</span>
                        </label>
                        <input type="text" 
                               name="zip_code" 
                               class="form-control @error('zip_code') is-invalid @enderror" 
                               value="{{ old('zip_code', $shop->zip_code) }}" 
                               required>
                        @error('zip_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">
                            Description <span class="required">*</span>
                        </label>
                        <textarea name="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="5" 
                                  required>{{ old('description', $shop->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Describe your shop, services, and what makes you unique.</small>
                    </div>
                </div>

                <!-- Current Shop Information Preview (Optional) -->
                @if($shop->status == 'approved')
                <div class="alert alert-warning mt-3">
                    <div class="d-flex">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <strong>Note:</strong> This shop is currently approved. Making changes will set its status back to pending for admin review.
                        </div>
                    </div>
                </div>
                @endif

                <!-- Form Actions -->
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg"></i> Save Changes
                    </button>
                    <a href="{{ route('user.shops.show', $shop->id) }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
    
    <script>
        document.getElementById('editShopForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route('user.shops.update', $shop->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert(data.message);
                    // Redirect to shop details
                    window.location.href = '{{ route('user.shops.show', $shop->id) }}';
                } else {
                    if (data.errors) {
                        // Display validation errors
                        let errorMessage = 'Please fix the following errors:\n';
                        Object.values(data.errors).forEach(error => {
                            errorMessage += '- ' + error + '\n';
                        });
                        alert(errorMessage);
                    } else {
                        alert(data.message || 'Error updating shop');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the shop');
            });
        });

        // Live preview of changes (optional)
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                // You can add live preview functionality here if needed
            });
        });
    </script>
</body>
</html>