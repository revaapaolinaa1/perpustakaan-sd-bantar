@php
    $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
    $hariIndo = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ][$nowWib->dayOfWeekIso];

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ][$nowWib->month];

    $tanggalHariIni = sprintf('%s, %02d %s %d', $hariIndo, $nowWib->day, $bulanIndo, $nowWib->year);

    if ($nowWib->dayOfWeekIso <= 4) {
        $jamLayanan = '07.30 – 13.30 WIB';
        $isBuka = $nowWib->betweenIncluded($nowWib->copy()->setTime(7, 30), $nowWib->copy()->setTime(13, 30));
    } elseif ($nowWib->dayOfWeekIso === 5) {
        $jamLayanan = '07.30 – 11.00 WIB';
        $isBuka = $nowWib->betweenIncluded($nowWib->copy()->setTime(7, 30), $nowWib->copy()->setTime(11, 0));
    } else {
        $jamLayanan = 'Libur Sekolah';
        $isBuka = false;
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1E3A5F">
    <title>Login Petugas | Perpustakaan SD Negeri 1 Bantar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-cream: #FAF8F5;
            --bg-warm: #F3EFE7;
            --surface: #FFFDF9;
            --navy: #1E3A5F;
            --navy-deep: #142843;
            --navy-soft: rgba(30, 58, 95, 0.10);
            --forest: #2D6A4F;
            --forest-soft: #E9F5EE;
            --ochre: #D97706;
            --ink: #1F2937;
            --muted: #5C6672;
            --muted-light: #8A939E;
            --border: #E6DFD3;
            --danger: #B42318;
            --danger-bg: #FEF3F2;
            --danger-border: #FECDCA;
            --radius-lg: 22px;
            --radius-sm: 10px;
            --transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 28px;
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-cream);
            background-image:
                radial-gradient(circle at 12% 14%, rgba(30, 58, 95, 0.06) 0%, transparent 38%),
                radial-gradient(circle at 88% 85%, rgba(45, 106, 79, 0.06) 0%, transparent 40%),
                radial-gradient(#E3DACB 1px, transparent 1px);
            background-size: auto, auto, 24px 24px;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, .font-display {
            font-family: 'Nunito', 'Plus Jakarta Sans', sans-serif;
        }

        button, input {
            font: inherit;
        }

        .login-shell {
            width: min(980px, 100%);
            min-height: 580px;
            display: grid;
            grid-template-columns: 0.92fr 1.08fr;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: 0 24px 60px -18px rgba(30, 58, 95, 0.18);
        }

        /* ── LEFT PANEL (NAVY) ─────────────────────────────── */
        .welcome-panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 36px 34px 28px;
            color: #ffffff;
            background: linear-gradient(155deg, #1E3A5F 0%, #173050 62%, #11243D 100%);
        }

        .welcome-panel::before,
        .welcome-panel::after {
            content: "";
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.10);
            pointer-events: none;
        }

        .welcome-panel::before {
            width: 320px;
            height: 320px;
            right: -175px;
            top: 90px;
        }

        .welcome-panel::after {
            width: 220px;
            height: 220px;
            right: -125px;
            top: 140px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.20);
            color: #ffffff;
        }

        .brand-mark svg {
            width: 22px;
            height: 22px;
        }

        .brand-name {
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.2px;
            line-height: 1.15;
        }

        .brand-subtitle {
            margin-top: 2px;
            color: rgba(255, 255, 255, 0.74);
            font-size: 12px;
            font-weight: 500;
        }

        .welcome-middle {
            margin: 32px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.11);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #E2EEFB;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #6EE7B7;
        }

        .welcome-middle h1 {
            margin: 16px 0 14px;
            font-size: clamp(25px, 2.7vw, 31px);
            font-weight: 900;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .quote-card {
            margin-top: 18px;
            padding: 14px 16px;
            border-left: 3px solid #FBBF24;
            border-radius: 0 12px 12px 0;
            background: rgba(255, 255, 255, 0.08);
        }

        .quote-text {
            margin: 0;
            font-size: 13px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.90);
            font-style: italic;
        }

        .service-info-box {
            background: rgba(15, 31, 53, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .service-info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
        }

        .service-label {
            color: rgba(255, 255, 255, 0.68);
            font-weight: 500;
        }

        .service-val {
            color: #ffffff;
            font-weight: 700;
            text-align: right;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-chip.open {
            background: rgba(110, 231, 183, 0.18);
            color: #A7F3D0;
        }

        .status-chip.closed {
            background: rgba(251, 191, 36, 0.18);
            color: #FDE68A;
        }

        .panel-footer {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: rgba(255, 255, 255, 0.58);
            font-size: 11px;
        }

        /* ── RIGHT PANEL (FORM) ────────────────────────────── */
        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 36px 48px 40px;
            background: var(--surface);
        }

        .form-content {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .form-top-nav {
            margin-bottom: 24px;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--bg-cream);
            color: var(--navy);
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
        }

        .back-home-link:hover {
            background: var(--bg-warm);
            border-color: var(--navy);
            transform: translateX(-2px);
        }

        .mobile-brand {
            display: none;
        }

        .form-kicker {
            color: var(--forest);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .form-content h2 {
            margin: 8px 0 6px;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: var(--navy);
        }

        .form-intro {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 13.5px;
            line-height: 1.6;
        }

        .error-box {
            margin: 0 0 20px;
            padding: 12px 14px;
            border: 1px solid var(--danger-border);
            border-radius: var(--radius-sm);
            background: var(--danger-bg);
            color: var(--danger);
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .error-box svg {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            margin-top: 1px;
        }

        .error-box p {
            margin: 0;
            font-weight: 600;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
        }

        .input-wrap {
            height: 48px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px 0 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-wrap:focus-within {
            border-color: var(--navy);
            box-shadow: 0 0 0 3.5px var(--navy-soft);
        }

        .input-icon {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            color: var(--muted-light);
            transition: color 0.2s ease;
        }

        .input-wrap:focus-within .input-icon {
            color: var(--navy);
        }

        .input-wrap input {
            width: 100%;
            min-width: 0;
            height: 100%;
            padding: 0;
            border: 0;
            outline: 0;
            color: var(--ink);
            background: transparent;
            font-size: 13.5px;
            font-weight: 500;
        }

        .input-wrap input::placeholder {
            color: var(--muted-light);
            font-weight: 400;
        }

        .toggle-password {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            transition: var(--transition);
        }

        .toggle-password:hover {
            background: var(--bg-warm);
            color: var(--navy);
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .toggle-password .icon-eye-off {
            display: none;
        }

        .toggle-password.is-visible .icon-eye {
            display: none;
        }

        .toggle-password.is-visible .icon-eye-off {
            display: block;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 4px 0 22px;
            font-size: 12.5px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-weight: 500;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--navy);
            cursor: pointer;
        }

        .help-text {
            color: var(--forest);
            font-weight: 700;
            font-size: 12px;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: var(--radius-sm);
            background: var(--navy);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px -6px rgba(30, 58, 95, 0.35);
            transition: var(--transition);
        }

        .submit-button:hover {
            background: var(--navy-deep);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -6px rgba(30, 58, 95, 0.42);
        }

        .submit-button:focus-visible,
        .toggle-password:focus-visible,
        .back-home-link:focus-visible {
            outline: 3px solid rgba(30, 58, 95, 0.25);
            outline-offset: 2px;
        }

        .submit-arrow {
            font-size: 17px;
            line-height: 1;
            transition: transform 0.2s ease;
        }

        .submit-button:hover .submit-arrow {
            transform: translateX(3px);
        }

        .security-note {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 24px;
            color: var(--muted);
            font-size: 11.5px;
            line-height: 1.5;
            text-align: center;
        }

        .security-note svg {
            width: 15px;
            height: 15px;
            flex: 0 0 15px;
            color: var(--forest);
        }

        @media (max-width: 820px) {
            body {
                padding: 18px;
            }
            .login-shell {
                max-width: 480px;
                min-height: 0;
                grid-template-columns: 1fr;
            }
            .welcome-panel {
                display: none;
            }
            .form-panel {
                padding: 28px 26px 30px;
            }
            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 18px;
                padding-bottom: 14px;
                border-bottom: 1px solid var(--border);
                font-family: 'Nunito', sans-serif;
                font-size: 14px;
                font-weight: 800;
                color: var(--navy);
            }
            .mobile-brand .brand-mark {
                width: 36px;
                height: 36px;
                flex-basis: 36px;
                border-radius: 10px;
                color: #ffffff;
                background: var(--navy);
                border: none;
            }
            .form-content h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 12px;
            }
            .form-panel {
                padding: 22px 18px 24px;
            }
            .form-options {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        {{-- PANEL KIRI: IDENTITAS, KUTIPAN LITERASI & INFO LAYANAN DINAMIS --}}
        <section class="welcome-panel" aria-label="Informasi perpustakaan">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                        <path d="M4 5.5v16M8 7h8M8 11h8"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-name">Perpustakaan</div>
                    <div class="brand-subtitle">SD Negeri 1 Bantar</div>
                </div>
            </div>

            <div class="welcome-middle">
                <span class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Portal Pengelola Sekolah
                </span>
                <h1>Kelola Literasi &amp; Koleksi Sekolah</h1>

                <div class="quote-card">
                    <p class="quote-text">
                        &ldquo;Buku adalah jembatan menuju mimpi-mimpi besar. Setiap catatan peminjaman yang rapi menjaga semangat membaca seluruh siswa.&rdquo;
                    </p>
                </div>
            </div>

            <div>
                <div class="service-info-box">
                    <div class="service-info-row">
                        <span class="service-label">Hari ini</span>
                        <span class="service-val">{{ $tanggalHariIni }}</span>
                    </div>
                    <div class="service-info-row">
                        <span class="service-label">Jam Layanan</span>
                        <span class="service-val">{{ $jamLayanan }}</span>
                    </div>
                    <div class="service-info-row">
                        <span class="service-label">Status Ruang Baca</span>
                        <span class="status-chip {{ $isBuka ? 'open' : 'closed' }}">
                            {{ $isBuka ? 'Sedang Buka' : 'Di Luar Jam Layanan' }}
                        </span>
                    </div>
                </div>

                <div class="panel-footer">
                    <span>&copy; {{ date('Y') }} SDN 1 Bantar</span>
                    <span>Kecamatan Jatilawang</span>
                </div>
            </div>
        </section>

        {{-- PANEL KANAN: FORM LOGIN PETUGAS --}}
        <section class="form-panel" aria-labelledby="login-title">
            <div class="form-content">
                <div class="form-top-nav">
                    <a href="{{ route('home') }}" class="back-home-link">
                        &larr; Kembali ke Beranda / Katalog
                    </a>
                </div>

                <div class="mobile-brand">
                    <div class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                            <path d="M4 5.5v16M8 7h8M8 11h8"/>
                        </svg>
                    </div>
                    <span>Perpustakaan SD Negeri 1 Bantar</span>
                </div>

                <div class="form-kicker">Login Petugas</div>
                <h2 id="login-title">Masuk ke Dashboard</h2>
                <p class="form-intro">Silakan masukkan username dan password petugas untuk mengelola buku, anggota, serta transaksi peminjaman.</p>

                @if ($errors->any())
                    <div class="error-box" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.authenticate') }}" autocomplete="off">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value=""
                                placeholder="Masukkan username petugas"
                                autocomplete="off"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                value=""
                                placeholder="Masukkan password"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                title="Lihat / sembunyikan password"
                            >
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                                    <line x1="1" y1="1" x2="23" y2="23"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat saya</span>
                        </label>
                        <span class="help-text">Portal Admin, Petugas, Guru &amp; Siswa</span>
                    </div>

                    <button type="submit" class="submit-button">
                        <span>Masuk ke Dashboard</span>
                        <span class="submit-arrow" aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>Masuk sesuai akun Admin, Petugas, Guru, atau Siswa Perpustakaan SD Negeri 1 Bantar.</span>
                </div>
            </div>
        </section>
    </main>

    <script>
        const passwordField = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        if (passwordField && togglePassword) {
            togglePassword.addEventListener('click', function () {
                const showPassword = passwordField.type === 'password';
                passwordField.type = showPassword ? 'text' : 'password';
                togglePassword.classList.toggle('is-visible', showPassword);
                togglePassword.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
                togglePassword.setAttribute('aria-pressed', String(showPassword));
            });
        }
    </script>
</body>
</html>
