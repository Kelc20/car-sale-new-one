@extends('layouts.admin')

@section('title', 'User Management - Admin Panel')

@section('content')
<!-- User List View -->
<div id="userListView">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">User Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-plus-lg"></i> Add New User
        </button>
    </div>

    <!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.user.management') }}" class="row g-3">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <input type="text" 
                           class="form-control" 
                           name="search"
                           placeholder="Search by name, email..."
                           value="{{ request('search', '') }}">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="col-12 col-md-6">
                <select class="form-select" name="role" onchange="this.form.submit()">
                    <option value="">All Users</option>
                    <option value="seller" {{ request('role') == 'seller' ? 'selected' : '' }}>Sellers</option>
                    <option value="buyer" {{ request('role') == 'buyer' ? 'selected' : '' }}>Buyers</option>
                    <option value="broker" {{ request('role') == 'broker' ? 'selected' : '' }}>Brokers</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admins</option>
                </select>
            </div>
        </form>
        
        @if(request('search') || request('role'))
        <div class="mt-3">
            <small class="text-muted">Active filters:</small>
            @if(request('search'))
            <span class="badge bg-info ms-2">Search: "{{ request('search') }}"</span>
            @endif
            @if(request('role'))
            <span class="badge bg-warning text-dark ms-2">Role: {{ ucfirst(request('role')) }}</span>
            @endif
            <a href="{{ route('admin.user.management') }}" class="btn btn-sm btn-outline-danger ms-2">
                <i class="bi bi-x-circle me-1"></i> Clear
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Mobile Users Container - Add this after the filter card -->
<div class="mobile-users-container">
    @forelse($users as $user)
    <div class="mobile-user-card user-row" 
         id="userRow{{ $user->id }}"
         data-user-id="{{ $user->id }}"
         data-user-name="{{ $user->name }}"
         data-user-email="{{ $user->email }}"
         data-user-phone="{{ $user->contact_number }}"
         data-user-location="{{ $user->location }}"
         data-user-joined="{{ $user->created_at->format('m/d/Y') }}"
         data-user-role="{{ $user->role }}"
         data-user-status="{{ $user->status }}">
        
        {{-- Card Header with Avatar --}}
        <div class="mobile-card-header">
            <div class="mobile-user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="mobile-user-info">
                <div class="mobile-user-name">{{ $user->name }}</div>
                <div class="mobile-user-email">{{ $user->email }}</div>
            </div>
        </div>
        
        {{-- Role and Status Badges --}}
        <div class="mobile-badge-container">
            <span class="badge-{{ strtolower($user->role) }}">
                {{ ucfirst($user->role) }}
            </span>
            <span class="badge 
                @if($user->status == 'pending') bg-warning text-dark
                @elseif($user->status == 'approved') bg-success
                @elseif($user->status == 'rejected') bg-danger
                @else bg-secondary
                @endif">
                {{ ucfirst($user->status) }}
            </span>
        </div>
        
        {{-- Info Grid --}}
        <div class="mobile-info-grid">
            <div class="mobile-info-item">
                <span class="mobile-info-label">Join Date</span>
                <span class="mobile-info-value">{{ $user->created_at->format('m/d/Y') }}</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">Phone</span>
                <span class="mobile-info-value">{{ $user->contact_number ?? 'N/A' }}</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">Location</span>
                <span class="mobile-info-value">{{ $user->location ?? 'N/A' }}</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">User ID</span>
                <span class="mobile-info-value">#{{ $user->id }}</span>
            </div>
        </div>
        
        {{-- Last Login --}}
        <div class="mobile-last-login">
            @if(!empty($user->last_login_at))
                @php
                $date = date('m/d/Y', strtotime($user->last_login_at));
                $time = date('h:i A', strtotime($user->last_login_at));
                @endphp
                <div class="mobile-login-date">{{ $date }}</div>
                <div class="mobile-login-time">{{ $time }}</div>
            @else
                <div class="mobile-login-date text-muted">Never logged in</div>
            @endif
        </div>
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            @if($user->status == 'pending')
                <button class="mobile-action-btn approve approve-btn" data-user-id="{{ $user->id }}" title="Approve">
                    <i class="bi bi-check-lg"></i> App
                </button>
                <button class="mobile-action-btn reject reject-btn" data-user-id="{{ $user->id }}" title="Reject">
                    <i class="bi bi-x-lg"></i> Rej
                </button>
            @else
                <button class="mobile-action-btn cancel cancel-btn" data-user-id="{{ $user->id }}" title="Cancel">
                    <i class="bi bi-arrow-counterclockwise"></i> Can
                </button>
            @endif
            <button class="mobile-action-btn view view-user-btn" title="View">
                <i class="bi bi-eye"></i> View
            </button>
            <button class="mobile-action-btn edit edit-user-btn" title="Edit">
                <i class="bi bi-gear"></i> Edit
            </button>
            <button class="mobile-action-btn delete delete-user-btn" title="Delete">
                <i class="bi bi-person-x"></i> Del
            </button>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-people"></i>
        <h5>No users found</h5>
        <p class="text-muted">No users match your search criteria</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if($users->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4">
        <span class="text-muted small">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users</span>
        <div>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>


    <!-- Users Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Join Date</th>
                            <th>Last Login</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                   <tbody id="usersTable">
                    @foreach($users as $user)
                    <tr id="userRow{{ $user->id }}" class="user-row" 
                        data-user-id="{{ $user->id }}"
                        data-user-name="{{ $user->name }}"
                        data-user-email="{{ $user->email }}"
                        data-user-phone="{{ $user->contact_number }}"
                        data-user-location="{{ $user->location }}"
                        data-user-joined="{{ $user->created_at->format('m/d/Y') }}"
                        data-user-role="{{ $user->role }}"
                        data-user-status="{{ $user->status }}">
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar-circle me-3">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    <small class="d-block text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ strtolower($user->role) }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('m/d/Y') }}</td>
                        <td>
                           @if(!empty($user->last_login_at))
                               @php
                               $date = date('m/d/Y', strtotime($user->last_login_at));
                               $time = date('h:i A', strtotime($user->last_login_at));
                              @endphp
                            {{ $date }}
                           <small class="text-muted d-block">{{ $time }}</small>
                            @else
                            <span class="text-muted">Never</span>
                            @endif
                        </td>
                        <td>
                           <span class="badge 
                            @if($user->status == 'pending') bg-warning text-dark
                            @elseif($user->status == 'approved') bg-success
                            @elseif($user->status == 'rejected') bg-danger
                            @else bg-secondary
                            @endif">
                            {{ ucfirst($user->status) }}
                           </span>
                        </td>
                            <td>
                                @if($user->status == 'pending')
                                <button class="btn btn-sm btn-light success approve-btn" data-user-id="{{ $user->id }}" title="Approve">
                                    <i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-light danger reject-btn" data-user-id="{{ $user->id }}" title="Reject">
                                     <i class="bi bi-x-lg"></i></button>
                                @else
                                    <!-- Show Cancel button after approval/rejection -->
                                <button class="btn btn-sm btn-light warning cancel-btn" data-user-id="{{ $user->id }}">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                @endif
                                <button class="btn btn-sm btn-light view-user-btn" title="View"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-sm btn-light edit-user-btn" title="Edit"><i class="bi bi-gear"></i></button>
                                <button class="btn btn-sm btn-light delete-user-btn" title="Delete"><i class="bi bi-person-x"></i></button>
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Update the existing card footer to hide on mobile -->
<div class="card-footer d-none d-md-block">
    <div class="d-flex justify-content-between align-items-center">
        <span class="text-muted">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users</span>
        <div>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
    </div>
