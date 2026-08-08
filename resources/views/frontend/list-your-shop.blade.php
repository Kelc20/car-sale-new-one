<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Your Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/list_your_shop.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { font-weight: 600; display: block; margin-bottom: 5px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #0d6efd; color: white; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0b5ed7; }
        .alert { padding: 15px; border-radius: 5px; margin-top: 20px; }
        .alert-success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .mt-3 { margin-top: 15px; }
        .d-none { display: none; }
        
        /* Price display */
        .price-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .free-price-card {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .price-per-day {
            font-size: 48px;
            font-weight: bold;
        }
        
        .price-per-day small {
            font-size: 18px;
            opacity: 0.9;
        }
        
        /* Duration selector */
        .duration-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .months-selector {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .month-option {
            flex: 1;
            min-width: 100px;
            padding: 15px;
            text-align: center;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            background: white;
        }
        
        .month-option:hover {
            border-color: #0d6efd;
            transform: translateY(-2px);
        }
        
        .month-option.selected {
            background: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }
        
        .month-option .months {
            font-size: 20px;
            font-weight: bold;
            display: block;
        }
        
        .month-option .days {
            font-size: 14px;
            opacity: 0.8;
        }
        
        .total-calculation {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid #dee2e6;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 16px;
        }
        
        .total-row.final {
            border-top: 2px solid #0d6efd;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #0d6efd;
        }
        
        .total-amount {
            font-size: 32px;
            font-weight: bold;
            color: #0d6efd;
        }
        
        .free-total-amount {
            font-size: 32px;
            font-weight: bold;
            color: #28a745;
        }
        
        .section-divider {
            margin: 30px 0 20px;
            border-top: 2px solid #e0e0e0;
            position: relative;
        }
        
        .section-divider span {
            background: white;
            padding: 0 15px;
            position: absolute;
            top: -12px;
            left: 20px;
            font-weight: bold;
            color: #666;
        }
        
        /* Free posting message */
        .free-message {
            background: #d4edda;
            color: #155724;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin: 25px 0;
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
        
        .payment-section {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
        }
        
        .payment-section h4 {
            color: #dc3545;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    <div class="container">
        <div class="card">
            <h1 class="text-center mb-4">List Your Shop</h1>
            
            <!-- Check if price is free -->
            @php
                $isFree = $pricePerDay == 0;
            @endphp
            
            <!-- Price Information from Database -->
            @if($isFree)
                <div class="free-price-card">
                    <div>🎉 SPECIAL OFFER</div>
                    <div class="price-per-day">FREE</div>
                    <div class="mt-2">Complete your shop listing at no cost!</div>
                </div>
            @else
                <div class="price-card">
                    <div>Shop Listing Rate</div>
                    <div class="price-per-day">Rs {{ number_format($pricePerDay, 2) }} <small>per day</small></div>
                    <div class="mt-2">Select duration in months below</div>
                </div>
            @endif

            <form id="shopForm" enctype="multipart/form-data">
                @csrf
                
                <!-- Shop Details Section -->
                <div class="section-divider"><span>Shop Details</span></div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Shop Name *</label>
                            <input type="text" name="shop_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Owner Name *</label>
                            <input type="text" name="owner_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Years in Business *</label>
                            <input type="number" name="years_in_business" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Street Address *</label>
                    <input type="text" name="street_address" class="form-control" required>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>State *</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>ZIP Code *</label>
                            <input type="text" name="zip_code" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Website (Optional)</label>
                    <input type="url" name="website" class="form-control">
                </div>

                <div class="form-group">
                    <label>Business Description *</label>
                    <textarea name="description" rows="4" class="form-control" required></textarea>
                </div>

                @if($isFree)
                    <!-- FREE POSTING MESSAGE -->
                    <div class="free-message">
                        <i class="fas fa-gift"></i>
                        <h3>🎉 Free Shop Listing Available!</h3>
                        <p>Great news! You can list your shop for free. No payment required.</p>
                    </div>

                    <!-- Hidden fields for free posting -->
                    <input type="hidden" name="price_per_day" value="0">
                    <input type="hidden" name="duration_months" value="1">
                    <input type="hidden" name="duration_days" value="30">
                    <input type="hidden" name="amount" value="0">
                    <input type="hidden" name="payment_code" value="FREE">
                @else
                    <!-- PAID POSTING SECTION -->
                    <!-- Duration Selection Section -->
                    <div class="section-divider"><span>Select Duration (Months)</span></div>
                    
                    <div class="duration-container">
                        <div class="months-selector" id="monthsSelector">
                            <div class="month-option selected" onclick="selectMonths(1)">
                                <span class="months">1 Month</span>
                                <span class="days">30 days</span>
                            </div>
                            <div class="month-option" onclick="selectMonths(3)">
                                <span class="months">3 Months</span>
                                <span class="days">90 days</span>
                            </div>
                            <div class="month-option" onclick="selectMonths(6)">
                                <span class="months">6 Months</span>
                                <span class="days">180 days</span>
                            </div>
                            <div class="month-option" onclick="selectMonths(12)">
                                <span class="months">12 Months</span>
                                <span class="days">360 days</span>
                            </div>
                        </div>
                        
                        <div class="total-calculation">
                            <div class="total-row">
                                <span>Price per day:</span>
                                <span>Rs {{ number_format($pricePerDay, 2) }}</span>
                            </div>
                            <div class="total-row">
                                <span>Number of days:</span>
                                <span id="totalDays">30 days</span>
                            </div>
                            <div class="total-row final">
                                <span>Total Amount:</span>
                                <span class="total-amount" id="totalAmount">Rs {{ number_format($pricePerDay * 30, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden fields for paid posting -->
                    <input type="hidden" name="price_per_day" id="pricePerDay" value="{{ $pricePerDay }}">
                    <input type="hidden" name="duration_months" id="durationMonths" value="1">
                    <input type="hidden" name="duration_days" id="durationDays" value="30">
                    <input type="hidden" name="amount" id="paymentAmount" value="{{ $pricePerDay * 30 }}">

                    <!-- Payment Details Section -->
                    <div class="payment-section">
                        <h4><i class="fas fa-credit-card me-2"></i> Payment Details</h4>
                        
                        <div class="form-group">
                            <label>Payment Code *</label>
                            <input type="text" name="payment_code" id="paymentCode" class="form-control" required>
                            <small class="text-muted">Enter the payment code from your email</small>
                        </div>

                        <div class="form-group">
                            <label>Payment Slip *</label>
                            <input type="file" name="payment_slip" id="paymentSlip" class="form-control" accept="image/*,.pdf" required>
                            <small class="text-muted">Upload bank slip or payment receipt (JPG, PNG, PDF, Max: 2MB)</small>
                        </div>

                        <div class="form-group">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Make payment to: ABC Bank - Account: 1234567890
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Submit Button -->
                @if($isFree)
                    <button type="submit" id="submitBtn" class="free-post-btn">
                        <i class="fas fa-check-circle me-2"></i> Submit Free Shop Listing
                    </button>
                @else
                    <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-3">
                        Submit Application & Payment
                    </button>
                @endif
            </form>

            <div id="successMessage" class="alert alert-success mt-4 d-none">
                <h5>Success!</h5>
                <p>Your shop application has been submitted successfully.</p>
                <p>Reference ID: <strong id="referenceId"></strong></p>
                <p>Payment ID: <strong id="paymentId"></strong></p>
            </div>
        </div>
    </div>

    <script>
    @if(!$isFree)
    const PRICE_PER_DAY = {{ $pricePerDay }};
    const DAYS_PER_MONTH = 30;
    
    // Select months
    window.selectMonths = function(months) {
        // Update active class
        document.querySelectorAll('.month-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
        
        // Calculate
        const days = months * DAYS_PER_MONTH;
        const total = days * PRICE_PER_DAY;
        
        // Update display
        document.getElementById('totalDays').innerText = days + ' days';
        document.getElementById('totalAmount').innerText = 'Rs ' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        
        // Update hidden fields
        document.getElementById('durationMonths').value = months;
        document.getElementById('durationDays').value = days;
        document.getElementById('paymentAmount').value = total.toFixed(2);
    };
    @endif

    // Form submission
    document.getElementById('shopForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        @if(!$isFree)
        // Validate payment code for paid posting
        const paymentCode = document.getElementById('paymentCode').value;
        if (!paymentCode) {
            alert('Please enter payment code');
            return;
        }
        
        // Validate payment slip for paid posting
        const paymentSlip = document.getElementById('paymentSlip');
        if (!paymentSlip.files || paymentSlip.files.length === 0) {
            alert('Please upload payment slip');
            return;
        }
        @endif
        
        const formData = new FormData(this);
        const btn = document.getElementById('submitBtn');
        const originalText = btn.innerText;
        
        btn.innerText = 'Submitting...';
        btn.disabled = true;
        
        fetch('/shop/store-with-payment', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { 
                    throw new Error(err.message || 'Server error'); 
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Hide form, show success message
                document.getElementById('shopForm').style.display = 'none';
                document.getElementById('successMessage').classList.remove('d-none');
                document.getElementById('referenceId').innerText = 'SHOP-' + data.shop_id;
                document.getElementById('paymentId').innerText = data.payment_id ? 'PAY-' + data.payment_id : 'FREE';
            } else {
                alert(data.message || 'Error submitting form');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
            console.error('Error:', error);
        })
        .finally(() => {
            btn.innerText = originalText;
            btn.disabled = false;
        });
    });

    @if(!$isFree)
    // Initialize with 1 month
    selectMonths(1);
    @endif
    </script>
</body>
</html>