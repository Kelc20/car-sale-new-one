{{-- Remove any {{ $slot }} references and make sure it's a clean partial --}}
<div class="col-md-4 mb-4">
    <div class="package-card card h-100 border-0 shadow-sm position-relative">
        @if(isset($package->sort_order) && $package->sort_order == 2)
            <div class="popular-badge">
                <i class="bi bi-star-fill"></i> Most Popular
            </div>
        @endif
        
        <div class="card-body p-4">
            <!-- Package Header -->
            <div class="text-center mb-4">
                <h3 class="h4 fw-bold text-primary">{{ $package->name ?? 'Package Name' }}</h3>
                <div class="price-display mt-3">
                    <span class="display-5 fw-bold text-dark">${{ number_format($package->price ?? 0, 2) }}</span>
                    <span class="text-muted">/{{ $package->duration_days ?? 0 }} days</span>
                </div>
            </div>

            <!-- Package Description -->
            @if(!empty($package->description))
                <p class="text-muted mb-4">{{ $package->description }}</p>
            @endif

            <!-- Features -->
            <div class="feature-list mb-4">
                <h6 class="fw-bold mb-3">Package Includes:</h6>
                
                <!-- Allowed Categories -->
                @if(!empty($package->allowed_categories) && is_array($package->allowed_categories))
                    @foreach($package->allowed_categories as $category)
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ ucfirst(str_replace('_', ' ', $category)) }} Listings</span>
                        </div>
                    @endforeach
                @endif
                
                <!-- Category Limits -->
                @if(!empty($package->category_limits) && is_array($package->category_limits))
                    @foreach($package->category_limits as $category => $limit)
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Up to {{ $limit }} {{ ucfirst(str_replace('_', ' ', $category)) }}</span>
                        </div>
                    @endforeach
                @endif
                
                <!-- Boosting Features -->
                @if($package->featured ?? false)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Featured Listings</span>
                    </div>
                @endif
                
                @if($package->urgent ?? false)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Urgent Badge</span>
                    </div>
                @endif
                
                @if($package->highlighted ?? false)
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Highlighted Posts</span>
                    </div>
                @endif
            </div>

            <!-- Action Button -->
            <div class="text-center mt-auto">
                <a href="{{ route('packages.show', $package->id ?? 1) }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-info-circle"></i> View Details
                </a>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-cart-plus"></i> Buy Now
                </button>
            </div>
        </div>
    </div>
</div>