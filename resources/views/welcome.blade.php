<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InviteElegance — Beautiful Digital Invitations</title>
    <meta name="description" content="Create stunning digital wedding invitations and share them instantly via WhatsApp or link. Elegant, fast, and unforgettable.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --gold-dim: #8a6f2e;
            --cream: #f5f0e8;
            --dark: #0d0b08;
            --dark-2: #141209;
            --dark-3: #1e1a12;
            --dark-4: #2a2318;
            --text-muted: #9a8f7a;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--dark);
            color: var(--cream);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem 2.5rem;
            background: linear-gradient(to bottom, rgba(13,11,8,.95) 0%, transparent 100%);
            backdrop-filter: blur(2px);
        }
        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem; font-weight: 600; letter-spacing: .05em;
            color: var(--gold-light);
            text-decoration: none;
        }
        .nav-logo span { color: var(--cream); }
        .nav-links { display: flex; align-items: center; gap: 1rem; }
        .nav-link {
            color: var(--text-muted); font-size: .875rem; text-decoration: none;
            padding: .45rem 1.1rem; border-radius: 4px;
            transition: color .25s;
        }
        .nav-link:hover { color: var(--cream); }
        .nav-btn {
            color: var(--dark); background: var(--gold);
            font-size: .875rem; font-weight: 500; text-decoration: none;
            padding: .5rem 1.4rem; border-radius: 4px;
            transition: background .25s, transform .2s;
        }
        .nav-btn:hover { background: var(--gold-light); transform: translateY(-1px); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center;
            padding: 8rem 1.5rem 5rem;
            position: relative; overflow: hidden;
        }

        /* Ambient orbs */
        .hero::before, .hero::after {
            content: ''; position: absolute; border-radius: 50%; filter: blur(90px); pointer-events: none;
        }
        .hero::before {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(201,168,76,.18) 0%, transparent 70%);
            top: -100px; left: 50%; transform: translateX(-50%);
        }
        .hero::after {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(201,168,76,.1) 0%, transparent 70%);
            bottom: 0; right: 5%;
        }

        .hero-tag {
            display: inline-flex; align-items: center; gap: .5rem;
            font-size: .75rem; letter-spacing: .18em; text-transform: uppercase;
            color: var(--gold); border: 1px solid rgba(201,168,76,.3);
            padding: .35rem 1rem; border-radius: 999px;
            margin-bottom: 2rem;
            animation: fadeUp .8s ease both;
        }
        .hero-tag::before { content: '✦'; font-size: .6rem; }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3rem, 8vw, 6.5rem);
            font-weight: 300; line-height: 1.08; letter-spacing: -.01em;
            margin-bottom: 1.75rem;
            animation: fadeUp .9s .1s ease both;
        }
        .hero-title em {
            font-style: italic; color: var(--gold-light);
            display: block;
        }

        .hero-sub {
            max-width: 520px; margin: 0 auto 2.75rem;
            font-size: 1.05rem; line-height: 1.7; color: var(--text-muted);
            animation: fadeUp .9s .2s ease both;
        }

        .hero-cta {
            display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;
            animation: fadeUp .9s .3s ease both;
        }
        .btn-primary {
            background: var(--gold); color: var(--dark);
            font-family: 'Outfit', sans-serif; font-weight: 600; font-size: .95rem;
            padding: .85rem 2.2rem; border-radius: 5px; text-decoration: none;
            transition: background .25s, transform .2s, box-shadow .25s;
            box-shadow: 0 0 0 0 rgba(201,168,76,0);
        }
        .btn-primary:hover {
            background: var(--gold-light); transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(201,168,76,.35);
        }
        .btn-outline {
            background: transparent; color: var(--cream);
            font-family: 'Outfit', sans-serif; font-weight: 400; font-size: .95rem;
            padding: .85rem 2.2rem; border-radius: 5px; text-decoration: none;
            border: 1px solid rgba(245,240,232,.25);
            transition: border-color .25s, color .25s, transform .2s;
        }
        .btn-outline:hover { border-color: var(--gold); color: var(--gold); transform: translateY(-2px); }

        /* Scroll indicator */
        .scroll-hint {
            position: absolute; bottom: 2.5rem; left: 50%; transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: .5rem;
            color: var(--text-muted); font-size: .7rem; letter-spacing: .12em; text-transform: uppercase;
            animation: fadeUp 1s .6s ease both;
        }
        .scroll-line {
            width: 1px; height: 48px; background: linear-gradient(to bottom, var(--gold-dim), transparent);
            animation: scrollPulse 2s infinite;
        }

        /* ── DIVIDER ── */
        .section-divider {
            width: 100%; height: 1px;
            background: linear-gradient(to right, transparent, rgba(201,168,76,.3), transparent);
            margin: 0;
        }

        /* ── FEATURES ── */
        .features {
            padding: 6rem 2rem;
            background: var(--dark-2);
            position: relative;
        }
        .section-label {
            text-align: center;
            font-size: .72rem; letter-spacing: .2em; text-transform: uppercase;
            color: var(--gold); margin-bottom: .75rem;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 300; text-align: center;
            margin-bottom: 1rem; line-height: 1.2;
        }
        .section-sub {
            text-align: center; color: var(--text-muted);
            font-size: 1rem; max-width: 480px;
            margin: 0 auto 4rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem; max-width: 1100px; margin: 0 auto;
        }
        .feature-card {
            background: var(--dark-3);
            border: 1px solid rgba(201,168,76,.12);
            border-radius: 10px; padding: 2rem 1.75rem;
            transition: border-color .3s, transform .3s, box-shadow .3s;
        }
        .feature-card:hover {
            border-color: rgba(201,168,76,.4);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,.4);
        }
        .feature-icon {
            font-size: 2rem; margin-bottom: 1.25rem;
            display: flex; align-items: center; justify-content: center;
            width: 56px; height: 56px; border-radius: 12px;
            background: rgba(201,168,76,.1); border: 1px solid rgba(201,168,76,.2);
        }
        .feature-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem; font-weight: 600; margin-bottom: .6rem;
        }
        .feature-card p { color: var(--text-muted); font-size: .9rem; line-height: 1.65; }

        /* ── HOW IT WORKS ── */
        .how {
            padding: 6rem 2rem;
            background: var(--dark);
        }
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0; max-width: 900px; margin: 0 auto;
            position: relative;
        }
        .steps::before {
            content: '';
            position: absolute; top: 28px; left: 12%; right: 12%; height: 1px;
            background: linear-gradient(to right, transparent, rgba(201,168,76,.3), transparent);
        }
        .step { text-align: center; padding: 1rem; }
        .step-num {
            width: 56px; height: 56px; border-radius: 50%;
            background: var(--dark-3); border: 1px solid var(--gold-dim);
            color: var(--gold); font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            position: relative; z-index: 1;
        }
        .step h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem; margin-bottom: .5rem;
        }
        .step p { color: var(--text-muted); font-size: .875rem; line-height: 1.6; }

        /* ── CTA BANNER ── */
        .cta-banner {
            margin: 0 2rem 6rem;
            max-width: 1100px; margin-left: auto; margin-right: auto;
            padding: 5rem 2rem;
            background: linear-gradient(135deg, var(--dark-3) 0%, var(--dark-4) 100%);
            border: 1px solid rgba(201,168,76,.2);
            border-radius: 16px; text-align: center;
            position: relative; overflow: hidden;
        }
        .cta-banner::before {
            content: ''; position: absolute;
            width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,.1) 0%, transparent 70%);
            top: 50%; left: 50%; transform: translate(-50%,-50%);
            pointer-events: none;
        }
        .cta-banner h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-weight: 300; margin-bottom: 1rem;
        }
        .cta-banner p { color: var(--text-muted); margin-bottom: 2.25rem; font-size: 1rem; }

        /* ── FOOTER ── */
        footer {
            border-top: 1px solid rgba(201,168,76,.1);
            padding: 2rem; text-align: center;
            color: var(--text-muted); font-size: .8rem;
        }
        footer span { color: var(--gold-dim); }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes scrollPulse {
            0%, 100% { opacity: .3; }
            50%       { opacity: 1; }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            nav { padding: 1rem 1.25rem; }
            .nav-link { display: none; }
            .steps::before { display: none; }
            .cta-banner { margin: 0 1rem 4rem; padding: 3rem 1.5rem; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a class="nav-logo" href="/">Invite<span>Elegance</span></a>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                    <a href="{{ url('/dashboard') }}" class="nav-btn">My Invitations</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-btn">Get Started</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-tag">Digital Wedding Invitations</div>

        <h1 class="hero-title">
            Your Love Story,
            <em>Beautifully Shared</em>
        </h1>

        <p class="hero-sub">
            Create stunning, personalised digital invitations in minutes.
            Share instantly via WhatsApp, link, or QR code — no printing required.
        </p>

        <div class="hero-cta">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-primary">Create Your Invitation</a>
            @endif
            <a href="#features" class="btn-outline">See How It Works</a>
        </div>

        <div class="scroll-hint">
            <div class="scroll-line"></div>
            <span>Scroll</span>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- FEATURES -->
    <section class="features" id="features">
        <p class="section-label">Why Choose Us</p>
        <h2 class="section-title">Everything You Need</h2>
        <p class="section-sub">From design to delivery, we make sharing your special day effortless and elegant.</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">💌</div>
                <h3>Beautiful Designs</h3>
                <p>Crafted templates inspired by timeless romance. Every detail is designed to impress your guests.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Instant Sharing</h3>
                <p>Share via WhatsApp with a single tap or copy a link. Your guests receive it in seconds.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🖼️</div>
                <h3>Photo Gallery</h3>
                <p>Add a gallery of your favourite photos to give your invitation a personal and memorable touch.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Mobile Friendly</h3>
                <p>Every invitation looks perfect on any device — phone, tablet, or desktop — no app needed.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✏️</div>
                <h3>Easy to Edit</h3>
                <p>Update your event details anytime. Changes reflect instantly for all your guests.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure & Private</h3>
                <p>Your invitation lives behind a unique link. Only those you share it with can view it.</p>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- HOW IT WORKS -->
    <section class="how" id="how">
        <p class="section-label">Simple Process</p>
        <h2 class="section-title">Ready in 3 Easy Steps</h2>
        <p class="section-sub">No design skills needed. Just fill in the details and share.</p>

        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                <h4>Create Account</h4>
                <p>Sign up for free and access your personal invitation dashboard.</p>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <h4>Fill In Details</h4>
                <p>Add names, date, venue, cover photo and your wedding gallery.</p>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <h4>Share & Celebrate</h4>
                <p>Copy your link or tap "Share WhatsApp" — done in seconds.</p>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <div style="padding: 0 2rem 6rem;">
        <div class="cta-banner">
            <h2>Begin Your Forever<br>with an Unforgettable Invitation</h2>
            <p>Join hundreds of couples who shared their love story with InviteElegance.</p>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-primary">Create Free Invitation</a>
            @endif
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>&copy; {{ date('Y') }} <span>InviteElegance</span>. Made with ♥ for every love story.</p>
    </footer>

</body>
</html>
