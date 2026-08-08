@extends('layouts.admin')

@section('content')


<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Request Details #{{ $request->id }}</h1>
        <a href="{{ route('admin.package-requests.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Requests
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Left Column -->
        <div class="col-md-6">
            <!-- User Details Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> User Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Name</label>
                            <div class="fw-bold">{{ $request->name }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Email</label>
                            <div class="fw-bold">{{ $request->email }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Contact</label>
                            <div class="fw-bold">{{ $request->contact_number }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">User ID</label>
                            <div class="fw-bold">{{ $request->user_id }}</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Submitted</label>
                            <div class="fw-bold">
    @if($request->created_at)
        {{ $request->created_at->format('Y-m-d H:i:s') }}
    @else
        N/A
    @endif
</div>
                        </div>
                    </div>
                </div>
            </div>

            
            <!-- Package Details Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i> Package Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Package</label>
                            <div class="fw-bold">{{ $request->price->name }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Duration</label>
                            <div class="fw-bold">{{ $request->price->duration_days }} days</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Type</label>
                            <div>
                                @if($request->is_paid)
                                    <span class="badge bg-success">Paid Package</span>
                                @else
                                    <span class="badge bg-info">Free Package</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Amount</label>
                            <div class="{{ $request->is_paid ? 'text-success fw-bold' : 'text-info fw-bold' }}">
                                @if($request->is_paid)
                                    Rs.{{ number_format($request->amount_paid, 2) }}
                                @else
                                    FREE
                                @endif
                            </div>
                        </div>
                        
                        @php
                            $category_limits = json_decode($request->price->category_limits, true);
                        @endphp
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Posts Limit</label>
                            <div class="fw-bold">{{ isset($category_limits['post']) ? $category_limits['post'] : 0 }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Ads Limit</label>
                            <div class="fw-bold">{{ isset($category_limits['ad']) ? $category_limits['ad'] : 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
            <!-- Status & Actions Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i> Status & Actions</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label text-muted">Current Status</label>
                        <div>
                            @if($request->status == 'pending')
                                <span class="badge bg-warning fs-6 px-3 py-2">PENDING</span>
                            @elseif($request->status == 'approved')
                                <span class="badge bg-success fs-6 px-3 py-2">APPROVED</span>
                            @else
                                <span class="badge bg-danger fs-6 px-3 py-2">REJECTED</span>
                            @endif
                        </div>
                    </div>

                    @if($request->status == 'approved')
                        <div class="mb-4">
                            <h6 class="mb-3"><i class="fas fa-calendar-check me-2"></i>Approval Details</h6>
                            <div class="row">
                                <!-- Line 1: Approved At -->
                            <div class="fw-bold">
                                @if($request->approved_at)
                                    {{ $request->approved_at->format('Y-m-d H:i:s') }}
                                @else
                                    N/A
                                @endif
                            </div>

                            <!-- Line 2: Starts At -->
                            <div class="fw-bold">
                                @if($request->starts_at)
                                    {{ $request->starts_at->format('Y-m-d H:i:s') }}
                                @else
                                    N/A
                                @endif
                            </div>

                            <!-- Line 3: Expires At -->
                            <div class="fw-bold">
                                @if($request->expires_at)
                                    {{ $request->expires_at->format('Y-m-d H:i:s') }}
                                @else
                                    N/A
                                @endif
                            </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">Days Remaining</small>
                                    <div>
                                        @php
                                            $daysRemaining = now()->diffInDays($request->expires_at, false);
                                        @endphp
                                        @if($daysRemaining > 0)
                                            <span class="text-success fw-bold">{{ $daysRemaining }} days</span>
                                        @else
                                            <span class="text-danger fw-bold">Expired</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

              @if($request->payment_receipt)
    @php
        // If filename already includes "payment-receipts/" remove it
        $filename = $request->payment_receipt;
        
        // Remove "payment-receipts/" if it's at the beginning
        if (strpos($filename, 'payment-receipts/') === 0) {
            $filename = str_replace('payment-receipts/', '', $filename);
        }
        
        $storagePath = 'storage/payment-receipts/' . $filename;
        $assetUrl = asset($storagePath);
    @endphp
    
    <div class="mb-4">
        <h6 class="mb-3"><i class="fas fa-receipt me-2"></i>Payment Receipt</h6>
        
        <!-- Show the image -->
        <div class="mb-3 border p-2 bg-light text-center rounded">
            <img src="{{ $assetUrl }}" 
                 alt="Payment Slip"
                 class="img-fluid"
                 style="max-height: 300px; width: auto; cursor: pointer;"
                 onclick="window.open(this.src, '_blank')">
        </div>
        
        <!-- Action buttons -->
        <div class="d-flex gap-2">
            <!-- View in new tab -->
            <a href="{{ $assetUrl }}" 
               target="_blank" 
               class="btn btn-primary">
                <i class="fas fa-external-link-alt me-2"></i> View Full Screen
            </a>
            
            <!-- Download -->
            <a href="{{ $assetUrl }}" 
               download="{{ $filename }}"
               class="btn btn-success">
                <i class="fas fa-download me-2"></i> Download
            </a>
        </div>
        
        <!-- File info -->
        <div class="mt-2">
            <small class="text-muted">
                <i class="fas fa-file-image me-1"></i>
                File: {{ $filename }}
            </small>
        </div>
    </div>
@else
    <!-- No payment receipt -->
    <div class="mb-4">
        <h6 class="mb-3"><i class="fas fa-receipt me-2"></i>Payment Receipt</h6>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            No payment receipt uploaded.
        </div>
    </div>
@endif

<!-- Payment Code Section -->
<div class="mb-4">
    <h6 class="mb-3"><i class="fas fa-key me-2"></i>Payment Code</h6>
    @if($request->payment_code)
        <div class="border p-3 bg-light rounded">
            <div class="d-flex align-items-center">
                <span class="badge bg-primary me-2" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    <i class="fas fa-lock me-1"></i> {{ $request->payment_code }}
                </span>
                <span class="text-muted">
                    <i class="fas fa-check-circle text-success me-1"></i> 
                    Code submitted by user
                </span>
            </div>
        </div>
    @else
        <div class="alert alert-secondary">
            <i class="fas fa-info-circle me-2"></i>
            No payment code provided.
        </div>
    @endif
</div>

                    @if($request->status == 'pending')
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="mb-3"><i class="fas fa-hand-pointer me-2"></i>Approve/Reject Request</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <form action="{{ route('admin.package-requests.approve', $request->id) }}" 
                                          method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100"
                                                onclick="return confirm('Are you sure you want to approve this package?')">
                                            <i class="fas fa-check me-2"></i> Approve
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-6">
                                    <form action="{{ route('admin.package-requests.reject', $request->id) }}" 
                                          method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100"
                                                onclick="return confirm('Are you sure you want to reject this request?')">
                                            <i class="fas fa-times me-2"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #eaeaea;
        margin-bottom: 1.5rem;
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #eaeaea;
        padding: 1rem 1.5rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
    
    .progress {
        border-radius: 5px;
    }
    
    .progress-bar {
        border-radius: 5px;
    }
    
    .btn {
        border-radius: 5px;
        padding: 0.5rem 1rem;
    }
    
    .form-label {
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endsection