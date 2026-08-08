<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post your Ad - Car Listing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/post_ad.css') }}" />
    <style>
        .image-preview-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 10px;
        }

        .image-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }

        .remove-image-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .remove-image-btn:hover { background: #c82333; }

        #imagePreviewContainer { margin-top: 15px; }

        .alert {
            border-radius: 8px;
            border-left: 4px solid;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .alert-success  { border-left-color: #28a745; background-color: #d4edda; color: #155724; }
        .alert-danger   { border-left-color: #dc3545; background-color: #f8d7da; color: #721c24; }
        .alert ul { padding-left: 20px; }
        .alert i  { font-size: 1.2rem; vertical-align: middle; }

        .package-badge {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .package-badge i { margin-right: 8px; }

        /* ══════════════════════════════════════
           FEATURES SECTION STYLES
        ══════════════════════════════════════ */
        .features-wrapper {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

        /* Grid of feature cards */
        .feature-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .feature-card { position: relative; }

        .feature-card input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .feature-card-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            padding: 12px 8px;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: center;
            user-select: none;
            position: relative;
        }

        .feature-card-label:hover {
            border-color: #ffc107;
            background: #fffbf0;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255,193,7,0.18);
        }

        .feature-card input:checked + .feature-card-label {
            border-color: #ffc107;
            background: #fff8e1;
            box-shadow: 0 0 0 3px rgba(255,193,7,0.2);
        }

        .feature-card-label .feat-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #6c757d;
            transition: all 0.15s ease;
        }

        .feature-card input:checked + .feature-card-label .feat-icon {
            background: #ffc107;
            color: #fff;
        }

        .feature-card-label .feat-name {
            font-size: 0.71rem;
            font-weight: 600;
            color: #495057;
            line-height: 1.3;
        }

        .feature-card input:checked + .feature-card-label .feat-name {
            color: #856404;
        }

        /* Tick in top-right corner */
        .feature-card-label .feat-tick {
            position: absolute;
            top: 5px;
            right: 7px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #ffc107;
            color: #fff;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.15s;
        }

        .feature-card input:checked + .feature-card-label .feat-tick {
            opacity: 1;
        }

        /* Selected summary bar */
        .features-summary {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #856404;
            background: #fff8e1;
            border: 1px solid #ffe082;
            border-radius: 8px;
            padding: 8px 14px;
            margin-bottom: 16px;
            transition: all 0.2s;
        }
        .features-summary.d-none-soft { display: none; }

        /* Divider */
        .features-divider {
            border: none;
            border-top: 1.5px dashed #dee2e6;
            margin: 16px 0;
        }

        /* Custom features area */
        .custom-features-area {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 16px;
        }

        .custom-features-area .area-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Tags */
        .custom-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .custom-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 20px;
            padding: 4px 10px 4px 12px;
            font-size: 0.76rem;
            font-weight: 600;
            color: #0c5460;
            animation: popIn 0.18s ease;
        }

        @keyframes popIn {
            from { transform: scale(0.75); opacity: 0; }
            to   { transform: scale(1);    opacity: 1; }
        }

        .custom-tag button {
            background: none;
            border: none;
            color: #0c5460;
            opacity: 0.6;
            cursor: pointer;
            padding: 0;
            font-size: 13px;
            line-height: 1;
            display: flex;
        }
        .custom-tag button:hover { opacity: 1; color: #dc3545; }
    </style>
</head>

<body>
@include('frontend.partials.header')

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">Post Ad</li>
        </ol>
    </nav>
</div>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Info!</strong> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div id="packageAlertContainer"></div>
</div>

<div class="container mb-5">
    <div class="main-form">
        <h1 class="form-title">Post your Ad</h1>

        <form id="postAdForm" action="{{ route('post-ad.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="section-title">Vehicle Information</div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ad Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="sell">Sell</option>
                        <option value="rent">Rent</option>
                        <option value="buy">Buy Request</option>
                    </select>
                    <small class="form-text text-muted">Select "Buy Request" if you're looking to purchase a vehicle</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Make *</label>
                    <input type="text" class="form-control" name="make" placeholder="Toyota" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Model *</label>
                    <input type="text" class="form-control" name="model" placeholder="Camry" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Year *</label>
                    <input type="text" class="form-control" name="year" placeholder="2023" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3" id="singlePriceContainer">
                    <label class="form-label">Price *</label>
                    <input type="text" class="form-control" name="price" id="singlePrice" placeholder="500000">
                    <small class="form-text text-muted">Enter the selling/rental price</small>
                </div>
                <div class="col-md-4 mb-3" id="minPriceContainer" style="display: none;">
                    <label class="form-label">Minimum Price *</label>
                    <input type="text" class="form-control" name="min_price" id="minPrice" placeholder="400000">
                    <small class="form-text text-muted">Minimum budget</small>
                </div>
                <div class="col-md-4 mb-3" id="maxPriceContainer" style="display: none;">
                    <label class="form-label">Maximum Price *</label>
                    <input type="text" class="form-control" name="max_price" id="maxPrice" placeholder="600000">
                    <small class="form-text text-muted">Maximum budget</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Mileage *</label>
                    <input type="text" class="form-control" name="mileage" placeholder="50000" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category *</label>
                    <select name="category_id" id="category" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Subcategory *</label>
                    <select name="subcategory_id" id="subcategory" class="form-select" required>
                        <option value="">Select Subcategory</option>
                    </select>
                </div>
            </div>

            <div class="section-title">Additional Details</div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Fuel Type *</label>
                    <select class="form-select" name="fuel_type" required>
                        <option value="">Select Fuel Type</option>
                        <option>Petrol</option>
                        <option>Diesel</option>
                        <option>Electric</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Transmission *</label>
                    <select class="form-select" name="transmission" required>
                        <option value="">Select Transmission</option>
                        <option>Manual</option>
                        <option>Automatic</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Condition *</label>
                    <select class="form-select" name="condition" required>
                        <option value="">Select Condition</option>
                        <option>New</option>
                        <option>Used</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Engine Size</label>
                    <input type="text" class="form-control" name="engine_size" placeholder="2.4L">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Exterior Color</label>
                    <input type="text" class="form-control" name="exterior_color" placeholder="Black">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Interior Color</label>
                    <input type="text" class="form-control" name="interior_color" placeholder="Black">
                </div>
            </div>

            <div class="section-title">Vehicle Capacity & Buyer Requirements</div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Number of Seats</label>
                    <input type="number" class="form-control" name="no_of_seats" min="1" placeholder="e.g. 4">
                    <small class="form-text text-muted">Optional for all ad types</small>
                </div>
                <div class="col-md-8 mb-3" id="buyerRequirementsContainer" style="display: none;">
                    <label class="form-label">Buyer Requirements</label>
                    <div id="buyerRequirementsList">
                        <div class="input-group mb-2">
                            <input type="text" name="buyer_requirements[]" class="form-control" placeholder="Requirement">
                            <button type="button" class="btn btn-danger remove-requirement-btn">&times;</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" id="addRequirementBtn">Add More</button>
                    <small class="form-text text-muted">Add multiple requirements for Buy Requests</small>
                </div>
            </div>

            {{-- ══════════════════════════════════════
                 FEATURES SECTION — REDESIGNED
            ══════════════════════════════════════ --}}
            @php
                $features = [
                    'Bluetooth'             => 'fa-bluetooth',
                    'Backup Camera'         => 'fa-camera',
                    'Navigation'            => 'fa-map-marker-alt',
                    'Heated Seats'          => 'fa-fire',
                    'Cruise Control'        => 'fa-tachometer-alt',
                    'Premium Sound'         => 'fa-music',
                    'All-Wheel Drive'       => 'fa-circle-notch',
                    'Leather Seats'         => 'fa-chair',
                    '4WD'                   => 'fa-truck-monster',
                    'Sunroof'               => 'fa-sun',
                    'Remote Start'          => 'fa-key',
                    'USB Ports'             => 'fa-plug',
                    'Tow Package'           => 'fa-link',
                    'Keyless Entry'         => 'fa-door-open',
                    'Blind Spot Monitoring' => 'fa-eye',
                ];
            @endphp

            <div class="section-title">Features</div>

            <div class="features-wrapper">

                {{-- Selected count bar (hidden until something is selected) --}}
                <div class="features-summary d-none-soft" id="featuresSummary">
                    <i class="fas fa-check-circle"></i>
                    <span id="featuresCount">0</span> feature(s) selected
                </div>

                <p class="text-muted mb-3" style="font-size:0.82rem;">
                    Click the cards below to select the features your vehicle has.
                </p>

                {{-- Feature cards --}}
                <div class="feature-cards-grid">
                    @foreach($features as $featureName => $featureIcon)
                        <div class="feature-card">
                            <input
                                class="feat-cb"
                                type="checkbox"
                                name="features[]"
                                value="{{ $featureName }}"
                                id="feat_{{ Str::slug($featureName) }}"
                            >
                            <label class="feature-card-label" for="feat_{{ Str::slug($featureName) }}">
                                <span class="feat-tick"><i class="fas fa-check"></i></span>
                                <span class="feat-icon">
                                    <i class="fas {{ $featureIcon }}"></i>
                                </span>
                                <span class="feat-name">{{ $featureName }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <hr class="features-divider">

                {{-- Custom features --}}
                <div class="custom-features-area">
                    <div class="area-title">
                        <i class="fas fa-plus-circle text-warning"></i>
                        Add Custom Features
                    </div>

                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control"
                            id="customFeatInput"
                            placeholder="e.g. 360 Camera, Parking Sensors, Heated Mirrors"
                        >
                        <button class="btn btn-warning" type="button" id="addCustomFeatBtn">
                            <i class="fas fa-plus me-1"></i>Add
                        </button>
                    </div>
                    <small class="text-muted" style="font-size:0.75rem;">
                        Separate multiple with commas, or add one at a time.
                    </small>

                    {{-- Hidden input sent to controller --}}
                    <input type="hidden" name="custom_features_input" id="customFeatHidden" value="">

                    <div class="custom-tags" id="customTagsWrap"></div>
                </div>

            </div>
            {{-- END FEATURES SECTION --}}

            <div class="section-title">Images</div>
            <div class="mb-3">
                <label class="form-label" for="imageInput" id="imageInputLabel">
                    Upload Images (You can select multiple images) *
                </label>
                <input type="file" name="images[]" id="imageInput" class="form-control mb-3" multiple accept="image/*" required>
                <small class="form-text text-muted" id="imageHelpText">
                    Images are required for Sell and Rent listings. Optional for Buy requests.
                </small>
                <div id="imagePreviewContainer" class="row g-2"></div>
            </div>

            <div class="section-title">Description</div>
            <textarea class="form-control" name="description" rows="4" placeholder="Describe your vehicle in detail" required></textarea>

            <div class="section-title">Contact Information</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Your Name *</label>
                    <input type="text" class="form-control" name="contact_name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number (Prefer adding your WhatsApp Number)*</label>
                    <input type="text" class="form-control" name="contact_phone" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control" name="contact_email" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Province *</label>
                    <select class="form-select" name="contact_province" id="provinceSelect" required>
                        <option value="">Select Province</option>
                        <option value="Western">Western Province</option>
                        <option value="Central">Central Province</option>
                        <option value="Southern">Southern Province</option>
                        <option value="Northern">Northern Province</option>
                        <option value="Eastern">Eastern Province</option>
                        <option value="North Western">North Western Province</option>
                        <option value="North Central">North Central Province</option>
                        <option value="Uva">Uva Province</option>
                        <option value="Sabaragamuwa">Sabaragamuwa Province</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">District *</label>
                    <select class="form-select" name="contact_district" id="districtSelect">
                        <option value="">Select District</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Full Address / City *</label>
                    <input type="text" class="form-control" name="contact_location" placeholder="e.g., No. 123, Main Street, Colombo 05" required>
                </div>
            </div>

            <div id="formLoadingSpinner" style="display: none;" class="text-center mb-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Checking package status...</p>
            </div>

            <button type="submit" class="btn btn-submit btn-warning" id="submitBtn">
                <i class="fas fa-paper-plane me-2"></i>Post Your Ad
            </button>
        </form>
    </div>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-section logo-section">
            <h2>Logo</h2>
            <p>Your trusted marketplace for buying and selling vehicles.</p>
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
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Category/Subcategory -->
<script>
$(document).ready(function() {
    $('#category').change(function() {
        var categoryId = $(this).val();
        if(categoryId) {
            $.ajax({
                url: '/subcategories/' + categoryId,
                type: 'GET',
                success: function(data) {
                    $('#subcategory').empty().append('<option value="">Select Subcategory</option>');
                    $.each(data, function(key, value) {
                        $('#subcategory').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                    });
                }
            });
        } else {
            $('#subcategory').empty().append('<option value="">Select Subcategory</option>');
        }
    });
});
</script>

<!-- Type-based Form Updates -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect    = document.querySelector('select[name="type"]');
    const imageInput    = document.getElementById('imageInput');
    const imageLabel    = document.getElementById('imageInputLabel');
    const singlePriceContainer = document.getElementById('singlePriceContainer');
    const minPriceContainer    = document.getElementById('minPriceContainer');
    const maxPriceContainer    = document.getElementById('maxPriceContainer');
    const singlePriceInput     = document.getElementById('singlePrice');
    const minPriceInput        = document.getElementById('minPrice');
    const maxPriceInput        = document.getElementById('maxPrice');
    const buyerRequirementsContainer = document.getElementById('buyerRequirementsContainer');

    function updateFormBasedOnType() {
        const selectedType = typeSelect.value;
        if (selectedType === 'buy') {
            singlePriceContainer.style.display = 'none';
            minPriceContainer.style.display = 'block';
            maxPriceContainer.style.display = 'block';
            singlePriceInput.removeAttribute('required');
            minPriceInput.setAttribute('required', 'required');
            maxPriceInput.setAttribute('required', 'required');
            singlePriceInput.value = '';
            imageInput.removeAttribute('required');
            imageLabel.innerHTML = 'Upload Images (Optional for buy requests - You can select multiple images)';
            buyerRequirementsContainer.style.display = 'block';
        } else {
            singlePriceContainer.style.display = 'block';
            minPriceContainer.style.display = 'none';
            maxPriceContainer.style.display = 'none';
            singlePriceInput.setAttribute('required', 'required');
            minPriceInput.removeAttribute('required');
            maxPriceInput.removeAttribute('required');
            minPriceInput.value = '';
            maxPriceInput.value = '';
            imageInput.setAttribute('required', 'required');
            imageLabel.innerHTML = 'Upload Images (You can select multiple images) *';
            buyerRequirementsContainer.style.display = 'none';
        }
    }
    typeSelect.addEventListener('change', updateFormBasedOnType);
    updateFormBasedOnType();
});
</script>

<!-- Buyer Requirements -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addRequirementBtn = document.getElementById('addRequirementBtn');
    const requirementsList  = document.getElementById('buyerRequirementsList');

    addRequirementBtn.addEventListener('click', function() {
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group mb-2';
        newInputGroup.innerHTML = `
            <input type="text" name="buyer_requirements[]" class="form-control" placeholder="Requirement">
            <button type="button" class="btn btn-danger remove-requirement-btn">&times;</button>
        `;
        requirementsList.appendChild(newInputGroup);
        attachRemoveHandlers();
    });

    function attachRemoveHandlers() {
        document.querySelectorAll('.remove-requirement-btn').forEach(btn => {
            btn.onclick = function() { btn.parentElement.remove(); };
        });
    }
    attachRemoveHandlers();
});
</script>

<!-- Image Preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput     = document.getElementById('imageInput');
    const previewContainer = document.getElementById('imagePreviewContainer');
    let filesArray = [];

    imageInput.addEventListener('change', function(e) {
        filesArray = filesArray.concat(Array.from(e.target.files));
        renderPreviews();
        updateFileInput();
    });

    function renderPreviews() {
        previewContainer.innerHTML = '';
        filesArray.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3 col-lg-2';
                col.innerHTML = `
                    <div class="image-preview-wrapper">
                        <img src="${e.target.result}" class="image-preview" alt="Preview ${index + 1}">
                        <button type="button" class="remove-image-btn" onclick="removeImage(${index})">&times;</button>
                    </div>`;
                previewContainer.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    window.removeImage = function(index) {
        filesArray.splice(index, 1);
        renderPreviews();
        updateFileInput();
    };

    function updateFileInput() {
        const dt = new DataTransfer();
        filesArray.forEach(f => dt.items.add(f));
        imageInput.files = dt.files;
        if (filesArray.length === 0) {
            previewContainer.innerHTML = '<div class="col-12"><p class="text-muted">No images selected</p></div>';
        }
    }
});
</script>

