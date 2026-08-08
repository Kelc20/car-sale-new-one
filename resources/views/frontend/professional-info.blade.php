<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broker Registration - Professional Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/styles.css') }}" rel="stylesheet">
</head>
<body>
@include('frontend.partials.header')
    <!-- Breadcrumb -->
    <div class="container mt-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Broker Register</li>
            </ol>
        </nav>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center text-white py-5">
            <h1 class="display-5 fw-bold mb-3">Become a Certified Broker</h1>
            <p class="lead">Join our network of professional vehicle brokers</p>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="progress-steps d-flex justify-content-between align-items-center">
                    <div class="step completed" data-step="1">
                        <div class="step-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="step-label">Personal Information</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step completed" data-step="2">
                        <div class="step-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="step-label">Business Details</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step active" data-step="3">
                        <div class="step-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="step-label">Professional Info</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="4">
                        <div class="step-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="step-label">Documents</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="5">
                        <div class="step-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="step-label">Review & Submit</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Content -->
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4">Professional Information</h3>
                    
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <h6>Please correct the following:</h6>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <form id="professionalForm" method="POST" action="{{ route('store.professional') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="yearsExperience" class="form-label">Years of Experience *</label>
                                <select class="form-select" id="yearsExperience" name="years_experience" required>
                                    <option value="">-- Select Years --</option>
                                    <option value="0-1" {{ (session('broker_data.professional.years_experience') ?? old('years_experience')) == '0-1' ? 'selected' : '' }}>0-1 years</option>
                                    <option value="2-5" {{ (session('broker_data.professional.years_experience') ?? old('years_experience')) == '2-5' ? 'selected' : '' }}>2-5 years</option>
                                    <option value="6-10" {{ (session('broker_data.professional.years_experience') ?? old('years_experience')) == '6-10' ? 'selected' : '' }}>6-10 years</option>
                                    <option value="11-15" {{ (session('broker_data.professional.years_experience') ?? old('years_experience')) == '11-15' ? 'selected' : '' }}>11-15 years</option>
                                    <option value="15+" {{ (session('broker_data.professional.years_experience') ?? old('years_experience')) == '15+' ? 'selected' : '' }}>15+ years</option>
                                </select>
                                @error('years_experience')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="selectExperience" class="form-label">Experience Type *</label>
                                <select class="form-select" id="selectExperience" name="experience_type" required>
                                    <option value="">-- Select Specialization --</option>
                                    <option value="car-sales" {{ (session('broker_data.professional.experience_type') ?? old('experience_type')) == 'car-sales' ? 'selected' : '' }}>Car Sales</option>
                                    <option value="motorcycle-sales" {{ (session('broker_data.professional.experience_type') ?? old('experience_type')) == 'motorcycle-sales' ? 'selected' : '' }}>Motorcycle Sales</option>
                                    <option value="commercial-vehicles" {{ (session('broker_data.professional.experience_type') ?? old('experience_type')) == 'commercial-vehicles' ? 'selected' : '' }}>Commercial Vehicles</option>
                                    <option value="luxury-vehicles" {{ (session('broker_data.professional.experience_type') ?? old('experience_type')) == 'luxury-vehicles' ? 'selected' : '' }}>Luxury Vehicles</option>
                                    <option value="all-vehicles" {{ (session('broker_data.professional.experience_type') ?? old('experience_type')) == 'all-vehicles' ? 'selected' : '' }}>All Vehicle Types</option>
                                </select>
                                @error('experience_type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="professionalDescription" class="form-label">Professional Description *</label>
                            <textarea class="form-control" id="professionalDescription" name="professional_description" rows="5" 
                                placeholder="Describe your experience, expertise, and what makes you unique as a broker" required>{{ session('broker_data.professional.professional_description') ?? old('professional_description') }}</textarea>
                            
                            <div class="mt-2">
                                <small class="text-muted">
                                    Describe your professional background and experience in vehicle brokerage.
                                </small>
                            </div>
                            
                            @error('professional_description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('business-info') }}" class="btn btn-secondary">Previous</a>
                            <button type="submit" class="btn btn-primary">Next</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Why Join Us Section -->
    <div class="container mt-5 mb-5">
        <h3 class="text-center mb-4">Why Join Us?</h3>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Large Customer Base</h5>
                    <p class="text-muted">Access to thousands of potential customers actively looking for vehicles</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h5>Professional Recognition</h5>
                    <p class="text-muted">Get verified status and build your reputation in our trusted network</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Marketing Tools</h5>
                    <p class="text-muted">Advanced tools to showcase your inventory and connect with buyers</p>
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
    <script src="{{ asset('frontend/assets/js/script.js') }}"></script>
</body>
</html>
