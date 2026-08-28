<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Class - Admin</title>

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
            --red: #ef4444;
            --green: #22c55e;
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
        input,
        select {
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

        /* ================= EDIT CLASS PAGE ================= */

        .admin-page {
            position: relative;
            min-height: 100vh;
            padding: 145px 6% 90px;
            overflow: hidden;

            background:
                linear-gradient(180deg, rgba(7, 10, 16, 0.84), rgba(7, 10, 16, 0.98)),
                url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1800&q=85') center/cover fixed;
        }

        .admin-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 16% 12%, rgba(255, 106, 19, 0.24), transparent 28rem),
                radial-gradient(circle at 84% 82%, rgba(255, 138, 61, 0.12), transparent 25rem);
            pointer-events: none;
        }

        .admin-wrap {
            position: relative;
            z-index: 2;
            width: min(920px, 100%);
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-eyebrow {
            margin: 0 0 12px;
            color: var(--orange-2);
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.78rem;
            letter-spacing: 0.18em;
        }

        .page-header h1 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(2.5rem, 5vw, 4.3rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.07em;
        }

        .page-header h1 span {
            color: var(--orange);
            text-shadow: 0 0 34px rgba(255, 106, 19, 0.25);
        }

        .page-header p {
            max-width: 620px;
            margin: 18px 0 0;
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.7;
        }

        .form-card {
            position: relative;
            overflow: hidden;
            padding: 34px;
            border-radius: 34px;

            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.90), rgba(10, 14, 22, 0.96));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .form-card::before {
            content: "";
            position: absolute;
            left: 28px;
            right: 28px;
            top: 0;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, var(--orange), transparent);
        }

        .form-card > * {
            position: relative;
            z-index: 2;
        }

        .form-section-title {
            margin: 0 0 18px;
            display: flex;
            align-items: center;
            gap: 9px;

            color: #b8c2d6;
            font-size: 0.82rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .form-section-title i {
            color: var(--orange);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            margin: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #ffffff;
            font-size: 0.92rem;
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
            font-size: 1rem;
            opacity: 0.9;
            pointer-events: none;
            z-index: 2;
        }

        .form-control,
        .form-select {
            width: 100%;
            min-height: 52px;
            padding: 0 16px 0 46px;

            color: #ffffff;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 16px;

            outline: none;
            transition: 0.25s ease;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
        }

        .select-wrap::after {
            content: "⌄";
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-55%);
            color: var(--muted);
            pointer-events: none;
            font-size: 1.1rem;
            z-index: 2;
        }

        .form-control::placeholder {
            color: rgba(170, 180, 197, 0.55);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(255, 106, 19, 0.62);
            background: rgba(255, 255, 255, 0.075);
            box-shadow: 0 0 0 4px rgba(255, 106, 19, 0.10);
        }

        .form-select option {
            color: #111827;
            background: #ffffff;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .primary-btn,
        .secondary-btn {
            min-height: 50px;
            padding: 0 24px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border-radius: 999px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s ease;
        }

        .primary-btn {
            border: 0;
            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));
            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .primary-btn:hover {
            transform: translateY(-2px);
            color: #ffffff;
            box-shadow:
                0 24px 55px rgba(255, 106, 19, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .secondary-btn {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .secondary-btn:hover {
            border-color: var(--orange);
            color: var(--orange-2);
            transform: translateY(-2px);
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

            .admin-page {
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

            .admin-page {
                padding: 190px 20px 80px;
                background-attachment: scroll;
            }
        }

        @media (max-width: 700px) {
            .page-header h1 {
                font-size: 2.8rem;
            }

            .page-eyebrow {
                font-size: 0.7rem;
                letter-spacing: 0.14em;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .primary-btn,
            .secondary-btn {
                width: 100%;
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

            .admin-page {
                padding: 185px 14px 70px;
            }

            .page-header h1 {
                font-size: 2.35rem;
            }

            .page-header p {
                font-size: 0.96rem;
            }

            .form-card {
                padding: 26px 20px;
                border-radius: 28px;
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

            .admin-page {
                padding-top: 205px;
            }

            .page-header h1 {
                font-size: 2.1rem;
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

            <a href="{{ route('admin.trainers.index') }}" class="{{ request()->routeIs('admin.trainers.*') ? 'active' : '' }}">
                Trainers
            </a>

            <a href="{{ route('admin.classes.index') }}" class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                Classes
            </a>

            <a href="{{ route('admin.plans.index') }}" class="{{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                Plans
            </a>

            <a href="{{ route('admin.subscriptions.index') }}" class="{{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                Subscriptions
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
        <section class="admin-page">
            <div class="admin-wrap">

                @include('partials.flash')
                <div class="page-header">
                    <p class="page-eyebrow">Class schedule editor</p>

                    <h1>
                        Edit <span>{{ $class->name }}</span>
                    </h1>

                    <p>
                        Update class name, assigned trainer, schedule day, time,
                        and available capacity.
                    </p>
                </div>

                <div class="form-card">
                    <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h2 class="form-section-title">
                            <i class="bi bi-bicycle"></i>
                            Class details
                        </h2>

                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Class Name</label>

                                <div class="input-wrap">
                                    <i class="bi bi-lightning-charge"></i>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $class->name) }}"
                                        class="form-control"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group full">
                                <label class="form-label">Trainer</label>

                                <div class="input-wrap select-wrap">
                                    <i class="bi bi-person-badge"></i>
                                    <select name="trainer_id" class="form-select" required>
                                        <option value="">-- Choose a trainer --</option>

                                        @foreach($trainers as $trainer)
                                            <option
                                                value="{{ $trainer->id }}"
                                                {{ old('trainer_id', $class->trainer_id) == $trainer->id ? 'selected' : '' }}
                                            >
                                                {{ $trainer->user->name }} ({{ $trainer->specialization }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Day</label>

                                <div class="input-wrap select-wrap">
                                    <i class="bi bi-calendar-week"></i>
                                    <select name="day" class="form-select" required>
                                        @foreach(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'] as $day)
                                            <option
                                                value="{{ $day }}"
                                                {{ old('day', $class->day) == $day ? 'selected' : '' }}
                                            >
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Capacity</label>

                                <div class="input-wrap">
                                    <i class="bi bi-people"></i>
                                    <input
                                        type="number"
                                        name="capacity"
                                        value="{{ old('capacity', $class->capacity) }}"
                                        class="form-control"
                                        min="1"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Start Time</label>

                                <div class="input-wrap">
                                    <i class="bi bi-clock"></i>
                                    <input
                                        type="time"
                                        name="start_time"
                                        value="{{ old('start_time', substr($class->start_time, 0, 5)) }}"
                                        class="form-control"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">End Time</label>

                                <div class="input-wrap">
                                    <i class="bi bi-clock-history"></i>
                                    <input
                                        type="time"
                                        name="end_time"
                                        value="{{ old('end_time', substr($class->end_time, 0, 5)) }}"
                                        class="form-control"
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="primary-btn">
                                <i class="bi bi-check2-circle"></i>
                                Update Class
                            </button>

                            <a href="{{ route('admin.classes.index') }}" class="secondary-btn">
                                Cancel
                            </a>
                        </div>
                    </form>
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
