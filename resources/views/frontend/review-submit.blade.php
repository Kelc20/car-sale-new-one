<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broker Registration - Review & Submit</title>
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
                    <div class="step completed" data-step="3">
                        <div class="step-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="step-label">Professional Info</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step completed" data-step="4">
                        <div class="step-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="step-label">Documents</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step active" data-step="5">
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
                    <h3 class="card-title mb-4">Review & Submit</h3>
                    
                    <!-- Debug: Show what's in session -->
                    <div class="alert alert-info mb-4">
                        <h6>Session Data Check:</h6>
                        <p>Personal: {{ session('broker_data.personal') ? 'Exists' : 'Missing' }}</p>
                        <p>Business: {{ session('broker_data.business') ? 'Exists' : 'Missing' }}</p>
                        <p>Professional: {{ session('broker_data.professional') ? 'Exists' : 'Missing' }}</p>
                        <p>Documents: {{ session('broker_data.documents') ? 'Exists' : 'Missing' }}</p>
                    </div>
                    
                    <div class="review-section">
                        <!-- Personal Information -->
                        <div class="review-item mb-4 p-3 bg-light rounded">
                            <h5 class="mb-3">Personal Information</h5>
                            <div id="personalReview">
                                @if(session('broker_data.personal'))
                                    <p><strong>Name:</strong> {{ session('broker_data.personal.first_name') }} {{ session('broker_data.personal.last_name') }}</p>
                                    <p><strong>Email:</strong> {{ session('broker_data.personal.email') }}</p>
                                    <p><strong>Phone:</strong> {{ session('broker_data.personal.phone') }}</p>
                                @else
                                    <p class="text-danger">No personal data found in session.</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Business Information -->
                        <div class="review-item mb-4 p-3 bg-light rounded">
                            <h5 class="mb-3">Business Information</h5>
                            <div id="businessReview">
                                @if(session('broker_data.business'))
                                    <p><strong>Company:</strong> {{ session('broker_data.business.company_name') }}</p>
                                    <p><strong>License:</strong> {{ session('broker_data.business.license_number') }}</p>
                                    <p><strong>Address:</strong> {{ session('broker_data.business.business_address') }}</p>
                                    <p><strong>City:</strong> {{ session('broker_data.business.city') }}</p>
                                @else
                                    <p class="text-danger">No business data found in session.</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Professional Details -->
                        <div class="review-item mb-4 p-3 bg-light rounded">
                            <h5 class="mb-3">Professional Details</h5>
                            <div id="professionalReview">
                                @if(session('broker_data.professional'))
                                    <p><strong>Experience:</strong> {{ session('broker_data.professional.years_experience') }}</p>
                                    <p><strong>Specialization:</strong> 
                                        @php
                                            $expType = session('broker_data.professional.experience_type');
                                            $expTypes = [
                                                'car-sales' => 'Car Sales',
                                                'motorcycle-sales' => 'Motorcycle Sales',
                                                'commercial-vehicles' => 'Commercial Vehicles',
                                                'luxury-vehicles' => 'Luxury Vehicles',
                                                'all-vehicles' => 'All Vehicle Types'
                                            ];
                                            echo $expTypes[$expType] ?? $expType;
                                        @endphp
                                    </p>
                                    <p><strong>Description:</strong> {{ session('broker_data.professional.professional_description') }}</p>
                                @else
                                    <p class="text-danger">No professional data found in session.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Uploaded Documents -->
                        <div class="review-item mb-4 p-3 bg-light rounded">
                            <h5 class="mb-3">Uploaded Documents</h5>
                            <div id="documentsReview">
                                @if(session('broker_data.documents'))
                                    <!-- Profile Picture - SIMPLE VERSION -->
                                    @if(session('broker_data.documents.profile_picture_path'))
                                        <p><strong>Profile Picture:</strong> Uploaded ✓</p>
                                        <p class="mb-2"><small>File: {{ basename(session('broker_data.documents.profile_picture_path')) }}</small></p>
                                    @endif
                                    
                                    <p class="{{ session('broker_data.documents.profile_picture_path') ? 'mt-3' : '' }}"><strong>Broker License:</strong> Uploaded ✓</p>
                                    <p class="mb-2"><small>File: {{ basename(session('broker_data.documents.license_document_path')) }}</small></p>
                                    
                                    <p class="mt-3"><strong>Insurance Certificate:</strong> Uploaded ✓</p>
                                    <p class="mb-2"><small>File: {{ basename(session('broker_data.documents.insurance_certificate_path')) }}</small></p>
                                    
                                    <!-- File Preview Links -->
                                    <div class="mt-3">
                                        @if(session('broker_data.documents.profile_picture_path'))
                                            <a href="{{ asset('storage/' . session('broker_data.documents.profile_picture_path')) }}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-image"></i> View Profile Picture
                                            </a>
                                        @endif
                                        
                                        @if(session('broker_data.documents.license_document_path'))
                                            <a href="{{ asset('storage/' . session('broker_data.documents.license_document_path')) }}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-eye"></i> View License
                                            </a>
                                        @endif
                                        
                                        @if(session('broker_data.documents.insurance_certificate_path'))
                                            <a href="{{ asset('storage/' . session('broker_data.documents.insurance_certificate_path')) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View Insurance
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-danger">No documents uploaded.</p>
                                @endif
                            </div>
                        </div>
                    
                    
                        
                    <!-- User Verification Check -->
                            @php
                                // SIMPLE VERSION - Get user from session email
                                $user = \App\Models\User::where('email', session('broker_data.personal.email'))->first();
                                $canSubmit = false;
                                $errorMessage = '';
                                
                                if ($user) {
                                    if ($user->role != 'broker') {
                                        $errorMessage = 'Your account role is not broker. Current role: ' . ($user->role ?? 'not set');
                                    } elseif ($user->status != 'active' && $user->status != 'approved') {
                                        $errorMessage = 'Your account is not active. Status: ' . ($user->status ?? 'not set');
                                    } elseif (empty($user->email_verified_at) && $user->status != 'approved' && $user->status != 'active') {
                                        $errorMessage = 'Please verify your email address.';
                                    } else {
                                        $canSubmit = true;
                                    }
                                } else {
                                    $errorMessage = 'User account not found with email: ' . (session('broker_data.personal.email') ?? '');
                                }
                            @endphp

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('documents') }}" class="btn btn-secondary">Previous</a>
                        
                        @if($canSubmit)
                            <form method="POST" action="{{ route('submit.application') }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg">Submit Application</button>
                            </form>
                        @else
                            <div class="alert alert-danger">
                                <p class="mb-0"><strong>Cannot Submit Application:</strong> {{ $errorMessage }}</p>
                                <p class="mb-0 mt-1 small">Please contact administrator or complete your user registration.</p>
                            </div>
                        @endif
                    </div>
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
