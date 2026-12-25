<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Perpustakaan') | SDN 1 Bantar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy: #1E3A5F;
            --navy-soft: #2B4C7E;
            --forest: #2D6A4F;
            --forest-bg: #E6F4EC;
            --cream: #FAF8F5;
            --surface: #FFFFFF;
            --border: #E8E1D5;
            --text: #1E293B;
            --muted: #64748B;
            --radius: 16px;
            --radius-sm: 11px;
            --shadow-sm: 0 2px 8px rgba(30, 58, 95, 0.05);
            --shadow: 0 8px 24px -6px rgba(30, 58, 95, 0.09);
        }

        html { height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            font-size: 14.5px;
        }

        /* ── Simple Top Navbar ── */
        .portal-nav {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .portal-nav-inner {
            max-width: 1160px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .portal-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--navy);
        }

        .portal-logo {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--navy);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(30, 58, 95, 0.18);
        }

        .portal-brand-text strong {
            display: block;
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.15;
            color: var(--navy);
        }

        .portal-brand-text span {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
        }

        .portal-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .portal-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--muted);
            transition: background 0.15s ease, color 0.15s ease;
        }

        .portal-link:hover {
            background: #F1EDE5;
            color: var(--navy);
        }

        .portal-link.active {
            background: var(--navy);
            color: #FFFFFF;
        }

        .portal-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .portal-user-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .portal-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--cream);
            border: 1px solid var(--border);
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
        }

        .portal-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #E8F0FA;
            color: var(--navy);
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .portal-user-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .role-pill.siswa {
            background: #E0F2FE;
            color: #0369A1;
        }

        .role-pill.guru {
            background: #FEF3C7;
            color: #B45309;
        }

        .portal-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid #F3D4D7;
            background: #FFF5F5;
            color: #B91C1C;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .portal-logout-btn:hover {
            background: #FEE2E2;
            border-color: #FCA5A5;
        }

        .portal-logout-btn svg {
            width: 16px;
            height: 16px;
        }

        /* ── Main Container ── */
        .portal-main {
            flex: 1;
            width: 100%;
            max-width: 1160px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }

        .portal-flash {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .portal-flash.success { background: #E6F4EC; color: #1B5E3F; border-color: #B7E4C7; }
        .portal-flash.error { background: #FEF2F2; color: #B91C1C; border-color: #FECACA; }
        .portal-flash.info { background: #EFF6FF; color: #1E40AF; border-color: #BFDBFE; }

        /* Shared utility styles for portal pages */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .badge-success { background: #E6F4EC; color: #1B5E3F; }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .badge-danger { background: #FEE2E2; color: #B91C1C; }
        .badge-info { background: #E0F2FE; color: #0369A1; }
        .badge-neutral { background: #F1F5F9; color: #475569; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            border: none;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, filter 0.15s ease;
        }
        .btn:hover { filter: brightness(0.95); }
        .btn-primary { background: var(--navy); color: #FFFFFF; }
        .btn-light { background: #F1EDE5; color: var(--navy); }
        .btn-sm { padding: 6px 12px; font-size: 12.5px; }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
        }
        .pagination a, .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: var(--text);
            background: var(--surface);
        }
        .pagination a:hover {
            background: #EEF3FA;
            border-color: var(--navy);
            color: var(--navy);
        }
        .pagination span[aria-current="page"] {
            background: var(--navy);
            border-color: var(--navy);
            color: #FFFFFF;
        }
        .pagination span.disabled {
            color: #94A3B8;
            pointer-events: none;
        }

        @media (max-width: 820px) {
            .portal-nav-inner { padding: 12px 16px; }
            .portal-menu {
                order: 3;
                width: 100%;
                padding-top: 8px;
                border-top: 1px solid #F1EDE5;
            }
            .portal-link { flex: 1; justify-content: center; }
            .portal-main { padding: 20px 16px 36px; }
        }

        @media (max-width: 480px) {
            .portal-user-name { display: none; }
            .portal-user-pill { padding: 4px 9px 4px 4px; }
            .portal-logout-label { display: none; }
            .portal-logout-btn { padding: 8px 10px; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $portalUser = auth()->user();
    $displayName = $portalUser?->name ?: ($portalUser?->username ?? 'Anggota');
    $userRole = $portalUser?->role ?? 'siswa';
@endphp

<header class="portal-nav">
    <div class="portal-nav-inner">
        <a href="{{ route('katalog.index') }}" class="portal-brand">
            <div class="portal-logo" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div class="portal-brand-text">
                <strong>Perpustakaan</strong>
                <span>SD Negeri 1 Bantar</span>
            </div>
        </a>

        <nav class="portal-menu" aria-label="Menu Portal Anggota">
            <a href="{{ route('katalog.index') }}" class="portal-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span>Katalog Buku</span>
            </a>
            <a href="{{ route('riwayat.index') }}" class="portal-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Transaksi</span>
            </a>
        </nav>

        <div class="portal-user-area">
            <div class="portal-user-pill">
                <div class="portal-avatar">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
                <span class="portal-user-name">{{ $displayName }}</span>
                <span class="role-pill {{ $userRole === 'guru' ? 'guru' : 'siswa' }}">
                    {{ ucfirst($userRole) }}
                </span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="portal-logout-btn" title="Keluar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="portal-logout-label">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="portal-main">
    @if (session('success'))<div class="portal-flash success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="portal-flash error">{{ session('error') }}</div>@endif
    @if (session('info'))<div class="portal-flash info">{{ session('info') }}</div>@endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
