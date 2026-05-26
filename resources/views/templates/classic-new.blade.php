<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Swiper Gallery -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes:wght@400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: #fffafc;
            color: #333;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), 
                        url('/uploads/{{ $invitation->cover_image ?? "data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22%3E%3C/svg%3E" }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to bottom, transparent, rgba(255,250,252,0.8));
            pointer-events: none;
        }

        .hero-content { position: relative; z-index: 2; }

        .couple-name {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(2.5rem, 8vw, 5rem);
            font-weight: 400;
            line-height: 1;
            margin: 1rem 0;
            letter-spacing: 2px;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        /* Sections */
        .section {
            padding: 6rem 2rem;
            position: relative;
        }

        .section-title {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            color: {{ $invitation->primary_color ?? '#667eea' }};
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: {{ $invitation->primary_color ?? '#667eea' }};
            margin: 1rem auto 0;
            border-radius: 2px;
        }

        /* Cards */
        .event-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        /* Countdown */
        .countdown-box {
            background: white;
            border-radius: 20px;
            padding: 3rem 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }

        .countdown-item {
            text-align: center;
            padding: 1rem;
        }

        .countdown-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: {{ $invitation->primary_color ?? '#667eea' }};
            line-height: 1;
        }

        .countdown-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Story Section */
        .story-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Gallery */
        .gallery-swiper {
            max-width: 800px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        .swiper-slide img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
        }

        /* RSVP Section */
        .rsvp-form {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-control, .form-select {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: {{ $invitation->primary_color ?? '#667eea' }};
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary-theme {
            background: {{ $invitation->primary_color ?? '#667eea' }};
            border: none;
            color: white;
            padding: 0.75rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            color: white;
            background: {{ $invitation->primary_color ?? '#667eea' }};
        }

        /* Wishes Section */
        .wish-card {
            background: white;
            border-left: 4px solid {{ $invitation->primary_color ?? '#667eea' }};
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: all 0.3s;
        }

        .wish-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .wish-guest {
            font-weight: 600;
            color: {{ $invitation->primary_color ?? '#667eea' }};
            margin-bottom: 0.5rem;
        }

        /* Music Toggle */
        .music-toggle {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: {{ $invitation->primary_color ?? '#667eea' }};
            color: white;
            border: none;
            cursor: pointer;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            transition: all 0.3s;
        }

        .music-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        /* Footer */
        footer {
            background: #f8f9fa;
            padding: 2rem;
            text-align: center;
            color: #666;
            font-size: 0.95rem;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .section { padding: 4rem 1.5rem; }
            .swiper-slide img { height: 300px; }
            .music-toggle { width: 50px; height: 50px; font-size: 1.2rem; }
        }

        .gradient-divider {
            height: 5px;
            background: linear-gradient(90deg, {{ $invitation->primary_color ?? '#667eea' }}, transparent);
            margin: 2rem 0;
        }
    </style>
</head>

<body>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content" data-aos="zoom-in">
        <p class="hero-subtitle">We joyfully invite you to celebrate our marriage</p>
        <h1 class="couple-name">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</h1>
        <p class="hero-subtitle" style="margin-top: 2rem; font-size: 1.1rem;">{{ \Carbon\Carbon::parse($invitation->event_date)->format('d F Y') }}</p>
        <a href="#event" class="btn btn-light btn-lg mt-4" style="border-radius: 30px; padding: 0.75rem 2.5rem;">View Details ↓</a>
    </div>
</section>

<div class="container-fluid">
    <div class="container">
        <!-- Couple Section -->
        <section class="section" id="couple">
            <h2 class="section-title" data-aos="fade-up">The Happy Couple</h2>
            <div class="row g-4 mt-4">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="event-card">
                        <h3 class="mb-3">{{ $invitation->groom_name }}</h3>
                        <p class="text-muted mb-0">Groom</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="event-card">
                        <h3 class="mb-3">{{ $invitation->bride_name }}</h3>
                        <p class="text-muted mb-0">Bride</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Countdown Section -->
        <section class="section bg-light">
            <h2 class="section-title" data-aos="fade-up">Countdown to Wedding</h2>
            <div class="countdown-box mt-5" data-aos="zoom-in">
                <div class="row text-center">
                    <div class="col-6 col-md-3 countdown-item">
                        <div class="countdown-value" id="days">0</div>
                        <div class="countdown-label">Days</div>
                    </div>
                    <div class="col-6 col-md-3 countdown-item">
                        <div class="countdown-value" id="hours">0</div>
                        <div class="countdown-label">Hours</div>
                    </div>
                    <div class="col-6 col-md-3 countdown-item">
                        <div class="countdown-value" id="minutes">0</div>
                        <div class="countdown-label">Minutes</div>
                    </div>
                    <div class="col-6 col-md-3 countdown-item">
                        <div class="countdown-value" id="seconds">0</div>
                        <div class="countdown-label">Seconds</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Story Section -->
        @if($invitation->story)
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">Our Love Story</h2>
            <p class="story-text mt-5" data-aos="fade-up">{{ $invitation->story }}</p>
        </section>
        @endif

        <!-- Gallery Section -->
        @if($invitation->galleries->count() > 0)
        <section class="section bg-light">
            <h2 class="section-title" data-aos="fade-up">Our Moments</h2>
            <div class="gallery-swiper mt-5" data-aos="fade-up">
                <div class="swiper">
                    <div class="swiper-wrapper">
                        @foreach($invitation->galleries as $gallery)
                        <div class="swiper-slide">
                            <img src="/uploads/{{ $gallery->image }}" alt="Gallery photo" loading="lazy">
                        </div>
                        @endforeach
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
        @endif

        <!-- Event Details Section -->
        <section class="section" id="event">
            <h2 class="section-title" data-aos="fade-up">Event Details</h2>
            <div class="row g-4 mt-5">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="event-card">
                        <h4 class="mb-3"><i class="bi bi-calendar-event" style="color: {{ $invitation->primary_color ?? '#667eea' }}; margin-right: 0.5rem;"></i>Date & Time</h4>
                        <p class="mb-0" style="font-size: 1.2rem; font-weight: 600;">
                            {{ \Carbon\Carbon::parse($invitation->event_date)->format('l, d F Y') }}
                        </p>
                        @if($invitation->event_time)
                        <p class="text-muted mt-2">At {{ date('H:i', strtotime($invitation->event_time)) }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="event-card">
                        <h4 class="mb-3"><i class="bi bi-geo-alt" style="color: {{ $invitation->primary_color ?? '#667eea' }}; margin-right: 0.5rem;"></i>Venue</h4>
                        <p class="mb-0" style="font-size: 1.1rem;">{{ $invitation->venue }}</p>
                        @if($invitation->google_map_link)
                        <a href="{{ $invitation->google_map_link }}" target="_blank" class="btn btn-primary-theme btn-sm mt-3">
                            <i class="bi bi-map"></i> View on Map
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- RSVP Section -->
        <section class="section bg-light">
            <h2 class="section-title" data-aos="fade-up">Confirm Your Attendance</h2>
            <div class="rsvp-form mt-5" data-aos="fade-up">
                <form action="{{ route('rsvp.store', $invitation->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="guestName" class="form-label">Your Name *</label>
                        <input type="text" class="form-control" id="guestName" name="guest_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="guestPhone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="guestPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="attendance" class="form-label">Will you attend? *</label>
                        <select class="form-select" id="attendance" name="attendance" required>
                            <option value="">Select an option</option>
                            <option value="yes">Yes, I will attend with joy</option>
                            <option value="no">Sorry, I cannot attend</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="numGuests" class="form-label">Number of Guests</label>
                        <input type="number" class="form-control" id="numGuests" name="number_of_guests" min="1" max="10" value="1">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Special Message</label>
                        <textarea class="form-control" id="message" name="message" rows="3" placeholder="Share your wishes..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-theme w-100 py-2">
                        <i class="bi bi-check-circle"></i> Confirm Attendance
                    </button>
                </form>
            </div>
        </section>

        <!-- Wishes Section -->
        @if($invitation->wishes->count() > 0)
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">Guest Wishes</h2>
            <div class="row g-3 mt-5">
                @foreach($invitation->wishes as $wish)
                <div class="col-md-6" data-aos="fade-up">
                    <div class="wish-card">
                        <div class="wish-guest">{{ $wish->guest_name }}</div>
                        <p class="mb-0 text-muted">{{ $wish->message }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Share Section -->
        <section class="section bg-light">
            <h2 class="section-title" data-aos="fade-up">Share This Moment</h2>
            <div class="text-center mt-5" data-aos="fade-up">
                <p class="mb-4 text-muted">Help us celebrate by sharing this invitation</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-primary-theme" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="bi bi-facebook" style="font-size: 1.3rem;"></i>
                    </a>
                    <a href="https://wa.me/?text=Check out our wedding invitation: {{ urlencode(request()->url()) }}" target="_blank" class="btn btn-primary-theme" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="bi bi-whatsapp" style="font-size: 1.3rem;"></i>
                    </a>
                    <button onclick="copyLink()" class="btn btn-primary-theme" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: none;">
                        <i class="bi bi-link-45deg" style="font-size: 1.3rem;"></i>
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Music Toggle -->
@if($invitation->music)
<button class="music-toggle" id="musicToggle" title="Toggle Music">
    <i class="bi bi-play-fill"></i>
</button>
<audio id="backgroundMusic" preload="auto" loop>
    <source src="/uploads/{{ $invitation->music }}" type="audio/mpeg">
</audio>
@endif

<!-- Footer -->
<footer>
    <p>&copy; {{ date('Y') }} {{ $invitation->groom_name }} & {{ $invitation->bride_name }}. All rights reserved.</p>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
// Initialize AOS
AOS.init({ duration: 1000, offset: 100 });

// Countdown Timer
function startCountdown() {
    const eventDate = new Date('{{ $invitation->event_date }}').getTime();
    
    setInterval(() => {
        const now = new Date().getTime();
        const distance = eventDate - now;
        
        if (distance > 0) {
            document.getElementById('days').textContent = Math.floor(distance / (1000 * 60 * 60 * 24));
            document.getElementById('hours').textContent = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            document.getElementById('minutes').textContent = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            document.getElementById('seconds').textContent = Math.floor((distance % (1000 * 60)) / 1000);
        }
    }, 1000);
}

startCountdown();

// Swiper Gallery
const swiper = new Swiper('.swiper', {
    slidesPerView: 1,
    spaceBetween: 30,
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    autoplay: { delay: 5000, disableOnInteraction: false }
});

// Music Toggle
@if($invitation->music)
const musicToggle = document.getElementById('musicToggle');
const backgroundMusic = document.getElementById('backgroundMusic');
let isPlaying = false;

musicToggle.addEventListener('click', () => {
    if (isPlaying) {
        backgroundMusic.pause();
        musicToggle.innerHTML = '<i class="bi bi-play-fill"></i>';
        isPlaying = false;
    } else {
        backgroundMusic.play();
        musicToggle.innerHTML = '<i class="bi bi-pause-fill"></i>';
        isPlaying = true;
    }
});
@endif

// Share Functions
function copyLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Invitation link copied to clipboard!');
    });
}
</script>

</body>

</html>
