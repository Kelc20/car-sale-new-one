<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Auto Service - Vehicle Shops & Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/styless.css') }}">
  <style>
    .category-section {
      margin-bottom: 3rem;
      scroll-margin-top: 2rem;
    }
    .category-title {
      font-size: 2rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 1.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 3px solid #ff6b00;
      display: inline-block;
    }
    .category-badge {
      background: #ff6b00;
      color: white;
      padding: 0.25rem 1rem;
      border-radius: 25px;
      font-size: 0.9rem;
      margin-left: 1rem;
    }
    .service-card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    .service-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .service-card:hover img {
      transform: scale(1.05);
    }
    .service-card-body {
      padding: 1.5rem;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    .service-card h3 {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 0.75rem;
      color: #222;
      line-height: 1.4;
    }
    .rating {
      color: #ffc107;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }
    .rating span {
      color: #666;
      margin-left: 0.5rem;
    }
    .service-card p {
      color: #555;
      margin-bottom: 0.75rem;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .service-card p i {
      width: 20px;
      color: #ff6b00;
    }
    
    /* Share button styles */
    .shop-actions {
      display: flex;
      gap: 0.5rem;
      margin-top: 1rem;
    }
    
    .shop-actions .btn {
      flex: 1;
      margin-top: 0;
    }
    
    .share-btn {
      background: linear-gradient(135deg, #6c757d, #495057);
      border: none;
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s ease;
      width: 100%;
      cursor: pointer;
    }
    
    .share-btn:hover {
      background: linear-gradient(135deg, #ff6b00, #ff8c00);
      transform: translateY(-2px);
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
    
    .service-card .btn-primary {
      background: linear-gradient(135deg, #ff6b00, #ff8c00);
      border: none;
    }
    
    .filter-link {
      display: inline-block;
      padding: 0.5rem 1rem;
      margin: 0.25rem;
      background: #f8f9fa;
      border-radius: 25px;
      color: #333;
      text-decoration: none;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }
    .filter-link:hover {
      background: #ff6b00;
      color: white;
    }
    .no-shops {
      text-align: center;
      padding: 3rem;
      background: #f8f9fa;
      border-radius: 10px;
      color: #666;
    }
    .shop-status {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: #28a745;
      color: white;
      padding: 0.25rem 1rem;
      border-radius: 25px;
      font-size: 0.8rem;
      font-weight: 600;
      z-index: 2;
    }
    .service-card {
      position: relative;
    }
  </style>
</head>
<body>
@include('frontend.partials.header')

<section class="hero-section animate-fade-in" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1560179707-f14e90ef3623?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
  <div class="container text-center text-white py-5">
    <h1 class="display-4 fw-bold animate-slide-up">Vehicle Services & Shops</h1>
    <p class="lead animate-slide-up" style="animation-delay: 0.2s;">Find the best automotive services and shops near you</p>
  </div>
</section>

<section class="search-section animate-fade-in py-4" style="background:#0052a3; margin-top: -30px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="search-wrapper bg-white p-4 rounded-4 shadow-lg">
          <h4 class="text-center mb-4 text-dark">Find the best automotives and shops near you!</h4>
          
          <form action="{{ route('frontend.shops.index') }}" method="GET" id="searchForm">
            <div class="row g-3">
              <div class="col-md-5">
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="fas fa-search text-primary"></i>
                  </span>
                  <input type="text" 
                         name="search" 
                         id="shopSearch" 
                         class="form-control form-control-lg border-0 bg-light" 
                         placeholder="Search shops or services..."
                         value="{{ request('search') }}"
                         style="box-shadow: none; padding: 12px;">
                </div>
              </div>
              
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-text bg-light border-0">
                    <i class="fas fa-tags text-primary"></i>
                  </span>
                  <select name="category" id="categoryFilter" class="form-select form-select-lg border-0 bg-light" style="padding: 12px;">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                      <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
              
              <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-lg w-100" style="padding: 12px; background: #0052a3;border: none;">
                  <i class="fas fa-search me-2"></i>Search
                </button>
              </div>
            </div>
          </form>
          
          <!-- Popular Searches -->
          <div class="popular-searches mt-3">
            <small class="text-muted me-2">Popular:</small>
            @foreach($categories->take(5) as $category)
              <a href="{{ route('frontend.shops.index', ['category' => $category->id]) }}" class="badge bg-light text-dark text-decoration-none me-1 p-2">
                {{ $category->name }}
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quick Filter Tabs -->
@if($categories->count() > 0)
<div class="quick-filter py-3 bg-white border-bottom">
  <div class="container">
    <div class="d-flex align-items-center">
      <span class="fw-bold text-primary me-3">
        <i class="fas fa-bolt me-1"></i>Quick Filter:
      </span>
      <div class="filter-scroll d-flex gap-2 overflow-auto pb-2" style="scrollbar-width: thin;">
        <a href="{{ route('frontend.shops.index') }}" 
           class="filter-btn btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
          All
        </a>
        @foreach($categories->take(8) as $category)
          <a href="{{ route('frontend.shops.index', ['category' => $category->id]) }}" 
             class="filter-btn btn btn-sm {{ request('category') == $category->id ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-4">
            {{ $category->name }}
          </a>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endif

<!-- Shops Display Section -->
<section class="service-cards py-5">
  <div class="container">
    @if($groupedShops->isEmpty())
      <div class="no-shops animate-fade-in">
        <i class="fas fa-store fa-4x text-muted mb-3"></i>
        <h3>No Shops Found</h3>
        <p class="text-muted">There are no approved shops available at the moment. Please check back later.</p>
      </div>
    @else
      @foreach($groupedShops as $categoryName => $shops)
        <div class="category-section" id="category-{{ Str::slug($categoryName) }}">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="category-title">
              {{ $categoryName }}
              <span class="category-badge">{{ $shops->count() }} {{ Str::plural('Shop', $shops->count()) }}</span>
            </h2>
          </div>
          
          <div class="row g-4">
            @foreach($shops as $shop)
              <div class="col-lg-4 col-md-6">
                <div class="service-card animate-on-scroll">
                  <div class="position-relative overflow-hidden">
                    <img src="{{ $shop->images->first() ? asset('storage/' . $shop->images->first()->path) : 'https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=400&h=250&fit=crop' }}" 
                         alt="{{ $shop->shop_name }}"
                         onerror="this.src='https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=400&h=250&fit=crop'">
                    <span class="shop-status">Open</span>
                  </div>
                  
                  <div class="service-card-body">
                    <h3>{{ $shop->shop_name }}</h3>
                    
                    <div class="rating">
                      @php
                        $rating = $shop->reviews_avg_rating ?? 4.5;
                        $fullStars = floor($rating);
                        $halfStar = $rating - $fullStars >= 0.5;
                        $reviewCount = $shop->reviews_count ?? rand(10, 50);
                      @endphp
                      
                      @for($i = 1; $i <= 5; $i++)
                        @if($i <= $fullStars)
                          <i class="fas fa-star"></i>
                        @elseif($i == $fullStars + 1 && $halfStar)
                          <i class="fas fa-star-half-alt"></i>
                        @else
                          <i class="far fa-star"></i>
                        @endif
                      @endfor
                      <span>({{ $reviewCount }} Reviews)</span>
                    </div>
                    
                    <p><i class="fas fa-phone"></i> {{ $shop->phone }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $shop->email }}</p>
                    <p><i class="fas fa-map-marker-alt"></i> {{ $shop->city }}, {{ $shop->state }}</p>
                    
                    @if($shop->years_in_business)
                      <p><i class="fas fa-briefcase"></i> {{ $shop->years_in_business }}+ years in business</p>
                    @endif
                    
                    <p class="text-muted small mb-3">
                      <i class="far fa-clock"></i> 
                      Valid until: {{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}
                    </p>
                    
                    <div class="shop-actions">
                      <a href="{{ route('frontend.shops.show', $shop->id) }}" class="btn btn-primary">
                        <i class="fas fa-eye me-2"></i>View
                      </a>
                      <button class="share-btn" 
                              data-shop-id="{{ $shop->id }}"
                              data-shop-name="{{ $shop->shop_name }}"
                              data-shop-phone="{{ $shop->phone }}"
                              data-shop-address="{{ $shop->city }}, {{ $shop->state }}"
                              data-shop-url="{{ route('frontend.shops.show', $shop->id) }}"
                              data-bs-toggle="modal" 
                              data-bs-target="#shareModal">
                        <i class="fas fa-share-alt me-2"></i>Share
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    @endif
  </div>
</section>

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="shareModalLabel">
          <i class="fas fa-share-alt me-2"></i> Share This Shop
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-4">
          <h6 id="shareShopName" class="fw-bold"></h6>
          <p id="shareShopAddress" class="text-muted small"></p>
          <p id="shareShopPhone" class="text-success fw-bold"></p>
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
              <i class="fas fa-store fa-2x text-primary"></i>
            </div>
            <div class="flex-grow-1 ms-3">
              <small class="text-muted">Preview</small>
              <p class="mb-0 fw-bold" id="previewName"></p>
              <p class="mb-0 text-muted small" id="previewAddress"></p>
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

<footer>
  <div class="footer-container">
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

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
  // Scroll animation observer
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, observerOptions);

  document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

  // Search and filter functionality
  function applyFilters() {
    const searchTerm = document.getElementById('shopSearch').value.toLowerCase();
    const categoryId = document.getElementById('categoryFilter').value;
    
    let url = new URL(window.location.href);
    
    if (searchTerm) {
      url.searchParams.set('search', searchTerm);
    } else {
      url.searchParams.delete('search');
    }
    
    if (categoryId) {
      url.searchParams.set('category', categoryId);
    } else {
      url.searchParams.delete('category');
    }
    
    window.location.href = url.toString();
  }

  // Real-time search with debounce
  let searchTimeout;
  document.getElementById('shopSearch').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      applyFilters();
    }, 500);
  });

  // Category filter change
  document.getElementById('categoryFilter').addEventListener('change', function() {
    applyFilters();
  });

  // Smooth scroll to category when clicking filter links
  document.querySelectorAll('.filter-link').forEach(link => {
    link.addEventListener('click', function(e) {
      if(this.getAttribute('href').includes('#')) {
        e.preventDefault();
        const targetId = this.getAttribute('href').split('#')[1];
        const targetElement = document.getElementById(targetId);
        if(targetElement) {
          targetElement.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });

  // Share button functionality
  $('.share-btn').click(function() {
    const shopName = $(this).data('shop-name');
    const shopPhone = $(this).data('shop-phone');
    const shopAddress = $(this).data('shop-address');
    const shopUrl = $(this).data('shop-url');
    
    $('#shareShopName').text(shopName);
    $('#shareShopAddress').text(shopAddress);
    $('#shareShopPhone').text(shopPhone);
    $('#shareUrl').val(window.location.origin + shopUrl);
    $('#previewName').text(shopName);
    $('#previewAddress').text(shopAddress);
    $('#previewUrl').text(window.location.origin + shopUrl);
    
    const fullUrl = encodeURIComponent(window.location.origin + shopUrl);
    const name = encodeURIComponent(shopName);
    const text = encodeURIComponent(`Check out this automotive shop: ${shopName} in ${shopAddress}`);
    
    $('#shareWhatsApp').attr('href', `https://wa.me/?text=${text}%20${fullUrl}`);
    $('#shareFacebook').attr('href', `https://www.facebook.com/sharer/sharer.php?u=${fullUrl}`);
    $('#shareTwitter').attr('href', `https://twitter.com/intent/tweet?text=${text}&url=${fullUrl}`);
    $('#shareEmail').attr('href', `mailto:?subject=${name}&body=${text}%20${fullUrl}`);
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
</body>
</html>