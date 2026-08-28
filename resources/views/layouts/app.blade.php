<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'IronPulse Gym')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --gym-dark: #0f1218;      /* page background */
            --gym-card: #181c26;      /* card background */
            --gym-border: #262b38;    /* card border */
            --gym-accent: #f97316;    /* orange accent */
            --gym-accent-dark: #ea580c;
        }

        body {
            background-color: var(--gym-dark);
            color: #e9eaee;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        main { flex: 1; }

        .navbar-gym {
            background-color: var(--gym-card);
            border-bottom: 1px solid var(--gym-border);
        }

        /* Orange accent button */
        .btn-accent {
            background-color: var(--gym-accent);
            border-color: var(--gym-accent);
            color: #fff;
        }
        .btn-accent:hover {
            background-color: var(--gym-accent-dark);
            border-color: var(--gym-accent-dark);
            color: #fff;
        }

        .text-accent { color: var(--gym-accent); }
        .text-muted2 { color: #9aa0ae; }

        /* Dark card style used across the site */
        .card-gym {
            background-color: var(--gym-card);
            border: 1px solid var(--gym-border);
            border-radius: 12px;
        }
        .hover-lift { transition: transform .15s ease; }
        .hover-lift:hover { transform: translateY(-4px); }

        /* Hero gradient banner on the landing page */
        .hero {
            background: linear-gradient(135deg, #171a23 0%, #241d16 60%, #2b1c10 100%);
            border-bottom: 1px solid var(--gym-border);
        }

        /* Big number cards on the dashboard */
        .stat-card { padding: 20px; height: 100%; }
        .stat-card i { font-size: 28px; }
        .stat-number { font-size: 32px; font-weight: 700; line-height: 1; }

        /* Table tweaks for the dark theme */
        .table-gym { --bs-table-bg: transparent; --bs-table-color: #e9eaee; border-color: var(--gym-border); }
        .table-gym th { color: #9aa0ae; font-weight: 600; text-transform: uppercase; font-size: 12px; }

        /* Form controls on dark background */
        .form-control, .form-select {
            background-color: var(--gym-card);
            border-color: var(--gym-border);
            color: #e9eaee;
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--gym-card);
            color: #e9eaee;
            border-color: var(--gym-accent);
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .25);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-gym mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-lightning-charge-fill text-accent"></i> IronPulse Gym
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                    @guest

                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('plans.index') }}">Plans</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-accent btn-sm px-3" href="{{ route('register') }}">Register</a>
                        </li>
                    @endguest

                    @auth

                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>

                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.trainers.index') }}">Trainers</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.classes.index') }}">Classes</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.plans.index') }}">Plans</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.subscriptions.index') }}">Subscriptions</a></li>
                        @endif

                        @if(auth()->user()->role === 'member')
                            <li class="nav-item"><a class="nav-link" href="{{ route('bookings.create') }}">Browse Classes</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">My Bookings</a></li>
                        @endif

                        <li class="nav-item ms-lg-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm px-3">
                                    Logout <i class="bi bi-box-arrow-right"></i>
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <main>

        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong><i class="bi bi-x-circle"></i> Please fix the following:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="py-4 mt-5" style="background:#141821; border-top:1px solid var(--gym-border);">
        <div class="container text-center text-muted2 small">
            <i class="bi bi-lightning-charge-fill text-accent"></i>
            IronPulse Gym Management System &copy; {{ date('Y') }}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