<!-- Auto-dismiss success alerts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.alert-success').forEach(alert => {
        setTimeout(() => { new bootstrap.Alert(alert).close(); }, 5000);
    });
});
</script>

<!-- Package check + form submit -->
<script>
$(document).ready(function() {
    let packageData = null;
    let isReady     = false;
    let isSubmitting = false;

    function showLoading(show) {
        if (show) { $('#formLoadingSpinner').show(); $('#submitBtn').prop('disabled', true); }
        else       { $('#formLoadingSpinner').hide(); $('#submitBtn').prop('disabled', false); }
    }

    showLoading(true);

    $.ajax({
        url: '{{ route("check.user.package") }}',
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            packageData = response;
            isReady = true;
            showLoading(false);
            if (response.has_package && response.package && response.package.posts_left > 0) {
                $('#packageAlertContainer').html(`
                    <div class="alert alert-success alert-dismissible fade show">
                        <strong>Active Package!</strong> You have <b>${response.package.posts_left}</b> posts remaining.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`);
            } else {
                $('#packageAlertContainer').html(`
                    <div class="alert alert-info alert-dismissible fade show">
                        <strong>No Active Package.</strong> You will be redirected to payment after posting.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`);
            }
        },
        error: function() {
            isReady = true;
            showLoading(false);
            packageData = { has_package: false };
        }
    });

    $('#postAdForm').on('submit', function(e) {
        if (isSubmitting) { e.preventDefault(); return false; }
        if (!isReady)     { e.preventDefault(); alert("Please wait... checking package status."); return false; }

        const provinceVal = document.getElementById('provinceSelect').value;
        const districtVal = document.getElementById('districtSelect').value;

        if (!provinceVal) { e.preventDefault(); alert('Please select a province.'); return false; }
        if (!districtVal) { e.preventDefault(); alert('Please select a district.'); return false; }

        isSubmitting = true;
        $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Posting...');
    });
});
</script>

