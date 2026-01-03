<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Naive Bayes - @yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f9f7f4;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;

            --primary: #8b5e34;        /* coffee brown */
            --primary-soft: #c9a27c;
            --accent: #a47148;

            --text-main: #3a2e25;
            --text-muted: #7a6a5a;

            --border-soft: #e6dfd6;
            --shadow-soft: 0 6px 20px rgba(58,46,37,.08);
        }

        body {
            background: linear-gradient(180deg, #fdfcfb, var(--bg-main));
            color: var(--text-main);
            font-family: 'Inter', system-ui, sans-serif;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: var(--bg-sidebar);
            min-height: 100vh;
            border-right: 1px solid var(--border-soft);
        }

        .sidebar h4 {
            color: var(--primary);
            font-weight: 700;
            letter-spacing: .4px;
        }

        .nav-link {
            color: var(--text-muted);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 6px;
            transition: all .2s ease;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(139,94,52,.12);
            color: var(--primary);
        }

        .nav-link.active {
            background: linear-gradient(
                90deg,
                rgba(139,94,52,.18),
                rgba(139,94,52,.05)
            );
            color: var(--primary);
            font-weight: 600;
        }

        /* ===== MAIN ===== */
        main {
            padding: 28px;
        }

        .page-title {
            font-weight: 600;
            letter-spacing: .3px;
        }

        /* ===== CARD ===== */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            box-shadow: var(--shadow-soft);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-soft);
            font-weight: 600;
            color: var(--primary);
        }

        /* ===== TABLE ===== */
        .table {
            color: var(--text-main);
        }

        .table thead {
            background: #f3efe9;
            color: var(--text-main);
            font-weight: 600;
        }

        .table tbody tr {
            transition: background .15s ease;
        }

        .table tbody tr:hover {
            background: #faf7f3;
        }

        /* ===== BUTTON ===== */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            border-radius: 10px;
            color: var(--primary);
            border-color: var(--border-soft);
        }

        /* ===== ALERT ===== */
        .alert {
            border-radius: 12px;
            border: 1px solid var(--border-soft);
        }

        /* ===== USER BOX ===== */
        .user-box {
            background: #faf7f3;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-4 px-3">

                <h4 class="text-center mb-4">SPK Naive Bayes</h4>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}"
                           href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('alternatif.*') ? 'active' : '' }}"
                           href="{{ route('alternatif.index') }}">
                            Alternatif
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('kriteria.*') ? 'active' : '' }}"
                           href="{{ route('kriteria.index') }}">
                            Kriteria
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('naive-bayes.*') ? 'active' : '' }}"
                           href="{{ route('naive-bayes.hitung') }}">
                            Hitung Naive Bayes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('hasil.*') ? 'active' : '' }}"
                           href="{{ route('hasil.index') }}">
                            Hasil SPK
                        </a>
                    </li>
                </ul>

                <!-- USER -->
                <div class="mt-4 p-3 user-box">
                    <small class="text-muted">Logged in as</small>
                    <p class="mb-2 fw-semibold">{{ Auth::user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary w-100">Logout</button>
                    </form>
                </div>

            </div>
        </nav>

        <!-- CONTENT -->
        <main class="col-md-9 ms-sm-auto col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h4 page-title">@yield('title')</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
