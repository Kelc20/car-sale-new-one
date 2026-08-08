<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Vehicle Advice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/get_advise.css')}}" />
    <!-- Embedded CSS styles -->
   
</head>
<body>
@include('frontend.partials.header')


    <!-- Breadcrumb -->
    <div class="container mt-2 mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active"><a href="Get_advice.html"></a>Request Advice</li>
            </ol>
        </nav>
    </div>

    <!-- Hero Section -->
    <div class="hero-section text-center text-white py-5">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Professional Vehicle Advice</h1>
            <p class="lead">Get expert consultation from certified automotive professionals</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row">
            <!-- Left Column - Service Details Form -->
            <div class="col-lg-8">
                <div class="card border">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Service Details</h4>

                            <!-- SUCCESS MESSAGE -->
                                @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif

                                <!-- ERROR MESSAGE HERE -->
                                @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    {{ session('error') }}
                                    <a href="{{ route('login') }}" class="alert-link">Click here to register/login</a>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif

                                <!-- VALIDATION ERRORS -->
                                @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Please fix these errors:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif
                            
                        <form method="POST" action="{{ route('advice.store') }}">
                            @csrf
                            
                            <!-- Row 1: Type of Advice + Vehicle Category -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Type of Advice *</label>
                                    <select class="form-select" name="advice_type" required>
                                        <option value="">Select Advice Type</option>
                                        <option value="buying_advice">Buying Advice</option>
                                        <option value="maintenance">Maintenance</option>
                                        <option value="repair">Repair</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Vehicle Category *</label>
                                    <select class="form-select" name="vehicle_category" required>
                                        <option value="">Select Vehicle Type</option>
                                        <option value="personal">Personal Vehicles</option>
                                        <option value="commercial">Commercial Vehicles</option>
                                        <option value="construction">Construction Vehicles</option>
                                        <option value="agri">Agricultural Vehicles</option>
                                        <option value="electric">Electric Vehicles</option>
                                        <option value="luxury">Luxury Vehicles</option>
                                        <option value="industry">Industrial Vehicles</option>
                                        <option value="other">Other Vehicle Type</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 2: Consultation Format + Urgency Level -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Consultation Format *</label>
                                    <select class="form-select" name="consultation_format" required>
                                        <option value="">Select Consultation Type</option>
                                        <option value="phone">Phone Call</option>
                                        <option value="video">Video Call</option>
                                        <option value="in_person">In-Person</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Urgency Level</label>
                                    <select class="form-select" name="urgency_level">
                                        <option value="">Select how soon you need help</option>
                                        <option value="routine">Routine - No specific timeframe</option>
                                        <option value="low">Low Priority - Within 7 days</option>
                                        <option value="normal">Normal - Within 3-4 days</option>
                                        <option value="medium">Medium - Within 48 hours</option>
                                        <option value="high">High - Within 24 hours</option>
                                        <option value="urgent">Urgent - Same day response</option>
                                        <option value="critical">Critical - Immediate assistance</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 3: Preferred Date -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Preferred Date</label>
                                    <input type="date" class="form-control" name="preferred_date" id="preferredDate">
                                </div>
                            </div>

                            <!-- Row 4: Vehicle Information -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label class="form-label">Vehicle Information</label>
                                    <textarea class="form-control" name="vehicle_information" rows="3" placeholder="Describe your vehicle in details"></textarea>
                                </div>
                            </div>

                            <!-- Row 5: Specific Question -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label class="form-label">Specific Question or Concern *</label>
                                    <textarea class="form-control" name="specific_question" rows="3" placeholder="Describe your concern" required></textarea>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <h5 class="mb-3">Contact Information</h5>

                            <!-- Row 6: Name + Phone -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="phone" required>
                                </div>
                            </div>

                            <!-- Row 7: Email + Preferred Time -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Preferred Time</label>
                                    <select class="form-select" name="preferred_time">
                                        <option value="">Select Preferred Time</option>
                                        <option value="morning">Morning</option>
                                        <option value="afternoon">Afternoon</option>
                                        <option value="evening">Evening</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-4">Request Consultation</button>
                            </div>

                            <p class="small text-muted mt-3 text-center">Our experts will review your request and contact you within 24 hours</p>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column - Expert Team & Help -->
            <div class="col-lg-4">
                <!-- Our Expert Team -->
                <div class="card border mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-4">Our Expert Team</h5>
                        
                        <!-- Expert 1 -->
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg') }}" 
                                 class="rounded-circle me-3" width="50" height="50" alt="Expert">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Automotive Engineering</small><br>
                                <small class="text-success">10+ years</small>
                            </div>
                        </div>
                        <hr class="my-3">

                        <!-- Expert 2 -->
                        <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg') }}" 
                                 class="rounded-circle me-3" width="50" height="50" alt="Expert">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Automotive Engineering</small><br>
                                <small class="text-success">10+ years</small>
                            </div>
                        </div>
                        <hr class="my-3">

                        <!-- Expert 3 -->
                        <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg')}}"        
                          class="rounded-circle me-3" width="50" height="50" alt="Expert">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Automotive Engineering</small><br>
                                <small class="text-success">10+ years</small>
                            </div>
                        </div>
                        <hr class="my-3">

                        <!-- Expert 4 -->
                        <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg')}}" 
                                 class="rounded-circle me-3" width="50" height="50" alt="Expert">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Automotive Engineering</small><br>
                                <small class="text-success">10+ years</small>
                            </div>
                        </div>
                        <hr class="my-3">

                        <!-- Expert 5 -->
                        <div class="d-flex align-items-center">
                        <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg') }}" 
                                 class="rounded-circle me-3" width="50" height="50" alt="Expert">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Automotive Engineering</small><br>
                                <small class="text-success">10+ years</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Need Immediate Help -->
                <div class="help-card text-white p-4 rounded">
                    <h5 class="mb-3">Need Immediate Help?</h5>
                    <div class="mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <span>+34703245899</span>
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        <span>help@example.com</span>
                    </div>
                    <div>
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span>123 Auto Street, Car<br>City 2000</span>
                    </div>
                </div>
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

