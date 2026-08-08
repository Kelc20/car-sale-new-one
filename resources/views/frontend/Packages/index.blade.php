<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages & Pricing | Premium Vehicle Listings</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/FindBroker.css') }}">

   
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #333;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }
        
        /* Header Section */
        .package-header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 80px 0 60px;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }
        
        .package-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom center;
            background-size: cover;
        }
        
        .package-header .container {
            position: relative;
            z-index: 1;
        }
        
        .header-title {
            font-size: 3.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }
        
        .highlight-text {
            color: #f1c40f;
            font-weight: 600;
        }
        
        /* Tabs Styling */
        .package-tabs {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 40px;
            border: 1px solid #eaeaea;
        }
        
        .nav-pills .nav-link {
            padding: 15px 25px;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 12px;
            margin: 0 5px;
            transition: all 0.3s ease;
            color: var(--primary-color);
            border: 2px solid transparent;
        }
        
        .nav-pills .nav-link:hover {
            background-color: rgba(52, 152, 219, 0.1);
            border-color: rgba(52, 152, 219, 0.3);
        }
        
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border-color: #3498db;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
            transform: translateY(-2px);
        }
        
        /* Package Cards */
        .package-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            position: relative;
        }
        
        .package-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .popular-tag {
            position: absolute;
            top: 20px;
            right: -30px;
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 8px 40px;
            font-size: 0.85rem;
            font-weight: 600;
            transform: rotate(45deg);
            box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
            z-index: 2;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 25px 20px;
            text-align: center;
            border-bottom: none;
        }
        
        .package-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .package-type {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .price-section {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px dashed #eaeaea;
        }
        
        .price-amount {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
        }
        
        .price-period {
            font-size: 1rem;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .features-list {
            list-style: none;
            padding: 0;
            margin: 0 0 25px 0;
        }
        
        .features-list li {
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
            display: flex;
            align-items: center;
        }
        
        .features-list li:last-child {
            border-bottom: none;
        }
        
        .feature-icon {
            color: var(--success-color);
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .btn-package {
            padding: 14px 25px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
        }
        
        .btn-view {
            background: white;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
        }
        
        .btn-view:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);
        }
        
        .btn-buy {
            background: linear-gradient(135deg, var(--success-color) 0%, #229954 100%);
            color: white;
            border: none;
        }
        
        .btn-buy:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(39, 174, 96, 0.3);
        }
        
        /* FAQ Section */
        .faq-section {
            background: white;
            border-radius: 20px;
            padding: 50px;
            margin-top: 60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .section-title {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 40px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--secondary-color), var(--accent-color));
            border-radius: 2px;
        }
        
        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: 12px !important;
            overflow: hidden;
            background: #f8fafc;
        }
        
        .accordion-button {
            background: white;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
            padding: 20px 25px;
            border-radius: 12px !important;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border: 1px solid #eaeaea;
        }
        
        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        /* Badge Styling */
        .duration-badge {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-title {
                font-size: 2.2rem;
            }
            
            .header-subtitle {
                font-size: 1rem;
            }
            
            .nav-pills .nav-link {
                padding: 12px 15px;
                font-size: 1rem;
                margin-bottom: 10px;
            }
            
            .price-amount {
                font-size: 2.2rem;
            }
            
            .faq-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
   @include('frontend.partials.header')

    <!-- Header Section -->
    <div class="package-header">
        <div class="container">
            
            <div class="text-center">
                <h1 class="header-title"> Listing Packages</h1>
                <p class="header-subtitle">
                    Boost your vehicle listings with our packages. Get <span class="highlight-text">more visibility, faster sales</span> and exclusive features tailored for maximum results.
                </p>
                <div class="mt-4">
                    <span class="badge bg-light text-primary me-2 p-2"><i class="fas fa-check-circle me-1"></i> Verified Sellers</span>
                    <span class="badge bg-light text-primary me-2 p-2"><i class="fas fa-bolt me-1"></i> Instant Activation</span>
                    <span class="badge bg-light text-primary p-2"><i class="fas fa-headset me-1"></i> 24/7 Support</span>
                </div>
            </div>
        </div>
    </div>


    <!-- Add this AFTER the package-header div, BEFORE the container div -->
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb" style="--bs-breadcrumb-divider: '›'; background: transparent;">
                    <li class="breadcrumb-item"><a href="/" class="text-black-50">Home</a></li>
                    <li class="breadcrumb-item"><a href="/brokers" class="text-black-50">Brokers</a></li>   
                </ol>
            </nav>
        <!-- Duration Tabs -->
    <!--    <div class="package-tabs">
            <ul class="nav nav-pills nav-fill justify-content-center" id="packageTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab">
                        <i class="fas fa-calendar-alt me-2"></i> Monthly Plan
                        <span class="duration-badge">Most Flexible</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="quarterly-tab" data-bs-toggle="tab" data-bs-target="#quarterly" type="button" role="tab">
                        <i class="fas fa-chart-line me-2"></i> Quarterly Plan
                        <span class="duration-badge">Save 15%</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly" type="button" role="tab">
                        <i class="fas fa-award me-2"></i> Yearly Plan
                        <span class="duration-badge">Save 30%</span>
                    </button>
                </li>
            </ul>
        </div>     --> 

       <!-- Add this BEFORE the free package section -->
        @if($isBroker && $hasPendingRequest)
        <div class="container">
            <div class="alert alert-warning">
                <h5><i class="fas fa-exclamation-triangle me-2"></i> Pending Package Request</h5>
                <p class="mb-0">
                    You have a pending package request. Please wait for admin approval before requesting another package.
                </p>
            </div>
        </div>
        @endif

        <!-- Free Package Section -->
@if($isBroker && $freePackage)
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @php
                    $limits = json_decode($freePackage->category_limits, true);
                    $postLimit = $limits['post'] ?? 0;
                    $adsPostLimit = $limits['ad'] ?? 0;
                @endphp

                @if($hasActiveFreePackage)
                    <div class="alert alert-success">
                        <h5><i class="fas fa-check-circle"></i> Free Package Active</h5>
                        <p>Included in your package:</p>
                        <ul class="mb-0">
                            @if($postLimit > 0)
                                <li>{{ $postLimit }} Normal Posts</li>
                            @endif
                            @if($adsPostLimit > 0)
                                <li>{{ $adsPostLimit }} Ads Posts</li>
                            @endif
                        </ul>
                        <p class="mb-0"><i class="fas fa-clock"></i> Expires in {{ $daysRemaining }} days</p>
                    </div>

                @elseif($hasPendingRequest)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-hourglass-half"></i> Request Pending</h5>
                        <p>Your free package request for:</p>
                        <ul class="mb-0">
                            @if($postLimit > 0)
                                <li>{{ $postLimit }} Normal Posts</li>
                            @endif
                            @if($adsPostLimit > 0)
                                <li>{{ $adsPostLimit }} Ads Posts</li>
                            @endif
                        </ul>
                        <p>is pending admin approval.</p>
                    </div>

                @elseif($hasUsedFreePackageBefore)
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-info-circle"></i> Free Package Used</h5>
                        <p>You have already used your free package trial. Please purchase a paid package.</p>
                    </div>

                @else
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-gift"></i> Free Trial Available!</h5>
                        <p>Included in this free trial:</p>
                        <ul class="mb-2">
                            @if($postLimit > 0)
                                <li>{{ $postLimit }} Normal Posts</li>
                            @endif
                            @if($adsPostLimit > 0)
                                <li>{{ $adsPostLimit }} Ads Posts</li>
                            @endif
                        </ul>
                        <small class="text-muted">Limited to one free package per broker.</small>
                        <button type="button" class="btn btn-success mt-2" data-bs-toggle="modal" data-bs-target="#freePackageModal">
                            <i class="fas fa-hand-pointer"></i> Request Free Package
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <br>
@endif




        <!-- Simple Package List - No Tabs -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($packages as $package)
                
                    <div class="col">
                        <div class="package-card">
                            <div class="card-header">
                                <div class="package-name">{{ $package->name }}</div>
                                <div class="package-type">
                                    @if($package->duration_days == 30)
                                        30 Days
                                    @elseif($package->duration_days == 90)
                                        90 Days
                                    @elseif($package->duration_days == 365)
                                        1 Year
                                    @else
                                        {{ $package->duration_days }} Days
                                    @endif
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="price-section">
                                    <div class="price-amount">Rs.{{ number_format($package->price, 2) }}</div>
                                    <div class="price-period">{{ $package->duration_days }} days access</div>
                                </div>
                                
                                <ul class="features-list">
            @php
                // Get allowed categories for this package
                $allowedCategories = $package->allowed_categories ?? [];
                $limits = $package->category_limits ? json_decode($package->category_limits, true) : [];
                
                if (is_array($allowedCategories) && count($allowedCategories) > 0) {
                    // Show first 3 allowed categories with limits
                    $count = 0;
                    foreach ($allowedCategories as $category) {
                        if ($count >= 3) break;
                        
                        if (isset($limits[$category]) && $limits[$category] > 0) {
                            $categoryName = match($category) {
                                'post' => 'Posts',
                                'ad' => 'Ads',
                                'broker_post' => 'Broker Posts',
                                'broker_ad' => 'Broker Ads',
                                'featured_post' => 'Featured',
                                default => ucfirst(str_replace('_', ' ', $category))
                            };
                            
                            $limitText = $limits[$category] == 9999 ? 'Unlimited' : $limits[$category];
                            echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> {$limitText} {$categoryName}</li>";
                            $count++;
                        }
                    }
                    
                    // If we don't have 3 items, fill with default
                    while ($count < 3) {
                        if ($count == 0) {
                            echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Create Listings</li>";
                        } elseif ($count == 1) {
                            echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Customer Support</li>";
                        } elseif ($count == 2) {
                            echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Secure Platform</li>";
                        }
                        $count++;
                    }
                } else {
                    // Fallback to default features
                    echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Create Listings</li>";
                    echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Customer Support</li>";
                    echo "<li><i class=\"fas fa-check-circle feature-icon\"></i> Secure Platform</li>";
                }
            @endphp
        </ul>
                        
                            <div class="d-grid">
                                <a href="/packages/{{ $package->id }}" class="btn btn-view btn-package">
                                    <i class="fas fa-info-circle me-2"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            
        @endforeach
</div>

                <!-- If no packages -->
                @if($packages->where('price', '>', 0)->count() == 0)
                    <div class="text-center py-5">
                        <i class="fas fa-box-open display-1 text-muted mb-4"></i>
                        <h4 class="mb-3">No Packages Available</h4>
                        <p class="text-muted">Contact admin to add packages.</p>
                    </div>
                @endif
                
            </div>
        </div>


        <!-- Pagination Links -->

        @if($packages->hasPages())
            <div class="mt-5 text-center">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($packages->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo; Previous</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $packages->previousPageUrl() }}" rel="prev">&laquo; Previous</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($packages->links()->elements[0] as $page => $url)
                            @if ($page == $packages->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($packages->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $packages->nextPageUrl() }}" rel="next">Next &raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">Next &raquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        @endif

        <!-- FAQ Section -->
        <div class="faq-section">
            <h2 class="section-title">Frequently Asked Questions</h2>
            
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <i class="fas fa-question-circle me-3"></i> What happens when my package expires?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p>When your package expires, your listings will remain visible but will lose premium features. You'll receive email reminders 7 days, 3 days, and 1 day before expiration. You can easily renew or upgrade your package from your dashboard.</p>
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <i class="fas fa-exchange-alt me-3"></i> Can I upgrade or downgrade my package?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p>Yes! You can upgrade anytime. When upgrading, we'll prorate the remaining value of your current package towards the new one. Downgrades are available at the end of your billing cycle.</p>
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <i class="fas fa-undo me-3"></i> Is there a money-back guarantee?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <p>Absolutely! We offer a 14-day money-back guarantee on all packages. If you're not satisfied with our service, contact our support team within 14 days of purchase for a full refund, no questions asked.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 pt-4">
                <p class="text-muted mb-3">Still have questions? We're here to help!</p>
                <a href="mailto:support@example.com" class="btn btn-lg btn-outline-primary">
                    <i class="fas fa-envelope me-2"></i> Contact Support
                </a>
            </div>
        </div>
    </div>


