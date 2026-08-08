<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/about_page.css') }}">
</head>
<body>
  @include('frontend.partials.header')

    <div class="container mt-2 mb-4"> 
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>

            </ol>
        </nav>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">About Us</h1>
            <p class="hero-subtitle">
                We're revolutionizing the automotive industry with our commitment to 
                buyers, sellers, and professionals to provide trusted platform tools to 
                find vehicle automotive experience.
            </p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number">250K+</div>
                        <div class="stat-label">Vehicles Listed</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-smile"></i>
                        </div>
                        <div class="stat-number">150K+</div>
                        <div class="stat-label">Happy Customers</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="stat-number">5K+</div>
                        <div class="stat-label">Certified Brokers</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Years of Experience</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="{{ asset('frontend/assets/img/875bdee95ce483b9da76da19c34347c34bceb46c.jpg') }}" alt="Our Mission" class="mission-image">
                </div>
                <div class="col-lg-6">
                    <h2 class="mission-title">Our Mission</h2>
                    <p class="mission-text">
                        We believe that buying or selling a vehicle should be simple, transparent, and trustworthy. Our mission is to create the most comprehensive platform that connects buyers, sellers, and automotive professionals.
                    </p>
                    <p class="mission-text">
                        We're committed to providing innovative tools, expert advice, and exceptional customer service to make your automotive journey seamless and successful.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="values-title">Our Core Values</h2>
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="value-title">Trust & Security</h3>
                        <p class="value-text">
                            Every transaction on our platform is secured with advanced encryption and verified profiles.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="value-title">Customer First</h3>
                        <p class="value-text">
                            We prioritize our customers' needs and strive to exceed expectations in every interaction.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3 class="value-title">Innovation</h3>
                        <p class="value-text">
                            We constantly evolve and implement cutting-edge technology to enhance user experience.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="value-title">Community</h3>
                        <p class="value-text">
                            Building a strong community of buyers, sellers and professionals working together.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Journey Section -->
    <section class="journey-section">
        <div class="container">
            <h2 class="journey-title">Our Journey</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="journey-text">Founded in 2009 with a simple mission</div>
                    </div>
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="journey-text">Launched professional broker network program</div>
                    </div>
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="journey-text">Reached 100,000 registered users milestone</div>
                    </div>
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="journey-text">Introduced mobile app with enhanced solutions</div>
                    </div>
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="journey-text">Expanded to 35 cities with local service partnerships</div>
                    </div>
                    <div class="journey-item">
                        <div class="journey-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="journey-text">Celebrating over 250,000 successful vehicle transactions</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Join Our Growing Community</h2>
            <p class="cta-text">
                Whether you're buying, selling, or providing professional services, find your 
                trusted partner in our thriving automotive community.
            </p>
            <a href="#" class="cta-btn" onclick="joinCommunity()">Get Started</a>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation Functions
        function goToHome() {
            alert('Navigating to Home page');
        }

        function goToAbout() {
            alert('Already on About page');
        }

        function goToServices() {
            alert('Navigating to Services page');
        }

        function goToBrokers() {
            alert('Navigating to Brokers page');
        }

        function goToLogin() {
            alert('Navigating to Login page');
        }

        function goToRegister() {
            alert('Navigating to Register page');
        }

        function getAdvice() {
            alert('Get Advice feature activated');
        }

        function postAd() {
            alert('Navigating to Post Ad page');
        }

        function joinCommunity() {
            alert('Join Community feature activated');
        }

        // Footer Functions
        function buyVehicles() {
            alert('Navigating to Buy Vehicles page');
        }

        function sellYourVehicle() {
            alert('Navigating to Sell Vehicle page');
        }

        function vehicleReviews() {
            alert('Navigating to Vehicle Reviews page');
        }

        function financing() {
            alert('Navigating to Financing page');
        }

        function insurance() {
            alert('Navigating to Insurance page');
        }

        function goToCategory(category) {
            alert(`Navigating to ${category} category page`);
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // 3D Card Tilt Effect for Stat Cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });
        });

        // 3D Card Tilt Effect for Value Cards
        document.querySelectorAll('.value-card').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 12;
                const rotateY = (centerX - x) / 12;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(15px)`;
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });
        });

        // Scroll Animation Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe elements for animations
        document.querySelectorAll('.stat-card, .value-card, .journey-item').forEach(el => {
            observer.observe(el);
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.cta-btn, .btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
    </script>
</body>
</html>
