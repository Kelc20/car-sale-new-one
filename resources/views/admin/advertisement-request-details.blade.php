@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Request Details #{{ $request->id }}</h1>
        <a href="{{ route('admin.advertisement-requests.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="row">
        <!-- Company Details -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5>Company Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Company:</strong> {{ $request->company_name }}</p>
                    <p><strong>User:</strong> {{ $request->user->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $request->email }}</p>
                    <p><strong>Phone:</strong> {{ $request->phone }}</p>
                </div>
            </div>

            <!-- Advertisement Details -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5>Advertisement Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Type:</strong> {{ str_replace('-', ' ', ucfirst($request->ad_type)) }}</p>
                    <p><strong>Duration:</strong> {{ $request->duration_days }} days</p>
                    <p><strong>Target:</strong> {{ $request->target_audience ?? 'All Users' }}</p>
                    <p><strong>Submitted:</strong> {{ $request->created_at->format('Y-m-d H:i:s') }}</p>
                    
                    <!-- Date Section - ONLY SHOW AFTER APPROVAL -->
                    @if($request->status == 'approved' && $request->start_date && $request->end_date)
                        <hr>
                        <h6 class="text-primary">Advertisement Period</h6>
                        <div class="alert alert-success mt-2">
                            <p><strong>Start Date:</strong> {{ $request->start_date->format('Y-m-d') }}</p>
                            <p><strong>End Date:</strong> {{ $request->end_date->format('Y-m-d') }}</p>
                            <p><strong>Status:</strong> 
                                @if(now()->lt($request->start_date))
                                    <span class="badge bg-info">Scheduled</span>
                                @elseif(now()->gte($request->start_date) && now()->lte($request->end_date))
                                    <span class="badge bg-success">Active</span>
                                @elseif(now()->gt($request->end_date))
                                    <span class="badge bg-secondary">Expired</span>
                                @endif
                            </p>
                        </div>
                    @endif
                    
                    @if($request->notes)
                        <hr>
                        <p><strong>Notes:</strong> {{ $request->notes }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status and Payment -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <h5>Status</h5>
                </div>
                <div class="card-body">
                    <p><strong>Request:</strong> 
                        @if($request->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($request->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </p>
                    <p><strong>Payment:</strong> 
                        @if($request->payment_status == 'free')
                            <span class="badge bg-info">Free (Package)</span>
                        @elseif($request->payment_status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Payment Details -->
            @if($request->payment)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5>Payment Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Amount:</strong> Rs. {{ number_format($request->payment->amount, 2) }}</p>
                    <p><strong>Payer:</strong> {{ $request->payment->name }}</p>
                    <p><strong>Contact:</strong> {{ $request->payment->contact_no }}</p>
                    <p><strong>Code:</strong> {{ $request->payment->payment_code_used ?? 'N/A' }}</p>
                    
                    @if($request->payment->paymentSlip)
                        <p><strong>Payment Slip:</strong></p>
                        <img src="{{ asset('storage/' . $request->payment->paymentSlip->path) }}" 
                             style="max-width: 100%; max-height: 200px;">
                    @endif
                </div>
            </div>
            @endif

            <!-- Advertisement Image -->
            @if($request->image)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5>Advertisement Image</h5>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $request->image->path) }}" 
                         style="max-width: 100%; max-height: 300px;">
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Approve/Reject Buttons for Pending Requests -->
    @if($request->status == 'pending')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="{{ route('admin.advertisement-requests.approve', $request->id) }}" method="POST">
                        @csrf
                    <!--    <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Upon approval:</strong><br>
                            Start Date: <strong>{{ now()->format('Y-m-d') }}</strong> (today)<br>
                            End Date: <strong>{{ now()->addDays($request->duration_days)->format('Y-m-d') }}</strong><br>
                            <small>Duration: {{ $request->duration_days }} days</small>
                        </div>  -->
                        <button type="submit" class="btn btn-success w-100">Approve Request</button>
                    </form>
                </div>
                <div class="col-md-6">
                   <form action="{{ route('admin.advertisement-requests.reject', $request->id) }}" method="POST">
                        @csrf
                    <!--    <div class="mb-3">
                            <label>Rejection Reason</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                        </div> -->
                        <button type="submit" class="btn btn-danger w-100">Reject Request</button>
                    </form> 
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection