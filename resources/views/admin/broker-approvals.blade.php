@extends('layouts.admin')
@section('title', 'Broker Approvals')

@section('content')

<div class="main-content">

    <h2 class="page-title mb-4">Broker Approvals</h2>

    
<!-- Search + Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.broker.approvals') }}" class="row g-3">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <input type="text" 
                           class="form-control" 
                           name="search"
                           placeholder="Search by name, email, license..."
                           value="{{ request('search', '') }}">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <select class="form-select" name="status">
                    <option value="">All Applications</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                </select>
            </div>
            
            <div class="col-12 col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Apply Filters
                    </button>
                    
                    @if(request('search') || request('status'))
                    <a href="{{ route('admin.broker.approvals') }}" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> Clear
                    </a>
                    @endif
                </div>
            </div>
        </form>
        
        <!-- Show active filters -->
        @if(request('search') || request('status'))
        <div class="mt-3">
            <small class="text-muted">Active filters:</small>
            @if(request('search'))
            <span class="badge bg-info ms-2">
                Search: "{{ request('search') }}"
            </span>
            @endif
            @if(request('status'))
            <span class="badge bg-warning text-dark ms-2">
                Status: {{ ucfirst(request('status')) }}
            </span>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Mobile Brokers Container - Add this after the filter card -->