<!-- Free Package Request Modal -->
@if($freePackage)
@php
    $limits = json_decode($freePackage->category_limits, true);
@endphp
<div class="modal fade" id="freePackageModal" tabindex="-1" aria-labelledby="freePackageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="freePackageModalLabel">
                    <i class="fas fa-gift me-2"></i> Request Free Package
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('packages.request-free', $freePackage->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-gift fa-3x text-warning mb-2"></i>
                        <h4 class="text-primary">Free Package Request</h4>
                        <p class="text-muted">Submit your details to request the free package.</p>
                    </div>
                    
                    <!-- Dynamic Package Info -->
                    <div class="alert alert-info mb-3">
                        <div class="row text-center">
                            @foreach($limits as $key => $value)
                                <div class="col-4">
                                    <div class="fw-bold">{{ $value }}</div>
                                    <small class="text-muted">{{ strtoupper($key) }}</small>
                                </div>
                            @endforeach
                            <div class="col-4">
                                <div class="fw-bold">{{ $freePackage->duration_days }}</div>
                                <small class="text-muted">DAYS</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Details -->
                    <div class="mb-3">
                        <label for="free_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="free_name" name="name" 
                               value="{{ Auth::user()->name ?? '' }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="free_email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="free_email" name="email" 
                               value="{{ Auth::user()->email ?? '' }}" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="free_contact" class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="free_contact" name="contact_number" 
                               placeholder="Enter your phone number" required>
                    </div>
                    
                    <!-- Terms -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="free_terms" name="terms" required>
                        <label class="form-check-label" for="free_terms">
                            I agree that this free package is limited to one per broker account
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane me-1"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif


    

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Enhanced tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if(targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if(targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Package card hover effects
            const packageCards = document.querySelectorAll('.package-card');
            packageCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });
            
            // Auto-rotate testimonials (if you add them)
            // Add testimonials section if needed
        });
    </script>

<!-- Add this script at the BOTTOM of your file, before </body> -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Find the "Request Free Package" button
    const freePackageBtn = document.querySelector('[data-bs-target="#freePackageModal"]');
    
    // When broker clicks the button
    if (freePackageBtn) {
        freePackageBtn.addEventListener('click', function(e) {
            // Check if broker has used free package before
            @if($isBroker && $hasUsedFreePackageBefore)
                // STOP the modal from opening
                e.preventDefault();
                e.stopPropagation();
                
                // Show ALERT message
                alert('❌ FREE PACKAGE ALREADY USED!\n\nYou have already used your free package.\nFree package is ONE-TIME ONLY.\n\nPlease buy a paid package instead.');
            @endif
        });
    }
});
</script>



</body>
</html>