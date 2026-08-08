<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Events - Car Valuation Tool</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/events.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
@include('frontend.partials.header')

<!-- Breadcrumb -->
<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Events</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container-fluid">
        <h1>Vehicle Events</h1>
        <p>Discover and join exciting automotive events</p>
    </div>
</section>

<!-- Tabs Section -->
<div class="container-fluid tabs-section mt-4">
    <div class="d-flex justify-content-between align-items-center w-100">
        <!-- Tabs -->
        <ul class="nav nav-tabs" id="eventTabs">
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'all' ? 'active' : '' }}" 
                   href="{{ route('events', ['tab' => 'all']) }}">
                    All <span class="badge bg-secondary ms-1">{{ $allCount }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'live' ? 'active' : '' }}" 
                   href="{{ route('events', ['tab' => 'live']) }}">
                    Live <span class="badge bg-success ms-1">{{ $liveCount }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'upcoming' ? 'active' : '' }}" 
                   href="{{ route('events', ['tab' => 'upcoming']) }}">
                    Upcoming <span class="badge bg-warning ms-1">{{ $upcomingCount }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'past' ? 'active' : '' }}" 
                   href="{{ route('events', ['tab' => 'past']) }}">
                    Past <span class="badge bg-secondary ms-1">{{ $pastCount }}</span>
                </a>
            </li>
        </ul>

        <!-- Search -->
        <div class="search-container">
            <input type="text" 
                   id="eventSearch" 
                   class="search-input" 
                   placeholder="Search events..." 
                   value="{{ request('search') }}">
            <button class="search-btn" onclick="searchEvents()">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('events', ['tab' => $tab]) }}" class="clear-search-btn" title="Clear search">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Events Cards Section -->
<section class="events-section container-fluid">
    <div class="row">
        @forelse($events as $event)
            @php
                $eventDate = \Carbon\Carbon::parse($event->event_date);
                $isLive = $eventDate->isToday();
                $isUpcoming = $eventDate->isFuture();
                $isPast = $eventDate->isPast() && !$isLive;
                
                // Get registered count
                $registeredCount = $event->applications ? $event->applications->count() : 0;
                $spotsAvailable = $event->max_people - $registeredCount;
            @endphp

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="event-card">
                    <div class="event-image">
                        @if($event->images && $event->images->count() > 0)
                            <img src="{{ asset('storage/'.$event->images->first()->path) }}" alt="{{ $event->title }}">
                        @else
                            <img src="{{ asset('frontend/assets/img/default-event.jpg') }}" alt="{{ $event->title }}">
                        @endif
                        
                      <button class="share-button" 
        onclick="shareEvent(
            '{{ addslashes($event->title) }}', 
            '{{ route('events') }}#event-{{ $event->id }}', 
            '{{ addslashes(strip_tags($event->description)) }}'
        )">
    <i class="fas fa-share-alt"></i>
</button>

                        
                        @if($isLive)
                            <span class="badge-live">Live</span>
                        @elseif($isUpcoming)
                            <span class="badge-upcoming">Upcoming</span>
                        @else
                            <span class="badge-past">Past</span>
                        @endif
                    </div>
                    
                    <div class="event-content">
                        <h5>{{ $event->title }}</h5>
                        <p>{{ Str::limit(strip_tags($event->description), 100) }}</p>
                        <div class="event-details">
                            <div class="detail-item">
                                <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i> {{ date('g:i A', strtotime($event->start_time)) }} - {{ date('g:i A', strtotime($event->end_time)) }}
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-users"></i> {{ $registeredCount }} / {{ $event->max_people }} registered
                            </div>
                        </div>
                    </div>
                    
                    @if($spotsAvailable <= 0)
                        <button class="btn btn-secondary" disabled>
                            Event Full
                        </button>
                    @elseif($isLive)
                        <button class="btn btn-join-live" data-bs-toggle="modal" data-bs-target="#applyModal" 
                            onclick="setEventData('{{ addslashes($event->title) }}', '{{ $event->event_date }}', '{{ addslashes($event->location) }}', {{ $event->id }}, {{ $spotsAvailable }})">
                            <i class="fas fa-play"></i> Join Live Event
                        </button>
                    @elseif($isUpcoming)
                        <button class="btn btn-apply-event" data-bs-toggle="modal" data-bs-target="#applyModal" 
                            onclick="setEventData('{{ addslashes($event->title) }}', '{{ $event->event_date }}', '{{ addslashes($event->location) }}', {{ $event->id }}, {{ $spotsAvailable }})">
                            Apply to Event
                        </button>
                    @else
                        <button class="btn btn-past-event" disabled>
                            Event Ended
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No events available at the moment.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>
    @endif
</section>

<!-- Apply to Event Modal -->
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Apply to Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <!-- Event Info Display -->
                <div class="event-info-display">
                    <p class="event-name" id="modalEventName">Event Name</p>
                    <p class="event-details-text">
                        <span id="modalEventDate">Date</span> • <span id="modalEventLocation">Location</span>
                    </p>
                </div>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Application Form -->
                <form action="{{ route('events.apply') }}" method="POST" id="applyForm">
                    @csrf
                    <input type="hidden" name="event_id" id="eventIdInput">

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" 
                               placeholder="Enter your full name" value="{{ old('full_name') }}" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               placeholder="Enter your email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="Enter your phone number" value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vehicle Interest <span class="text-danger">*</span></label>
                        <select name="vehicle_interest" class="form-select @error('vehicle_interest') is-invalid @enderror" required>
                            <option value="">Select Interest</option>
                            <option value="sedan" {{ old('vehicle_interest') == 'sedan' ? 'selected' : '' }}>Sedan</option>
                            <option value="suv" {{ old('vehicle_interest') == 'suv' ? 'selected' : '' }}>SUV</option>
                            <option value="sports" {{ old('vehicle_interest') == 'sports' ? 'selected' : '' }}>Sports Car</option>
                            <option value="vintage" {{ old('vehicle_interest') == 'vintage' ? 'selected' : '' }}>Vintage/Classic</option>
                            <option value="electric" {{ old('vehicle_interest') == 'electric' ? 'selected' : '' }}>Electric Vehicle</option>
                            <option value="luxury" {{ old('vehicle_interest') == 'luxury' ? 'selected' : '' }}>Luxury</option>
                        </select>
                        @error('vehicle_interest')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-close-modal" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-submit-application">Submit Application</button>
                    </div>
                </form>
            </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('frontend/assets/js/events.js') }}"></script>

</body>
</html>