<div class="mobile-brokers-container">
    @forelse($brokers as $broker)
    <div class="mobile-broker-card">
        {{-- Card Header --}}
        <div class="mobile-card-header">
            <div>
                <div class="mobile-name">{{ $broker->first_name }} {{ $broker->last_name }}</div>
                <div class="mobile-email">{{ $broker->email }}</div>
            </div>
            @php
                $statusClass = [
                    'pending' => 'bg-warning text-dark',
                    'approved' => 'bg-success', 
                    'active' => 'bg-success',
                    'rejected' => 'bg-danger',
                    'suspended' => 'bg-secondary'
                ][$broker->status] ?? 'bg-secondary';
            @endphp
            <span class="badge {{ $statusClass }}">{{ ucfirst($broker->status) }}</span>
        </div>
        
        {{-- Info Grid --}}
        <div class="mobile-info-grid">
            <div class="mobile-info-item">
                <span class="mobile-info-label">License</span>
                <span class="mobile-info-value">{{ $broker->license_number }}</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">Company</span>
                <span class="mobile-info-value">{{ $broker->company_name }}</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">Experience</span>
                <span class="mobile-info-value">{{ $broker->years_experience }} years</span>
            </div>
            <div class="mobile-info-item">
                <span class="mobile-info-label">Phone</span>
                <span class="mobile-info-value">{{ $broker->phone ?? 'N/A' }}</span>
            </div>
        </div>
        
        {{-- Date --}}
        <div class="mobile-date-section">
            <span class="mobile-info-label">Application Date</span>
            <div class="mobile-date">{{ $broker->created_at->format('m/d/Y') }}</div>
        </div>
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            @if($broker->status == 'pending')
                <button class="mobile-action-btn approve approve-btn" data-broker-id="{{ $broker->id }}" title="Approve">
                    <i class="bi bi-check-lg"></i> App
                </button>
                <button class="mobile-action-btn reject reject-btn" data-broker-id="{{ $broker->id }}" title="Reject">
                    <i class="bi bi-x-lg"></i> Rej
                </button>
            @else
                <button class="mobile-action-btn cancel cancel-btn" data-broker-id="{{ $broker->id }}" title="Cancel">
                    <i class="bi bi-arrow-counterclockwise"></i> Can
                </button>
            @endif
            
            <button class="mobile-action-btn view view-broker-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#brokerDetailsModal"
                    data-broker-id="{{ $broker->id }}"
                    data-fullname="{{ $broker->first_name }} {{ $broker->last_name }}"
                    data-email="{{ $broker->email }}"
                    data-phone="{{ $broker->phone }}"
                    data-company="{{ $broker->company_name }}"
                    data-license="{{ $broker->license_number }}"
                    data-experience="{{ $broker->years_experience }}"
                    data-experience-type="{{ $broker->experience_type }}"
                    data-address="{{ $broker->business_address }}, {{ $broker->city }}"
                    data-appdate="{{ $broker->created_at->format('m/d/Y') }}"
                    data-description="{{ $broker->professional_description }}"
                    data-profile-picture="{{ $broker->profilePicture ? $broker->profilePicture->path : '' }}"
                    data-license-path="{{ $broker->license_document_path }}"
                    data-insurance-path="{{ $broker->insurance_certificate_path }}">
                <i class="bi bi-eye"></i> View
            </button>
            
            <button class="mobile-action-btn delete delete-broker-btn" title="Delete" data-broker-id="{{ $broker->id }}">
                <i class="bi bi-person-x"></i> Del
            </button>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-person-x"></i>
        <h5>No brokers found</h5>
        <p class="text-muted">No brokers match your search criteria</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if($brokers->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4">
        <small class="text-muted">Showing {{ $brokers->firstItem() }} to {{ $brokers->lastItem() }} of {{ $brokers->total() }} brokers</small>
        <div>
            {{ $brokers->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

    <!-- Table -->
    <div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>License</th>
                        <th>Company</th>
                        <th>Experience</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($brokers as $broker)
                    <tr>
                        <td>
                            <strong>{{ $broker->first_name }} {{ $broker->last_name }}</strong>
                            <small class="d-block text-muted">{{ $broker->email }}</small>
                        </td>
                        <td>{{ $broker->license_number }}</td>
                        <td>{{ $broker->company_name }}</td>
                        <td>{{ $broker->years_experience }}</td>
                        <td>{{ $broker->created_at->format('m/d/Y') }}</td>
                        <td>
                            @php
                                $statusClass = [
                                    'pending' => 'bg-warning text-dark',
                                    'approved' => 'bg-success', 
                                    'active' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    'suspended' => 'bg-secondary'
                                ][$broker->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($broker->status) }}</span>
                        </td>
                        <td>
                                @if($broker->status == 'pending')
                                <button class="btn btn-sm btn-light success approve-btn" data-broker-id="{{ $broker->id }}" title="Approve">
                                    <i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-light danger reject-btn" data-broker-id="{{ $broker->id }}" title="Reject">
                                     <i class="bi bi-x-lg"></i></button>
                                @else
                                    <!-- Show Cancel button after approval/rejection -->
                                <button class="btn btn-sm btn-light warning cancel-btn" data-broker-id="{{ $broker->id }}">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                @endif
                                <button class="btn btn-sm btn-light view-broker-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#brokerDetailsModal"
                                        data-broker-id="{{ $broker->id }}"
                                        data-fullname="{{ $broker->first_name }} {{ $broker->last_name }}"
                                        data-email="{{ $broker->email }}"
                                        data-phone="{{ $broker->phone }}"
                                        data-company="{{ $broker->company_name }}"
                                        data-license="{{ $broker->license_number }}"
                                        data-experience="{{ $broker->years_experience }}"
                                        data-experience-type="{{ $broker->experience_type }}"
                                        data-address="{{ $broker->business_address }}, {{ $broker->city }}"
                                        data-appdate="{{ $broker->created_at->format('m/d/Y') }}"
                                        data-description="{{ $broker->professional_description }}"
                                         data-profile-picture="{{ $broker->profilePicture ? $broker->profilePicture->path : '' }}"
                                        data-license-path="{{ $broker->license_document_path }}"
                                        data-insurance-path="{{ $broker->insurance_certificate_path }}">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button class="btn btn-sm btn-light delete-broker-btn" title="Delete" data-broker-id="{{ $broker->id }}">
                                <i class="bi bi-person-x"></i></button>
                                
                            </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-person-x fs-4"></i>
                                <p class="mt-2">No brokers found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
       @if($brokers->hasPages())
<div class="card-footer d-none d-md-block">
    {{ $brokers->links() }}
</div>
@endif
    </div>
</div>

    <!--    <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Showing 6 of 20 boost requests</small>
                <div>
                    <button class="btn btn-outline-secondary btn-sm me-2">Previous</button>
                    <button class="btn btn-outline-secondary btn-sm">Next</button>
                </div>
            </div>
        </div>  -->

    </div>
</div>



<!--view Modal --> 
<div class="modal fade" id="brokerDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content broker-details-modal">

            <div class="modal-header border-bottom-dotted">
                <h5 class="modal-title">Broker Application Details</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div id="brokerProfilePicture"></div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <p id="brokerFullName"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <p id="brokerPhone"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">License Number</label>
                            <p id="brokerLicense"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Experience</label>
                            <p id="brokerExperience"></p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Experience Type</label>
                            <p id="brokerExperienceType"></p>  
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p id="brokerEmail"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Company</label>
                            <p id="brokerCompany"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <p id="brokerAddress"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Application Date</label>
                            <p id="brokerAppDate"></p>
                        </div>
                    </div>
                </div>

                <!-- Documents Section -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Documents</label>

                    <!-- Profile Picture Document -->
                    <div class="document-item d-flex align-items-center justify-content-between p-3 border rounded mb-2">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-circle text-primary me-3 fs-3"></i>
                            <div>
                                <p class="mb-0 fw-500" id="profileFileName">Profile Picture</p>
                                <small class="text-muted" id="profileFileInfo">JPG/PNG Image</small>
                            </div>
                        </div>
                        <a href="#" id="viewProfileLink" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>

                    <!-- License Document -->
                    <div class="document-item d-flex align-items-center justify-content-between p-3 border rounded mb-2">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf text-danger me-3 fs-3"></i>
                            <div>
                                <p class="mb-0 fw-500" id="licenseFileName">License Certificate</p>
                                <small class="text-muted" id="licenseFileInfo">PDF Document</small>
                            </div>
                        </div>
                        <a href="#" id="viewLicenseLink" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                    </div>

                    <!-- Insurance Document -->
                    <div class="document-item d-flex align-items-center justify-content-between p-3 border rounded mb-2"> 
                        <div class="d-flex align-items-center"> 
                            <i class="bi bi-file-earmark-pdf text-danger me-3 fs-3"></i>
                            <div> 
                                <p class="mb-0 fw-500" id="insuranceFileName">Insurance Certificate</p> 
                                <small class="text-muted" id="insuranceFileInfo">PDF Document</small> 
                            </div> 
                        </div> 
                        <a href="#" id="viewInsuranceLink" target="_blank" class="btn btn-sm btn-outline-secondary">View</a> 
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Professional Description</label>
                    <div id="brokerAdditionalInfo" class="p-3 bg-light rounded"></div>
                </div>

            </div>

            <!-- Modal Footer with Actions -->
            <div class="modal-footer border-top-dotted">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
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
    .mobile-brokers-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-broker-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with name and status */
    .mobile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-name {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
    }
    
    .mobile-email {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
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
    
    /* Date section */
    .mobile-date-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
        text-align: center;
    }
    
    .mobile-date {
        font-weight: 600;
        font-size: 0.95rem;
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
        min-width: 60px;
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
    
    .mobile-action-btn.delete {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    
    /* Badge styles */
    .badge.bg-warning { background: #ffc107; color: #212529; }
    .badge.bg-success { background: #28a745; color: white; }
    .badge.bg-danger { background: #dc3545; color: white; }
    .badge.bg-secondary { background: #6c757d; color: white; }
    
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
}

/* Desktop styles - hide mobile container on desktop */
@media (min-width: 768px) {
    .mobile-brokers-container {
        display: none;
    }
}
</style>
@endpush


<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. APPROVE BUTTONS
    document.querySelectorAll('.approve-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const brokerId = this.getAttribute('data-broker-id');
            updateBrokerStatus(brokerId, 'approved');
        });
    });
    
    // 2. REJECT BUTTONS
    document.querySelectorAll('.reject-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const brokerId = this.getAttribute('data-broker-id');
            updateBrokerStatus(brokerId, 'rejected');
        });
    });
    
    // 3. CANCEL/RESET BUTTONS
    document.querySelectorAll('.cancel-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const brokerId = this.getAttribute('data-broker-id');
            updateBrokerStatus(brokerId, 'pending');
        });
    });
    
    // 4. VIEW BUTTONS - FILL MODAL WITH DATA
