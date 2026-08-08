<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/contact_page.css') }}">
</head>
<body>
@include('frontend.partials.header')


    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" >Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Contact Us</h1>
            <p class="hero-subtitle">
                We're here to help you with all your vehicle marketplace needs
            </p>
        </div>
    </section>

    <!-- Contact Methods -->
    <section class="contact-methods">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Phone Support</h4>
                        <p>Speak directly with our support team</p>
                        <a href="tel:+94703654509" class="contact-link">+1 (555) 123-4567</a>
                        <div class="contact-availability">24/7 available</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email Support</h4>
                        <p>Send us an email and we'll respond quickly</p>
                        <a href="mailto:support@gmail.com" class="contact-link">support@gmail.com</a>
                        <div class="contact-availability">Response within 24 hours</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4>Live Chat</h4>
                        <p>Chat with our team in real time</p>
                        <a href="https://wa.me/94703654509?text=Hello!%20I%20want%20to%20chat%20about%20vehicles." target="_blank" class="contact-link">
    Available on website
</a>

                        <div class="contact-availability">Mon-Fri, 9 AM - 6 PM</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>Technical Support</h4>
                        <p>Get help with technical issues and features</p>
                        <a href="mailto:tech@gmail.com" class="contact-link">tech@gmail.com</a>
                        <div class="contact-availability">24/7 available</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="main-content">
        <div class="container">
            <div class="row">
                <!-- Success message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="content-card">
                        <h2 class="section-title">Personal Information</h2>
                     <form action="{{ route('contact.send') }}" method="POST" id="contactForm">
    @csrf

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-control">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="form-label">Category <span class="required">*</span></label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="general">General Inquiry</option>
                    <option value="technical">Technical Support</option>
                    <option value="billing">Billing</option>
                    <option value="partnership">Partnership</option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Subject <span class="required">*</span></label>
        <input type="text" name="subject" class="form-control" required>
    </div>

    <div class="form-group">
        <label class="form-label">Message <span class="required">*</span></label>
        <textarea name="message" class="form-control message-textarea" required></textarea>
    </div>

    <button type="submit" class="submit-btn">Send Message</button>
</form>

                    </div>
                </div>
                

                <!-- Contact Information -->
                <div class="col-lg-4">
                    <div class="content-card">
                        <h3 class="section-title blue-section-title">Our Offices</h3>
                        
                        <div class="office-info">
                            <h5>Colombo</h5>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:+94703654509">+94703654509</a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:support@gmail.com">support@gmail.com</a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>123 Auto Street, Car City GCC</span>
                            </div>
                        </div>

                        <div class="office-info" style="margin-top: 30px;">
                            <h5>Colombo</h5>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:+94703654509">+94703654509</a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:support@gmail.com">support@gmail.com</a>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>123 Auto Street, Car City GCC</span>
                            </div>
                        </div>

                        <div style="margin-top: 40px;">
                            <h3 class="section-title blue-section-title">Business Hours</h3>
                            <table class="hours-table">
                                <tr>
                                    <td>Monday - Friday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Saturday</td>
                                    <td>9:00 AM - 4:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Sunday</td>
                                    <td>10:00 AM - 4:00 PM</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="faq-title">Frequently Asked Questions</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I post a vehicle ad?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            <p>To post a vehicle ad, simply click on the "Post Ad" button in the navigation menu, fill out the vehicle details form, upload photos, and submit. Your ad will be reviewed before being published.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I become a certified broker?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Visit our "Brokers" section and complete the multi-step application process. You'll need to provide your license information, insurance details, and undergo verification.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            What payment methods do you accept?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            <p>We accept all major credit cards, PayPal, bank transfers, and financing options through our partner financial institutions.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFAQ(this)">
                            How do I report a suspicious listing?
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-answer">
                            <p>Click the "Report" button on any listing to contact our support team directly. We take such reports seriously and will investigate within 24 hours.</p>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation Functions
        function goToHome() {
            alert('Navigating to Home page');
        }

        function goToAbout() {
            alert('Navigating to About page');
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

        function openLiveChat() {
            alert('Opening live chat...');
        }

        // Form Functions
        function submitContactForm(event) {
            event.preventDefault();
            alert('Form submitted successfully! We will get back to you soon.');
        }

        // FAQ Functions
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('.faq-icon');
            
            element.classList.toggle('active');
            answer.classList.toggle('active');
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

        // Scroll Animation Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animated elements with stagger
        document.querySelectorAll('.contact-card').forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            observer.observe(el);
        });

        document.querySelectorAll('.content-card, .faq-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.submit-btn, .btn, .email-subscription button').forEach(button => {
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

        // Form input focus animations
        document.querySelectorAll('.form-control, .form-select').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
                const label = this.parentElement.querySelector('.form-label');
                if (label) {
                    label.style.color = '#17a2b8';
                }
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
                const label = this.parentElement.querySelector('.form-label');
                if (label) {
                    label.style.color = '#333';
                }
            });
        });

        // Animate hero section on load
        window.addEventListener('load', function() {
            const heroTitle = document.querySelector('.hero-title');
            const heroSubtitle = document.querySelector('.hero-subtitle');
            
            if (heroTitle) {
                heroTitle.style.opacity = '0';
                heroTitle.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    heroTitle.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                    heroTitle.style.opacity = '1';
                    heroTitle.style.transform = 'translateY(0)';
                }, 100);
            }
            
            if (heroSubtitle) {
                heroSubtitle.style.opacity = '0';
                heroSubtitle.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    heroSubtitle.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                    heroSubtitle.style.opacity = '1';
                    heroSubtitle.style.transform = 'translateY(0)';
                }, 300);
            }
        });
    </script>
</body>
</html>
