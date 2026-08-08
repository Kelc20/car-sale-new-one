<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Broker Platform</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/FindBroker.css') }}" >

</head>
<body>
@include('frontend.partials.header')

    <!-- Added breadcrumb section -->
    
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" >Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Find Broke</li>
                </ol>
            </nav>
        </div>
    </div>
    

    <!-- Hero Section -->
    <section class="hero-section" id="home" style="margin-bottom: 3rem;">
        <div class="container">
            <h1>Find Certified Vehicle Brokers</h1>
            <p>Connect with certified professionals for expert vehicle transactions</p>
        </div>
    </section>

    <!-- Green Banner -->
    <section class="green-banner" style="margin: 2rem 0; border-radius: 15px; overflow: hidden;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2>GREEN DRIVING<br>MADE AFFORDABLE</h2>
                    <p>Get tailor-made financial solutions &<br>power your Electric Vehicle dream today!</p>
                    <a href="#explore" class="btn">EXPLORE DETAILS <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-item" style="background: linear-gradient(135deg, #f8f9ff, #e3f2fd); border-radius: 15px; box-shadow: 0 4px 15px rgba(30, 144, 255, 0.1); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <span class="stat-number" style="background: linear-gradient(135deg, var(--primary-blue), #4da6ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">500+</span>
                        <div class="stat-label" style="font-weight: 600;">Verified Brokers</div>
                        <div style="width: 50px; height: 3px; background: var(--primary-blue); margin: 1rem auto; border-radius: 2px;"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item" style="background: linear-gradient(135deg, #f8f9ff, #e3f2fd); border-radius: 15px; box-shadow: 0 4px 15px rgba(30, 144, 255, 0.1); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <span class="stat-number" style="background: linear-gradient(135deg, var(--primary-blue), #4da6ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">50K+</span>
                        <div class="stat-label" style="font-weight: 600;">Successful Transactions</div>
                        <div style="width: 50px; height: 3px; background: var(--primary-blue); margin: 1rem auto; border-radius: 2px;"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item" style="background: linear-gradient(135deg, #f8f9ff, #e3f2fd); border-radius: 15px; box-shadow: 0 4px 15px rgba(30, 144, 255, 0.1); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <span class="stat-number" style="background: linear-gradient(135deg, var(--primary-blue), #4da6ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">4.8</span>
                        <div class="stat-label" style="font-weight: 600;">Average Rating</div>
                        <div style="width: 50px; height: 3px; background: var(--primary-blue); margin: 1rem auto; border-radius: 2px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brokers Section -->
    <section class="brokers-section" id="brokers">
    <div class="container">
        <div class="row">
            @forelse($brokers as $broker)
            <div class="col-lg-6 col-md-6 mb-4">
                <div class="broker-card">
                    <!-- Profile Picture -->
                    @if($broker->profilePicture)
                        <img src="{{ asset('storage/' . $broker->profilePicture->path) }}" 
                             alt="{{ $broker->first_name }} {{ $broker->last_name }}" 
                             class="broker-avatar">
                    @else
                        <img src="{{ asset('frontend/assets/img/5aab5459786b226d5d70e39a1dfa0e817fee1e4d.jpg') }}" 
                             alt="{{ $broker->first_name }} {{ $broker->last_name }}" 
                             class="broker-avatar">
                    @endif
                    
                    <div class="broker-name">{{ $broker->first_name }} {{ $broker->last_name }}</div>
                    
                    <div class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= 4) <!-- Assuming 4.8 rating -->
                                <i class="fas fa-star"></i>
                            @else
                                <i class="fas fa-star-half-alt"></i>
                            @endif
                        @endfor
                        <span class="ms-2">4.8 (127 Reviews)</span>
                    </div>
                    
                    <p class="text-muted small">{{ $broker->professional_description ?: 'Experienced broker with expertise in vehicle sales.' }}</p>
                    
                    <div class="mb-3">
                        <span class="specialization">{{ $broker->experience_type ?: 'Luxury' }} Experience</span><br>
                        @if($broker->years_experience)
                            <span class="specialization">Experience in {{ $broker->years_experience }} Years</span><br>
                        @endif
                        <span class="specialization">Vehicle Sales</span>
                    </div>
                    
                    <div class="contact-info">
                        @if($broker->phone)
                            <i class="fas fa-phone"></i> {{ $broker->phone }}
                            <br>
                        @endif
                        <i class="fas fa-envelope"></i> {{ $broker->email }}
                    </div>
                    
                    <div class="mt-3">
                        <a href="#contact" class="btn btn-primary btn-sm">Contact Broker</a>
                        <a href="{{ route('broker_listing-page') }}" class="btn btn-outline-primary btn-sm">View Listing</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4>No Brokers Available</h4>
                    <p class="text-muted">Check back later for our certified brokers.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<div class="card border-primary mb-2 mx-auto" style="width: 400px;">
    <div class="card-body text-center p-3">
        <i class="bi bi-box-seam h3 text-primary mb-2"></i>
        <h6 class="card-title mb-1 fw-bold">View Packages</h6>
        <p class="card-text text-muted small mb-2">Explore our premium listing packages</p>
        <a href="{{ route('packages.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-eye me-1"></i> View Packages
        </a>
    </div>
</div>

   <!-- Pagination -->
@if($brokers->hasPages())
<section class="pagination-section">
    <div class="container">
        {{ $brokers->links() }}
    </div>
</section>
@endif

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Are You a Vehicle Broker?</h2>
            <p>Join our network of certified professionals and grow your business</p>
            <a href="{{ route('brokerRegister') }}" class="btn btn-primary btn-lg">Join Our Network</a>
        </div>
    </section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Pagination functionality
        let currentPage = 2;
        
        function changePage(page) {
            // Remove active class from all dots
            document.querySelectorAll('.dot').forEach(dot => {
                dot.classList.remove('active');
            });
            
            // Add active class to clicked dot
            document.querySelectorAll('.dot')[page - 1].classList.add('active');
            currentPage = page;
            
            // Here you would typically load new broker data
            console.log('Changed to page:', page);
        }
        
        function nextPage() {
            if (currentPage < 5) {
                changePage(currentPage + 1);
            }
        }
        
        // Smooth scrolling for navigation links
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
        
        // Add hover effects to broker cards
        document.querySelectorAll('.broker-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Contact broker functionality
        document.querySelectorAll('.btn-primary').forEach(btn => {
            if (btn.textContent.includes('Contact Broker')) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert('Contact broker functionality - redirect to contact form');
                });
            }
        });
        
        // View listing functionality
        // View listing functionality
document.querySelectorAll('.btn-outline-primary').forEach(btn => {
    if (btn.textContent.includes('View Listing')) {
        btn.addEventListener('click', function() {
            // Browser will follow the href normally
        });
    }
});

    </script>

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

    
</body>
</html>
