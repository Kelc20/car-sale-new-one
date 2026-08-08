@extends('layouts.admin')

@section('title', 'Advice Requests')

@section('content')

<div class="main-content">
    <h2 class="page-title mb-4">Advice Requests</h2>

   <!-- Search + Filter Card -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/admin/advice-requests">
            <div class="row g-3 align-items-end">
                <!-- Search Box -->
                <div class="col-12 col-md-4">
                    <label class="form-label small">Search</label>
                    <div class="input-group">
                        <input 
                            type="text" 
                            name="search" 
                            class="form-control" 
                            placeholder="Search by name, email..."
                            value="{{ request('search') }}"
                        >
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Filter Dropdown -->
                <div class="col-12 col-md-4">
                    <label class="form-label small">Filter by Status</label>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-funnel"></i> 
                            @if(request('status') == 'pending') Pending
                            @elseif(request('status') == 'replied') Replied
                            @elseif(request('status') == 'completed') Completed
                            @else All Requests
                            @endif
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/admin/advice-requests">All Requests</a></li>
                            <li><a class="dropdown-item" href="/admin/advice-requests?status=pending">Pending</a></li>
                            <li><a class="dropdown-item" href="/admin/advice-requests?status=replied">Replied</a></li>
                            <li><a class="dropdown-item" href="/admin/advice-requests?status=completed">Completed</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Clear Button -->
                <div class="col-12 col-md-4">
                    @if(request('search') || request('status'))
                    <a href="/admin/advice-requests" class="btn btn-danger w-100">
                        <i class="bi bi-x-circle"></i> Clear All Filters
                    </a>
                    @else
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-funnel"></i> No Active Filters
                    </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Advice Container - Add this after the filter card -->
