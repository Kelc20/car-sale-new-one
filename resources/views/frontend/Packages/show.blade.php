<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->name }} - Package Details</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/FindBroker.css') }}">

    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .package-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        
        .package-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .price-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9f7fe 100%);
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            border: 1px solid #e3f2fd;
        }
        
        .price-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .features-list li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .features-list li:last-child {
            border-bottom: none;
        }
        
        .quantity-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #eaeaea;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .quantity-number {
            font-size: 2rem;
            font-weight: bold;
            color: #3498db;
        }
        
        .btn-purchase {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            font-weight: 600;
        }
        
        .btn-back {
            border: 2px solid #3498db;
            color: #3498db;
            padding: 12px 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <!-- Header -->
    <div class="package-header">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb" style="background: transparent; margin-bottom: 0;">
                    <li class="breadcrumb-item"><a href="/" class="text-white-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="/packages" class="text-white-50">Packages</a></li>
                    <li class="breadcrumb-item active text-white">{{ $package->name }}</li>
                </ol>
            </nav>
            
            <h1 class="mb-2">{{ $package->name }}</h1>
            <p class="mb-0">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ $package->duration_days }} Days Package
            </p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="package-card">
                    <div class="card-body p-4">
                        <!-- Price -->
                        <div class="price-box mb-4">
                            <div class="price-amount">Rs.{{ number_format($package->price, 2) }}</div>
                            <p class="text-muted mb-0">One-time payment • {{ $package->duration_days }} days access</p>
                        </div>

                        
                        <!-- Quantity Summary -->
@php
    $postQuantity = 0;
    $adQuantity = 0;
    $brokerPostQuantity = 0;
    $brokerAdQuantity = 0;
    $featuredQuantity = 0;
    
    if ($package->category_limits) {
        $limits = $package->category_limits;
        if (is_string($limits)) {
            $limits = json_decode($limits, true);
        }
        
        if (is_array($limits)) {
            $postQuantity = $limits['post'] ?? 0;
            $adQuantity = $limits['ad'] ?? 0;
            $brokerPostQuantity = $limits['broker_post'] ?? 0;
            $brokerAdQuantity = $limits['broker_ad'] ?? 0;
            $featuredQuantity = $limits['featured_post'] ?? 0;
        }
    }
    
    // Get allowed categories
    $allowedCategories = $package->allowed_categories ?? [];
    if (is_string($allowedCategories)) {
        $allowedCategories = json_decode($allowedCategories, true);
    }
@endphp

<div class="row mb-4">
    @if(in_array('post', $allowedCategories ?? []) && $postQuantity > 0)
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-newspaper fa-2x text-primary mb-3"></i>
            <div class="quantity-number">{{ $postQuantity == 9999 ? 'Unlimited' : $postQuantity }}</div>
            <p class="mb-0 text-muted">Posts</p>
        </div>
    </div>
    @endif
    
    @if(in_array('ad', $allowedCategories ?? []) && $adQuantity > 0)
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-bullhorn fa-2x text-primary mb-3"></i>
            <div class="quantity-number">{{ $adQuantity == 9999 ? 'Unlimited' : $adQuantity }}</div>
            <p class="mb-0 text-muted">Ads</p>
        </div>
    </div>
    @endif
    
    @if(in_array('broker_post', $allowedCategories ?? []) && $brokerPostQuantity > 0)
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-user-tie fa-2x text-primary mb-3"></i>
            <div class="quantity-number">{{ $brokerPostQuantity == 9999 ? 'Unlimited' : $brokerPostQuantity }}</div>
            <p class="mb-0 text-muted">Broker Posts</p>
        </div>
    </div>
    @endif
    
    @if(in_array('broker_ad', $allowedCategories ?? []) && $brokerAdQuantity > 0)
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-megaphone fa-2x text-primary mb-3"></i>
            <div class="quantity-number">{{ $brokerAdQuantity == 9999 ? 'Unlimited' : $brokerAdQuantity }}</div>
            <p class="mb-0 text-muted">Broker Ads</p>
        </div>
    </div>
    @endif
    
    @if(in_array('featured_post', $allowedCategories ?? []) && $featuredQuantity > 0)
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-star fa-2x text-warning mb-3"></i>
            <div class="quantity-number">{{ $featuredQuantity == 9999 ? 'Unlimited' : $featuredQuantity }}</div>
            <p class="mb-0 text-muted">Featured</p>
        </div>
    </div>
    @endif
    
    <!-- Always show duration -->
    <div class="col-md-4 mb-3">
        <div class="quantity-box">
            <i class="fas fa-clock fa-2x text-primary mb-3"></i>
            <div class="quantity-number">{{ $package->duration_days }}</div>
            <p class="mb-0 text-muted">Days</p>
        </div>
    </div>
