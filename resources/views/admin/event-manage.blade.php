@extends('layouts.admin')

@section('title', 'Event Manage - Admin Panel')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Event Manage</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEventModal">
        <i class="bi bi-plus"></i> Create Event
    </button>
</div>

<!-- Event List Table -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
    <form action="{{ route('admin.events.index') }}" method="GET" id="searchForm">
        <input type="text" name="search" id="searchInput" class="form-control" 
               placeholder="Search events..." value="{{ request('search') }}"
               autocomplete="off">
    </form>
</div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Views</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td><strong>{{ $event->title }}</strong></td>
                        <td>
                            @php
                                $today = \Carbon\Carbon::today();
                                $eventDate = \Carbon\Carbon::parse($event->event_date);
                            @endphp
                           @if($eventDate->isToday())
    <span class="badge badge-approved">Live</span>
@elseif($eventDate->isFuture())
    <span class="badge badge-pending">Upcoming</span>
@else
    <span class="badge badge-rejected">Past</span>
@endif

                        </td>
                        <td>{{ $event->event_date }}</td>
                        <td>{{ $event->views ?? 0 }}</td>
                        <td>
                            <button class="btn btn-sm btn-link text-primary" data-bs-toggle="modal" data-bs-target="#viewEventModal-{{ $event->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-link text-primary" data-bs-toggle="modal" data-bs-target="#editEventModal-{{ $event->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-link text-danger"><i class="bi bi-trash"></i></button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <small class="text-muted">Showing {{ $events->count() }} of {{ $events->total() }} events  </small>
            <div>
              {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create Event -->
<div class="modal fade" id="createEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Event Date</label>
                            <input type="date" name="event_date" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max People</label>
                            <input type="number" name="max_people" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="createDescription" class="form-control" rows="5"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Event Images</label>
                            <input type="file" name="images[]" class="form-control" multiple>
                            <small class="text-muted">You can upload multiple images</small>
                            <div id="createPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: View & Edit Event (loop for each event) -->
@foreach($events as $event)
<div class="modal fade" id="viewEventModal-{{ $event->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $event->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Date:</strong> {{ $event->event_date }}</p>
                <p><strong>Time:</strong> {{ $event->start_time }} - {{ $event->end_time }}</p>
                <p><strong>Location:</strong> {{ $event->location }}</p>
                <p><strong>Max People:</strong> {{ $event->max_people }}</p>
                <p><strong>Description:</strong></p>
                <p>{!! $event->description !!}</p>
                @if($event->images)
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($event->images as $img)
                            <img src="{{ asset('storage/'.$img->path) }}" alt="image" width="100">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editEventModal-{{ $event->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $event->location }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Event Date</label>
                            <input type="date" name="event_date" class="form-control" value="{{ $event->event_date }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="{{ $event->start_time }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="{{ $event->end_time }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max People</label>
                            <input type="number" name="max_people" class="form-control" value="{{ $event->max_people }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="editDescription-{{ $event->id }}" class="form-control" rows="5">{{ $event->description }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Add Images</label>
                            <input type="file" name="images[]" class="form-control" multiple>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @if($event->images)
                                    @foreach($event->images as $img)
                                        <img src="{{ asset('storage/'.$img->path) }}" alt="image" width="100">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Summernote for Create Modal
    $('#createEventModal').on('shown.bs.modal', function () {
        $('#createDescription').summernote({
            height: 200,
            placeholder: 'Enter event description here...'
        });
    });

    // Initialize Summernote for each Edit Modal
    @foreach($events as $event)
    $('#editEventModal-{{ $event->id }}').on('shown.bs.modal', function () {
        $('#editDescription-{{ $event->id }}').summernote({
            height: 200,
            placeholder: 'Update event description here...'
        });
    });
    @endforeach
});
</script>
<script>
    // Preview for Create Event images
    document.querySelector('input[name="images[]"]').addEventListener('change', function(e) {
        const preview = document.getElementById('createPreview');
        preview.innerHTML = ''; // clear previous images

        const files = e.target.files;
        if(files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.width = 100;
                    img.style.marginRight = '10px';
                    img.style.marginBottom = '10px';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        }
    });
</script>

<script>
let searchTimeout;
document.getElementById('searchInput').addEventListener('keyup', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 800); // Wait 800ms after user stops typing
});
</script>


@endpush
