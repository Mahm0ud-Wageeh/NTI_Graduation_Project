<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bookings - IronPulse Gym</title>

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

        /* ================= MY BOOKINGS PAGE ================= */

        .bookings-page {
            position: relative;
            min-height: 100vh;
            padding: 145px 6% 90px;
            overflow: hidden;

            background:
                linear-gradient(180deg, rgba(7, 10, 16, 0.82), rgba(7, 10, 16, 0.98)),
                url('https://images.unsplash.com/photo-1517963879433-6ad2b056d712?auto=format&fit=crop&w=1800&q=85') center/cover fixed;
        }

        .bookings-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 16% 12%, rgba(255, 106, 19, 0.24), transparent 28rem),
                radial-gradient(circle at 84% 82%, rgba(255, 138, 61, 0.12), transparent 25rem);
            pointer-events: none;
        }

        .bookings-wrap {
            position: relative;
            z-index: 2;
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 34px;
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
            font-size: clamp(2.6rem, 5vw, 4.6rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.07em;
        }

        .page-header h1 span {
            color: var(--orange);
            text-shadow: 0 0 34px rgba(255, 106, 19, 0.25);
        }

        .page-header p {
            max-width: 600px;
            margin: 18px 0 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .book-btn {
            min-height: 50px;
            padding: 0 24px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border-radius: 999px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--orange), var(--orange-2));

            font-weight: 900;
            white-space: nowrap;

            box-shadow:
                0 18px 42px rgba(255, 106, 19, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);

            transition: 0.25s ease;
        }

        .book-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow:
                0 24px 55px rgba(255, 106, 19, 0.44),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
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

        .empty-card h2 {
            margin: 0 0 10px;
            color: #ffffff;
            font-size: 1.7rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .empty-card p {
            margin: 0 0 22px;
            color: var(--muted);
        }

        .table-card {
            position: relative;
            overflow: hidden;
            padding: 28px;
            border-radius: 32px;

            background:
                linear-gradient(180deg, rgba(23, 30, 44, 0.90), rgba(10, 14, 22, 0.96));
            border: 1px solid var(--border);
            box-shadow: var(--shadow);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .table-card::before {
            content: "";
            position: absolute;
            left: 28px;
            right: 28px;
            top: 0;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, var(--orange), transparent);
        }

        .table-scroll {
            position: relative;
            z-index: 2;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .bookings-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .bookings-table th {
            padding: 16px 16px;
            text-align: left;
            color: #ffffff;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.13em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            white-space: nowrap;
        }

        .bookings-table td {
            padding: 18px 16px;
            color: #d7deea;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            white-space: nowrap;
            font-weight: 650;
        }

        .bookings-table tr:last-child td {
            border-bottom: 0;
        }

        .class-name {
            color: #ffffff;
            font-weight: 900;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 30px;
            padding: 0 12px;

            border-radius: 999px;

            color: #86efac;
            background: rgba(34, 197, 94, 0.18);
            border: 1px solid rgba(34, 197, 94, 0.32);

            font-size: 0.78rem;
            font-weight: 900;
        }

        .cancel-form {
            margin: 0;
        }

        .cancel-btn {
            min-height: 38px;
            padding: 0 16px;
            border-radius: 999px;
            border: 1px solid rgba(239, 68, 68, 0.36);
            background: rgba(239, 68, 68, 0.10);
            color: #fca5a5;
            cursor: pointer;
            font-family: inherit;
            font-weight: 900;
            transition: 0.25s ease;
        }

        .cancel-btn:hover {
            background: rgba(239, 68, 68, 0.18);
            color: #ffffff;
        }

        .text-end {
            text-align: right;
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

            .bookings-page {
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

            .bookings-page {
                padding: 190px 20px 80px;
                background-attachment: scroll;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 700px) {
            .page-header h1 {
                font-size: 2.95rem;
            }

            .page-eyebrow {
                font-size: 0.7rem;
                letter-spacing: 0.14em;
            }

            .book-btn {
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

            .bookings-page {
                padding: 185px 14px 70px;
            }

            .page-header h1 {
                font-size: 2.65rem;
            }

            .page-header p {
                font-size: 0.98rem;
            }

            .table-card {
                padding: 20px;
                border-radius: 26px;
            }

            .empty-card {
                padding: 36px 22px;
                border-radius: 26px;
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

            .bookings-page {
                padding-top: 205px;
            }

            .page-header h1 {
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
        <section class="bookings-page">
            <div class="bookings-wrap">

                @include('partials.flash')
                <div class="page-header">
                    <div>
                        <p class="page-eyebrow">Your training schedule</p>
                        <h1>My <span>Bookings</span></h1>
                        <p>
                            Track your booked classes, check your session time,
                            and manage your upcoming workouts.
                        </p>
                    </div>

                    <a href="{{ route('bookings.create') }}" class="book-btn">
                        <i class="bi bi-plus-lg"></i>
                        Book a Class
                    </a>
                </div>

                @if($bookings->isEmpty())
                    <div class="empty-card">
                        <h2>No bookings yet</h2>
                        <p>You have no bookings yet. Browse classes and book your first session.</p>

                        <a href="{{ route('bookings.create') }}" class="book-btn">
                            Browse Classes
                        </a>
                    </div>
                @else
                    <div class="table-card">
                        <div class="table-scroll">
                            <table class="bookings-table">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Trainer</th>
                                        <th>Day</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td class="class-name">
                                                {{ $booking->gymClass->name }}
                                            </td>

                                            <td>
                                                {{ $booking->gymClass->trainer->user->name }}
                                            </td>

                                            <td>
                                                {{ $booking->gymClass->day }}
                                            </td>

                                            <td>
                                                {{ substr($booking->gymClass->start_time, 0, 5) }}
                                                -
                                                {{ substr($booking->gymClass->end_time, 0, 5) }}
                                            </td>

                                            <td>
                                                <span class="status-badge">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                <form
                                                    action="{{ route('bookings.destroy', $booking) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Cancel this booking?');"
                                                    class="cancel-form"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="cancel-btn">
                                                        Cancel Booking
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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
