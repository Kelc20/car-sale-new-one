<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advertise With Us - Car Listing</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/advertise_with_us_page.css') }}">
    <style>
        /* Your existing styles */
        .alert {
            border-radius: 8px;
            border-left: 4px solid;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .alert-success {
            border-left-color: #28a745;
            background-color: #d4edda;
            color: #155724;
        }
        .alert-danger {
            border-left-color: #dc3545;
            background-color: #f8d7da;
            color: #721c24;
        }
        #formLoadingSpinner {
            text-align: center;
            margin: 20px 0;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .payment-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 20px 0;
            border: 2px dashed #dee2e6;
        }
        .payment-section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #495057;
        }
        .price-card {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .price-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.1);
        }
        .price-card.selected {
            border-color: #667eea;
            background: rgba(102,126,234,0.05);
        }
        .price-amount {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        .price-per-day {
            font-size: 14px;
            color: #6c757d;
        }
        .total-display {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .total-display h3 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 0;
        }
        .code-validation {
            font-size: 14px;
            margin-top: 5px;
        }
        .code-valid {
            color: #28a745;
        }
        .code-invalid {
            color: #dc3545;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }
        .character-counter {
            font-size: 12px;
            color: #999;
            text-align: right;
            margin-top: 5px;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        .modal-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        .modal-body {
            padding: 30px;
        }
        .modal-footer {
            border-top: none;
            padding: 20px;
        }
        .alert-warning {
    border-left-color: #ffc107;
    background-color: #fff3cd;
    color: #856404;
    }
    .alert-info {
        border-left-color: #17a2b8;
        background-color: #d1ecf1;
        color: #0c5460;
    }
    </style>
</head>
<body>
    
@include('frontend.partials.header')

    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Advertise Request</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Alert Container -->
    <div class="container mt-3">
        <div id="alertContainer"></div>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Package Alert Container -->
<div class="container">
    <div id="packageAlertContainer"></div>
</div>

    <!-- Main Content -->
    <section class="main-content">
        <div class="container">
            <div class="advertise-container">
                <h1 class="advertise-title">Advertise With Us</h1>
                <p class="advertise-subtitle">Reach thousands of potential customers</p>
                
                <!-- Loading Spinner -->
                <div id="formLoadingSpinner" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Processing your request...</p>
                </div>
                
                <form id="advertiseForm" method="POST" action="{{ route('advertise.submit') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- ADD THIS HIDDEN FIELD -->
                    <input type="hidden" name="duration_days" id="main_duration_days" value="7">
                    
                    <!-- Company Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="company_name" value="{{ old('company_name') }}" placeholder="Your Company Name" required>
                                <div class="error-message" id="company_name_error"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Contact Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="contact@gmail.com" required>
                                <div class="error-message" id="email_error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Contact Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="+94 70 123 4567" required>
                                <div class="error-message" id="phone_error"></div>
                            </div>
                        </div>
                        <!-- Address Field - Add this after the phone field -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="address" value="{{ old('address', auth()->user()->address ?? '') }}" placeholder="Your Address" required>
                                <div class="error-message" id="address_error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Advertisement Type -->
                    <div class="form-group">
                        <label class="form-label">Advertisement Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="ad_type" required>
                            <option value="">Select Advertisement Type</option>
                            <option value="banner-top">Top Banner</option>
                            <option value="sidebar">Side Banner</option>
                            <option value="banner-bottom">Bottom Banner</option>
                            <option value="sponsored-listing">Sponsored Listing</option>
                            <option value="newsletter">Newsletter Advertisement</option>
                            <option value="social-media">Social Media Package</option>
                            <option value="video">Video Advertisement</option>
                        </select>
                        <div class="error-message" id="ad_type_error"></div>
                    </div>
                    
                    <!-- Target Audience -->
                    <div class="form-group">
                        <label class="form-label">Target Audience</label>
                        <select class="form-select" name="target_audience">
                            <option value="">All Users (Default)</option>
                            <option value="buyers">Car Buyers</option>
                            <option value="sellers">Car Sellers</option>
                            <option value="brokers">Brokers</option>
                            <option value="dealers">Dealers</option>
                        </select>
                    </div>
                    
                    <!-- Advertisement Image -->
<div class="form-group">
    <label class="form-label">Advertisement Image <span class="text-danger">*</span></label>
    <div class="border rounded-3 p-4 bg-light text-center">
        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
        <p class="mb-2 fw-bold">Click to upload advertisement image</p>
        <p class="text-muted small mb-3">JPG, PNG or GIF (Max 2MB)</p>
        <input type="file" class="form-control" name="ad_image" id="ad_image" accept="image/*" required style="display: none;">
        <button type="button" class="btn btn-primary" onclick="$('#ad_image').click()">
            <i class="fas fa-upload me-2"></i> Choose Image
        </button>
        <span id="adImageFileName" class="ms-3 text-muted"></span>
    </div>
    <div class="error-message" id="ad_image_error"></div>
</div>
                    
                    <!-- Additional Notes -->
                    <div class="form-group">
                        <label class="form-label">Additional Notes</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Any additional information..." maxlength="500">{{ old('notes') }}</textarea>
                        <div class="character-counter" id="notes_counter">500 characters remaining</div>
                    </div>
                    
                    <!-- Terms Checkbox -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                        <label class="form-check-label" for="terms">
                            I confirm that the information provided is correct and I agree to the 
                            <a href="#" target="_blank">Terms & Conditions</a>.
                        </label>
                        <div class="error-message" id="terms_error"></div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-paper-plane me-2"></i>Submit Advertisement Request
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- PAYMENT MODAL -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">
                        <i class="fas fa-credit-card me-2"></i>Complete Payment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <!-- Price Selection Section -->
                    <div class="payment-section">
                        <div class="payment-section-title">
                            <i class="fas fa-tag me-2"></i>1. Select Price Plan (Per Day)
                        </div>
                        
                        <div id="priceList">
                            @if(isset($singleAdPrices) && $singleAdPrices->isNotEmpty())
                                @foreach($singleAdPrices as $price)
                                <div class="price-card" data-price-id="{{ $price->id }}" data-price="{{ $price->price }}">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 class="mb-1">{{ $price->name }}</h5>
                                            @if($price->description)
                                                <p class="text-muted mb-0 small">{{ $price->description }}</p>
                                            @endif
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <span class="price-amount">Rs.{{ number_format($price->price, 2) }}</span>
                                            <span class="price-per-day d-block">per day</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No price plans available. Please contact admin.</p>
                            @endif
                        </div>
                        
                        <input type="hidden" id="modal_price_id">
                        <div class="error-message" id="modal_price_error"></div>
                    </div>
                    
                    <!-- Duration Selection Section -->
                    <div class="payment-section">
                        <div class="payment-section-title">
                            <i class="fas fa-calendar-alt me-2"></i>2. Select Duration (Days)
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <input type="range" class="form-range" id="duration_slider" min="1" max="90" value="7" step="1">
                                    <div class="d-flex justify-content-between">
                                        <span>1 day</span>
                                        <span>30 days</span>
                                        <span>60 days</span>
                                        <span>90 days</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="duration_days" value="7" min="1" max="90" required>
                                        <span class="input-group-text">days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Amount Display -->
                    <div class="total-display">
                        <p class="mb-1">Total Amount (Price per day × Duration)</p>
                        <h3 id="modal_total_amount">Rs.0.00</h3>
                        <input type="hidden" id="hidden_amount" value="0">
                    </div>
                    
                    <!-- Payment Code Section -->
                    <div class="payment-section">
                        <div class="payment-section-title">
                            <i class="fas fa-credit-card me-2"></i>3. Payment Information
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Payment Code (Optional)</label>
                                    <input type="text" class="form-control" id="modal_payment_code" placeholder="Enter your payment code if you have one">
                                    <div id="modalCodeValidationMessage" class="code-validation"></div>
                                    <input type="hidden" id="modal_user_payment_code" value="{{ auth()->user()->payment_code ?? '' }}">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Slip Upload -->
                        <div class="form-group">
                            <label class="form-label">Upload Payment Slip (Bank Slip / Screenshot)</label>
                            <div class="border rounded-3 p-4 bg-light text-center">
                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                <p class="mb-2 fw-bold">Click to upload payment slip</p>
                                <p class="text-muted small mb-3">JPG, PNG or PDF (Max 2MB)</p>
                                <input type="file" class="form-control" id="modal_payment_slip" accept="image/*,.pdf" style="display: none;">
                                <button type="button" class="btn btn-primary" onclick="$('#modal_payment_slip').click()">
                                    <i class="fas fa-upload me-2"></i> Choose File
                                </button>
                                <span id="modalFileNameDisplay" class="ms-3 text-muted"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="processPaymentBtn">
                        <i class="fas fa-lock me-2"></i>Submit Request
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Advertise Section -->
    <section class="why-advertise-section">
        <div class="container">
            <h2 class="why-advertise-title">Why Advertise With Us?</h2>
            <div class="benefits-row">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="benefit-number">50,000+ monthly active users</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="benefit-number">Targeted automotive audience</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-ad"></i>
                    </div>
                    <div class="benefit-number">Multiple ad placement options</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="benefit-number">Detailed analytics and reporting</div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="benefit-number">Flexible pricing and packages</div>
                </div>
            </div>
        </div>
    </section>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    let selectedPriceId = null;
    let selectedPricePerDay = 0;
    let hasPackage = false;

    /* ===============================
CHECK USER PACKAGE - WITH MESSAGES
=============================== */
$.ajax({
    url: '{{ route("advertise.check-package") }}',
    type: 'POST',
    data: { 
        _token: '{{ csrf_token() }}' 
    },
    success: function(response) {
    console.log('Package response:', response);
    
    if (response.success && response.has_package) {
        // User HAS package with ads available
        hasPackage = true;
        $('#packageAlertContainer').html(`
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <strong>You have an active package!</strong> You can submit without payment.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    } else {
        // ALL OTHER CASES:
        // - package with no ads
        // - package limit over
        // - no package at all
        hasPackage = false;
        $('#packageAlertContainer').html(`
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Need to payment.</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }
},
    error: function(xhr) {
        console.log('Package check error:', xhr);
        hasPackage = false;
        $('#packageAlertContainer').html(`
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Error checking package.</strong> Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }
});
    /* ===============================
       SHOW IMAGE NAME
    =============================== */
    $('#ad_image').on('change', function() {
        let fileName = this.files[0]?.name;
        $('#adImageFileName').text(fileName || '');
        $('#ad_image_error').text('');
    });

    /* ===============================
       SHOW PAYMENT SLIP NAME
    =============================== */
    $('#modal_payment_slip').on('change', function() {
        let fileName = this.files[0]?.name;
        $('#modalFileNameDisplay').text(fileName || '');
    });

    /* ===============================
       VALIDATE PAYMENT CODE IN REAL TIME
    =============================== */
    $('#modal_payment_code').on('keyup', function() {
        let enteredCode = $(this).val().trim();
        let userCode = $('#modal_user_payment_code').val();
        let messageDiv = $('#modalCodeValidationMessage');
        
        if (enteredCode === '') {
            messageDiv.html('').removeClass('code-valid code-invalid');
            return;
        }
        
        if (enteredCode === userCode) {
            messageDiv.html('<i class="fas fa-check-circle"></i> ✓ Valid payment code')
                     .removeClass('code-invalid')
                     .addClass('code-valid');
        } else {
            messageDiv.html('<i class="fas fa-exclamation-circle"></i> ✗ Invalid payment code')
                     .removeClass('code-valid')
                     .addClass('code-invalid');
        }
    });

    /* ===============================
       OPEN MODAL ON FORM SUBMIT
    =============================== */
    $('#advertiseForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate form first
        let isValid = true;
        
        // Clear all previous errors
        $('.error-message').text('');
        $('.form-control, .form-select').removeClass('error');
        
        if ($('input[name="company_name"]').val().trim() === '') {
            $('#company_name_error').text('Company name is required');
            $('input[name="company_name"]').addClass('error');
            isValid = false;
        }
        
        if ($('input[name="email"]').val().trim() === '') {
            $('#email_error').text('Email is required');
            $('input[name="email"]').addClass('error');
            isValid = false;
        }
        
        if ($('input[name="phone"]').val().trim() === '') {
            $('#phone_error').text('Phone is required');
            $('input[name="phone"]').addClass('error');
            isValid = false;
        }

        if ($('input[name="address"]').val().trim() === '') {
            $('#address_error').text('Address is required');
            $('input[name="address"]').addClass('error');
            isValid = false;
        } else {
            $('#address_error').text('');
        }
        
        if ($('select[name="ad_type"]').val() === '') {
            $('#ad_type_error').text('Advertisement type is required');
            $('select[name="ad_type"]').addClass('error');
            isValid = false;
        }
        
        if ($('#ad_image')[0].files.length === 0) {
            $('#ad_image_error').text('Advertisement image is required');
            isValid = false;
        }
        
        if (!$('#terms').is(':checked')) {
            $('#terms_error').text('You must agree to terms');
            isValid = false;
        }
        
        if (!isValid) {
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.error').first().offset().top - 100
            }, 500);
            return false;
        }
        
        // Check if user has package
        console.log('Has package:', hasPackage); // Debug log
        
        if (hasPackage) {
            // User HAS package - submit directly without showing modal
            $('#formLoadingSpinner').show();
            $('#submitBtn').prop('disabled', true);
            
            // Submit form directly
            let formData = new FormData(this);
            
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#formLoadingSpinner').hide();
                    $('#submitBtn').prop('disabled', false);
                    
                    if (response.success) {
                        $('#alertContainer').html(`
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                ${response.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `);
                        
                        // Reset form
                        $('#advertiseForm')[0].reset();
                        $('#adImageFileName').text('');
                        
                        setTimeout(function() {
                            window.location.href = response.redirect || '{{ route("home") }}';
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    $('#formLoadingSpinner').hide();
                    $('#submitBtn').prop('disabled', false);
                    
                    let errorMsg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    
                    $('#alertContainer').html(`
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            ${errorMsg}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);
                }
            });
        } else {
            // User NO package - Show payment modal
            $('#paymentModal').modal('show');
        }
    });

    /* ===============================
       PRICE SELECT
    =============================== */
    $('.price-card').on('click', function() {
        $('.price-card').removeClass('selected');
        $(this).addClass('selected');
        
        selectedPriceId = $(this).data('price-id');
        selectedPricePerDay = $(this).data('price');
        
        $('#modal_price_id').val(selectedPriceId);
        $('#modal_price_error').html('');
        
        calculateTotal();
    });

    /* ===============================
       DURATION CHANGE
    =============================== */
    $('#duration_slider, #duration_days').on('input', function() {
        let days = $('#duration_slider').val();
        $('#duration_days').val(days);
        $('#main_duration_days').val(days);
        calculateTotal();
    });

    function calculateTotal() {
        let days = $('#duration_days').val();
        if (selectedPricePerDay > 0) {
            let total = selectedPricePerDay * days;
            $('#modal_total_amount').text('Rs.' + total.toFixed(2));
            $('#hidden_amount').val(total);
        }
    }

    /* ===============================
       SUBMIT BUTTON CLICK (FROM MODAL)
    =============================== */
    $('#processPaymentBtn').on('click', function() {
        
        // Validate payment requirements
        if (!selectedPriceId) {
            $('#modal_price_error').html('Please select a price plan');
            return;
        }
        
        // Check payment code if entered
        let enteredCode = $('#modal_payment_code').val().trim();
        let userCode = $('#modal_user_payment_code').val();
        
        if (enteredCode !== '' && enteredCode !== userCode) {
            alert('Invalid payment code. Please enter a valid code or leave it empty.');
            return;
        }
        
        // Add price_id to form
        if ($('#advertiseForm input[name="price_id"]').length === 0) {
            $('<input>').attr({
                type: 'hidden',
                name: 'price_id',
                value: selectedPriceId
            }).appendTo('#advertiseForm');
        } else {
            $('#advertiseForm input[name="price_id"]').val(selectedPriceId);
        }
        
        // Add payment code if entered
        if (enteredCode) {
            if ($('#advertiseForm input[name="payment_code"]').length === 0) {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'payment_code',
                    value: enteredCode
                }).appendTo('#advertiseForm');
            }
        }
        
        // Get payment slip
        let paymentSlip = $('#modal_payment_slip')[0].files[0];
        
        // Hide modal
        $('#paymentModal').modal('hide');
        
        // Show loading spinner
        $('#formLoadingSpinner').show();
        $('#submitBtn').prop('disabled', true);
        
        // Create FormData
        let formData = new FormData($('#advertiseForm')[0]);
        
        if (paymentSlip) {
            formData.append('payment_slip', paymentSlip);
        }
        
        // Submit via AJAX
        $.ajax({
            url: $('#advertiseForm').attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#formLoadingSpinner').hide();
                $('#submitBtn').prop('disabled', false);
                
                if (response.success) {
                    $('#alertContainer').html(`
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);
                    
                    // Reset form
                    $('#advertiseForm')[0].reset();
                    $('#adImageFileName').text('');
                    $('#modalFileNameDisplay').text('');
                    
                    setTimeout(function() {
                        window.location.href = response.redirect || '{{ route("home") }}';
                    }, 2000);
                }
            },
            error: function(xhr) {
                $('#formLoadingSpinner').hide();
                $('#submitBtn').prop('disabled', false);
                
                let errorMsg = 'Something went wrong. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                
                $('#alertContainer').html(`
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        ${errorMsg}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `);
            }
        });
    });

    /* ===============================
       CLEAR ERRORS ON INPUT
    =============================== */
    $('input, select, textarea').on('input change', function() {
        $(this).removeClass('error');
        let name = $(this).attr('name');
        if (name) {
            $('#' + name + '_error').text('');
        }
    });
    
    $('#terms').on('change', function() {
        $('#terms_error').text('');
    });

    /* ===============================
       REMOVE MODAL BACKDROP WHEN HIDDEN
    =============================== */
    $('#paymentModal').on('hidden.bs.modal', function () {
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });

});
</script>
</body>
</html>