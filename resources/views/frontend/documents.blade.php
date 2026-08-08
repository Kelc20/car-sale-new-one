<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broker Registration - Documents</title>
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
                    <div class="step active" data-step="4">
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
                    
                    <!-- Error Messages -->
                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <h6>Please fix these errors:</h6>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <form id="documentsForm" method="POST" action="{{ route('store.documents') }}" enctype="multipart/form-data">
                           @csrf
    
                        <!-- Hidden fields to track if files exist -->
                        <input type="hidden" name="has_existing_license" value="{{ session('broker_data.documents.license_document_path') ? '1' : '0' }}">
                        <input type="hidden" name="has_existing_insurance" value="{{ session('broker_data.documents.insurance_certificate_path') ? '1' : '0' }}">
                        <input type="hidden" name="has_existing_profile" value="{{ session('broker_data.documents.profile_picture_path') ? '1' : '0' }}">

                    <!-- Profile Picture -->
                    <div class="mb-4">
                        <label for="profilePicture" class="form-label">Profile Picture (Optional)</label>
                        <div class="upload-area" onclick="document.getElementById('profilePicture').click()">
                        <div class="upload-content">
                        <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-1" id="profileText">
                            @if(session('broker_data.documents.profile_picture_path'))
                                Click to replace uploaded file (optional)
                            @else
                                Upload your profile picture
                            @endif
                        </p>
                        <small class="text-muted">JPG, PNG (Max 2MB)</small>
                        </div>
                        <input type="file" id="profilePicture" name="profile_picture" class="d-none" accept=".jpg,.jpeg,.png">
                    </div>
                    <div id="profilePicturePreview" class="mt-2">
                        @if(session('broker_data.documents.profile_picture_path'))
                            <div class="alert alert-light">
                                <i class="fas fa-image text-primary"></i>
                                Current file: {{ basename(session('broker_data.documents.profile_picture_path')) }}
                            </div>
                        @endif
                    </div>
                    @error('profile_picture')
                    <div class="text-danger small">{{ $message }}</div>
                 @enderror
                </div>
    
    <!-- Broker License -->
    <div class="mb-4">
        <label for="brokerLicense" class="form-label">Broker License Document *</label>
        <div class="upload-area" onclick="document.getElementById('brokerLicense').click()">
            <div class="upload-content">
                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-1" id="licenseText">
                    @if(session('broker_data.documents.license_document_path'))
                        Click to replace uploaded file (optional)
                    @else
                        Upload your broker license
                    @endif
                </p>
                <small class="text-muted">PDF, JPG, PNG (Max 5MB)</small>
            </div>
            <input type="file" id="brokerLicense" name="broker_license" class="d-none" 
                   accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <div id="brokerLicensePreview" class="mt-2">
            @if(session('broker_data.documents.license_document_path'))
            <div class="alert alert-light">
                <i class="fas fa-file-pdf text-danger"></i>
                Current file: {{ basename(session('broker_data.documents.license_document_path')) }}
            </div>
            @endif
        </div>
        @error('broker_license')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    
    <!-- Insurance Certificate -->
    <div class="mb-4">
        <label for="insuranceCertificate" class="form-label">Insurance Certificate *</label>
        <div class="upload-area" onclick="document.getElementById('insuranceCertificate').click()">
            <div class="upload-content">
                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-1" id="insuranceText">
                    @if(session('broker_data.documents.insurance_certificate_path'))
                        Click to replace uploaded file (optional)
                    @else
                        Upload your insurance certificate
                    @endif
                </p>
                <small class="text-muted">PDF, JPG, PNG (Max 5MB)</small>
            </div>
            <input type="file" id="insuranceCertificate" name="insurance_certificate" class="d-none" 
                   accept=".pdf,.jpg,.jpeg,.png">
        </div>
        <div id="insuranceCertificatePreview" class="mt-2">
            @if(session('broker_data.documents.insurance_certificate_path'))
            <div class="alert alert-light">
                <i class="fas fa-file-pdf text-danger"></i>
                Current file: {{ basename(session('broker_data.documents.insurance_certificate_path')) }}
            </div>
            @endif
        </div>
        @error('insurance_certificate')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="card-body p-4">
        <h3 class="card-title mb-4">Required Documents</h3>
        
        <!-- Show uploaded files status -->
        @if(session('broker_data.documents.profile_picture_path') || session('broker_data.documents.license_document_path') || session('broker_data.documents.insurance_certificate_path'))
        <div class="alert alert-success mb-4">
            <h6><i class="fas fa-check-circle"></i> Documents Already Uploaded</h6>
            <div class="mt-2">
                @if(session('broker_data.documents.profile_picture_path'))
                <p class="mb-2">
                    <strong>✓ Profile Picture:</strong> Already uploaded
                    <a href="{{ asset('storage/' . session('broker_data.documents.profile_picture_path')) }}" 
                       target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="fas fa-eye"></i> View
                    </a>
                </p>
                @endif
                
                @if(session('broker_data.documents.license_document_path'))
                <p class="mb-2">
                    <strong>✓ Broker License:</strong> Already uploaded
                    <a href="{{ asset('storage/' . session('broker_data.documents.license_document_path')) }}" 
                       target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="fas fa-eye"></i> View
                    </a>
                </p>
                @endif
                
                @if(session('broker_data.documents.insurance_certificate_path'))
                <p class="mb-2">
                    <strong>✓ Insurance Certificate:</strong> Already uploaded
                    <a href="{{ asset('storage/' . session('broker_data.documents.insurance_certificate_path')) }}" 
                       target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="fas fa-eye"></i> View
                    </a>
                </p>
                @endif
                
                <p class="mt-2 mb-0 small">
                    <i class="fas fa-info-circle"></i> Leave file fields empty to keep existing documents.
                </p>
            </div>
        </div>
        @endif
                        
                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('professional-info') }}" class="btn btn-secondary">Previous</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                @if(session('broker_data.documents.license_document_path') && session('broker_data.documents.insurance_certificate_path') && session('broker_data.documents.profile_picture_path'))
                                    Next
                                @else
                                    Next
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const licenseInput = document.getElementById('brokerLicense');
    const insuranceInput = document.getElementById('insuranceCertificate');
    const licenseText = document.getElementById('licenseText');
    const insuranceText = document.getElementById('insuranceText');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('documentsForm');
    
    // Check if files already exist in session
    const hasExistingLicense = {{ session('broker_data.documents.license_document_path') ? 'true' : 'false' }};
    const hasExistingInsurance = {{ session('broker_data.documents.insurance_certificate_path') ? 'true' : 'false' }};
    
    // Show selected file names
    licenseInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            licenseText.textContent = 'Selected: ' + this.files[0].name;
            licenseText.className = 'text-success mb-1 fw-bold';
        } else if (hasExistingLicense) {
            licenseText.textContent = 'Click to replace uploaded file (optional)';
            licenseText.className = 'text-muted mb-1';
        }
    });
    
    insuranceInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            insuranceText.textContent = 'Selected: ' + this.files[0].name;
            insuranceText.className = 'text-success mb-1 fw-bold';
        } else if (hasExistingInsurance) {
            insuranceText.textContent = 'Click to replace uploaded file (optional)';
            insuranceText.className = 'text-muted mb-1';
        }
    });
    
    // Allow form submission even if no files selected (when files already exist)
    form.addEventListener('submit', function(e) {
        // If files exist in session AND no new files selected, allow submission
        if (hasExistingLicense && hasExistingInsurance && 
            licenseInput.files.length === 0 && insuranceInput.files.length === 0) {
            return true; // Allow submission without new files
        }
        
        // Validate if files don't exist
        if (!hasExistingLicense && licenseInput.files.length === 0) {
            e.preventDefault();
            alert('Please upload a Broker License document.');
            licenseInput.click();
            return false;
        }
        
        if (!hasExistingInsurance && insuranceInput.files.length === 0) {
            e.preventDefault();
            alert('Please upload an Insurance Certificate.');
            insuranceInput.click();
            return false;
        }
        
        return true;
    });
});

const profileInput = document.getElementById('profilePicture');
const profileText = document.getElementById('profileText');

profileInput.addEventListener('change', function() {
    if (this.files.length > 0) {
        profileText.textContent = 'Selected: ' + this.files[0].name;
        profileText.className = 'text-success mb-1 fw-bold';
    } else if ({{ session('broker_data.documents.profile_picture_path') ? 'true' : 'false' }}) {
        profileText.textContent = 'Click to replace uploaded file (optional)';
        profileText.className = 'text-muted mb-1';
    }
});


</script>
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
