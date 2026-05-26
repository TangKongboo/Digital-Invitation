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
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background: #0a0a0a;
            color: #fff;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('/uploads/{{ $invitation->cover_image ?? "data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22%3E%3C/svg%3E" }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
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
            height: 150px;
            background: linear-gradient(to bottom, transparent, rgba(10,10,10,0.95));
            pointer-events: none;
        }

        .hero-content { position: relative; z-index: 2; }

        .couple-name {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(3rem, 10vw, 6rem);
            font-weight: 700;
            line-height: 1;
            margin: 1.5rem 0;
            letter-spacing: 3px;
            color: #d4af37;
            text-transform: uppercase;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 2.5rem;
            opacity: 0.9;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Sections */
        .section {
            padding: 7rem 2rem;
            position: relative;
            background: #0a0a0a;
        }

        .section.light {
            background: #1a1a1a;
        }

        .section-title {
            font-family: 'Bodoni Moda', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            color: #d4af37;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title::before,
        .section-title::after {
            content: '◆';
            display: block;
            margin: 0.5rem 0;
            font-size: 0.8em;
        }

        /* Cards */
        .luxury-card {
            background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(212,175,55,0.05));
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 0;
            padding: 3rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .luxury-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
        }

        .luxury-card:hover {
            border-color: rgba(212,175,55,0.6);
            background: linear-gradient(135deg, rgba(212,175,55,0.15), rgba(212,175,55,0.08));
        }

        .luxury-card h3 {
            color: #d4af37;
            font-family: 'Bodoni Moda', serif;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }

        /* Countdown */
        .countdown-box {
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 0;
            padding: 3rem 2rem;
            background: linear-gradient(135deg, rgba(212,175,55,0.05), rgba(212,175,55,0.02));
        }

        .countdown-item {
            text-align: center;
            padding: 2rem 1rem;
            border-right: 1px solid rgba(212,175,55,0.2);
        }

        .countdown-item:last-child {
            border-right: none;
        }

        .countdown-value {
            font-family: 'Bodoni Moda', serif;
            font-size: 3rem;
            font-weight: 700;
            color: #d4af37;
            line-height: 1;
        }

        .countdown-label {
            font-size: 0.85rem;
            color: #999;
            margin-top: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* Story Section */
        .story-text {
            font-size: 1.15rem;
            line-height: 1.9;
            color: #ccc;
            max-width: 800px;
            margin: 0 auto;
            font-style: italic;
        }

        /* Gallery */
        .gallery-swiper {
            max-width: 900px;
            margin: 0 auto;
            border: 2px solid rgba(212,175,55,0.3);
        }

        .swiper-slide img {
            width: 100%;
            height: 550px;
            object-fit: cover;
            display: block;
            filter: grayscale(20%);
            transition: filter 0.3s;
        }

        .swiper-slide:hover img {
            filter: grayscale(0%);
        }

        /* RSVP Form */
        .rsvp-form {
            background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(212,175,55,0.05));
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 0;
            padding: 3rem;
            max-width: 650px;
            margin: 0 auto;
        }

        .form-control, .form-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(212,175,55,0.3);
            color: #fff;
            border-radius: 0;
            padding: 0.9rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.4);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: #d4af37;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
            color: #fff;
        }

        .btn-luxury {
            background: #d4af37;
            border: none;
            color: #0a0a0a;
            padding: 0.9rem 2.5rem;
            border-radius: 0;
            font-weight: 700;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
        }

        .btn-luxury:hover {
            background: #f0c563;
            color: #0a0a0a;
            transform: translateY(-2px);
        }

        /* Wishes */
        .wish-card {
            background: linear-gradient(135deg, rgba(212,175,55,0.05), transparent);
            border-left: 3px solid #d4af37;
            border-radius: 0;
            padding: 1.5rem;
            transition: all 0.3s;
        }

        .wish-card:hover {
            background: linear-gradient(135deg, rgba(212,175,55,0.1), transparent);
            transform: translateX(10px);
        }

        .wish-guest {
            font-weight: 600;
            color: #d4af37;
            font-family: 'Bodoni Moda', serif;
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        .wish-message {
            color: #ccc;
            line-height: 1.7;
        }

        /* Music Toggle */
        .music-toggle {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 70px;
            height: 70px;
            border: 2px solid #d4af37;
            background: rgba(0,0,0,0.8);
            color: #d4af37;
            cursor: pointer;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            transition: all 0.3s;
        }

        .music-toggle:hover {
            background: #d4af37;
            color: #0a0a0a;
            transform: scale(1.1);
        }

        /* Divider */
        .luxury-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 3rem 0;
        }

        /* Footer */
        footer {
            background: #000;
            border-top: 1px solid rgba(212,175,55,0.2);
            padding: 3rem 2rem;
            text-align: center;
            color: #999;
            font-size: 0.95rem;
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .section { padding: 4rem 1.5rem; }
            .swiper-slide img { height: 350px; }
            .couple-name { font-size: 2.5rem; }
            .countdown-item { border-right: none !important; border-bottom: 1px solid rgba(212,175,55,0.2); padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
            .countdown-item:last-child { border-bottom: none; }
        }
    </style>
</head>

<body>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content" data-aos="zoom-in">
        <p class="hero-subtitle">Together with their families</p>
        <h1 class="couple-name">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</h1>
        <div class="luxury-divider"></div>
        <p class="hero-subtitle" style="margin-bottom: 2rem; font-size: 1.2rem;">Request the honor of your presence at their wedding</p>
        <p style="font-size: 1.1rem; margin-bottom: 2.5rem;">{{ \Carbon\Carbon::parse($invitation->event_date)->format('d F Y') }}</p>
        <a href="#event" class="btn btn-luxury mt-4">View Details</a>
    </div>
</section>

<div class="container-fluid">
    <div class="container">
        <!-- Couple Section -->
        <section class="section light">
            <h2 class="section-title" data-aos="fade-up">The Bride & Groom</h2>
            <div class="row g-4 mt-5">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="luxury-card">
                        <h3>{{ $invitation->groom_name }}</h3>
                        <p style="color: #d4af37; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">Groom</p>
                        <p style="color: #ccc;">Ready to begin life's greatest adventure</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="luxury-card">
                        <h3>{{ $invitation->bride_name }}</h3>
                        <p style="color: #d4af37; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">Bride</p>
                        <p style="color: #ccc;">Eager to walk down the aisle</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Countdown -->
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">Countdown</h2>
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

        <!-- Story -->
        @if($invitation->story)
        <section class="section light">
            <h2 class="section-title" data-aos="fade-up">Our Story</h2>
            <p class="story-text mt-5" data-aos="fade-up">{{ $invitation->story }}</p>
        </section>
        @endif

        <!-- Gallery -->
        @if($invitation->galleries->count() > 0)
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">Precious Moments</h2>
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
                </div>
            </div>
        </section>
        @endif

        <!-- Event Details -->
        <section class="section light" id="event">
            <h2 class="section-title" data-aos="fade-up">Wedding Details</h2>
            <div class="row g-4 mt-5">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="luxury-card">
                        <h3><i class="bi bi-calendar" style="margin-right: 1rem;"></i>Date & Time</h3>
                        <p style="font-size: 1.3rem; color: #d4af37; font-weight: 600; margin-top: 1rem;">
                            {{ \Carbon\Carbon::parse($invitation->event_date)->format('l') }}<br>
                            <span style="font-size: 1.1rem;">{{ \Carbon\Carbon::parse($invitation->event_date)->format('d F Y') }}</span>
                        </p>
                        @if($invitation->event_time)
                        <p style="color: #ccc; margin-top: 1rem;">At {{ date('H:i', strtotime($invitation->event_time)) }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="luxury-card">
                        <h3><i class="bi bi-geo-alt" style="margin-right: 1rem;"></i>Venue</h3>
                        <p style="font-size: 1.2rem; color: #d4af37; margin-top: 1rem;">{{ $invitation->venue }}</p>
                        @if($invitation->google_map_link)
                        <a href="{{ $invitation->google_map_link }}" target="_blank" class="btn btn-luxury btn-sm mt-3">View on Map</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- RSVP -->
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">RSVP</h2>
            <div class="rsvp-form mt-5" data-aos="fade-up">
                <form action="{{ route('rsvp.store', $invitation->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="guestName" class="form-label" style="color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Your Name *</label>
                        <input type="text" class="form-control" id="guestName" name="guest_name" required>
                    </div>
                    <div class="mb-4">
                        <label for="guestPhone" class="form-label" style="color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Phone Number</label>
                        <input type="tel" class="form-control" id="guestPhone" name="phone">
                    </div>
                    <div class="mb-4">
                        <label for="attendance" class="form-label" style="color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Will You Attend? *</label>
                        <select class="form-select" id="attendance" name="attendance" required>
                            <option value="">Select Response</option>
                            <option value="yes">Accepts with pleasure</option>
                            <option value="no">Declines with regret</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="numGuests" class="form-label" style="color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Number of Guests</label>
                        <input type="number" class="form-control" id="numGuests" name="number_of_guests" min="1" max="10" value="1">
                    </div>
                    <div class="mb-4">
                        <label for="message" class="form-label" style="color: #d4af37; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-luxury w-100 py-2">Confirm Attendance</button>
                </form>
            </div>
        </section>

        <!-- Wishes -->
        @if($invitation->wishes->count() > 0)
        <section class="section light">
            <h2 class="section-title" data-aos="fade-up">Wishes & Blessings</h2>
            <div class="row g-3 mt-5">
                @foreach($invitation->wishes as $wish)
                <div class="col-md-6" data-aos="fade-up">
                    <div class="wish-card">
                        <div class="wish-guest">{{ $wish->guest_name }}</div>
                        <div class="wish-message">{{ $wish->message }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Share -->
        <section class="section">
            <h2 class="section-title" data-aos="fade-up">Share</h2>
            <div class="text-center mt-5" data-aos="fade-up">
                <p style="color: #999; margin-bottom: 2rem;">Help us celebrate this momentous occasion</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="btn btn-luxury rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-facebook" style="font-size: 1.5rem;"></i>
                    </a>
                    <a href="https://wa.me/?text=Check out our wedding: {{ urlencode(request()->url()) }}" target="_blank" class="btn btn-luxury rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-whatsapp" style="font-size: 1.5rem;"></i>
                    </a>
                    <button onclick="copyLink()" class="btn btn-luxury rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border: none;">
                        <i class="bi bi-link-45deg" style="font-size: 1.5rem;"></i>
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
    <p>&copy; {{ date('Y') }} {{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({ duration: 1000, offset: 100 });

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

const swiper = new Swiper('.swiper', {
    slidesPerView: 1,
    spaceBetween: 30,
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    autoplay: { delay: 5000, disableOnInteraction: false }
});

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

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert('Invitation link copied!');
    });
}
</script>

</body>

</html>
