<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->title }} - Digital Invitation</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Great+Vibes&family=Bodoni+Moda:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container-invitation {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        
        .invitation-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .invitation-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
        }
        
        .invitation-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-family: 'Great Vibes', cursive;
        }
        
        .invitation-header p {
            font-size: 0.95rem;
            opacity: 0.9;
        }
        
        .invitation-body {
            padding: 2rem;
            text-align: center;
        }
        
        .event-type {
            display: inline-block;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .event-date {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .event-venue {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }
        
        .event-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        
        .detail-item {
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .detail-label {
            color: #666;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            color: #333;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.9rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-outline {
            border: 2px solid #667eea;
            background: transparent;
            color: #667eea;
            font-weight: 600;
            padding: 0.9rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-outline:hover {
            background: #667eea;
            color: white;
            text-decoration: none;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(102, 126, 234, 0.3);
            border-radius: 50%;
            border-top-color: #667eea;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="container-invitation">
    <div class="invitation-card">
        <div class="invitation-header">
            <h1>{{ $invitation->title }}</h1>
            <p>You're cordially invited!</p>
        </div>
        
        <div class="invitation-body">
            <div class="event-type">{{ $invitation->event_type }}</div>
            
            <div class="event-date">
                <i class="bi bi-calendar-event"></i>
                {{ \Carbon\Carbon::parse($invitation->event_date)->format('F j, Y') }}
                @if($invitation->event_time)
                    at {{ \Carbon\Carbon::parse($invitation->event_time, 'H:i')->format('g:i A') }}
                @endif
            </div>
            
            <div class="event-venue">
                <i class="bi bi-geo-alt"></i>
                {{ $invitation->venue }}
            </div>
            
            <div class="event-details">
                <div class="detail-item">
                    <div class="detail-label">Event</div>
                    <div class="detail-value">{{ $invitation->groom_name }}@if($invitation->bride_name) & {{ $invitation->bride_name }}@endif</div>
                </div>
                
                @if($invitation->story)
                <div class="detail-item">
                    <div class="detail-label">Story</div>
                    <div class="detail-value">{{ $invitation->story }}</div>
                </div>
                @endif
            </div>
            
            <div class="action-buttons">
                <a href="#" class="btn-primary-gradient" onclick="window.location.href = '{{ route('invitations.show', $invitation->slug) }}'; return false;">
                    <i class="bi bi-eye"></i> View Full Invitation
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
