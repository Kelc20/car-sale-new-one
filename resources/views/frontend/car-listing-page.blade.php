<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vehicle->title ?? 'Vehicle Details' }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style01.css') }}" />
    <style>
        /* Promotion badge styles */
        .promotion-badge-detail {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .featured-badge-detail {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
        }
        
        .urgent-badge-detail {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .highlighted-badge-detail {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
        }
        
        /* Modal styles */
        .contact-modal .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .contact-modal .modal-title {
            font-weight: bold;
        }
        
        .contact-modal .form-label {
            font-weight: 500;
        }
        
        .contact-modal .btn-send {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
            padding: 10px 30px;
        }
        
        .contact-modal .btn-send:hover {
            opacity: 0.9;
        }
        
        /* Vehicle info highlight */
        .vehicle-highlight {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>

    @include('frontend.partials.header')

<!-- Breadcrumb -->
<div class="container mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('allCategory') }}">Categories</a></li>
<li class="breadcrumb-item active">{{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->year }})</li>        </ol>
    </nav>
</div>

<!-- Main Content -->
<div class="container">
    <div class="row">
        
        <!-- LEFT COLUMN -->
        <div class="col-lg-8">
            
            <!-- PROMOTION BADGE (if vehicle is promoted) -->
            @if($promotionType != 'none')
            <div class="vehicle-highlight">
                <span class="promotion-badge-detail {{ $promotionType }}-badge-detail">
                    <i class="fas 
                        @if($promotionType == 'featured') fa-crown
                        @elseif($promotionType == 'urgent') fa-bolt
                        @elseif($promotionType == 'highlighted') fa-star
                        @else fa-bullhorn @endif">
                    </i> 
                    {{ strtoupper($promotionType) }} LISTING
                </span>
                <p class="mb-0 mt-2"><small>This listing is promoted for better visibility</small></p>
            </div>
            @endif
            
            <!-- IMAGE GALLERY -->
            <div class="car-gallery">
                <div class="main-image-container position-relative">
                    @if($vehicle->images && $vehicle->images->count() > 0)
                        @php
                            $firstImage = $vehicle->images->first();
                            $imageUrl = $firstImage->path;
                            
                            if (strpos($imageUrl, 'storage/') === 0) {
                                $mainImageSrc = asset($imageUrl);
                            } elseif (strpos($imageUrl, 'http') === 0) {
                                $mainImageSrc = $imageUrl;
                            } else {
                                $mainImageSrc = asset('storage/' . $imageUrl);
                            }
                        @endphp
                        <img id="mainImage" src="{{ $mainImageSrc }}" alt="{{ $vehicle->title }}" class="main-image">
                        
                        @if($vehicle->images->count() > 1)
                            <button class="arrow left-arrow" onclick="prevImage()">&#10094;</button>
                            <button class="arrow right-arrow" onclick="nextImage()">&#10095;</button>
                        @endif
                    @else
                        <img id="mainImage" src="https://via.placeholder.com/800x500?text=No+Image+Available" alt="No Image" class="main-image">
                    @endif
                </div>

                <!-- Thumbnails -->
                @if($vehicle->images && $vehicle->images->count() > 0)
                    <div class="thumbnail-images d-flex gap-2 mt-3">
                        @foreach($vehicle->images as $index => $img)
                            @php
                                $thumbUrl = $img->path;
                                if (strpos($thumbUrl, 'storage/') === 0) {
                                    $thumbnailSrc = asset($thumbUrl);
                                } elseif (strpos($thumbUrl, 'http') === 0) {
                                    $thumbnailSrc = $thumbUrl;
                                } else {
                                    $thumbnailSrc = asset('storage/' . $thumbUrl);
                                }
                            @endphp
                            <img src="{{ $thumbnailSrc }}" 
                                 class="thumbnail" 
                                 data-index="{{ $index }}"
                                 onclick="changeMainImage('{{ $thumbnailSrc }}', {{ $index }})" 
                                 alt="Thumbnail {{ $index + 1 }}">
                        @endforeach
                    </div>
                @endif
            </div>

            <p></p><br><p></p>

            <!-- VEHICLE SPECS -->
            <div class="car-specs">
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <i class="fas fa-calendar-alt text-muted mb-2" style="font-size: 1.2rem;"></i>
                            <div class="spec-label">Year</div>
                            <div class="spec-value">{{ $vehicle->year ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <i class="fas fa-tachometer-alt text-muted mb-2" style="font-size: 1.2rem;"></i>
                            <div class="spec-label">Mileage</div>
                            <div class="spec-value">{{ $vehicle->mileage ? number_format($vehicle->mileage) . ' km' : 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <i class="fas fa-gas-pump text-muted mb-2" style="font-size: 1.2rem;"></i>
                            <div class="spec-label">Fuel Type</div>
                            <div class="spec-value">{{ $vehicle->fuel_type ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <i class="fas fa-star text-muted mb-2" style="font-size: 1.2rem;"></i>
                            <div class="spec-label">Condition</div>
                            <div class="spec-value">{{ $vehicle->condition ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DESCRIPTION -->
            <div class="description-section">
                <h3 class="section-title">Description</h3>
                <p class="text-muted">{{ $vehicle->description ?? 'No description available.' }}</p>
            </div>

            <!-- FEATURES -->
            <div class="features-section">
                <h3 class="section-title">Features</h3>
                <div class="row">
                    @php
                        $features = $vehicle->features;
                        if (is_string($features)) {
                            $features = json_decode($features, true);
                        }
                        if (!is_array($features)) {
                            $features = [];
                        }
                    @endphp

                    @if(count($features) > 0)
                        @foreach($features as $feature)
                            <div class="col-md-6">
                                <div class="feature-item">
                                    <i class="fas fa-check"></i>
                                    <span>{{ $feature }}</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <p class="text-muted">No features listed.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- SIMILAR VEHICLES -->
            @if(isset($related) && $related->count() > 0)
                <div class="similar-vehicles mt-5">
                    <h3>Similar Vehicles</h3>
                    <div class="row">
                        @foreach($related as $rel)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    @php
                                        $relImage = $rel->images->first();
                                        if ($relImage) {
                                            $relUrl = $relImage->path;
                                            if (strpos($relUrl, 'storage/') === 0) {
                                                $relImageSrc = asset($relUrl);
                                            } elseif (strpos($relUrl, 'http') === 0) {
                                                $relImageSrc = $relUrl;
                                            } else {
                                                $relImageSrc = asset('storage/' . $relUrl);
                                            }
                                        } else {
                                            $relImageSrc = 'https://via.placeholder.com/300x200?text=No+Image';
                                        }
                                    @endphp
                                    
                                    <img src="{{ $relImageSrc }}" class="card-img-top" alt="{{ $rel->title }}" style="height: 200px; object-fit: cover;">

                                    <div class="card-body">
                                        <h6 class="card-title">{{ $rel->title }}</h6>
                                        <p class="card-text text-danger fw-bold">Rs {{ number_format($rel->price) }}</p>
                                        <a href="{{ route('vehicle.details', $rel->id) }}" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-4">
            <div class="mb-4">
               <h1 class="car-title">{{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->year }})</h1>
                <div class="car-price">Rs {{ number_format($vehicle->price) }}</div>
                <div class="location-info">
                    <i class="fas fa-map-marker-alt me-2"></i>{{ $vehicle->contact_location ?? 'Location not specified' }}
                </div>
                 <div class="view-count-info mt-2">
        <i class="fas fa-eye text-muted me-2"></i>
        <span id="viewCount">{{ number_format($vehicle->views ?? 0) }}</span> views
    </div>
            </div>

            <!-- CONTACT SELLER -->
            <div class="contact-seller">
                <h4 class="contact-title">Contact Seller</h4>
                
                <div class="contact-info">
                    <i class="fas fa-user"></i>
                    <span class="ms-2">{{ $vehicle->user->name ?? 'N/A' }}</span>
                </div>
                
                <div class="contact-info">
                    <i class="fas fa-phone"></i>
                    <span class="ms-2">{{ $vehicle->contact_phone ?? 'N/A' }}</span>
                </div>
                
                <div class="contact-info mb-3">
                    <i class="fas fa-envelope"></i>
                    <span class="ms-2">{{ $vehicle->user->email ?? 'N/A' }}</span>
                </div>
                
                <button class="btn-contact" data-bs-toggle="modal" data-bs-target="#contactSellerModal">
                    Get Offer
                </button>
                
                <button class="btn btn-outline-primary mt-2 w-100" onclick="window.location.href='tel:{{ $vehicle->contact_phone ?? '' }}'">
                    <i class="fas fa-phone me-2"></i> Call Now
                </button>
            </div>

            <!-- SPECIFICATIONS -->
            <div class="specifications-section">
                <h4 class="section-title">Specifications</h4>
                <div class="card">
                    <div class="card-body">
                        <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                            <span class="spec-label fw-bold">Category</span>
                            <span class="spec-value">{{ $vehicle->category->name ?? 'N/A' }}</span>
                        </div>
                        <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                            <span class="spec-label fw-bold">Transmission</span>
                            <span class="spec-value">{{ $vehicle->transmission ?? 'N/A' }}</span>
                        </div>
                        <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                            <span class="spec-label fw-bold">Engine Size</span>
                            <span class="spec-value">{{ $vehicle->engine_capacity ?? 'N/A' }}</span>
                        </div>
                        <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                            <span class="spec-label fw-bold">Model</span>
                            <span class="spec-value">{{ $vehicle->model ?? 'N/A' }}</span>
                        </div>
                        <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                            <span class="spec-label fw-bold">Brand</span>
                            <span class="spec-value">{{ $vehicle->brand ?? 'N/A' }}</span>
                        </div>
                       <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                        <span class="spec-label fw-bold">Type</span>
                        <span class="spec-value">{{ ucfirst($vehicle->type) ?? 'N/A' }}</span>
                    </div>
                    <div class="spec-item d-flex justify-content-between py-2 border-bottom">
                        <span class="spec-label fw-bold">Province</span>
                        <span class="spec-value">{{ $vehicle->contact_province ?? 'N/A' }}</span>
                    </div>
                    <div class="spec-item d-flex justify-content-between py-2">
                        <span class="spec-label fw-bold">District</span>
                        <span class="spec-value">{{ $vehicle->contact_district ?? 'N/A' }}</span>
                    </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- CONTACT SELLER MODAL -->
<div class="modal fade contact-modal" id="contactSellerModal" tabindex="-1" aria-labelledby="contactSellerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactSellerModalLabel">
                    <i class="fas fa-comment-dots me-2"></i>Contact Seller
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="contactForm" action="{{ route('contact.seller') }}" method="POST">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                <input type="hidden" name="seller_id" value="{{ $vehicle->user->id ?? '' }}">
                <input type="hidden" name="vehicle_title" value="{{ $vehicle->title }}">
                
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Contacting seller about: <strong>{{ $vehicle->title }}</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="{{ auth()->check() ? auth()->user()->name : '' }}"
                               required placeholder="Enter your name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Your Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ auth()->check() ? auth()->user()->email : '' }}"
                               required placeholder="Enter your email">
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Your Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               placeholder="Enter your phone number (optional)">
                    </div>
                    
                    <div class="mb-3">
                        <label for="message_type" class="form-label">Message Type</label>
                        <select class="form-select" id="message_type" name="message_type">
                            <option value="inquiry">General Inquiry</option>
                            <option value="offer">Make an Offer</option>
                            <option value="test_drive">Request Test Drive</option>
                            <option value="inspection">Request Inspection</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="offer_price_section" style="display: none;">
                        <label for="offer_price" class="form-label">Your Offer Price (Rs)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs</span>
                            <input type="number" class="form-control" id="offer_price" name="offer_price" 
                                   min="0" step="1000" placeholder="Enter your offer amount">
                        </div>
                        <div class="form-text">Current price: Rs {{ number_format($vehicle->price) }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="4" 
                                  required placeholder="Hi, I'm interested in your vehicle {{ $vehicle->title }}..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-send">
                        <i class="fas fa-paper-plane me-2"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let thumbnails = document.querySelectorAll('.thumbnail');
let mainImage = document.getElementById('mainImage');
let currentIndex = 0;

function changeMainImage(src, index) {
    mainImage.src = src;
    currentIndex = index;
    
    // Update active thumbnail
    thumbnails.forEach((thumb, i) => {
        if (i === index) {
            thumb.style.borderColor = '#2196F3';
        } else {
            thumb.style.borderColor = 'transparent';
        }
    });
}

function prevImage() {
    currentIndex = (currentIndex - 1 + thumbnails.length) % thumbnails.length;
    mainImage.src = thumbnails[currentIndex].src;
    changeMainImage(thumbnails[currentIndex].src, currentIndex);
}

function nextImage() {
    currentIndex = (currentIndex + 1) % thumbnails.length;
    mainImage.src = thumbnails[currentIndex].src;
    changeMainImage(thumbnails[currentIndex].src, currentIndex);
}

// Set first thumbnail as active on load
if (thumbnails.length > 0) {
    thumbnails[0].style.borderColor = '#2196F3';
}

// Show/hide offer price field based on message type
document.getElementById('message_type').addEventListener('change', function() {
    const offerPriceSection = document.getElementById('offer_price_section');
    if (this.value === 'offer') {
        offerPriceSection.style.display = 'block';
    } else {
        offerPriceSection.style.display = 'none';
    }
});

// Form submission with AJAX
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
    submitBtn.disabled = true;
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('contactSellerModal'));
            modal.hide();
            
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Message Sent!',
                text: data.message || 'Your message has been sent to the seller successfully.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#667eea'
            });
            
            // Reset form
            document.getElementById('contactForm').reset();
        } else {
            throw new Error(data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Failed to send message. Please try again.',
            confirmButtonText: 'OK',
            confirmButtonColor: '#e74c3c'
        });
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
    });
});

// Auto-fill message based on selected type
document.getElementById('message_type').addEventListener('change', function() {
    const messageField = document.getElementById('message');
    const vehicleTitle = "{{ $vehicle->title }}";
    
    let defaultMessage = '';
    switch(this.value) {
        case 'offer':
            defaultMessage = `Hi, I'm interested in your vehicle "${vehicleTitle}" and would like to make an offer. `;
            break;
        case 'test_drive':
            defaultMessage = `Hi, I'm interested in your vehicle "${vehicleTitle}" and would like to schedule a test drive. Please let me know when would be convenient for you.`;
            break;
        case 'inspection':
            defaultMessage = `Hi, I'm interested in your vehicle "${vehicleTitle}" and would like to arrange an inspection. Could you please provide more details about the vehicle's condition?`;
            break;
        default:
            defaultMessage = `Hi, I'm interested in your vehicle "${vehicleTitle}". Could you please provide more information about it?`;
    }
    
    if (!messageField.value.includes(vehicleTitle)) {
        messageField.value = defaultMessage;
    }
});

// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('shadow');
        } else {
            navbar.classList.remove('shadow');
        }
    });
});

// Add this new code for view tracking
document.addEventListener('DOMContentLoaded', function() {
    trackVehicleView();
});

function trackVehicleView() {
    const vehicleId = {{ $vehicle->id }};
    
    // Check if this view has been tracked in this session
    const viewedKey = 'vehicle_viewed_' + vehicleId;
    
    if (!sessionStorage.getItem(viewedKey)) {
        // Make AJAX request to track the view
        fetch('{{ route("vehicle.track-view", ["id" => $vehicle->id]) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mark as viewed in this session
                sessionStorage.setItem(viewedKey, 'true');
                
                // Update view count display
                updateViewCountDisplay(data.views);
            }
        })
        .catch(error => {
            console.error('Error tracking view:', error);
        });
    }
}

// Update view count display on the page
function updateViewCountDisplay(views) {
    const viewElement = document.getElementById('viewCount');
    if (viewElement) {
        viewElement.textContent = views.toLocaleString();
    }
}

// Also update the view count when page is loaded from browser cache
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        trackVehicleView();
    }
});
</script>

</body>
</html>