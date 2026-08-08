<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $shop->shop_name }} - Auto Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/styless.css') }}">
</head>
<body>
@include('frontend.partials.header')

<div class="container py-5">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('frontend.shops.index') }}">Shops</a></li>
      <li class="breadcrumb-item active">{{ $shop->shop_name }}</li>
    </ol>
  </nav>

  <div class="row">
    <div class="col-md-8">
      <div class="card mb-4">
        <img src="{{ $shop->images->first() ? asset('storage/' . $shop->images->first()->path) : 'https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=800&h=400&fit=crop' }}" 
             class="card-img-top" alt="{{ $shop->shop_name }}"
             style="height: 400px; object-fit: cover;">
        <div class="card-body">
          <h1 class="card-title">{{ $shop->shop_name }}</h1>
          <p class="text-muted">{{ $shop->category->name ?? 'Uncategorized' }}</p>
          <p class="card-text">{{ $shop->description }}</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Contact Information</h5>
        </div>
        <div class="card-body">
          <p><i class="fas fa-user"></i> <strong>Owner:</strong> {{ $shop->owner_name }}</p>
          <p><i class="fas fa-phone"></i> <strong>Phone:</strong> {{ $shop->phone }}</p>
          <p><i class="fas fa-envelope"></i> <strong>Email:</strong> {{ $shop->email }}</p>
          @if($shop->website)
            <p><i class="fas fa-globe"></i> <strong>Website:</strong> <a href="{{ $shop->website }}" target="_blank">{{ $shop->website }}</a></p>
          @endif
          <p><i class="fas fa-map-marker-alt"></i> <strong>Address:</strong><br>
            {{ $shop->street_address }}<br>
            {{ $shop->city }}, {{ $shop->state }} {{ $shop->zip_code }}</p>
          <p><i class="fas fa-briefcase"></i> <strong>Years in Business:</strong> {{ $shop->years_in_business }}+ years</p>
        </div>
      </div>

      <div class="card">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">Business Hours</h5>
        </div>
        <div class="card-body">
          <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
          <p><strong>Saturday:</strong> 9:00 AM - 4:00 PM</p>
          <p><strong>Sunday:</strong> Closed</p>
        </div>
      </div>
    </div>
  </div>

  @if($relatedShops->isNotEmpty())
  <section class="mt-5">
    <h3 class="mb-4">Related Shops</h3>
    <div class="row">
      @foreach($relatedShops as $related)
      <div class="col-md-3">
        <div class="card h-100">
          <img src="https://images.unsplash.com/photo-1560179707-f14e90ef3623?w=300&h=200&fit=crop" 
               class="card-img-top" alt="{{ $related->shop_name }}"
               style="height: 150px; object-fit: cover;">
          <div class="card-body">
            <h6 class="card-title">{{ $related->shop_name }}</h6>
            <p class="card-text small">{{ $related->city }}, {{ $related->state }}</p>
            <a href="{{ route('frontend.shops.show', $related->id) }}" class="btn btn-sm btn-outline-primary">View</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </section>
  @endif
</div>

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
</body>
</html>