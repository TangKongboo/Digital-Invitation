@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-speedometer2 text-primary"></i>
                Dashboard Overview
            </h1>
            <p class="text-muted">Welcome back! Here's your wedding invitation summary.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('invitations.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Invitation
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Invitations -->
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Total Invitations</p>
                            <h2 class="mb-0 fw-bold">{{ $totalInvitations }}</h2>
                        </div>
                        <i class="bi bi-envelope-heart text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total RSVPs -->
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Total RSVPs</p>
                            <h2 class="mb-0 fw-bold">{{ $totalRSVP }}</h2>
                        </div>
                        <i class="bi bi-people-fill text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Wishes -->
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Guest Wishes</p>
                            <h2 class="mb-0 fw-bold">{{ $totalWishes }}</h2>
                        </div>
                        <i class="bi bi-heart-fill text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Views -->
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Page Views</p>
                            <h2 class="mb-0 fw-bold">{{ $totalViews }}</h2>
                        </div>
                        <i class="bi bi-eye-fill text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Invitations Section -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-collection"></i> Recent Invitations
                    </h5>
                    <a href="{{ route('invitations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($invitations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Couple Name</th>
                                    <th>Event Date</th>
                                    <th>RSVPs</th>
                                    <th>Views</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invitations as $invitation)
                                <tr>
                                    <td>
                                        <strong>{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($invitation->event_date)->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $invitation->rsvps_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $invitation->views_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('invitations.edit', $invitation->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/invitation/{{ $invitation->slug }}" target="_blank" class="btn btn-sm btn-outline-success" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                        <p class="mt-2">No invitations yet. Create your first wedding invitation!</p>
                        <a href="{{ route('invitations.create') }}" class="btn btn-primary btn-sm">Create Now</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('invitations.create') }}" class="btn btn-primary btn-lg rounded-2">
                            <i class="bi bi-plus-circle"></i> Create New Invitation
                        </a>
                        <a href="{{ route('analytics') }}" class="btn btn-outline-primary btn-lg rounded-2">
                            <i class="bi bi-bar-chart"></i> View Analytics
                        </a>
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-lg rounded-2">
                            <i class="bi bi-person"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pro Tip -->
            <div class="card border-0 shadow-sm rounded-3 bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-2">
                        <i class="bi bi-lightbulb text-warning"></i> Pro Tip
                    </h6>
                    <small class="text-muted">
                        Customize your invitation with gallery images, background music, and your wedding story to make it unique and memorable for your guests!
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
}
</style>
@endsection