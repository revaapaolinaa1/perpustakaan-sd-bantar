<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Perpustakaan SDN 1 Bantar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy: #1a3a5c; --navy-mid: #234e7a; --navy-light: #2d6399;
            --accent: #3b7dd8; --accent-light: #ebf2fd;
            --bg: #f3f5f9; --surface: #ffffff; --border: #e4e9f0;
            --text: #1e2d40; --text-muted: #6b7a91; --text-light: #9aa5b8;
            --success: #1a8a50; --success-bg: #e6f5ed;
            --warning: #9a6200; --warning-bg: #fff7e0;
            --danger: #b52a3a; --danger-bg: #fff0f0;
            --info: #1a63b5; --info-bg: #e8f0fb;
            --radius: 12px; --radius-sm: 8px;
            --shadow: 0 1px 4px rgba(30,45,64,.06), 0 4px 16px rgba(30,45,64,.07);
            --shadow-sm: 0 1px 3px rgba(30,45,64,.05);
        }
        html { height: 100%; }
        body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; font-size: 14px; line-height: 1.5; }
        .app-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 248px; background: var(--navy); display: flex; flex-direction: column; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }
        .sidebar-header { padding: 24px 20px 20px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo { width: 42px; height: 42px; border-radius: 10px; background: rgba(255,255,255,.12); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; border: 1px solid rgba(255,255,255,.15); }
        .brand-text h1 { font-size: 14px; font-weight: 700; color: #fff; line-height: 1.3; }
        .brand-text p { font-size: 11px; color: rgba(255,255,255,.55); margin-top: 2px; }
        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section { margin-bottom: 8px; }
        .nav-section-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,.38); padding: 0 10px; margin: 16px 0 6px; display: block; }
        .nav-link { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); color: rgba(255,255,255,.72); text-decoration: none; font-size: 13.5px; font-weight: 500; transition: background .15s, color .15s; margin-bottom: 2px; }
        .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .nav-link.active { background: rgba(255,255,255,.14); color: #fff; }
        .nav-link svg { width: 17px; height: 17px; flex-shrink: 0; opacity: .85; }
        .sidebar-footer { padding: 14px 12px; border-top: 1px solid rgba(255,255,255,.08); }
        .logout-btn { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: var(--radius-sm); color: rgba(255,255,255,.72); font-size: 13.5px; font-weight: 500; cursor: pointer; transition: background .15s, color .15s; font-family: inherit; }
        .logout-btn:hover { background: rgba(220,50,50,.2); border-color: rgba(220,50,50,.3); color: #ff9999; }
        .logout-btn svg { width: 17px; height: 17px; flex-shrink: 0; }
        .main-content { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 0 28px; height: 60px; display: flex; align-items: center; justify-content: space-between; gap: 16px; position: sticky; top: 0; z-index: 10; }
        .topbar-left h2 { font-size: 16px; font-weight: 600; color: var(--text); }
        .topbar-left p { font-size: 12px; color: var(--text-muted); margin-top: 1px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .profile-chip { display: flex; align-items: center; gap: 10px; background: var(--bg); border: 1px solid var(--border); padding: 7px 14px 7px 8px; border-radius: 50px; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--accent-light); color: var(--accent); font-weight: 700; font-size: 13px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .profile-chip .pname { font-size: 13px; font-weight: 600; color: var(--text); }
        .profile-chip .prole { font-size: 11px; color: var(--text-muted); }
        .page-body { padding: 24px 28px 32px; flex: 1; }
        .flash { padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 18px; font-size: 13px; border-left: 3px solid; }
        .flash.success { background: var(--success-bg); color: var(--success); border-color: var(--success); }
        .flash.error { background: var(--danger-bg); color: var(--danger); border-color: var(--danger); }
        .flash.info { background: var(--info-bg); color: var(--info); border-color: var(--info); }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: var(--radius-sm); border: none; font-size: 13px; font-weight: 600; font-family: inherit; cursor: pointer; text-decoration: none; transition: filter .15s; }
        .btn:hover { filter: brightness(.93); }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-light { background: var(--accent-light); color: var(--accent); }
        .btn-success { background: var(--success-bg); color: var(--success); }
        .btn-danger { background: var(--danger-bg); color: var(--danger); }
        .btn-warning { background: var(--warning-bg); color: var(--warning); }
        .btn-sm { padding: 6px 11px; font-size: 12px; }
        .input, .select, textarea.input { font-family: inherit; font-size: 13px; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 9px 12px; background: var(--surface); color: var(--text); width: 100%; transition: border-color .15s, box-shadow .15s; }
        .input:focus, .select:focus, textarea.input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(59,125,216,.12); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { text-align: left; padding: 11px 14px; background: var(--bg); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--text-muted); border-bottom: 1px solid var(--border); }
        td { padding: 13px 14px; border-bottom: 1px solid var(--border); font-size: 13px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafbfe; }
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: var(--warning-bg); color: var(--warning); }
        .badge-danger { background: var(--danger-bg); color: var(--danger); }
        .badge-info { background: var(--info-bg); color: var(--info); }
        .badge-neutral { background: var(--bg); color: var(--text-muted); border: 1px solid var(--border); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .field label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: var(--text); }
        .field .hint { font-size: 11.5px; color: var(--text-muted); margin-top: 5px; }
        .field .err { font-size: 11.5px; color: var(--danger); margin-top: 5px; }
        .field-full { grid-column: 1 / -1; }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
        .empty-state { text-align: center; padding: 48px 16px; }
        .empty-state .icon { font-size: 36px; margin-bottom: 12px; }
        .empty-state strong { display: block; font-size: 15px; margin-bottom: 6px; }
        .empty-state p { font-size: 13px; color: var(--text-muted); }
        .pagination { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 18px; }
        .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: var(--radius-sm); border: 1px solid var(--border); font-size: 13px; text-decoration: none; color: var(--text); background: var(--surface); transition: background .12s; }
        .pagination a:hover { background: var(--accent-light); border-color: var(--accent); color: var(--accent); }
        .pagination span[aria-current="page"] { background: var(--accent); border-color: var(--accent); color: #fff; }
        .pagination span.disabled { color: var(--text-light); pointer-events: none; }
        /* ── Compatibility classes (used by existing buku views) ── */
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; margin-bottom: 20px; box-shadow: var(--shadow-sm); }
        .muted { color: var(--text-muted); font-size: 12px; margin-top: 3px; }
        .book-title { font-weight: 600; color: var(--text); }
        .stock { display: inline-flex; align-items: center; border-radius: 99px; padding: 3px 9px; background: var(--success-bg); color: var(--success); font-size: 11px; font-weight: 600; }
        .stock.empty { background: var(--warning-bg); color: var(--warning); }
        .actions { display: flex; align-items: center; gap: 7px; }
        .search-form { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-edit { background: var(--warning-bg); color: var(--warning); padding: 6px 10px; }
        .btn-delete { background: var(--danger-bg); color: var(--danger); padding: 6px 10px; }
        @media (max-width: 900px) { .sidebar { width: 220px; } .page-body { padding: 18px 18px 28px; } .topbar { padding: 0 18px; } }

        @media (max-width: 720px) { .app-layout { flex-direction: column; } .sidebar { width: 100%; height: auto; position: static; } .sidebar-nav { overflow: visible; } .nav-link { padding: 9px 10px; } .page-body { padding: 16px 14px 24px; } .topbar { padding: 0 14px; } .form-grid { grid-template-columns: 1fr; } .field-full { grid-column: auto; } }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        @php
            $authUser = auth()->user();
            $isStaffUser = $authUser && in_array($authUser->role, ['admin', 'petugas'], true);
            $brandRoute = $isStaffUser ? route('dashboard') : route('katalog.index');
        @endphp
        <div class="sidebar-header">
            <a href="{{ $brandRoute }}" class="brand">
                <div class="brand-logo" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width: 22px; height: 22px; color: #ffffff;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="brand-text">
                    <h1>Perpustakaan</h1>
                    <p>SDN 1 Bantar</p>
                </div>
            </a>
        </div>
        <nav class="sidebar-nav">
            @if($isStaffUser)
                <div class="nav-section">
                    <span class="nav-section-label">Menu Utama</span>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('katalog.index') }}" class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Katalog &amp; Pencarian
                    </a>
                    <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*', 'books.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Data Buku
                    </a>
                    <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                        Kategori Buku
                    </a>
                    <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Data Anggota
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Peminjaman
                    </a>
                    <a href="{{ route('pengembalian.index') }}" class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                        Pengembalian
                    </a>
                    <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Riwayat Transaksi
                    </a>
                    <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Laporan
                    </a>
                </div>
                <div class="nav-section">
                    <span class="nav-section-label">Pengaturan</span>
                    <a href="{{ route('akun.pengaturan') }}" class="nav-link {{ request()->routeIs('akun.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $authUser->role === 'admin' ? 'Pengaturan & Akses' : 'Pengaturan Akun' }}
                    </a>
                </div>
            @else
                <div class="nav-section">
                    <span class="nav-section-label">Menu Anggota</span>
                    <a href="{{ route('katalog.index') }}" class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Katalog &amp; Pencarian Buku
                    </a>
                    <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Riwayat Transaksi Saya
                    </a>
                    <a href="{{ route('home') }}" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Halaman Depan
                    </a>
                </div>
            @endif
        </nav>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>
    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <h2>@yield('page-heading', 'Dashboard')</h2>
                <p>@yield('page-description', 'Sistem Informasi Perpustakaan SDN 1 Bantar')</p>
            </div>
            <div class="topbar-right">
                <div class="profile-chip">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username ?? 'A', 0, 1)) }}</div>
                    <div>
                        <div class="pname">{{ auth()->user()->name ?? auth()->user()->username ?? 'Administrator' }}</div>
                        <div class="prole">{{ ucfirst(auth()->user()->role ?? 'Petugas') }}</div>
                    </div>
                </div>
            </div>
        </header>
        <div class="page-body">
            @if (session('success'))<div class="flash success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="flash error">{{ session('error') }}</div>@endif
            @if (session('info'))<div class="flash info">{{ session('info') }}</div>@endif
            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
