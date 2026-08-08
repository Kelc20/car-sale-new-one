@extends('layouts.admin')

@section('title', 'Manage Testimonials')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary fw-bold">
                <i class="bi bi-stars me-2"></i>User Experiences / Testimonials
            </h5>
        </div>
        
        <div class="card-body">
            {{-- reviews --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th style="width: 20%;">User Name</th>
                            <th style="width: 15%;">Rating</th>
                            <th style="width: 35%;">Comment</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 20%;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-2 text-primary">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span class="fw-bold text-dark">{{ $review->user_name }}</span>
                                </div>
                            </td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star-fill small {{ $i <= $review->rating ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                                @endfor
                            </td>
                            <td>
                                <span class="text-muted small">{{ $review->comment }}</span>
                            </td>
                            <td>
                                @if($review->status == 0)
                                    <span class="badge rounded-pill bg-warning text-dark px-3">Pending</span>
                                @else
                                    <span class="badge rounded-pill bg-success px-3">Approved</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Approve Button --}}
                                    @if($review->status == 0)
                                        <form action="{{ route('admin.testimonials.approve', $review->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-3 shadow-sm">
                                                <i class="bi bi-check2"></i> Approve
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-light border text-muted px-3" disabled title="Already Approved">
                                            <i class="bi bi-patch-check text-success"></i> Done
                                        </button>
                                    @endif

                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.testimonials.delete', $review->id) }}" method="POST" 
                                          onsubmit="return confirm('Do you want to delete this testimonial?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-chat-left-text d-block mb-2 fs-2 opacity-25"></i>
                                No comment yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection