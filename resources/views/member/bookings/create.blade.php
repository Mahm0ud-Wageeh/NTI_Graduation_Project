<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Classes - IronPulse Gym</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg: #070a10;
            --bg-soft: #0f141f;
            --card: rgba(21, 27, 39, 0.86);
            --card-2: rgba(12, 17, 26, 0.94);
            --border: rgba(255, 255, 255, 0.10);
            --text: #f7f7fb;
            --muted: #aab4c5;
            --orange: #ff6a13;
            --orange-2: #ff8a3d;
            --green: #22c55e;
            --red: #ef4444;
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
            background: var(--bg);
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;

            width: 100%;
            min-height: 86px;
            padding: 0 6%;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;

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
            flex: 0 0 auto;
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
            white-space: nowrap;
        }

        .brand-copy small {
            margin-top: 6px;
            color: var(--orange-2);
            font-size: 0.62rem;
            font-weight: 900;
            letter-spacing: 0.22em;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-links a,
        .logout-btn {
            position: relative;

            min-width: 76px;
            height: 42px;
            padding: 0 16px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            border-radius: 999px;
            border: 0;
            background: transparent;

            color: #b8c2d6;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 800;
            cursor: pointer;

            transition: 0.25s ease;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .logout-btn:hover {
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

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            min-width: 104px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .logout-btn:hover {
            border-color: var(--orange);
            color: var(--orange-2);
        }

        /* ================= CLASSES PAGE ================= */

        .classes-page {
            position: relative;
            min-height: 100vh;
            padding: 145px 6% 90px;
            overflow: hidden;

            background:
                linear-gradient(180deg, rgba(7, 10, 16, 0.80), rgba(7, 10, 16, 0.98)),
                url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1800&q=85') center/cover fixed;
        }

        .classes-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 16% 12%, rgba(255, 106, 19, 0.24), transparent 28rem),
                radial-gradient(circle at 84% 82%, rgba(255, 138, 61, 0.12), transparent 25rem);
            pointer-events: none;
        }

        .classes-wrap {
            position: relative;
            z-index: 2;
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .classes-heading {
            margin-bottom: 34px;
        }

        .classes-eyebrow {
            margin: 0 0 12px;
            color: var(--orange-2);
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
        }

        .classes-heading h1 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(2.6rem, 5vw, 4.6rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.07em;
        }

        .classes-heading h1 span {
            color: var(--orange);
            text-shadow: 0 0 34px rgba(255, 106, 19, 0.25);
        }

        .classes-heading p {
            max-width: 620px;
            margin: 18px 0 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .empty-card {
            padding: 54px;
            text-align: center;
            border-radius: 32px;
            color: var(--muted);
            background:
                linear-gradient(180deg, var(--card), var(--card-2));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .classes-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 26px;
        }

        .class-card {
            position: relative;
            overflow: hidden;
            min-height: 475px;

            display: flex;
            flex-direction: column;

            border-radius: 32px;
            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.90), rgba(10, 14, 22, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: var(--shadow);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);

            transition: 0.3s ease;
        }

        .class-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 106, 19, 0.46);
            box-shadow:
                0 34px 100px rgba(0, 0, 0, 0.55),
                0 0 45px rgba(255, 106, 19, 0.14);
        }

        .class-image {
            position: relative;
            height: 190px;
            overflow: hidden;
        }

        .class-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: saturate(1.1) contrast(1.05);
            transition: 0.4s ease;
        }

        .class-card:hover .class-image img {
            transform: scale(1.07);
        }

        .class-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, transparent 40%, rgba(10, 14, 22, 0.95)),
                radial-gradient(circle at 20% 20%, rgba(255, 106, 19, 0.18), transparent 16rem);
        }

        .day-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 2;

            padding: 8px 12px;
            border-radius: 999px;

            color: #ffffff;
            background: rgba(6, 9, 15, 0.56);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);

            font-size: 0.78rem;
            font-weight: 900;
        }

        .class-content {
            padding: 26px;
            display: flex;
            flex: 1;
            flex-direction: column;
        }

        .class-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }

        .class-title {
            margin: 0;
            color: #ffffff;
            font-size: 1.3rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .class-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;

            display: grid;
            place-items: center;

            border-radius: 16px;
            color: #ffffff;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.20), transparent 40%),
                linear-gradient(135deg, var(--orange), var(--orange-2));

            box-shadow:
                0 0 0 7px rgba(255, 106, 19, 0.07),
                0 16px 34px rgba(255, 106, 19, 0.25);
        }

        .class-meta {
            display: grid;
            gap: 12px;
            margin: 4px 0 22px;
        }

        .class-meta p {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;

            color: #d7deea;
            font-size: 0.94rem;
            font-weight: 700;
        }

        .class-meta i {
            color: var(--orange);
            font-size: 1rem;
        }

        .spots-badge {
            width: fit-content;
            margin-bottom: 22px;
            padding: 9px 13px;

            display: inline-flex;
            align-items: center;
            gap: 8px;

            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 900;
        }

        .spots-badge.available {
            color: #86efac;
            background: rgba(34, 197, 94, 0.16);
            border: 1px solid rgba(34, 197, 94, 0.32);
        }

        .spots-badge.full {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.32);
        }

        .class-action {
            margin-top: auto;
        }

        .class-action form {
            margin: 0;
        }

        .class-btn {
            width: 100%;
            min-height: 50px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border: 0;
            border-radius: 999px;

            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));

            font-weight: 900;
            font-size: 0.96rem;
            cursor: pointer;

            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);

            transition: 0.25s ease;
        }

        .class-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow:
                0 24px 55px rgba(255, 106, 19, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .class-btn:disabled {
            cursor: not-allowed;
            box-shadow: none;
        }

        .class-btn.booked {
            color: #d7deea;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .class-btn.full {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.28);
        }

        .footer {
            position: relative;
            z-index: 2;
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

        @media (max-width: 1200px) {
            .navbar {
                padding: 0 4%;
            }

            .classes-page {
                padding-left: 4%;
                padding-right: 4%;
            }

            .nav-links {
                gap: 6px;
            }

            .nav-links a,
            .logout-btn {
                min-width: auto;
                padding: 0 12px;
                font-size: 0.84rem;
            }
        }

        @media (max-width: 992px) {
            .navbar {
                position: absolute;
                min-height: auto;
                height: auto;
                padding: 16px 5%;
                align-items: stretch;
                flex-direction: column;
                gap: 16px;
            }

            .logo {
                justify-content: center;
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
                width: 100%;
                justify-content: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .nav-links a,
            .logout-btn {
                height: 38px;
                padding: 0 13px;
                font-size: 0.82rem;
            }

            .classes-page {
                padding: 190px 20px 80px;
                background-attachment: scroll;
            }

            .classes-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .classes-grid {
                grid-template-columns: 1fr;
            }

            .classes-heading h1 {
                font-size: 2.95rem;
            }

            .classes-eyebrow {
                font-size: 0.7rem;
                letter-spacing: 0.14em;
            }

            .class-card {
                min-height: auto;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 14px 14px;
            }

            .logo {
                gap: 12px;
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
                gap: 7px;
            }

            .nav-links a,
            .logout-btn {
                height: 36px;
                padding: 0 10px;
                font-size: 0.76rem;
            }

            .classes-page {
                padding: 185px 14px 70px;
            }

            .classes-heading h1 {
                font-size: 2.65rem;
            }

            .classes-heading p {
                font-size: 0.98rem;
            }

            .class-content {
                padding: 22px;
            }

            .class-image {
                height: 175px;
            }

            .footer {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 430px) {
            .brand-copy small {
                letter-spacing: 0.12em;
            }

            .nav-links a,
            .logout-btn {
                padding: 0 9px;
                font-size: 0.72rem;
            }

            .classes-page {
                padding-top: 205px;
            }

            .classes-heading h1 {
                font-size: 2.35rem;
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
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a href="{{ route('bookings.create') }}" class="{{ request()->routeIs('bookings.create') ? 'active' : '' }}">
                Browse Classes
            </a>

            <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.index') ? 'active' : '' }}">
                My Bookings
            </a>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </nav>

    <main>
        <section class="classes-page">
            <div class="classes-wrap">

                @include('partials.flash')
                <div class="classes-heading">
                    <p class="classes-eyebrow">Train your way</p>
                    <h1>Available <span>Classes</span></h1>
                    <p>
                        Pick a class and book your spot before it fills up.
                        Choose your session, meet your trainer, and keep your momentum going.
                    </p>
                </div>

                @if($classes->isEmpty())
                    <div class="empty-card">
                        No classes available right now. Please check back later.
                    </div>
                @else
                    <div class="classes-grid">
                        @foreach($classes as $class)
                            @php
                                $spotsLeft = max(0, $class->capacity - $class->bookings_count);
                                $isFull = $spotsLeft === 0;
                                $alreadyBooked = in_array($class->id, $bookedClassIds);

                                $className = strtolower($class->name);

                                if (str_contains($className, 'yoga')) {
                                    $classImage = 'https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?auto=format&fit=crop&w=900&q=80';
                                    $classIcon = 'bi-flower1';
                                } elseif (str_contains($className, 'cardio') || str_contains($className, 'hiit')) {
                                    $classImage = 'https://i.pinimg.com/736x/df/f0/7f/dff07f2b60074160e6de185404424c47.jpg';
                                    $classIcon = 'bi-fire';
                                } elseif (str_contains($className, 'spinning') || str_contains($className, 'cycle')) {
                                    $classImage = 'https://images.unsplash.com/photo-1549060279-7e168fcee0c2?auto=format&fit=crop&w=900&q=80';
                                    $classIcon = 'bi-bicycle';
                                } else {
                                    $classImage = 'https://images.unsplash.com/photo-1534258936925-c58bed479fcb?auto=format&fit=crop&w=900&q=80';
                                    $classIcon = 'bi-lightning-charge-fill';
                                }
                            @endphp

                            <article class="class-card">
                                <div class="class-image">
                                    <img src="{{ $classImage }}" alt="{{ $class->name }}">
                                    <span class="day-badge">{{ $class->day }}</span>
                                </div>

                                <div class="class-content">
                                    <div class="class-top">
                                        <h2 class="class-title">{{ $class->name }}</h2>

                                        <div class="class-icon">
                                            <i class="bi {{ $classIcon }}"></i>
                                        </div>
                                    </div>

                                    <div class="class-meta">
                                        <p>
                                            <i class="bi bi-person-badge"></i>
                                            {{ $class->trainer->user->name }}
                                        </p>

                                        <p>
                                            <i class="bi bi-clock"></i>
                                            {{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }}
                                        </p>

                                        <p>
                                            <i class="bi bi-people"></i>
                                            {{ $class->bookings_count }} / {{ $class->capacity }} booked
                                        </p>
                                    </div>

                                    <div class="spots-badge {{ $isFull ? 'full' : 'available' }}">
                                        @if($isFull)
                                            <i class="bi bi-x-circle"></i>
                                            Full - no spots left
                                        @else
                                            <i class="bi bi-check-circle"></i>
                                            {{ $spotsLeft }} spot(s) left
                                        @endif
                                    </div>

                                    <div class="class-action">
                                        @if($alreadyBooked)
                                            <button type="button" class="class-btn booked" disabled>
                                                <i class="bi bi-check2-circle"></i>
                                                Already Booked
                                            </button>
                                        @elseif($isFull)
                                            <button type="button" class="class-btn full" disabled>
                                                <i class="bi bi-x-circle"></i>
                                                Class is Full
                                            </button>
                                        @else
                                            <form action="{{ route('bookings.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="class_id" value="{{ $class->id }}">

                                                <button type="submit" class="class-btn">
                                                    <i class="bi bi-calendar-check"></i>
                                                    Book Now
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>

    <footer class="footer">
        <span>⚡ IronPulse Gym Management System</span>
        <span>© {{ date('Y') }}</span>
    </footer>
</body>
</html>
