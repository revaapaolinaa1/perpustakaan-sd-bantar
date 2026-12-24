<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jelajahi koleksi buku dan kegiatan membaca di Perpustakaan SD Negeri 1 Bantar.">
    <title>Perpustakaan SD Negeri 1 Bantar</title>

    <style>
        :root {
            color-scheme: light;
            --blue-900: #123b70;
            --blue-800: #174d8c;
            --blue-700: #2264a9;
            --blue-600: #347bc1;
            --blue-100: #e8f3ff;
            --blue-50: #f4f9ff;
            --ink: #20334b;
            --muted: #718198;
            --white: #fff;
            --shadow: 0 14px 38px rgba(35, 77, 120, .09);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--white);
            color: var(--ink);
            font-family: "Trebuchet MS", Arial, sans-serif;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid #f3b94f;
            outline-offset: 3px;
        }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin-inline: auto;
        }

        .site-header {
            position: relative;
            z-index: 2;
            background: var(--white);
        }

        .nav-bar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--blue-900);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: var(--blue-100);
            font-size: 25px;
        }

        .brand small {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            color: #52657d;
            font-size: 14px;
            font-weight: 700;
        }

        .nav-links a:hover,
        .footer-links a:hover {
            color: var(--blue-600);
        }

        .login-link,
        .button-primary,
        .search-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 13px;
            background: var(--blue-700);
            color: var(--white);
            font-size: 14px;
            font-weight: 800;
            transition: background .2s ease, transform .2s ease;
        }

        .login-link {
            min-height: 44px;
            padding: 0 19px;
        }

        .login-link:hover,
        .button-primary:hover,
        .search-button:hover {
            transform: translateY(-2px);
            background: var(--blue-900);
        }

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 420px;
            margin-top: 14px;
            padding: 60px 64px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 28px;
            border-radius: 30px;
            background: linear-gradient(125deg, #eaf5ff 0%, #f3f8ff 58%, #e4f1ff 100%);
        }

        .hero::before,
        .hero::after {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .55);
            content: "";
            pointer-events: none;
        }

        .hero::before {
            top: -100px;
            right: 25%;
            width: 220px;
            height: 220px;
        }

        .hero::after {
            right: -80px;
            bottom: -110px;
            width: 270px;
            height: 270px;
        }

        .hero-copy,
        .hero-art {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 15px;
            color: var(--blue-700);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .hero h1 {
            max-width: 570px;
            margin: 0;
            color: var(--blue-900);
            font-size: clamp(36px, 5vw, 54px);
            letter-spacing: -.045em;
            line-height: 1.13;
        }

        .hero h1 span {
            color: var(--blue-600);
        }

        .hero-description {
            max-width: 480px;
            margin: 18px 0 25px;
            color: #5c7089;
            font-size: 16px;
        }

        .button-primary {
            min-height: 48px;
            padding: 0 21px;
            box-shadow: 0 8px 18px rgba(34, 100, 169, .18);
        }

        .hero-art {
            min-height: 270px;
            display: grid;
            place-items: center;
        }

        .sun-shape {
            position: absolute;
            width: 255px;
            height: 255px;
            border-radius: 50%;
            background: #d6eaff;
        }

        .book-stack {
            position: relative;
            z-index: 1;
            width: 245px;
            height: 185px;
            display: flex;
            align-items: end;
            justify-content: center;
            gap: 8px;
            padding-bottom: 10px;
            transform: rotate(-5deg);
        }

        .book {
            width: 59px;
            border: 4px solid rgba(255, 255, 255, .7);
            border-bottom-width: 10px;
            border-radius: 9px 9px 4px 4px;
            box-shadow: 5px 8px 12px rgba(30, 67, 112, .14);
        }

        .book-one {
            height: 145px;
            background: #7db9e8;
        }

        .book-two {
            height: 177px;
            background: #f1bd68;
        }

        .book-three {
            height: 156px;
            background: #82c8ae;
        }

        .book-four {
            height: 130px;
            background: #efa39c;
        }

        .floating-note {
            position: absolute;
            right: 1%;
            bottom: 21px;
            padding: 11px 15px;
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 15px;
            background: rgba(255, 255, 255, .9);
            box-shadow: var(--shadow);
            color: var(--blue-900);
            font-size: 12px;
            font-weight: 800;
            transform: rotate(4deg);
        }

        .floating-star {
            position: absolute;
            top: 22px;
            left: 10%;
            color: #efb44e;
            font-size: 30px;
        }

        .search-panel {
            position: relative;
            z-index: 1;
            width: min(760px, calc(100% - 32px));
            margin: -29px auto 0;
            padding: 21px 24px;
            border: 1px solid #edf2f8;
            border-radius: 18px;
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .search-panel label {
            display: block;
            margin-bottom: 10px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 800;
        }

        .search-row {
            display: flex;
            gap: 10px;
        }

        .search-input-wrap {
            position: relative;
            flex: 1;
        }

        .search-input-wrap svg {
            position: absolute;
            top: 50%;
            left: 15px;
            width: 19px;
            height: 19px;
            color: #91a0b2;
            transform: translateY(-50%);
        }

        .search-input {
            width: 100%;
            min-height: 48px;
            padding: 0 15px 0 44px;
            border: 1px solid #dfe8f1;
            border-radius: 12px;
            background: #fbfdff;
            color: var(--ink);
            font-size: 14px;
        }

        .search-input::placeholder {
            color: #98a5b5;
        }

        .search-button {
            min-width: 112px;
            padding: 0 18px;
            cursor: pointer;
        }

        .collection {
            padding: 78px 0 84px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .section-heading .eyebrow {
            margin-bottom: 7px;
        }

        .section-heading h2,
        .info-copy h2 {
            margin: 0;
            color: var(--blue-900);
            font-size: clamp(27px, 3vw, 36px);
            letter-spacing: -.035em;
            line-height: 1.2;
        }

        .section-heading p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .search-note {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            text-align: right;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .book-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #edf1f6;
            border-radius: 18px;
            background: var(--white);
            box-shadow: 0 8px 24px rgba(35, 77, 120, .055);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .book-cover {
            min-height: 165px;
            display: grid;
            place-items: center;
            padding: 18px;
        }

        .book-cover--1 {
            background: #e5f2ff;
        }

        .book-cover--2 {
            background: #fff1d9;
        }

        .book-cover--3 {
            background: #e5f5ee;
        }

        .book-cover--4 {
            background: #f7eafa;
        }

        .cover-book {
            width: 104px;
            min-height: 119px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 5px solid rgba(255, 255, 255, .7);
            border-radius: 9px 14px 14px 9px;
            background: linear-gradient(145deg, #fff, rgba(255, 255, 255, .68));
            box-shadow: 8px 9px 15px rgba(35, 77, 120, .13);
            color: var(--blue-800);
            text-align: center;
            transform: rotate(-4deg);
        }

        .cover-book span {
            font-size: 35px;
            line-height: 1;
        }

        .cover-book small {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .08em;
        }

        .book-details {
            padding: 17px 17px 18px;
        }

        .category-pill {
            display: inline-flex;
            max-width: 100%;
            overflow: hidden;
            padding: 5px 9px;
            border-radius: 99px;
            background: var(--blue-50);
            color: var(--blue-700);
            font-size: 10px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .book-details h3 {
            min-height: 48px;
            margin: 11px 0 5px;
            color: var(--ink);
            font-size: 15px;
            line-height: 1.5;
        }

        .book-author {
            min-height: 21px;
            overflow: hidden;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .book-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 15px;
            padding-top: 12px;
            border-top: 1px solid #edf1f6;
            color: #64768d;
            font-size: 11px;
        }

        .stock {
            color: #31836a;
            font-weight: 800;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 45px 20px;
            border: 1px dashed #cad9e8;
            border-radius: 18px;
            background: var(--blue-50);
            color: var(--muted);
            text-align: center;
        }

        .empty-state span {
            display: block;
            margin-bottom: 8px;
            font-size: 32px;
        }

        .empty-state h3 {
            margin: 0 0 5px;
            color: var(--blue-900);
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        .library-info {
            overflow: hidden;
            padding: 48px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 36px;
            border-radius: 26px;
            background: var(--blue-900);
            color: var(--white);
        }

        .info-copy .eyebrow {
            color: #b7dcff;
        }

        .info-copy h2 {
            color: var(--white);
        }

        .info-copy > p:last-child {
            max-width: 480px;
            margin: 14px 0 0;
            color: #d1e3f7;
            font-size: 14px;
        }

        .info-points {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-point {
            min-height: 105px;
            padding: 16px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 16px;
            background: rgba(255, 255, 255, .08);
        }

        .info-point span {
            display: block;
            margin-bottom: 7px;
            font-size: 22px;
        }

        .info-point strong {
            font-size: 12px;
        }

        .site-footer {
            margin-top: 66px;
            padding: 26px 0;
            border-top: 1px solid #edf1f6;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .footer-copy {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            color: #52657d;
            font-size: 12px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .hero {
                padding: 48px 38px;
            }

            .book-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .library-info {
                padding: 36px;
                gap: 24px;
            }
        }

        @media (max-width: 640px) {
            .container {
                width: min(100% - 28px, 480px);
            }

            .nav-bar {
                min-height: 72px;
                gap: 10px;
            }

            .brand {
                gap: 8px;
                font-size: 12px;
            }

            .brand-mark {
                width: 40px;
                height: 40px;
                font-size: 22px;
            }

            .brand small {
                font-size: 10px;
            }

            .nav-links {
                display: none;
            }

            .login-link {
                min-height: 40px;
                padding: 0 14px;
                font-size: 12px;
            }

            .hero {
                min-height: 0;
                margin-top: 6px;
                padding: 37px 24px 20px;
                grid-template-columns: 1fr;
                gap: 0;
                border-radius: 22px;
            }

            .hero h1 {
                font-size: clamp(34px, 10vw, 44px);
            }

            .hero-description {
                margin: 14px 0 20px;
                font-size: 14px;
            }

            .hero-art {
                min-height: 225px;
            }

            .sun-shape {
                width: 205px;
                height: 205px;
            }

            .book-stack {
                transform: scale(.86) rotate(-5deg);
            }

            .floating-note {
                right: 0;
                bottom: 9px;
            }

            .search-panel {
                width: calc(100% - 38px);
                margin-top: -16px;
                padding: 18px;
            }

            .search-row {
                flex-direction: column;
            }

            .search-button {
                min-height: 46px;
            }

            .collection {
                padding: 61px 0;
            }

            .section-heading {
                align-items: start;
                flex-direction: column;
                gap: 10px;
            }

            .search-note {
                text-align: left;
            }

            .book-grid {
                gap: 12px;
            }

            .book-cover {
                min-height: 135px;
            }

            .book-details {
                padding: 13px;
            }

            .book-details h3 {
                min-height: 66px;
                font-size: 13px;
            }

            .book-meta {
                align-items: start;
                flex-direction: column;
                gap: 3px;
            }

            .library-info {
                padding: 27px 22px;
                grid-template-columns: 1fr;
                gap: 22px;
                border-radius: 21px;
            }

            .info-points {
                gap: 9px;
            }

            .info-point {
                min-height: 92px;
                padding: 12px;
            }

            .footer-inner {
                align-items: start;
                flex-direction: column;
            }

            .site-footer {
                margin-top: 48px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="{{ route('home') }}" aria-label="Beranda Perpustakaan SD Negeri 1 Bantar">
                <span class="brand-mark" aria-hidden="true">📚</span>
                <span>
                    Perpustakaan
                    <small>SD Negeri 1 Bantar</small>
                </span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="#koleksi">Koleksi Buku</a>
                <a href="#tentang">Tentang Perpustakaan</a>
            </nav>

            <a class="login-link" href="{{ route('login') }}">
                Login
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main>
        <section class="container hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span aria-hidden="true">☀️</span> Hai, teman baca!</p>
                <h1 id="hero-title">Buka buku,<br><span>buka dunia!</span></h1>
                <p class="hero-description">
                    Yuk, temukan cerita seru dan ilmu baru di Perpustakaan SD Negeri 1 Bantar.
                    Banyak petualangan menunggu di setiap halaman!
                </p>
                <a class="button-primary" href="#koleksi">
                    Jelajahi koleksi
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="hero-art" aria-hidden="true">
                <div class="sun-shape"></div>
                <span class="floating-star">✦</span>
                <div class="book-stack">
                    <div class="book book-one"></div>
                    <div class="book book-two"></div>
                    <div class="book book-three"></div>
                    <div class="book book-four"></div>
                </div>
                <div class="floating-note">📖 Satu buku, sejuta cerita!</div>
            </div>
        </section>

        <section class="search-panel" aria-label="Pencarian koleksi buku">
            <form action="{{ route('home') }}" method="GET">
                <label for="book-search">Cari buku favoritmu</label>
                <div class="search-row">
                    <div class="search-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                        <input
                            class="search-input"
                            id="book-search"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            placeholder="Ketik judul, penulis, atau kategori..."
                            maxlength="100"
                        >
                    </div>
                    <button class="search-button" type="submit">Cari buku</button>
                </div>
            </form>
        </section>

        <section class="container collection" id="koleksi" aria-labelledby="collection-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Pilihan untukmu</p>
                    <h2 id="collection-title">Yuk, pilih buku seru!</h2>
                    <p>Temukan bacaan baru dan jadikan hari ini penuh cerita.</p>
                </div>
                @if ($search !== '')
                    <p class="search-note">Hasil pencarian untuk “{{ $search }}”</p>
                @else
                    <p class="search-note">Menampilkan hingga 8 koleksi buku</p>
                @endif
            </div>

            <div class="book-grid">
                @forelse ($books as $book)
                    <article class="book-card">
                        <div class="book-cover book-cover--{{ ($loop->index % 4) + 1 }}" aria-hidden="true">
                            <div class="cover-book">
                                <span>{{ ['📚', '🌿', '🔬', '🧚'][$loop->index % 4] }}</span>
                                <small>BUKU SERU</small>
                            </div>
                        </div>
                        <div class="book-details">
                            <span class="category-pill">{{ $book->kategori?->nama_kategori ?? 'Koleksi buku' }}</span>
                            <h3>{{ $book->judul }}</h3>
                            <p class="book-author">Oleh {{ $book->penulis }}</p>
                            <div class="book-meta">
                                <span>{{ $book->tahun_terbit ?? 'Bacaan pilihan' }}</span>
                                <span class="stock">{{ $book->jumlah_tersedia }} tersedia</span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <span aria-hidden="true">🔎</span>
                        @if ($search !== '')
                            <h3>Buku belum ditemukan</h3>
                            <p>Coba kata kunci lain, seperti judul, nama penulis, atau kategori.</p>
                        @else
                            <h3>Koleksi buku sedang disiapkan</h3>
                            <p>Silakan mampir lagi untuk menemukan bacaan seru berikutnya.</p>
                        @endif
                    </div>
                @endforelse
            </div>
        </section>

        <section class="container library-info" id="tentang" aria-labelledby="about-title">
            <div class="info-copy">
                <p class="eyebrow">Ruang kecil, mimpi besar</p>
                <h2 id="about-title">Perpustakaan adalah tempat bertualang.</h2>
                <p>
                    Perpustakaan SD Negeri 1 Bantar hadir untuk menemani belajar dan menumbuhkan
                    kegemaran membaca. Ajak temanmu, pilih buku kesukaan, lalu mulai petualanganmu!
                </p>
            </div>
            <div class="info-points">
                <div class="info-point">
                    <span aria-hidden="true">📚</span>
                    <strong>Banyak cerita untuk dijelajahi</strong>
                </div>
                <div class="info-point">
                    <span aria-hidden="true">💡</span>
                    <strong>Temukan ilmu baru setiap hari</strong>
                </div>
                <div class="info-point">
                    <span aria-hidden="true">🌱</span>
                    <strong>Tumbuhkan kebiasaan membaca</strong>
                </div>
                <div class="info-point">
                    <span aria-hidden="true">🤝</span>
                    <strong>Belajar bersama teman</strong>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p class="footer-copy">© {{ date('Y') }} Perpustakaan SD Negeri 1 Bantar. Semangat membaca!</p>
            <nav class="footer-links" aria-label="Navigasi footer">
                <a href="#koleksi">Koleksi Buku</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="{{ route('login') }}">Login</a>
            </nav>
        </div>
    </footer>
</body>
</html>
