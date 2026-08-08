<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shop->shop_name }} - Shop Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <style>
        .detail-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            border: 1px solid #f0f0f0;
        }
        
        .detail-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1.2rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #ff6b00;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .detail-title i {
            color: #ff6b00;
            font-size: 1.2rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .info-item {
            margin-bottom: 1rem;
        }
        
        .info-label {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        
        .info-label i {
            color: #ff6b00;
            font-size: 0.9rem;
        }
        
        .info-value {
            font-size: 1rem;
            font-weight: 500;
            color: #333;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .status-banner {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .status-pending {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
        }
        
        .status-approved {
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        
        .status-rejected {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
        }
        
        .status-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .status-pending .status-icon {
            background: #ffe69c;
            color: #856404;
        }
        
        .status-approved .status-icon {
            background: #a3cfbb;
            color: #155724;
        }
        
        .status-rejected .status-icon {
            background: #f1aeb5;
            color: #721c24;
        }
        
        .status-content h5 {
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
        
        .status-content p {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-action i {
            font-size: 1rem;
        }
        
        .btn-orange {
            background: #ff6b00;
            color: white;
            border: none;
        }
        
        .btn-orange:hover {
            background: #e65c00;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-orange {
            color: #ff6b00;
            border: 1px solid #ff6b00;
            background: transparent;
        }
        
        .btn-outline-orange:hover {
            background: #ff6b00;
            color: white;
        }
        
        .timeline {
            margin-top: 1rem;
        }
        
        .timeline-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .timeline-item:last-child {
            border-bottom: none;
        }
        
        .timeline-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff6b00;
        }
        
        .timeline-content {
            flex: 1;
        }
        
        .timeline-content h6 {
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
        
        .timeline-content p {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 0;
        }
        
        .badge-active {
            background: #cce5ff;
            color: #004085;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-expired {
            background: #e2e3e5;
            color: #383d41;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    @include('userdash.partials.sidebar')
        
    <div class="content-area">
        <!-- Breadcrumb -->
        <div class="welcome-banner" style="padding: 1rem 1.5rem;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 style="font-size: 1.5rem; margin-bottom: 0.25rem;">{{ $shop->shop_name }}</h1>
                    <p style="margin-bottom: 0;">
                        <a href="{{ route('user.shops.index') }}" style="color: #ff6b00; text-decoration: none;">My Shops</a> 
                        <i class="bi bi-chevron-right" style="font-size: 0.8rem;"></i> 
                        Shop Details
                    </p>
                </div>
                <a href="{{ route('user.shops.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to Shops
                </a>
            </div>
        </div>

        <!-- Status Banner -->
        <div class="status-banner status-{{ $shop->status }}">
            <div class="status-icon">
                @if($shop->status == 'approved')
                    <i class="bi bi-check-circle-fill"></i>
                @elseif($shop->status == 'pending')
                    <i class="bi bi-hourglass-split"></i>
                @elseif($shop->status == 'rejected')
                    <i class="bi bi-exclamation-triangle-fill"></i>
                @endif
            </div>
            <div class="status-content">
                <h5>Shop Status: {{ ucfirst($shop->status) }}</h5>
                <p>
                    @if($shop->status == 'approved')
                        Your shop is approved and visible to customers.
                        @if($shop->start_date && $shop->end_date)
                            @php
                                $isActive = now() >= $shop->start_date && now() <= $shop->end_date;
                            @endphp
                            @if($isActive)
                                Active until {{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}
                            @else
                                Promotion period ended on {{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}
                            @endif
                        @endif
                    @elseif($shop->status == 'pending')
                        Your shop is pending review by admin. You'll be notified once reviewed.
                    @elseif($shop->status == 'rejected')
                        Your shop was rejected. Please check the details and resubmit.
                    @endif
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons mb-4">
            @if(in_array($shop->status, ['pending', 'rejected']))
                <a href="{{ route('user.shops.edit', $shop->id) }}" class="btn-action btn-orange">
                    <i class="bi bi-pencil-square"></i> Edit Shop
                </a>
            @endif
            
            @if($shop->status == 'approved')
                @php
                    $isActive = $shop->start_date && $shop->end_date && 
                                now() >= $shop->start_date && now() <= $shop->end_date;
                @endphp
                @if(!$isActive)
                    <button class="btn-action btn-orange" onclick="renewShop({{ $shop->id }})">
                        <i class="bi bi-arrow-repeat"></i> Renew Promotion
                    </button>
                @endif
            @endif
            
            <a href="{{ route('frontend.shops.show', $shop->id) }}" class="btn-action btn-outline-orange" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> View Live
            </a>
            
            <button class="btn-action btn-outline-secondary" onclick="shareShop()">
                <i class="bi bi-share"></i> Share
            </button>
        </div>

        <div class="row">
            <!-- Main Details -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-info-circle"></i>
                        Basic Information
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-shop"></i> Shop Name
                            </div>
                            <div class="info-value">{{ $shop->shop_name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-tag"></i> Category
                            </div>
                            <div class="info-value">{{ $shop->category->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-person"></i> Owner Name
                            </div>
                            <div class="info-value">{{ $shop->owner_name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-briefcase"></i> Years in Business
                            </div>
                            <div class="info-value">{{ $shop->years_in_business }} years</div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-telephone"></i>
                        Contact Information
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-envelope"></i> Email
                            </div>
                            <div class="info-value">{{ $shop->email }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-telephone"></i> Phone
                            </div>
                            <div class="info-value">{{ $shop->phone }}</div>
                        </div>
                        @if($shop->website)
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-globe"></i> Website
                            </div>
                            <div class="info-value">
                                <a href="{{ $shop->website }}" target="_blank">{{ $shop->website }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Address Information -->
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-geo-alt"></i>
                        Address
                    </h5>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-house-door"></i> Street Address
                            </div>
                            <div class="info-value">{{ $shop->street_address }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-building"></i> City
                            </div>
                            <div class="info-value">{{ $shop->city }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-map"></i> State
                            </div>
                            <div class="info-value">{{ $shop->state }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-mailbox"></i> ZIP Code
                            </div>
                            <div class="info-value">{{ $shop->zip_code }}</div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-card-text"></i>
                        Description
                    </h5>
                    <div class="info-value" style="background: transparent; padding: 0; white-space: pre-line;">
                        {{ $shop->description }}
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Payment Details -->
                @if($shop->payment)
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-credit-card"></i>
                        Payment Details
                    </h5>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-cash"></i> Amount
                        </div>
                        <div class="info-value">Rs {{ number_format($shop->payment->amount, 2) }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-calendar-week"></i> Duration
                        </div>
                        <div class="info-value">{{ $shop->payment->duration_days ?? 'N/A' }} days</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-check-circle"></i> Payment Status
                        </div>
                        <div class="info-value">
                            <span class="badge bg-{{ $shop->payment->status == 'approved' ? 'success' : ($shop->payment->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($shop->payment->status) }}
                            </span>
                        </div>
                    </div>
                    
                    @if(isset($paymentSlip) && $paymentSlip)
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-file-earmark"></i> Payment Slip
                        </div>
                        <div class="info-value">
                            <a href="{{ asset('storage/' . $paymentSlip->path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> View Slip
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Promotion Period -->
                @if($shop->start_date && $shop->end_date)
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-calendar-check"></i>
                        Promotion Period
                    </h5>
                    
                    @php
                        $isActive = now() >= $shop->start_date && now() <= $shop->end_date;
                    @endphp
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-play-circle"></i> Start Date
                        </div>
                        <div class="info-value">{{ \Carbon\Carbon::parse($shop->start_date)->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-stop-circle"></i> End Date
                        </div>
                        <div class="info-value">{{ \Carbon\Carbon::parse($shop->end_date)->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-activity"></i> Status
                        </div>
                        <div class="info-value">
                            @if($isActive)
                                <span class="badge-active">
                                    <i class="bi bi-check-circle-fill"></i> Active
                                </span>
                            @else
                                <span class="badge-expired">
                                    <i class="bi bi-exclamation-circle"></i> Expired
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline -->
                <div class="detail-card">
                    <h5 class="detail-title">
                        <i class="bi bi-clock-history"></i>
                        Timeline
                    </h5>
                    
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="bi bi-plus-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Created</h6>
                                <p>{{ $shop->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        
                        @if($shop->updated_at != $shop->created_at)
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="bi bi-pencil"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Last Updated</h6>
                                <p>{{ $shop->updated_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($shop->status == 'approved' && $shop->updated_at)
                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Approved</h6>
                                <p>{{ $shop->updated_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
    
    <script>
        function shareShop() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $shop->shop_name }}',
                    text: 'Check out this shop on Auto Service',
                    url: '{{ route('frontend.shops.show', $shop->id) }}'
                }).catch(console.error);
            } else {
                // Fallback
                navigator.clipboard.writeText('{{ route('frontend.shops.show', $shop->id) }}');
                alert('Link copied to clipboard!');
            }
        }
        
        function renewShop(shopId) {
            if (confirm('Would you like to renew this shop promotion?')) {
                window.location.href = `/shops/${shopId}/renew`;
            }
        }
    </script>
</body>
</html>