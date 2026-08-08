<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Received Offers - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>

<body>
    
     @include('userdash.partials.sidebar')

        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>Received Offers</h2>
                    <p>Details of vehicles submitted by users through your ads</p>
                </div>
            </div>

            <div class="section-card mt-4">
                <h3 class="section-title">Submitted Vehicle Details</h3>
                
                @if(isset($submissions) && $submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Target Ad</th>
                                    <th>Submitted Vehicle</th>
                                    <th>Owner Details</th>
                                    <th>Price & Location</th>
                                    <th>Submitted Date</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $sub)
                                <tr>
                                    <td>
                                        <small class="text-muted">For Ad:</small><br>
                                        <strong>{{ $sub->vehicleAd->make ?? 'N/A' }} {{ $sub->vehicleAd->model ?? '' }}</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $sub->vehicle_make }} {{ $sub->vehicle_model }}</strong><br>
                                        <small class="badge bg-secondary">Registerd Year: {{ $sub->year }}</small>
                                    </td>
                                    <td>
                                        <i class="bi bi-person"></i> {{ $sub->owner_name }}<br>
                                        <i class="bi bi-telephone text-primary"></i> {{ $sub->phone }}
                                        @if($sub->email)
        <i class="bi bi-envelope text-danger"></i> 
        <small><a href="mailto:{{ $sub->email }}" class="text-decoration-none text-muted">{{ $sub->email }}</a></small>
    @else
        <i class="bi bi-envelope text-muted"></i> <small class="text-muted">No Email</small>
    @endif
                                    </td>
                                    <td>
                                        <span class="text-success fw-bold">Rs {{ number_format($sub->price) }}</span><br>
                                        <small><i class="bi bi-geo-alt"></i> {{ $sub->location }}</small>
                                    </td>
                                    <td>{{ $sub->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#offerDesc{{ $sub->id }}">
                                            View Description
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="offerDesc{{ $sub->id }}">
                                    <td colspan="6" class="bg-light">
                                        <div class="p-3">
                                            <strong>Message/Description:</strong><br>
                                            {{ $sub->description ?: 'No description provided.' }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        You haven't received any offers for your ads yet.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        document.getElementById('mobileToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>