</div>

<!-- User Details View -->
<div id="userDetailsView" style="display: none;">
    <button class="btn btn-light mb-3" id="backToListBtn">
        <i class="bi bi-arrow-left"></i> Back to Users
    </button>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="user-avatar-large mb-3" id="detailsAvatar"></div>
                    <h4 id="detailsName"></h4>
                    <p class="text-muted mb-3" id="detailsUsername"></p>
                    <div class="mb-3">
                        <span class="badge badge-seller me-2" id="detailsRole"></span>
                        <span class="badge badge-approved" id="detailsStatus"></span>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title mb-3">Contact Information</h6>
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="bi bi-envelope"></i> Email</small>
                        <p class="mb-0" id="detailsEmail"></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="bi bi-telephone"></i> Phone</small>
                        <p class="mb-0" id="detailsPhone"></p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="bi bi-geo-alt"></i> Location</small>
                        <p class="mb-0" id="detailsLocation"></p>
                    </div>
                    <div>
                        <small class="text-muted d-block"><i class="bi bi-calendar"></i> Joined</small>
                        <p class="mb-0" id="detailsJoined"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">User Details</h5>
                        <div>
                            <button class="btn btn-primary btn-sm me-2" id="editUserBtn" data-bs-toggle="modal" data-bs-target="#editUserModal">
                                <i class="bi bi-pencil"></i> Edit User
                            </button>
                            <button class="btn btn-warning btn-sm me-2" id="suspendUserBtn">
                                <i class="bi bi-pause"></i> Suspend User
                            </button>
                            <button class="btn btn-danger btn-sm" id="deleteUserBtn">
                                <i class="bi bi-trash"></i> Delete User
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="postsTab" data-bs-toggle="tab" href="#postsContent" role="tab">
                                <i class="bi bi-file-earmark"></i> Post
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="requestsTab" data-bs-toggle="tab" href="#requestsContent" role="tab">
                                <i class="bi bi-chat-left"></i> Request
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="paymentsTab" data-bs-toggle="tab" href="#paymentsContent" role="tab">
                                <i class="bi bi-credit-card"></i> Payments
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Posts Tab -->
                        <div class="tab-pane fade show active" id="postsContent" role="tabpanel">
                            <h6 class="mb-3">User Posts</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Category</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Looking for BMW</td>
                                            <td><span class="badge badge-buyer">Buyer</span></td>
                                            <td>Vehicle</td>
                                            <td>9/15/2023</td>
                                            <td><span class="badge badge-approved">Approved</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Looking for Van</td>
                                            <td><span class="badge badge-buyer">Buyer</span></td>
                                            <td>Vehicle</td>
                                            <td>9/15/2023</td>
                                            <td><span class="badge badge-pending">Pending</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Requests Tab -->
                        <div class="tab-pane fade" id="requestsContent" role="tabpanel">
                            <h6 class="mb-3">User Requests</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Subject</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="badge badge-info">Advice</span></td>
                                            <td>Investment Vehicle Advice</td>
                                            <td>9/15/2023</td>
                                            <td><span class="badge badge-pending">Pending</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-check"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-x"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge badge-light">Support</span></td>
                                            <td>Account Verification Issue</td>
                                            <td>9/15/2023</td>
                                            <td><span class="badge badge-approved">Resolved</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Payments Tab -->
                        <div class="tab-pane fade" id="paymentsContent" role="tabpanel">
                            <h6 class="mb-3">Payment History</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Premium Membership - Monthly</td>
                                            <td>$49.99</td>
                                            <td>Credit Card</td>
                                            <td>9/15/2023</td>
                                            <td><span class="badge badge-approved">Completed</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                                                <button class="btn btn-sm btn-light"><i class="bi bi-download"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add New User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" placeholder="Enter user name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Enter user email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" placeholder="Enter username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" required>
                            <option selected>Buyer</option>
                            <option>Seller</option>
                            <option>Broker</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" required>
                            <option selected>Active</option>
                            <option>Inactive</option>
                            <option>Suspended</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Add User</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="editUserName" placeholder="Enter user name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="editUserEmail" placeholder="Enter user email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUserUsername" placeholder="Enter username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" id="editUserRole" required>
                            <option>Buyer</option>
                            <option>Seller</option>
                            <option>Broker</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="editUserStatus" required>
                            <option>Active</option>
                            <option>Inactive</option>
                            <option>Suspended</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete User Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header border-danger">
                <h5 class="modal-title text-danger">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete <span id="deleteUserName"></span>? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete User</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

