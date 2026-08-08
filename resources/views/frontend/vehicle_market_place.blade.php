<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Marketplace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style03.css') }}" />
 
</head>
<body>
@include('frontend.partials.header')


   <!-- Category Navigation -->
<div class="category-nav">
    <div class="container">
        <div class="d-flex flex-wrap">
            @foreach($categories->take(5) as $category)
                <a href="{{ route('category.show', $category->id) }}" class="nav-link">
                    <i class="fas fa-{{ $category->icon ?? 'car' }}"></i> {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('allCategory') }}" class="nav-link">
                <i class="fas fa-list"></i> All Category
            </a>
        </div>
    </div>
</div>

    <!-- Hero Section -->
    
    <section class="hero-section">
        <div class="container">
             
        </div>
    </section>

     
    <section class="search-section">
        <div class="container">
            <div class="search-container">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <input type="text" class="form-control search-input" placeholder="Search by model or keyword...">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select search-select">
                            <option>All Categories</option>
                            <option>Cars</option>
                            <option>Motorcycles</option>
                            <option>Vans</option>
                            <option>Trucks</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select search-select">
                            <option>All Price</option>
                            <option>Under $10,000</option>
                            <option>$10,000 - $25,000</option>
                            <option>$25,000 - $50,000</option>
                            <option>Over $50,000</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control search-input" placeholder="Location">
                    </div>
                    <div class="col-md-2">
                        <button class="btn search-btn w-100">Search</button>
                    </div>
                </div>
            </div>
            
             
            <div class="action-buttons">
                <a href="{{ route('rental-vehicles') }}" class="sell-btn">Rent Vehicle</a>
                <a href="{{ route('post-ad.create') }}" class="buy-btn">Buy Vehicle</a>
            </div>
        </div>
    </section>

    <!-- Browse Categories -->
<section class="browse-categories">
    <div class="container">
        <h2 class="text-center mb-5">Browse by Category</h2>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('category.show', $category->id) }}" class="category-card d-block">
                        <div class="category-icon">
                            <i class="fas fa-{{ $category->icon ?? 'car' }} text-primary"></i>
                        </div>
                        <h4>{{ $category->name }}</h4>
                        <p>{{ $category->description }}</p>
                        <p class="category-count">{{ $category->vehicle_ads_count }} available ></p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

    <!-- Featured Vehicles -->
    <section class="featured-vehicles">
        <div class="container">
            <h2 class="text-center mb-5">Featured Vehicles</h2>
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <!-- Row 1 -->
                        <div class="col-md-4">
                            <div class="vehicle-card">
                                <div class="image">
        <img src="{{ asset('frontend/assets/img/04767c9beb65074303f5bc0b5203302e38020afe.jpg')}}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                               <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
    <i class="fas fa-rocket"></i> Boost This Ad 
</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vehicle-card">
                               <div class="image">
        <img src="{{ asset('frontend/assets/img/e4c00137d67f6c51b920bf29b462d2bc5e01d64b.jpg') }}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                                <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
    <i class="fas fa-rocket"></i> Boost This Ad
</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vehicle-card">
                                <div class="image">
        <img src="{{ asset('frontend/assets/img/12a721632e475d61fc9f2b9707d54dcf82944830.jpg')}}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                                 <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
    <i class="fas fa-rocket"></i> Boost This Ad
</a>
                            </div>
                        </div>
                        
                        <!-- Row 2 -->
                        <div class="col-md-4">
                            <div class="vehicle-card">
                                <div class="image">
        <img src="{{ asset('frontend/assets/img/3a0e79f69ccf01ddea80af960aaf355e26e3589c.jpg')}}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                                 <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
                                    <i class="fas fa-rocket"></i> Boost This Ad
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vehicle-card">
                                <div class="image">
        <img src="{{ asset('frontend/assets/img/5e299a09d167f59f72855c200d413a74f93b0d06.jpg')}}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                                 <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
    <i class="fas fa-rocket"></i> Boost This Ad
