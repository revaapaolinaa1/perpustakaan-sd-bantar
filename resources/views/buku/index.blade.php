@extends('layouts.admin')
@section('title', 'Data Buku')
@section('page-heading', 'Data Buku')
@section('page-description', 'Lihat, cari, tambah, edit, dan hapus koleksi buku perpustakaan.')

@push('styles')
<style>
    .buku-search-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .buku-search-form .input {
        flex: 1 1 260px;
        width: auto;
    }
    .buku-search-form .select {
        flex: 0 1 230px;
        width: auto;
    }
    .buku-table-wrap {
        transition: opacity 0.18s ease;
    }
    .buku-table-wrap.is-loading {
        opacity: 0.55;
    }
    .is-hidden {
        display: none !important;
    }
</style>
@endpush

@section('content')
<section class="panel">
    <div class="toolbar">
        <div>
            <strong>Daftar Koleksi Buku</strong>
            <div class="muted" id="buku-total-count">{{ $books->total() }} data buku ditemukan</div>
        </div>
        <a class="btn btn-primary" href="{{ route('books.create') }}">＋ Tambah Buku</a>
    </div>

    <form class="buku-search-form" id="buku-filter-form" action="{{ route('buku.index') }}" method="GET">
        <input
            class="input"
            id="buku-search-input"
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari kode, judul, penulis..."
            aria-label="Cari buku"
            autocomplete="off"
        >
        <select class="select" id="buku-kategori-select" name="kategori" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id_kategori }}" @selected((string) $kategoriDipilih === (string) $category->id_kategori)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
        <button class="btn btn-primary" type="submit">Cari</button>
        <a
            class="btn btn-light {{ ($search === '' && $kategoriDipilih === null) ? 'is-hidden' : '' }}"
            id="buku-reset-btn"
            href="{{ route('buku.index') }}"
        >
            Reset
        </a>
    </form>

    <div class="table-wrap buku-table-wrap" id="buku-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode / Judul Buku</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="buku-table-body">
                @include('buku._table_rows', ['books' => $books])
            </tbody>
        </table>
    </div>

    <div class="pagination {{ $books->hasPages() ? '' : 'is-hidden' }}" id="buku-pagination">
        @if ($books->hasPages())
            {{ $books->links() }}
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('buku-filter-form');
    const searchInput = document.getElementById('buku-search-input');
    const kategoriSelect = document.getElementById('buku-kategori-select');
    const resetBtn = document.getElementById('buku-reset-btn');
    const totalCountEl = document.getElementById('buku-total-count');
    const tableWrap = document.getElementById('buku-table-wrap');
    const tableBody = document.getElementById('buku-table-body');
    const paginationEl = document.getElementById('buku-pagination');

    if (!form || !searchInput || !kategoriSelect || !tableBody) {
        return;
    }

    const baseUrl = form.getAttribute('action') || window.location.pathname;
    let activeController = null;
    let debounceTimer = null;

    function buildFilterUrl(pageUrl = null) {
        if (pageUrl) {
            return pageUrl;
        }

        const params = new URLSearchParams();
        const q = searchInput.value.trim();
        const kategori = kategoriSelect.value.trim();

        if (q !== '') {
            params.set('q', q);
        }
        if (kategori !== '') {
            params.set('kategori', kategori);
        }

        const query = params.toString();
        return query ? `${baseUrl}?${query}` : baseUrl;
    }

    async function fetchFilteredBooks(targetUrl = null) {
        const requestUrl = buildFilterUrl(targetUrl);

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();
        tableWrap?.classList.add('is-loading');

        try {
            const response = await fetch(requestUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: activeController.signal,
            });

            if (!response.ok) {
                form.submit();
                return;
            }

            const data = await response.json();
            tableBody.innerHTML = data.tbody_html ?? '';

            if (totalCountEl && data.total_label) {
                totalCountEl.textContent = data.total_label;
            }

            if (resetBtn) {
                resetBtn.classList.toggle('is-hidden', !data.has_filter);
            }

            if (paginationEl) {
                paginationEl.innerHTML = data.pagination_html ?? '';
                paginationEl.classList.toggle('is-hidden', !data.pagination_html);
            }

            window.history.replaceState({}, '', requestUrl);
        } catch (err) {
            if (err.name !== 'AbortError') {
                form.submit();
            }
        } finally {
            tableWrap?.classList.remove('is-loading');
        }
    }

    // Filter otomatis saat dropdown kategori diubah
    kategoriSelect.addEventListener('change', () => {
        clearTimeout(debounceTimer);
        fetchFilteredBooks();
    });

    // Filter otomatis saat mengetik di kolom pencarian (tergabung dengan kategori terpilih)
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchFilteredBooks(), 250);
    });

    // Submit form tanpa reload penuh
    form.addEventListener('submit', e => {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchFilteredBooks();
    });

    // Reset filter tanpa reload penuh
    resetBtn?.addEventListener('click', e => {
        e.preventDefault();
        clearTimeout(debounceTimer);
        searchInput.value = '';
        kategoriSelect.value = '';
        fetchFilteredBooks();
    });

    // Pagination AJAX
    paginationEl?.addEventListener('click', e => {
        const link = e.target.closest('a');
        if (!link || !link.href) {
            return;
        }
        e.preventDefault();
        fetchFilteredBooks(link.href);
    });
})();
</script>
@endpush