@push('styles')
<style>
/* Mobile Styles - Only apply on screens smaller than 768px */
@media (max-width: 767px) {
    /* Hide table on mobile */
    .table-responsive {
        display: none;
    }
    
    /* Show mobile cards container */
    .mobile-users-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-user-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with user avatar and name */
    .mobile-card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
        text-transform: uppercase;
    }
    
    .mobile-user-info {
        flex: 1;
    }
    
    .mobile-user-name {
        font-weight: 600;
        font-size: 1.1rem;
        color: #212529;
        margin-bottom: 0.25rem;
    }
    
    .mobile-user-email {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    /* Role and status badges container */
    .mobile-badge-container {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    /* Info grid */
    .mobile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-bottom: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
    }
    
    .mobile-info-item {
        display: flex;
        flex-direction: column;
    }
    
    .mobile-info-label {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.25rem;
    }
    
    .mobile-info-value {
        font-size: 0.9rem;
        color: #212529;
        font-weight: 500;
    }
    
    /* Last login section */
    .mobile-last-login {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
        text-align: center;
    }
    
    .mobile-login-date {
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .mobile-login-time {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* Action buttons */
    .mobile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
        border-top: 1px solid #e9ecef;
        padding-top: 1rem;
    }
    
    .mobile-action-btn {
        flex: 1 1 calc(33.333% - 0.5rem);
        min-width: 70px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.25rem;
        font-size: 0.75rem;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 6px;
        color: #495057;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
    }
    
    .mobile-action-btn i {
        margin-right: 0.25rem;
        font-size: 0.8rem;
    }
    
    .mobile-action-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-action-btn.approve {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    .mobile-action-btn.reject {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    .mobile-action-btn.cancel {
        background: #ffc107;
        color: #212529;
        border-color: #ffc107;
    }
    
    .mobile-action-btn.view {
        background: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    
    .mobile-action-btn.edit {
        background: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    
    .mobile-action-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    /* Badge styles */
    .badge-seller, .badge-buyer, .badge-broker, .badge-admin {
        padding: 0.35rem 0.65rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-seller { background: #28a745; color: white; }
    .badge-buyer { background: #007bff; color: white; }
    .badge-broker { background: #ffc107; color: #212529; }
    .badge-admin { background: #6c757d; color: white; }
    
    /* Empty state */
    .mobile-empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }
    
    .mobile-empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }
    
    /* Filter section adjustments for mobile */
    .mobile-filters {
        margin-bottom: 1rem;
    }
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-users-container {
        display: none;
    }
}
</style>
@endpush


<script src="{{ asset('assets/js/script.js') }}"></script>
<script>
    document.querySelectorAll('.view-user-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const row = this.closest('.user-row');
            showUserDetails(row);
        });
    });

    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const row = this.closest('.user-row');
            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            document.getElementById('editUserName').value = row.dataset.userName;
            document.getElementById('editUserEmail').value = row.dataset.userEmail;
            document.getElementById('editUserUsername').value = row.dataset.userName.toLowerCase().replace(' ', '_');
            document.getElementById('editUserRole').value = row.dataset.userRole;
            document.getElementById('editUserStatus').value = row.dataset.userStatus;
            modal.show();
        });
    });

    document.querySelectorAll('.delete-user-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
            modal.show();
        });
    });

    document.getElementById('backToListBtn').addEventListener('click', function() {
        document.getElementById('userListView').style.display = 'block';
        document.getElementById('userDetailsView').style.display = 'none';
    });

    document.getElementById('deleteUserBtn').addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
        modal.show();
    });

    function showUserDetails(row) {
        document.getElementById('detailsAvatar').textContent = row.dataset.userName.charAt(0);
        document.getElementById('detailsName').textContent = row.dataset.userName;
        document.getElementById('detailsUsername').textContent = '@' + row.dataset.userName.toLowerCase().replace(' ', '_');
        document.getElementById('detailsEmail').textContent = row.dataset.userEmail;
        document.getElementById('detailsPhone').textContent = row.dataset.userPhone;
        document.getElementById('detailsLocation').textContent = row.dataset.userLocation;
        document.getElementById('detailsJoined').textContent = row.dataset.userJoined;
        document.getElementById('detailsRole').textContent = row.dataset.userRole;
        document.getElementById('detailsStatus').textContent = row.dataset.userStatus;

        document.getElementById('userListView').style.display = 'none';
        document.getElementById('userDetailsView').style.display = 'block';

        const userId = row.dataset.userId;
        const userName = row.dataset.userName;
        const userStatus = row.dataset.userStatus;
    
    // Store user info on suspend button
    const suspendBtn = document.getElementById('suspendUserBtn');
    suspendBtn.dataset.userId = userId;
    suspendBtn.dataset.userName = userName;
    suspendBtn.dataset.userStatus = userStatus;
    
    // Update button text based on status
    if (userStatus === 'suspended') {
        suspendBtn.innerHTML = '<i class="bi bi-play"></i> Unsuspend User';
        suspendBtn.className = 'btn btn-success btn-sm me-2';
    } else if (userStatus === 'approved') {
        suspendBtn.innerHTML = '<i class="bi bi-pause"></i> Suspend User';
        suspendBtn.className = 'btn btn-warning btn-sm me-2';
    } else {
        // For pending users
        suspendBtn.innerHTML = '<i class="bi bi-pause"></i> Suspend User';
        suspendBtn.className = 'btn btn-secondary btn-sm me-2';
    
    }
    }

