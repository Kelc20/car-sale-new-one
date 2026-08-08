<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>
<body>

    @include('userdash.partials.sidebar')

    <div class="content-area">
        <div class="page-header">
            <div>
                <h2>Profile Settings</h2>
                <p>Manage your account information and preferences</p>
            </div>
        </div>

        <div class="settings-container">
            <ul class="nav nav-tabs settings-tabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#personal-info">
                        <i class="bi bi-person"></i> Personal Info
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#preferences">
                        <i class="bi bi-sliders"></i> Preferences
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#verification">
                        <i class="bi bi-shield-check"></i> Verification
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="personal-info">
                    
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="profile-photo-section">
                            <div class="profile-photo-upload">
                                <div class="photo-preview" onclick="document.getElementById('photoInput').click();" style="cursor: pointer; position: relative; overflow: hidden; width: 100px; height: 100px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    @php
                                        $profileImage = \App\Models\Image::where('related_id', auth()->id())
                                                        ->where('related_table', 'users')
                                                        ->where('type', 'profile')
                                                        ->first();
                                    @endphp

                                    @if($profileImage)
                                        <img src="{{ asset('storage/' . $profileImage->path) }}" id="previewImg" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-circle" id="previewIcon" style="font-size: 3rem; color: #dee2e6;"></i>
                                        <img src="" id="previewImg" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    @endif

                                    <div class="photo-edit-btn" style="position: absolute; bottom: 0; right: 0; background: var(--bs-primary); color: white; padding: 2px 8px; border-radius: 50%;">
                                        <i class="bi bi-camera-fill" style="font-size: 0.8rem;"></i>
                                    </div>
                                </div>

                                <input type="file" name="profile_photo" id="photoInput" class="d-none" accept="image/*">

                                <div class="photo-info">
                                    <h5>Profile Photo</h5>
                                    <p>Upload a clear photo to help buyers recognize you</p>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', auth()->user()->contact_number) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="{{ old('location', auth()->user()->location) }}">
                            </div>
                        </div>

                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="preferences">
                    <div class="preferences-section">
                        <h4>Notification Preferences</h4>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>Email Notifications</h5>
                                <p>Receive notifications about inquiries and messages</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>SMS Notifications</h5>
                                <p>Get text messages for urgent inquiries</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>Marketing Emails</h5>
                                <p>Receive tips and promotional offers</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="preferences-section">
                        <h4>Privacy Settings</h4>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>Show Phone Number</h5>
                                <p>Display your phone number on listings</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>Show Email Address</h5>
                                <p>Allow buyers to see your email</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="preference-item">
                            <div class="preference-info">
                                <h5>Show Last Active</h5>
                                <p>Display when you were last online</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>

                <div class="tab-pane fade" id="verification">
                    <div class="verification-header text-center py-4">
                        <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                        <h4>Account Verification</h4>
                        <p>Verify your account to build trust with buyers and unlock premium features.</p>
                        <div class="verification-benefit badge bg-light text-dark p-2">
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <span>Verified sellers get 40% more inquiries</span>
                        </div>
                    </div>

                    <div class="verification-list">
                        <div class="verification-item completed d-flex align-items-center justify-content-between p-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="verification-icon me-3"><i class="bi bi-envelope-check fs-4"></i></div>
                                <div class="verification-info">
                                    <h6 class="mb-0">Email Verification</h6>
                                    <small class="text-success">Verified</small>
                                </div>
                            </div>
                            <span class="badge bg-success">Completed</span>
                        </div>

                        <div class="verification-item d-flex align-items-center justify-content-between p-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="verification-icon me-3"><i class="bi bi-phone fs-4"></i></div>
                                <div class="verification-info">
                                    <h6 class="mb-0">Phone Verification</h6>
                                    <small>Verify your phone number</small>
                                </div>
                            </div>
                            <button class="btn btn-primary btn-sm">Verify Now</button>
                        </div>

                        <div class="verification-item d-flex align-items-center justify-content-between p-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="verification-icon me-3"><i class="bi bi-person-badge fs-4"></i></div>
                                <div class="verification-info">
                                    <h6 class="mb-0">Identity Verification</h6>
                                    <small>Upload government-issued ID</small>
                                </div>
                            </div>
                            <button class="btn btn-primary btn-sm">Start Verification</button>
                        </div>
                    </div>

                    <div class="verification-benefits mt-4 p-3 bg-light rounded">
                        <h5>Benefits of Verification</h5>
                        <ul class="list-unstyled mb-0">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Verified badge on profile</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Higher placement in search</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Access to premium tools</li>
                        </ul>
                    </div>

                    <div class="form-actions mt-4">
                        <button type="button" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>

    <script>
        document.getElementById('photoInput').onchange = function (evt) {
            const [file] = this.files;
            if (file) {
                const previewImg = document.getElementById('previewImg');
                const previewIcon = document.getElementById('previewIcon');
                
                previewImg.src = URL.createObjectURL(file);
                previewImg.style.display = 'block';
                if(previewIcon) previewIcon.style.display = 'none';
            }
        }
    </script>
</body>
</html>