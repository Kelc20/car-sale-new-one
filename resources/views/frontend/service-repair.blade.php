<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Auto Service - Service & Repair</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/styless.css') }}">
</head>
@include('frontend.partials.header')

  <section class="hero-section animate-fade-in">
    <div class="container">
      <h1 class="animate-slide-up">Service & Repair</h1>
      <p class="animate-slide-up" style="animation-delay: 0.2s;">Professional maintenance and repair services</p>
    </div>
  </section>

   
  <section class="search-section animate-fade-in" style="animation-delay: 0.3s;">
    <div class="container">
      <div class="booking-form">
        <h3>Book Your Service</h3>
        <div class="row g-3">
          <div class="col-md-3">
            <select class="form-select">
              <option selected>Service Type</option>
              <option>Oil Change</option>
              <option>Brake Service</option>
              <option>Engine Repair</option>
              <option>Tire Service</option>
              <option>General Maintenance</option>
            </select>
          </div>
          <div class="col-md-3">
            <select class="form-select">
              <option selected>Vehicle Make</option>
              <option>Toyota</option>
              <option>Honda</option>
              <option>Nissan</option>
              <option>BMW</option>
              <option>Mercedes</option>
            </select>
          </div>
          <div class="col-md-3">
            <input type="text" class="form-control" placeholder="mm/dd/yyyy">
          </div>
          <div class="col-md-3">
            <button class="btn btn-primary">Check Availability</button>
          </div>
        </div>
      </div>
    </div>
  </section>
<!-- Top Ads Section -->
    <section class="top-ads-section">
        <div class="container">
            <h2 class="section-title">Top Ads</h2>
            
            <div id="topAdsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="car-card">
                                    <span class="featured-badge">Featured</span>
                                    <img src="https://images.unsplash.com/photo-1571068316344-75bc76f77890?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         alt="Toyota Camry" class="car-card-image">
                                    <div class="car-card-body">
                                        <h5 class="car-title">2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                        <div class="car-price">Rs 47,500,000</div>
                                        <div class="car-meta">
                                            <div><i class="fas fa-calendar"></i>2022</div>
                                            <div><i class="fas fa-tachometer-alt"></i>15,000 mi</div>
                                            <div><i class="fas fa-map-marker-alt"></i>Colombo</div>
                                        </div>
                                        <div class="card-buttons">
                                             <a href="{{ route('car-listing-page') }}" class="btn-view">View Details</a>
                                            <button class="btn-contact">Contact</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="car-card">
                                    <span class="featured-badge">Featured</span>
                                    <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         alt="Toyota Camry" class="car-card-image">
                                    <div class="car-card-body">
                                        <h5 class="car-title">2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                        <div class="car-price">Rs 47,500,000</div>
                                        <div class="car-meta">
                                            <div><i class="fas fa-calendar"></i>2022</div>
                                            <div><i class="fas fa-tachometer-alt"></i>15,000 mi</div>
                                            <div><i class="fas fa-map-marker-alt"></i>Automatic</div>
                                        </div>
                                        <div class="card-buttons">
<a href="{{ route('car-listing-page') }}" class="btn-view">View Details</a>                        
                    <button class="btn-contact">Contact</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="car-card">
                                    <span class="featured-badge">Featured</span>
                                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         alt="Motorcycle" class="car-card-image">
                                    <div class="car-card-body">
                                        <h5 class="car-title">2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                        <div class="car-price">Rs 47,500,000</div>
                                        <div class="car-meta">
                                            <div><i class="fas fa-calendar"></i>2022</div>
                                            <div><i class="fas fa-tachometer-alt"></i>15,000 mi</div>
                                            <div><i class="fas fa-map-marker-alt"></i>Colombo</div>
                                        </div>
                                        <div class="card-buttons">
