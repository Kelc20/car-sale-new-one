@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<h2 class="page-title">Dashboard</h2>

{{-- Statistics Cards --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Total Users</div>
                <div class="stat-value">2,543</div>
                <div class="stat-change positive">+12% from last month</div>
            </div>
            <div class="stat-icon orange-icon">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Pending Posts</div>
                <div class="stat-value">28</div>
            </div>
            <div class="stat-icon purple-icon">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Boost Requests</div>
                <div class="stat-value">15</div>
                <div class="stat-change positive">+5% from last month</div>
            </div>
            <div class="stat-icon green-icon">
                <i class="bi bi-rocket-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Broker Applications</div>
                <div class="stat-value">7</div>
            </div>
            <div class="stat-icon blue-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Advice Requests</div>
                <div class="stat-value">12</div>
                <div class="stat-change warning">from last month</div>
            </div>
            <div class="stat-icon yellow-icon">
                <i class="bi bi-chat-left-dots-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-label">Reported Posts</div>
                <div class="stat-value">5</div>
            </div>
            <div class="stat-icon red-icon">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>
        </div>
    </div>
</div>

{{-- Recent Activities --}}
<div class="card activities-card">
    <div class="card-body">
        <h5 class="card-title mb-4">Recent Activities</h5>
        <div class="activity-list">
            <div class="activity-item">
                <div class="activity-content">
                    <i class="bi bi-circle-fill activity-dot"></i>
                    <span class="activity-text">New post approval request from @seller123</span>
                </div>
                <span class="activity-time">2 hours ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-content">
                    <i class="bi bi-circle-fill activity-dot"></i>
                    <span class="activity-text">User @buyer456 submitted an advice request</span>
                </div>
                <span class="activity-time">3 hours ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-content">
                    <i class="bi bi-circle-fill activity-dot"></i>
                    <span class="activity-text">New broker application from @john_broker</span>
                </div>
                <span class="activity-time">5 hours ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-content">
                    <i class="bi bi-circle-fill activity-dot"></i>
                    <span class="activity-text">Boost request for post #45678 from @seller789</span>
                </div>
                <span class="activity-time">1 day ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-content">
                    <i class="bi bi-circle-fill activity-dot"></i>
                    <span class="activity-text">User @troublemaker reported for spam</span>
                </div>
                <span class="activity-time">1 day ago</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('admin/css/styles.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/script.js') }}"></script>
@endpush