<div class="mobile-advice-container">
    @forelse($adviceRequests as $request)
    @php
        // Map database values to display names
        $adviceTypes = [
            'buying_advice' => 'Buying Advice',
            'maintenance' => 'Maintenance',
            'repair' => 'Repair'
        ];
        $displayType = $adviceTypes[$request->advice_type] ?? ucfirst(str_replace('_', ' ', $request->advice_type));
        
        // Map categories to display names
        $categoryLabels = [
            'personal' => 'Personal Vehicles',
            'commercial' => 'Commercial Vehicles',
            'construction' => 'Construction Vehicles',
            'agri' => 'Agricultural Vehicles',
            'electric' => 'Electric Vehicles',
            'luxury' => 'Luxury Vehicles',
            'industry' => 'Industrial Vehicles',
            'other' => 'Other Vehicle Type'
        ];
        
        $category = $request->vehicle_category;
        $label = $categoryLabels[$category] ?? ucfirst($category);
        
        $statusClasses = [
            'pending' => 'bg-warning',
            'replied' => 'bg-success'
        ];
        
        $statusLabels = [
            'pending' => 'Pending',
            'replied' => 'Replied' 
        ];
        
        $status = $request->status;
        $statusClass = $statusClasses[$status] ?? 'badge-secondary';
        $statusLabel = $statusLabels[$status] ?? ucfirst($status);
        
        // Format consultation format for display
        $formatMap = [
            'phone' => 'Phone Call',
            'video' => 'Video Call',
            'in_person' => 'In-Person Meeting'
        ];
        $displayConsultation = $formatMap[$request->consultation_format] ?? $request->consultation_format;
        
        // Format preferred time
        $timeMap = [
            'morning' => 'Morning',
            'afternoon' => 'Afternoon',
            'evening' => 'Evening'
        ];
        $displayTime = $timeMap[$request->preferred_time] ?? $request->preferred_time;
    @endphp
    
    <div class="mobile-advice-card">
        {{-- Card Header --}}
        <div class="mobile-card-header">
            <div>
                <div class="mobile-advice-type">{{ $displayType }}</div>
                <div class="mobile-category">{{ $label }}</div>
            </div>
            <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>
        
        {{-- User Section --}}
        <div class="mobile-user-section">
            <div class="mobile-user-name">{{ $request->name }}</div>
            <div class="mobile-user-contact">
                <i class="bi bi-envelope"></i> {{ $request->email }}
            </div>
            <div class="mobile-user-contact">
                <i class="bi bi-telephone"></i> {{ $request->phone }}
            </div>
        </div>
        
        {{-- Info Grid --}}
        <div class="mobile-info-grid">
            <div class="mobile-info-item">
                <div class="mobile-info-label">Consultation</div>
                <div class="mobile-info-value">{{ $displayConsultation ?? 'N/A' }}</div>
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Urgency</div>
                <div class="mobile-info-value">{{ ucfirst($request->urgency_level) }}</div>
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Preferred Date</div>
                <div class="mobile-info-value">{{ $request->preferred_date ? date('m/d/Y', strtotime($request->preferred_date)) : 'N/A' }}</div>
            </div>
            <div class="mobile-info-item">
                <div class="mobile-info-label">Preferred Time</div>
                <div class="mobile-info-value">{{ $displayTime ?? 'N/A' }}</div>
            </div>
        </div>
        
        {{-- Date --}}
        <div class="mobile-date-section">
            <span class="mobile-info-label">Request Date</span>
            <div class="mobile-date">{{ $request->created_at->format('m/d/Y') }}</div>
        </div>
        
        {{-- Action Buttons --}}
        <div class="mobile-actions">
            <button class="mobile-action-btn view view-advice-btn"
                    data-id="{{ $request->id }}"
                    data-subject="{{ $displayType }}"
                    data-category="{{ $label }}"
                    data-user="{{ $request->name }}"
                    data-email="{{ $request->email }}"
                    data-phone="{{ $request->phone }}"
                    data-date="{{ $request->created_at->format('m/d/Y') }}"
                    data-status="{{ $statusLabel }}"
                    data-status-class="{{ $statusClass }}"
                    data-type="Advice Request"
                    data-advice-type="{{ $request->advice_type }}"
                    data-vehicle-category="{{ $request->vehicle_category }}"
                    data-consultation-format="{{ $request->consultation_format }}"
                    data-urgency-level="{{ $request->urgency_level }}"
                    data-preferred-date="{{ $request->preferred_date }}"
                    data-preferred-time="{{ $request->preferred_time }}"
                    data-vehicle-info="{{ $request->vehicle_information }}"
                    data-specific-question="{{ $request->specific_question }}">
                <i class="bi bi-eye"></i> View
            </button>
            
            <button class="mobile-action-btn email" onclick="window.open('mailto:{{ $request->email }}')">
                <i class="bi bi-envelope"></i> Email
            </button>
            
            <button class="mobile-action-btn phone" onclick="window.open('tel:{{ $request->phone }}')">
                <i class="bi bi-telephone"></i> Call
            </button>
        </div>
    </div>
    @empty
    <div class="mobile-empty-state">
        <i class="bi bi-inbox"></i>
        <h5>No advice requests found</h5>
        <p class="text-muted">Requests will appear here after users submit them from the frontend.</p>
    </div>
    @endforelse
    
    {{-- Mobile Pagination --}}
    @if($adviceRequests->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4">
        <small class="text-muted">
            Showing {{ $adviceRequests->firstItem() }} to {{ $adviceRequests->lastItem() }} of {{ $totalRequests }} advice requests
        </small>
        <div>
            @if($adviceRequests->previousPageUrl())
                <a href="{{ $adviceRequests->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Prev</a>
            @else
                <button class="btn btn-outline-secondary btn-sm me-2" disabled>Prev</button>
            @endif
            
            @if($adviceRequests->nextPageUrl())
                <a href="{{ $adviceRequests->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next</a>
            @else
                <button class="btn btn-outline-secondary btn-sm" disabled>Next</button>
            @endif
        </div>
    </div>
    @endif
</div>

   <!-- Advice Requests Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Type Of Advice</th>
                        <th>Vehicle Category</th>
                        <th>User</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($adviceRequests as $request)
                    <tr>
                        <td>
                            @php
                                // Map database values to display names
                                $adviceTypes = [
                                    'buying_advice' => 'Buying Advice',
                                    'maintenance' => 'Maintenance',
                                    'repair' => 'Repair'
                                ];
                                $displayType = $adviceTypes[$request->advice_type] ?? ucfirst(str_replace('_', ' ', $request->advice_type));
                            @endphp
                            {{ $displayType }}
                        </td>
                        
                        <td>
                                @php
                                    // Map categories to display names
                                    $categoryLabels = [
                                        'personal' => 'Personal Vehicles',
                                        'commercial' => 'Commercial Vehicles',
                                        'construction' => 'Construction Vehicles',
                                        'agri' => 'Agricultural Vehicles',
                                        'electric' => 'Electric Vehicles',
                                        'luxury' => 'Luxury Vehicles',
                                        'industry' => 'Industrial Vehicles',
                                        'other' => 'Other Vehicle Type'
                                    ];
                                    
                                    $category = $request->vehicle_category;
                                    $label = $categoryLabels[$category] ?? ucfirst($category);
                                @endphp
                                {{ $label }}
                            </td>

                        <td>
                            <div class="user-cell">
                                <strong>{{ $request->name }}</strong>
                                <small class="d-block text-muted">{{ $request->email }}</small>
                                
                            </div>
                        </td>

                        <td>{{ $request->created_at->format('m/d/Y') }}</td>
                        
                        <td>
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-warning',
                                    'replied' => 'bg-success'
                                ];
                                
                                $statusLabels = [
                                    'pending' => 'Pending',
                                    'replied' => 'Replied' 
                                ];
                                
                                $status = $request->status;
                                $statusClass = $statusClasses[$status] ?? 'badge-secondary';
                                $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>

                        <td>
                            <button 
                                class="btn btn-sm btn-light view-advice-btn"
                                data-id="{{ $request->id }}"
                                data-subject="{{ $displayType }}"
                                data-category="{{ $label }}"
                                data-user="{{ $request->name }}"
                                data-email="{{ $request->email }}"
                                data-phone="{{ $request->phone }}"
                                data-date="{{ $request->created_at->format('m/d/Y') }}"
                                data-status="{{ $statusLabel }}"
                                data-status-class="{{ $statusClass }}"
                                data-type="Advice Request"
                                
                                // Additional data for detailed view
                                data-advice-type="{{ $request->advice_type }}"
                                data-vehicle-category="{{ $request->vehicle_category }}"
                                data-consultation-format="{{ $request->consultation_format }}"
                                data-urgency-level="{{ $request->urgency_level }}"
                                data-preferred-date="{{ $request->preferred_date }}"
                                data-preferred-time="{{ $request->preferred_time }}"
                                data-vehicle-info="{{ $request->vehicle_information }}"
                                data-specific-question="{{ $request->specific_question }}"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                            <button class="btn btn-sm btn-light" onclick="window.open('mailto:{{ $request->email }}')">
                                <i class="bi bi-envelope"></i>
                            </button>
                            
                            <button class="btn btn-sm btn-light" onclick="window.open('tel:{{ $request->phone }}')">
                                <i class="bi bi-telephone"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">No advice requests found.</p>
                                <small>Requests will appear here after users submit them from the frontend.</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Update the existing pagination to hide on mobile -->