</div>

                        <!-- Description -->
                        @if($package->description)
                            <div class="mb-4">
                                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Description</h5>
                                <p class="text-muted">{{ $package->description }}</p>
                            </div>
                        @endif

                        <!-- Features -->
<div class="mb-4">
    <h5 class="mb-3"><i class="fas fa-check-circle me-2"></i>What's Included</h5>
    <ul class="features-list list-unstyled">
        @php
            // Get allowed categories from the package
            $allowedCategories = $package->allowed_categories ?? [];
            $limits = $package->category_limits ? json_decode($package->category_limits, true) : [];
            
            // Show only categories that are in allowed_categories AND have limits
            if (is_array($allowedCategories) && count($allowedCategories) > 0) {
                foreach ($allowedCategories as $category) {
                    if (isset($limits[$category]) && $limits[$category] > 0) {
                        $categoryName = match($category) {
                            'post' => 'Posts',
                            'ad' => 'Ads',
                            'broker_post' => 'Broker Posts',
                            'broker_ad' => 'Broker Ads',
                            'featured_post' => 'Featured Posts',
                            'urgent' => 'Urgent Listings',
                            'highlighted' => 'Highlighted Listings',
                            default => ucfirst(str_replace('_', ' ', $category))
                        };
                        
                        $limitText = $limits[$category] == 9999 ? 'Unlimited' : $limits[$category];
                        echo "<li><i class=\"fas fa-check text-success me-2\"></i> {$limitText} {$categoryName}</li>";
                    }
                }
            }
            
            // Always show duration
            echo "<li><i class=\"fas fa-check text-success me-2\"></i> {$package->duration_days} Days Access</li>";
            
            // Always show support
            echo "<li><i class=\"fas fa-check text-success me-2\"></i> Customer Support</li>";
            echo "<li><i class=\"fas fa-check text-success me-2\"></i> Secure Payment</li>";
        @endphp
    </ul>
</div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex mt-4">
                            <div class="d-grid gap-2 d-md-flex mt-4">
                        <div class="d-grid gap-2 d-md-flex mt-4">
                        @auth
                            @php
                                // Check if user has broker role
                                $isBroker = auth()->user()->role == 'broker';
                            @endphp
                            
                            @if($isBroker)
                                <!-- Show purchase button to brokers -->
                                <button type="button" class="btn btn-purchase btn-lg flex-fill me-md-2" 
                                        data-bs-toggle="modal" data-bs-target="#purchasePackageModal">
                                    <i class="fas fa-shopping-cart me-2"></i> Purchase Now
                                </button>
                            @else
                                <!-- Show message for non-brokers -->
                                <div class="alert alert-warning mb-0 text-center">
                                    <i class="fas fa-user-lock me-2"></i>
                                    Only brokers can purchase packages. 
                                    <a href="{{ route('brokerRegister') }}" class="alert-link">Register as broker</a>
                                </div>
                            @endif
                        @else
                            <!-- Show login button for guests -->
                            <a href="{{ route('login') }}" class="btn btn-info btn-lg flex-fill me-md-2">
                                <i class="fas fa-sign-in-alt me-2"></i> Login to Purchase
                            </a>
                        @endauth

                        <a href="/packages" class="btn btn-back btn-lg flex-fill">
                            <i class="fas fa-arrow-left me-2"></i> Back to Packages
                        </a>
                    </div>

                        
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Package Info -->
             <!--   <div class="package-card mb-3">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Package Details</h5>
                        <div class="mb-2">
                            <small class="text-muted">Type</small>
                            <div>{{ ucfirst($package->type ?? 'Premium') }}</div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Duration</small>
                            <div>{{ $package->duration_days }} days</div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Posts</small>
                            <div>{{ $postQuantity > 0 ? $postQuantity : 'Unlimited' }}</div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Ads</small>
                            <div>{{ $adQuantity > 0 ? $adQuantity : 'Unlimited' }}</div>
                        </div>
                        <div>
                            <small class="text-muted">Status</small>
                            <div><span class="badge bg-success">Active</span></div>
                        </div>
                    </div>
                </div> -->

                <!-- Help -->
            <!--    <div class="package-card">
                    <div class="card-body text-center">
                        <i class="fas fa-headset fa-2x text-primary mb-3"></i>
                        <h5>Need Help?</h5>
                        <p class="text-muted small mb-3">Contact our support team for assistance</p>
                        <button class="btn btn-outline-primary w-100">
                            <i class="fas fa-comment-alt me-2"></i> Contact Support
                        </button>
                    </div>
                </div>  -->
            </div>
        </div>
    </div>


    
