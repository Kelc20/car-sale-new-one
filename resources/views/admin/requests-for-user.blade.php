@extends('layouts.admin') 

@section('title', 'Requests for User')

@section('content')
<div class="main-content">
    <div class="mb-4">
        <a href="{{ route('admin.advice-requests.index') }}" class="text-primary" style="text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Back to All Users
        </a>
    </div>

    <h2 class="page-title">Requests for {{ $user->name }}</h2>

    <div class="card mt-3">
        <div class="card-body">
            <!-- Search -->
            <div class="row mb-3">
                <div class="col-12">
                    <form action="{{ route('admin.user.requests', $user->id) }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search requests..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Requests Table -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Post Title</th>
                            <th>User</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                        <tr>
                            <td data-label="Post Title">
                                <strong>{{ $request->post->title }}</strong><br>
                                <small class="text-muted">{{ $request->post->category->name ?? 'N/A' }}</small>
                            </td>
                            <td data-label="User">{{ $request->post->user->username }}</td>
                            <td data-label="Submitted Date">{{ $request->created_at->format('d/m/Y') }}</td>
                            <td data-label="Status">
                                <span class="badge 
                                    @if($request->status == 'Pending') badge-pending
                                    @elseif($request->status == 'Approved') badge-approved
                                    @else badge-rejected @endif">
                                    {{ $request->status }}
                                </span>
                            </td>
                            <td data-label="Actions">
                                <a href="{{ route('admin.requests.show', $request->id) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if($request->status == 'Pending')
                                <form action="{{ route('admin.requests.approve', $request->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                        <i class="bi bi-check2"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.requests.reject', $request->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Showing {{ $requests->firstItem() }} of {{ $requests->total() }} requests
                </small>
                <div>
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
