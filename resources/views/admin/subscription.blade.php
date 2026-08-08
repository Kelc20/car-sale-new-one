@extends('layouts.admin')

@section('title', 'Subscription Manager - Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">Subscription Manager</h2>
</div>

<!-- Subscribers Card -->
<div class="card">
    <div class="card-body">
        <!-- Header with Title and Buttons -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-1">Subscribers</h5>
                <small class="text-muted"><span id="totalSubscribers">6</span> total subscribers - <span id="selectedCount">0</span> selected</small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#composeEmailModal">
                    <i class="bi bi-send"></i> Send to Selected
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#composeEmailModal">
                    <i class="bi bi-envelope"></i> Send to All
                </button>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search Subscribers..." id="subscriberSearch">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Subscribers Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subscribed Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                    <tr>
                        <td data-label="Select"><input type="checkbox" class="form-check-input subscriber-checkbox"></td>
                        <td data-label="Name">John Doe</td>
                        <td data-label="Email">john.doe@example.com</td>
                        <td data-label="Subscribed Date">9/15/2023</td>
                        <td data-label="Status"><span class="badge bg-success">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Card Footer with Pagination -->
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Showing 8 of 20 subscribers</span>
            <div>
                <button class="btn btn-outline-secondary btn-sm me-2">Previous</button>
                <button class="btn btn-outline-secondary btn-sm">Next</button>
            </div>
        </div>
    </div>
</div>

<!-- Compose Email Modal -->
<div class="modal fade" id="composeEmailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-envelope text-primary" style="font-size: 1.5rem;"></i>
                    <div>
                        <h5 class="modal-title mb-0">Compose Email</h5>
                        <small class="text-muted">Sending to all subscribers</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Subject</label>
                    <input type="text" class="form-control" placeholder="Enter email subject">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Message</label>
                    <textarea class="form-control" rows="5" placeholder="Enter message"></textarea>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Send Email</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assests/js/script.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const subscriberCheckboxes = document.querySelectorAll('.subscriber-checkbox');
        const selectedCountSpan = document.getElementById('selectedCount');

        // Select all functionality
        selectAllCheckbox.addEventListener('change', function() {
            subscriberCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });

        // Individual checkbox change
        subscriberCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSelectedCount();
                // Update select all checkbox state
                const allChecked = Array.from(subscriberCheckboxes).every(cb => cb.checked);
                const someChecked = Array.from(subscriberCheckboxes).some(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            });
        });

        function updateSelectedCount() {
            const checkedCount = document.querySelectorAll('.subscriber-checkbox:checked').length;
            selectedCountSpan.textContent = checkedCount;
        }

        // Search functionality
        const searchInput = document.getElementById('subscriberSearch');
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    });
</script>
@endpush