// Approve button
document.querySelectorAll('.approve-btn').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.getAttribute('data-user-id');
        updateUserStatus(userId, 'approved');
        
    });
});

// Reject button
document.querySelectorAll('.reject-btn').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.getAttribute('data-user-id');
        updateUserStatus(userId, 'rejected');
    });
});

// Cancel button
document.querySelectorAll('.cancel-btn').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.getAttribute('data-user-id');
        if (confirm('Cancel and reset to pending?')) {
            cancelUserStatus(userId);
        }
    });
});

// Simple functions that reload page
function updateUserStatus(userId, status) {
    const url = status === 'approved' 
        ? `/admin/user/${userId}/approve` 
        : `/admin/user/${userId}/reject`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Page reloads with updated status
        }
    })
    .catch(error => console.error('Error:', error));
}

function cancelUserStatus(userId) {
    fetch(`/admin/user/${userId}/cancel`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Page reloads
        }
    })
    .catch(error => console.error('Error:', error));
}

// Add this code to your existing JavaScript
document.getElementById('suspendUserBtn').addEventListener('click', function() {
    const userId = this.dataset.userId;
    const userName = this.dataset.userName;
    const userStatus = this.dataset.userStatus;
    
    if (userStatus === 'pending') {
        // Show message for pending users
        alert(`Cannot suspend ${userName}. First approve this user to give them permission.`);
        return;
    }
    
    if (userStatus === 'suspended') {
        // Unsuspend the user
        if (confirm(`Unsuspend ${userName}?`)) {
            fetch(`/admin/user/${userId}/unsuspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the page
                    location.reload();
                }
            });
        }
        return;
    }
    
    if (userStatus === 'approved') {
        // Suspend the user
        if (confirm(`Suspend ${userName}?`)) {
            fetch(`/admin/user/${userId}/suspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the page
                    location.reload();
                }
            });
        }
        return;
    }
});

