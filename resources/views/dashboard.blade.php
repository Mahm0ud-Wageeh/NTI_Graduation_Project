@php
    $subExpired = $activeSubscription && now()->toDateString() > $activeSubscription->end_date;
    $userRole = auth()->user()->role;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - IronPulse Gym</title>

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
            min-height: 78px;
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
            width: 46px;
            height: 46px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;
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

            width: 12px;
            height: 12px;

            border-radius: 50%;
            background: #ffd166;
            box-shadow: 0 0 22px rgba(255, 209, 102, 0.8);
        }

        .brand-mark span {
            position: relative;
            z-index: 2;

            color: #111827;
            font-weight: 900;
            font-size: 0.94rem;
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
            font-size: 1.16rem;
            font-weight: 900;
            letter-spacing: -0.06em;
            white-space: nowrap;
        }

        .brand-copy small {
            margin-top: 6px;
            color: var(--orange-2);
            font-size: 0.58rem;
            font-weight: 900;
            letter-spacing: 0.22em;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-links a,
        .logout-btn {
            position: relative;

            min-width: 72px;
            height: 38px;
            padding: 0 14px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            border-radius: 999px;
            border: 0;
            background: transparent;

            color: #b8c2d6;
            font-family: inherit;
            font-size: 0.84rem;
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
            bottom: 5px;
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
            min-width: 98px;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .logout-btn:hover {
            border-color: var(--orange);
            color: var(--orange-2);
        }

        /* ================= PAGE ================= */

        .dashboard-page {
            position: relative;
            min-height: 100vh;
            padding: 105px 6% 38px;
            overflow: hidden;

            background:
                linear-gradient(180deg, rgba(7, 10, 16, 0.84), rgba(7, 10, 16, 0.98)),
                url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1800&q=85') center/cover fixed;
        }

        .dashboard-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 16% 12%, rgba(255, 106, 19, 0.24), transparent 28rem),
                radial-gradient(circle at 84% 82%, rgba(255, 138, 61, 0.12), transparent 25rem);
            pointer-events: none;
        }

        .dashboard-wrap {
            position: relative;
            z-index: 2;
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .welcome-panel {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 22px;
            margin-bottom: 18px;
        }

        .dash-eyebrow {
            margin: 0 0 8px;
            color: var(--orange-2);
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.7rem;
            letter-spacing: 0.18em;
        }

        .welcome-panel h1 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(2rem, 4vw, 3.55rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.07em;
            overflow-wrap: anywhere;
        }

        .welcome-panel h1 span {
            color: var(--orange);
            text-shadow: 0 0 34px rgba(255, 106, 19, 0.25);
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-top: 12px;
            padding: 8px 13px;

            border-radius: 999px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);

            font-size: 0.74rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .welcome-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .dash-btn {
            min-height: 42px;
            padding: 0 18px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border-radius: 999px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));
            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);

            font-weight: 900;
            font-size: 0.88rem;
            transition: 0.25s ease;
            white-space: nowrap;
        }

        .dash-btn:hover {
            transform: translateY(-2px);
            color: #ffffff;
        }

        .dash-btn.outline {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        .dash-btn.outline:hover {
            border-color: var(--orange);
            color: var(--orange-2);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 112px;
            padding: 18px;
            border-radius: 24px;

            background:
                linear-gradient(180deg, var(--card), var(--card-2));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);

            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);

            transition: 0.3s ease;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 106, 19, 0.12);
            filter: blur(8px);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255, 106, 19, 0.42);
        }

        .stat-icon {
            position: relative;
            z-index: 2;
            width: 38px;
            height: 38px;

            display: grid;
            place-items: center;

            border-radius: 14px;
            color: var(--orange-2);
            background: rgba(255, 106, 19, 0.12);

            font-size: 1.12rem;
        }

        .stat-number {
            position: relative;
            z-index: 2;
            margin-top: 12px;

            color: #ffffff;
            font-size: 1.72rem;
            line-height: 1;
            font-weight: 900;
            letter-spacing: -0.05em;
        }

        .stat-label {
            position: relative;
            z-index: 2;
            margin-top: 4px;

            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .dash-section {
            margin-top: 20px;
        }

        .section-header {
            margin-bottom: 12px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .section-title {
            margin: 0;

            display: flex;
            align-items: center;
            gap: 10px;

            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 900;
            letter-spacing: -0.03em;
        }

        .section-title i {
            color: var(--orange);
        }

        .glass-card {
            position: relative;
            overflow: hidden;
            padding: 22px;
            border-radius: 24px;

            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.88), rgba(10, 14, 22, 0.94));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .glass-card.center {
            text-align: center;
        }

        .muted {
            color: var(--muted);
        }

        .subscription-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .subscription-row h2 {
            margin: 0 0 6px;
            color: #ffffff;
            font-size: 1.45rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .subscription-row p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-width: 92px;
            height: 34px;
            padding: 0 14px;

            border-radius: 999px;
            color: #ffffff;

            font-size: 0.82rem;
            font-weight: 900;
        }

        .status-badge.active {
            background: rgba(34, 197, 94, 0.18);
            border: 1px solid rgba(34, 197, 94, 0.34);
            color: #86efac;
        }

        .status-badge.expired {
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.32);
            color: #fca5a5;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .quick-card {
            min-height: 112px;
            padding: 18px;
            border-radius: 24px;

            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 10px;

            background:
                linear-gradient(180deg, var(--card), var(--card-2));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);

            transition: 0.3s ease;
        }

        .quick-card:hover {
            transform: translateY(-7px);
            border-color: rgba(255, 106, 19, 0.45);
        }

        .quick-card i {
            color: var(--orange);
            font-size: 1.55rem;
        }

        .quick-card h3 {
            margin: 0;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 900;
        }

        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .dash-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .dash-table th {
            padding: 12px 14px;
            text-align: left;

            color: #ffffff;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;

            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            white-space: nowrap;
        }

        .dash-table td {
            padding: 13px 14px;
            color: #d7deea;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            white-space: nowrap;
        }

        .dash-table tr:last-child td {
            border-bottom: 0;
        }

        .table-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 26px;
            padding: 0 10px;

            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 900;
        }

        .table-badge.success {
            background: rgba(34, 197, 94, 0.18);
            color: #86efac;
        }

        .table-badge.danger {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
        }

        .cancel-btn {
            min-height: 34px;
            padding: 0 13px;

            border-radius: 999px;
            border: 1px solid rgba(239, 68, 68, 0.34);
            background: rgba(239, 68, 68, 0.10);
            color: #fca5a5;

            cursor: pointer;
            font-family: inherit;
            font-weight: 900;
            font-size: 0.8rem;

            transition: 0.25s ease;
        }

        .cancel-btn:hover {
            background: rgba(239, 68, 68, 0.18);
            color: #ffffff;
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

        @media (max-width: 1200px) {
            .navbar {
                padding: 0 4%;
            }

            .dashboard-page {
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
                font-size: 0.8rem;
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

            .dashboard-page {
                padding: 170px 20px 60px;
                background-attachment: scroll;
            }

            .welcome-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome-actions {
                justify-content: flex-start;
                width: 100%;
            }

            .stats-grid,
            .quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .stats-grid,
            .quick-grid {
                grid-template-columns: 1fr;
            }

            .welcome-panel h1 {
                font-size: 2.75rem;
            }

            .dash-eyebrow {
                font-size: 0.68rem;
                letter-spacing: 0.14em;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-header .dash-btn,
            .dash-btn {
                width: 100%;
            }

            .subscription-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .status-badge {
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

            .dashboard-page {
                padding: 165px 14px 50px;
            }

            .welcome-panel h1 {
                font-size: 2.45rem;
            }

            .stat-card {
                min-height: 108px;
                padding: 18px;
                border-radius: 22px;
            }

            .stat-number {
                font-size: 1.65rem;
            }

            .glass-card {
                padding: 18px;
                border-radius: 22px;
            }

            .section-title {
                font-size: 1.04rem;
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

            .dashboard-page {
                padding-top: 185px;
            }

            .welcome-panel h1 {
                font-size: 2.25rem;
            }

            .role-badge {
                font-size: 0.7rem;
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

            @if(auth()->user()->role === 'member')
                <a href="{{ route('bookings.create') }}" class="{{ request()->routeIs('bookings.create') ? 'active' : '' }}">
                    Browse Classes
                </a>

                <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.index') ? 'active' : '' }}">
                    My Bookings
                </a>
            @endif

            @if(auth()->user()->role === 'admin')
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
            @endif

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
        <section class="dashboard-page">
            <div class="dashboard-wrap">

                @include('partials.flash')
                <div class="welcome-panel">
                    <div>
                        <p class="dash-eyebrow">Your fitness command center</p>

                        <h1>
                            Hello,<br>
                            <span>{{ auth()->user()->name }}</span>
                        </h1>

                        <div class="role-badge">
                            <i class="bi bi-person-check"></i>
                            {{ ucfirst(auth()->user()->role) }}
                        </div>
                    </div>

                    <div class="welcome-actions">
                        @if(auth()->user()->role === 'member')
                            <a href="{{ route('bookings.create') }}" class="dash-btn">
                                <i class="bi bi-plus-lg"></i>
                                Book a Class
                            </a>

                            <a href="{{ route('plans.index') }}" class="dash-btn outline">
                                View Plans
                            </a>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.classes.index') }}" class="dash-btn">
                                Manage Classes
                            </a>

                            <a href="{{ route('admin.subscriptions.index') }}" class="dash-btn outline">
                                Subscriptions
                            </a>
                        @endif
                    </div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <div class="stat-number">{{ $stats['members'] }}</div>
                        <div class="stat-label">Members</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div class="stat-number">{{ $stats['trainers'] }}</div>
                        <div class="stat-label">Trainers</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-bicycle"></i>
                        </div>

                        <div class="stat-number">{{ $stats['classes'] }}</div>
                        <div class="stat-label">Classes</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-journal-check"></i>
                        </div>

                        <div class="stat-number">{{ $stats['bookings'] }}</div>
                        <div class="stat-label">Bookings</div>
                    </div>
                </div>

                @if($userRole === 'admin')
                    <section class="dash-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="bi bi-gear"></i>
                                Quick Management
                            </h2>
                        </div>

                        <div class="quick-grid">
                            <a href="{{ route('admin.trainers.index') }}" class="quick-card">
                                <i class="bi bi-person-badge"></i>
                                <h3>Manage Trainers</h3>
                            </a>

                            <a href="{{ route('admin.classes.index') }}" class="quick-card">
                                <i class="bi bi-bicycle"></i>
                                <h3>Manage Classes</h3>
                            </a>

                            <a href="{{ route('admin.plans.index') }}" class="quick-card">
                                <i class="bi bi-credit-card"></i>
                                <h3>Manage Plans</h3>
                            </a>

                            <a href="{{ route('admin.subscriptions.index') }}" class="quick-card">
                                <i class="bi bi-journal-text"></i>
                                <h3>Subscriptions</h3>
                            </a>
                        </div>
                    </section>
                @endif

                @if($userRole === 'trainer')
                    <section class="dash-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="bi bi-bicycle"></i>
                                My Classes
                            </h2>
                        </div>

                        @if($myClasses->isEmpty())
                            <div class="glass-card center muted">
                                No classes assigned to you yet. The admin will assign them soon.
                            </div>
                        @else
                            <div class="glass-card table-wrap">
                                <table class="dash-table">
                                    <thead>
                                        <tr>
                                            <th>Class</th>
                                            <th>Day</th>
                                            <th>Time</th>
                                            <th>Capacity</th>
                                            <th>Booked</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($myClasses as $class)
                                            <tr>
                                                <td><strong>{{ $class->name }}</strong></td>
                                                <td>{{ $class->day }}</td>
                                                <td>{{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }}</td>
                                                <td>{{ $class->capacity }}</td>
                                                <td>
                                                    <span class="table-badge {{ $class->bookings_count >= $class->capacity ? 'danger' : 'success' }}">
                                                        {{ $class->bookings_count }} / {{ $class->capacity }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                @endif

                @if($userRole === 'member')
                    <section class="dash-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="bi bi-credit-card"></i>
                                My Subscription
                            </h2>
                        </div>

                        @if(!$activeSubscription)
                            <div class="glass-card center">
                                <p class="muted" style="margin-top: 0;">
                                    You have no active subscription yet.
                                </p>

                                <a href="{{ route('plans.index') }}" class="dash-btn">
                                    Browse Plans
                                </a>
                            </div>
                        @else
                            <div class="glass-card">
                                <div class="subscription-row">
                                    <div>
                                        <h2>{{ $activeSubscription->plan->name }} Plan</h2>

                                        <p>
                                            <i class="bi bi-calendar-event"></i>
                                            From {{ $activeSubscription->start_date }} to {{ $activeSubscription->end_date }}
                                        </p>
                                    </div>

                                    <span class="status-badge {{ $subExpired ? 'expired' : 'active' }}">
                                        {{ $subExpired ? 'Expired' : 'Active' }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </section>

                    <section class="dash-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="bi bi-journal-check"></i>
                                My Bookings
                            </h2>
                        </div>

                        @if($myBookings->isEmpty())
                            <div class="glass-card center muted">
                                You have no bookings yet. Browse classes and book your first session!
                            </div>
                        @else
                            <div class="glass-card table-wrap">
                                <table class="dash-table">
                                    <thead>
                                        <tr>
                                            <th>Class</th>
                                            <th>Trainer</th>
                                            <th>Day</th>
                                            <th>Time</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($myBookings as $booking)
                                            <tr>
                                                <td><strong>{{ $booking->gymClass->name }}</strong></td>
                                                <td>{{ $booking->gymClass->trainer->user->name }}</td>
                                                <td>{{ $booking->gymClass->day }}</td>
                                                <td>{{ substr($booking->gymClass->start_time, 0, 5) }}</td>
                                                <td style="text-align: right;">
                                                    <form
                                                        action="{{ route('bookings.destroy', $booking) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Cancel this booking?');"
                                                        style="margin: 0;"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="cancel-btn">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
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
