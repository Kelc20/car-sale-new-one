<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }} - Vehicle Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/rental.css')}}">
<style>
.contact-options-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-option-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
}

.contact-option-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.contact-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: white;
    font-size: 24px;
}

.contact-details {
    flex: 1;
}

.contact-details h6 {
    margin: 0 0 5px 0;
    font-weight: 600;
}

.contact-details p {
    margin: 0;
    color: #666;
}

.contact-details small {
    display: block;
    margin-top: 5px;
}

/* WhatsApp button specific styles */
.btn-success {
    background-color: #25D366;
    border-color: #25D366;
}

.btn-success:hover {
    background-color: #128C7E;
    border-color: #128C7E;
}

.btn-success i {
    margin-right: 5px;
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
                    <li class="breadcrumb-item"><a href="{{ route('rental-vehicles') }}">Rental Vehicles</a></li>
                    <li class="breadcrumb-item active">{{ $vehicle->make }} {{ $vehicle->model }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="hero-section">
        <div class="container">
            <h1 class="text-white text-center mb-2">Rental Vehicles</h1>
            <p class="text-white text-center mb-4">Find the perfect vehicle for your next trip or adventure</p>
        </div>
    </section>

    <section class="vehicle-detail-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    {{-- 📸 IMAGE GALLERY SECTION --}}
                    <div class="row g-3 mb-4">
                        @if($vehicle->images->count() > 0)
                            <div class="col-md-7">
                                <div class="detail-image-main">
                                    {{-- Use the first image as the main image --}}
                                    <img src="{{ asset($vehicle->images->first()->path) }}" 
                                         alt="{{ $vehicle->make }} {{ $vehicle->model }}" 
                                         class="img-fluid rounded">
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="detail-image-side">
                                    {{-- Display the second image if available, otherwise fallback --}}
                                    @if($vehicle->images->count() > 1)
                                        <img src="{{ asset($vehicle->images->skip(1)->first()->path) }}" 
                                             alt="{{ $vehicle->make }} side view" 
                                             class="img-fluid rounded">
                                    @else
                                        {{-- Fallback image if only one or no images exist --}}
                                        <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=500&fit=crop" 
                                             alt="Fallback image" 
                                             class="img-fluid rounded">
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="col-12">
                                <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&h=500&fit=crop" alt="No image available" class="img-fluid rounded">
                            </div>
                        @endif
                    </div>

                    {{-- 📝 MAIN DETAIL CARD --}}
                    <div class="detail-info-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h2 class="detail-title">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h2>
                                <p class="detail-location"><i class="fas fa-map-marker-alt"></i> {{ $vehicle->contact_location }}</p>

                                 {{-- VIEW COUNT HERE --}}
                                <div class="view-count-info mt-1">
                                    <i class="fas fa-eye text-muted"></i>
                                    <span id="viewCount" class="ms-1">{{ number_format($vehicle->views ?? 0) }}</span> views
                                </div>

                            </div>
                            <div class="text-end">
                                <h3 class="detail-price">{{ $vehicle->price }} LKR<span>/day</span></h3>
                            </div>
                        </div>
                        
                        {{-- Note: Static rating section preserved, replace with dynamic ratings if you have them --}}
                        <div class="rating-section mb-4">
                             <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="rating-text">4.8 (127 Reviews)</span>
                            </div>
                        </div>

                        <h5 class="section-subtitle">Vehicle Description</h5>
                        <p class="detail-description">
                            {{ $vehicle->description }}
                        </p>

                        {{-- 🛠️ SPECIFICATIONS --}}
                        <h5 class="section-subtitle mt-4">Specifications</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <small>Category</small>
                                        <strong>{{ $vehicle->category->name ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-gas-pump"></i>
                                    <div>
                                        <small>Fuel Type</small>
                                        <strong>{{ $vehicle->fuel_type ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <div>
                                        <small>Mileage</small>
                                        <strong>{{ $vehicle->mileage ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-users"></i>
                                    <div>
                                        <small>Capacity</small>
                                        <strong>{{ $vehicle->passengers ?? 'N/A' }} passengers</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-calendar"></i>
                                    <div>
                                        <small>Year</small>
                                        <strong>{{ $vehicle->year ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="spec-item">
                                    <i class="fas fa-tint"></i>
                                    <div>
                                        <small>Color</small>
                                        <strong>{{ $vehicle->color ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ✨ FEATURES --}}
                        <h5 class="section-subtitle">Features</h5>
                        <div class="row g-3">
                            {{-- NOTE: You need to iterate over a features collection here. 
                                    Assuming $vehicle->features is an array/collection of strings or linked features --}}
                            @php
                                $features = explode(',', $vehicle->features ?? 'Bluetooth,Backup Camera,Cruise Control,Keyless Entry'); // Example mock data from DB text field
                            @endphp
                            @foreach($features as $feature)
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="fas fa-check-circle"></i>
                                        <span>{{ trim($feature) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- 📅 SIDEBAR/BOOKING FORM --}}
                <div class="col-lg-4">
                   {{-- In the sidebar-card where the contact button is --}}
<div class="sidebar-card mb-4">
    <div class="sidebar-image mb-3">
        <img src="{{ asset($vehicle->images->first()->path ?? 'fallback.jpg') }}" 
             alt="{{ $vehicle->make }} thumbnail" 
             class="img-fluid rounded">
    </div>
    
    {{-- Contact Options --}}
    <div class="contact-options">
        @php
            $phoneNumber = $vehicle->contact_phone ?? '';
            // Check if it's a WhatsApp number (you can add a field in your database for whatsapp_number)
            // For now, we'll assume all numbers could be WhatsApp
            $formattedPhone = preg_replace('/[^0-9]/', '', $phoneNumber); // Remove non-numeric characters
            if (substr($formattedPhone, 0, 1) === '0') {
                $formattedPhone = '94' . substr($formattedPhone, 1); // Replace leading 0 with 94
            }
        @endphp
        
        {{-- WhatsApp Button --}}
        @if($phoneNumber)
            <a href="https://wa.me/{{ $formattedPhone }}?text=Hello%2C%20I'm%20interested%20in%20your%20{{ urlencode($vehicle->year . ' ' . $vehicle->make . ' ' . $vehicle->model) }}%20for%20rent" 
               class="btn btn-success w-100 mb-2" 
               target="_blank">
                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
            </a>
        @endif
        
        {{-- Regular Contact Button (opens modal with options) --}}
        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#contactModal">
            <i class="fas fa-phone-alt"></i> Contact Options
        </button>
    </div>
</div>
<!-- Contact Options Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contactModalLabel">Contact {{ $vehicle->user->name ?? 'Owner' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Choose how you'd like to contact the owner about this {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</p>
                
                <div class="contact-options-list">
                    @php
                        $phoneNumber = $vehicle->contact_phone ?? '';
                        $formattedPhone = preg_replace('/[^0-9]/', '', $phoneNumber);
                        if (substr($formattedPhone, 0, 1) === '0') {
                            $formattedPhone = '94' . substr($formattedPhone, 1);
                        }
                    @endphp
                    
                    {{-- WhatsApp Option --}}
                    @if($phoneNumber)
                        <a href="https://wa.me/{{ $formattedPhone }}?text=Hello%2C%20I'm%20interested%20in%20your%20{{ urlencode($vehicle->year . ' ' . $vehicle->make . ' ' . $vehicle->model) }}%20for%20rent" 
                           class="contact-option-item" 
                           target="_blank">
                            <div class="contact-icon bg-success">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="contact-details">
                                <h6>WhatsApp</h6>
                                <p>{{ $vehicle->contact_phone }}</p>
                                <small class="text-success">Click to open WhatsApp chat</small>
                            </div>
                        </a>
                    @endif
                    
                    {{-- Regular Call Option --}}
                    @if($vehicle->contact_phone)
                        <a href="tel:{{ $vehicle->contact_phone }}" class="contact-option-item">
                            <div class="contact-icon bg-primary">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h6>Phone Call</h6>
                                <p>{{ $vehicle->contact_phone }}</p>
                                <small class="text-primary">Click to call directly</small>
                            </div>
                        </a>
                    @endif
                    
                    {{-- Email Option --}}
                    @if($vehicle->contact_email)
                        <a href="mailto:{{ $vehicle->contact_email }}?subject=Inquiry%20about%20{{ urlencode($vehicle->year . ' ' . $vehicle->make . ' ' . $vehicle->model) }}" 
                           class="contact-option-item">
                            <div class="contact-icon bg-info">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h6>Email</h6>
                                <p>{{ $vehicle->contact_email }}</p>
                                <small class="text-info">Click to send email</small>
                            </div>
                        </a>
                    @endif
                    
                    {{-- SMS Option --}}
                    @if($vehicle->contact_phone)
                        <a href="sms:{{ $vehicle->contact_phone }}?body=Hello%2C%20I'm%20interested%20in%20your%20{{ urlencode($vehicle->year . ' ' . $vehicle->make . ' ' . $vehicle->model) }}" 
                           class="contact-option-item">
                            <div class="contact-icon bg-secondary">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="contact-details">
                                <h6>SMS</h6>
                                <p>{{ $vehicle->contact_phone }}</p>
                                <small class="text-secondary">Click to send SMS</small>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

                    <div class="sidebar-card">
                        <h5 class="sidebar-title">Rented By</h5>
                        <h6 class="company-name">{{ $vehicle->user->name ?? 'Private Owner' }}</h6>
                        
                        {{-- Contact details pulled from the user/owner linked to the post --}}
                        <div class="company-contact">
                            <p><i class="fas fa-phone"></i> {{ $vehicle->contact_phone ?? 'N/A' }}</p>
                            <p><i class="fas fa-envelope"></i> {{ $vehicle->contact_email ?? 'N/A' }}</p>
                            <p><i class="fas fa-map-marker-alt"></i> {{ $vehicle->contact_location ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/assets/js/rental.js') }}"></script>
    {{--  NEW SCRIPT FOR VIEW TRACKING --}}
<script>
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
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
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