document.querySelectorAll('.view-broker-btn').forEach(button => {
    button.addEventListener('click', function() {
        const data = this.dataset;
        
        // Fill basic info
        if (data.fullname) document.getElementById('brokerFullName').innerText = data.fullname;
        if (data.phone) document.getElementById('brokerPhone').innerText = data.phone;
        if (data.license) document.getElementById('brokerLicense').innerText = data.license;
        if (data.experience) document.getElementById('brokerExperience').innerText = data.experience;
        if (data.experienceType) {document.getElementById('brokerExperienceType').innerText = data.experienceType;}
        if (data.email) document.getElementById('brokerEmail').innerText = data.email;
        if (data.company) document.getElementById('brokerCompany').innerText = data.company;
        if (data.address) document.getElementById('brokerAddress').innerText = data.address;
        if (data.appdate) document.getElementById('brokerAppDate').innerText = data.appdate;
        if (data.description) document.getElementById('brokerAdditionalInfo').innerText = data.description;
        
        // Handle document paths
        const licensePath = data.licensePath;
        const insurancePath = data.insurancePath;
        const profilePicture = data.profilePicture;
        const profileContainer = document.getElementById('brokerProfilePicture');

        if (profilePicture) {
            // Create image element for profile picture
            const img = document.createElement('img');
            img.src = '/storage/' + profilePicture;
            img.alt = data.fullname || 'Broker Profile';
            img.className = 'img-fluid rounded-circle';
            img.style.width = '120px';
            img.style.height = '120px';
            img.style.objectFit = 'cover';
            
            // Clear container and add image
            profileContainer.innerHTML = '';
            profileContainer.appendChild(img);
            
            // Update profile picture document link
            const profileLink = document.getElementById('viewProfileLink');
            profileLink.href = '/storage/' + profilePicture;
            
            // Extract filename from path
            const profileFileName = profilePicture.split('/').pop();
            document.getElementById('profileFileName').innerText = profileFileName;
            document.getElementById('profileFileInfo').innerText = 'JPG/PNG Image';
            
            profileLink.style.display = 'inline-block';
        } else {
            // Show default icon if no profile picture
            profileContainer.innerHTML = '<i class="bi bi-person-circle text-muted" style="font-size: 80px;"></i>';
            document.getElementById('profileFileName').innerText = 'No profile picture uploaded';
            document.getElementById('profileFileInfo').innerText = '';
            document.getElementById('viewProfileLink').style.display = 'none';
        }
        
        // License document
        if (licensePath) {
            const licenseLink = document.getElementById('viewLicenseLink');
            licenseLink.href = '/storage/' + licensePath;
            
            // Extract filename from path
            const licenseFileName = licensePath.split('/').pop();
            document.getElementById('licenseFileName').innerText = licenseFileName;
            document.getElementById('licenseFileInfo').innerText = 'PDF Document';
            
            licenseLink.style.display = 'inline-block';
        } else {
            document.getElementById('licenseFileName').innerText = 'No license uploaded';
            document.getElementById('licenseFileInfo').innerText = '';
            document.getElementById('viewLicenseLink').style.display = 'none';
        }
        
        // Insurance document
        if (insurancePath) {
            const insuranceLink = document.getElementById('viewInsuranceLink');
            insuranceLink.href = '/storage/' + insurancePath;
            
            // Extract filename from path
            const insuranceFileName = insurancePath.split('/').pop();
            document.getElementById('insuranceFileName').innerText = insuranceFileName;
            document.getElementById('insuranceFileInfo').innerText = 'PDF Document';
            
            insuranceLink.style.display = 'inline-block';
        } else {
            document.getElementById('insuranceFileName').innerText = 'No insurance uploaded';
            document.getElementById('insuranceFileInfo').innerText = '';
            document.getElementById('viewInsuranceLink').style.display = 'none';
        }
        
        // Store broker ID for approve/reject in modal
        const modal = document.getElementById('brokerDetailsModal');
        modal.setAttribute('data-current-broker-id', data.brokerId || '');
    });
});
    
    // 5. MODAL APPROVE BUTTON
    document.querySelectorAll('#brokerDetailsModal .btn-success').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = document.getElementById('brokerDetailsModal');
            const brokerId = modal.getAttribute('data-current-broker-id');
            if (brokerId) {
                updateBrokerStatus(brokerId, 'approved');
            }
        });
    });
    
    // 6. MODAL REJECT BUTTON
    document.querySelectorAll('#brokerDetailsModal .btn-danger').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = document.getElementById('brokerDetailsModal');
            const brokerId = modal.getAttribute('data-current-broker-id');
            if (brokerId) {
                updateBrokerStatus(brokerId, 'rejected');
            }
        });
    });
    
    // 7. VIEW DOCUMENT BUTTONS
    document.querySelectorAll('.view-license-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            alert('License document would open in new tab');
            // To actually open: window.open('/path/to/license.pdf', '_blank');
        });
    });
    
    document.querySelectorAll('.view-insurance-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            alert('Insurance document would open in new tab');
            // To actually open: window.open('/path/to/insurance.pdf', '_blank');
        });
    });
    
    // 8. STATUS UPDATE FUNCTION
    function updateBrokerStatus(brokerId, status) {
        if (!brokerId) {
            alert('Broker ID not found');
            return;
        }
        
        if (!confirm(`Are you sure you want to ${status} this broker?`)) {
            return;
        }
        
        fetch(`/admin/brokers/${brokerId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({status: status})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close modal if open
                const modal = bootstrap.Modal.getInstance(document.getElementById('brokerDetailsModal'));
                if (modal) modal.hide();
                
                // Reload page to show updated status
                location.reload();
            } else {
                alert('Failed: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }
    
// DELETE BUTTON HANDLER
document.querySelectorAll('.delete-broker-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const brokerId = this.getAttribute('data-broker-id') || 
                        this.closest('tr').querySelector('.approve-btn')?.getAttribute('data-broker-id');
        
        if (!brokerId) {
            alert('Broker ID not found');
            return;
        }
        
        if (!confirm('Are you sure you want to delete this broker? This action cannot be undone.')) {
            return;
        }
        
        fetch(`/admin/brokers/${brokerId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from table
                const row = btn.closest('tr');
                row.style.transition = 'opacity 0.3s';
                row.style.opacity = '0';
                
                setTimeout(() => {
                    row.remove();
                    // Show success message
                    alert('Broker deleted successfully');
                }, 300);
            } else {
                alert('Failed to delete: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting');
        });
    });
});


    
    // 9. GLOBAL FUNCTION FOR MODAL BUTTONS
    window.updateStatus = function(brokerId, status) {
        updateBrokerStatus(brokerId, status);
    };
    
    // 10. DEBUG: Log when page loads
    console.log('Broker approvals page loaded');
});
</script>
@endpush