// Add this code to your existing JavaScript
document.getElementById('suspendUserBtn').addEventListener('click', function() {
    const userId = this.dataset.userId;
    const userName = this.dataset.userName;
    const userStatus = this.dataset.userStatus;
    
    if (userStatus === 'pending') {
        // Show message for pending users
        alert(`Cannot suspend ${userName}. First approve this user to give them permission.`);
        return;
    }
    
    if (userStatus === 'suspended') {
        // Unsuspend the user
        if (confirm(`Unsuspend ${userName}?`)) {
            fetch(`/admin/user/${userId}/unsuspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the page
                    location.reload();
                }
            });
        }
        return;
    }
    
    if (userStatus === 'approved') {
        // Suspend the user
        if (confirm(`Suspend ${userName}?`)) {
            fetch(`/admin/user/${userId}/suspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the page
                    location.reload();
                }
            });
        }
        return;
    }
});

// ========== ADD DELETE CODE HERE ==========
let currentDeleteUserId = null;
let currentDeleteUserName = null;

// Delete button in table
document.querySelectorAll('.delete-user-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        const row = this.closest('.user-row');
        currentDeleteUserId = row.dataset.userId;
        currentDeleteUserName = row.dataset.userName;
        
        // Update modal text
        document.getElementById('deleteUserName').textContent = currentDeleteUserName;
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
        modal.show();
    });
});

// Delete button in User Details View
document.getElementById('deleteUserBtn').addEventListener('click', function() {
    // Get current user from details view
    const suspendBtn = document.getElementById('suspendUserBtn');
    currentDeleteUserId = suspendBtn.dataset.userId;
    currentDeleteUserName = suspendBtn.dataset.userName;
    
    // Update modal text
    document.getElementById('deleteUserName').textContent = currentDeleteUserName;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    modal.show();
});

// Confirm Delete button in modal
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (!currentDeleteUserId) return;
    
    // Send DELETE request
    fetch(`/admin/user/${currentDeleteUserId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteUserModal'));
            modal.hide();
            
            // If in details view, go back to list
            if (document.getElementById('userDetailsView').style.display !== 'none') {
                document.getElementById('userListView').style.display = 'block';
                document.getElementById('userDetailsView').style.display = 'none';
            }
            
            // Remove user row from table
            const row = document.querySelector(`#userRow${currentDeleteUserId}`);
            if (row) {
                row.remove();
            }
            
            alert('User deleted successfully!');
        } else {
            alert('Error deleting user: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting user');
    });
});



</script>
@endpush