</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vehicle-card">
                                <div class="image">
        <img src="{{ asset('frontend/assets/img/98740e87d9f324abc8729c656717017c4cccbba3.jpg')}}" alt="Vehicle Image">
    </div>
                                <div class="vehicle-details">
                                    <h5>2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                    <div class="vehicle-price">Rs 47,500,000</div>
                                    <div class="vehicle-meta">
                                        <i class="fas fa-calendar"></i> 2022 
                                        <i class="fas fa-tachometer-alt ms-2"></i> 15,000 km 
                                        <i class="fas fa-map-marker-alt ms-2"></i> Colombo
                                    </div>
                                    <div class="vehicle-actions">
                                        <button class="btn-view-more">View More</button>
                                        <button class="btn-contact">Contact</button>
                                    </div>
                                </div>
                                 <a href="{{ route('boost_listing_page') }}" class="boost-ad-btn">
    <i class="fas fa-rocket"></i> Boost This Ad
</a>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-section">
                        <ul class="pagination">
                            <li><a href="#"><i class="fas fa-chevron-left"></i></a></li>
                            <li class="active"><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                            <li><a href="#"><i class="fas fa-chevron-right"></i></a></li>
                        </ul>
                    </div>
                </div>

               <!-- Ad Space -->
<div class="col-lg-4">
    <div class="ad-space">
        <div>
            <h4>Advertise Here</h4>
            <p>Reach thousands of potential customers</p>
            <a href="{{ route('advertise.create') }}" class="btn btn-light">Request Ad Space</a>
        </div>
    </div>
    
    <div class="ad-space" style="height: 650px; margin-top: 2rem;">
        @if(isset($ads['sidebar']) && $ads['sidebar'] && count($ads['sidebar']) > 0)
            <div id="sidebarAdCarousel" class="carousel slide h-100" data-bs-ride="carousel" data-bs-interval="3000">
                <!-- Indicators -->
                <div class="carousel-indicators">
                    @foreach($ads['sidebar'] as $index => $ad)
                        <button type="button" data-bs-target="#sidebarAdCarousel" 
                                data-bs-slide-to="{{ $index }}" 
                                class="{{ $index == 0 ? 'active' : '' }}"
                                aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                
                <!-- Slides -->
                <div class="carousel-inner h-100">
                    @foreach($ads['sidebar'] as $index => $ad)
                        <div class="carousel-item h-100 {{ $index == 0 ? 'active' : '' }}">
                            <a href="{{ $ad->website ?? '#' }}" target="_blank" class="d-block h-100">
                                <img src="{{ asset('storage/' . $ad->image->path) }}" 
                                     class="d-block w-100 h-100" 
                                     alt="{{ $ad->company_name }}"
                                     style="object-fit: cover; width: 100%; height: 100%;">
                                @if($ad->company_name)
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50">
                                        <h5>{{ $ad->company_name }}</h5>
                                    </div>
                                @endif
                            </a>
                        </div>
                    @endforeach
                </div>
                
                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#sidebarAdCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#sidebarAdCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        @else
            <!-- Fallback image when no approved sidebar ads -->
            <img src="{{ asset('frontend/assets/img/16cffc9f1aae7a941455eb5d7a1f6249a3a11b1d.png')}}" 
                 alt="Ad Banner" 
                 style="width:100%; height:100%; object-fit:cover;">
        @endif
    </div>
</div>
            
        </div>
    </section>

<section class="buyer-requirements">
  <div class="container">
    <h2 class="text-center mb-5">Buyer Requirements</h2>
    <p class="text-center mb-4">See what buyers are looking for</p>
    <div class="row">
      @forelse($buyerPosts as $post)
        <div class="col-md-4">
          <div class="requirement-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5>{{ $post->make }} {{ $post->model }}</h5>
              <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
            </div>
          <div class="requirement-price">
    @if($post->type === 'buy')
        Rs {{ number_format($post->min_price) }} - {{ number_format($post->max_price) }}
    @else
        Rs {{ number_format($post->price) }}
    @endif
</div>

            <div class="mb-2">
              <i class="fas fa-map-marker-alt"></i> {{ $post->contact_location }}
            </div>
            <div class="mb-3">
              <strong>Requirements:</strong>
            </div>
            <div class="requirement-tags">
              @if($post->buyer_requirements)
                @foreach(json_decode($post->buyer_requirements) as $requirement)
                  <span class="requirement-tag">{{ $requirement }}</span>
                @endforeach
              @endif
            </div>
      <button 
    class="btn btn-primary"
    data-bs-toggle="modal"
    data-bs-target="#submitVehicleModal"
    data-post-id="{{ $post->id }}"
    onclick="document.getElementById('modal_vehicle_id').value = '{{ $post->id }}'"
>
    Submit Your Vehicle
