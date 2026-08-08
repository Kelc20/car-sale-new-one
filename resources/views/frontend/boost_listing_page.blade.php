<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boost Your Listing - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/boost_listing_page.css') }}">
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
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" >Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Boost Listing</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Boost Your Listing</h1>
            <p class="hero-subtitle">Get more visibility and sell faster</p>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="container">
            <div class="pricing-cards">
                <!-- Basic Boost -->
                <div class="pricing-card">
                    <h3 class="pricing-title">Basic Boost</h3>
                    <div class="pricing-price">$19</div>
                    <div class="pricing-duration">for 7 days</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Featured in search results</li>
                        <li><i class="fas fa-check"></i> 2x more visibility</li>
                        <li><i class="fas fa-check"></i> Priority placement</li>
                        <li><i class="fas fa-check"></i> Basic analytics</li>
                    </ul>
                    <a href="#" class="pricing-btn" onclick="selectPlan('basic')">Choose Basic Boost</a>
                </div>

                <!-- Premium Boost -->
                <div class="pricing-card featured">
                    <div class="popular-badge">Most Popular</div>
                    <h3 class="pricing-title">Premium Boost</h3>
                    <div class="pricing-price">$39</div>
                    <div class="pricing-duration">for 14 days</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Top of search results</li>
                        <li><i class="fas fa-check"></i> 5x more visibility</li>
                        <li><i class="fas fa-check"></i> Homepage featured section</li>
                        <li><i class="fas fa-check"></i> Advanced analytics</li>
                        <li><i class="fas fa-check"></i> Social media promotion</li>
                        <li><i class="fas fa-check"></i> Email newsletter inclusion</li>
                    </ul>
                    <a href="#" class="pricing-btn premium" onclick="selectPlan('premium')">Choose Premium Boost</a>
                </div>

                <!-- Ultimate Boost -->
                <div class="pricing-card">
                    <h3 class="pricing-title">Ultimate Boost</h3>
                    <div class="pricing-price">$79</div>
                    <div class="pricing-duration">for 30 days</div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Maximum visibility</li>
                        <li><i class="fas fa-check"></i> 10x more exposure</li>
                        <li><i class="fas fa-check"></i> Premium homepage</li>
                        <li><i class="fas fa-check"></i> Detailed analytics dashboard</li>
                        <li><i class="fas fa-check"></i> Multi-platform promotion</li>
                        <li><i class="fas fa-check"></i> Dedicated account manager</li>
                        <li><i class="fas fa-check"></i> Professional photography</li>
                        <li><i class="fas fa-check"></i> SEO optimization</li>
                    </ul>
                    <a href="#" class="pricing-btn" onclick="selectPlan('ultimate')">Choose Premium Boost</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Boost Section -->
    <section class="why-boost-section">
        <div class="container">
            <h2 class="why-boost-title">Why Boost Your Listing?</h2>
            <div class="benefits-row">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h4 class="benefit-title">More Views</h4>
                    <p class="benefit-description">Up to 10x visibility</p>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4 class="benefit-title">Faster Sales</h4>
                    <p class="benefit-description">Sell 3x faster</p>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4 class="benefit-title">Better Reach</h4>
                    <p class="benefit-description">Targeted audience</p>
                </div>
            </div>
        </div>
    </section>
