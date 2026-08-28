<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - IronPulse Gym</title>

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
            --danger: #ff4d4d;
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

        button,
        input {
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

        /* ================= REGISTER PAGE ================= */

        .auth-page {
            position: relative;
            min-height: 100vh;
            padding: 112px 20px 45px;

            display: flex;
            align-items: flex-start;
            justify-content: center;

            overflow: hidden;

            background:
                linear-gradient(90deg, rgba(7, 10, 16, 0.96) 0%, rgba(7, 10, 16, 0.84) 48%, rgba(7, 10, 16, 0.48) 100%),
                url('https://images.unsplash.com/photo-1534258936925-c58bed479fcb?auto=format&fit=crop&w=1800&q=85') center/cover;
        }

        .auth-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 18% 12%, rgba(255, 106, 19, 0.26), transparent 28rem),
                radial-gradient(circle at 84% 86%, rgba(255, 138, 61, 0.14), transparent 25rem);
            pointer-events: none;
        }

        .auth-shell {
            position: relative;
            z-index: 2;
            width: min(1080px, 100%);

            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 38px;
            align-items: center;

            margin-top: 8px;
        }

        .auth-copy {
            padding: 10px;
        }

        .auth-eyebrow {
            margin: 0 0 14px;
            color: var(--orange-2);
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
        }

        .auth-copy h1 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(3rem, 6vw, 5.8rem);
            line-height: 0.92;
            font-weight: 900;
            letter-spacing: -0.08em;
        }

        .auth-copy h1 span {
            color: var(--orange);
            text-shadow: 0 0 34px rgba(255, 106, 19, 0.28);
        }

        .auth-copy p {
            max-width: 540px;
            margin: 24px 0 0;
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.8;
        }

        .auth-highlights {
            margin-top: 34px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .auth-highlights div {
            padding: 14px 18px;
            border-radius: 18px;
            color: #d7deea;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            font-weight: 800;
            font-size: 0.9rem;
        }

        .auth-card {
            position: relative;
            overflow: hidden;

            padding: 26px 36px;
            border-radius: 34px;

            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.88), rgba(10, 14, 22, 0.94));
            border: 1px solid rgba(255, 255, 255, 0.11);
            box-shadow:
                0 30px 100px rgba(0, 0, 0, 0.55),
                0 0 50px rgba(255, 106, 19, 0.10);

            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .auth-card::before {
            content: "";
            position: absolute;
            left: 28px;
            right: 28px;
            top: 0;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, var(--orange), transparent);
        }

        .auth-card-header {
            text-align: center;
            margin-bottom: 18px;
        }

        .auth-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 12px;

            display: grid;
            place-items: center;

            border-radius: 22px;
            color: #ffffff;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.22), transparent 40%),
                linear-gradient(135deg, var(--orange), var(--orange-2));
            box-shadow:
                0 0 0 8px rgba(255, 106, 19, 0.08),
                0 18px 42px rgba(255, 106, 19, 0.30);

            font-size: 1.75rem;
        }

        .auth-card h4 {
            margin: 0;
            color: #ffffff;
            font-size: 1.45rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .auth-card-header p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .form-group {
            margin: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 800;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--orange-2);
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-control {
            width: 100%;
            height: 46px;
            padding: 0 16px 0 46px;

            color: #ffffff;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 16px;

            outline: none;
            transition: 0.25s ease;
        }

        .form-control::placeholder {
            color: rgba(170, 180, 197, 0.55);
        }

        .form-control:focus {
            border-color: rgba(255, 106, 19, 0.62);
            background: rgba(255, 255, 255, 0.075);
            box-shadow: 0 0 0 4px rgba(255, 106, 19, 0.10);
        }

        .submit-btn {
            width: 100%;
            min-height: 48px;
            margin-top: 16px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border: 0;
            border-radius: 999px;
            cursor: pointer;

            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));

            font-weight: 900;
            font-size: 0.96rem;

            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);

            transition: 0.25s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow:
                0 24px 55px rgba(255, 106, 19, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .auth-switch {
            margin: 16px 0 0;
            text-align: center;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .auth-switch a {
            color: var(--orange-2);
            font-weight: 900;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .auth-switch a:hover {
            color: #ffffff;
        }

        .error-box {
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 16px;
            color: #ffd7d7;
            background: rgba(255, 77, 77, 0.10);
            border: 1px solid rgba(255, 77, 77, 0.24);
            font-size: 0.88rem;
            line-height: 1.6;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .footer {
            position: relative;
            z-index: 2;
            padding: 22px 8%;
            border-top: 1px solid var(--border);
            color: var(--muted);
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 0.9rem;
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

            .auth-page {
                padding: 115px 16px 50px;
            }

            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 560px;
                gap: 26px;
                margin-top: 0;
            }

            .auth-copy {
                text-align: center;
                padding: 0;
            }

            .auth-copy p {
                margin-inline: auto;
            }

            .auth-highlights {
                justify-content: center;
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

            .auth-page {
                padding: 185px 14px 45px;
                align-items: flex-start;
            }

            .auth-copy h1 {
                font-size: 2.9rem;
            }

            .auth-copy p {
                font-size: 0.98rem;
                line-height: 1.65;
            }

            .auth-highlights {
                display: none;
            }

            .auth-card {
                padding: 24px 20px;
                border-radius: 28px;
            }

            .auth-icon {
                width: 58px;
                height: 58px;
                border-radius: 20px;
            }

            .footer {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 420px) {
            .nav-links a {
                height: 36px;
                padding: 0 11px;
                font-size: 0.78rem;
            }

            .auth-page {
                padding-top: 190px;
            }

            .auth-copy h1 {
                font-size: 2.55rem;
            }

            .brand-copy small {
                letter-spacing: 0.12em;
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
                        <a href="{{ route('register') }}" class="nav-btn {{ request()->routeIs('register') ? 'active' : '' }}">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <main>
        <section class="auth-page">
            <div class="auth-shell">
                <div class="auth-copy">
                    <p class="auth-eyebrow">Start Your Journey</p>

                    <h1>
                        Join The<br>
                        <span>Pulse.</span>
                    </h1>

                    <p>
                        Create your account and unlock access to premium training,
                        flexible plans, and a stronger fitness routine.
                    </p>

                    <div class="auth-highlights">
                        <div>⚡ Quick signup</div>
                        <div>🏋️ Expert coaching</div>
                        <div>🔥 Power plans</div>
                    </div>
                </div>

                <div class="auth-card">
                    <div class="auth-card-header">
                        <div class="auth-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <h4>Create your account</h4>
                        <p>Start your fitness journey today</p>
                    </div>

                    @if ($errors->any())
                        <div class="error-box">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person"></i>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="form-control"
                                        placeholder="John Smith"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <div class="input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control"
                                        placeholder="you@example.com"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Password</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="At least 6 characters"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-wrap">
                                    <i class="bi bi-shield-lock"></i>
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Repeat password"
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">
                            Register
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <p class="auth-switch">
                        Already have an account?
                        <a href="{{ route('login') }}">Login here</a>
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <span>⚡ IronPulse Gym Management System</span>
        <span>© {{ date('Y') }}</span>
    </footer>
</body>
</html>