</button>
          </div>
        </div>
      @empty
        <div class="col-12 text-center">
          <p class="text-muted">No buyer requests found.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>






    <!-- Professional Advice -->
    <section class="professional-advice">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Professional Advice</h2>
                <p>Get expert guidance from automotive professionals</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="advice-card">
                        <div class="advice-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Vehicle Inspection</h4>
                        <p>Professional pre-purchase vehicle inspections</p>
                        <button class="btn btn-primary">Book Inspection</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="advice-card">
                        <div class="advice-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h4>Finance Consultation</h4>
                        <p>Expert advice on vehicle financing options</p>
                        <button class="btn btn-primary">Get Consultation</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="advice-card">
                        <div class="advice-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Market Valuation</h4>
                        <p>Professional vehicle market value assessment</p>
                        <button class="btn btn-primary">Get Valuation</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sell Vehicle Section -->
    <section class="sell-vehicle">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Ready to Sell Your Vehicle?</h2>
                <p>List your vehicle for free and reach thousands of potential buyers</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bullseye" style="color: #28a745;"></i>
                        </div>
                        <h4>Targeted Advertising</h4>
                        <p>Reach specific demographics and interests</p>
                        <ul class="list-unstyled text-start">
                            <li>• Geographic targeting</li>
                            <li>• Interest-based targeting</li>
                            <li>• Behavioral targeting</li>
                            <li>• Custom audience creation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line" style="color: #28a745;"></i>
                        </div>
                        <h4>Performance Analytics</h4>
                        <p>Track your campaign performance in real-time</p>
                        <ul class="list-unstyled text-start">
                            <li>• Click-through rates</li>
                            <li>• Conversion tracking</li>
                            <li>• Audience insights</li>
                            <li>• ROI analysis</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-dollar-sign" style="color: #6f42c1;"></i>
                        </div>
                        <h4>Flexible Pricing</h4>
                        <p>Choose from various pricing models</p>
                        <ul class="list-unstyled text-start">
                            <li>• Cost per click (CPC)</li>
                            <li>• Cost per impression (CPM)</li>
                            <li>• Fixed monthly rates</li>
                            <li>• Performance-based pricing</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
  <a href="{{ route('advertise.create') }}" class="btn btn-light">Request Ad Space</a>
</div>


<!-- Banner Bottom Section -->
<div class="truck-image">

@if(isset($ads['banner_bottom']) && $ads['banner_bottom']->count() > 0)

    <div id="bannerBottomCarousel"
         class="carousel slide"
         data-bs-ride="carousel"
         data-bs-interval="2000"> <!-- Changed to 2000ms (2 seconds) -->

        <div class="carousel-inner">

            @foreach($ads['banner_bottom'] as $index => $ad)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    
                    <a href="{{ $ad->website ?? '#' }}" target="_blank">
                        <img src="{{ asset('storage/' . $ad->image->path) }}"
                             class="d-block w-100"
                             style="height:300px; object-fit:cover;"
                             alt="Advertisement">
                    </a>

                </div>
            @endforeach

        </div>

        <!-- Left Arrow -->
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#bannerBottomCarousel"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <!-- Right Arrow -->
        <button class="carousel-control-next"
                type="button"
                data-bs-target="#bannerBottomCarousel"
                data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

@else

    <!-- Default Image -->
    <img src="{{ asset('frontend/assets/img/b53a921c3d90073306bce7b0d1cf62497091e595.png') }}"
         style="width:100%; height:300px; object-fit:cover;"
         alt="Default Banner">

@endif

</div>


<style>
/* Truck image slider styles */
.truck-image {
    width: 100%;
    height: 300px;
    overflow: hidden;
    position: relative;
    margin: 20px 0;
    border-radius: 8px;
}

.truck-image .carousel,
.truck-image .carousel-inner,
.truck-image .carousel-item {
    width: 100%;
    height: 100%;
}

.truck-image .carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Style the navigation arrows */
.truck-image .carousel-control-prev,
.truck-image .carousel-control-next {
    width: 5%;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 4px;
    opacity: 0.7;
}