<div class="card-footer d-none d-md-block">
    <div class="d-flex justify-content-between align-items-center">
        @php
            $showingFrom = ($adviceRequests->currentPage() - 1) * $adviceRequests->perPage() + 1;
            $showingTo = min($adviceRequests->currentPage() * $adviceRequests->perPage(), $totalRequests);
        @endphp
        <span class="text-muted">Showing {{ $showingFrom }} to {{ $showingTo }} of {{ $totalRequests }} advice requests</span>
        <div>
            @if($adviceRequests->previousPageUrl())
                <a href="{{ $adviceRequests->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Previous</a>
            @else
                <button class="btn btn-outline-secondary btn-sm me-2" disabled>Previous</button>
            @endif
            
            @if($adviceRequests->nextPageUrl())
                <a href="{{ $adviceRequests->nextPageUrl() }}" class="btn btn-outline-secondary btn-sm">Next</a>
            @else
                <button class="btn btn-outline-secondary btn-sm" disabled>Next</button>
            @endif
        </div>
    </div>
</div>
</div>

<!-- Advice Modal -->
<div class="modal fade" id="adviceRequestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">Advice Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 id="adviceSubject" class="mb-2">Advice Request</h4>
                            <small id="adviceFrom" class="text-muted">From: - • -</small>
                        </div>
                        <span id="adviceStatus" class="badge">-</span>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <span id="adviceCategory" class="badge">-</span>
                        <span id="adviceType" class="badge bg-danger">Advice Request</span>
                        <span id="adviceConsultation" class="badge bg-info d-none">-</span>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="mb-3"><u>Contact Information</u></h6>
                        <p><strong>Name:</strong> <span id="modalName">-</span></p>
                        <p><strong>Email:</strong> <span id="modalEmail">-</span></p>
                        <p><strong>Phone:</strong> <span id="modalPhone">-</span></p>
                        <p><strong>Request Date:</strong> <span id="modalDate">-</span></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3"><u>Request Details</u></h6>
                        <p><strong>Advice Type:</strong> <span id="modalAdviceType">-</span></p>
                        <p><strong>Vehicle Category:</strong> <span id="modalVehicleCategory">-</span></p>
                        <p><strong>Consultation Format:</strong> <span id="modalConsultationFormat">-</span></p>
                        <p><strong>Urgency Level:</strong> <span id="modalUrgencyLevel">-</span></p>
                        <p><strong>Preferred Date:</strong> <span id="modalPreferredDate">-</span></p>
                        <p><strong>Preferred Time:</strong> <span id="modalPreferredTime">-</span></p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="mb-3">Vehicle Information</h6>
                    <p id="modalVehicleInfo" class="border p-3 rounded bg-light">No information provided</p>
                </div>

                <div class="mb-4">
                    <h6 class="mb-3">Specific Question / Concern</h6>
                    <p id="modalSpecificQuestion" class="border p-3 rounded bg-light">-</p>
                </div>

                <h4 class="mb-3">---------------------- Admin Reply Section ------------------------------- </h6>

                <!-- Reply Section -->
                    <div class="mb-4">
                        <h6 class="mb-3">Your Response / Advice</h6>
                        <textarea 
                            id="replyText" 
                            class="form-control" 
                            rows="5" 
                            placeholder="Type your professional advice here..."></textarea>
                        <div class="form-text">This response will be emailed to the user.</div>
                    </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                     
                    <button type="button" id="sendQuickReplyBtn" class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Send Quick Reply
                    </button>

                    <a href="#" id="modalEmailBtn" class="btn btn-primary">
                        <i class="bi bi-envelope me-1"></i> Reply via Email
                    </a>

                    <a href="#" id="modalCallBtn" class="btn btn-success">
                        <i class="bi bi-telephone me-1"></i> Call Client
                    </a>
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
    .mobile-advice-container {
        display: block !important;
    }
    
    /* Mobile card styling */
    .mobile-advice-card {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Card header with advice type and status */
    .mobile-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-advice-type {
        font-weight: 600;
        font-size: 1rem;
        color: #212529;
    }
    
    .mobile-category {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    /* User section */
    .mobile-user-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-user-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: #212529;
        margin-bottom: 0.25rem;
    }
    
    .mobile-user-contact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    .mobile-user-contact i {
        font-size: 0.9rem;
    }
    
    /* Info grid */
    .mobile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    
    .mobile-info-item {
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 6px;
    }
    
    .mobile-info-label {
        font-size: 0.65rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.2rem;
    }
    
    .mobile-info-value {
        font-size: 0.85rem;
        color: #212529;
        font-weight: 500;
    }
    
    /* Date section */
    .mobile-date-section {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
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
        cursor: pointer;
    }
    
    .mobile-action-btn i {
        margin-right: 0.25rem;
        font-size: 0.8rem;
    }
    
    .mobile-action-btn:hover {
        background: #f8f9fa;
    }
    
    .mobile-action-btn.view {
        background: #17a2b8;
        color: white;
        border-color: #17a2b8;
    }
    
    .mobile-action-btn.email {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
    
    .mobile-action-btn.phone {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    
    /* Badge styles */
    .badge.bg-warning { background: #ffc107; color: #212529; }
    .badge.bg-success { background: #28a745; color: white; }
    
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
    .mobile-advice-container {
        display: none;
    }
}
</style>
@endpush


<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentRequestId = null;
    
    // 1. View button handler
    document.querySelectorAll('.view-advice-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Store the request ID
            currentRequestId = this.dataset.id;
            console.log('Request ID:', currentRequestId);
            
            // Get data from button attributes
            const subject = this.dataset.subject;
            const category = this.dataset.category;
            const user = this.dataset.user;
            const email = this.dataset.email;
            const phone = this.dataset.phone;
            const date = this.dataset.date;
            const status = this.dataset.status;
            const statusClass = this.dataset.statusClass;
            
            // Additional database fields
            const consultationFormat = this.dataset.consultationFormat;
            const urgencyLevel = this.dataset.urgencyLevel;
            const preferredDate = this.dataset.preferredDate;
            const preferredTime = this.dataset.preferredTime;
            const vehicleInfo = this.dataset.vehicleInfo;
            const specificQuestion = this.dataset.specificQuestion;

            // Format consultation format for display
            const formatMap = {
                'phone': 'Phone Call',
                'video': 'Video Call',
                'in_person': 'In-Person Meeting'
            };
            
            const displayConsultation = formatMap[consultationFormat] || consultationFormat;
            
            // Format urgency level
            const urgencyMap = {
                'routine': 'Routine - No specific timeframe',
                'low': 'Low Priority - Within 7 days',
                'normal': 'Normal - Within 3-4 days',
                'medium': 'Medium - Within 48 hours',
                'high': 'High - Within 24 hours',
                'urgent': 'Urgent - Same day response',
                'critical': 'Critical - Immediate assistance'
            };
            
            const displayUrgency = urgencyMap[urgencyLevel] || urgencyLevel || 'Not specified';
            
            // Format preferred time
            const timeMap = {
                'morning': 'Morning',
                'afternoon': 'Afternoon',
                'evening': 'Evening'
            };
            
            const displayTime = timeMap[preferredTime] || preferredTime || 'Not specified';

            // Update main header
            document.getElementById('adviceSubject').textContent = subject;
            document.getElementById('adviceFrom').textContent = `From: ${user} • ${date}`;
            
            // Update status badge
            const statusBadge = document.getElementById('adviceStatus');
            statusBadge.textContent = status;
            statusBadge.className = `badge ${statusClass}`;
            
            // Update consultation badge if available
            const consultationBadge = document.getElementById('adviceConsultation');
            if (displayConsultation && displayConsultation !== 'undefined') {
                consultationBadge.textContent = displayConsultation;
                consultationBadge.classList.remove('d-none');
            } else {
                consultationBadge.classList.add('d-none');
            }

            // Update contact information
            document.getElementById('modalName').textContent = user || '-';
            document.getElementById('modalEmail').textContent = email || '-';
            document.getElementById('modalPhone').textContent = phone || '-';
            document.getElementById('modalDate').textContent = date || '-';
            
            // Update request details
            document.getElementById('modalAdviceType').textContent = subject || '-';
            document.getElementById('modalVehicleCategory').textContent = category || '-';
            document.getElementById('modalConsultationFormat').textContent = displayConsultation || '-';
            document.getElementById('modalUrgencyLevel').textContent = displayUrgency;
            document.getElementById('modalPreferredDate').textContent = preferredDate || 'Not specified';
            document.getElementById('modalPreferredTime').textContent = displayTime;
            
            // Update vehicle information
            document.getElementById('modalVehicleInfo').textContent = 
                vehicleInfo && vehicleInfo !== 'null' && vehicleInfo !== 'undefined' ? vehicleInfo : 'No information provided';
            
            // Update specific question
            document.getElementById('modalSpecificQuestion').textContent = specificQuestion || '-';
            
            // Update call button (email button removed)
            const callBtn = document.getElementById('modalCallBtn');
            if (callBtn) {
                callBtn.href = `tel:${phone}`;
            }
            
            // Clear reply textarea
            document.getElementById('replyText').value = '';

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('adviceRequestModal'));
            modal.show();
        });
    });
    
    // 2. Send button handler
    const sendBtn = document.getElementById('sendQuickReplyBtn');
    if (sendBtn) {
        sendBtn.addEventListener('click', function() {
            // Check if we have a request ID
            if (!currentRequestId) {
                alert('Please select a request first!');
                return;
            }
            
            const replyText = document.getElementById('replyText').value.trim();
            
            if (!replyText) {
                alert('Please type your response before sending.');
                return;
            }
            
            // Confirm before sending
            if (!confirm('Are you sure you want to send this response?')) {
                return;
            }
            
            // Show loading
            const originalHTML = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';
            this.disabled = true;
            
            // Send AJAX request
            fetch(`/admin/advice-requests/${currentRequestId}/send-reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reply_text: replyText
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network error');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('✓ Reply sent successfully!');
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('adviceRequestModal'));
                    if (modal) modal.hide();
                    // Refresh page
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('Error: ' + (data.message || 'Failed to send reply'));
                }
            })
            .catch(error => {
                alert('Network error: ' + error.message);
            })
            .finally(() => {
                this.innerHTML = originalHTML;
                this.disabled = false;
            });
        });
    }
});
</script>
@endpush