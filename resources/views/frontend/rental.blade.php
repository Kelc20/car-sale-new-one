<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rental Vehicles - Find Your Perfect Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/rental.css') }}">
    <style>
        /* Promoted vehicles styles */
        .promoted-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 15px;
            color: white;
        }
        
        .promoted-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .promoted-badge {
            background: #ff6b6b;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .promoted-vehicle-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            color: #333;
        }
        
        .promoted-vehicle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        /* Different badges for different promotion types */
        .promotion-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.8rem;
            z-index: 2;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .featured-badge {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
        }
        
        .urgent-badge {
            background: linear-gradient(45deg, #FF4757, #FF3838);
            color: white;
        }
        
        .highlighted-badge {
            background: linear-gradient(45deg, #2ed573, #1e90ff);
            color: white;
        }
        
        /* Ribbon for featured promotions */
        .featured-ribbon {
            position: absolute;
            top: 10px;
            right: -30px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
            padding: 5px 30px;
            transform: rotate(45deg);
            font-size: 0.8rem;
            font-weight: bold;
            z-index: 2;
        }
        
        /* Different borders for promoted cards in main listing */
        .vehicle-card.featured {
            border: 2px solid gold !important;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        
        .vehicle-card.urgent {
            border: 2px solid #ff4757 !important;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }
        
        .vehicle-card.highlighted {
            border: 2px solid #1e90ff !important;
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.3);
        }
        
        /* Priority indicator */
        .priority-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        
        .featured-indicator {
            background: linear-gradient(45deg, #FFD700, #FFA500);
        }
        
        .urgent-indicator {
            background: linear-gradient(45deg, #FF4757, #FF3838);
        }
        
        .highlighted-indicator {
            background: linear-gradient(45deg, #2ed573, #1e90ff);
        }
        
        /* Promotion type tabs */
        .promotion-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .promotion-tab {
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        
        .promotion-tab.active {
            transform: scale(1.05);
            border-color: white;
        }
        
        .promotion-tab.featured {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
        }
        
        .promotion-tab.urgent {
            background: linear-gradient(45deg, #FF4757, #FF3838);
            color: white;
        }
        
        .promotion-tab.highlighted {
            background: linear-gradient(45deg, #2ed573, #1e90ff);
            color: white;
        }
        
        /* Count badges */
        .count-badge {
            background: rgba(0,0,0,0.2);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            font-size: 0.8rem;
        }

        /* Share button styles */
        .share-btn {
            transition: all 0.3s ease;
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
            border-color: #ddd;
            width: 100%;
            margin-top: 0.5rem;
            cursor: pointer;
        }
        
        .share-btn:hover {
            background: #ff6b00;
            color: white;
            border-color: #ff6b00;
        }
        
        .share-btn i {
            transition: transform 0.3s ease;
        }
        
        .share-btn:hover i {
            transform: scale(1.1);
        }
        
        /* Share modal styles */
        .share-preview {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        
        .share-preview i {
            color: #ff6b00;
        }
        
        .social-btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .vehicle-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .vehicle-actions .btn {
            flex: 1;
        }

        .promoted-vehicle-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }

        .promoted-vehicle-actions .btn {
            flex: 1;
            font-size: 0.85rem;
        }

        /* Favorite Heart Button Styles */
.favorite-heart-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: white;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    z-index: 10;
    color: #666;
    border: 1px solid rgba(0,0,0,0.1);
}

.favorite-heart-btn.small {
    width: 35px;
    height: 35px;
    top: 12px;
    right: 12px;
}

.favorite-heart-btn i {
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.favorite-heart-btn.small i {
    font-size: 1rem;
}

.favorite-heart-btn:hover {
    transform: scale(1.1);
    background: #fff0f0;
    color: #ff4757;
}

.favorite-heart-btn.active {
    color: #ff4757;
}

.favorite-heart-btn.active i {
    font-weight: 900;
    animation: heartPop 0.3s ease;
}

.favorite-heart-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Heart animation */
@keyframes heartPop {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.3);
    }
    100% {
        transform: scale(1);
    }
}

/* Ensure promotion badge doesn't overlap with favorite heart */
.promotion-badge {
    z-index: 11;
}

.favorite-heart-btn {
    z-index: 12;
}

/* Image container positioning */
.vehicle-image {
    position: relative;
    overflow: hidden;
    border-radius: 8px 8px 0 0;
}

.vehicle-image img {
    transition: transform 0.5s ease;
}

.vehicle-image:hover img {
    transform: scale(1.05);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .favorite-heart-btn {
        width: 35px;
        height: 35px;
    }
    
    .favorite-heart-btn i {
        font-size: 1rem;
    }
}

/* Notification styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 12px 24px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    z-index: 9999;
    animation: slideIn 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    gap: 10px;
}

.notification i {
    font-size: 1.2rem;
}

.notification.success {
    background: #28a745;
}

.notification.info {
    background: #17a2b8;
}

.notification.error {
    background: #dc3545;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Rental Vehicles</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- PROMOTED VEHICLES SECTION -->
    @if(isset($promotedVehicles) && $promotedVehicles && $promotedVehicles->count() > 0)
    @php
        // Count vehicles by promotion type
        $featuredCount = $promotedVehicles->where('promotion_type', 'featured')->count();
        $urgentCount = $promotedVehicles->where('promotion_type', 'urgent')->count();
        $highlightedCount = $promotedVehicles->where('promotion_type', 'highlighted')->count();
    @endphp
    
    <section class="promoted-section">
        <div class="container">
            <div class="promoted-header">
                <div>
                    <h2 class="mb-2"><i class="fas fa-gem text-warning"></i> Premium Rental Vehicles</h2>
                    <p class="mb-0">Featured, Urgent, and Highlighted listings with maximum visibility</p>
                </div>
                <span class="promoted-badge">
                    <i class="fas fa-crown"></i> Sponsored Listings
                </span>
            </div>
            
            <!-- Promotion Type Tabs -->
            <div class="promotion-tabs mb-4">
                <div class="promotion-tab all active" data-type="all">
                    All Premium <span class="count-badge">{{ $promotedVehicles->count() }}</span>
                </div>
                @if($featuredCount > 0)
                <div class="promotion-tab featured" data-type="featured">
                    Featured <span class="count-badge">{{ $featuredCount }}</span>
                </div>
                @endif
                @if($urgentCount > 0)
                <div class="promotion-tab urgent" data-type="urgent">
                    Urgent <span class="count-badge">{{ $urgentCount }}</span>
                </div>
                @endif
                @if($highlightedCount > 0)
                <div class="promotion-tab highlighted" data-type="highlighted">
                    Highlighted <span class="count-badge">{{ $highlightedCount }}</span>
                </div>
                @endif
            </div>
            
           <!-- Promoted Vehicles Grid -->
<div class="row g-4" id="promotedVehiclesGrid">
    @foreach($promotedVehicles as $vehicle)
    <div class="col-lg-4 col-md-6 promoted-vehicle" 
         data-promotion-type="{{ $vehicle->promotion_type ?? 'none' }}"
         data-expired="{{ isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired ? 'true' : 'false' }}">
        <div class="promoted-vehicle-card {{ isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired ? 'expired-promotion' : '' }}">
            <!-- Promotion Badge -->
            @if(isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired)
            <span class="promotion-badge expired-badge">
                <i class="fas fa-clock"></i> EXPIRED
            </span>
            @else
            <span class="promotion-badge {{ $vehicle->promotion_type ?? 'none' }}-badge">
                <i class="fas 
                    @if(($vehicle->promotion_type ?? '') == 'featured') fa-crown
                    @elseif(($vehicle->promotion_type ?? '') == 'urgent') fa-bolt
                    @elseif(($vehicle->promotion_type ?? '') == 'highlighted') fa-star
                    @else fa-bullhorn @endif">
                </i> 
                {{ strtoupper($vehicle->promotion_type ?? 'PROMOTED') }}
            </span>
            @endif
            
            <!-- Ribbon for Featured (only if not expired) -->
            @if(!(isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired) && ($vehicle->promotion_type ?? '') == 'featured')
            <span class="featured-ribbon">FEATURED</span>
            @endif
            
            <!-- Image Container with Favorite Heart -->
            <div class="vehicle-image" style="position: relative;">
                @if($vehicle->images && $vehicle->images->count() > 0)
                    <img src="{{ asset('storage/' . $vehicle->images->first()->path) }}" 
                         alt="{{ $vehicle->make }} {{ $vehicle->model }}"
                         style="height: 200px; object-fit: cover; width: 100%; {{ isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired ? 'opacity: 0.8;' : '' }}"
                         onerror="this.src='https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=300&fit=crop'">
                @else
                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=300&fit=crop" 
                         alt="{{ $vehicle->make }} {{ $vehicle->model }}"
                         style="height: 200px; object-fit: cover; width: 100%; {{ isset($vehicle->promotion_is_expired) && $vehicle->promotion_is_expired ? 'opacity: 0.8;' : '' }}">
                @endif
                
                <!-- Favorite Heart Button for Promoted Vehicles -->
                <button class="favorite-heart-btn small" 
                        data-vehicle-id="{{ $vehicle->id }}"
                        onclick="toggleFavorite(this, {{ $vehicle->id }})"
                        title="{{ Auth::check() ? 'Add to favorites' : 'Login to add favorites' }}">
                    <i class="far fa-heart" id="fav-icon-{{ $vehicle->id }}"></i>
                </button>
            </div>
            
            <div class="p-3">
                <h5 class="vehicle-title">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h5>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="vehicle-price mb-0" style="color: #ff6b6b; font-weight: bold;">
                        Rs {{ number_format($vehicle->price, 2) }}<span>/day</span>
                    </p>
                    @if(isset($vehicle->category) && $vehicle->category)
                    <span class="badge bg-info">
                        {{ $vehicle->category->name }}
                    </span>
                    @endif
                </div>
                
                <div class="vehicle-meta text-muted small mb-3">
                    <span><i class="fas fa-calendar"></i> {{ $vehicle->year }}</span>
                    @if(isset($vehicle->mileage) && $vehicle->mileage)
                    <span><i class="fas fa-tachometer-alt"></i> {{ number_format($vehicle->mileage) }} km</span>
                    @endif
                    @if(isset($vehicle->contact_location) && $vehicle->contact_location)
                    <span><i class="fas fa-map-marker-alt"></i> {{ $vehicle->contact_location }}</span>
                    @endif
                </div>
                
                <div class="promoted-vehicle-actions">
                    <a href="{{ route('rental-vehicle-detail', $vehicle->id) }}" 
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <button class="btn btn-outline-secondary btn-sm share-btn"
                            data-vehicle-id="{{ $vehicle->id }}"
                            data-vehicle-title="{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}"
                            data-vehicle-price="Rs {{ number_format($vehicle->price, 2) }}/day"
                            data-vehicle-url="{{ route('rental-vehicle-detail', $vehicle->id) }}"
                            data-bs-toggle="modal" 
                            data-bs-target="#shareModal">
                        <i class="fas fa-share-alt"></i> Share
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
        </div>
    </section>
    @endif

    <section class="hero-section">
        <div class="container">
            <h1 class="text-white text-center mb-2">Rental Vehicles</h1>
            <p class="text-white text-center mb-4">Find the perfect vehicle for your next trip or adventure</p>
        </div>
    </section>

    <section class="search-section">
        <div class="container">
            <form method="GET" action="{{ route('rent.filter') }}">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date" class="form-control" 
                               value="{{ request('date') }}" required>
                    </div>
                    <div class="col-md-2">
                        <input type="time" name="time" class="form-control" 
                               value="{{ request('time') }}" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Check Availability</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section class="category-section">
        <div class="container">
            <ul class="nav nav-pills category-tabs">
                <li class="nav-item">
                    <a class="nav-link category-filter-link {{ !request('category') ? 'active' : '' }}" 
                       href="{{ route('rental-vehicles', request()->except('category')) }}"
                       data-category=""
                       style="border: 2px solid {{ !request('category') ? 'green' : 'transparent' }};">
                        All
                    </a>
                </li>
                @foreach($categories as $category)
                <li class="nav-item">
                    <a class="nav-link category-filter-link {{ request('category') == $category->id ? 'active' : '' }}" 
                       href="{{ route('rental-vehicles', array_merge(request()->except('category'), ['category' => $category->id])) }}"
                       data-category="{{ $category->id }}"
                       style="border: 2px solid {{ request('category') == $category->id ? 'green' : 'transparent' }};">
                        {{ $category->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="listings-section">
        <div class="container">
            @if($vehicles && $vehicles->count() > 0)
            <div class="row g-4">
                @foreach($vehicles as $vehicle)
                @php
                    // Check if vehicle is promoted and get its promotion type
                    $isPromoted = false;
                    $promotionType = '';
                    if (isset($promotedVehicles) && $promotedVehicles) {
                        $promotedVehicle = $promotedVehicles->where('id', $vehicle->id)->first();
                        if ($promotedVehicle) {
                            $isPromoted = true;
                            $promotionType = $promotedVehicle->promotion_type ?? '';
                        }
                    }
                @endphp
                
               <!-- Update the vehicle card in the listings section -->
            <div class="col-lg-4 col-md-6">
                <div class="vehicle-card {{ $isPromoted ? $promotionType : '' }}">
                    @if($isPromoted)
                    <div class="priority-indicator">
                        <span class="badge {{ $promotionType }}-indicator">
                            @if($promotionType == 'featured')
                            <i class="fas fa-crown"></i> Featured
                            @elseif($promotionType == 'urgent')
                            <i class="fas fa-bolt"></i> Urgent
                            @elseif($promotionType == 'highlighted')
                            <i class="fas fa-star"></i> Highlighted
                            @endif
                        </span>
                    </div>
                    @endif
                    
                    <div class="vehicle-image" style="position: relative;">
                        @if($vehicle->images && $vehicle->images->count() > 0)
                            <img src="{{ asset('storage/' . $vehicle->images->first()->path) }}" 
                                alt="{{ $vehicle->make }} {{ $vehicle->model }}"
                                onerror="this.src='https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=300&fit=crop'">
                        @else
                            <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500&h=300&fit=crop" 
                                alt="{{ $vehicle->make }} {{ $vehicle->model }}">
                        @endif
                        <span class="badge-rent">For Rent</span>
                        
                        <!-- Favorite Heart Button - Top Right Corner -->
                        <button class="favorite-heart-btn" 
                                data-vehicle-id="{{ $vehicle->id }}"
                                onclick="toggleFavorite(this, {{ $vehicle->id }})"
                                title="{{ Auth::check() ? 'Add to favorites' : 'Login to add favorites' }}">
                            <i class="far fa-heart" id="fav-icon-{{ $vehicle->id }}"></i>
                        </button>
                    </div>
                    
                    <div class="vehicle-info">
                        <h5 class="vehicle-title">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h5>
                        <p class="vehicle-price">Rs {{ number_format($vehicle->price, 2) }}<span>/day</span></p>
                        <div class="vehicle-meta">
                            <span><i class="far fa-calendar"></i> {{ $vehicle->year }}</span>
                            @if(isset($vehicle->mileage) && $vehicle->mileage)
                            <span><i class="fas fa-tachometer-alt"></i> {{ number_format($vehicle->mileage) }} km</span>
                            @endif
                            @if(isset($vehicle->contact_location) && $vehicle->contact_location)
                            <span><i class="fas fa-map-marker-alt"></i> {{ $vehicle->contact_location }}</span>
                            @endif
                        </div>
                        @if(isset($vehicle->category) && $vehicle->category)
                        <div class="text-muted small mb-2">Category: {{ $vehicle->category->name }}</div>
                        @endif
                        
                        <div class="vehicle-actions">
                            <a href="{{ route('rental-vehicle-detail', $vehicle->id) }}" class="btn btn-primary">
                                View Details
                            </a>
                            <button class="btn btn-outline-secondary share-btn"
                                    data-vehicle-id="{{ $vehicle->id }}"
                                    data-vehicle-title="{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}"
                                    data-vehicle-price="Rs {{ number_format($vehicle->price, 2) }}/day"
                                    data-vehicle-url="{{ route('rental-vehicle-detail', $vehicle->id) }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#shareModal">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
                @endforeach
            </div>

            <nav class="pagination-section mt-5">
                {{ $vehicles->links('pagination::bootstrap-5') }}
            </nav>
            @else
            <div class="text-center py-5">
                <i class="fas fa-car fa-4x text-muted mb-3"></i>
                <h4>No rental vehicles found</h4>
                <p class="text-muted">Try adjusting your search criteria or check back later for new listings.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Share Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="shareModalLabel">
                        <i class="fas fa-share-alt me-2"></i> Share This Vehicle
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h6 id="shareVehicleTitle" class="fw-bold"></h6>
                        <p id="shareVehiclePrice" class="text-success fw-bold"></p>
                    </div>
                    
                    <!-- Share URL -->
                    <div class="input-group mb-4">
                        <input type="text" class="form-control" id="shareUrl" readonly>
                        <button class="btn btn-outline-primary" type="button" id="copyUrlBtn" onclick="copyShareUrl()">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                    
                    <!-- Social Share Buttons -->
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="#" id="shareWhatsApp" target="_blank" class="btn btn-success w-100 social-btn">
                                <i class="fab fa-whatsapp me-2"></i> WhatsApp
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" id="shareFacebook" target="_blank" class="btn btn-primary w-100 social-btn">
                                <i class="fab fa-facebook me-2"></i> Facebook
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" id="shareTwitter" target="_blank" class="btn btn-info w-100 social-btn text-white">
                                <i class="fab fa-twitter me-2"></i> Twitter
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" id="shareEmail" target="_blank" class="btn btn-secondary w-100 social-btn">
                                <i class="fas fa-envelope me-2"></i> Email
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="#" id="shareMessenger" target="_blank" class="btn btn-primary w-100 social-btn" style="background: #0084ff;">
                                <i class="fab fa-facebook-messenger me-2"></i> Messenger
                            </a>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Share Preview -->
                    <div class="share-preview border rounded p-3 bg-light">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-car fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <small class="text-muted">Preview</small>
                                <p class="mb-0 fw-bold" id="previewTitle"></p>
                                <p class="mb-0 text-success small" id="previewPrice"></p>
                                <small class="text-muted" id="previewUrl"></small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Bootstrap modal manually
            const shareModal = new bootstrap.Modal(document.getElementById('shareModal'));
            
            // Promotion type filtering
            $('.promotion-tab').click(function() {
                const type = $(this).data('type');
                
                $('.promotion-tab').removeClass('active');
                $(this).addClass('active');
                
                $('.promoted-vehicle').each(function() {
                    if (type === 'all' || $(this).data('promotion-type') === type) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
            
            // Category filter links
            $('.category-filter-link').click(function(e) {
                e.preventDefault();
                window.location.href = $(this).attr('href');
            });
            
            // Hover animations for promoted cards
            $('.promoted-vehicle-card').hover(
                function() { $(this).css('transform', 'translateY(-5px)'); },
                function() { $(this).css('transform', 'translateY(0)'); }
            );
            
            // Favorite button functionality
            $('.favorite-btn').click(function() {
                const heartIcon = $(this).find('i');
                if (heartIcon.hasClass('far')) {
                    heartIcon.removeClass('far').addClass('fas').css('color', '#ff4757');
                } else {
                    heartIcon.removeClass('fas').addClass('far').css('color', '');
                }
            });

            // Share button functionality
            $('.share-btn').click(function() {
                const vehicleId = $(this).data('vehicle-id');
                const vehicleTitle = $(this).data('vehicle-title');
                const vehiclePrice = $(this).data('vehicle-price');
                const vehicleUrl = $(this).data('vehicle-url');
                
                $('#shareVehicleTitle').text(vehicleTitle);
                $('#shareVehiclePrice').text(vehiclePrice);
                $('#shareUrl').val(window.location.origin + vehicleUrl);
                $('#previewTitle').text(vehicleTitle);
                $('#previewPrice').text(vehiclePrice);
                $('#previewUrl').text(window.location.origin + vehicleUrl);
                
                const fullUrl = encodeURIComponent(window.location.origin + vehicleUrl);
                const title = encodeURIComponent(vehicleTitle);
                const text = encodeURIComponent(`Check out this rental vehicle: ${vehicleTitle} - ${vehiclePrice}`);
                
                $('#shareWhatsApp').attr('href', `https://wa.me/?text=${text}%20${fullUrl}`);
                $('#shareFacebook').attr('href', `https://www.facebook.com/sharer/sharer.php?u=${fullUrl}`);
                $('#shareTwitter').attr('href', `https://twitter.com/intent/tweet?text=${text}&url=${fullUrl}`);
                $('#shareEmail').attr('href', `mailto:?subject=${title}&body=${text}%20${fullUrl}`);
                $('#shareMessenger').attr('href', `https://www.facebook.com/dialog/send?link=${fullUrl}&app_id=YOUR_FB_APP_ID&redirect_uri=${fullUrl}`);
            });
        });

        // Copy URL function
        function copyShareUrl() {
            const urlInput = document.getElementById('shareUrl');
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            
            try {
                document.execCommand('copy');
                
                const copyBtn = document.getElementById('copyUrlBtn');
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                copyBtn.classList.remove('btn-outline-primary');
                copyBtn.classList.add('btn-success');
                
                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-outline-primary');
                }, 2000);
            } catch (err) {
                console.error('Failed to copy: ', err);
            }
        }
    </script>
    <script>
$(document).ready(function() {
    // Check if user is logged in and load favorites
    @auth
        checkUserFavorites();
    @endauth
});

// Function to check user's favorites
function checkUserFavorites() {
    $.ajax({
        url: '/favorites/check-status',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.favorites && response.favorites.length > 0) {
                response.favorites.forEach(function(vehicleId) {
                    const favIcon = $(`#fav-icon-${vehicleId}`);
                    if (favIcon.length) {
                        favIcon.removeClass('far').addClass('fas');
                        favIcon.closest('.favorite-heart-btn').addClass('active');
                    }
                });
            }
        },
        error: function(xhr) {
            console.error('Error checking favorites:', xhr);
        }
    });
}

// Toggle favorite function
function toggleFavorite(button, vehicleId) {
    @guest
        // Redirect to login if not authenticated
        window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
        return;
    @endguest
    
    const $button = $(button);
    const $icon = $(`#fav-icon-${vehicleId}`);
    
    // Disable button while processing
    $button.prop('disabled', true);
    
    $.ajax({
        url: '/favorites/toggle',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: JSON.stringify({
            vehicle_id: vehicleId
        }),
        contentType: 'application/json',
        success: function(response) {
            if (response.status === 'added') {
                $icon.removeClass('far').addClass('fas');
                $button.addClass('active');
                
                // Add heart pop animation
                $icon.css('animation', 'heartPop 0.3s ease');
                setTimeout(() => {
                    $icon.css('animation', '');
                }, 300);
                
                showNotification('Added to favorites!', 'success');
            } else if (response.status === 'removed') {
                $icon.removeClass('fas').addClass('far');
                $button.removeClass('active');
                showNotification('Removed from favorites!', 'info');
            }
        },
        error: function(xhr) {
            console.error('Error toggling favorite:', xhr);
            let errorMessage = 'Something went wrong!';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            showNotification(errorMessage, 'error');
        },
        complete: function() {
            $button.prop('disabled', false);
        }
    });
}

// Notification function
function showNotification(message, type = 'success') {
    // Remove any existing notifications
    $('.notification').remove();
    
    const notification = $(`
        <div class="notification ${type}">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'info' ? 'fa-info-circle' : 'fa-exclamation-circle'}"></i>
            ${message}
        </div>
    `);
    
    $('body').append(notification);
    
    setTimeout(() => {
        notification.css('animation', 'slideOut 0.3s ease');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Copy URL function (keep your existing function)
function copyShareUrl() {
    const urlInput = document.getElementById('shareUrl');
    urlInput.select();
    urlInput.setSelectionRange(0, 99999);
    
    try {
        document.execCommand('copy');
        
        const copyBtn = document.getElementById('copyUrlBtn');
        const originalText = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        copyBtn.classList.remove('btn-outline-primary');
        copyBtn.classList.add('btn-success');
        
        setTimeout(() => {
            copyBtn.innerHTML = originalText;
            copyBtn.classList.remove('btn-success');
            copyBtn.classList.add('btn-outline-primary');
        }, 2000);
        
        showNotification('URL copied to clipboard!', 'success');
    } catch (err) {
        console.error('Failed to copy: ', err);
        showNotification('Failed to copy URL', 'error');
    }
}
</script>
    <script src="{{ asset('frontend/assets/js/rental.js')}}"></script>
    
</body>
</html>