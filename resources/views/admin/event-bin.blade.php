@extends('layouts.admin')

@section('title', 'Event Bin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Event Bin</h2>
    <form action="{{ route('admin.events.emptyBin') }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete all events in bin?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">
        <i class="bi bi-trash"></i> Empty Bin
    </button>
</form>

</div>

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Search deleted events...">
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-outline-secondary">
                    <i class="bi bi-funnel"></i> All Events
                </button>
            </div>
        </div>

        {{-- Deleted Events Table --}}
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Deleted Date</th>
                        <th>Views</th>
                        <th>Actions</th>
                    </tr>
                </thead>
              <tbody>
    @foreach($events as $event)
    <tr>
        <td data-label="Title"><strong>{{ $event->title }}</strong></td>
        <td data-label="Deleted Date">{{ $event->deleted_at->format('d/m/Y') }}</td>
        <td data-label="Views">{{ $event->views ?? 0 }}</td>
        <td data-label="Actions">
            <a href="javascript:void(0)" 
            class="btn btn-sm btn-link text-primary"
            onclick="showEventDetails({{ $event->id }})">
                <i class="bi bi-eye"></i>
            </a>
            <a href="{{ route('admin.events.restore', $event->id) }}" class="btn btn-sm btn-link text-success" onclick="return confirm('Restore this event?')"><i class="bi bi-arrow-counterclockwise"></i></a>
            <form action="{{ route('admin.events.forceDelete', $event->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Permanently delete this event?')">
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

        {{-- Footer --}}
     <div class="d-flex justify-content-between align-items-center mt-4">
            <small class="text-muted">Showing {{ $events->count() }} of {{ $events->total() }} events  </small>
            <div>
              {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>

 <!-- VIEW DELETED EVENT DETAILS MODAL -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Deleted Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h3 id="evTitle"></h3>
                <p id="evDate"></p>
                <p id="evTime"></p>
                <p id="evLocation"></p>
                <p id="evMaxPeople"></p>

                <hr>
                
                <div id="evDescription"></div>

                <hr>
                <div class="row" id="evImages"></div>
            </div>

        </div>
    </div>
</div>

    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('admin/css/styles.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('admin/js/script.js') }}"></script>
<script>
function showEventDetails(id) {
    fetch(`{{ url('/admin/events/bin/json') }}/${id}`)
        .then(res => res.json())
        .then(data => {
            let ev = data.event;

            // Fill modal fields
            document.getElementById("evTitle").innerText = ev.title;
            document.getElementById("evDate").innerText = "Date: " + ev.event_date;
            document.getElementById("evTime").innerText = "Time: " + ev.start_time + " - " + ev.end_time;
            document.getElementById("evLocation").innerText = "Location: " + ev.location;
            document.getElementById("evMaxPeople").innerText = "Max People: " + ev.max_people;
            document.getElementById("evDescription").innerHTML = "description:"+ ev.description;

            let imgHTML = "";
            ev.images.forEach(img => {
                imgHTML += `
                    <div class="col-md-3 mb-3">
                        <img src="/storage/${img.path}" class="img-fluid rounded">
                    </div>
                `;
            });

            document.getElementById("evImages").innerHTML = imgHTML;

            // Open modal
            let modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
            modal.show();
        });
}
</script>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {

    let keyword = this.value;

    fetch(`{{ route('admin.events.bin.search') }}?search=` + keyword)
        .then(res => res.json())
        .then(data => {

            let tbody = document.querySelector("table tbody");
            tbody.innerHTML = "";

            data.events.forEach(event => {
                tbody.innerHTML += `
                    <tr>
                        <td><strong>${event.title}</strong></td>
                        <td>${new Date(event.deleted_at).toLocaleDateString()}</td>
                        <td>${event.views ?? 0}</td>
                        <td>
                            <a href="javascript:void(0)" class="btn btn-sm btn-link text-primary" onclick="showEventDetails(${event.id})">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/admin/events/restore/${event.id}" class="btn btn-sm btn-link text-success" onclick="return confirm('Restore this event?')">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                            <form action="/admin/events/force-delete/${event.id}" method="POST" style="display:inline-block;" onsubmit="return confirm('Permanently delete this event?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-link text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                `;
            });
        });
});
</script>

@endpush
