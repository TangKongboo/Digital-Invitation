<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Wedding Invitation - WedGo</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Great+Vibes&family=Bodoni+Moda:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .builder-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
            height: 100vh;
            overflow: hidden;
        }
        
        .builder-panel {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .preview-panel {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            background: white;
            display: flex;
            flex-direction: column;
        }
        
        /* Stepper */
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 0;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #999;
            position: relative;
            z-index: 1;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.8rem;
        }
        
        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .step.completed {
            background: #28a745;
            color: white;
        }
        
        .step:hover {
            transform: scale(1.05);
        }
        
        .step-label {
            font-size: 0.7rem;
            color: #666;
            margin-top: 0.35rem;
            white-space: nowrap;
            text-align: center;
        }
        
        /* Form Steps */
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block !important;
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #333;
        }
        
        .step-description {
            color: #999;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        /* Event Type Selection */
        .event-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }
        
        .event-card {
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            background: white;
        }
        
        .event-card:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            transform: translateY(-5px);
        }
        
        .event-card.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
        }
        
        .event-icon {
            font-size: 1.5rem;
            margin-bottom: 0.35rem;
        }
        
        .event-name {
            font-weight: 600;
            color: #333;
            font-size: 0.8rem;
        }
        
        /* Form Fields */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background-color: white;
        }
        
        .form-control::placeholder {
            color: #bbb;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        /* Template Selection */
        .template-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .template-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
            border: 3px solid #e9ecef;
            aspect-ratio: 9/16;
        }
        
        .template-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .template-card.selected {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
        }
        
        .template-preview {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: white;
            font-weight: 600;
            position: relative;
        }
        
        /* Template colors */
        .template-classic { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .template-floral { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .template-luxury { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
        .template-minimal { background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%); color: #333; }
        .template-dark { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); }
        .template-khmer { background: linear-gradient(135deg, #c41e3a 0%, #ffd700 100%); }
        
        .template-label {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.5);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        .template-minimal .template-label {
            background: rgba(0,0,0,0.2);
        }
        
        /* File Upload */
        .file-upload-area {
            border: 2px dashed #667eea;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: rgba(102, 126, 234, 0.05);
        }
        
        .file-upload-area:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: #764ba2;
        }
        
        .file-upload-area.dragging {
            background: rgba(102, 126, 234, 0.2);
            border-color: #764ba2;
        }
        
        .file-upload-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .file-upload-text {
            color: #666;
            font-size: 0.9rem;
        }
        
        .file-upload-hint {
            color: #999;
            font-size: 0.75rem;
            margin-top: 0.5rem;
        }
        
        .image-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }
        
        .image-preview {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 1;
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .remove-image {
            position: absolute;
            top: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s;
            margin: 4px;
        }
        
        .image-preview:hover .remove-image {
            opacity: 1;
        }
        
        /* Buttons */
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.9rem 2rem;
            border-radius: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-outline-gradient {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            font-weight: 600;
            padding: 0.9rem 2rem;
            border-radius: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .btn-outline-gradient:hover {
            background: #667eea;
            color: white;
        }
        
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: space-between;
        }
        
        /* Live Preview */
        .preview-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .preview-content {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
        }
        
        .preview-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .preview-cover {
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .preview-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
        }
        
        .preview-cover-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .preview-body {
            padding: 2rem;
            text-align: center;
        }
        
        .preview-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .preview-subtitle {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        
        .preview-event-type {
            display: inline-block;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .preview-date {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .preview-venue {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        
        .preview-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .preview-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        
        .preview-stat {
            text-align: center;
            font-size: 0.85rem;
        }
        
        .preview-stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .builder-container {
                grid-template-columns: 1fr;
                height: auto;
            }
            
            .template-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .builder-panel {
                padding: 1.5rem;
            }
        }
        
        /* Theme variations in preview */
        .preview-luxury {
            background: #1a1a1a;
            color: #fff;
        }
        
        .preview-luxury .preview-cover {
            background: #0a0a0a;
        }
        
        .preview-luxury .preview-button {
            background: #d4af37;
            color: #0a0a0a;
        }
        
        .preview-floral .preview-cover {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .preview-floral .preview-button {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .preview-minimal {
            background: #f9f9f9;
        }
        
        .preview-minimal .preview-body {
            color: #333;
        }
        
        .preview-minimal .preview-button {
            background: #333;
        }
        
        .preview-dark .preview-cover {
            background: #0a0a0a;
        }
        
        .preview-dark .preview-body {
            background: #1a1a1a;
            color: white;
        }
        
        .preview-dark .preview-button {
            background: #667eea;
        }
        
        .preview-khmer .preview-cover {
            background: linear-gradient(135deg, #c41e3a 0%, #ffd700 100%);
        }
        
        .preview-khmer .preview-button {
            background: linear-gradient(135deg, #c41e3a 0%, #ffd700 100%);
            color: white;
        }
    </style>
</head>
<body>

<div class="builder-container">
    <!-- Left Panel: Form -->
    <div class="builder-panel">
        <form id="invitationForm" method="POST" action="{{ route('invitations.store') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step active" data-step="1">1</div>
                    <div class="step-label">Event Type</div>
                </div>
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step" data-step="2">2</div>
                    <div class="step-label">Details</div>
                </div>
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step" data-step="3">3</div>
                    <div class="step-label">Template</div>
                </div>
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step" data-step="4">4</div>
                    <div class="step-label">Uploads</div>
                </div>
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step" data-step="5">5</div>
                    <div class="step-label">Review</div>
                </div>
                <div class="step-group" style="display: flex; flex-direction: column; align-items: center;">
                    <div class="step" data-step="6">6</div>
                    <div class="step-label">Publish</div>
                </div>
            </div>
            
            <!-- Step 1: Event Type -->
            <div class="form-step active" data-step="1">
                <h2 class="step-title">Select Event Type</h2>
                <p class="step-description">What kind of event are you celebrating?</p>
                
                <div class="event-options">
                    <div class="event-card" onclick="selectEvent(this, 'Wedding')">
                        <div class="event-icon">💒</div>
                        <div class="event-name">Wedding</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Engagement')">
                        <div class="event-icon">💍</div>
                        <div class="event-name">Engagement</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Birthday')">
                        <div class="event-icon">🎉</div>
                        <div class="event-name">Birthday</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Graduation')">
                        <div class="event-icon">🎓</div>
                        <div class="event-name">Graduation</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Anniversary')">
                        <div class="event-icon">💝</div>
                        <div class="event-name">Anniversary</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Corporate Event')">
                        <div class="event-icon">🏢</div>
                        <div class="event-name">Corporate</div>
                    </div>
                    <div class="event-card" onclick="selectEvent(this, 'Khmer Traditional')">
                        <div class="event-icon">🎭</div>
                        <div class="event-name">Khmer</div>
                    </div>
                </div>
                
                <input type="hidden" id="eventType" name="event_type" value="">
            </div>
            
            <!-- Step 2: Details -->
            <div class="form-step" data-step="2">
                <h2 class="step-title">Event Details</h2>
                <p class="step-description">Tell us about your special occasion</p>
                
                <!-- Wedding & Engagement Fields -->
                <div id="weddingFields" class="dynamic-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Groom Name</label>
                            <input type="text" class="form-control event-dependent-field" id="groomName" name="groom_name" placeholder="Enter groom's name" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Bride Name</label>
                            <input type="text" class="form-control event-dependent-field" id="brideName" name="bride_name" placeholder="Enter bride's name" oninput="updatePreview()">
                        </div>
                    </div>
                </div>
                
                <!-- Birthday Fields -->
                <div id="birthdayFields" class="dynamic-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Celebrant Name</label>
                            <input type="text" class="form-control event-dependent-field" id="celebrantName" name="celebrant_name" placeholder="Enter celebrant's name" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-cake2"></i> Age</label>
                            <input type="number" class="form-control event-dependent-field" id="age" name="age" placeholder="Enter age" oninput="updatePreview()">
                        </div>
                    </div>
                    <input type="hidden" name="groom_name" id="birthdayGroomName" value="">
                    <input type="hidden" name="bride_name" id="birthdayBrideName" value="">
                </div>
                
                <!-- Graduation Fields -->
                <div id="graduationFields" class="dynamic-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Graduate Name</label>
                            <input type="text" class="form-control event-dependent-field" id="graduateName" name="graduate_name" placeholder="Enter graduate's name" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-building"></i> School Name</label>
                            <input type="text" class="form-control event-dependent-field" id="schoolName" name="school_name" placeholder="Enter school name" oninput="updatePreview()">
                        </div>
                    </div>
                    <input type="hidden" name="groom_name" id="graduationGroomName" value="">
                    <input type="hidden" name="bride_name" id="graduationBrideName" value="">
                </div>
                
                <!-- Corporate Event Fields -->
                <div id="corporateFields" class="dynamic-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-building"></i> Company Name</label>
                            <input type="text" class="form-control event-dependent-field" id="companyName" name="company_name" placeholder="Enter company name" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Event Host</label>
                            <input type="text" class="form-control event-dependent-field" id="eventHost" name="event_host" placeholder="Enter event host name" oninput="updatePreview()">
                        </div>
                    </div>
                    <input type="hidden" name="groom_name" id="corporateGroomName" value="">
                    <input type="hidden" name="bride_name" id="corporateBrideName" value="">
                </div>
                
                <!-- Anniversary Fields -->
                <div id="anniversaryFields" class="dynamic-fields" style="display: none;">
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-hearts"></i> Couple Names</label>
                        <input type="text" class="form-control event-dependent-field" id="coupleNames" name="couple_names" placeholder="Enter couple names (e.g., John & Jane)" oninput="updatePreview()">
                    </div>
                    <input type="hidden" name="groom_name" id="anniversaryGroomName" value="">
                    <input type="hidden" name="bride_name" id="anniversaryBrideName" value="">
                </div>
                
                <!-- Khmer Traditional Fields -->
                <div id="khmerFields" class="dynamic-fields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Groom Name</label>
                            <input type="text" class="form-control event-dependent-field" id="khmerGroomName" name="groom_name" placeholder="Enter groom's name" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Bride Name</label>
                            <input type="text" class="form-control event-dependent-field" id="khmerBrideName" name="bride_name" placeholder="Enter bride's name" oninput="updatePreview()">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-card-heading"></i> Event Title</label>
                    <input type="text" class="form-control" id="eventTitle" name="title" placeholder="e.g., The Wedding of Sarah & James" oninput="updatePreview()">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-calendar"></i> Event Date</label>
                        <input type="date" class="form-control" id="eventDate" name="event_date" oninput="updatePreview()">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="bi bi-clock"></i> Event Time</label>
                        <input type="time" class="form-control" id="eventTime" name="event_time" oninput="updatePreview()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-geo-alt"></i> Venue</label>
                    <input type="text" class="form-control" id="venue" name="venue" placeholder="e.g., Grand Ballroom Hotel" oninput="updatePreview()">
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-map"></i> Google Map Link</label>
                    <input type="url" class="form-control" id="mapLink" name="google_map_link" placeholder="https://maps.google.com/...">
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-journal-heart"></i> Your Story</label>
                    <textarea class="form-control" id="story" name="story" rows="3" placeholder="Tell your love story..." oninput="updatePreview()"></textarea>
                </div>
            </div>
            
            <!-- Step 3: Template Selection -->
            <div class="form-step" data-step="3">
                <h2 class="step-title">Choose Template</h2>
                <p class="step-description">Select a beautiful design for your invitation</p>
                
                <div class="template-grid">
                    <div class="template-card" onclick="selectTemplate(this, 'classic', 'classic')">
                        <div class="template-preview template-classic">
                            <div class="template-label">Classic</div>
                        </div>
                    </div>
                    <div class="template-card" onclick="selectTemplate(this, 'floral', 'floral')">
                        <div class="template-preview template-floral">
                            <div class="template-label">Floral</div>
                        </div>
                    </div>
                    <div class="template-card" onclick="selectTemplate(this, 'luxury', 'luxury')">
                        <div class="template-preview template-luxury">
                            <div class="template-label">Luxury</div>
                        </div>
                    </div>
                    <div class="template-card" onclick="selectTemplate(this, 'minimal', 'minimal')">
                        <div class="template-preview template-minimal">
                            <div class="template-label">Minimal</div>
                        </div>
                    </div>
                    <div class="template-card" onclick="selectTemplate(this, 'dark', 'dark')">
                        <div class="template-preview template-dark">
                            <div class="template-label">Dark</div>
                        </div>
                    </div>
                    <div class="template-card" onclick="selectTemplate(this, 'khmer', 'khmer')">
                        <div class="template-preview template-khmer">
                            <div class="template-label">Khmer</div>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" id="template" name="template" value="">
            </div>
            
            <!-- Step 4: Uploads -->
            <div class="form-step" data-step="4">
                <h2 class="step-title">Upload Media</h2>
                <p class="step-description">Add cover image, gallery photos, and music</p>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-image"></i> Cover Image</label>
                    <div class="file-upload-area" id="coverUploadArea">
                        <div class="file-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="file-upload-text">Drag and drop your cover image here</div>
                        <div class="file-upload-hint">or click to select (JPG, PNG, GIF - Max 5MB)</div>
                        <input type="file" id="coverImage" name="cover_image" accept="image/*" style="display: none;" onchange="handleCoverImageChange()">
                    </div>
                    <div id="coverPreview"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-images"></i> Gallery Images</label>
                    <div class="file-upload-area" id="galleryUploadArea">
                        <div class="file-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="file-upload-text">Drag and drop gallery images</div>
                        <div class="file-upload-hint">or click to select multiple (JPG, PNG - Max 2MB each)</div>
                        <input type="file" id="galleryImages" name="gallery_images[]" accept="image/*" multiple style="display: none;" onchange="handleGalleryChange()">
                    </div>
                    <div class="image-preview-container" id="galleryPreview"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label"><i class="bi bi-music-note-beamed"></i> Background Music</label>
                    <div class="file-upload-area" id="musicUploadArea">
                        <div class="file-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div class="file-upload-text">Drag and drop your music file</div>
                        <div class="file-upload-hint">or click to select (MP3, WAV, OGG - Max 10MB)</div>
                        <input type="file" id="backgroundMusic" name="music" accept="audio/*" style="display: none;" onchange="handleMusicChange()">
                    </div>
                    <div id="musicPreview"></div>
                </div>
            </div>
            
            <!-- Step 5: Review -->
            <div class="form-step" data-step="5">
                <h2 class="step-title">Review Your Invitation</h2>
                <p class="step-description">Take a final look at your beautiful invitation</p>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Check the preview on the right to see exactly how your invitation will look
                </div>
                
                <div style="margin-top: 2rem;">
                    <h5 style="margin-bottom: 1rem;">Summary</h5>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 12px;">
                        <p><strong>Event Type:</strong> <span id="reviewEventType">-</span></p>
                        <p><strong>Couple:</strong> <span id="reviewCouple">-</span></p>
                        <p><strong>Date:</strong> <span id="reviewDate">-</span></p>
                        <p><strong>Venue:</strong> <span id="reviewVenue">-</span></p>
                        <p><strong>Template:</strong> <span id="reviewTemplate">-</span></p>
                    </div>
                </div>
            </div>
            
            <!-- Step 6: Publish -->
            <div class="form-step" data-step="6">
                <h2 class="step-title">Publish Your Invitation</h2>
                <p class="step-description">Your invitation is ready to share!</p>
                
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> All set! Click publish to create your invitation and get your unique link.
                </div>
                
                <div style="margin-top: 2rem; padding: 1.5rem; background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); border-radius: 12px; border-left: 4px solid #667eea;">
                    <h5 style="margin-bottom: 1rem;">What happens next?</h5>
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        <li>Your invitation will be created and stored securely</li>
                        <li>You'll receive a unique link to share with guests</li>
                        <li>Track RSVPs, views, and guest wishes in real-time</li>
                        <li>Customize anytime from your dashboard</li>
                    </ul>
                </div>
            </div>
            
            <!-- Navigation Buttons -->
            <div class="button-group">
                <button type="button" class="btn btn-outline-gradient" id="prevBtn" onclick="previousStep()" style="display: none;">
                    <i class="bi bi-chevron-left"></i> Back
                </button>
                <button type="button" class="btn btn-primary-gradient" id="nextBtn" onclick="nextStep()">
                    Next <i class="bi bi-chevron-right"></i>
                </button>
                <button type="submit" class="btn btn-primary-gradient" id="submitBtn" style="display: none;">
                    <i class="bi bi-check-lg"></i> Publish Invitation
                </button>
            </div>
        </form>
    </div>
    
    <!-- Right Panel: Live Preview -->
    <div class="preview-panel">
        <div class="preview-header">
            <i class="bi bi-eye"></i> Live Preview
        </div>
        <div class="preview-content">
            <div class="preview-card" id="previewCard">
                <div class="preview-cover" id="previewCover">
                    <div class="preview-cover-overlay">
                        <i class="bi bi-image" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
                <div class="preview-body" id="previewBody">
                    <span class="preview-event-type" id="previewEventType">Event Type</span>
                    <h3 class="preview-title" id="previewCoupleName">Couple Names</h3>
                    <p class="preview-subtitle" id="previewEventTitle">Event Title</p>
                    <div class="preview-date" id="previewDate">Date & Time</div>
                    <div class="preview-venue" id="previewVenue">Venue</div>
                    <button class="preview-button">Send RSVP</button>
                    <div class="preview-stats">
                        <div class="preview-stat">
                            <div class="preview-stat-value">0</div>
                            <small>RSVPs</small>
                        </div>
                        <div class="preview-stat">
                            <div class="preview-stat-value">0</div>
                            <small>Views</small>
                        </div>
                        <div class="preview-stat">
                            <div class="preview-stat-value">0</div>
                            <small>Wishes</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let currentStep = 1;
    const totalSteps = 6;
    let selectedEventType = '';
    let selectedTemplate = 'classic';
    
    // Event field mappings
    const eventFieldMappings = {
        'Wedding': {
            fields: 'weddingFields',
            displayNames: { groom_name: 'Groom Name', bride_name: 'Bride Name' }
        },
        'Engagement': {
            fields: 'weddingFields',
            displayNames: { groom_name: 'Groom Name', bride_name: 'Bride Name' }
        },
        'Birthday': {
            fields: 'birthdayFields',
            displayNames: { groom_name: 'Celebrant Name', bride_name: 'Age' }
        },
        'Graduation': {
            fields: 'graduationFields',
            displayNames: { groom_name: 'Graduate Name', bride_name: 'School Name' }
        },
        'Anniversary': {
            fields: 'anniversaryFields',
            displayNames: { groom_name: 'Couple Names', bride_name: '' }
        },
        'Corporate Event': {
            fields: 'corporateFields',
            displayNames: { groom_name: 'Company Name', bride_name: 'Event Host' }
        },
        'Khmer Traditional': {
            fields: 'khmerFields',
            displayNames: { groom_name: 'Groom Name', bride_name: 'Bride Name' }
        }
    };
    
    // Format date
    function formatDate(dateStr) {
        if (!dateStr) return '';
        const date = new Date(dateStr + 'T00:00:00');
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    }
    
    // Show/hide dynamic fields based on event type
    function showDynamicFields(eventType) {
        document.querySelectorAll('.dynamic-fields').forEach(field => {
            field.style.display = 'none';
        });
        
        if (eventFieldMappings[eventType]) {
            const fieldsDiv = document.getElementById(eventFieldMappings[eventType].fields);
            if (fieldsDiv) {
                fieldsDiv.style.display = 'block';
            }
        }
    }
    
    // Select event
    function selectEvent(element, eventType) {
        document.querySelectorAll('.event-card').forEach(card => card.classList.remove('selected'));
        element.classList.add('selected');
        selectedEventType = eventType;
        document.getElementById('eventType').value = eventType;
        showDynamicFields(eventType);
        updatePreview();
    }
    
    // Select template
    function selectTemplate(element, templateName, templateClass) {
        document.querySelectorAll('.template-card').forEach(card => card.classList.remove('selected'));
        element.classList.add('selected');
        selectedTemplate = templateName;
        document.getElementById('template').value = templateName;
        
        const previewCard = document.getElementById('previewCard');
        const previewBody = document.getElementById('previewBody');
        
        previewCard.className = 'preview-card preview-' + templateClass;
        updatePreview();
    }
    
    // Handle cover image
    function handleCoverImageChange() {
        const file = document.getElementById('coverImage').files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const preview = document.getElementById('coverPreview');
                preview.innerHTML = `
                    <div class="image-preview">
                        <img src="${e.target.result}" alt="Cover">
                        <button type="button" class="remove-image" onclick="removeCover()">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                `;
                
                const previewCover = document.getElementById('previewCover');
                previewCover.innerHTML = `<img src="${e.target.result}" alt="Cover">`;
                previewCover.style.backgroundImage = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
    
    function removeCover() {
        document.getElementById('coverImage').value = '';
        document.getElementById('coverPreview').innerHTML = '';
        const previewCover = document.getElementById('previewCover');
        previewCover.innerHTML = '<i class="bi bi-image" style="font-size: 3rem; opacity: 0.5;"></i>';
    }
    
    // Handle gallery
    function handleGalleryChange() {
        const files = document.getElementById('galleryImages').files;
        const preview = document.getElementById('galleryPreview');
        preview.innerHTML = '';
        
        for (let file of files) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = 'image-preview';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Gallery">
                    <button type="button" class="remove-image" onclick="this.parentElement.remove()">
                        <i class="bi bi-x"></i>
                    </button>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    }
    
    // Handle music
    function handleMusicChange() {
        const file = document.getElementById('backgroundMusic').files[0];
        if (file) {
            document.getElementById('musicPreview').innerHTML = `
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; display: flex; align-items: center; gap: 1rem;">
                    <i class="bi bi-music-note-beamed" style="font-size: 1.5rem; color: #667eea;"></i>
                    <div>
                        <div style="font-weight: 600; color: #333;">${file.name}</div>
                        <small style="color: #999;">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                    </div>
                    <button type="button" style="margin-left: auto; background: none; border: none; color: #999; cursor: pointer;" onclick="removeMusic()">
                        <i class="bi bi-x" style="font-size: 1.5rem;"></i>
                    </button>
                </div>
            `;
        }
    }
    
    function removeMusic() {
        document.getElementById('backgroundMusic').value = '';
        document.getElementById('musicPreview').innerHTML = '';
    }
    
    // Update preview
    function updatePreview() {
        let name1 = '';
        let name2 = '';
        
        if (selectedEventType === 'Wedding' || selectedEventType === 'Engagement') {
            name1 = document.getElementById('groomName')?.value || '';
            name2 = document.getElementById('brideName')?.value || '';
        } else if (selectedEventType === 'Birthday') {
            name1 = document.getElementById('celebrantName')?.value || '';
            name2 = document.getElementById('age')?.value || '';
        } else if (selectedEventType === 'Graduation') {
            name1 = document.getElementById('graduateName')?.value || '';
            name2 = document.getElementById('schoolName')?.value || '';
        } else if (selectedEventType === 'Anniversary') {
            name1 = document.getElementById('coupleNames')?.value || '';
        } else if (selectedEventType === 'Corporate Event') {
            name1 = document.getElementById('companyName')?.value || '';
            name2 = document.getElementById('eventHost')?.value || '';
        } else if (selectedEventType === 'Khmer Traditional') {
            name1 = document.getElementById('khmerGroomName')?.value || '';
            name2 = document.getElementById('khmerBrideName')?.value || '';
        }
        
        const title = document.getElementById('eventTitle').value;
        const date = document.getElementById('eventDate').value;
        const time = document.getElementById('eventTime').value;
        const venue = document.getElementById('venue').value;
        
        document.getElementById('previewEventType').textContent = selectedEventType || 'Event Type';
        
        let coupleName = '';
        if (selectedEventType === 'Anniversary') {
            coupleName = name1 || 'Couple Names';
        } else if (selectedEventType === 'Birthday') {
            coupleName = (name1 || 'Celebrant') + (name2 ? ` (${name2})` : '');
        } else if (selectedEventType === 'Graduation') {
            coupleName = name1 || 'Graduate';
        } else if (selectedEventType === 'Corporate Event') {
            coupleName = name1 || 'Company';
        } else {
            coupleName = (name1 && name2) ? `${name1} & ${name2}` : 'Couple Names';
        }
        
        document.getElementById('previewCoupleName').textContent = coupleName;
        document.getElementById('previewEventTitle').textContent = title || 'Event Title';
        
        let dateText = formatDate(date);
        if (time) {
            dateText += ' at ' + time;
        }
        document.getElementById('previewDate').textContent = dateText || 'Date & Time';
        document.getElementById('previewVenue').textContent = venue || 'Venue';
        
        // Update review
        document.getElementById('reviewEventType').textContent = selectedEventType || '-';
        document.getElementById('reviewCouple').textContent = coupleName || '-';
        document.getElementById('reviewDate').textContent = dateText || '-';
        document.getElementById('reviewVenue').textContent = venue || '-';
        document.getElementById('reviewTemplate').textContent = selectedTemplate.charAt(0).toUpperCase() + selectedTemplate.slice(1);
    }
    
    // Step navigation
    function showStep(step) {
        document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
        document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
        
        // Update step indicator
        document.querySelectorAll('.step').forEach((el, idx) => {
            const stepNum = idx + 1;
            el.classList.remove('active', 'completed');
            if (stepNum < step) el.classList.add('completed');
            if (stepNum === step) el.classList.add('active');
        });
        
        // Update buttons
        document.getElementById('prevBtn').style.display = step > 1 ? 'block' : 'none';
        document.getElementById('nextBtn').style.display = step < totalSteps ? 'block' : 'none';
        document.getElementById('submitBtn').style.display = step === totalSteps ? 'block' : 'none';
        
        // Scroll to top
        document.querySelector('.builder-panel').scrollTop = 0;
    }
    
    function nextStep() {
        if (currentStep === 1 && !selectedEventType) {
            alert('Please select an event type');
            return;
        }
        if (currentStep === 3 && !selectedTemplate) {
            alert('Please select a template');
            return;
        }
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        }
    }
    
    function previousStep() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    }
    
    // File upload drag and drop
    ['coverUploadArea', 'galleryUploadArea', 'musicUploadArea'].forEach(id => {
        const area = document.getElementById(id);
        area.addEventListener('click', () => {
            const inputId = id.replace('UploadArea', '');
            const inputMap = {
                'cover': 'coverImage',
                'gallery': 'galleryImages',
                'music': 'backgroundMusic'
            };
            document.getElementById(inputMap[inputId]).click();
        });
        
        area.addEventListener('dragover', (e) => {
            e.preventDefault();
            area.classList.add('dragging');
        });
        
        area.addEventListener('dragleave', () => {
            area.classList.remove('dragging');
        });
        
        area.addEventListener('drop', (e) => {
            e.preventDefault();
            area.classList.remove('dragging');
        });
    });
    
    // Form submission
    document.getElementById('invitationForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Publishing...';
        
        const formData = new FormData(document.getElementById('invitationForm'));
        
        try {
            const response = await fetch('{{ route("invitations.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            console.log('Response status:', response.status);
            console.log('Response data:', data);
            
            if (data.success && data.slug) {
                // Redirect to invitation page
                window.location.href = `/invitation/${data.slug}`;
            } else if (response.status === 422 && data.errors) {
                // Validation errors
                let errorMessages = [];
                for (const [field, messages] of Object.entries(data.errors)) {
                    errorMessages.push(`${field}: ${messages.join(', ')}`);
                }
                alert('Please fix the following errors:\n\n' + errorMessages.join('\n'));
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            } else {
                console.error('Server response:', data);
                alert(data.message || 'Error creating invitation. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Submission error:', error);
            alert('Network error. Please check your connection and try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
    
    // Initialize
    showStep(1);
</script>

</body>
</html>