<p>&nbsp;</p>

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

        // Plan Selection
        function selectPlan(planType) {
            let planDetails = {};
            
            switch(planType) {
                case 'basic':
                    planDetails = {
                        name: 'Basic Boost',
                        price: '$19',
                        duration: '7 days',
                        features: ['Featured in search results', '2x more visibility', 'Priority placement', 'Basic analytics']
                    };
                    break;
                case 'premium':
                    planDetails = {
                        name: 'Premium Boost',
                        price: '$39',
                        duration: '14 days',
                        features: ['Top of search results', '5x more visibility', 'Homepage featured section', 'Advanced analytics', 'Social media promotion', 'Email newsletter inclusion']
                    };
                    break;
                case 'ultimate':
                    planDetails = {
                        name: 'Ultimate Boost',
                        price: '$79',
                        duration: '30 days',
                        features: ['Maximum visibility', '10x more exposure', 'Premium homepage', 'Detailed analytics dashboard', 'Multi-platform promotion', 'Dedicated account manager', 'Professional photography', 'SEO optimization']
                    };
                    break;
            }
            
            // Show confirmation modal or redirect to payment
            showPlanConfirmation(planDetails);
        }

        function showPlanConfirmation(planDetails) {
            const confirmation = confirm(
                `You've selected: ${planDetails.name}\n` +
                `Price: ${planDetails.price}\n` +
                `Duration: ${planDetails.duration}\n\n` +
                `Proceed to payment?`
            );
            
            if (confirmation) {
                alert('Redirecting to payment gateway...');
                // window.location.href = `payment.html?plan=${planDetails.name.toLowerCase().replace(' ', '-')}`;
            }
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

        // Smooth scroll animations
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

        // Initialize animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Animate pricing cards
            document.querySelectorAll('.pricing-card').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.transitionDelay = `${index * 0.1}s`;
                observer.observe(card);
            });

            // Animate benefit items
            document.querySelectorAll('.benefit-item').forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                item.style.transitionDelay = `${index * 0.2}s`;
                observer.observe(item);
            });
        });

        // Plan comparison functionality
        function comparePlans() {
            const comparisonData = [
                {
                    feature: 'Duration',
                    basic: '7 days',
                    premium: '14 days',
                    ultimate: '30 days'
                },
                {
                    feature: 'Visibility Boost',
                    basic: '2x',
                    premium: '5x',
                    ultimate: '10x'
                },
                {
                    feature: 'Search Priority',
                    basic: 'Featured',
                    premium: 'Top Results',
                    ultimate: 'Maximum'
                },
                {
                    feature: 'Analytics',
                    basic: 'Basic',
                    premium: 'Advanced',
                    ultimate: 'Detailed Dashboard'
                }
            ];
            
            console.log('Plan Comparison:', comparisonData);
        }

        // FAQ functionality
        function showFAQ() {
            const faqs = [
                {
                    question: 'How does boosting work?',
                    answer: 'Boosting increases your listing visibility by promoting it in search results and featured sections.'
                },
                {
                    question: 'Can I change my boost plan?',
                    answer: 'Yes, you can upgrade your boost plan at any time. The new features will take effect immediately.'
                },
                {
                    question: 'What payment methods do you accept?',
                    answer: 'We accept all major credit cards, PayPal, and bank transfers.'
                },
                {
                    question: 'Can I get a refund?',
                    answer: 'Refunds are available within 48 hours of purchase if no boost benefits have been applied.'
                }
            ];
            
            console.log('Available FAQs:', faqs);
        }

        // Success tracking
        function trackBoostSuccess(planType) {
            // This would integrate with analytics
            console.log(`Boost plan selected: ${planType}`);
            
            // Send data to analytics service
            if (typeof gtag !== 'undefined') {
                gtag('event', 'purchase_intent', {
                    'event_category': 'boost',
                    'event_label': planType,
                    'value': planType === 'basic' ? 19 : planType === 'premium' ? 39 : 79
                });
            }
        }

        // Price calculator
        function calculateROI(planType, currentViews = 100) {
            const multipliers = {
                basic: 2,
                premium: 5,
                ultimate: 10
            };
            
            const expectedViews = currentViews * multipliers[planType];
            const conversionRate = 0.02; // 2% conversion rate
            const expectedInquiries = Math.round(expectedViews * conversionRate);
            
            return {
                expectedViews,
                expectedInquiries,
                boost: multipliers[planType]
            };
        }

        // Auto-select popular plan
        function highlightPopularPlan() {
            const premiumCard = document.querySelector('.pricing-card.featured');
            if (premiumCard) {
                premiumCard.style.boxShadow = '0 0 0 3px rgba(255, 140, 0, 0.3)';
                setTimeout(() => {
                    premiumCard.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
                }, 2000);
            }
        }

        // Call highlight function after page loads
        setTimeout(highlightPopularPlan, 1500);

        // Scroll to pricing section
        function scrollToPricing() {
            document.querySelector('.pricing-section').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Mobile menu optimization

     </script>
</body>
</html>