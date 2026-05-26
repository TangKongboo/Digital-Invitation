@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 d-flex align-items-center gap-2">
                <i class="bi bi-heart-fill text-primary"></i>
                {{ isset($invitation) ? 'Edit' : 'Create' }} Wedding Invitation
            </h1>
            <p class="text-muted">{{ isset($invitation) ? 'Update your invitation details' : 'Design and customize your digital invitation' }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('invitations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ isset($invitation) ? route('invitations.update', $invitation->id) : route('invitations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($invitation))
                    @method('PUT')
                @endif

                <!-- Event Type Selection -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-heart text-primary"></i> Event Type
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            @php
                                $eventTypes = [
                                    'wedding' => ['icon' => '💒', 'label' => 'Wedding'],
                                    'engagement' => ['icon' => '💍', 'label' => 'Engagement'],
                                    'birthday' => ['icon' => '🎉', 'label' => 'Birthday'],
                                    'baby_shower' => ['icon' => '👶', 'label' => 'Baby Shower'],
                                    'graduation' => ['icon' => '🎓', 'label' => 'Graduation'],
                                    'anniversary' => ['icon' => '💝', 'label' => 'Anniversary'],
                                    'corporate' => ['icon' => '🏢', 'label' => 'Corporate'],
                                    'khmer' => ['icon' => '🎭', 'label' => 'Khmer Event'],
                                ];
                            @endphp
                            @foreach($eventTypes as $value => $event)
                            <div class="col-md-3 col-sm-6">
                                <label class="card p-3 text-center event-type-card" style="cursor: pointer; border: 2px solid #e9ecef; transition: all 0.3s; background: #f8f9ff;">
                                    <input type="radio" name="event_type" value="{{ $value }}" class="d-none event-type-radio" 
                                        {{ (old('event_type', $invitation->event_type ?? 'wedding') === $value) ? 'checked' : '' }}>
                                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">{{ $event['icon'] }}</div>
                                    <div style="font-weight: 600; color: #333; font-size: 0.9rem;">{{ $event['label'] }}</div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Template Selection -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-palette text-info"></i> Select Template
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach(['classic' => 'Classic', 'floral' => 'Floral Garden', 'luxury' => 'Luxury', 'minimal' => 'Minimal', 'khmer' => 'Khmer'] as $value => $label)
                            <div class="col-md-6">
                                <label class="card p-3 text-center cursor-pointer template-card" style="cursor: pointer; border: 2px solid #e9ecef; transition: all 0.3s;">
                                    <input type="radio" name="template" value="{{ $value }}" class="d-none template-radio" 
                                        {{ (old('template', $invitation->template ?? 'classic') === $value) ? 'checked' : '' }}>
                                    <i class="bi bi-kanban" style="font-size: 2rem; color: #667eea;"></i>
                                    <div class="mt-2 fw-500">{{ $label }}</div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person-heart text-danger"></i> Couple Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Wedding Title / Event Name</label>
                            <input type="text" id="title" name="title" class="form-control form-control-lg rounded-2 @error('title') is-invalid @enderror" 
                                placeholder="e.g., Sarah & Mike's Wedding" value="{{ old('title', $invitation->title ?? '') }}">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="groom_name" class="form-label">Groom Name</label>
                                    <input type="text" id="groom_name" name="groom_name" class="form-control form-control-lg rounded-2 @error('groom_name') is-invalid @enderror"
                                        placeholder="Groom's full name" value="{{ old('groom_name', $invitation->groom_name ?? '') }}">
                                    @error('groom_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bride_name" class="form-label">Bride Name</label>
                                    <input type="text" id="bride_name" name="bride_name" class="form-control form-control-lg rounded-2 @error('bride_name') is-invalid @enderror"
                                        placeholder="Bride's full name" value="{{ old('bride_name', $invitation->bride_name ?? '') }}">
                                    @error('bride_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Details -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-calendar-event text-success"></i> Event Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="event_date" class="form-label">Event Date</label>
                                    <input type="date" id="event_date" name="event_date" class="form-control form-control-lg rounded-2 @error('event_date') is-invalid @enderror"
                                        value="{{ old('event_date', $invitation->event_date ?? '') }}">
                                    @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="event_time" class="form-label">Event Time</label>
                                    <input type="time" id="event_time" name="event_time" class="form-control form-control-lg rounded-2"
                                        value="{{ old('event_time', $invitation->event_time ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="venue" class="form-label">Venue</label>
                            <input type="text" id="venue" name="venue" class="form-control form-control-lg rounded-2 @error('venue') is-invalid @enderror"
                                placeholder="Wedding venue address" value="{{ old('venue', $invitation->venue ?? '') }}">
                            @error('venue')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="google_map_link" class="form-label">Google Map Link (Optional)</label>
                            <input type="url" id="google_map_link" name="google_map_link" class="form-control form-control-lg rounded-2"
                                placeholder="https://maps.google.com/..." value="{{ old('google_map_link', $invitation->google_map_link ?? '') }}">
                        </div>
                    </div>
                </div>

                <!-- Story & Media -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-book-heart text-warning"></i> Story & Media
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="story" class="form-label">Your Love Story</label>
                            <textarea id="story" name="story" class="form-control rounded-2" rows="5" placeholder="Tell your love story...">{{ old('story', $invitation->story ?? '') }}</textarea>
                            <small class="text-muted">Share how you met and your journey together</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cover_image" class="form-label">Cover Image</label>
                                    <div class="position-relative">
                                        <input type="file" id="cover_image" name="cover_image" class="form-control form-control-lg rounded-2" accept="image/*">
                                        @if(isset($invitation) && $invitation->cover_image)
                                            <small class="text-muted d-block mt-2">Current image: {{ $invitation->cover_image }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="music" class="form-label">Background Music (MP3)</label>
                                    <input type="file" id="music" name="music" class="form-control form-control-lg rounded-2" accept="audio/mp3, audio/*">
                                    <small class="text-muted">Max 10MB, optional</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customization -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-brush text-secondary"></i> Customization
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="theme" class="form-label">Color Theme</label>
                                    <select id="theme" name="theme" class="form-select form-select-lg rounded-2">
                                        <option value="light" {{ (old('theme', $invitation->theme ?? 'light') === 'light') ? 'selected' : '' }}>Light</option>
                                        <option value="dark" {{ (old('theme', $invitation->theme ?? 'light') === 'dark') ? 'selected' : '' }}>Dark</option>
                                        <option value="romantic" {{ (old('theme', $invitation->theme ?? 'light') === 'romantic') ? 'selected' : '' }}>Romantic</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="primary_color" class="form-label">Primary Color</label>
                                    <input type="color" id="primary_color" name="primary_color" class="form-control form-control-lg rounded-2" style="height: 45px;"
                                        value="{{ old('primary_color', $invitation->primary_color ?? '#667eea') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-2 flex-grow-1">
                        <i class="bi bi-save"></i> {{ isset($invitation) ? 'Update Invitation' : 'Create Invitation' }}
                    </button>
                    <a href="{{ route('invitations.index') }}" class="btn btn-outline-secondary btn-lg rounded-2">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Sidebar Preview -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 20px;">
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-eye text-primary"></i> Preview
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 200px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                            @if(isset($invitation) && $invitation->cover_image)
                                <img src="/uploads/{{ $invitation->cover_image }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;" alt="Preview">
                            @else
                                <i class="bi bi-image text-white" style="font-size: 3rem; opacity: 0.5;"></i>
                            @endif
                        </div>
                        <h6 class="mb-1" id="previewTitle">Wedding Invitation</h6>
                        <p class="text-muted small mb-0" id="previewCouple"></p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 bg-light">
                    <div class="card-body">
                        <h6 class="mb-3">✨ Pro Tips</h6>
                        <ul class="list-unstyled small text-muted">
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Use high-quality cover images</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Add background music for atmosphere</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Tell your love story authentically</li>
                            <li><i class="bi bi-check-circle text-success"></i> Upload gallery photos later</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update preview title
document.getElementById('title').addEventListener('input', function() {
    document.getElementById('previewTitle').textContent = this.value || 'Wedding Invitation';
});

// Update preview couple name
document.getElementById('groom_name').addEventListener('input', updateCouplePreview);
document.getElementById('bride_name').addEventListener('input', updateCouplePreview);

function updateCouplePreview() {
    const groom = document.getElementById('groom_name').value || 'Groom';
    const bride = document.getElementById('bride_name').value || 'Bride';
    document.getElementById('previewCouple').textContent = `${groom} & ${bride}`;
}

// Template selection highlight
document.querySelectorAll('.template-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.template-card').forEach(card => {
            card.style.borderColor = '#e9ecef';
        });
        this.parentElement.style.borderColor = '#667eea';
    });
    
    // Set initial highlight
    if (radio.checked) {
        radio.parentElement.style.borderColor = '#667eea';
    }
});

// Event type selection highlight
document.querySelectorAll('.event-type-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.event-type-card').forEach(card => {
            card.style.borderColor = '#e9ecef';
            card.style.background = '#f8f9ff';
        });
        this.parentElement.style.borderColor = '#667eea';
        this.parentElement.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%)';
    });
    
    // Set initial highlight
    if (radio.checked) {
        radio.parentElement.style.borderColor = '#667eea';
        radio.parentElement.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%)';
    }
});

// Initial preview update
updateCouplePreview();
</script>

<style>
.template-card {
    transition: all 0.3s ease;
}

.template-card:hover {
    border-color: #667eea !important;
    background: rgba(102, 126, 234, 0.05);
}

.event-type-card {
    transition: all 0.3s ease;
}

.event-type-card:hover {
    border-color: #667eea !important;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%) !important;
}
</style>
@endsection
