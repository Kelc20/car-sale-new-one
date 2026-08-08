@extends('layouts.admin')

@section('title', 'Shop Details - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Shop Details</h2>
        <a href="{{ route('admin.shop-requests.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="row">
        <!-- Shop Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Shop Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 150px;">Shop Name</th>
                            <td>{{ $shop->shop_name }}</td>
                        </tr>
                        <tr>
                            <th>Category</th>
                            <td>{{ $shop->category->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Owner Name</th>
                            <td>{{ $shop->owner_name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $shop->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $shop->phone }}</td>
                        </tr>
                        <tr>
                            <th>Years in Business</th>
                            <td>{{ $shop->years_in_business }} years</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>
                                {{ $shop->street_address }}<br>
                                {{ $shop->city }}, {{ $shop->state }} {{ $shop->zip_code }}
                            </td>
                        </tr>
                        <tr>
                            <th>Website</th>
                            <td>
                                @if($shop->website)
                                    <a href="{{ $shop->website }}" target="_blank">{{ $shop->website }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($shop->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($shop->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($shop->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Submitted On</th>
                            <td>{{ $shop->created_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <!-- Description -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Business Description</h5>
                </div>
                <div class="card-body">
                    <p>{{ $shop->description }}</p>
                </div>
            </div>
        </div>
        
        <!-- Payment Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    @if($shop->payment)
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 150px;">Payment ID</th>
                                <td>{{ $shop->payment->id }}</td>
                            </tr>
                            <tr>
                                <th>Amount</th>
                                <td>Rs {{ number_format($shop->payment->amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Duration</th>
                                <td>{{ $shop->payment->duration_days }} days</td>
                            </tr>
                            <tr>
                                <th>Payment Code</th>
                                <td>{{ $shop->payment->payment_code_used }}</td>
                            </tr>
                            <tr>
                                <th>Payment Status</th>
                                <td>
                                    @if($shop->payment->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($shop->payment->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($shop->payment->status == 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Submitted On</th>
                                <td>{{ $shop->payment->created_at->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                        
                        <!-- Payment Slip -->
                        @if($paymentSlip)
                            <div class="mt-3">
                                <h6>Payment Slip</h6>
                                <a href="{{ asset('storage/' . $paymentSlip->path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $paymentSlip->path) }}" 
                                         alt="Payment Slip" 
                                         class="img-fluid rounded"
                                         style="max-height: 200px;">
                                </a>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        Uploaded: {{ $paymentSlip->created_at->format('F d, Y h:i A') }}
                                    </small>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning mt-3">
                                No payment slip uploaded
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            No payment record found for this shop
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- User Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    @if($shop->user)
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 150px;">Name</th>
                                <td>{{ $shop->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $shop->user->email }}</td>
                            </tr>
                            <tr>
                                <th>Member Since</th>
                                <td>{{ $shop->user->created_at->format('F d, Y') }}</td>
                            </tr>
                        </table>
                    @else
                        <div class="alert alert-warning">
                            User not found
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Actions -->
            @if($shop->status == 'pending')
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <button class="btn btn-success flex-fill" onclick="approveShop({{ $shop->id }})">
                                <i class="bi bi-check-circle"></i> Approve Shop
                            </button>
                            <button class="btn btn-danger flex-fill" onclick="rejectShop({{ $shop->id }})">
                                <i class="bi bi-x-circle"></i> Reject Shop
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAction">Confirm</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentShopId = null;
let currentAction = null;

function approveShop(id) {
    currentShopId = id;
    currentAction = 'approve';
    $('#confirmTitle').text('Approve Shop');
    $('#confirmMessage').text('Are you sure you want to approve this shop?');
    $('#confirmAction').removeClass('btn-danger').addClass('btn-success');
    $('#confirmModal').modal('show');
}

function rejectShop(id) {
    currentShopId = id;
    currentAction = 'reject';
    $('#confirmTitle').text('Reject Shop');
    $('#confirmMessage').text('Are you sure you want to reject this shop?');
    $('#confirmAction').removeClass('btn-success').addClass('btn-danger');
    $('#confirmModal').modal('show');
}

$('#confirmAction').click(function() {
    if (!currentShopId || !currentAction) return;
    
    $.ajax({
        url: '/admin/shop-requests/' + currentShopId + '/' + currentAction,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#confirmModal').modal('hide');
            if (response.success) {
                location.reload();
            } else {
                alert('Error: ' + (response.message || 'Something went wrong'));
            }
        },
        error: function(xhr) {
            alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
        }
    });
});
</script>
@endpush