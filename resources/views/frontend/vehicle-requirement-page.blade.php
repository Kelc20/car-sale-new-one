<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Requirement - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/vehicle_requirement_page.css') }}" />
    <style>
 


    </style>
</head>
<body>
    <!-- Header -->
 @include('frontend.partials.header')


    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" onclick=>Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buyer Requirement</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="form-container">
                <h1 class="page-title">Post Your Requirement</h1>
                
                <form id="requirementForm">
                    @csrf
                    <!-- Vehicle Information Section -->
                    <div class="mb-4">
                        <h3 class="section-title">Vehicle Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Title <span class="required">*</span></label>
                                    <input type="text" class="form-control" placeholder="Looking for a Honda Civic..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mileage <span class="required">*</span></label>
                                    <input type="number" class="form-control" placeholder="50000" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Category <span class="required">*</span></label>
                                    <select class="form-select" required>
                                        <option value="">Select Category</option>
                                        <option value="cars">Cars</option>
                                        <option value="motorcycles">Motorcycles</option>
                                        <option value="trucks">Trucks</option>
                                        <option value="buses">Buses</option>
                                        <option value="vans">Vans</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Subcategories</label>
                                    <select class="form-select">
                                        <option value="">Select Subcategories</option>
                                        <option value="sedan">Sedan</option>
                                        <option value="hatchback">Hatchback</option>
                                        <option value="suv">SUV</option>
                                        <option value="coupe">Coupe</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Brand</label>
                                    <input type="text" class="form-control" placeholder="Looking for a Honda Civic...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Model</label>
                                    <input type="text" class="form-control" placeholder="Camry">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Condition <span class="required">*</span></label>
                                    <select class="form-select" required>
                                        <option value="">Select Condition</option>
                                        <option value="new">New</option>
                                        <option value="used">Used</option>
                                        <option value="certified">Certified Pre-owned</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control" placeholder="City">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Year Range</label>
                                    <div class="year-range">
                                        <input type="number" class="form-control" placeholder="From" min="1990" max="2024">
                                        <span>To</span>
                                        <input type="number" class="form-control" placeholder="To" min="1990" max="2024">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Budget Range <span class="required">*</span></label>
                                    <div class="budget-range">
                                        <input type="number" class="form-control" placeholder="Min" required>
                                        <span>Max</span>
                                        <input type="number" class="form-control" placeholder="Max" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="mb-4">
                        <h3 class="section-title">Description</h3>
                        <div class="form-group">
                            <textarea class="form-control description-textarea" placeholder="Describe what you are looking for in detail"></textarea>
                        </div>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="mb-4">
                        <h3 class="section-title">Contact Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Your Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="tel" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email Address <span class="required">*</span></label>
                                    <input type="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Location <span class="required">*</span></label>
                                    <input type="text" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Post Requirement</button>
                </form>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation Functions
        function goToHome() {
            alert('Navigating to Home page');
            // window.location.href = 'index.html';
        }

        function goToAbout() {
            alert('Navigating to About page');
            // window.location.href = 'about.html';
        }

        function goToServices() {
            alert('Navigating to Services page');
            // window.location.href = 'services.html';
        }

        function goToBrokers() {
            alert('Navigating to Brokers page');
            // window.location.href = 'brokers.html';
        }

        function goToLogin() {
            alert('Navigating to Login page');
            // window.location.href = 'login.html';
        }

        function goToRegister() {
            alert('Navigating to Register page');
            // window.location.href = 'register.html';
        }

        function getAdvice() {
            alert('Get Advice feature activated');
            // window.location.href = 'advice.html';
        }

        function postAd() {
            alert('Navigating to Post Ad page');
            // window.location.href = 'post-ad.html';
        }

        // Footer Functions
        function buyVehicles() {
            alert('Navigating to Buy Vehicles page');
            // window.location.href = 'buy-vehicles.html';
        }

        function sellYourVehicle() {
            alert('Navigating to Sell Vehicle page');
            // window.location.href = 'sell-vehicle.html';
        }

        function vehicleReviews() {
            alert('Navigating to Vehicle Reviews page');
            // window.location.href = 'reviews.html';
        }

        function financing() {
            alert('Navigating to Financing page');
            // window.location.href = 'financing.html';
        }

        function insurance() {
            alert('Navigating to Insurance page');
            // window.location.href = 'insurance.html';
        }

        function goToCategory(category) {
            alert(`Navigating to ${category} category page`);
            // window.location.href = `category-${category}.html`;
        }

        // Form Submission
        document.getElementById('requirementForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            
            // Validate required fields
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#28a745';
                }
            });
            
            if (isValid) {
                alert('Requirement posted successfully! We will contact you soon.');
                this.reset();
                // Here you would normally send the data to your server
                console.log('Form data:', data);
            } else {
                alert('Please fill in all required fields.');
            }
        });

        // Form validation on input
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (this.value.trim()) {
                    this.style.borderColor = '#28a745';
                } else {
                    this.style.borderColor = '#dc3545';
                }
            });
        });

        // Reset border color on focus
        document.querySelectorAll('input, select').forEach(field => {
            field.addEventListener('focus', function() {
                this.style.borderColor = '#007bff';
            });
        });
    </script>
</body>
</html>