<!-- ══════════════════════════════════════
     FEATURES SECTION JAVASCRIPT
══════════════════════════════════════ -->
<script>
(function () {
    // ── Selected count badge ──────────────────
    const summary   = document.getElementById('featuresSummary');
    const countEl   = document.getElementById('featuresCount');

    function updateSummary() {
        const n = document.querySelectorAll('.feat-cb:checked').length + customFeats.length;
        countEl.textContent = n;
        summary.classList.toggle('d-none-soft', n === 0);
    }

    document.querySelectorAll('.feat-cb').forEach(cb => cb.addEventListener('change', updateSummary));

    // ── Custom features ───────────────────────
    let customFeats   = [];
    const input       = document.getElementById('customFeatInput');
    const addBtn      = document.getElementById('addCustomFeatBtn');
    const tagsWrap    = document.getElementById('customTagsWrap');
    const hiddenInput = document.getElementById('customFeatHidden');

    function syncHidden() {
        hiddenInput.value = customFeats.join(',');
    }

    function renderTags() {
        tagsWrap.innerHTML = '';
        customFeats.forEach(function(f, i) {
            const tag = document.createElement('span');
            tag.className = 'custom-tag';
            tag.innerHTML = f + `<button type="button" data-i="${i}" title="Remove"><i class="fas fa-times"></i></button>`;
            tag.querySelector('button').addEventListener('click', function() {
                customFeats.splice(parseInt(this.dataset.i), 1);
                renderTags();
                syncHidden();
                updateSummary();
            });
            tagsWrap.appendChild(tag);
        });
    }

    function addFeats(raw) {
        raw.split(',').map(s => s.trim()).filter(Boolean).forEach(function(f) {
            if (!customFeats.includes(f)) customFeats.push(f);
        });
        renderTags();
        syncHidden();
        updateSummary();
    }

    addBtn.addEventListener('click', function() {
        const v = input.value.trim();
        if (!v) return;
        addFeats(v);
        input.value = '';
        input.focus();
    });

    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); addBtn.click(); }
    });
})();
</script>

