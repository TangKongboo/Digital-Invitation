@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart text-primary"></i>
                Analytics & Performance
            </h1>
            <p class="text-muted">Track your wedding invitation metrics in real-time</p>
        </div>
        <div class="col-auto">
            <span class="badge bg-primary">
                <i class="bi bi-circle-fill me-1" style="animation: blink 1s infinite;"></i> Live
            </span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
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

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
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

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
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

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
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

    <!-- Charts Row 1 -->
    <div class="row g-3 mb-4">
        <!-- Monthly Invitations Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up text-primary"></i> Monthly Invitations
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="invitationsChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Attendance Chart -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pie-chart text-success"></i> RSVP Status
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="row g-3 mb-4">
        <!-- RSVPs Trend -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up-arrow text-danger"></i> Monthly RSVPs
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="rsvpsChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Views Trend -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-eye text-info"></i> Monthly Page Views
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="viewsChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Invitation & Recent RSVPs -->
    <div class="row g-3">
        <!-- Top Invitation -->
        @if($topInvitation)
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-trophy text-warning"></i> Top Performer
                    </h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-3">
                        {{ $topInvitation->groom_name }} & {{ $topInvitation->bride_name }}
                    </h6>
                    <div class="mb-3">
                        <small class="text-muted">Views</small>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" style="width: 75%"></div>
                        </div>
                        <small class="fw-bold">{{ $topInvitation->views_count ?? 0 }} views</small>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">RSVPs</small>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: 60%"></div>
                        </div>
                        <small class="fw-bold">{{ $topInvitation->rsvps_count ?? 0 }} RSVPs</small>
                    </div>
                    <div>
                        <small class="text-muted">Wishes</small>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" style="width: 50%"></div>
                        </div>
                        <small class="fw-bold">{{ $topInvitation->wishes_count ?? 0 }} wishes</small>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Recent RSVPs -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history text-primary"></i> Recent RSVPs
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Response</th>
                                    <th>Guests</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRSVPs as $rsvp)
                                <tr>
                                    <td><strong>{{ $rsvp->guest_name }}</strong></td>
                                    <td>
                                        @if($rsvp->attendance === 'yes')
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Attending</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Not Attending</span>
                                        @endif
                                    </td>
                                    <td>{{ $rsvp->number_of_guests ?? 1 }}</td>
                                    <td><small class="text-muted">{{ $rsvp->created_at->format('M d, Y') }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No RSVPs yet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx1 = document.getElementById('invitationsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Invitations Created',
            data: {!! json_encode($chartInvitations) !!},
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#667eea',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' }
            }
        }
    }
});

const ctx2 = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Attending', 'Not Attending'],
        datasets: [{
            data: [{{ $attendanceYes }}, {{ $attendanceNo }}],
            backgroundColor: ['#20c997', '#ff6b6b'],
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, padding: 15 }
            }
        }
    }
});

const ctx3 = document.getElementById('rsvpsChart').getContext('2d');
new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'RSVPs',
            data: {!! json_encode($chartRSVPs) !!},
            backgroundColor: 'rgba(245, 87, 108, 0.8)',
            borderColor: '#f5576c',
            borderWidth: 2,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }
        }
    }
});

const ctx4 = document.getElementById('viewsChart').getContext('2d');
new Chart(ctx4, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Page Views',
            data: {!! json_encode($chartViews) !!},
            borderColor: '#00f2fe',
            backgroundColor: 'rgba(0, 242, 254, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#00f2fe',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }
        }
    }
});
</script>

<style>
@keyframes blink {
    0%, 49%, 100% { opacity: 1; }
    50%, 99% { opacity: 0.5; }
}
</style>
@endsection
