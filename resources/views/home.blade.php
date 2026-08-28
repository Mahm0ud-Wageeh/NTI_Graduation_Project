<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IronPulse Gym</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    <style>
        :root {
            --bg: #070a10;
            --bg-soft: #0f141f;
            --card: #151b27;
            --card-2: #111722;
            --border: rgba(255, 255, 255, 0.09);
            --text: #f7f7fb;
            --muted: #aab4c5;
            --orange: #ff6a13;
            --orange-2: #ff8a3d;
            --shadow: 0 24px 80px rgba(0, 0, 0, 0.45);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Instrument Sans', system-ui, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(255, 106, 19, 0.20), transparent 32rem),
                radial-gradient(circle at bottom right, rgba(255, 138, 61, 0.10), transparent 28rem),
                var(--bg);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;

            width: 100%;
            height: 86px;
            padding: 0 6%;

            display: flex;
            align-items: center;
            justify-content: space-between;

            background: rgba(6, 9, 15, 0.32);
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);

            box-shadow:
                0 18px 60px rgba(0, 0, 0, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: max-content;
        }

        .brand-mark {
            position: relative;
            width: 50px;
            height: 50px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.28), transparent 35%),
                linear-gradient(135deg, #ffb15f 0%, #ff6a13 50%, #d93b00 100%);

            box-shadow:
                0 0 0 8px rgba(255, 106, 19, 0.08),
                0 18px 38px rgba(255, 106, 19, 0.32);

            transform: rotate(-6deg);
        }

        .brand-mark::before {
            content: "";
            position: absolute;
            inset: 7px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        .brand-mark::after {
            content: "";
            position: absolute;
            right: -5px;
            bottom: 8px;

            width: 13px;
            height: 13px;

            border-radius: 50%;
            background: #ffd166;
            box-shadow: 0 0 22px rgba(255, 209, 102, 0.8);
        }

        .brand-mark span {
            position: relative;
            z-index: 2;

            color: #111827;
            font-weight: 900;
            font-size: 1rem;
            letter-spacing: -0.08em;

            transform: rotate(6deg);
        }

        .brand-copy {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-copy strong {
            color: #ffffff;
            font-size: 1.24rem;
            font-weight: 900;
            letter-spacing: -0.06em;
        }

        .brand-copy small {
            margin-top: 6px;
            color: var(--orange-2);
            font-size: 0.62rem;
            font-weight: 900;
            letter-spacing: 0.22em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .nav-links a {
            position: relative;

            min-width: 78px;
            height: 42px;
            padding: 0 18px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 999px;

            color: #b8c2d6;
            font-size: 0.93rem;
            font-weight: 800;

            transition: 0.25s ease;
        }

        .nav-links a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.075);
        }

        .nav-links a.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.095);
        }

        .nav-links a.active::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 6px;
            transform: translateX(-50%);

            width: 5px;
            height: 5px;

            border-radius: 50%;
            background: var(--orange);
            box-shadow: 0 0 14px rgba(255, 106, 19, 0.95);
        }

        .nav-links .nav-btn,
        .nav-links .nav-cta {
            min-width: 108px;
            color: #ffffff;

            background: linear-gradient(135deg, var(--orange), var(--orange-2));
            box-shadow:
                0 14px 34px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.20);
        }

        .nav-links .nav-btn:hover,
        .nav-links .nav-cta:hover {
            color: white;
            transform: translateY(-2px);

            background: linear-gradient(135deg, #ff7a22, #ffa15f);
            box-shadow:
                0 18px 44px rgba(255, 106, 19, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        /* ================= HERO ================= */

        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 150px 8% 90px;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(7, 10, 16, 0.96) 0%, rgba(7, 10, 16, 0.82) 42%, rgba(7, 10, 16, 0.35) 100%),
                url('https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=1800&q=85') center/cover;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            right: -120px;
            bottom: -120px;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: rgba(255, 106, 19, 0.18);
            filter: blur(40px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
        }

        .eyebrow {
            margin: 0 0 14px;
            color: var(--orange-2);
            text-transform: uppercase;
            font-weight: 800;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
        }

        .hero-content h1 {
            margin: 0;
            font-size: clamp(3rem, 7vw, 6.8rem);
            line-height: 0.92;
            letter-spacing: -0.08em;
            font-weight: 900;
        }

        .hero-text {
            max-width: 600px;
            margin: 26px 0 0;
            color: var(--muted);
            font-size: 1.12rem;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            margin-top: 34px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 24px;
            border-radius: 999px;
            font-weight: 800;
            transition: 0.25s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--orange), var(--orange-2));
            color: white;
            box-shadow: 0 18px 40px rgba(255, 106, 19, 0.28);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 56px rgba(255, 106, 19, 0.40);
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: white;
            background: rgba(255, 255, 255, 0.04);
        }

        .btn-outline:hover {
            border-color: var(--orange);
            color: var(--orange-2);
            transform: translateY(-3px);
        }

        .stats {
            display: flex;
            gap: 18px;
            margin-top: 46px;
            flex-wrap: wrap;
        }

        .stats div {
            min-width: 120px;
            padding: 18px 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border);
            backdrop-filter: blur(14px);
        }

        .stats strong {
            display: block;
            font-size: 1.7rem;
            color: white;
        }

        .stats span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* ================= SECTIONS ================= */

        .features-section {
            padding: 96px 8%;
            background:
                radial-gradient(circle at top right, rgba(255, 106, 19, 0.10), transparent 28rem),
                var(--bg);
        }

        .section-heading {
            max-width: 760px;
            margin: 0 auto 44px;
            text-align: center;
        }

        .section-heading h2,
        .cta-section h2 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.8rem);
            line-height: 1;
            letter-spacing: -0.06em;
        }

        .features-grid {
            max-width: 1180px;
            margin: 0 auto;

            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }

        .feature-card {
            overflow: hidden;
            border-radius: 30px;

            background: linear-gradient(180deg, rgba(21, 27, 39, 0.96), rgba(12, 17, 26, 0.98));
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: var(--shadow);

            transition: 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 106, 19, 0.55);
            box-shadow:
                0 28px 90px rgba(0, 0, 0, 0.50),
                0 0 40px rgba(255, 106, 19, 0.12);
        }

        .feature-card img {
            width: 100%;
            height: 245px;
            object-fit: cover;
            display: block;

            filter: saturate(1.08) contrast(1.05);
        }

        .feature-content {
            padding: 28px;
        }

        .card-icon {
            display: inline-flex;
            width: 46px;
            height: 46px;

            align-items: center;
            justify-content: center;

            border-radius: 16px;
            background: rgba(255, 106, 19, 0.14);

            margin-bottom: 18px;
            font-size: 1.4rem;
        }

        .feature-card h3 {
            margin: 0 0 10px;
            font-size: 1.25rem;
            color: #ffffff;
        }

        .feature-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .cta-section {
            margin: 0 8% 90px;
            padding: 48px;
            border-radius: 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            background:
                linear-gradient(135deg, rgba(255, 106, 19, 0.18), rgba(255, 255, 255, 0.04)),
                var(--bg-soft);
            border: 1px solid rgba(255, 106, 19, 0.25);
            box-shadow: var(--shadow);
        }

        .cta-section p:last-child {
            color: var(--muted);
            margin-bottom: 0;
        }

        .footer {
            padding: 28px 8%;
            border-top: 1px solid var(--border);
            color: var(--muted);
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 0.9rem;
            background: rgba(10, 14, 22, 0.8);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {
            .navbar {
                height: 78px;
                padding: 0 5%;
            }

            .brand-mark {
                width: 46px;
                height: 46px;
                border-radius: 15px;
            }

            .brand-copy strong {
                font-size: 1.08rem;
            }

            .brand-copy small {
                font-size: 0.56rem;
            }

            .nav-links {
                gap: 8px;
            }

            .nav-links a {
                min-width: 68px;
                height: 38px;
                padding: 0 14px;
                font-size: 0.86rem;
            }

            .nav-links .nav-btn,
            .nav-links .nav-cta {
                min-width: 96px;
                padding-inline: 18px;
            }

            .hero-section {
                padding: 140px 5% 80px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .feature-card img {
                height: 260px;
            }

            .cta-section {
                flex-direction: column;
                align-items: flex-start;
                margin-inline: 5%;
            }
        }

        @media (max-width: 640px) {
            .navbar {
                height: auto;
                min-height: 82px;
                padding: 14px 5%;
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }

            .logo {
                justify-content: center;
            }

            .brand-mark {
                width: 44px;
                height: 44px;
            }

            .brand-copy strong {
                font-size: 1.05rem;
            }

            .brand-copy small {
                font-size: 0.54rem;
                letter-spacing: 0.18em;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .nav-links a {
                min-width: auto;
                height: 38px;
                padding: 0 14px;
                font-size: 0.84rem;
            }

            .nav-links .nav-btn,
            .nav-links .nav-cta {
                min-width: auto;
                padding-inline: 18px;
            }

            .hero-section {
                min-height: auto;
                padding: 185px 5% 80px;
                background-position: center;
            }

            .hero-content h1 {
                font-size: 3.2rem;
                line-height: 0.98;
            }

            .hero-text {
                font-size: 1rem;
                line-height: 1.7;
            }

            .hero-actions {
                gap: 10px;
            }

            .btn {
                min-height: 46px;
                padding: 0 20px;
                font-size: 0.9rem;
            }

            .stats {
                width: 100%;
                gap: 12px;
            }

            .stats div {
                flex: 1;
                min-width: 90px;
                padding: 16px 14px;
            }

            .stats strong {
                font-size: 1.45rem;
            }

            .stats span {
                font-size: 0.82rem;
            }

            .features-section {
                padding: 70px 5%;
            }

            .section-heading h2,
            .cta-section h2 {
                font-size: 2.1rem;
                line-height: 1.05;
            }

            .feature-card {
                border-radius: 24px;
            }

            .feature-card img {
                height: 220px;
            }

            .feature-content {
                padding: 24px;
            }

            .cta-section {
                padding: 30px;
                border-radius: 26px;
                margin-bottom: 70px;
            }

            .footer {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 420px) {
            .navbar {
                padding: 12px 4%;
            }

            .nav-links {
                gap: 6px;
            }

            .nav-links a {
                height: 36px;
                padding: 0 11px;
                font-size: 0.78rem;
            }

            .hero-section {
                padding: 190px 4% 70px;
            }

            .hero-content h1 {
                font-size: 2.75rem;
            }

            .stats {
                flex-direction: column;
            }

            .stats div {
                width: 100%;
            }

            .features-section {
                padding-inline: 4%;
            }

            .cta-section {
                margin-inline: 4%;
                padding: 26px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">
            <span class="brand-mark">
                <span>IP</span>
            </span>

            <span class="brand-copy">
                <strong>IronPulse</strong>
                <small>GYM & FITNESS</small>
            </span>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>

            <a href="{{ route('plans.index') }}" class="{{ request()->routeIs('plans.index') ? 'active' : '' }}">
                Plans
            </a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-btn">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <main>

        <div style="max-width: 1180px; margin: 0 auto; padding: 0 6%;">
            @include('partials.flash')
        </div>

        <section class="hero-section">
            <div class="hero-content">
                <p class="eyebrow">Premium Fitness Club</p>

                <h1>
                    Build Strength.<br>
                    Burn Limits.
                </h1>

                <p class="hero-text">
                    Join IronPulse Gym and train with expert coaches, powerful equipment,
                    and flexible membership plans made for your lifestyle.
                </p>

                <div class="hero-actions">
                    <a href="{{ url('/plans') }}" class="btn btn-primary">View Plans</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline">Join Now</a>
                    @else
                        <a href="{{ url('/register') }}" class="btn btn-outline">Join Now</a>
                    @endif
                </div>

                <div class="stats">
                    <div>
                        <strong>30+</strong>
                        <span>Classes</span>
                    </div>

                    <div>
                        <strong>12</strong>
                        <span>Trainers</span>
                    </div>

                    <div>
                        <strong>24/7</strong>
                        <span>Access</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="features-section">
            <div class="section-heading">
                <p class="eyebrow">Why choose us</p>
                <h2>Everything you need to transform your body</h2>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <img
                        src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=80"
                        alt="Modern gym equipment"
                    >

                    <div class="feature-content">
                        <span class="card-icon">🏋️</span>
                        <h3>Modern Equipment</h3>
                        <p>
                            Train with high-quality machines and free weights for every fitness level.
                        </p>
                    </div>
                </div>

                <div class="feature-card">
                    <img
                        src="https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=80"
                        alt="Group fitness class"
                    >

                    <div class="feature-content">
                        <span class="card-icon">🔥</span>
                        <h3>Energy Classes</h3>
                        <p>
                            Yoga, spinning, CrossFit, HIIT and more group sessions every week.
                        </p>
                    </div>
                </div>

                <div class="feature-card">
                    <img
                        src="https://images.unsplash.com/photo-1571388208497-71bedc66e932?auto=format&fit=crop&w=900&q=80"
                        alt="Personal trainer"
                    >

                    <div class="feature-content">
                        <span class="card-icon">💪</span>
                        <h3>Pro Trainers</h3>
                        <p>
                            Certified coaches who guide your progress and keep you motivated.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div>
                <p class="eyebrow">Ready to start?</p>
                <h2>Your strongest version starts today.</h2>
                <p>Choose your plan and book your next workout in seconds.</p>
            </div>

            <a href="{{ url('/plans') }}" class="btn btn-primary">Explore Memberships</a>
        </section>
    </main>

    <footer class="footer">
        <span>⚡ IronPulse Gym Management System</span>
        <span>© {{ date('Y') }}</span>
    </footer>
</body>
</html>
