<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Broker Vehicle Listings - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/broker_listings_page.css') }}">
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
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" onclick="goToHome()">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('brokers') }}">Brokers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Vehicle Listings</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Broker Vehicle Listings</h1>
            <p class="hero-subtitle">Premium vehicles from certified automotive brokers</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Category</label>
                    <select class="filter-select" id="categoryFilter" onchange="applyFilters()">
                        <option value="">All Category</option>
                        <option value="cars">Cars</option>
                        <option value="motorcycles">Motorcycles</option>
                        <option value="trucks">Trucks</option>
                        <option value="vans">Vans</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Broker</label>
                    <select class="filter-select" id="brokerFilter" onchange="applyFilters()">
                        <option value="">All Broker</option>
                        <option value="premium-auto">Premium Auto</option>
                        <option value="elite-motors">Elite Motors</option>
                        <option value="luxury-cars">Luxury Cars</option>
                        <option value="auto-experts">Auto Experts</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Sort By</label>
                    <select class="filter-select" id="sortFilter" onchange="applyFilters()">
                        <option value="newest">Newest First</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="year-new">Year: Newest</option>
                        <option value="year-old">Year: Oldest</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Listings Section -->
    <section class="listings-section">
        <div class="container">
            <div class="listings-grid" id="listingsGrid">
                <!-- Listing Card 1 -->
                <div class="listing-card" data-category="cars" data-broker="premium-auto" data-price="47500000" data-year="2021">
                    <div style="position: relative;">
                        <img src="https://images.unsplash.com/photo-1617654112368-307921291f42?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="BMW X5" class="listing-image">
                        <div class="listing-badge">Premium</div>
                    </div>
                    <div class="listing-content">
                        <h3 class="listing-title">2021 BMW X5 xDrive40 - Premium Package</h3>
                        <div class="listing-price">Rs 47,500,000</div>
                        <div class="listing-details">
                            <div class="listing-detail">
                                <i class="fas fa-calendar"></i>
                                <span>2021</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>25,000 km</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-gas-pump"></i>
                                <span>Petrol</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-cog"></i>
                                <span>Automatic</span>
                            </div>
                        </div>
                        <p class="listing-description">
                            Immaculate BMW X5 with premium package. One owner, full service history.
                        </p>
                        <div class="listing-footer">
                            <div class="broker-info">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Broker" class="broker-avatar">
                                <span>Premium Auto</span>
                            </div>
                            <a href="#" class="view-details-btn" onclick="viewDetails('bmw-x5-2021')">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Listing Card 2 -->
                <div class="listing-card" data-category="cars" data-broker="premium-auto" data-price="47500000" data-year="2021">
                    <div style="position: relative;">
                        <img src="https://images.unsplash.com/photo-1617654112368-307921291f42?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="BMW X5" class="listing-image">
                        <div class="listing-badge">Premium</div>
                    </div>
                    <div class="listing-content">
                        <h3 class="listing-title">2021 BMW X5 xDrive40 - Premium Package</h3>
                        <div class="listing-price">Rs 47,500,000</div>
                        <div class="listing-details">
                            <div class="listing-detail">
                                <i class="fas fa-calendar"></i>
                                <span>2021</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>25,000 km</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-gas-pump"></i>
                                <span>Petrol</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-cog"></i>
                                <span>Automatic</span>
                            </div>
                        </div>
                        <p class="listing-description">
                            Immaculate BMW X5 with premium package. One owner, full service history.
                        </p>
                        <div class="listing-footer">
                            <div class="broker-info">
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Broker" class="broker-avatar">
                                <span>Premium Auto</span>
                            </div>
                            <a href="#" class="view-details-btn" onclick="viewDetails('bmw-x5-2021-2')">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Listing Card 3 -->
                <div class="listing-card" data-category="cars" data-broker="elite-motors" data-price="47500000" data-year="2021">
                    <div style="position: relative;">
                        <img src="https://images.unsplash.com/photo-1617654112368-307921291f42?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="BMW X5" class="listing-image">
                        <div class="listing-badge">Premium</div>
                    </div>
                    <div class="listing-content">
                        <h3 class="listing-title">2021 BMW X5 xDrive40 - Premium Package</h3>
                        <div class="listing-price">Rs 47,500,000</div>
                        <div class="listing-details">
                            <div class="listing-detail">
                                <i class="fas fa-calendar"></i>
                                <span>2021</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>25,000 km</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-gas-pump"></i>
                                <span>Petrol</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-cog"></i>
                                <span>Automatic</span>
                            </div>
                        </div>
                        <p class="listing-description">
                            Immaculate BMW X5 with premium package. One owner, full service history.
                        </p>
                        <div class="listing-footer">
                            <div class="broker-info">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Broker" class="broker-avatar">
                                <span>Elite Motors</span>
                            </div>
                            <a href="#" class="view-details-btn" onclick="viewDetails('bmw-x5-2021-3')">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Listing Card 4 -->
                <div class="listing-card" data-category="cars" data-broker="luxury-cars" data-price="47500000" data-year="2021">
                    <div style="position: relative;">
                        <img src="https://images.unsplash.com/photo-1617654112368-307921291f42?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="BMW X5" class="listing-image">
                        <div class="listing-badge">Premium</div>
                    </div>
                    <div class="listing-content">
                        <h3 class="listing-title">2021 BMW X5 xDrive40 - Premium Package</h3>
                        <div class="listing-price">Rs 47,500,000</div>
                        <div class="listing-details">
                            <div class="listing-detail">
                                <i class="fas fa-calendar"></i>
                                <span>2021</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>25,000 km</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-gas-pump"></i>
                                <span>Petrol</span>
                            </div>
                            <div class="listing-detail">
                                <i class="fas fa-cog"></i>
                                <span>Automatic</span>
                            </div>
                        </div>
                        <p class="listing-description">
                            Immaculate BMW X5 with premium package. One owner, full service history.
                        </p>
                        <div class="listing-footer">
                            <div class="broker-info">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b332c2c2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Broker" class="broker-avatar">
                                <span>Luxury Cars</span>
                            </div>
                            <a href="#" class="view-details-btn" onclick="viewDetails('bmw-x5-2021-4')">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-section">
                <a href="#" class="pagination-btn disabled" onclick="changePage('prev')">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <a href="#" class="pagination-btn active" onclick="goToPage(1)">1</a>
                <a href="#" class="pagination-btn" onclick="goToPage(2)">2</a>
                <a href="#" class="pagination-btn" onclick="goToPage(3)">3</a>
                <a href="#" class="pagination-btn" onclick="goToPage(4)">4</a>
                <a href="#" class="pagination-btn" onclick="goToPage(5)">5</a>
                <a href="#" class="pagination-btn" onclick="changePage('next')">
                    <i class="fas fa-chevron-right"></i>
                </a>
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

    <!-- Added smooth 3D animation JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll-triggered animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe listing cards
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.listing-card');
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                observer.observe(card);
            });

            // Filter section animation
            const filterSection = document.querySelector('.filter-section');
            if (filterSection) {
                filterSection.style.opacity = '0';
                filterSection.style.transform = 'translateY(-20px)';
                filterSection.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                setTimeout(() => {
                    filterSection.style.opacity = '1';
                    filterSection.style.transform = 'translateY(0)';
                }, 300);
            }
        });

        // Ripple effect on buttons
        document.querySelectorAll('.view-details-btn, .pagination-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple-effect');

                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);

                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Existing functions
        function goToHome() {
            window.location.href = 'index.html';
        }

        function applyFilters() {
            const category = document.getElementById('categoryFilter').value;
            const broker = document.getElementById('brokerFilter').value;
            const sort = document.getElementById('sortFilter').value;
            
            console.log('Filters applied:', { category, broker, sort });
        }

        function viewDetails(id) {
            console.log('Viewing details for:', id);
            return false;
        }

        function changePage(direction) {
            console.log('Changing page:', direction);
            return false;
        }

        function goToPage(page) {
            console.log('Going to page:', page);
            return false;
        }
    </script>
</body>
</html>
