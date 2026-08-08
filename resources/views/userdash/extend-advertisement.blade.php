{{-- resources/views/userdash/partials/extend-advertisement.blade.php --}}
<div class="modal fade" id="extendModal-{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="bi bi-clock-history me-2"></i>Extend Advertisement #{{ $item->id }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="{{ route('user.advertisements.extend', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="modal-body">
                    <!-- Current Period Info -->
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><strong>Current End Date:</strong></span>
                            <span class="fw-bold text-danger">{{ $item->end_date->format('d M Y') }} (Expired)</span>
                        </div>
                    </div>
                    
                    <!-- STEP 1: Select Extension Days -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Step 1: Select Extension Days</h6>
                        <div class="row">
                            <div class="col-md-8">
                                <label class="form-label">Duration Slider</label>
                                <input type="range" class="form-range" id="durationSlider-{{ $item->id }}" min="1" max="90" value="7" step="1">
                                <div class="d-flex justify-content-between">
                                    <span>1 day</span>
                                    <span>30 days</span>
                                    <span>60 days</span>
                                    <span>90 days</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Days</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="extensionDays-{{ $item->id }}" min="1" max="365" value="7">
                                    <span class="input-group-text">days</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- STEP 2: Select Price Package -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Step 2: Select Price Package (Per Day Rate)</h6>
                        
                        <div class="row" id="price-options-{{ $item->id }}">
                            @php
                                $extendPrices = App\Models\Price::where('type', 'extend')
                                    ->where('is_active', true)
                                    ->orderBy('price', 'asc')
                                    ->get();
                            @endphp
                            
                            @forelse($extendPrices as $price)
                            <div class="col-md-4 col-6 mb-2">
                                <div class="card price-card" 
                                     data-price-id="{{ $price->id }}"
                                     data-price="{{ $price->price }}"
                                     onclick="selectPricePackage({{ $item->id }}, {{ $price->id }}, {{ $price->price }})">
                                    <div class="card-body text-center p-2">
                                        <h6 class="card-title small">{{ $price->name }}</h6>
                                        <div class="fw-bold text-success">Rs. {{ number_format($price->price) }}</div>
                                        <small class="text-muted">per day</small>
                                    </div>
                                </div>
                            </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning">No packages available</div>
                                </div>
                            @endforelse
                        </div>
                        <div id="packageError-{{ $item->id }}" class="text-danger small mt-1" style="display: none;">Please select a package</div>
                    </div>
                    
                    <!-- Total Amount -->
                    <div class="bg-light p-3 rounded mb-4 text-center">
                        <p class="mb-1">Total Amount</p>
                        <h3 class="text-success" id="totalAmount-{{ $item->id }}">Rs. 0.00</h3>
                        <small id="calculation-{{ $item->id }}">0 days × Rs. 0 = Rs. 0</small>
                    </div>
                    
                    <!-- Hidden Inputs -->
                    <input type="hidden" name="price_id" id="selectedPriceId-{{ $item->id }}" value="">
                    <input type="hidden" name="extension_days" id="hiddenDays-{{ $item->id }}" value="7">
                    <input type="hidden" name="total_amount" id="hiddenAmount-{{ $item->id }}" value="0">
                    <input type="hidden" id="selectedPricePerDay-{{ $item->id }}" value="0">
                    
                    <!-- STEP 3: Payment Details -->
                    <div class="mb-3">
                        <h6 class="fw-bold mb-3">Step 3: Payment Information</h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Contact Number *</label>
                                <input type="text" name="contact_no" class="form-control" value="{{ $item->phone }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="{{ $item->address ?? '' }}">
                            </div>
                        </div>
                        
                        <!-- Payment Code -->
                        <div class="mb-3">
                            <label class="form-label">Payment Code *</label>
                            <input type="text" name="payment_code" class="form-control" id="paymentCode-{{ $item->id }}" placeholder="Enter 6-digit code" required>
                            <div id="codeValidationMessage-{{ $item->id }}" class="small mt-1"></div>
                        </div>
                        
                        <input type="hidden" id="userPaymentCode-{{ $item->id }}" value="{{ auth()->user()->payment_code ?? '' }}">
                        
                        <!-- Payment Slip -->
                        <div class="mb-3">
                            <label class="form-label">Upload Payment Slip *</label>
                            <input type="file" class="form-control" name="payment_slip" id="paymentSlip-{{ $item->id }}" accept="image/*,.pdf" required>
                        </div>
                        
                        <!-- Terms -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms-{{ $item->id }}" required>
                            <label class="form-check-label" for="terms-{{ $item->id }}">I agree to the terms</label>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitBtn-{{ $item->id }}" disabled>Submit Extension</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Wait for Bootstrap to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Use a timeout to ensure DOM is ready
    setTimeout(function() {
        setupExtendModal({{ $item->id }});
    }, 100);
});

function setupExtendModal(id) {
    // Check if elements exist before accessing them
    const daysInput = document.getElementById('extensionDays-' + id);
    const slider = document.getElementById('durationSlider-' + id);
    const paymentCode = document.getElementById('paymentCode-' + id);
    const paymentSlip = document.getElementById('paymentSlip-' + id);
    const terms = document.getElementById('terms-' + id);
    const submitBtn = document.getElementById('submitBtn-' + id);
    
    // Exit if essential elements don't exist
    if (!daysInput || !slider) return;
    
    // Days calculation
    function updateTotal() {
        const days = parseInt(daysInput.value) || 0;
        const perDayRateElem = document.getElementById('selectedPricePerDay-' + id);
        if (!perDayRateElem) return;
        
        const perDayRate = parseFloat(perDayRateElem.value) || 0;
        const total = days * perDayRate;
        
        const totalAmountElem = document.getElementById('totalAmount-' + id);
        const calculationElem = document.getElementById('calculation-' + id);
        const hiddenDaysElem = document.getElementById('hiddenDays-' + id);
        const hiddenAmountElem = document.getElementById('hiddenAmount-' + id);
        
        if (totalAmountElem) totalAmountElem.textContent = 'Rs. ' + total.toFixed(2);
        if (calculationElem) calculationElem.textContent = days + ' days × Rs. ' + perDayRate.toFixed(2) + ' = Rs. ' + total.toFixed(2);
        if (hiddenDaysElem) hiddenDaysElem.value = days;
        if (hiddenAmountElem) hiddenAmountElem.value = total.toFixed(2);
        
        checkSubmitButton();
    }
    
    // Slider event
    if(slider) {
        slider.addEventListener('input', function() {
            daysInput.value = this.value;
            updateTotal();
        });
    }
    
    // Days input event
    if(daysInput) {
        daysInput.addEventListener('input', function() {
            if(this.value < 1) this.value = 1;
            if(this.value > 365) this.value = 365;
            if(slider) slider.value = this.value;
            updateTotal();
        });
    }
    
    // Check if submit button should be enabled
    function checkSubmitButton() {
        if (!submitBtn) return;
        
        const selectedPriceId = document.getElementById('selectedPriceId-' + id);
        const hiddenDays = document.getElementById('hiddenDays-' + id);
        const userCodeElem = document.getElementById('userPaymentCode-' + id);
        
        const hasPackage = selectedPriceId && selectedPriceId.value;
        const hasDays = hiddenDays && hiddenDays.value > 0;
        const hasCode = paymentCode && paymentCode.value && paymentCode.value.trim() !== '';
        const hasSlip = paymentSlip && paymentSlip.files && paymentSlip.files.length > 0;
        const hasTerms = terms && terms.checked;
        const userCode = userCodeElem ? userCodeElem.value : '';
        const codeValid = paymentCode && paymentCode.value.trim() === userCode;
        
        if(hasPackage && hasDays && hasCode && codeValid && hasSlip && hasTerms) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }
    
    // Payment code validation
    if(paymentCode) {
        paymentCode.addEventListener('keyup', function() {
            const msgDiv = document.getElementById('codeValidationMessage-' + id);
            const userCodeElem = document.getElementById('userPaymentCode-' + id);
            const userCode = userCodeElem ? userCodeElem.value : '';
            
            if(msgDiv) {
                if(this.value.trim() === '') {
                    msgDiv.innerHTML = '';
                } else if(this.value.trim() === userCode) {
                    msgDiv.innerHTML = '<span class="text-success">✓ Valid code</span>';
                } else {
                    msgDiv.innerHTML = '<span class="text-danger">✗ Invalid code</span>';
                }
            }
            checkSubmitButton();
        });
    }
    
    // File input change
    if(paymentSlip) {
        paymentSlip.addEventListener('change', checkSubmitButton);
    }
    
    // Terms change
    if(terms) {
        terms.addEventListener('change', checkSubmitButton);
    }
    
    // Initial calculation
    updateTotal();
}

// Global function for package selection
function selectPricePackage(id, priceId, perDayRate) {
    // Remove selected class from all
    document.querySelectorAll('#price-options-' + id + ' .price-card').forEach(card => {
        card.classList.remove('selected', 'border-success');
    });
    
    // Add selected class to clicked
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('selected', 'border-success');
    }
    
    // Update hidden inputs
    const selectedPriceId = document.getElementById('selectedPriceId-' + id);
    const selectedPricePerDay = document.getElementById('selectedPricePerDay-' + id);
    const packageError = document.getElementById('packageError-' + id);
    
    if (selectedPriceId) selectedPriceId.value = priceId;
    if (selectedPricePerDay) selectedPricePerDay.value = perDayRate;
    if (packageError) packageError.style.display = 'none';
    
    // Recalculate total
    const daysInput = document.getElementById('extensionDays-' + id);
    if (daysInput) {
        const days = daysInput.value;
        const total = days * perDayRate;
        
        const totalAmount = document.getElementById('totalAmount-' + id);
        const calculation = document.getElementById('calculation-' + id);
        const hiddenAmount = document.getElementById('hiddenAmount-' + id);
        
        if (totalAmount) totalAmount.textContent = 'Rs. ' + total.toFixed(2);
        if (calculation) calculation.textContent = days + ' days × Rs. ' + perDayRate.toFixed(2) + ' = Rs. ' + total.toFixed(2);
        if (hiddenAmount) hiddenAmount.value = total.toFixed(2);
    }
    
    // Check submit button
    const submitBtn = document.getElementById('submitBtn-' + id);
    const paymentCode = document.getElementById('paymentCode-' + id);
    const paymentSlip = document.getElementById('paymentSlip-' + id);
    const terms = document.getElementById('terms-' + id);
    const userCodeElem = document.getElementById('userPaymentCode-' + id);
    const userCode = userCodeElem ? userCodeElem.value : '';
    
    if(submitBtn && priceId && daysInput && daysInput.value > 0 && paymentCode && paymentCode.value.trim() === userCode && paymentSlip && paymentSlip.files.length > 0 && terms && terms.checked) {
        submitBtn.disabled = false;
    } else if(submitBtn) {
        submitBtn.disabled = true;
    }
}
</script>

<style>
.price-card {
    cursor: pointer;
    border: 2px solid #dee2e6;
    transition: all 0.2s;
}
.price-card:hover {
    border-color: #28a745;
}
.price-card.selected {
    border-color: #28a745;
    background-color: #f0fff0;
}
</style>