@extends('layouts.admin')

@section('title', 'Kategori Buku')
@section('page-heading', 'Kategori Buku')
@section('page-description', 'Kelola klasifikasi buku untuk mempermudah pencarian dan pengelompokan koleksi perpustakaan.')

@push('styles')
<style>
    .cat-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .cat-stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: var(--shadow-sm);
    }
    .cat-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .cat-stat-icon.blue { background: #e0f2fe; color: #0284c7; }
    .cat-stat-icon.green { background: #dcfce7; color: #16a34a; }
    .cat-stat-icon.amber { background: #fef3c7; color: #d97706; }
    .cat-stat-info .num { font-size: 22px; font-weight: 700; color: var(--text); line-height: 1.1; }
    .cat-stat-info .lbl { font-size: 12px; color: var(--text-muted); margin-top: 3px; }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100;
        padding: 16px;
    }
    .modal-backdrop.active {
        display: flex;
    }
    .modal-box {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 480px;
        overflow: hidden;
        animation: modalIn .2s ease-out;
    }
    @keyframes modalIn {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
    }
    .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--text); }
    .modal-close {
        background: none;
        border: none;
        font-size: 20px;
        color: var(--text-muted);
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .modal-close:hover { background: var(--bg); color: var(--text); }
    .modal-body { padding: 22px; }
    .modal-foot {
        padding: 16px 22px;
        background: var(--bg);
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 768px) {
        .cat-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- STATISTIK KATEGORI --}}
<div class="cat-stats">
    <div class="cat-stat-card">
        <div class="cat-stat-icon blue" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#2563eb;"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
        </div>
        <div class="cat-stat-info">
            <div class="num">{{ number_format($totalKategori) }}</div>
            <div class="lbl">Total Kategori Buku</div>
        </div>
    </div>
    <div class="cat-stat-card">
        <div class="cat-stat-icon green" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#059669;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="cat-stat-info">
            <div class="num">{{ number_format($kategoriTerisi) }}</div>
            <div class="lbl">Kategori Terisi Koleksi</div>
        </div>
    </div>
    <div class="cat-stat-card">
        <div class="cat-stat-icon amber" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#d97706;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
        </div>
        <div class="cat-stat-info">
            <div class="num">{{ number_format($totalBukuTerkategori) }}</div>
            <div class="lbl">Total Buku Terkategori</div>
        </div>
    </div>
</div>

