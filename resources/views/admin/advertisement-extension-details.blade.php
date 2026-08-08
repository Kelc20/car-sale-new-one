@extends('layouts.admin')

@section('title', 'Extension Request Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Extension Request #{{ $advertisement->id }}</h1>
        <div>
            <a href="{{ route('admin.advertisement-extensions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('admin.advertisement-requests.show', $advertisement->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-megaphone"></i> View Main Ad
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Details - Left Column -->
        <div class="col-md-8">
            <!-- Advertisement Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Advertisement Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Company Name</label>
                            <p class="fw-bold">{{ $advertisement->company_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Ad Type</label>
                            <p class="fw-bold">{{ str_replace('-', ' ', ucfirst($advertisement->ad_type)) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Email</label>
                            <p class="fw-bold">{{ $advertisement->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Phone</label>
                            <p class="fw-bold">{{ $advertisement->phone }}</p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Duration</label>
                            <p class="fw-bold">{{ $advertisement->duration_days }} days</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Extension Details -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Extension Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">Current End Date</label>
                            <p class="fw-bold text-danger">
                                {{ $advertisement->end_date ? $advertisement->end_date->format('Y-m-d') : 'N/A' }}
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">Previous End Date</label>
                            <p class="fw-bold">
                                {{ $advertisement->previous_end_date ? $advertisement->previous_end_date->format('Y-m-d') : 'N/A' }}
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">Extension Days</label>
                            <p class="fw-bold text-success">{{ $advertisement->extended_days }} days</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">Extension Status</label>
                            <p>
                                @if($advertisement->extension_status == 'pending')
                                    <span class="badge bg-warning fs-6">Pending</span>
                                @elseif($advertisement->extension_status == 'approved')
                                    <span class="badge bg-success fs-6">Approved</span>
                                @elseif($advertisement->extension_status == 'rejected')
                                    <span class="badge bg-danger fs-6">Rejected</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">Requested On</label>
                            <p class="fw-bold">{{ $advertisement->updated_at->format('Y-m-d H:i') }}</p>
                        </div>
                        @if($advertisement->extension_status == 'approved' && $advertisement->end_date)
                        <div class="col-md-4 mb-3">
                            <label class="text-muted">New End Date</label>
                            <p class="fw-bold text-success">{{ $advertisement->end_date->format('Y-m-d') }}</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($advertisement->notes)
                    <div class="mt-3">
                        <label class="text-muted">Additional Notes</label>
                        <p class="bg-light p-3 rounded">{{ $advertisement->notes }}</p>
                    </div>
                    @endif

                    @if($advertisement->rejection_reason && $advertisement->extension_status == 'rejected')
                    <div class="mt-3">
                        <label class="text-muted text-danger">Rejection Reason</label>
                        <p class="bg-danger bg-opacity-10 p-3 rounded text-danger">
                            {{ $advertisement->rejection_reason }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- User Information -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Name</label>
                            <p class="fw-bold">{{ $advertisement->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Email</label>
                            <p class="fw-bold">{{ $advertisement->user->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Payment Code</label>
                            <p class="fw-bold">{{ $advertisement->user->payment_code ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Right Column -->
        <div class="col-md-4">
            <!-- Payment Details -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    @if($advertisement->payment)
                        <div class="mb-3">
                            <label class="text-muted">Amount</label>
                            <h4 class="text-success">Rs. {{ number_format($advertisement->payment->amount, 2) }}</h4>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted">Payment Code Used</label>
                            <p class="fw-bold">{{ $advertisement->payment->payment_code_used ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted">Contact Number</label>
                            <p class="fw-bold">{{ $advertisement->payment->contact_no ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted">Address</label>
                            <p>{{ $advertisement->payment->address ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted">Payment Status</label>
                            <p>
                                @if($advertisement->payment->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($advertisement->payment->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($advertisement->payment->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </p>
                        </div>
                    @else
                        <p class="text-muted">No payment record found</p>
                    @endif
                </div>
            </div>

            <!-- Payment Slip -->
            @if($advertisement->payment && $advertisement->payment->paymentSlip)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Payment Slip</h5>
                </div>
                <div class="card-body text-center">
                    @php
                        $slipPath = asset('storage/' . $advertisement->payment->paymentSlip->path);
                        $extension = pathinfo($advertisement->payment->paymentSlip->path, PATHINFO_EXTENSION);
                    @endphp
                    
                    @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ $slipPath }}" 
                             class="img-fluid mb-3" 
                             style="max-height: 200px; border: 1px solid #dee2e6; border-radius: 5px; cursor: pointer;"
                             onclick="window.open(this.src, '_blank')"
                             alt="Payment Slip">
                    @else
                        <div class="border p-4 mb-3">
                            <i class="bi bi-file-pdf fs-1 text-danger"></i>
                            <p>PDF Document</p>
                        </div>
                    @endif
                    
                    <div>
                        <a href="{{ $slipPath }}" 
                           target="_blank" 
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-download"></i> View Full Size
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons (Only for pending requests) -->
            @if($advertisement->extension_status == 'pending')
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <!-- Approve Button -->
                    <button type="button" class="btn btn-success w-100 mb-2" 
                            data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="bi bi-check-circle"></i> Approve Extension
                    </button>
                    
                    <!-- Reject Button -->
                    <button type="button" class="btn btn-danger w-100" 
                            data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle"></i> Reject Extension
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Approve Extension Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.advertisement-extensions.approve', $advertisement->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to approve this extension request?</p>
                    
                    <div class="alert alert-info">
                        <strong>Extension Days:</strong> {{ $advertisement->extended_days }} days<br>
                        <strong>Current End Date:</strong> {{ $advertisement->end_date ? $advertisement->end_date->format('Y-m-d') : 'N/A' }}<br>
                        <strong>New End Date:</strong> 
                        @if($advertisement->end_date)
                            @if($advertisement->end_date->isPast())
                                {{ now()->addDays($advertisement->extended_days)->format('Y-m-d') }}
                            @else
                                {{ $advertisement->end_date->copy()->addDays($advertisement->extended_days)->format('Y-m-d') }}
                            @endif
                        @else
                            {{ now()->addDays($advertisement->extended_days)->format('Y-m-d') }}
                        @endif
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle"></i> This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve Extension</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Reject Extension Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.advertisement-extensions.reject', $advertisement->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="4" placeholder="Please provide a reason for rejection..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Extension</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert:not(.alert-info)').forEach(function(alert) {
            alert.style.display = 'none';
        });
    }, 5000);
</script>
@endpush
@endsection