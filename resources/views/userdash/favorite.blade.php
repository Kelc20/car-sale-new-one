<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Favorite Vehicles - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <style>
        /* Your existing styles... */
        .empty-favorites {
            text-align: center;
            padding: 60px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .empty-favorites i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-favorites h3 {
            color: #495057;
            margin-bottom: 10px;
        }
        
        .empty-favorites p {
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .loading-spinner {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
    </style>
</head>
<body>
      @include('userdash.partials.sidebar')


    

       

        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>Favorite Vehicles</h2>
                    <p>
                        @if(isset($favorites))
                            You have {{ $favorites->total() }} vehicles in your favorites list
                        @else
                            Loading your favorites...
                        @endif
                    </p>
                </div>
                <div class="filter-controls">
                    <input type="text" placeholder="Search" class="form-control" id="filterInput">
                    <button class="btn btn-outline-secondary" id="filterBtn">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </div>

            @if(!isset($favorites))
                <!-- Loading State -->
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            @elseif($favorites->isEmpty())
                <!-- Empty State -->
                <div class="empty-favorites">
                    <i class="bi bi-heart"></i>
                    <h3>No Favorite Vehicles Yet</h3>
                    <p>Start adding vehicles to your favorites by clicking the heart icon on vehicle listings</p>
                    <a href="{{ route('allCategory') }}" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Browse Vehicles
                    </a>
                </div>
            @else
                <!-- Favorites Grid -->
                <div class="row g-4" id="favoritesGrid">
                    @foreach($favorites as $favorite)
                        <div class="col-lg-4 col-md-6 favorite-item" data-vehicle-id="{{ $favorite->vehicle->id }}">
                            <div class="vehicle-card favorite-card">
                                <button class="favorite-btn active" 
                                        onclick="toggleFavorite(this, {{ $favorite->vehicle->id }})"
                                        title="Remove from favorites">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                
                                <div class="vehicle-image">
                                    @if($favorite->vehicle->status === 'sold')
                                        <span class="badge-sold">Sold</span>
                                    @endif
                                    
                                    @php 
                                        $image = $favorite->vehicle->images->first(); 
                                    @endphp
                                    
                                    <img src="{{ $image?->path ? asset('storage/' . $image->path) : 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&h=300&fit=crop' }}" 
                                         alt="{{ $favorite->vehicle->title }}">
                                </div>
                                
                                <div class="vehicle-details">
                                    <div class="added-date">
                                        <i class="bi bi-clock"></i> Added {{ $favorite->created_at->diffForHumans() }}
                                    </div>
                                    
                                    <h4>{{ $favorite->vehicle->title }}</h4>
                                    <h3>Rs {{ number_format($favorite->vehicle->price) }}</h3>
                                    
                                    <div class="vehicle-meta">
                                        <span><i class="bi bi-calendar"></i> {{ $favorite->vehicle->year }}</span>
                                        @if($favorite->vehicle->mileage)
                                        <span><i class="bi bi-speedometer2"></i> {{ number_format($favorite->vehicle->mileage) }} km</span>
                                        @endif
                                        <span><i class="bi bi-geo-alt"></i> {{ $favorite->vehicle->contact_location ?? 'Sri Lanka' }}</span>
                                    </div>
                                    
                                    <div class="vehicle-actions">
                                        <a href="{{ route('vehicle.details', $favorite->vehicle->id) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i> View Details
                                        </a>
                                        <button class="btn btn-outline-primary btn-sm" 
                                                onclick="contactSeller({{ $favorite->vehicle->id }})">
                                            <i class="bi bi-chat me-1"></i> Contact
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($favorites->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $favorites->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Contact Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Contact Seller</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="contactForm">
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea class="form-control" id="message" rows="4" placeholder="I'm interested in this vehicle..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="sendMessage()">Send Message</button>
                </div>
            </div>
        </div>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
    
    <script>
        // Your existing JavaScript functions...
        function toggleFavorite(button, vehicleId) {
            button.disabled = true;
            
            fetch('/favorites/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    vehicle_id: vehicleId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'removed') {
                    const card = button.closest('.favorite-item');
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    
                    setTimeout(() => {
                        card.remove();
                        updateFavoritesCount();
                        
                        const favoritesGrid = document.getElementById('favoritesGrid');
                        if (favoritesGrid && favoritesGrid.children.length === 0) {
                            location.reload();
                        }
                    }, 300);
                    
                    showNotification('Removed from favorites', 'info');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Something went wrong!', 'error');
            })
            .finally(() => {
                button.disabled = false;
            });
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 24px;
                background: ${type === 'success' ? '#28a745' : type === 'info' ? '#17a2b8' : '#dc3545'};
                color: white;
                border-radius: 5px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                z-index: 9999;
                animation: slideIn 0.3s ease;
            `;
            notification.innerHTML = `
                <i class="bi ${type === 'success' ? 'bi-check-circle' : type === 'info' ? 'bi-info-circle' : 'bi-exclamation-circle'} me-2"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }

        function updateFavoritesCount() {
            fetch('/favorites/check-status')
                .then(response => response.json())
                .then(data => {
                    const count = data.favorites.length;
                    const countBadge = document.querySelector('.nav-item.active .badge');
                    
                    if (countBadge) {
                        if (count > 0) {
                            countBadge.textContent = count;
                            countBadge.style.display = 'inline';
                        } else {
                            countBadge.style.display = 'none';
                        }
                    }
                });
        }

        document.getElementById('searchFavorites')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.favorite-item');
            
            items.forEach(item => {
                const title = item.querySelector('h4')?.textContent.toLowerCase() || '';
                const price = item.querySelector('h3')?.textContent.toLowerCase() || '';
                
                if (title.includes(searchTerm) || price.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        document.getElementById('mobileToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>