.truck-image .carousel-control-prev:hover,
.truck-image .carousel-control-next:hover {
    background: rgba(0, 0, 0, 0.5);
    opacity: 1;
}
</style>
        </div>
    </section>

    <!-- Sell Process -->
    <section class="sell-process">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Ready to Sell Your Vehicle?</h2>
                <p>List your vehicle for free and reach thousands of potential buyers</p>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="process-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h4>Take Photos</h4>
                        <p>Upload high-quality photos of your vehicle</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="process-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <h4>Add Details</h4>
                        <p>Provide vehicle information and description</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="process-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <h4>Set Price</h4>
                        <p>Set a competitive price for your vehicle</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="process-step">
                        <div class="process-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4>Go Live</h4>
                        <p>Your listing goes live immediately</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
    <a href="{{ route('post-ad.create') }}" class="btn btn-primary btn-lg">
        Post your Ad
    </a>
</div>
        </div>
    </section>
    .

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
<!-- Submit Vehicle Modal -->
<div class="modal fade" id="submitVehicleModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Submit Your Vehicle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="{{ route('submit.vehicle.store') }}">
        @csrf
        <input type="hidden" name="vehicle_id" id="modal_vehicle_id" value="">

        <div class="modal-body">

          <!-- Owner Details -->
          <h6 class="mb-3">Owner Details</h6>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Owner Name</label>
              <input type="text" name="owner_name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Phone</label>
              <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control">
            </div>
          </div>

          <hr>

          <!-- Vehicle Details -->
          <h6 class="mb-3">Vehicle Details</h6>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label>Make</label>
              <input type="text" name="vehicle_make" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
              <label>Model</label>
              <input type="text" name="vehicle_model" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
              <label>Registerd Year</label>
              <input type="number" name="year" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Price (Rs)</label>
              <input type="number" name="price" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Location</label>
              <input type="text" name="location" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Cancel
          </button>
          <button type="submit" class="btn btn-primary">
            Submit Vehicle
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-section logo-section">
                <h2>Logo</h2>
                <p>Your trusted marketplace for buying and selling vehicles. Connect with buyers and sellers nationwide.</p>
                
                <div class="email-subscription">
                    <input type="email" placeholder="Email">
                    <button>Subscribe</button>
                </div>

                <div class="social-links">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Instagram">📷</a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Buy Vehicles</a></li>
                    <li><a href="#">Sell Your Vehicle</a></li>
                    <li><a href="#">Vehicle Reviews</a></li>
                    <li><a href="#">Financing</a></li>
                    <li><a href="#">Insurance</a></li>
                </ul>
            </div>

            <!-- Categories Section -->
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Cars</a></li>
                    <li><a href="#">Motorbikes</a></li>
                    <li><a href="#">Three Wheelers</a></li>
                    <li><a href="#">Buses</a></li>
                    <li><a href="#">Trucks</a></li>
                </ul>
            </div>

            <!-- Contact Us Section -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-item">
                    <span class="contact-item-icon">📞</span>
                    <span class="contact-item-text">+94703245899</span>
                </div>
                <div class="contact-item">
                    <span class="contact-item-icon">✉️</span>
                    <span class="contact-item-text">support@email.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-item-icon">📍</span>
                    <span class="contact-item-text">123 Auto Street, Car City, CCC</span>
                </div>
            </div>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <script>
        // Mobile menu toggle functionality
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('d-none');
            navLinks.classList.toggle('d-flex');
        });

        // Category navigation functionality
        document.querySelectorAll('.category-nav .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.category-nav .nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Search functionality
        document.querySelector('.search-btn').addEventListener('click', function() {
            const searchTerm = document.querySelector('.search-input').value;
            const category = document.querySelectorAll('.search-select')[0].value;
            const price = document.querySelectorAll('.search-select')[1].value;
            const location = document.querySelectorAll('.search-input')[1].value;
            
            console.log('Search parameters:', {
                searchTerm,
                category,
                price,
                location
            });
            
            // Add your search logic here
            alert('Search functionality would be implemented here');
        });

        // Action button functionality
        document.querySelector('.sell-btn').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Sell Vehicle functionality would be implemented here');
        });

        document.querySelector('.buy-btn').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Buy Vehicle functionality would be implemented here');
        });

        // Responsive category navigation scroll
        const categoryNav = document.querySelector('.category-nav .d-flex');
        let isDown = false;
        let startX;
        let scrollLeft;

        categoryNav.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - categoryNav.offsetLeft;
            scrollLeft = categoryNav.scrollLeft;
        });

        categoryNav.addEventListener('mouseleave', () => {
            isDown = false;
        });

        categoryNav.addEventListener('mouseup', () => {
            isDown = false;
        });

        categoryNav.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - categoryNav.offsetLeft;
            const walk = (x - startX) * 2;
            categoryNav.scrollLeft = scrollLeft - walk;
        });

        