<!-- Province / District -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const districtsByProvince = {
        'Western':      ['Colombo', 'Gampaha', 'Kalutara'],
        'Central':      ['Kandy', 'Matale', 'Nuwara Eliya'],
        'Southern':     ['Galle', 'Matara', 'Hambantota'],
        'Northern':     ['Jaffna', 'Kilinochchi', 'Mannar', 'Mullaitivu', 'Vavuniya'],
        'Eastern':      ['Batticaloa', 'Ampara', 'Trincomalee'],
        'North Western':['Kurunegala', 'Puttalam'],
        'North Central':['Anuradhapura', 'Polonnaruwa'],
        'Uva':          ['Badulla', 'Monaragala'],
        'Sabaragamuwa': ['Ratnapura', 'Kegalle']
    };

    const provinceSelect = document.getElementById('provinceSelect');
    const districtSelect = document.getElementById('districtSelect');
    districtSelect.disabled = false;

    function updateDistricts() {
        const p = provinceSelect.value;
        districtSelect.innerHTML = '<option value="">Select District</option>';
        if (p && districtsByProvince[p]) {
            districtsByProvince[p].forEach(function(d) {
                const o = document.createElement('option');
                o.value = d; o.textContent = d;
                districtSelect.appendChild(o);
            });
        }
    }

    provinceSelect.addEventListener('change', updateDistricts);
    updateDistricts();
});
</script>

</body>
</html>