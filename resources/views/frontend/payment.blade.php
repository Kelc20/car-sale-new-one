<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment - Car Listing</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/post_ad.css') }}" />

    <style>
        .payment-container {
            max-width: 900px;
            margin: 50px auto;
        }
        .payment-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .payment-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .payment-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .payment-body {
            padding: 40px;
        }
        .car-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-control, .form-select {
            height: 50px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 10px 20px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .payment-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .payment-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .payment-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .free-post-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
            margin-top: 20px;
        }
        .free-post-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
            color: white;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 20px;
            position: relative;
        }
        .step.active {
            background: #667eea;
            color: white;
        }
        .step.completed {
            background: #28a745;
            color: white;
        }
        .step::before {
            content: '';
            position: absolute;
            width: 60px;
            height: 2px;
            background: #e9ecef;
            left: -60px;
            top: 19px;
        }
        .step:first-child::before {
            display: none;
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
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
        }
        .price-card.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }
        .price-amount {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }
        .price-per-day {
            color: #6c757d;
            font-size: 14px;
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
        .free-badge {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 24px;
            font-weight: bold;
            display: inline-block;
            margin: 20px 0;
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
        .free-message {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin: 20px 0;
            border-left: 5px solid #28a745;
        }
        .free-message i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #28a745;
        }
        .free-message h3 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .free-message p {
            font-size: 16px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <div class="container payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <h1><i class="fas fa-credit-card me-2"></i> Complete Your Posting</h1>
                <p class="mb-0">You're one step away from posting your ad</p>
            </div>

            <div class="payment-body">
                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step completed">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="step active">
                        2
                    </div>
                    <div class="step">
                        3
                    </div>
                </div>

                <!-- Error Messages -->
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Car Summary -->
                <div class="car-summary">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2">{{ $adData['make'] ?? '' }} {{ $adData['model'] ?? '' }} {{ $adData['year'] ?? '' }}</h5>
                            <p class="text-muted mb-0">
                                <i class="fas fa-tag me-2"></i> {{ ucfirst($adData['type'] ?? '') }} - 
                                <i class="fas fa-tachometer-alt ms-3 me-2"></i> {{ $adData['mileage'] ?? '' }} km -
                                <i class="fas fa-calendar ms-3 me-2"></i> {{ $adData['year'] ?? '' }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            @php
                                $firstPrice = $prices->first();
                                $isFree = $firstPrice && $firstPrice->price == 0;
                            @endphp
                            
                            @if($isFree)
                                <span class="badge bg-success p-3">
                                    <i class="fas fa-gift me-1"></i> FREE POSTING
                                </span>
                            @else
                                <span class="badge bg-warning text-dark p-3">
                                    <i class="fas fa-clock me-1"></i> Pending Payment
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Check if price is 0 (Free Posting) -->
                @php
                    $firstPrice = $prices->first();
                    $isFree = $firstPrice && $firstPrice->price == 0;
                @endphp

                @if($isFree)
                    <!-- FREE POSTING MESSAGE -->
                    <div class="free-message">
                        <i class="fas fa-gift"></i>
                        <h3>🎉 Free Posting Available!</h3>
                        <p>Great news! You can post your advertisement for free. No payment required.</p>
                        <div class="free-badge">
                            <i class="fas fa-check-circle me-2"></i> COMPLETELY FREE
                        </div>
                    </div>

                    <!-- Free Posting Form -->
                    <form action="{{ route('front.payment.process') }}" method="POST" id="freePostForm">
                        @csrf
                        
                        <!-- Store all ad data in hidden fields -->
                        @foreach($adData as $key => $value)
                            @if(!in_array($key, ['_token', 'images', 'temp_images']))
                                @if(is_array($value))
                                    @foreach($value as $arrayKey => $arrayValue)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $arrayValue }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endif
                        @endforeach
                        
                        <!-- Set price_id to the free plan -->
                        <input type="hidden" name="price_id" value="{{ $firstPrice->id }}">
                        <input type="hidden" name="duration_days" value="30">
                        <input type="hidden" name="amount" value="0">
                        
                        <!-- Personal Information (still needed) -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="name" 
                                            value="{{ auth()->user()->name ?? old('name') }}" 
                                            placeholder="Enter your full name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Contact Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="contact_no" 
                                            value="{{ auth()->user()->phone ?? old('contact_no') }}" 
                                            placeholder="Enter phone number" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" name="email" 
                                            value="{{ auth()->user()->email ?? old('email') }}" 
                                            placeholder="Enter email address" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control" name="address" 
                                            value="{{ auth()->user()->address ?? old('address') }}" 
                                            placeholder="Enter your address" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I confirm that the information provided is correct and I agree to the 
                                <a href="#" target="_blank">Terms & Conditions</a>.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="free-post-btn" id="freeSubmitBtn">
                            <i class="fas fa-check-circle me-2"></i> Post My Ad for Free
                        </button>
                    </form>

                @else
                    <!-- PAID POSTING SECTION - Original payment form -->
                    <!-- Payment Form -->
                    <form action="{{ route('front.payment.process') }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                        @csrf
                        
                        <!-- Store all ad data in hidden fields -->
                        @foreach($adData as $key => $value)
                            @if(!in_array($key, ['_token', 'images', 'temp_images']))
                                @if(is_array($value))
                                    @foreach($value as $arrayKey => $arrayValue)
                                        <input type="hidden" name="{{ $key }}[]" value="{{ $arrayValue }}">
                                    @endforeach
                                @else
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endif
                        @endforeach
                        
                        <!-- Price Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5">1. Select Price Plan <span class="text-danger">*</span></label>
                            
                            @foreach($prices as $price)
                            <div class="price-card" onclick="selectPrice({{ $price->id }}, {{ $price->price }})">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h5 class="mb-1">{{ $price->name }}</h5>
                                        @if($price->description)
                                            <p class="text-muted mb-0 small">{{ $price->description }}</p>
                                        @endif
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <span class="price-amount">${{ number_format($price->price, 2) }}</span>
                                        <span class="price-per-day d-block">per day</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                            <!-- Hidden field for selected price -->
                            <input type="hidden" name="price_id" id="selected_price_id" required>
                        </div>

                        <!-- Duration Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-bold fs-5">2. Select Duration (Days) <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="range" class="form-range" id="duration_slider" min="1" max="90" value="7" step="1" onchange="updateDuration(this.value)">
                                    <div class="d-flex justify-content-between">
                                        <span>1 day</span>
                                        <span>30 days</span>
                                        <span>60 days</span>
                                        <span>90 days</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="duration_days" id="duration_days" 
                                               value="7" min="1" max="90" required onchange="updateDurationFromInput(this.value)">
                                        <span class="input-group-text">days</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Amount Display -->
                        <div class="total-display">
                            <p class="mb-1">Total Amount</p>
                            <h3 id="total_amount">$0.00</h3>
                            <input type="hidden" name="amount" id="hidden_amount" value="0">
                        </div>

                        <!-- Personal Information -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Full Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="name" 
                                            value="{{ auth()->user()->name ?? old('name') }}" 
                                            placeholder="Enter your full name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Contact Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="contact_no" 
                                            value="{{ auth()->user()->phone ?? old('contact_no') }}" 
                                            placeholder="Enter phone number" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Email Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" name="email" 
                                            value="{{ auth()->user()->email ?? old('email') }}" 
                                            placeholder="Enter email address" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Address *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control" name="address" 
                                            value="{{ auth()->user()->address ?? old('address') }}" 
                                            placeholder="Enter your address" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Code with Validation -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Payment Code</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                                        <input type="text" class="form-control" name="payment_code_used" 
                                            id="payment_code" placeholder="Enter your payment code" 
                                            onkeyup="validatePaymentCode()">
                                    </div>
                                    <div id="codeValidationMessage" class="code-validation"></div>
                                    <input type="hidden" id="user_payment_code" value="{{ auth()->user()->payment_code ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold">Description (Optional)</label>
                                    <textarea class="form-control" name="description" rows="1" 
                                        placeholder="Additional notes"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Slip Upload -->
                        <div class="form-group">
                            <label class="form-label fw-bold">Upload Payment Slip / Proof</label>
                            <div class="border rounded-3 p-4 bg-light text-center">
                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                <p class="mb-2 fw-bold">Drag & drop or click to upload</p>
                                <p class="text-muted small mb-3">JPG, PNG or PDF (Max 2MB)</p>
                                <input type="file" class="form-control" name="payment_slip" 
                                    accept="image/*,.pdf" id="paymentSlip" style="display: none;">
                                <button type="button" class="btn btn-primary" onclick="$('#paymentSlip').click()">
                                    <i class="fas fa-upload me-2"></i> Choose File
                                </button>
                                <span id="fileNameDisplay" class="ms-3 text-muted"></span>
                            </div>
                        </div>

                        <!-- Terms Checkbox -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I confirm that the payment information provided is correct and I agree to the 
                                <a href="#" target="_blank">Terms & Conditions</a> and 
                                <a href="#" target="_blank">Payment Policy</a>.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="payment-btn" id="submitBtn">
                            <i class="fas fa-lock"></i> Pay <span id="payAmount">$0.00</span> & Complete Posting
                        </button>
                    </form>
                @endif

                <div class="secure-badge text-center mt-3">
                    <i class="fas fa-shield-alt"></i> 
                    <span>Secure Payment • SSL Encrypted • 256-bit Protected</span>
                    <i class="fas fa-shield-alt ms-3"></i>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('post-ad.create') }}" class="text-muted">
                        <i class="fas fa-arrow-left me-1"></i> Go back and edit ad
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment Methods (only show if not free) -->
        @if(!$isFree)
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <p class="text-muted mb-3">Accepted Payment Methods</p>
                        <div class="d-flex justify-content-center gap-4">
                            <span class="badge bg-light p-3"><i class="fab fa-cc-visa fa-2x text-primary"></i></span>
                            <span class="badge bg-light p-3"><i class="fab fa-cc-mastercard fa-2x text-danger"></i></span>
                            <span class="badge bg-light p-3"><i class="fab fa-cc-amex fa-2x text-info"></i></span>
                            <span class="badge bg-light p-3"><i class="fab fa-cc-paypal fa-2x text-dark"></i></span>
                            <span class="badge bg-light p-3"><i class="fas fa-university fa-2x text-success"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(!$isFree)
    <script>
        // Global variables
        var selectedPricePerDay = 0;
        var selectedPriceId = null;
        var isCodeValid = true; // Default to true since code is optional
        
        // Function to validate payment code
        function validatePaymentCode() {
            var enteredCode = document.getElementById('payment_code').value;
            var userCode = document.getElementById('user_payment_code').value;
            var messageDiv = document.getElementById('codeValidationMessage');
            
            // If code is empty, it's optional - valid
            if (!enteredCode || enteredCode.trim() === '') {
                messageDiv.innerHTML = '';
                messageDiv.className = 'code-validation';
                isCodeValid = true;
                return;
            }
            
            // Check if code matches
            if (enteredCode === userCode) {
                messageDiv.innerHTML = '<i class="fas fa-check-circle"></i> ✓ Payment code is valid';
                messageDiv.className = 'code-validation code-valid';
                isCodeValid = true;
            } else {
                messageDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ✗ Invalid payment code';
                messageDiv.className = 'code-validation code-invalid';
                isCodeValid = false;
            }
        }
        
        // Function to select price
        function selectPrice(priceId, pricePerDay) {
            // Remove selected class from all price cards
            document.querySelectorAll('.price-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            event.currentTarget.classList.add('selected');
            
            // Set global variables (ensure numeric)
            selectedPricePerDay = parseFloat(pricePerDay) || 0;
            selectedPriceId = parseInt(priceId) || null;
            
            // Set hidden field
            document.getElementById('selected_price_id').value = selectedPriceId;
            
            // Update total
            calculateTotal();
        }
        
        // Function to update duration from slider
        function updateDuration(days) {
            var daysInt = parseInt(days) || 1;
            document.getElementById('duration_days').value = daysInt;
            calculateTotal();
        }
        
        // Function to update duration from input
        function updateDurationFromInput(days) {
            var slider = document.getElementById('duration_slider');
            var input = document.getElementById('duration_days');
            
            // Validate min/max (ensure integer)
            var daysInt = parseInt(days) || 1;
            if (daysInt < 1) daysInt = 1;
            if (daysInt > 90) daysInt = 90;
            
            input.value = daysInt;
            slider.value = daysInt;
            calculateTotal();
        }
        
        // Function to calculate total
        function calculateTotal() {
            var days = parseInt(document.getElementById('duration_days').value) || 1;
            var total = (parseFloat(selectedPricePerDay) || 0) * days;
            
            // Update displays with 2 decimal places
            document.getElementById('total_amount').textContent = '$' + total.toFixed(2);
            document.getElementById('hidden_amount').value = total.toFixed(2);
            document.getElementById('payAmount').textContent = '$' + total.toFixed(2);
        }
        
        // File upload handler
        $(document).ready(function() {
            $('#paymentSlip').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $('#fileNameDisplay').text(fileName);
                }
            });

            // Prevent double submission with validation
            $('#paymentForm').on('submit', function(e) {
                // Validate price selected
                if (!selectedPriceId) {
                    e.preventDefault();
                    alert('Please select a price plan');
                    return false;
                }
                
                // Validate days (ensure integer)
                var days = parseInt(document.getElementById('duration_days').value) || 0;
                if (days < 1 || days > 90) {
                    e.preventDefault();
                    alert('Please select valid duration (1-90 days)');
                    return false;
                }
                
                // Validate payment code if entered
                var enteredCode = document.getElementById('payment_code').value;
                if (enteredCode && enteredCode.trim() !== '') {
                    if (!isCodeValid) {
                        e.preventDefault();
                        alert('Please enter a valid payment code or leave it empty');
                        return false;
                    }
                }
                
                $('#submitBtn').prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Processing Payment...');
            });
            
            // Initialize with default values
            calculateTotal();
            
            // Initial validation
            validatePaymentCode();
        });
    </script>
    @else
    <script>
        $(document).ready(function() {
            // Handle free post form submission
            $('#freePostForm').on('submit', function(e) {
                $('#freeSubmitBtn').prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            });
        });
    </script>
    @endif
</body>
</html>