document.addEventListener('DOMContentLoaded', function () {
        
        var submitModal = document.getElementById('submitVehicleModal');
        
        if (submitModal) {
            submitModal.addEventListener('show.bs.modal', function (event) {
            
                var button = event.relatedTarget;
                
                
                var vehicleId = button.getAttribute('data-post-id');
                
                
        
                var modalInput = document.getElementById('modal_vehicle_id');
                
                if (modalInput) {
                    modalInput.value = vehicleId;
                    console.log("Vehicle ID Captured: ", vehicleId); 
                } else {
                    console.error("Error: modal_vehicle_id input field not found!");
                }
            });
        }
    });
    </script>
<script>
// Single script to initialize all carousels
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize Sidebar Carousel
    var sidebarCarousel = document.getElementById('sidebarAdCarousel');
    if (sidebarCarousel) {
        console.log('Sidebar carousel found');
        
        // Count slides
        var sidebarSlides = sidebarCarousel.querySelectorAll('.carousel-item');
        console.log('Sidebar slides count:', sidebarSlides.length);
        
        if (sidebarSlides.length > 0) {
            // Check if carousel already exists
            var existingInstance = bootstrap.Carousel.getInstance(sidebarCarousel);
            if (existingInstance) {
                existingInstance.dispose();
            }
            
            // Initialize new carousel
            var carousel = new bootstrap.Carousel(sidebarCarousel, {
                interval: 3000,
                wrap: true,
                ride: 'carousel'
            });
            
            // Force first slide to be active if none is
            var hasActive = sidebarCarousel.querySelector('.carousel-item.active');
            if (!hasActive && sidebarSlides.length > 0) {
                sidebarSlides[0].classList.add('active');
            }
            
            console.log('Sidebar carousel initialized');
        } else {
            console.warn('No sidebar slides found');
        }
    } else {
        console.warn('Sidebar carousel element not found');
    }
    
    
    // Initialize Banner Bottom Carousel
    var bannerCarousel = document.getElementById('bannerBottomCarousel');
    if (bannerCarousel) {
        // Check if carousel already exists
        var existingInstance = bootstrap.Carousel.getInstance(bannerCarousel);
        if (existingInstance) {
            existingInstance.dispose();
        }
        
        // Initialize new carousel
        var carousel = new bootstrap.Carousel(bannerCarousel, {
            interval: 2000,  // 2 seconds
            wrap: true,
            ride: 'carousel'
        });
        console.log('Banner bottom carousel initialized');
    }
    
    // Log how many slides in each carousel
    setTimeout(function() {
        var sidebarSlides = document.querySelectorAll('#sidebarAdCarousel .carousel-item');
        var bannerSlides = document.querySelectorAll('#bannerBottomCarousel .carousel-item');
        
        console.log('Sidebar slides:', sidebarSlides.length);
        console.log('Banner bottom slides:', bannerSlides.length);
        
        if (sidebarSlides.length < 2) {
            console.warn('Sidebar needs at least 2 slides to work properly');
        }
        if (bannerSlides.length < 2) {
            console.warn('Banner bottom needs at least 2 slides to work properly');
        }
    }, 1000);
    
});
// Add this after your carousel initialization script
document.addEventListener('DOMContentLoaded', function() {
    // Check banner bottom slides
    var bannerSlides = document.querySelectorAll('#bannerBottomCarousel .carousel-item');
    
    if (bannerSlides.length === 1) {
        console.log('Only 1 banner ad found - creating clone for sliding');
        
        // Get the single slide
        var singleSlide = bannerSlides[0];
        var parentDiv = singleSlide.parentNode;
        
        // Clone the slide
        var cloneSlide = singleSlide.cloneNode(true);
        
        // Add the clone
        parentDiv.appendChild(cloneSlide);
        
        // Reinitialize carousel
        var bannerCarousel = document.getElementById('bannerBottomCarousel');
        var existingInstance = bootstrap.Carousel.getInstance(bannerCarousel);
        if (existingInstance) {
            existingInstance.dispose();
        }
        
        new bootstrap.Carousel(bannerCarousel, {
            interval: 2000,
            wrap: true,
            ride: 'carousel'
        });
        
        console.log('Banner carousel reinitialized with cloned slide');
    }
});
</script>
</body>
</html>