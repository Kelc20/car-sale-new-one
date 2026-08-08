@extends('layouts.admin')

@section('title', 'Event Applications')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Event Applications</h2>
</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('admin.event.applications') }}" method="GET">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or event..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </form>

        {{-- Event Applications Table --}}
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Applicant</th>
                        <th>Contact</th>
                        <th>Vehicle Interest</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                    <tr>
                        <td data-label="Event Title">
                            <strong>{{ $application->event->title ?? 'N/A' }}</strong>
                        </td>
                        <td data-label="Applicant">
                            <strong>{{ $application->full_name }}</strong>
                        </td>
                        <td data-label="Contact">
                            <div>{{ $application->email }}</div>
                            <small class="text-muted">{{ $application->phone }}</small>
                        </td>
                        <td data-label="Vehicle Interest">{{ ucfirst($application->vehicle_interest) }}</td>
                        <td data-label="Submitted Date">{{ $application->created_at->format('M d, Y') }}</td>
                        <td data-label="Status">
                            @if($application->status === 'approved')
                                <span class="badge badge-approved">Approved</span>
                            @elseif($application->status === 'rejected')
                                <span class="badge badge-rejected">Rejected</span>
                            @else
                                <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td data-label="Actions">
                            <button class="btn btn-sm btn-link text-primary" data-bs-toggle="modal" data-bs-target="#viewModal-{{ $application->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-link text-primary" data-bs-toggle="modal" data-bs-target="#statusModal-{{ $application->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.event.applications.destroy', $application->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-link text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal-{{ $application->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Application Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Event:</strong> {{ $application->event->title ?? 'N/A' }}</p>
                                    <p><strong>Applicant:</strong> {{ $application->full_name }}</p>
                                    <p><strong>Email:</strong> {{ $application->email }}</p>
                                    <p><strong>Phone:</strong> {{ $application->phone }}</p>
                                    <p><strong>Vehicle Interest:</strong> {{ ucfirst($application->vehicle_interest) }}</p>
                                    <p><strong>Status:</strong> {{ ucfirst($application->status) }}</p>
                                    <p><strong>Applied On:</strong> {{ $application->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Update Modal -->
                    <div class="modal fade" id="statusModal-{{ $application->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.event.applications.status', $application->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Status</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select" required>
                                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $application->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No applications found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-4">
            <small class="text-muted">Showing {{ $applications->count() }} of {{ $applications->total() }} applications</small>
            <div>
                {{ $applications->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection