<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Membership Plans - IronPulse Gym</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
            background: var(--bg);
            overflow-x: hidden;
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
            white-space: nowrap;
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

        .nav-links .nav-btn {
            min-width: 108px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));
            box-shadow:
                0 14px 34px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.20);
        }

        .nav-links .nav-btn:hover {
            color: white;
            transform: translateY(-2px);
            background: linear-gradient(135deg, #ff7a22, #ffa15f);
            box-shadow:
                0 18px 44px rgba(255, 106, 19, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        /* ================= PLANS PAGE ================= */

        .plans-page {
            position: relative;
            min-height: 100vh;
            padding: 110px 0 35px;
            overflow: hidden;

            background:
                linear-gradient(180deg, rgba(7, 10, 16, 0.76), rgba(7, 10, 16, 0.98)),
                url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1800&q=85') center/cover fixed;
        }

        .plans-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 18% 10%, rgba(255, 106, 19, 0.24), transparent 28rem),
                radial-gradient(circle at 82% 80%, rgba(255, 138, 61, 0.13), transparent 25rem);
            pointer-events: none;
        }

        .plans-wrap {
            position: relative;
            z-index: 2;
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .plans-heading {
            text-align: center;
            margin-bottom: 24px;
        }

        .plans-eyebrow {
            margin: 0 0 10px;
            color: #ff8a3d;
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.72rem;
            letter-spacing: 0.18em;
        }

        .plans-heading h2 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(2rem, 4vw, 3.6rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.07em;
        }

        .plans-heading h2 span {
            color: #ff6a13;
            text-shadow: 0 0 32px rgba(255, 106, 19, 0.28);
        }

        .plans-heading p {
            max-width: 560px;
            margin: 12px auto 0;
            color: #aab4c5;
            font-size: 0.98rem;
            line-height: 1.6;
        }

        .empty-plans-card {
            max-width: 720px;
            margin: 0 auto;
            padding: 54px;
            text-align: center;
            border-radius: 32px;
            color: #ffffff;
            background: rgba(17, 23, 34, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .empty-plans-icon {
            width: 74px;
            height: 74px;
            margin: 0 auto 18px;

            display: grid;
            place-items: center;

            border-radius: 24px;
            color: #ff8a3d;
            background: rgba(255, 106, 19, 0.12);
            font-size: 2rem;
        }

        .plans-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            align-items: stretch;
            transform: translateY(-8px);
        }

        .plan-card {
            position: relative;
            min-height: 360px;
            padding: 24px;
            overflow: hidden;

            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;

            border-radius: 30px;
            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.92), rgba(10, 14, 22, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.44);

            transition: 0.3s ease;

            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .plan-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(255, 106, 19, 0.16), transparent 42%),
                radial-gradient(circle at top, rgba(255, 255, 255, 0.08), transparent 18rem);
            opacity: 0;
            transition: 0.3s ease;
        }

        .plan-card::after {
            content: "";
            position: absolute;
            left: 26px;
            right: 26px;
            top: 0;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, #ff6a13, transparent);
            opacity: 0.9;
        }

        .plan-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 106, 19, 0.48);
            box-shadow:
                0 34px 100px rgba(0, 0, 0, 0.55),
                0 0 45px rgba(255, 106, 19, 0.14);
        }

        .plan-card:hover::before {
            opacity: 1;
        }

        .plan-card>* {
            position: relative;
            z-index: 2;
        }

        .plan-icon {
            width: 58px;
            height: 58px;
            margin-bottom: 14px;

            display: grid;
            place-items: center;

            border-radius: 21px;
            color: #ffffff;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.22), transparent 40%),
                linear-gradient(135deg, #ff8a3d, #ff6a13);
            box-shadow:
                0 0 0 8px rgba(255, 106, 19, 0.08),
                0 18px 42px rgba(255, 106, 19, 0.30);

            font-size: 1.55rem;
        }

        .plan-card h4 {
            margin: 0 0 10px;
            color: #ffffff;
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .plan-price {
            margin-bottom: 12px;
        }

        .plan-price strong {
            color: #ff6a13;
            font-size: clamp(2rem, 2.6vw, 2.55rem);
            line-height: 1;
            font-weight: 900;
            letter-spacing: -0.06em;
            text-shadow: 0 0 28px rgba(255, 106, 19, 0.20);
        }

        .plan-price span {
            color: #aab4c5;
            font-weight: 700;
            font-size: 0.92rem;
        }

        .plan-description {
            min-height: 44px;
            margin: 0 0 14px;
            color: #aab4c5;
            line-height: 1.55;
            font-size: 0.92rem;
        }

        .plan-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 16px;
            padding: 8px 13px;

            border-radius: 999px;
            color: #e5e7eb;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.10);

            font-size: 0.78rem;
            font-weight: 800;
        }

        .plan-features {
            width: 100%;
            margin: 0 0 18px;
            padding: 0;

            list-style: none;

            display: grid;
            gap: 8px;
            text-align: left;
        }

        .plan-features li {
            display: flex;
            align-items: center;
            gap: 10px;

            color: #d7deea;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .plan-features li span {
            width: 20px;
            height: 20px;
            flex: 0 0 20px;

            display: grid;
            place-items: center;

            border-radius: 50%;
            color: #111827;
            background: #ff8a3d;

            font-size: 0.76rem;
            font-weight: 900;
        }

        .plan-action {
            width: 100%;
            margin-top: auto;
        }

        .plan-btn {
            width: 100%;
            min-height: 46px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border: 0;
            border-radius: 999px;

            color: #ffffff;
            background: linear-gradient(135deg, #ff6a13, #ff8a3d);

            font-weight: 900;
            text-decoration: none;

            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);

            transition: 0.25s ease;
        }

        .plan-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow:
                0 24px 55px rgba(255, 106, 19, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .plan-btn.outline {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: none;
        }

        .plan-btn.outline:hover {
            border-color: #ff6a13;
            color: #ff8a3d;
        }

        .footer {
            position: relative;
            z-index: 2;
            padding: 20px 8%;
            border-top: 1px solid var(--border);
            color: var(--muted);

            display: flex;
            justify-content: center;
            gap: 10px;

            font-size: 0.86rem;
            background: rgba(10, 14, 22, 0.8);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 992px) {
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

            .nav-links .nav-btn {
                min-width: 96px;
                padding-inline: 18px;
            }

            .plans-page {
                padding-top: 115px;
            }

            .plans-grid {
                grid-template-columns: 1fr;
                max-width: 560px;
                margin: 0 auto;
                transform: none;
            }
        }

        @media (max-width: 576px) {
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

            .nav-links .nav-btn {
                min-width: auto;
                padding-inline: 18px;
            }

            .plans-page {
                padding: 165px 0 45px;
                background-attachment: scroll;
            }

            .plans-wrap {
                width: min(100% - 24px, 1180px);
            }

            .plans-heading {
                margin-bottom: 24px;
            }

            .plans-heading h2 {
                font-size: 2.35rem;
            }

            .plans-heading p {
                font-size: 0.92rem;
            }

            .plan-card {
                min-height: auto;
                padding: 24px 20px;
                border-radius: 28px;
            }

            .footer {
                flex-direction: column;
                text-align: center;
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
        <section class="plans-page">
            <div class="plans-wrap">

                @include('partials.flash')
                <div class="plans-heading">
                    <p class="plans-eyebrow">Choose your power plan</p>

                    <h2>
                        Membership <span>Plans</span>
                    </h2>

                    <p>
                        Pick the membership that matches your training rhythm and start building
                        a stronger version of yourself.
                    </p>
                </div>

                @if($plans->isEmpty())
                    <div class="empty-plans-card">
                        <div class="empty-plans-icon">
                            <i class="bi bi-inbox"></i>
                        </div>

                        <h4>No plans available</h4>

                        <p>
                            No plans available right now. Please check back later.
                        </p>
                    </div>
                @else
                    <div class="plans-grid">
                        @foreach($plans as $plan)
                            <div class="plan-card">
                                <div class="plan-icon">
                                    @if(strtolower($plan->name) === 'monthly')
                                        <i class="bi bi-lightning-charge-fill"></i>
                                    @elseif(strtolower($plan->name) === 'quarterly')
                                        <i class="bi bi-fire"></i>
                                    @elseif(strtolower($plan->name) === 'yearly')
                                        <i class="bi bi-trophy-fill"></i>
                                    @else
                                        <i class="bi bi-award-fill"></i>
                                    @endif
                                </div>

                                <h4>{{ $plan->name }}</h4>

                                <div class="plan-price">
                                    <strong>{{ number_format($plan->price, 2) }} EGP</strong>
                                    <span>/ {{ $plan->duration_days }} days</span>
                                </div>

                                <p class="plan-description">
                                    {{ $plan->description ?? 'Train anytime with full access to premium gym facilities.' }}
                                </p>

                                <div class="plan-badge">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $plan->duration_days }} days access
                                </div>

                                <ul class="plan-features">
                                    <li>
                                        <span>✓</span>
                                        Full gym access
                                    </li>

                                    <li>
                                        <span>✓</span>
                                        Premium equipment
                                    </li>

                                    <li>
                                        <span>✓</span>
                                        Trainer support
                                    </li>
                                </ul>

                                <div class="plan-action">
                                    @guest
                                        <a href="{{ route('register') }}" class="plan-btn">
                                            Join Now
                                        </a>
                                    @else
                                        @if(auth()->user()->role === 'member')
                                            <form action="{{ route('subscribe.store') }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                                <button type="submit" class="plan-btn">
                                                    Subscribe
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('dashboard') }}" class="plan-btn outline">
                                                Go to Dashboard
                                            </a>
                                        @endif
                                    @endguest
                                </div>
                            </div>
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