<script>
    // Form validation and interaction - FIXED VERSION
    document.addEventListener("DOMContentLoaded", () => {
        // Form validation for visual feedback only
        const form = document.querySelector("form");
        if (form) {
            form.addEventListener("submit", function(e) {
                // Add validation styling for user feedback
                const requiredFields = form.querySelectorAll("input[required], select[required], textarea[required]");
                let hasEmptyFields = false;
                
                requiredFields.forEach((field) => {
                    if (!field.value.trim()) {
                        field.classList.add("is-invalid");
                        hasEmptyFields = true;
                    } else {
                        field.classList.remove("is-invalid");
                    }
                });
                
                // If there are empty required fields, show alert and prevent submission
                if (hasEmptyFields) {
                    e.preventDefault(); // Stop form from submitting
                    
                    // Scroll to first error
                    const firstError = form.querySelector(".is-invalid");
                    if (firstError) {
                        firstError.scrollIntoView({ 
                            behavior: "smooth", 
                            block: "center" 
                        });
                        firstError.focus();
                    }
                    
                    return false; // Stop further processing
                }
                
                // If all fields are filled, let form submit to Laravel
                // Laravel will handle validation and show success/error messages
            });
        }

        // Remove validation styling when user starts typing
        const inputs = document.querySelectorAll("input, select, textarea");
        inputs.forEach((input) => {
            input.addEventListener("input", function() {
                this.classList.remove("is-invalid");
            });
            
            // Also remove on change for select elements
            if (input.tagName === 'SELECT') {
                input.addEventListener("change", function() {
                    this.classList.remove("is-invalid");
                });
            }
        });

        // Set minimum date for preferred date field (today)
        const dateInput = document.getElementById('preferredDate');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;
            
            // Format date as user types (optional)
            dateInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 8) {
                    value = value.substring(0, 8);
                }
                if (value.length >= 5) {
                    value = value.substring(0, 4) + '-' + value.substring(4, 6) + '-' + value.substring(6, 8);
                } else if (value.length >= 3) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                }
                e.target.value = value;
            });
        }

        // Phone number formatting
        function formatPhoneNumber(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 6) {
                value = value.substring(0, 3) + '-' + value.substring(3, 6) + '-' + value.substring(6, 10);
            } else if (value.length >= 3) {
                value = value.substring(0, 3) + '-' + value.substring(3);
            }
            input.value = value;
        }

        // Add phone formatting to phone inputs
        const phoneInputs = document.querySelectorAll('input[type="tel"]');
        phoneInputs.forEach((input) => {
            input.addEventListener("input", function() {
                formatPhoneNumber(this);
            });
            
            // Also format on blur (when user clicks away)
            input.addEventListener("blur", function() {
                formatPhoneNumber(this);
            });
        });

        // Smooth scrolling for anchor links (only for internal page links)
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener("click", function(e) {
                const href = this.getAttribute('href');
                // Only prevent default for actual anchor links (not empty or #)
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: "smooth",
                        });
                    }
                }
            });
        });

        // Clear validation errors when modal is closed (if you have modals)
        const closeButtons = document.querySelectorAll('[data-bs-dismiss="alert"], .btn-close');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Clear all invalid styling
                document.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
            });
        });

        // Auto-hide success message after 5 seconds
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(successAlert);
                bsAlert.close();
            }, 5000);
        }

        // Auto-hide error message after 8 seconds (longer than success message)
            const errorAlert = document.querySelector('.alert-danger');
            if (errorAlert && !errorAlert.querySelector('.alert-link')) {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(errorAlert);
                    bsAlert.close();
                }, 8000);
            }
    });

    // Helper functions (can be used elsewhere)
    function showLogin() {
        alert("Login functionality would be implemented here");
    }

    function showRegister() {
        alert("Register functionality would be implemented here");
    }
</script>
</body>
</html>
