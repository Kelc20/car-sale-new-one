<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Vehicle Services - Vehicle Broker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/services.css') }}" rel="stylesheet">
    <style>


    </style>
</head>
<body>
@include('frontend.partials.header')
    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Services</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>Professional Vehicle Services</h1>
            <p>Professional Vehicle & Brokerage Services</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="services-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="service-card">
                        <div class="service-icon yellow">
                            <i class="fas fa-car"></i>
                        </div>
                        <h4>Buy a Vehicle</h4>
                        <p class="text-muted mb-3">Get Your Perfect Ride</p>
                        <ul>
                            <li>Find the perfect vehicle for your needs and budget</li>
                            <li>Get financing options and competitive rates</li>
                            <li>Direct contact with sellers</li>
                            <li>Complete vehicle information & images</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-6">
                    <div class="service-card">
                        <div class="service-icon blue">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Sell a Vehicle</h4>
                        <p class="text-muted mb-3">Get Maximum Value</p>
                        <ul>
                            <li>Expert vehicle valuation and pricing</li>
                            <li>Professional marketing and advertising</li>
                            <li>Manage offers from your dashboard</li>
                            <li>Secure payment processing</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-6">
                    <div class="service-card">
                        <div class="service-icon green">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4>Expert Advice</h4>
                        <p class="text-muted mb-3">Professional Consultation</p>
                        <ul>
                            <li>Get detailed advice from certified automotive experts</li>
                            <li>Vehicle inspection and evaluation</li>
                            <li>Pricing and market analysis</li>
                            <li>Online or in-person consultations</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-6">
                    <div class="service-card">
                        <div class="service-icon purple">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Broker Services</h4>
                        <p class="text-muted mb-3">Full Service Brokerage</p>
                        <ul>
                            <li>Get experienced brokers for complete buying or selling</li>
                            <li>End-to-end deal management</li>
                            <li>Negotiation and paperwork handling</li>
                            <li>Market and industry expertise</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <h2>How It Works</h2>
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Choose Your Service</h4>
                        <p>Select the service that best fits your automotive needs and requirements</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Schedule & Meet</h4>
                        <p>Book an appointment with our experts. Meet with our certified automotive professionals</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Get Expert Service</h4>
                        <p>Receive professional service from our certified experts and achieve your goals</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
   <section class="testimonials-section">
    <div class="container">
        <h2 class="text-center mb-5">What Our Customers Say</h2>
        <div class="row">
            @forelse($testimonials as $testimonial)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card h-100 shadow-sm border-0">
                        <div class="testimonial-header d-flex align-items-center mb-3">
                            <div class="testimonial-avatar me-3 bg-warning d-flex align-items-center justify-content-center rounded-circle text-white fw-bold" style="width: 50px; height: 50px;">
                                {{ strtoupper(substr($testimonial->user_name, 0, 1)) }}
                            </div>
                            <div class="testimonial-info">
                                <h5 class="mb-0">{{ $testimonial->user_name }}</h5>
                                <div class="testimonial-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <p class="testimonial-text text-muted italic">"{{ $testimonial->comment }}"</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No Comment Yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Customer Experience Form -->
<section class="experience-section py-5">
    <div class="container">
        <div class="card experience-card mx-auto shadow-sm">
            <h4 class="fw-bold mb-4">Write your Experience</h4>

            <label class="fw-semibold mb-2">Rate your experience</label>
            <div id="experience-rating" class="mb-3">
                <span class="rating-star" data-value="1">★</span>
                <span class="rating-star" data-value="2">★</span>
                <span class="rating-star" data-value="3">★</span>
                <span class="rating-star" data-value="4">★</span>
                <span class="rating-star" data-value="5">★</span>
            </div>

            <label class="fw-semibold mb-2">Comment</label>
            <textarea id="experience-comment" class="form-control mb-4" placeholder="Write your comment..."></textarea>

           <button type="button" onclick="sendExperienceData(event)" id="experienceSaveBtn" class="btn btn-warning px-4">Save</button>
        </div>
    </div>
</section>


    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Get Started?</h2>
            <p>Contact us today to learn more about our services and get a personalized quote.</p>
            <button class="btn btn-cta">Contact Now</button>
        </div>
    </section>
.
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
    let expSelectedRating = 0;

    
    function resetExpStars() {
        document.querySelectorAll('#experience-rating .rating-star').forEach(star => (star.style.color = '#ccc'));
    }

    function setActiveExpStars(rating) {
        resetExpStars();
        const stars = document.querySelectorAll('#experience-rating .rating-star');
        for (let i = 0; i < rating; i++) {
            stars[i].style.color = '#ff9800';
        }
    }

    function highlightExpStars(idx) {
        const stars = document.querySelectorAll('#experience-rating .rating-star');
        for (let i = 0; i <= idx; i++) {
            stars[i].style.color = '#ff9800';
        }
    }

    
    document.querySelectorAll('#experience-rating .rating-star').forEach((star, index) => {
        star.addEventListener('mouseenter', () => {
            resetExpStars();
            highlightExpStars(index);
        });

        star.addEventListener('click', () => {
            expSelectedRating = star.dataset.value;
            setActiveExpStars(expSelectedRating);
        });
    });

    document.getElementById('experience-rating').addEventListener('mouseleave', () => {
        setActiveExpStars(expSelectedRating);
    });

    
    function sendExperienceData(event) {
        event.preventDefault();
        
        const comment = document.getElementById('experience-comment').value;
        const rating = expSelectedRating;

        if (rating == 0 || comment.trim() == "") {
            alert("please provide both rating and comment!");
            return;
        }

        fetch("{{ route('experience.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                rating: rating,
                comment: comment
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.success);
                document.getElementById('experience-comment').value = "";
                expSelectedRating = 0;
                resetExpStars();
            } else {
                alert("Error: " + (data.error || "Error"));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Server Error! ");
        });
    }
</script>

</body>
</html>
