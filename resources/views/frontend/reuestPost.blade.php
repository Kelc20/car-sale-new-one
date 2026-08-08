<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Advertisement</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('frontend/assets/css/reuestPost.css') }}" rel="stylesheet">
</head>
<body>
 @include('frontend.partials.header')


    <!-- Main Container -->
    <div class="container my-5">
        <!-- Create New Advertisement Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title mb-4">Create New Advertisement</h4>

                <!-- Tab Buttons -->
                <div class="btn-group w-100 mb-4" role="group">
                    <button type="button" class="btn btn-dark tab-btn active" data-tab="boost" id="boostBtn">
                        Boost a Post
                    </button>
                    <button type="button" class="btn btn-outline-dark tab-btn" data-tab="display" id="displayBtn">
                        Create Display Ad
                    </button>
                </div>

                <!-- Boost a Post Form -->
                <div id="boostForm" class="tab-content">
                    <form id="boostPostForm">
                        @csrf
                        <div class="mb-3">
                            <label for="selectPost" class="form-label">Select Post to Boost</label>
                            <select class="form-select" id="selectPost" required>
                                <option value="">Choose a post to boost</option>
                                <option value="1">Selling my reliable 2022 Honda CR-V</option>
                                <option value="2">Premium Car Detailing Services</option>
                                <option value="3">2024 BMW 3 Series Sedan</option>
                                <option value="4">Auto Repair & Maintenance</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="boostDuration" class="form-label">Ad Duration (days)</label>
                            <input type="number" class="form-control" id="boostDuration" value="30" min="1" max="365" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Ad Request</button>
                    </form>
                </div>

                <!-- Create Display Ad Form -->
                <div id="displayForm" class="tab-content d-none">
                    <form id="createDisplayForm">
                        @csrf
                        <div class="mb-3">
                            <label for="adTitle" class="form-label">Ad Title</label>
                            <input type="text" class="form-control" id="adTitle" placeholder="Enter ad title" required>
                        </div>

                        <div class="mb-3">
                            <label for="adContent" class="form-label">Ad Content</label>
                            <textarea class="form-control" id="adContent" rows="3" placeholder="Enter ad content" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="targetUrl" class="form-label">Target URL</label>
                            <input type="url" class="form-control" id="targetUrl" placeholder="https://example.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="adImage" class="form-label">Ad Image</label>
                            <div class="input-group">
                                <input type="file" class="form-control" id="adImage" accept="image/*" required>
                                <button class="btn btn-secondary" type="button" id="chooseFileBtn">Choose File</button>
                            </div>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>

                        <button type="button" class="btn btn-link btn-sm mb-3" id="addImageBtn">
                            <i class="fas fa-plus"></i> Add Another Image
                        </button>

                        <div id="additionalImages" class="mb-3"></div>

                        <div class="mb-3">
                            <label for="displayDuration" class="form-label">Ad Duration (days)</label>
                            <input type="number" class="form-control" id="displayDuration" value="30" min="1" max="365" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Ad Request</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Request Submitted Section -->
        <div class="card shadow-sm mb-4" id="submittedSection" style="display: none;">
            <div class="card-body">
                <h5 class="card-title text-success mb-3">
                    <i class="fas fa-check-circle"></i> Request Submitted
                </h5>
                <p class="text-muted small mb-3">Your ad request is pending. Please upload your payment slip to proceed.</p>

                <div class="mb-3">
                    <p class="mb-1"><strong>Request ID:</strong> <span id="requestId"></span></p>
                    <p class="mb-1"><strong>Ad Type:</strong> <span id="requestType"></span></p>
                    <p class="mb-1"><strong>Title:</strong> <span id="requestTitle"></span></p>
                    <p class="mb-1"><strong>Duration:</strong> <span id="requestDuration"></span></p>
                </div>

                <button type="button" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="fas fa-upload"></i> Upload Payment Slip
                </button>
            </div>
        </div>

        <!-- My Ad Requests Section -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">My Ad Requests</h5>

                <div id="adRequestsList">
                    <div class="ad-request-item mb-3">
                        <div class="d-flex align-items-center justify-content-between p-3 border rounded">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="avatar-circle me-3">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Selling my reliable 2022 Honda CR-V</h6>
                                    <small class="text-muted">Type: Boost Post | Duration: 30 days | Submitted: 10/20/2025</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-warning text-dark mb-2">Pending</span><br>
                                <button class="btn btn-sm btn-secondary">
                                    <i class="fas fa-upload"></i> Upload Req
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="ad-request-item mb-3">
                        <div class="d-flex align-items-center justify-content-between p-3 border rounded">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="avatar-circle me-3">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Premium Car Detailing Services</h6>
                                    <small class="text-muted">Type: Display Ad | Duration: 14 days | Submitted: 10/5/2025</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-warning text-dark mb-2">Pending</span><br>
                                <button class="btn btn-sm btn-secondary">
                                    <i class="fas fa-upload"></i> Upload Req
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="ad-request-item">
                        <div class="d-flex align-items-center justify-content-between p-3 border rounded">
                            <div class="d-flex align-items-center flex-grow-1">
                                <div class="avatar-circle me-3">
                                    <i class="fas fa-car"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Selling my reliable 2022 Honda CR-V</h6>
                                    <small class="text-muted">Type: Boost Post | Duration: 30 days | Submitted: 10/10/2025</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-warning text-dark">Pending</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Payment Slip</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="paymentSlip" class="form-label">Select Payment Slip Image</label>
                        <input type="file" class="form-control" id="paymentSlip" accept="image/*">
                    </div>
                    <div id="paymentPreview"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="uploadPaymentBtn">Upload Payment</button>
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
    <script src="{{ asset('frontend/assets/js/reuestPost.js') }}"></script>
</body>
</html>