@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-people-fill text-primary"></i>
                RSVP Management & Guest Wishes
            </h1>
            <p class="text-muted">Track guest responses for: <strong>{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</strong></p>
        </div>
        <div class="col-auto">
            <a href="{{ route('invitations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Total RSVPs</p>
                            <h2 class="mb-0 fw-bold">{{ $invitation->rsvps->count() }}</h2>
                        </div>
                        <i class="bi bi-chat-left-dots text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #20c997 0%, #63e6be 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Attending</p>
                            <h2 class="mb-0 fw-bold">{{ $attendanceYes }}</h2>
                        </div>
                        <i class="bi bi-check-circle-fill text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #f5576c 0%, #ff85a1 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Not Attending</p>
                            <h2 class="mb-0 fw-bold">{{ $attendanceNo }}</h2>
                        </div>
                        <i class="bi bi-x-circle-fill text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 small">Total Guests</p>
                            <h2 class="mb-0 fw-bold">{{ $totalGuests }}</h2>
                        </div>
                        <i class="bi bi-people text-white-50" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- RSVPs List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-check"></i> Guest Responses
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($invitation->rsvps->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Response</th>
                                    <th>Guests</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invitation->rsvps as $rsvp)
                                <tr>
                                    <td><strong>{{ $rsvp->guest_name }}</strong></td>
                                    <td>
                                        @if($rsvp->attendance === 'yes')
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Attending</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Declined</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $rsvp->number_of_guests ?? 1 }}</span>
                                    </td>
                                    <td>
                                        @if($rsvp->phone)
                                            <small>{{ $rsvp->phone }}</small>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($rsvp->message)
                                            <small class="text-muted d-block" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $rsvp->message }}">
                                                {{ $rsvp->message }}
                                            </small>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $rsvp->created_at->format('M d, Y') }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.5;"></i>
                        <p class="mt-2">No RSVPs yet. Share your invitation link with guests!</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Attendance Chart -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pie-chart"></i> Attendance Summary
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="100"></canvas>
                </div>
            </div>

            <!-- Share Invitation -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-share"></i> Share Invitation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Invitation Link</small>
                        <div class="input-group">
                            <input type="text" class="form-control rounded-start-2" id="invitationLink" readonly value="{{ url('/invitation/' . $invitation->slug) }}">
                            <button class="btn btn-primary rounded-end-2" onclick="copyLink()">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Check out our wedding invitation: ' . url('/invitation/' . $invitation->slug)) }}" target="_blank" class="btn btn-success">
                            <i class="bi bi-whatsapp"></i> Share on WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/invitation/' . $invitation->slug)) }}" target="_blank" class="btn btn-primary">
                            <i class="bi bi-facebook"></i> Share on Facebook
                        </a>
                    </div>
                </div>
            </div>

            <!-- Export Options -->
            <div class="card border-0 shadow-sm rounded-3 bg-light">
                <div class="card-body">
                    <h6 class="card-title mb-3">
                        <i class="bi bi-download"></i> Export Data
                    </h6>
                    <button class="btn btn-outline-secondary w-100" onclick="exportToCSV()">
                        <i class="bi bi-file-csv"></i> Download as CSV
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Guest Wishes -->
    @if($invitation->wishes->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-chat-hearts text-danger"></i> Guest Wishes ({{ $invitation->wishes->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($invitation->wishes as $wish)
                        <div class="col-md-6">
                            <div class="p-3 rounded-2" style="background: #f8f9fa; border-left: 4px solid #667eea;">
                                <strong class="d-block mb-1">{{ $wish->guest_name }}</strong>
                                <p class="mb-0 text-muted" style="font-size: 0.95rem;">{{ $wish->message }}</p>
                                <small class="text-muted d-block mt-2">{{ $wish->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Attendance Chart
const ctx = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Attending', 'Not Attending'],
        datasets: [{
            data: [{{ $attendanceYes }}, {{ $attendanceNo }}],
            backgroundColor: ['#20c997', '#f5576c'],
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
                labels: { boxWidth: 12, padding: 15, font: { size: 12 } }
            }
        }
    }
});

// Copy invitation link
function copyLink() {
    const link = document.getElementById('invitationLink');
    navigator.clipboard.writeText(link.value).then(() => {
        alert('Invitation link copied to clipboard!');
    });
}

// Export to CSV
function exportToCSV() {
    let csv = 'Guest Name,Response,Number of Guests,Phone,Message,Date\n';
    
    @foreach($invitation->rsvps as $rsvp)
        csv += `"{{ $rsvp->guest_name }}","{{ $rsvp->attendance }}",{{ $rsvp->number_of_guests ?? 1 }},"{{ $rsvp->phone ?? '' }}","{{ addslashes($rsvp->message ?? '') }}","{{ $rsvp->created_at->format('M d, Y') }}"\n`;
    @endforeach
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'rsvps-{{ $invitation->slug }}.csv';
    a.click();
}
</script>
@endsection