<section class="panel">
    {{-- TOOLBAR ATAS --}}
    <div class="toolbar">
        <div>
            <strong>Daftar Kategori Buku</strong>
            <div class="muted">{{ $categories->total() }} kategori terdaftar di sistem</div>
        </div>
        <button class="btn btn-primary" type="button" onclick="openAddModal()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori Baru
        </button>
    </div>

    {{-- FORM PENCARIAN --}}
    <form class="search-form" action="{{ route('kategori.index') }}" method="GET" style="margin-bottom: 20px;">
        <input class="input" type="search" name="q" value="{{ $search }}" placeholder="Cari nama kategori..." style="max-width: 320px;" aria-label="Cari kategori">
        <button class="btn btn-primary" type="submit">Cari</button>
        @if($search !== '')
            <a class="btn btn-light" href="{{ route('kategori.index') }}">Reset</a>
        @endif
    </form>

    {{-- TABEL DATA KATEGORI --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">No.</th>
                    <th>Nama Kategori</th>
                    <th>Koleksi Terkait</th>
                    <th>Dibuat Pada</th>
                    <th style="width: 170px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 9px;">
                                <span style="display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:6px; background:#eff6ff; color:#3b82f6;" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                </span>
                                <strong style="font-size: 13.5px; color: var(--text);">{{ $category->nama_kategori }}</strong>
                            </div>
                        </td>
                        <td>
                            @if($category->buku_count > 0)
                                <a href="{{ route('books.index', ['kategori' => $category->id_kategori]) }}"
                                   class="badge badge-success"
                                   title="Klik untuk melihat koleksi buku dalam kategori ini"
                                   style="text-decoration: none; cursor: pointer;">
                                    {{ $category->buku_count }} Judul Buku &rarr;
                                </a>
                            @else
                                <span class="badge badge-neutral">Belum ada buku</span>
                            @endif
                        </td>
                        <td style="color: var(--text-muted); font-size: 12.5px;">
                            {{ $category->created_at ? $category->created_at->translatedFormat('d M Y') : '—' }}
                        </td>
                        <td style="text-align: center;">
                            <div class="actions" style="justify-content: center;">
                                <button type="button"
                                        class="btn btn-edit btn-sm"
                                        onclick="openEditModal({{ $category->id_kategori }}, '{{ addslashes($category->nama_kategori) }}')">
                                    Edit
                                </button>
                                
                                @if($category->buku_count > 0)
                                    <button type="button"
                                            class="btn btn-delete btn-sm"
                                            style="opacity: 0.6; cursor: not-allowed;"
                                            title="Kategori ini sedang digunakan oleh {{ $category->buku_count }} buku dan tidak dapat dihapus."
                                            onclick="alert('Kategori \'{{ addslashes($category->nama_kategori) }}\' tidak dapat dihapus karena masih digunakan oleh {{ $category->buku_count }} buku perpustakaan.')">
                                        Hapus
                                    </button>
                                @else
                                    <form action="{{ route('kategori.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ addslashes($category->nama_kategori) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-delete btn-sm" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:36px;height:36px;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                <strong>Tidak ada kategori ditemukan</strong>
                                <p>Coba gunakan kata kunci pencarian yang lain atau tambahkan kategori baru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="pagination">
            {{ $categories->links() }}
        </div>
    @endif
</section>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalAdd" class="modal-backdrop">
    <div class="modal-box">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="modal-head">
                <h3>Tambah Kategori Baru</h3>
                <button type="button" class="modal-close" onclick="closeAddModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="field">
                    <label for="add_nama_kategori">Nama Kategori <span style="color:var(--danger)">*</span></label>
                    <input class="input" type="text" id="add_nama_kategori" name="nama_kategori"
                           placeholder="Contoh: Cerita Bergambar, Sains Dasar, Agama..."
                           required maxlength="100">
                    <div class="hint">Nama kategori harus unik dan mendeskripsikan kelompok buku.</div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-light" onclick="closeAddModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT KATEGORI --}}
<div id="modalEdit" class="modal-backdrop">
    <div class="modal-box">
        <form id="formEdit" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-head">
                <h3>Edit Nama Kategori</h3>
                <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="field">
                    <label for="edit_nama_kategori">Nama Kategori <span style="color:var(--danger)">*</span></label>
                    <input class="input" type="text" id="edit_nama_kategori" name="nama_kategori"
                           required maxlength="100">
                    <div class="hint">Perubahan nama kategori akan otomatis diterapkan pada seluruh buku terkait.</div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-light" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openAddModal() {
        document.getElementById('modalAdd').classList.add('active');
        setTimeout(() => document.getElementById('add_nama_kategori').focus(), 50);
    }
    function closeAddModal() {
        document.getElementById('modalAdd').classList.remove('active');
    }

    function openEditModal(id, name) {
        const form = document.getElementById('formEdit');
        form.action = "{{ url('kategori-buku') }}/" + id;
        document.getElementById('edit_nama_kategori').value = name;
        document.getElementById('modalEdit').classList.add('active');
        setTimeout(() => document.getElementById('edit_nama_kategori').focus(), 50);
    }
    function closeEditModal() {
        document.getElementById('modalEdit').classList.remove('active');
    }

    // Close modal on Escape key or outside click
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddModal();
            closeEditModal();
        }
    });
    [document.getElementById('modalAdd'), document.getElementById('modalEdit')].forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });
</script>
@endpush

@endsection
