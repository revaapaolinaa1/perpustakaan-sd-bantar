<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan SD Negeri 1 Bantar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #243047;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #173b70;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #ffffff;
            color: #173b70;
            display: grid;
            place-items: center;
            font-size: 25px;
        }

        .brand h2 {
            font-size: 16px;
            line-height: 1.5;
        }

        .brand p {
            color: #d4e3fa;
            font-size: 11px;
            margin-top: 3px;
        }

        .menu-title {
            color: #b9cce8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 24px 12px 12px;
        }

        .menu a {
            display: block;
            color: #e5edfa;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2e5790;
            color: white;
        }

        .sidebar-bottom {
            margin-top: 45px;
            border-top: 1px solid #45638c;
            padding-top: 20px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #244b80;
            color: white;
            padding: 13px;
            border-radius: 9px;
            font-size: 14px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #365f96;
        }

        /* Konten utama */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .topbar p {
            color: #778399;
            font-size: 14px;
        }

        .profile {
            background: white;
            border: 1px solid #e6ebf2;
            padding: 12px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dce9ff;
            color: #173b70;
            font-weight: bold;
        }

        .profile strong {
            font-size: 13px;
        }

        .profile small {
            display: block;
            margin-top: 4px;
            color: #778399;
        }

        .welcome {
            background: linear-gradient(120deg, #1d4d88, #397ac1);
            color: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.7;
            color: #e3edfc;
            max-width: 600px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-size: 18px;
        }

        .section-heading span {
            font-size: 12px;
            color: #7c8799;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 14px;
            padding: 22px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .blue { background: #e5efff; }
        .green { background: #e0f7ec; }
        .orange { background: #fff0d9; }
        .purple { background: #eee7ff; }

        .stat-card p {
            color: #778399;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .stat-card h3 {
            font-size: 26px;
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 14px;
            padding: 22px;
        }

        .panel h2 {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .activity {
            display: flex;
            gap: 13px;
            align-items: flex-start;
            padding: 15px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .activity:last-child {
            border-bottom: none;
        }

        .activity-icon {
            background: #e8f0ff;
            padding: 10px;
            border-radius: 10px;
        }

        .activity strong {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .activity p {
            font-size: 12px;
            color: #7b8798;
            line-height: 1.5;
        }

        .quick-link {
            display: block;
            color: #294d7e;
            text-decoration: none;
            background: #f5f8fd;
            border: 1px solid #e7edf6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .quick-link:hover {
            background: #eaf1fc;
        }

        footer {
            margin-top: 28px;
            text-align: center;
            color: #8a94a5;
            font-size: 12px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 420px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">📚</div>
            <div>
                <h2>Perpustakaan</h2>
                <p>SD Negeri 1 Bantar</p>
            </div>
        </div>

        <p class="menu-title">Menu Utama</p>
        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="active">▦ &nbsp; Dashboard</a>
            <a href="{{ route('buku.index') }}">📚 &nbsp; Data Buku</a>
            <a href="{{ route('kategori.index') }}">🏷️ &nbsp; Kategori Buku</a>
            <a href="{{ route('anggota.index') }}">👥 &nbsp; Data Anggota</a>
            <a href="{{ route('peminjaman.index') }}">📖 &nbsp; Peminjaman</a>
            <a href="{{ route('pengembalian.index') }}">↩️ &nbsp; Pengembalian</a>
            <a href="{{ route('laporan.index') }}">📊 &nbsp; Laporan</a>
        </nav>

        <p class="menu-title">Pengaturan</p>
        <nav class="menu">
            <a href="{{ route('akun.pengaturan') }}">⚙️ &nbsp; Pengaturan Akun</a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">
                    ↪ &nbsp; Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan informasi perpustakaan sekolah.</p>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr($nama, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ $nama }}</strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <section class="welcome">
            <h2>Selamat datang, {{ $nama }}! 👋</h2>
            <p>
                Selamat datang di Sistem Informasi Perpustakaan
                SD Negeri 1 Bantar. Kelola data buku, anggota,
                peminjaman, dan pengembalian dengan lebih mudah.
            </p>
        </section>

        <div class="section-heading">
            <h2>Ringkasan Perpustakaan</h2>
            <span>Data contoh sementara</span>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-icon blue">📚</div>
                <p>Total Buku</p>
                <h3>16</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">👥</div>
                <p>Total Anggota</p>
                <h3>0</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">📖</div>
                <p>Sedang Dipinjam</p>
                <h3>0</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">↩️</div>
                <p>Pengembalian Hari Ini</p>
                <h3>0</h3>
            </div>
        </section>

        <div class="bottom-grid">
            <section class="panel">
                <h2>Aktivitas Terbaru</h2>

                <div class="activity">
                    <div class="activity-icon">📚</div>
                    <div>
                        <strong>Data buku telah disiapkan</strong>
                        <p>Data awal buku sudah dimasukkan ke sistem.</p>
                    </div>
                </div>

                <div class="activity">
                    <div class="activity-icon">🏷️</div>
                    <div>
                        <strong>Kategori buku tersedia</strong>
                        <p>Kategori awal sudah disiapkan untuk pengelompokan buku.</p>
                    </div>
                </div>

                <div class="activity">
                    <div class="activity-icon">🔐</div>
                    <div>
                        <strong>Login berhasil</strong>
                        <p>Anda masuk ke sistem sebagai {{ $nama }}.</p>
                    </div>
                </div>
            </section>

            <section class="panel">
                <h2>Akses Cepat</h2>

                <a class="quick-link" href="{{ route('buku.index') }}">
                    📚 &nbsp; Kelola Data Buku
                </a>

                <a class="quick-link" href="{{ route('anggota.index') }}">
                    👥 &nbsp; Kelola Data Anggota
                </a>

                <a class="quick-link" href="{{ route('peminjaman.index') }}">
                    📖 &nbsp; Catat Peminjaman Buku
                </a>

                <a class="quick-link" href="{{ route('laporan.index') }}">
                    📊 &nbsp; Lihat Laporan Perpustakaan
                </a>
            </section>
        </div>

        <footer>
            © {{ date('Y') }} Sistem Informasi Perpustakaan SD Negeri 1 Bantar
        </footer>
    </main>

</div>
</body>
</html>