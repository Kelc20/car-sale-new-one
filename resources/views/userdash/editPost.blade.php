<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boosted Posts - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>

<body>
     
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <h2>Logo</h2>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('index') }}" class="nav-item">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('my-ads') }}" class="nav-item">
                <i class="bi bi-megaphone"></i>
                <span>My Ads</span>
            </a>
                     <a href="{{ route('messages') }}" class="nav-item {{ request()->routeIs('messages') ? 'active' : '' }}">
    <i class="bi bi-chat-dots"></i>
    <span>Messages</span>
    @if(isset($unreadCount) && $unreadCount > 0)
        <span class="badge" style="background-color: red; color: white;">{{ $unreadCount }}</span>
    @endif
</a>
            
            <a href="{{ route('favorite') }}" class="nav-item">
                <i class="bi bi-heart"></i>
                <span>Favorite</span>
            </a>
            <a href="{{ route('boosted-posts2') }}" class="nav-item active">
                <i class="bi bi-rocket"></i>
                <span>Boosted Posts</span>
            </a>
            <a href="{{ route('user.offers') }}" class="nav-item">
                <i class="bi bi-chat-left-quote"></i>
                <span>Received Offers</span>
            </a>
            
        </nav>
         <div class="logout-section">
            <a href="{{ route('settings') }}" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="{{ route('help-support') }}"  class="nav-item">
                <i class="bi bi-question-circle"></i>
                <span>Help & Support</span>
            </a>
            <div class="user-profile" style="margin-left: 10px;">
                <!-- Dynamic user info -->
                @auth
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="User">
                <div class="user-info">
                    <h6>{{ auth()->user()->name }}</h6>
                    @php
                        $role = auth()->user()->role;
                        $roleDisplay = ucfirst($role);
                        if(in_array($role, ['seller', 'broker'])) {
                            $roleDisplay = $roleDisplay . ' Account';
                        } elseif($role === 'buyer') {
                            $roleDisplay = 'Buyer Account';
                        } else {
                            $roleDisplay = $roleDisplay . ' Account';
                        }
                    @endphp
                    <p>{{ $roleDisplay }}</p>
                </div>
                @endauth
            </div>
        </div>
    </div>

     
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

    
    <div class="main-content">
         
        <header class="top-header">
            <div class="search-bar">
                <input type="text" placeholder="Search" class="form-control">
                <i class="bi bi-search"></i>
            </div>
            <div class="header-right">
                <div class="notification-icon">
                    <i class="bi bi-bell"></i>
                    <span class="notification-badge"></span>
                </div>
                
            </div>
        </header>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i>Edit Advertisement
                        </h4>
                        <a href="{{ route('boosted-posts2') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Back to My Ads
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show">
                            <i class="bi bi-info-circle me-2"></i> 
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if($ad->status === 'pending')
                        <div class="alert alert-warning">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history fs-4 me-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-2">Ad Under Review</h5>
                                    <p class="mb-1">Your ad is currently <strong class="text-warning">pending approval</strong>.</p>
                                    <p class="mb-0">Any changes you make will need to be reviewed by our admin team.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Status Card -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-card-checklist me-2"></i>Current Status
                                    </h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">Status:</small><br>
                                            <span class="badge 
                                                @if($ad->status === 'approved') bg-success 
                                                @elseif($ad->status === 'rejected') bg-danger 
                                                @else bg-warning @endif fs-6">
                                                {{ ucfirst($ad->status) }}
                                            </span>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Last Updated:</small><br>
                                            <strong>{{ $ad->updated_at->format('M d, Y H:i') }}</strong>
                                        </div>
                                    </div>
                                    @if($ad->status_change_reason)
                                        <div class="mt-3">
                                            <small class="text-muted">Reason for status change:</small><br>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $ad->status_change_reason)) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-car-front me-2"></i>Ad Details
                                    </h6>
                                    <p class="mb-1">
                                        <strong>{{ $ad->year }} {{ $ad->make }} {{ $ad->model }}</strong>
                                    </p>
                                    <p class="mb-1">
                                        @if($ad->type === 'buy')
                                            Price Range: Rs {{ number_format($ad->min_price) }} - {{ number_format($ad->max_price) }}
                                        @else
                                            Price: Rs {{ number_format($ad->price) }}
                                        @endif
                                    </p>
                                    <p class="mb-0">
                                        Type: 
                                        <span class="badge 
                                            @if($ad->type === 'sell') bg-success 
                                            @elseif($ad->type === 'rent') bg-warning 
                                            @else bg-info @endif">
                                            {{ ucfirst($ad->type) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('ads.update', $ad->id) }}" enctype="multipart/form-data" id="editAdForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-info-circle me-2"></i>Basic Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="make" class="form-label">Make *</label>
                                        <input type="text" class="form-control @error('make') is-invalid @enderror" 
                                               id="make" name="make" value="{{ old('make', $ad->make) }}" required>
                                        @error('make')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="model" class="form-label">Model *</label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                               id="model" name="model" value="{{ old('model', $ad->model) }}" required>
                                        @error('model')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="year" class="form-label">Year *</label>
                                        <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                               id="year" name="year" value="{{ old('year', $ad->year) }}" 
                                               min="1900" max="{{ date('Y') + 1 }}" required>
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="mileage" class="form-label">Mileage (km) *</label>
                                        <input type="number" class="form-control @error('mileage') is-invalid @enderror" 
                                               id="mileage" name="mileage" value="{{ old('mileage', $ad->mileage) }}" 
                                               min="0" required>
                                        @error('mileage')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Category and Type -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-grid me-2"></i>Category & Type
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="type" class="form-label">Ad Type *</label>
                                        <select class="form-control @error('type') is-invalid @enderror" 
                                                id="type" name="type" required>
                                            <option value="sell" {{ old('type', $ad->type) == 'sell' ? 'selected' : '' }}>Sell</option>
                                            <option value="rent" {{ old('type', $ad->type) == 'rent' ? 'selected' : '' }}>Rent</option>
                                            <option value="buy" {{ old('type', $ad->type) == 'buy' ? 'selected' : '' }}>Buy</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label">Category *</label>
                                        <select class="form-control @error('category_id') is-invalid @enderror" 
                                                id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                    {{ old('category_id', $ad->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="subcategory_id" class="form-label">Subcategory *</label>
                                        <select class="form-control @error('subcategory_id') is-invalid @enderror" 
                                                id="subcategory_id" name="subcategory_id" required>
                                            <option value="">Select Subcategory</option>
                                            @foreach($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}" 
                                                    {{ old('subcategory_id', $ad->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                                    {{ $subcategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subcategory_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Dynamic Price Fields -->
                                    <div class="col-md-6 mb-3" id="priceField">
                                        @if($ad->type === 'buy')
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="min_price" class="form-label">Min Price *</label>
                                                    <input type="number" class="form-control @error('min_price') is-invalid @enderror" 
                                                           id="min_price" name="min_price" 
                                                           value="{{ old('min_price', $ad->min_price) }}" min="0">
                                                    @error('min_price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-6">
                                                    <label for="max_price" class="form-label">Max Price *</label>
                                                    <input type="number" class="form-control @error('max_price') is-invalid @enderror" 
                                                           id="max_price" name="max_price" 
                                                           value="{{ old('max_price', $ad->max_price) }}" min="0">
                                                    @error('max_price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @else
                                            <label for="price" class="form-label">Price (Rs) *</label>
                                            <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                                   id="price" name="price" value="{{ old('price', $ad->price) }}" min="0">
                                            @error('price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Vehicle Details -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-gear me-2"></i>Vehicle Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="fuel_type" class="form-label">Fuel Type *</label>
                                        <select class="form-control @error('fuel_type') is-invalid @enderror" 
                                                id="fuel_type" name="fuel_type" required>
                                            <option value="">Select Fuel Type</option>
                                            <option value="Petrol" {{ old('fuel_type', $ad->fuel_type) == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                                            <option value="Diesel" {{ old('fuel_type', $ad->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                            <option value="Electric" {{ old('fuel_type', $ad->fuel_type) == 'Electric' ? 'selected' : '' }}>Electric</option>
                                            <option value="Hybrid" {{ old('fuel_type', $ad->fuel_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                            <option value="CNG" {{ old('fuel_type', $ad->fuel_type) == 'CNG' ? 'selected' : '' }}>CNG</option>
                                        </select>
                                        @error('fuel_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="transmission" class="form-label">Transmission *</label>
                                        <select class="form-control @error('transmission') is-invalid @enderror" 
                                                id="transmission" name="transmission" required>
                                            <option value="">Select Transmission</option>
                                            <option value="Manual" {{ old('transmission', $ad->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                                            <option value="Automatic" {{ old('transmission', $ad->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                            <option value="Semi-Automatic" {{ old('transmission', $ad->transmission) == 'Semi-Automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                                        </select>
                                        @error('transmission')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="condition" class="form-label">Condition *</label>
                                        <select class="form-control @error('condition') is-invalid @enderror" 
                                                id="condition" name="condition" required>
                                            <option value="">Select Condition</option>
                                            <option value="Brand New" {{ old('condition', $ad->condition) == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                                            <option value="Used" {{ old('condition', $ad->condition) == 'Used' ? 'selected' : '' }}>Used</option>
                                            <option value="Reconditioned" {{ old('condition', $ad->condition) == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                                        </select>
                                        @error('condition')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="no_of_seats" class="form-label">Number of Seats</label>
                                        <input type="number" class="form-control @error('no_of_seats') is-invalid @enderror" 
                                               id="no_of_seats" name="no_of_seats" 
                                               value="{{ old('no_of_seats', $ad->no_of_seats) }}" min="1">
                                        @error('no_of_seats')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="engine_size" class="form-label">Engine Size (cc)</label>
                                        <input type="text" class="form-control @error('engine_size') is-invalid @enderror" 
                                               id="engine_size" name="engine_size" 
                                               value="{{ old('engine_size', $ad->engine_size) }}">
                                        @error('engine_size')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="exterior_color" class="form-label">Exterior Color</label>
                                        <input type="text" class="form-control @error('exterior_color') is-invalid @enderror" 
                                               id="exterior_color" name="exterior_color" 
                                               value="{{ old('exterior_color', $ad->exterior_color) }}">
                                        @error('exterior_color')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="interior_color" class="form-label">Interior Color</label>
                                        <input type="text" class="form-control @error('interior_color') is-invalid @enderror" 
                                               id="interior_color" name="interior_color" 
                                               value="{{ old('interior_color', $ad->interior_color) }}">
                                        @error('interior_color')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-text-paragraph me-2"></i>Description
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="5" required>{{ old('description', $ad->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Minimum 20 characters. Describe your vehicle in detail.</small>
                                </div>
                                
                                <!-- Features (for sell/rent) -->
                                <div class="mb-3" id="featuresSection" style="display: {{ $ad->type !== 'buy' ? 'block' : 'none' }};">
                                    <label class="form-label">Features</label>
                                    <div class="row">
                                        @php
                                            $allFeatures = ['Air Conditioning', 'Power Steering', 'Power Windows', 'Airbags', 
                                                          'ABS Brakes', 'Alloy Wheels', 'Sunroof', 'Leather Seats', 
                                                          'Navigation System', 'Bluetooth', 'Rear Camera', 'Parking Sensors'];
                                            $selectedFeatures = is_array($ad->features) ? $ad->features : [];
                                        @endphp
                                        @foreach($allFeatures as $feature)
                                            <div class="col-md-3 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="features[]" value="{{ $feature }}"
                                                           id="feature_{{ $loop->index }}"
                                                           {{ in_array($feature, $selectedFeatures) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="feature_{{ $loop->index }}">
                                                        {{ $feature }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                
                                <!-- Buyer Requirements (for buy) -->
                                <div class="mb-3" id="requirementsSection" style="display: {{ $ad->type === 'buy' ? 'block' : 'none' }};">
                                    <label class="form-label">Buyer Requirements</label>
                                    <div class="row">
                                        @php
                                            $allRequirements = ['Good Condition', 'Low Mileage', 'Recent Service', 
                                                               'No Accidents', 'Original Paint', 'Full Option', 
                                                               'Certified', 'Warranty Available'];
                                            $selectedRequirements = is_array($ad->buyer_requirements) ? $ad->buyer_requirements : [];
                                        @endphp
                                        @foreach($allRequirements as $requirement)
                                            <div class="col-md-3 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="buyer_requirements[]" value="{{ $requirement }}"
                                                           id="req_{{ $loop->index }}"
                                                           {{ in_array($requirement, $selectedRequirements) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="req_{{ $loop->index }}">
                                                        {{ $requirement }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-telephone me-2"></i>Contact Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="contact_name" class="form-label">Contact Name *</label>
                                        <input type="text" class="form-control @error('contact_name') is-invalid @enderror" 
                                               id="contact_name" name="contact_name" 
                                               value="{{ old('contact_name', $ad->contact_name) }}" required>
                                        @error('contact_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="contact_phone" class="form-label">Contact Phone *</label>
                                        <input type="text" class="form-control @error('contact_phone') is-invalid @enderror" 
                                               id="contact_phone" name="contact_phone" 
                                               value="{{ old('contact_phone', $ad->contact_phone) }}" required>
                                        @error('contact_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="contact_email" class="form-label">Contact Email *</label>
                                        <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                               id="contact_email" name="contact_email" 
                                               value="{{ old('contact_email', $ad->contact_email) }}" required>
                                        @error('contact_email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
    <label for="contact_location" class="form-label">Location *</label>
    <input type="text" class="form-control @error('contact_location') is-invalid @enderror" 
           id="contact_location" name="contact_location" 
           value="{{ old('contact_location', $ad->contact_location) }}" required>
    @error('contact_location')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6 mb-3">
    <label for="contact_province" class="form-label">Province *</label>
    <select class="form-control @error('contact_province') is-invalid @enderror"
            id="contact_province" name="contact_province" required>
        <option value="">Select Province</option>
        @foreach([
            'Western','Central','Southern','Northern','Eastern',
            'North Western','North Central','Uva','Sabaragamuwa'
        ] as $province)
            <option value="{{ $province }}" {{ old('contact_province', $ad->contact_province) == $province ? 'selected' : '' }}>
                {{ $province }}
            </option>
        @endforeach
    </select>
    @error('contact_province')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6 mb-3">
    <label for="contact_district" class="form-label">District *</label>
    <select class="form-control @error('contact_district') is-invalid @enderror"
            id="contact_district" name="contact_district" required>
        <option value="">Select District</option>
        @php
            $districts = [
                'Western'       => ['Colombo','Gampaha','Kalutara'],
                'Central'       => ['Kandy','Matale','Nuwara Eliya'],
                'Southern'      => ['Galle','Matara','Hambantota'],
                'Northern'      => ['Jaffna','Kilinochchi','Mannar','Mullaitivu','Vavuniya'],
                'Eastern'       => ['Batticaloa','Ampara','Trincomalee'],
                'North Western' => ['Kurunegala','Puttalam'],
                'North Central' => ['Anuradhapura','Polonnaruwa'],
                'Uva'           => ['Badulla','Monaragala'],
                'Sabaragamuwa'  => ['Ratnapura','Kegalle'],
            ];
            $selectedProvince = old('contact_province', $ad->contact_province);
            $selectedDistrict = old('contact_district', $ad->contact_district);
        @endphp
        @if($selectedProvince && isset($districts[$selectedProvince]))
            @foreach($districts[$selectedProvince] as $district)
                <option value="{{ $district }}" {{ $selectedDistrict == $district ? 'selected' : '' }}>
                    {{ $district }}
                </option>
            @endforeach
        @else
            {{-- Show all districts if no province selected --}}
            @foreach($districts as $prov => $distList)
                @foreach($distList as $district)
                    <option value="{{ $district }}" {{ $selectedDistrict == $district ? 'selected' : '' }}>
                        {{ $district }}
                    </option>
                @endforeach
            @endforeach
        @endif
    </select>
    @error('contact_district')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Images -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-images me-2"></i>Images
                                    <small class="text-muted ms-2">(Optional for Buy requests)</small>
                                </h5>
                            </div>
                            <div class="card-body">
                                <!-- Existing Images -->
                                @if($images->count() > 0)
                                    <div class="mb-4">
                                        <label class="form-label">Current Images</label>
                                        <div class="row">
                                            @foreach($images as $image)
                                                <div class="col-md-3 mb-3">
                                                    <div class="card">
                                                        <img src="{{ asset('storage/' . $image->path) }}" 
                                                             class="card-img-top" alt="Vehicle Image" 
                                                             style="height: 150px; object-fit: cover;">
                                                        <div class="card-body text-center">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" 
                                                                       name="delete_images[]" value="{{ $image->id }}"
                                                                       id="delete_image_{{ $image->id }}">
                                                                <label class="form-check-label" for="delete_image_{{ $image->id }}">
                                                                    Delete
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- New Images -->
                                <div class="mb-3">
                                    <label for="images" class="form-label">Add New Images</label>
                                    <input type="file" class="form-control @error('images') is-invalid @enderror" 
                                           id="images" name="images[]" multiple accept="image/*">
                                    @error('images')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">You can upload multiple images (JPG, PNG, WEBP). Max 2MB each.</small>
                                </div>
                                
                                <!-- Image Preview -->
                                <div class="mb-3">
                                    <label class="form-label">Image Preview</label>
                                    <div class="row" id="imagePreview"></div>
                                </div>
                            </div>
                        </div>
                        
                        

                        <!-- Submit Buttons -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-1"></i> Update Advertisement
                                    </button>
                                    <a href="{{ route('my-ads') }}" class="btn btn-secondary btn-lg">
                                        <i class="bi bi-x-circle me-1"></i> Cancel
                                    </a>
                                </div>
                                <div class="mt-3 text-center">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        After updating, your ad will be reviewed based on the selected status.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for dynamic form behavior -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle ad type change
    const typeSelect = document.getElementById('type');
    const priceField = document.getElementById('priceField');
    const featuresSection = document.getElementById('featuresSection');
    const requirementsSection = document.getElementById('requirementsSection');
    
    function updateFormFields() {
        const selectedType = typeSelect.value;
        
        if (selectedType === 'buy') {
            // Show price range for buy
            priceField.innerHTML = `
                <div class="row">
                    <div class="col-6">
                        <label for="min_price" class="form-label">Min Price *</label>
                        <input type="number" class="form-control" 
                               id="min_price" name="min_price" 
                               value="{{ old('min_price', $ad->min_price) }}" min="0">
                    </div>
                    <div class="col-6">
                        <label for="max_price" class="form-label">Max Price *</label>
                        <input type="number" class="form-control" 
                               id="max_price" name="max_price" 
                               value="{{ old('max_price', $ad->max_price) }}" min="0">
                    </div>
                </div>
            `;
            featuresSection.style.display = 'none';
            requirementsSection.style.display = 'block';
        } else {
            // Show single price for sell/rent
            priceField.innerHTML = `
                <label for="price" class="form-label">Price (Rs) *</label>
                <input type="number" class="form-control" 
                       id="price" name="price" 
                       value="{{ old('price', $ad->price) }}" min="0">
            `;
            featuresSection.style.display = 'block';
            requirementsSection.style.display = 'none';
        }
    }
    
    typeSelect.addEventListener('change', updateFormFields);
    
    // Handle category change for subcategories
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');
    
    categorySelect.addEventListener('change', function() {
        const categoryId = this.value;
        
        if (categoryId) {
            fetch(`/get-subcategories/${categoryId}`)
                .then(response => response.json())
                .then(data => {
                    subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                    data.forEach(subcategory => {
                        const option = document.createElement('option');
                        option.value = subcategory.id;
                        option.textContent = subcategory.name;
                        subcategorySelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        } else {
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        }
    });
    
    // Image preview
    const imageInput = document.getElementById('images');
    const imagePreview = document.getElementById('imagePreview');
    
    imageInput.addEventListener('change', function() {
        imagePreview.innerHTML = '';
        
        for (let i = 0; i < this.files.length; i++) {
            const file = this.files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 mb-3';
                
                col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" 
                             alt="Preview" style="height: 150px; object-fit: cover;">
                        <div class="card-body text-center">
                            <small class="text-muted">${file.name}</small>
                        </div>
                    </div>
                `;
                
                imagePreview.appendChild(col);
            }
            
            reader.readAsDataURL(file);
        }
    });
    
    // Form validation
    const form = document.getElementById('editAdForm');
    form.addEventListener('submit', function(e) {
        const status = document.getElementById('status').value;
        const currentStatus = "{{ $ad->status }}";
        
        if (currentStatus === 'approved' && status === 'pending') {
            if (!confirm('Changing status from "Approved" to "Pending" will hide your ad until admin re-approval. Are you sure?')) {
                e.preventDefault();
                return false;
            }
        }
        
        // Additional validation can be added here
        return true;
    });
});
</script>
</body>
</html>