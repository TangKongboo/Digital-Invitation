@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <h2 class="text-white mb-0">
                        <i class="bi bi-card-text"></i>
                        {{ $invitation->title }}
                    </h2>
                </div>
                
                <div class="card-body p-4">
                    <!-- Event Type Badge -->
                    <div class="mb-3">
                        <span class="badge bg-info" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            {{ $invitation->event_type }}
                        </span>
                    </div>
                    
                    <!-- Event Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Event Date</h5>
                            <p class="lead">
                                {{ \Carbon\Carbon::parse($invitation->event_date)->format('F j, Y') }}
                                @if($invitation->event_time)
                                    <br><small>{{ \Carbon\Carbon::parse($invitation->event_time, 'H:i')->format('g:i A') }}</small>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Template</h5>
                            <p class="lead">
                                <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    {{ ucfirst($invitation->template) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Venue -->
                    <div class="mb-4">
                        <h5 class="text-muted"><i class="bi bi-geo-alt"></i> Venue</h5>
                        <p class="lead">{{ $invitation->venue }}</p>
                        @if($invitation->google_map_link)
                            <a href="{{ $invitation->google_map_link }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-map"></i> View on Map
                            </a>
                        @endif
                    </div>
                    
                    <!-- Names -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Primary Name</h5>
                            <p class="lead">{{ $invitation->groom_name }}</p>
                        </div>
                        @if($invitation->bride_name)
                        <div class="col-md-6">
                            <h5 class="text-muted">Secondary Name</h5>
                            <p class="lead">{{ $invitation->bride_name }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Story -->
                    @if($invitation->story)
                    <div class="mb-4">
                        <h5 class="text-muted">Story</h5>
                        <p>{{ $invitation->story }}</p>
                    </div>
                    @endif
                    
                    <!-- Statistics -->
                    <div class="row mt-4 p-3" style="background-color: #f8f9fa; border-radius: 8px;">
                        <div class="col-md-3 text-center">
                            <h6 class="text-muted">RSVPs</h6>
                            <h3 style="color: #667eea;">{{ $invitation->rsvps_count ?? 0 }}</h3>
                        </div>
                        <div class="col-md-3 text-center">
                            <h6 class="text-muted">Views</h6>
                            <h3 style="color: #667eea;">{{ $invitation->views_count ?? 0 }}</h3>
                        </div>
                        <div class="col-md-3 text-center">
                            <h6 class="text-muted">Wishes</h6>
                            <h3 style="color: #667eea;">{{ $invitation->wishes_count ?? 0 }}</h3>
                        </div>
                        <div class="col-md-3 text-center">
                            <h6 class="text-muted">Galleries</h6>
                            <h3 style="color: #667eea;">{{ $invitation->galleries_count ?? 0 }}</h3>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-4">
                        <a href="{{ route('invitations.show', $invitation->slug) }}" target="_blank" class="btn btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <i class="bi bi-eye"></i> View Public Invitation
                        </a>
                        <a href="{{ route('invitations.edit', $invitation->id) }}" class="btn btn-lg btn-outline-secondary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('dashboard.rsvps', $invitation->id) }}" class="btn btn-lg btn-outline-info">
                            <i class="bi bi-list-check"></i> View RSVPs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
