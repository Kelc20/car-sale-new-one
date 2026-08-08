<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>
<body>

     @include('userdash.partials.sidebar')
        
        <div class="content-area">
            <!-- Dynamic welcome message with user name -->
            <div class="welcome-banner">
                <h1>Welcome back, {{ auth()->user()?->name }}!</h1>
                <p>Here's what's happening with your vehicle listings today.</p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Active Ads</h3>
                            <h2>2</h2>
                        </div>
                        <div class="stat-icon orange">
                            <i class="bi bi-megaphone"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Total Views</h3>
                            <h2>450</h2>
                        </div>
                        <div class="stat-icon red">
                            <i class="bi bi-eye"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Total Likes</h3>
                            <h2>28</h2>
                        </div>
                        <div class="stat-icon pink">
                            <i class="bi bi-heart"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-content">
                            <h3>Vehicles Sold</h3>
                            <h2>8</h2>
                        </div>
                        <div class="stat-icon orange-light">
                            <i class="bi bi-bag-check"></i>
                        </div>
                    </div>
                </div>
            </div>

           
            <div class="section-card">
                <h3 class="section-title">Recent Activity</h3>
                <div class="activity-list">
                    <div class="activity-item">
                        <img src="https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=200&h=150&fit=crop" alt="Vehicle">
                        <div class="activity-details">
                            <h5>2020 Toyota Camry Hybrid</h5>
                            <p>Posted on 1/15/2024</p>
                        </div>
                        <div class="activity-stats">
                            <h4>$24,500</h4>
                            <p>127 views</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <img src="https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=200&h=150&fit=crop" alt="Vehicle">
                        <div class="activity-details">
                            <h5>2020 Toyota Camry Hybrid</h5>
                            <p>Posted on 1/15/2024</p>
                        </div>
                        <div class="activity-stats">
                            <h4>$24,500</h4>
                            <p>127 views</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=200&h=150&fit=crop" alt="Vehicle">
                        <div class="activity-details">
                            <h5>2020 Toyota Camry Hybrid</h5>
                            <p>Posted on 1/15/2024</p>
                        </div>
                        <div class="activity-stats">
                            <h4>$24,500</h4>
                            <p>127 views</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
</body>
</html>