<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Vehicle Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>
<body>
 
      @include('userdash.partials.sidebar')
      
        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>Settings</h2>
                    <p>Manage your account settings and preferences</p>
                </div>
            </div>

            <div class="settings-container">
                 
                <ul class="nav nav-tabs settings-tabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#notifications">
                            <i class="bi bi-bell"></i> Notifications
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#security">
                            <i class="bi bi-shield-lock"></i> Security
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#billing">
                            <i class="bi bi-credit-card"></i> Billing
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#preferences">
                            <i class="bi bi-sliders"></i> Preferences
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    
                    <div class="tab-pane fade show active" id="notifications">
                        <div class="preferences-section">
                            <h4>Email Notifications</h4>
                            
                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>New Inquiries</h5>
                                    <p>Get notified when someone contacts you about a listing</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Price Alerts</h5>
                                    <p>Notifications when similar vehicles change prices</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Weekly Reports</h5>
                                    <p>Weekly performance summary of your listings</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Marketing Emails</h5>
                                    <p>Tips, promotions, and product updates</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="preferences-section">
                            <h4>Push Notifications</h4>
                            
                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Instant Messages</h5>
                                    <p>Real-time notifications for new messages</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Urgent Inquiries</h5>
                                    <p>High-priority notifications for urgent contacts</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="preferences-section">
                            <h4>SMS Notifications</h4>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" value="(555) 123-4567">
                            </div>

                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>SMS Alerts</h5>
                                    <p>Receive text messages for important notifications</p>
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

                   
                    <div class="tab-pane fade" id="security">
    <div class="preferences-section">
        <h4>Password Management</h4>

        @if (session('status') === 'password-updated')
            <div class="alert alert-success">Password updated successfully!</div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="security-form">
            @csrf
            @method('put')

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <div class="input-group">
                    <input type="password" name="current_password" id="current_password" class="form-control">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('current_password', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @if($errors->updatePassword->has('current_password'))
                    <span class="text-danger d-block">{{ $errors->updatePassword->first('current_password') }}</span>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('password', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @if($errors->updatePassword->has('password'))
                    <span class="text-danger d-block">{{ $errors->updatePassword->first('password') }}</span>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('password_confirmation', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
    </div>


                        <div class="preferences-section">
                            <h4>Two-Factor Authentication</h4>
                            <p>Add an extra layer of security to your account</p>
                            <button class="btn btn-outline-primary">Enable 2FA</button>
                        </div>

                        <div class="preferences-section">
                            <h4>Active Sessions</h4>
                            <div class="session-item">
                                <div>
                                    <h5>Current Session</h5>
                                    <p>Chrome on Windows • Colombo, Sri Lanka</p>
                                </div>
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                    </div>

                  
                    <div class="tab-pane fade" id="billing">
                        <div class="preferences-section">
                            <h4>Payment Methods</h4>
                            <button class="btn btn-primary mb-3">
                                <i class="bi bi-plus-lg"></i> Add Payment Method
                            </button>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> No payment methods added yet
                            </div>
                        </div>

                        <div class="preferences-section">
                            <h4>Billing History</h4>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Jan 15, 2024</td>
                                            <td>Premium Boost</td>
                                            <td>$29.99</td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                
                    <div class="tab-pane fade" id="preferences">
                        <div class="preferences-section">
                            <h4>Language & Region</h4>
                            <div class="mb-3">
                                <label class="form-label">Language</label>
                                <select class="form-select">
                                    <option>English</option>
                                    <option>Sinhala</option>
                                    <option>Tamil</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Currency</label>
                                <select class="form-select">
                                    <option>LKR (Rs)</option>
                                    <option>USD ($)</option>
                                </select>
                            </div>
                        </div>

                        <div class="preferences-section">
                            <h4>Display Settings</h4>
                            <div class="preference-item">
                                <div class="preference-info">
                                    <h5>Dark Mode</h5>
                                    <p>Use dark theme across the platform</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-primary">Save Changes</button>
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