<!-- Purchase Package Modal (with Payment Receipt) -->
<div class="modal fade" id="purchasePackageModal" tabindex="-1" aria-labelledby="purchasePackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="purchasePackageModalLabel">
                    <i class="fas fa-shopping-cart me-2"></i> Purchase {{ $package->name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('packages.purchase', $package->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                 <!-- ============ ADD THIS ERROR DISPLAY SECTION ============ -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- ======================================================= -->
                

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- User Details -->
                            <h6 class="mb-3"><i class="fas fa-user-circle me-2"></i>Your Details</h6>
                            
                            <div class="mb-3">
                                <label for="purchase_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="purchase_name" name="name" 
                                       value="{{ Auth::user()->name ?? '' }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="purchase_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="purchase_email" name="email" 
                                       value="{{ Auth::user()->email ?? '' }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="purchase_contact" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="purchase_contact" name="contact_number" 
                                       placeholder="Enter your phone number" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Payment Details -->
                            <h6 class="mb-3"><i class="fas fa-credit-card me-2"></i>Payment Details</h6>
                            
                            <!-- Package Summary -->
                            <div class="card mb-3 border-success">
                                <div class="card-body">
                                    <h6 class="card-title">Package Summary</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted">Package</small>
                                            <div class="fw-bold">{{ $package->name }}</div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Duration</small>
                                            <div class="fw-bold">{{ $package->duration_days }} days</div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <small class="text-muted">Total Amount</small>
                                            <div class="fw-bold fs-5 text-success">Rs.{{ number_format($package->price, 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Payment Receipt Upload -->
                            <div class="mb-3">
                                <label for="payment_receipt" class="form-label">
                                    <i class="fas fa-receipt me-1"></i> Payment Receipt
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control" id="payment_receipt" 
                                       name="payment_receipt" accept=".jpg,.jpeg,.png,.pdf" required>
                                <div class="form-text">
                                    Upload proof of payment (Bank slip, screenshot, etc.)
                                    <br>Max file size: 2MB
                                </div>
                            </div>

                            <!-- Payment Code Field -->
                            <div class="mb-3">
                                <label for="payment_code" class="form-label">
                                    <i class="fas fa-key me-1"></i> Payment Code
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="payment_code" 
                                    name="payment_code" placeholder="Enter payment code" required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i> 
                                    Check your email for the payment code 
                                </div>
                            </div> 
                            
                            <!-- Terms -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="purchase_terms" name="terms" required>
                                <label class="form-check-label" for="purchase_terms">
                                    I agree to the terms and conditions
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Confirm Purchase
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Footer (simplified) -->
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if there's an error in session
        @if(session('error') || $errors->any())
            // Open the modal
            var myModal = new bootstrap.Modal(document.getElementById('purchasePackageModal'));
            myModal.show();
        @endif
        
        // Keep form data when error occurs
        @if(old('name'))
            document.getElementById('purchase_name').value = "{{ old('name') }}";
        @endif
        @if(old('email'))
            document.getElementById('purchase_email').value = "{{ old('email') }}";
        @endif
        @if(old('contact_number'))
            document.getElementById('purchase_contact').value = "{{ old('contact_number') }}";
        @endif
        @if(old('payment_code'))
            document.getElementById('payment_code').value = "{{ old('payment_code') }}";
        @endif
    });
</script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const purchaseBtn = document.querySelector('.btn-purchase');
            if(purchaseBtn) {
                purchaseBtn.addEventListener('click', function() {
                    alert('Redirecting to checkout...');
                    // window.location.href = '/checkout/{{ $package->id }}';
                });
            }
        });
    </script>
</body>
</html>