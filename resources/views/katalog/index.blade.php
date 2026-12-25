@extends(in_array(auth()->user()?->role, ['guru', 'siswa'], true) ? 'layouts.portal' : 'layouts.admin')

@section('title', 'Katalog Buku')
@section('page-heading', 'Katalog Buku')
@section('page-description', 'Cari dan lihat ketersediaan koleksi buku.')

@push('styles')
<style>
    .katalog-wrap {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .katalog-hero-search {
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 20px;
        padding: 20px 22px;
        box-shadow: 0 8px 24px -8px rgba(30, 58, 95, 0.08);
    }

    .katalog-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .katalog-heading {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #1E3A5F;
        letter-spacing: -0.2px;
    }

    .katalog-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #FAF8F5;
        border: 1px solid #E8E1D5;
        font-size: 12.5px;
        font-weight: 700;
        color: #1E3A5F;
    }

    .search-box-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .big-search-field {
        position: relative;
        flex: 1 1 320px;
    }

    .big-search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748B;
        pointer-events: none;
        display: flex;
    }

    .big-search-input {
        width: 100%;
        height: 50px;
        padding: 0 18px 0 46px;
        border-radius: 14px;
        border: 1.5px solid #DFD7C8;
        background: #FAF8F5;
        font-family: inherit;
        font-size: 15px;
        font-weight: 500;
        color: #1E293B;
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }

    .big-search-input::placeholder {
        color: #94A3B8;
    }

    .big-search-input:focus {
        outline: none;
        background: #FFFFFF;
        border-color: #1E3A5F;
        box-shadow: 0 0 0 4px rgba(30, 58, 95, 0.1);
    }

    .avail-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 50px;
        padding: 0 16px;
        border-radius: 14px;
        border: 1.5px solid #DFD7C8;
        background: #FFFFFF;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        user-select: none;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .avail-toggle:hover {
        border-color: #2D6A4F;
        background: #F6FBF8;
    }

    .avail-toggle input {
        width: 16px;
        height: 16px;
        accent-color: #2D6A4F;
        cursor: pointer;
    }

    .search-submit-btn {
        height: 50px;
        padding: 0 24px;
        border-radius: 14px;
        border: none;
        background: #1E3A5F;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s ease, transform 0.12s ease;
    }

    .search-submit-btn:hover {
        background: #162C49;
    }

    .search-reset-link {
        height: 50px;
        padding: 0 16px;
        border-radius: 14px;
        background: #F1EDE5;
        color: #1E3A5F;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    /* Category Filter Chips */
    .chip-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #F1EDE5;
    }

    .cat-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid #E2DACE;
        background: #FAF8F5;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .cat-chip:hover {
        border-color: #1E3A5F;
        color: #1E3A5F;
        background: #EEF3FA;
    }

    .cat-chip.active {
        background: #2D6A4F;
        border-color: #2D6A4F;
        color: #FFFFFF;
    }

    .cat-chip-count {
        font-size: 11px;
        opacity: 0.78;
    }

    /* Book Cards Grid */
    .book-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .book-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        box-shadow: 0 3px 12px rgba(30, 58, 95, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .book-card:hover,
    .book-card:focus-visible {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px -10px rgba(30, 58, 95, 0.16);
        border-color: #1E3A5F;
        outline: none;
    }

    .book-cover {
        position: relative;
        height: 124px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-bottom: 1px solid rgba(30, 58, 95, 0.06);
    }

    .book-cover::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 10px;
        background: rgba(30, 58, 95, 0.08);
    }

    .book-cover-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.78);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(30, 58, 95, 0.08);
    }

    .book-cover-cat {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        color: #1E3A5F;
        font-size: 11px;
        font-weight: 700;
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tone-0 { background: linear-gradient(135deg, #EEF4FF 0%, #DCE8FB 100%); color: #1E3A5F; }
    .tone-1 { background: linear-gradient(135deg, #E8F6EF 0%, #D1EDE0 100%); color: #2D6A4F; }
    .tone-2 { background: linear-gradient(135deg, #FEF5E7 0%, #FDE4BD 100%); color: #9A5B13; }
    .tone-3 { background: linear-gradient(135deg, #F3EEFF 0%, #E3D7FA 100%); color: #5B3A9E; }
    .tone-4 { background: linear-gradient(135deg, #FFEFF2 0%, #FAD9E0 100%); color: #9D2B48; }

    .book-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 6px;
    }

    .book-card-title {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 15.5px;
        font-weight: 800;
        color: #1E3A5F;
        line-height: 1.38;
        min-height: 2.76em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #64748B;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .book-card-footer {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px dashed #EAE4D8;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-pill.available {
        background: #E6F4EC;
        color: #1B5E3F;
    }

    .status-pill.borrowed {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .book-code-tag {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        background: #FAF8F5;
        padding: 3px 8px;
        border-radius: 7px;
        border: 1px solid #EAE4D8;
    }

    .portal-empty {
        background: #FFFFFF;
        border: 1px dashed #D7CFC1;
        border-radius: 20px;
        padding: 52px 20px;
        text-align: center;
    }

    .portal-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 16px;
        background: #FAF8F5;
        color: #1E3A5F;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .portal-empty strong {
        display: block;
        font-size: 16px;
        color: #1E3A5F;
        margin-bottom: 4px;
    }

    .portal-empty p {
        font-size: 13.5px;
        color: #64748B;
    }

    @media (max-width: 1080px) {
        .book-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 780px) {
        .book-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .katalog-hero-search { padding: 16px; }
        .search-submit-btn { flex: 1; justify-content: center; }
    }

    @media (max-width: 480px) {
        .book-grid { grid-template-columns: 1fr; }
    }

    /* Portal Book Detail Modal */
    .p-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.56);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        z-index: 60;
    }

    .p-modal-backdrop.active {
        display: flex;
    }

    .p-modal-card {
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 22px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.28);
        animation: pModalIn 0.2s ease-out;
    }

    @keyframes pModalIn {
        from { opacity: 0; transform: translateY(10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .p-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        background: #1E3A5F;
        color: #FFFFFF;
    }

    .p-modal-head-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 15.5px;
        font-weight: 800;
    }

    .p-modal-close {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.16);
        color: #FFFFFF;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease;
    }

    .p-modal-close:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .p-modal-body {
        padding: 22px;
    }

    .p-modal-top {
        display: grid;
        grid-template-columns: 136px 1fr;
        gap: 18px;
        align-items: start;
        margin-bottom: 18px;
    }

    .p-modal-cover {
        width: 136px;
        height: 184px;
        border-radius: 14px;
        border: 1px solid #E8E1D5;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 22px -12px rgba(30, 58, 95, 0.24);
    }

    .p-modal-cover::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 10px;
        background: rgba(30, 58, 95, 0.09);
        z-index: 1;
    }

    .p-modal-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .p-modal-cover-emblem {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 14px rgba(30, 58, 95, 0.1);
    }

    .p-modal-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 10px;
    }

    .p-modal-title {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 19.5px;
        font-weight: 800;
        color: #1E3A5F;
        line-height: 1.3;
        margin-bottom: 6px;
    }

    .p-modal-author {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 600;
        color: #64748B;
        margin-bottom: 12px;
    }

    .p-modal-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .p-modal-tag {
        font-size: 12px;
        font-weight: 600;
        color: #1E3A5F;
        background: #FAF8F5;
        border: 1px solid #EAE4D8;
        padding: 4px 9px;
        border-radius: 8px;
    }

    .p-modal-abstract {
        background: #FAF8F5;
        border-left: 4px solid #2D6A4F;
        border-radius: 0 12px 12px 0;
        padding: 14px 16px;
    }

    .p-modal-abstract-label {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #2D6A4F;
        margin-bottom: 6px;
    }

    .p-modal-abstract-text {
        font-size: 14px;
        color: #1E293B;
        line-height: 1.65;
        white-space: pre-line;
    }

    @media (max-width: 560px) {
        .p-modal-top {
            grid-template-columns: 1fr;
            justify-items: center;
            text-align: center;
        }
        .p-modal-badges,
        .p-modal-tags {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="katalog-wrap">
    <section class="katalog-hero-search">
        <div class="katalog-header-row">
            <h1 class="katalog-heading">Koleksi Buku Perpustakaan</h1>
            <span class="katalog-count-pill">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                {{ $books->total() }} Buku
            </span>
        </div>

        <form action="{{ route('katalog.index') }}" method="GET">
            @if($kategoriDipilih !== null)
                <input type="hidden" name="kategori" value="{{ $kategoriDipilih }}">
            @endif

            <div class="search-box-row">
                <div class="big-search-field">
                    <span class="big-search-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </span>
                    <input
                        class="big-search-input"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau penulis buku..."
                        aria-label="Cari buku"
                    >
                </div>

                <label class="avail-toggle">
                    <input type="checkbox" name="tersedia" value="1" @checked($hanyaTersedia) onchange="this.form.submit()">
                    <span>Tersedia</span>
                </label>

                <button class="search-submit-btn" type="submit">
                    Cari
                </button>

                @if($search !== '' || $kategoriDipilih !== null || $hanyaTersedia)
                    <a class="search-reset-link" href="{{ route('katalog.index') }}">Reset</a>
                @endif
            </div>
        </form>

        @if($categories->isNotEmpty())
            <div class="chip-row" aria-label="Filter kategori">
                <a
                    href="{{ route('katalog.index', array_filter(['q' => $search !== '' ? $search : null, 'tersedia' => $hanyaTersedia ? 1 : null])) }}"
                    class="cat-chip {{ $kategoriDipilih === null ? 'active' : '' }}"
                >
                    Semua
                </a>
                @foreach($categories as $category)
                    <a
                        href="{{ route('katalog.index', array_filter(['q' => $search !== '' ? $search : null, 'tersedia' => $hanyaTersedia ? 1 : null, 'kategori' => $category->id_kategori])) }}"
                        class="cat-chip {{ $kategoriDipilih === $category->id_kategori ? 'active' : '' }}"
                    >
                        <span>{{ $category->nama_kategori }}</span>
                        <span class="cat-chip-count">{{ $category->buku_count }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    @if($books->isEmpty())
        <div class="portal-empty">
            <div class="portal-empty-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </div>
            <strong>Buku tidak ditemukan</strong>
            <p>Coba ubah kata kunci atau pilih kategori lainnya.</p>
        </div>
    @else
        <div class="book-grid">
            @php
                $portalBooksPayload = [];
            @endphp
            @foreach($books as $book)
                @php
                    $toneIndex = ($book->id_kategori ?? $book->id_buku) % 5;
                    $rawCover = $book->getAttribute('cover') ?? $book->getAttribute('gambar');
                    $coverUrl = null;
                    if (is_string($rawCover) && trim($rawCover) !== '') {
                        $cleanCover = trim($rawCover);
                        if (str_starts_with($cleanCover, 'http://') || str_starts_with($cleanCover, 'https://')) {
                            $coverUrl = $cleanCover;
                        } elseif (file_exists(public_path(ltrim($cleanCover, '/')))) {
                            $coverUrl = asset(ltrim($cleanCover, '/'));
                        } elseif (
                            file_exists(public_path('storage/' . ltrim($cleanCover, '/')))
                            || \Illuminate\Support\Facades\Storage::disk('public')->exists(ltrim($cleanCover, '/'))
                        ) {
                            $coverUrl = asset('storage/' . ltrim($cleanCover, '/'));
                        }
                    }

                    $portalBooksPayload[$book->id_buku] = [
                        'id_buku' => $book->id_buku,
                        'judul' => $book->judul,
                        'penulis' => $book->penulis,
                        'kategori' => $book->kategori?->nama_kategori ?? 'Umum',
                        'kode_buku' => $book->kode_buku,
                        'penerbit' => $book->penerbit,
                        'tahun_terbit' => $book->tahun_terbit,
                        'tersedia' => $book->jumlah_tersedia > 0,
                        'status_label' => $book->jumlah_tersedia > 0 ? "Tersedia ({$book->jumlah_tersedia})" : 'Dipinjam',
                        'abstrak' => filled($book->abstrak) ? trim((string) $book->abstrak) : 'Abstrak belum tersedia.',
                        'tone' => $toneIndex,
                        'cover_url' => $coverUrl,
                    ];
                @endphp
                <article
                    class="book-card"
                    role="button"
                    tabindex="0"
                    data-book-id="{{ $book->id_buku }}"
                    aria-label="Lihat detail {{ $book->judul }}"
                >
                    <div class="book-cover tone-{{ $toneIndex }}">
                        <span class="book-cover-cat" style="z-index:3;">{{ $book->kategori?->nama_kategori ?? 'Umum' }}</span>
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Sampul {{ $book->judul }}" style="width:100%; height:100%; object-fit:cover; position:relative; z-index:2;" loading="lazy">
                        @else
                            <div class="book-cover-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="book-body">
                        <h2 class="book-card-title" title="{{ $book->judul }}">{{ $book->judul }}</h2>

                        <div class="book-author" title="{{ $book->penulis }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>{{ $book->penulis }}</span>
                        </div>

                        <div class="book-card-footer">
                            @if($book->jumlah_tersedia > 0)
                                <span class="status-pill available">Tersedia ({{ $book->jumlah_tersedia }})</span>
                            @else
                                <span class="status-pill borrowed">Dipinjam</span>
                            @endif

                            <span class="book-code-tag">{{ $book->kode_buku }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    @if($books->hasPages())
        <div class="pagination">{{ $books->links() }}</div>
    @endif
</div>

<div class="p-modal-backdrop" id="portalBookModal" role="dialog" aria-modal="true" aria-labelledby="portalModalTitle">
    <div class="p-modal-card">
        <div class="p-modal-head">
            <div class="p-modal-head-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Detail Buku</span>
            </div>
            <button type="button" class="p-modal-close" id="portalModalClose" aria-label="Tutup">&times;</button>
        </div>

        <div class="p-modal-body">
            <div class="p-modal-top">
                <div class="p-modal-cover tone-0" id="portalModalCover"></div>
                <div>
                    <div class="p-modal-badges">
                        <span class="badge badge-neutral" id="portalModalCategory">Kategori</span>
                        <span class="status-pill available" id="portalModalStatus">Tersedia</span>
                    </div>
                    <h2 class="p-modal-title" id="portalModalTitle">-</h2>
                    <div class="p-modal-author">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span id="portalModalAuthor">-</span>
                    </div>
                    <div class="p-modal-tags">
                        <span class="p-modal-tag" id="portalModalCode">-</span>
                        <span class="p-modal-tag" id="portalModalPubYear" style="display:none;">-</span>
                    </div>
                </div>
            </div>

            <div class="p-modal-abstract">
                <div class="p-modal-abstract-label">Isi / Abstrak</div>
                <p class="p-modal-abstract-text" id="portalModalAbstract">Abstrak belum tersedia.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const portalBooks = @json($portalBooksPayload ?? []);
        const modal = document.getElementById('portalBookModal');
        const closeBtn = document.getElementById('portalModalClose');
        const bookIconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';

        function openPortalBookModal(book) {
            if (!modal || !book) return;

            const coverEl = document.getElementById('portalModalCover');
            coverEl.className = `p-modal-cover tone-${book.tone ?? 0}`;
            coverEl.innerHTML = '';

            if (book.cover_url) {
                const img = document.createElement('img');
                img.src = book.cover_url;
                img.alt = `Sampul ${book.judul || ''}`;
                coverEl.appendChild(img);
            } else {
                const emblem = document.createElement('div');
                emblem.className = 'p-modal-cover-emblem';
                emblem.setAttribute('aria-hidden', 'true');
                emblem.innerHTML = bookIconSvg;
                coverEl.appendChild(emblem);
            }

            document.getElementById('portalModalCategory').textContent = book.kategori || 'Umum';

            const statusEl = document.getElementById('portalModalStatus');
            statusEl.textContent = book.status_label || (book.tersedia ? 'Tersedia' : 'Dipinjam');
            statusEl.className = `status-pill ${book.tersedia ? 'available' : 'borrowed'}`;

            document.getElementById('portalModalTitle').textContent = book.judul || '-';
            document.getElementById('portalModalAuthor').textContent = book.penulis || '-';
            document.getElementById('portalModalCode').textContent = book.kode_buku || '-';

            const pubYearEl = document.getElementById('portalModalPubYear');
            const pubYear = [book.penerbit, book.tahun_terbit].filter(Boolean).join(' · ');
            if (pubYear) {
                pubYearEl.textContent = pubYear;
                pubYearEl.style.display = 'inline-block';
            } else {
                pubYearEl.style.display = 'none';
            }

            document.getElementById('portalModalAbstract').textContent = book.abstrak || 'Abstrak belum tersedia.';

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            closeBtn?.focus();
        }

        function closePortalBookModal() {
            if (!modal) return;
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('click', (e) => {
            const card = e.target.closest('.book-card[data-book-id]');
            if (card) {
                const book = portalBooks[card.dataset.bookId];
                openPortalBookModal(book);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePortalBookModal();
                return;
            }
            if ((e.key === 'Enter' || e.key === ' ') && e.target.classList?.contains('book-card')) {
                e.preventDefault();
                const book = portalBooks[e.target.dataset.bookId];
                openPortalBookModal(book);
            }
        });

        closeBtn?.addEventListener('click', closePortalBookModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) {
                closePortalBookModal();
            }
        });
    })();
</script>
@endpush
