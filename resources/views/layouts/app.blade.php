<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StockSense') — Inventory Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand:        #0f4c81;
            --brand-light:  #1a6bb5;
            --brand-dark:   #0a3660;
            --accent:       #00c896;
            --accent-light: #00e6b0;
            --surface:      #ffffff;
            --surface2:     #f7f9fc;
            --border:       rgba(15,76,129,0.10);
            --text1:        #0d1b2a;
            --text2:        #4a6380;
            --text3:        #8fa4bc;
            --shadow-sm:    0 1px 4px rgba(15,76,129,0.07), 0 2px 12px rgba(15,76,129,0.05);
            --shadow-md:    0 4px 16px rgba(15,76,129,0.10), 0 2px 6px rgba(15,76,129,0.06);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface2);
            color: var(--text1);
            min-height: 100vh;
        }

        /* ── NAVBAR ─────────────────────────────────────── */
        .navbar {
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 60%, var(--brand-light) 100%) !important;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 0;
        }
        .navbar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 21px;
            color: #fff !important;
            letter-spacing: -0.3px;
        }
        .nav-link {
            color: rgba(255,255,255,0.72) !important;
            font-size: 14px;
            font-weight: 500;
            padding: 20px 14px !important;
            transition: color 0.2s, background 0.2s;
            border-bottom: 2px solid transparent;
        }
        .nav-link:hover  { color: #fff !important; background: rgba(255,255,255,0.05); }
        .nav-link.active { color: var(--accent) !important; border-bottom-color: var(--accent); }
        .navbar-toggler { border-color: rgba(255,255,255,0.3); }
        .navbar-toggler-icon { filter: invert(1); }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert {
            border: none; border-radius: 12px; font-size: 14px;
            box-shadow: var(--shadow-sm);
        }
        .alert-success { background: #ecfdf5; color: #065f46; }
        .alert-danger  { background: #fef2f2; color: #991b1b; }

        /* ── CARDS ──────────────────────────────────────── */
        .card {
            border-radius: 16px !important;
            border: 1px solid var(--border) !important;
            box-shadow: var(--shadow-sm);
        }

        /* ── FORMS ──────────────────────────────────────── */
        .form-control, .form-select {
            border-radius: 10px !important;
            border: 1.5px solid #e2e8f0;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(15,76,129,0.10);
        }

        /* ── BUTTONS ─────────────────────────────────────── */
        .btn { font-weight: 500; transition: all 0.2s; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-light); border-color: var(--brand-light); transform: translateY(-1px); }

        /* ── PAGINATION ──────────────────────────────────── */
        /* Reset any Bootstrap icon bleed and style cleanly */
        .pagination {
            gap: 4px;
            margin-bottom: 0;
            align-items: center;
        }
        .pagination .page-item .page-link {
            border-radius: 9px !important;
            border: 1.5px solid var(--border);
            color: var(--brand);
            font-size: 13px;
            font-weight: 500;
            padding: 6px 13px;
            line-height: 1.4;
            background: var(--surface);
            transition: all 0.18s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
        }
        .pagination .page-item .page-link:hover {
            background: rgba(15,76,129,0.07);
            border-color: rgba(15,76,129,0.25);
            color: var(--brand-dark);
            transform: translateY(-1px);
        }
        .pagination .page-item.active .page-link {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            box-shadow: 0 3px 10px rgba(15,76,129,0.3);
        }
        .pagination .page-item.disabled .page-link {
            color: var(--text3);
            background: var(--surface2);
            border-color: var(--border);
            cursor: not-allowed;
            transform: none;
        }
        /* Pagination wrapper text */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 0 4px;
        }
        .pagination-info {
            font-size: 13px;
            color: var(--text2);
        }

        /* ── BADGE ACCENT ────────────────────────────────── */
        .badge-accent { background: var(--accent); color: var(--brand-dark); font-weight: 700; }

        /* ── SCROLLBAR ───────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(15,76,129,0.2); }

        /* ── UTILITIES ───────────────────────────────────── */
        .min-w-0 { min-width: 0; }
        .fw-600   { font-weight: 600; }
        .fw-700   { font-weight: 700; }
        .fw-800   { font-weight: 800; }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <span style="background:linear-gradient(135deg,var(--accent),var(--accent-light));border-radius:8px;padding:3px 8px;font-size:16px;">📦</span>
            Stock<span style="color:var(--accent);">Sense</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2-fill me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-box-seam me-1"></i>Products
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        <i class="bi bi-tag me-1"></i>Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}" href="{{ route('ai.assistant') }}">
                        <i class="bi bi-robot me-1"></i>AI Assistant
                        <span class="badge badge-accent ms-1" style="font-size:10px;padding:2px 8px;border-radius:20px;">Live</span>
                    </a>
                </li>
            </ul>
            <a href="{{ route('ai.assistant') }}" class="btn btn-sm d-flex align-items-center gap-2 my-2 my-lg-0"
               style="background:var(--accent);color:var(--brand-dark);font-weight:700;border-radius:20px;padding:7px 18px;border:none;box-shadow:0 3px 12px rgba(0,200,150,0.35);">
                <i class="bi bi-chat-dots-fill"></i>Ask Aria
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
