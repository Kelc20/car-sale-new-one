<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Valuation Tool</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/car_valuation.css') }}">
</head>
<body>

@include('frontend.partials.header')

  <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" >Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Valuation</li>
                </ol>
            </nav>
        </div>
    </div>
  
    <!-- Hero Section -->
    <section class="hero-section text-white text-center py-5">
        <div class="container">
            <h1 class="display-4 fw-bold mb-2">Car Valuation Tool</h1>
            <p class="lead">Get an accurate estimate of your vehicle's market value</p>
        </div>
    </section>

    <!-- Main Form Section -->
    <section class="form-section py-5">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h3 class="mb-4">Tell us about your car</h3>
                    
                    <!-- I want to section -->
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-3">I want to</label>
                        <div class="row">
                            <div class="col-md-6">
                                <button class="btn btn-outline-primary w-100 py-3" id="buyBtn" onclick="selectOption('buy')">
                                    <i class="fas fa-car me-2"></i>Buy a Car
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-outline-primary w-100 py-3" id="sellBtn" onclick="selectOption('sell')">
                                    <i class="fas fa-car me-2"></i>Sell My Car
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <form id="valuationForm">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year</label>
                                    <select class="form-select" id="year">
                                        <option>Select year</option>
                                        <option>2024</option>
                                        <option>2023</option>
                                        <option>2022</option>
                                        <option>2021</option>
                                        <option>2020</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="model" class="form-label">Model</label>
                                    <input type="text" class="form-control" id="model" placeholder="Corry">
                                </div>

                                <div class="mb-3">
                                    <label for="bodyType" class="form-label">Body type</label>
                                    <select class="form-select" id="bodyType">
                                        <option>Select body type</option>
                                        <option>Sedan</option>
                                        <option>SUV</option>
                                        <option>Hatchback</option>
                                        <option>Coupe</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="fuelType" class="form-label">Fuel type</label>
                                    <select class="form-select" id="fuelType">
                                        <option>Select fuel type</option>
                                        <option>Petrol</option>
                                        <option>Diesel</option>
                                        <option>Hybrid</option>
                                        <option>Electric</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Accident History</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="accident" id="accidentYes" value="yes">
                                        <label class="form-check-label" for="accidentYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="accident" id="accidentNo" value="no">
                                        <label class="form-check-label" for="accidentNo">No</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mileage" class="form-label">Mileage</label>
                                    <input type="text" class="form-control" id="mileage" placeholder="25000">
                                </div>

                                <div class="mb-3">
                                    <label for="condition" class="form-label">Condition</label>
                                    <select class="form-select" id="condition">
                                        <option>Select condition</option>
                                        <option>Excellent</option>
                                        <option>Good</option>
                                        <option>Fair</option>
                                        <option>Poor</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="gearbox" class="form-label">Gearbox</label>
                                    <select class="form-select" id="gearbox">
                                        <option>Select gearbox</option>
                                        <option>Manual</option>
                                        <option>Automatic</option>
                                        <option>CVT</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="engine" class="form-label">Engine</label>
                                    <select class="form-select" id="engine">
                                        <option>Select engine</option>
                                        <option>1.0L</option>
                                        <option>1.5L</option>
                                        <option>2.0L</option>
                                        <option>2.5L</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Full Service History</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="service" id="serviceYes" value="yes">
                                        <label class="form-check-label" for="serviceYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="service" id="serviceNo" value="no">
                                        <label class="form-check-label" for="serviceNo">No</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-4">
                            <a href="#" class="btn btn-primary btn-lg" id="valuationBtn">Get Your Car Valuation</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- What Affects Your Car's Value Section -->
    <section class="affects-section py-5">
        <div class="container">
            <div class="affects-card p-5 text-white">
                <h3 class="mb-4">What Affects Your Car's Value</h3>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Lower mileage means less wear and tear, which usually increases your car's resale value.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>A complete and well-documented service record builds trust and boosts the price.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Both the interior and exterior matter. Dents, scratches, or worn-out upholstery can reduce the value.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Cars that have been in accidents or had major repairs usually drop in value.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Some brands and models hold value longer due to reliability and market demand.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Every car loses value over time — newer models are worth more.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>New factory modifications can lower resale value, while quality upgrades like new tires or batteries can add value.</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i>Special colors (white, black, silver) and modern features (reverse camera, infotainment systems) appeal more buyers.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- How Our Valuation Works Section -->
    <section class="how-works-section py-5 bg-light">
        <div class="container">
            <h3 class="text-center mb-5">How Our Valuation Works</h3>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3">
                                <i class="fas fa-file-alt fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Enter your car details</h5>
                            <p class="card-text">Provide basic information like make, model, year, mileage, and condition. Our system instantly matches it with real market data.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3">
                                <i class="fas fa-tachometer-alt fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">Get an Instant Valuation</h5>
                            <p class="card-text">We analyze live market trends, recent prices, and brand reputation to generate an accurate valuation in seconds.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-box mb-3">
                                <i class="fas fa-chart-line fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">View Your Report & Next Steps</h5>
                            <p class="card-text">See your estimated car value and get personalized recommendations on how to sell or trade in at the right price.</p>
                        </div>
                    </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/assets/js/car_valuation.js') }}"></script>
</body>
</html>