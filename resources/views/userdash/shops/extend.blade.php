<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extend Shop Duration - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <style>
        .extend-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .extend-header {
            background: linear-gradient(45deg, #ff6b00, #ff8c3e);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(255, 107, 0, 0.3);
        }
        
        .extend-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .extend-card-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .extend-card-header h4 {
            margin: 0;
            color: #333;
            font-weight: 600;
        }
        
        .extend-card-body {
            padding: 30px;
        }
        
        .shop-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #ff6b00;
        }
        
        .plan-card {
            background: linear-gradient(135deg, #ff6b00 0%, #ff8c3e 100%);
            color: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(255, 107, 0, 0.3);
        }
        
        .plan-price {
            font-size: 48px;
            font-weight: bold;
            margin: 15px 0;
        }
        
        .plan-price small {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .duration-selector {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 30px;
            margin: 30px 0;
        }
        
        .total-display {
            background: linear-gradient(45deg, #ff6b00, #ff8c3e);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
        }
        
        .total-display h2 {
            font-size: 42px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .total-display .price-breakdown {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .total-display .new-expiry {
            font-size: 20px;
            margin-top: 10px;
        }
        
        .info-box {
            background: #fff3e0;
            border-left: 5px solid #ff6b00;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .info-box i {
            color: #ff6b00;
            margin-right: 10px;
        }
        
        .file-upload-area {
            border: 2px dashed #ff6b00;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-area:hover {
            background: #fff3e0;
            border-color: #ff8c3e;
        }
        
        .file-upload-area i {
            font-size: 48px;
            color: #ff6b00;
            margin-bottom: 15px;
        }
        
        .btn-extend {
            background: linear-gradient(45deg, #ff6b00, #ff8c3e);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-extend:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 107, 0, 0.4);
            color: white;
        }
        
        .btn-extend:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .code-valid {
            color: #198754;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .code-invalid {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .badge-expiring {
            background: #ffc107;
            color: #000;
        }
        
        .badge-expired {
            background: #dc3545;
            color: #fff;
        }
        
        .day-indicator {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            color: #6c757d;
        }
        
        .shop-status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-expired {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    @include('userdash.partials.sidebar')
    
    <div class="content-area">
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-success text-white">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <small>Just now</small>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    <span id="toastMessage"></span>
                </div>
            </div>
        </div>
        
        <div class="extend-container">
            <!-- Header -->
            <div class="extend-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="bi bi-calendar-plus me-2"></i> Extend Shop Duration</h2>
                        <p class="mb-0">Choose how many days you want to extend your shop listing</p>
                    </div>
                    <a href="{{ route('user.shops.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-left me-2"></i> Back to Shops
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="extend-card">
                <div class="extend-card-header">
                    <h4><i class="bi bi-info-circle me-2"></i> Shop Details</h4>
                </div>
                <div class="extend-card-body">
                    <!-- Shop Summary -->
                    <div class="shop-summary">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="mb-2">{{ $shop->shop_name }}</h4>
                                <div class="mb-2">
                                    <span class="shop-category">{{ $shop->category->name ?? 'Uncategorized' }}</span>
                                    @if($shop->status == 'approved')
                                        @php
                                            $isActive = $shop->start_date && $shop->end_date && 
                                                        now() >= $shop->start_date && now() <= $shop->end_date;
                                        @endphp
                                        <span class="shop-status-badge {{ $isActive ? 'status-active' : 'status-expired' }} ms-2">
                                            {{ $isActive ? 'Active' : 'Expired' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-geo-alt me-2"></i> {{ $shop->city }}, {{ $shop->state }}
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Current Expiry Date</small>
                                    @if($shop->end_date)
                                        @php
                                            $expiryDate = \Carbon\Carbon::parse($shop->end_date);
                                            $daysLeft = now()->diffInDays($expiryDate, false);
                                        @endphp
                                        <h5 class="mb-1">{{ $expiryDate->format('M d, Y') }}</h5>
                                        @if($daysLeft < 0)
                                            <span class="badge bg-danger">Expired</span>
                                        @elseif($daysLeft <= 7)
                                            <span class="badge bg-warning text-dark">{{ $daysLeft }} days left</span>
                                        @else
                                            <span class="badge bg-success">{{ $daysLeft }} days left</span>
                                        @endif
                                    @else
                                        <h5 class="mb-1">No expiry set</h5>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form id="extendForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="shop_id" id="extendShopId" value="{{ $shop->id }}">
                        <input type="hidden" name="current_expiry" id="currentExpiry" value="{{ $shop->end_date ?? '' }}">
                        
                        <!-- Extension Plan Display -->
                        <div class="plan-card">
                            <h4>{{ $extendPlan->name }}</h4>
                            <p class="mb-0">{{ $extendPlan->description ?? 'Extend your shop duration' }}</p>
                            <div class="plan-price">
                                Rs {{ number_format($extendPlan->price, 2) }}
                                <small>per day</small>
                            </div>
                        </div>
                        
                        <input type="hidden" id="planId" value="{{ $extendPlan->id }}">
                        <input type="hidden" id="pricePerDay" value="{{ $extendPlan->price }}">
                        
                        <!-- Duration Selector -->
                        <div class="duration-selector">
                            <h5 class="mb-3">Select Extension Days</h5>
                            <div class="row">
                                <div class="col-md-8">
                                    <label class="form-label">Days: <span id="selectedDaysDisplay">7</span></label>
                                    <input type="range" class="form-range" id="durationSlider" 
                                           min="1" max="90" value="7" step="1">
                                    <div class="day-indicator">
                                        <span>1 day</span>
                                        <span>30 days</span>
                                        <span>60 days</span>
                                        <span>90 days</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control text-center" id="durationDays" 
                                               value="7" min="1" max="90">
                                        <span class="input-group-text">days</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Select Buttons -->
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-outline-warning me-2" onclick="setDays(7)">7 days</button>
                                <button type="button" class="btn btn-sm btn-outline-warning me-2" onclick="setDays(15)">15 days</button>
                                <button type="button" class="btn btn-sm btn-outline-warning me-2" onclick="setDays(30)">30 days</button>
                                <button type="button" class="btn btn-sm btn-outline-warning me-2" onclick="setDays(60)">60 days</button>
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick="setDays(90)">90 days</button>
                            </div>
                        </div>
                        
                        <!-- Total Amount Display -->
                        <div class="total-display">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <p class="mb-1">Total Amount</p>
                                    <h2>Rs <span id="totalAmount">0.00</span></h2>
                                    <div class="price-breakdown" id="priceBreakdown">
                                        Rs {{ number_format($extendPlan->price, 2) }} × <span id="breakdownDays">7</span> days
                                    </div>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <p class="mb-1">New Expiry Date</p>
                                    <h4 id="newExpiryDate">-</h4>
                                    <div class="new-expiry" id="expiryBreakdown"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Information -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" 
                                           value="{{ auth()->user()->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" 
                                           value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Contact Number *</label>
                                    <input type="text" class="form-control" id="contactNo" 
                                           value="{{ auth()->user()->phone ?? $shop->phone ?? '' }}" placeholder="Enter your contact number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Payment Code</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="paymentCode" 
                                               placeholder="Enter your payment code">
                                        <button type="button" class="btn btn-outline-warning" id="verifyCodeBtn">
                                            <i class="bi bi-check-circle"></i> Verify
                                        </button>
                                    </div>
                                    <div id="codeFeedback" class="mt-1"></div>
                                    <input type="hidden" id="userPaymentCode" value="{{ auth()->user()->payment_code ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" id="address" rows="2" 
                                              placeholder="Enter your address">{{ auth()->user()->address ?? $shop->street_address ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bank Details Info Box -->
                        <div class="info-box">
                            <div class="d-flex">
                                <i class="bi bi-info-circle-fill fs-4"></i>
                                <div>
                                    <h6 class="mb-2">Payment Instructions</h6>
                                    <p class="mb-2">Please make the payment via bank transfer and upload the slip below.</p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small><strong>Bank:</strong> ABC Bank</small><br>
                                            <small><strong>Account Name:</strong> Vehicle Marketplace</small>
                                        </div>
                                        <div class="col-md-6">
                                            <small><strong>Account No:</strong> 123456789012</small><br>
                                            <small><strong>Reference:</strong> Use your shop name</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- File Upload -->
                        <div class="mb-4">
                            <label class="form-label">Upload Payment Slip *</label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <i class="bi bi-cloud-upload"></i>
                                <h6>Click to upload or drag and drop</h6>
                                <p class="text-muted small mb-0">JPG, PNG or PDF (Max 2MB)</p>
                                <span id="fileName" class="text-muted mt-2 d-block"></span>
                                <small id="fileError" class="text-danger mt-2 d-none"></small>
                            </div>
                            <input type="file" class="d-none" id="paymentSlip" accept="image/*,.pdf" required>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    You can upload multiple times - the last selected file will be used
                                </small>
                            </div>
                        </div>
                        
                        <!-- Terms -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="termsCheck" required>
                            <label class="form-check-label" for="termsCheck">
                                I confirm that the information provided is correct and I agree to the 
                                <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</a>.
                            </label>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="button" class="btn-extend" id="submitExtendBtn" disabled>
                            <i class="bi bi-check-circle me-2"></i>
                            Submit Extension Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div class="modal fade" id="extensionSuccessModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-check-circle me-2"></i> Success
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">Extension Request Submitted!</h5>
                    <p class="text-muted mb-2">Payment ID: <strong id="extensionPaymentId"></strong></p>
                    <p class="small">Your extension request is pending verification.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Extension Terms:</h6>
                    <ul>
                        <li>Extension duration starts from the current expiry date</li>
                        <li>Payment must be verified before extension is activated</li>
                        <li>Refunds are not available after approval</li>
                        <li>Extended shops must comply with our content policies</li>
                    </ul>
                    <h6>Payment Terms:</h6>
                    <ul>
                        <li>All payments must be verified by our team</li>
                        <li>Use your shop name as reference for bank transfers</li>
                        <li>Keep payment slips for future reference</li>
                        <li>Payment processing may take up to 24 hours</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// ===== GLOBAL VARIABLES =====
let isCodeVerified = false;
let pricePerDay = parseFloat($('#pricePerDay').val()) || 0;
let currentExpiryDate = $('#currentExpiry').val() ? new Date($('#currentExpiry').val()) : new Date();

// ===== INITIAL CALCULATION =====
$(document).ready(function() {
    calculateTotal();
    checkSubmitButton();
});

// ===== SET DAYS FUNCTION =====
window.setDays = function(days) {
    $('#durationSlider').val(days);
    $('#durationDays').val(days);
    $('#selectedDaysDisplay').text(days);
    calculateTotal();
};

// ===== DURATION HANDLERS =====
$('#durationSlider').on('input', function() {
    let days = parseInt($(this).val());
    $('#durationDays').val(days);
    $('#selectedDaysDisplay').text(days);
    calculateTotal();
});

$('#durationDays').on('input', function() {
    let days = parseInt($(this).val()) || 1;
    if (days < 1) days = 1;
    if (days > 90) days = 90;
    $(this).val(days);
    $('#durationSlider').val(days);
    $('#selectedDaysDisplay').text(days);
    calculateTotal();
});

// ===== CALCULATE TOTAL =====
function calculateTotal() {
    let days = parseInt($('#durationDays').val()) || 7;
    let total = pricePerDay * days;
    
    $('#totalAmount').text(total.toFixed(2));
    $('#breakdownDays').text(days);
    $('#priceBreakdown').html(`Rs ${pricePerDay.toFixed(2)} × ${days} days`);
    
    // Calculate new expiry date
    let newExpiry = new Date(currentExpiryDate);
    newExpiry.setDate(newExpiry.getDate() + days);
    
    let options = { year: 'numeric', month: 'long', day: 'numeric' };
    $('#newExpiryDate').text(newExpiry.toLocaleDateString('en-US', options));
    
    // Calculate days from today
    let today = new Date();
    let daysFromToday = Math.ceil((newExpiry - today) / (1000 * 60 * 60 * 24));
    if (daysFromToday > 0) {
        $('#expiryBreakdown').text(`(${daysFromToday} days from today)`);
    } else {
        $('#expiryBreakdown').text('');
    }
}

// ===== VERIFY PAYMENT CODE =====
$('#verifyCodeBtn').on('click', function() {
    const paymentCode = $('#paymentCode').val().trim();
    const userCode = $('#userPaymentCode').val();
    const feedbackDiv = $('#codeFeedback');
    
    if (!paymentCode) {
        feedbackDiv.html('<span class="code-invalid"><i class="bi bi-exclamation-circle"></i> Please enter a payment code</span>');
        isCodeVerified = false;
        checkSubmitButton();
        return;
    }
    
    if (paymentCode === userCode) {
        isCodeVerified = true;
        feedbackDiv.html('<span class="code-valid"><i class="bi bi-check-circle"></i> Code verified successfully!</span>');
        $('#paymentCode').prop('readonly', true);
        checkSubmitButton();
    } else {
        isCodeVerified = false;
        feedbackDiv.html('<span class="code-invalid"><i class="bi bi-exclamation-circle"></i> Invalid payment code</span>');
        checkSubmitButton();
    }
});

// ===== FILE UPLOAD HANDLING =====
$('.file-upload-area').on('click', function() {
    $('#paymentSlip').click();
});

$('#paymentSlip').on('change', function(e) {
    const file = this.files[0];
    
    if (!file) {
        $('#fileName').text('');
        $('#fileError').addClass('d-none');
        checkSubmitButton();
        return;
    }
    
    // Validate file size (2MB)
    if (file.size > 2 * 1024 * 1024) {
        $('#fileError').removeClass('d-none').text('File size must be less than 2MB');
        $(this).val('');
        $('#fileName').text('');
        checkSubmitButton();
        return;
    }
    
    // Validate file type
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
    if (!validTypes.includes(file.type)) {
        $('#fileError').removeClass('d-none').text('Invalid file type. Please upload JPG, PNG or PDF');
        $(this).val('');
        $('#fileName').text('');
        checkSubmitButton();
        return;
    }
    
    $('#fileError').addClass('d-none');
    $('#fileName').text('✓ Selected: ' + file.name);
    console.log('✅ File selected:', file.name, file.size, 'bytes');
    checkSubmitButton();
});

// ===== DRAG AND DROP =====
$('.file-upload-area').on('dragover', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).addClass('border-primary bg-light');
});

$('.file-upload-area').on('dragleave', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).removeClass('border-primary bg-light');
});

$('.file-upload-area').on('drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).removeClass('border-primary bg-light');
    
    const files = e.originalEvent.dataTransfer.files;
    if (files.length > 0) {
        $('#paymentSlip')[0].files = files;
        $('#paymentSlip').trigger('change');
    }
});

// ===== TERMS CHECKBOX =====
$('#termsCheck').on('change', function() {
    checkSubmitButton();
});

// ===== CONTACT NUMBER =====
$('#contactNo').on('input', function() {
    checkSubmitButton();
});

// ===== RESET VERIFICATION WHEN CODE CHANGES =====
$('#paymentCode').on('input', function() {
    if (isCodeVerified) {
        isCodeVerified = false;
        $('#codeFeedback').html('');
        $('#paymentCode').prop('readonly', false);
        checkSubmitButton();
    }
});

// ===== CHECK SUBMIT BUTTON =====
function checkSubmitButton() {
    const hasFile = $('#paymentSlip')[0].files.length > 0;
    
    const conditions = {
        code: isCodeVerified === true,
        file: hasFile,
        terms: $('#termsCheck').is(':checked'),
        contact: $('#contactNo').val().trim() !== ''
    };
    
    console.log('Submit button conditions:', conditions);
    
    const allValid = conditions.code && conditions.file && conditions.terms && conditions.contact;
    $('#submitExtendBtn').prop('disabled', !allValid);
}

// ===== SUBMIT EXTENSION =====
$('#submitExtendBtn').on('click', function() {
    console.log('=== Submit button clicked ===');
    
    // Final validation
    if (!isCodeVerified) {
        alert('Please verify your payment code');
        return;
    }
    
    const fileInput = $('#paymentSlip')[0];
    if (fileInput.files.length === 0) {
        alert('Please upload payment slip');
        return;
    }
    
    if (!$('#contactNo').val().trim()) {
        alert('Please enter contact number');
        return;
    }
    
    if (!$('#termsCheck').is(':checked')) {
        alert('Please agree to the Terms and Conditions');
        return;
    }
    
    let days = parseInt($('#durationDays').val()) || 7;
    let total = pricePerDay * days;
    
    const formData = new FormData();
    
    // Add all required fields
    formData.append('shop_id', $('#extendShopId').val());
    formData.append('price_id', $('#planId').val());
    formData.append('extension_days', days);
    formData.append('amount', total.toFixed(2));
    formData.append('contact_no', $('#contactNo').val().trim());
    formData.append('payment_code', $('#paymentCode').val().trim());
    formData.append('address', $('#address').val().trim() || '');
    formData.append('payment_slip', fileInput.files[0]);
    
    const btn = $(this);
    const originalText = btn.html();
    btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
    btn.prop('disabled', true);
    
    // Debug log
    console.log('=== FormData Contents ===');
    for (let pair of formData.entries()) {
        if (pair[0] === 'payment_slip') {
            console.log(pair[0] + ':', pair[1].name, pair[1].size, 'bytes', pair[1].type);
        } else {
            console.log(pair[0] + ':', pair[1]);
        }
    }
    
    $.ajax({
        url: '{{ route("user.shops.extend.process") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log('✅ Success response:', response);
            if (response.success) {
                $('#extensionPaymentId').text(response.payment_id || 'N/A');
                const successModal = new bootstrap.Modal(document.getElementById('extensionSuccessModal'));
                successModal.show();
                
                $('#extensionSuccessModal').on('hidden.bs.modal', function() {
                    window.location.href = '{{ route("user.shops.index") }}';
                });
            } else {
                alert('Error: ' + (response.message || 'Failed to submit extension'));
                btn.html(originalText);
                btn.prop('disabled', false);
            }
        },
        error: function(xhr) {
            console.error('❌ Error - Status:', xhr.status);
            console.error('❌ Response:', xhr.responseJSON || xhr.responseText);
            
            let errorMessage = 'Failed to process extension.';
            
            if (xhr.responseJSON) {
                errorMessage = xhr.responseJSON.message || errorMessage;
                
                if (xhr.responseJSON.errors) {
                    console.error('Validation Errors:', xhr.responseJSON.errors);
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMessage += '\n\n' + errors.join('\n');
                }
            }
            
            alert(errorMessage);
            btn.html(originalText);
            btn.prop('disabled', false);
        }
    });
});
</script>
</body>
</html>