<a href="{{ route('car-listing-page') }}" class="btn-view">View Details</a>
                                            <button class="btn-contact">Contact</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                                <div class="car-card">
                                    <span class="featured-badge">Featured</span>
                                    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                         alt="Jeep" class="car-card-image">
                                    <div class="car-card-body">
                                        <h5 class="car-title">2022 Toyota Camry LE - Excellent Condition, Low Miles</h5>
                                        <div class="car-price">Rs 47,500,000</div>
                                        <div class="car-meta">
                                            <div><i class="fas fa-calendar"></i>2022</div>
                                            <div><i class="fas fa-tachometer-alt"></i>15,000 mi</div>
                                            <div><i class="fas fa-map-marker-alt"></i>Colombo</div>
                                        </div>
                                        <div class="card-buttons">
<a href="{{ route('car-listing-page') }}" class="btn-view">View Details</a>
                                            <button class="btn-contact">Contact</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#topAdsCarousel" data-bs-slide="prev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#topAdsCarousel" data-bs-slide="next">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>
  <section class="filter-tabs">
    <div class="container">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link active" href="#">All</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Highest Rated</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Most Reviews</a>
        </li>
      </ul>
    </div>
  </section>

  
  <section class="service-cards">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <div class="service-card animate-on-scroll">
            <img src="https://images.unsplash.com/photo-1625047509168-a7026f36de04?w=400&h=200&fit=crop" alt="Auto Repair">
            <div class="service-card-body">
              <h3>Auto Service Center</h3>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
                <span>4.8 (127 Reviews)</span>
              </div>
              <p><i class="fas fa-phone"></i> +94703245989</p>
              <p><i class="fas fa-envelope"></i> support@gmail.com</p>
              <p><i class="fas fa-map-marker-alt"></i> 123 Auto Street, Car City CCC</p>
              <button class="btn btn-primary">Book</button>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card animate-on-scroll" style="animation-delay: 0.1s;">
            <img src="https://images.unsplash.com/photo-1625047509168-a7026f36de04?w=400&h=200&fit=crop" alt="Auto Repair">
            <div class="service-card-body">
              <h3>Auto Service Center</h3>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
                <span>4.8 (127 Reviews)</span>
              </div>
              <p><i class="fas fa-phone"></i> +94703245989</p>
              <p><i class="fas fa-envelope"></i> support@gmail.com</p>
              <p><i class="fas fa-map-marker-alt"></i> 123 Auto Street, Car City CCC</p>
              <button class="btn btn-primary">Book</button>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="service-card animate-on-scroll" style="animation-delay: 0.2s;">
            <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=400&h=200&fit=crop" alt="Auto Repair">
            <div class="service-card-body">
              <h3>Auto Service Center</h3>
              <div class="rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
                <span>4.8 (127 Reviews)</span>
              </div>
              <p><i class="fas fa-phone"></i> +94703245989</p>
              <p><i class="fas fa-envelope"></i> support@gmail.com</p>
              <p><i class="fas fa-map-marker-alt"></i> 123 Auto Street, Car City CCC</p>
              <button class="btn btn-primary">Book</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

 
  <section class="pagination-section">
    <div class="container">
      <button><i class="fas fa-chevron-left"></i></button>
      <button class="active">1</button>
      <button>2</button>
      <button>3</button>
      <button><i class="fas fa-chevron-right"></i></button>
    </div>
  </section>

  
  <section class="map-section animate-on-scroll">
    <div class="container">
      <h2>Find Service Centers Near You</h2>
      <div id="map"></div>
    </div>
  </section>


  <section class="cta-section animate-on-scroll">
    <div class="container">
      <h2>Ready to Get Started?</h2>
      <p>Contact us today to learn more about our services and get a personalized quote</p>
      <button class="btn btn-primary">Get Free Quote</button>
    </div>
  </section>
<div class="my-5"></div>

  <footer>
        <div class="footer-container">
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
  <script src="{{ asset('frontend/assets/js/map.js')}}"></script>
  
  <script>
    // Scroll animation observer
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, observerOptions);

    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
  </script>
</body>
</html>
