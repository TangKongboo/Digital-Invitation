@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-envelope-heart text-primary"></i>
                My Invitations
            </h1>
            <p class="text-muted">Manage all your wedding invitations</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('invitations.create') }}" class="btn btn-primary btn-lg rounded-pill">
                <i class="bi bi-plus-circle"></i> Create New Invitation
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Invitations Grid -->
    @if($invitations->count() > 0)
    <div class="row g-4">
        @foreach($invitations as $invitation)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden invitation-card" style="transition: all 0.3s ease;">
                <!-- Cover Image -->
                <div class="position-relative" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); overflow: hidden;">
                    @if($invitation->cover_image)
                        <img src="/uploads/{{ $invitation->cover_image }}" class="w-100 h-100 object-fit-cover" alt="Cover">
                    @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white">
                            <i class="bi bi-image" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    @endif
                    <!-- Badge -->
                    <span class="position-absolute top-2 end-2 badge bg-white text-dark">
                        <i class="bi bi-{{ $invitation->template }}"></i> {{ ucfirst($invitation->template) }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <!-- Couple Name -->
                    <h5 class="card-title mb-1">
                        {{ $invitation->groom_name }} & {{ $invitation->bride_name }}
                    </h5>

                    <!-- Event Date -->
                    <p class="text-muted small mb-3">
                        <i class="bi bi-calendar-event"></i>
                        {{ \Carbon\Carbon::parse($invitation->event_date)->format('d M Y') }}
                    </p>

                    <!-- Stats -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 rounded-2" style="background: rgba(102, 126, 234, 0.1);">
                                <small class="text-muted d-block">RSVPs</small>
                                <strong class="text-primary">{{ $invitation->rsvps_count ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2" style="background: rgba(0, 242, 254, 0.1);">
                                <small class="text-muted d-block">Views</small>
                                <strong class="text-info">{{ $invitation->views_count ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2" style="background: rgba(245, 87, 108, 0.1);">
                                <small class="text-muted d-block">Wishes</small>
                                <strong class="text-danger">{{ $invitation->wishes_count ?? 0 }}</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2" style="background: rgba(32, 201, 151, 0.1);">
                                <small class="text-muted d-block">Gallery</small>
                                <strong class="text-success">{{ $invitation->galleries_count ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Slug -->
                    <div class="mb-3 p-2 rounded-2" style="background: #f8f9fa;">
                        <small class="text-muted d-block mb-1">Slug</small>
                        <small class="text-monospace">{{ $invitation->slug }}</small>
                        <button class="btn btn-sm btn-link p-0 ms-2" onclick="copyToClipboard('{{ $invitation->slug }}')">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card-footer bg-transparent border-top">
                    <div class="d-flex gap-2">
                        <a href="/invitation/{{ $invitation->slug }}" target="_blank" class="btn btn-sm btn-outline-success flex-grow-1" title="View Public Page">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('invitations.edit', $invitation->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1" title="Edit">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteInvitation({{ $invitation->id }})" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="card border-0 shadow-sm rounded-3 text-center py-5">
        <div class="card-body">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <h3 class="mt-4 mb-2">No Invitations Yet</h3>
            <p class="text-muted mb-4">Create your first wedding invitation to get started!</p>
            <a href="{{ route('invitations.create') }}" class="btn btn-primary btn-lg rounded-pill">
                <i class="bi bi-plus-circle"></i> Create First Invitation
            </a>
        </div>
    </div>
    @endif
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">
            <div class="modal-header border-0">
                <h5 class="modal-title">Delete Invitation?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Are you sure you want to delete this invitation? This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteInvitation(id) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/dashboard/invitations/${id}`;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

function copyToClipboard(text) {
    const invitationUrl = `${window.location.origin}/invitation/${text}`;
    navigator.clipboard.writeText(invitationUrl).then(() => {
        alert('Invitation link copied to clipboard!');
    });
}
</script>

<style>
.invitation-card {
    cursor: pointer;
}

.invitation-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important;
}

.object-fit-cover {
    object-fit: cover;
}

@media (max-width: 768px) {
    .invitation-card {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
