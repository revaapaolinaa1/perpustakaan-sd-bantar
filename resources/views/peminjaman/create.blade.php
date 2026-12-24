@extends('layouts.admin')

@section('title', 'Catat Peminjaman Baru')
@section('page-heading', 'Catat Transaksi Peminjaman')
@section('page-description', 'Catat peminjaman buku untuk siswa atau guru perpustakaan SDN 1 Bantar.')

@push('styles')
<style>
    .loan-form-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 24px;
        align-items: start;
    }
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 22px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .book-item-row {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 14px;
        margin-bottom: 12px;
        position: relative;
    }
    .book-item-row:last-child {
        margin-bottom: 0;
    }
    .book-grid {
        display: grid;
        grid-template-columns: 1fr 92px 36px;
        gap: 10px;
        align-items: flex-start;
    }
    .btn-remove-row {
        background: var(--danger-bg);
        color: var(--danger);
        border: 1px solid rgba(220, 50, 50, 0.2);
        border-radius: var(--radius-sm);
        height: 38px;
        margin-top: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: 700;
        font-size: 16px;
    }
    .preset-pills {
        display: flex;
        gap: 8px;
        margin-top: 6px;
        flex-wrap: wrap;
    }
    .preset-pill {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 99px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        color: var(--text-muted);
        transition: all .15s;
    }
    .preset-pill:hover, .preset-pill.active {
        background: var(--accent-light);
        border-color: var(--accent);
        color: var(--accent);
    }

    /* ── SEARCHABLE AUTOCOMPLETE COMPONENT ──────────────── */
    .ac-wrapper {
        position: relative;
    }
    .ac-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ac-search-icon {
        position: absolute;
        left: 11px;
        width: 15px;
        height: 15px;
        color: var(--text-light);
        pointer-events: none;
    }
    .ac-input {
        padding-left: 34px !important;
        padding-right: 32px !important;
        background: var(--surface) !important;
    }
    .ac-clear-btn {
        position: absolute;
        right: 8px;
        width: 22px;
        height: 22px;
        border: none;
        border-radius: 50%;
        background: var(--bg);
        color: var(--text-muted);
        font-size: 14px;
        line-height: 1;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ac-clear-btn.visible {
        display: inline-flex;
    }
    .ac-clear-btn:hover {
        background: var(--border);
        color: var(--text);
    }
    .ac-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        max-height: 250px;
        overflow-y: auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.16);
        z-index: 40;
    }
    .ac-dropdown.open {
        display: block;
    }
    .ac-option {
        width: 100%;
        border: none;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        padding: 10px 12px;
        text-align: left;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-family: inherit;
        transition: background 0.12s;
    }
    .ac-option:last-child {
        border-bottom: none;
    }
    .ac-option:hover,
    .ac-option.is-highlighted {
        background: var(--accent-light);
    }
    .ac-option.is-disabled {
        opacity: 0.65;
        cursor: not-allowed;
        background: #f8fafc;
    }
    .ac-option-main {
        min-width: 0;
        flex: 1;
    }
    .ac-option-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ac-option-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .ac-code-tag {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: #1E3A5F;
        background: #eef3fa;
        padding: 1px 6px;
        border-radius: 4px;
        margin-right: 5px;
    }
    .ac-stock-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 99px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ac-stock-badge.ok {
        background: var(--success-bg);
        color: var(--success);
    }
    .ac-stock-badge.empty {
        background: var(--danger-bg);
        color: var(--danger);
    }
    .ac-stock-badge.picked {
        background: var(--warning-bg);
        color: var(--warning);
    }
    .ac-empty {
        padding: 14px 12px;
        text-align: center;
        font-size: 12.5px;
        color: var(--text-muted);
    }

    /* Selected Member Summary Card */
    .selected-member-card {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 13px;
        background: #f0f7f4;
        border: 1px solid #b7dfcb;
        border-radius: var(--radius-sm);
    }
    .selected-member-card.visible {
        display: flex;
    }
    .member-card-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .member-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #1E3A5F;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .member-card-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .member-card-meta {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 1px;
    }
    .btn-change-member {
        border: 1px solid var(--border);
        background: #ffffff;
        color: #1E3A5F;
        border-radius: 7px;
        padding: 5px 11px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s;
    }
    .btn-change-member:hover {
        background: var(--accent-light);
        border-color: var(--accent);
    }
    .stock-indicator {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--success);
        margin-top: 5px;
        min-height: 16px;
    }
    .info-notice-box {
        margin-top: 16px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: var(--radius-sm);
        font-size: 12.5px;
        color: var(--text-muted);
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }
    .is-hidden {
        display: none !important;
    }

    @media (max-width: 900px) {
        .loan-form-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
        .book-grid { grid-template-columns: 1fr 82px 34px; gap: 8px; }
    }
</style>
@endpush

@section('content')

@php
    $anggotaData = $anggotaList->map(fn ($agt) => [
        'id' => $agt->id_anggota,
        'nama' => $agt->nama,
        'nomor_induk' => $agt->nomor_induk,
        'tipe' => ucfirst($agt->tipe_anggota),
        'kelas' => $agt->kelas ? 'Kelas ' . $agt->kelas : ($agt->tipe_anggota === 'guru' ? 'Guru' : ucfirst($agt->tipe_anggota)),
    ])->values();

    $bukuData = $bukuList->map(fn ($b) => [
        'id' => $b->id_buku,
        'kode' => $b->kode_buku,
        'judul' => $b->judul,
        'penulis' => $b->penulis,
        'stok' => (int) $b->jumlah_tersedia,
    ])->values();

    $initialAnggotaId = old('id_anggota', $preselectedAnggota);
    $oldBukuRows = old('buku', [['id_buku' => '', 'jumlah' => 1]]);
    if (! is_array($oldBukuRows) || count($oldBukuRows) === 0) {
        $oldBukuRows = [['id_buku' => '', 'jumlah' => 1]];
    }
@endphp

@if($errors->any())
    <div class="flash error" style="margin-bottom: 20px;">
        <strong>Perhatian!</strong> Terdapat kesalahan input formulir:
        <ul style="margin-top: 6px; margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('peminjaman.store') }}" method="POST" id="formPinjam" novalidate>
    @csrf

    <div class="loan-form-grid">
        {{-- KOLOM KIRI: ANGGOTA & TANGGAL PINJAM --}}
        <div>
            {{-- 1. PENCARIAN ANGGOTA PEMINJAM --}}
            <div class="form-card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>1. Pilih Anggota Peminjam</span>
                </div>

                <div class="field" style="margin-bottom: 14px;">
                    <label for="anggotaSearchInput">Nama / Nomor Induk Anggota <span style="color:var(--danger)">*</span></label>
                    <input type="hidden" id="id_anggota" name="id_anggota" value="{{ $initialAnggotaId }}">

                    <div class="ac-wrapper" id="anggotaAutocompleteWrap">
                        <div class="ac-input-wrap">
                            <svg class="ac-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input
                                type="search"
                                id="anggotaSearchInput"
                                class="input ac-input"
                                placeholder="Ketik nama siswa/guru atau NIS/NIP..."
                                autocomplete="off"
                                aria-label="Cari nama atau nomor induk anggota"
                            >
                        </div>
                        <div class="ac-dropdown" id="anggotaSuggestions" role="listbox" aria-label="Daftar saran anggota"></div>
                    </div>

                    <div class="selected-member-card" id="anggotaSelectedCard">
                        <div class="member-card-left">
                            <div class="member-avatar" id="selectedMemberAvatar">A</div>
                            <div style="min-width: 0;">
                                <div class="member-card-name" id="selectedMemberName">-</div>
                                <div class="member-card-meta" id="selectedMemberMeta">-</div>
                            </div>
                        </div>
                        <button type="button" class="btn-change-member" id="btnChangeAnggota">Ganti</button>
                    </div>

                    <div class="hint">Hanya anggota berstatus <strong>Aktif</strong> yang ditampilkan dalam daftar pencarian.</div>
                    <div class="err is-hidden" id="anggotaClientError">Silakan cari dan pilih anggota peminjam terlebih dahulu.</div>
                    @error('id_anggota') <div class="err">{{ $message }}</div> @enderror
                </div>

                <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between;">
                    <span>Belum terdaftar sebagai anggota?</span>
                    <a href="{{ route('anggota.create') }}" target="_blank" style="color: var(--accent); font-weight: 600; text-decoration: none;">
                        Daftar Anggota Baru &rarr;
                    </a>
                </div>
            </div>

            {{-- 2. PERIODE PEMINJAMAN --}}
            <div class="form-card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>2. Periode &amp; Batas Waktu Peminjaman</span>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="tanggal_pinjam">Tanggal Pinjam <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', $defaultTglPinjam) }}" required onchange="calcDueDate()">
                        @error('tanggal_pinjam') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="batas_kembali">Jatuh Tempo (Batas Kembali) <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="date" id="batas_kembali" name="batas_kembali"
                               value="{{ old('batas_kembali', $defaultBatasKembali) }}" required>
                        <div class="preset-pills">
                            <button type="button" class="preset-pill" onclick="setDueDays(3, this)">3 Hari</button>
                            <button type="button" class="preset-pill active" onclick="setDueDays(7, this)">7 Hari (Standar)</button>
                            <button type="button" class="preset-pill" onclick="setDueDays(14, this)">14 Hari</button>
                        </div>
                        @error('batas_kembali') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="hint" style="margin-top: 14px;">
                    Standar masa peminjaman buku perpustakaan SD Negeri 1 Bantar adalah <strong>7 hari</strong>.
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: BUKU YANG DIPINJAM & SUBMIT --}}
        <div>
            <div class="form-card">
                <div class="card-title" style="justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>3. Buku yang Dipinjam</span>
                    </div>
                    <button type="button" class="btn btn-light btn-sm" id="btnAddBookRow">
                        ＋ Tambah Judul Lain
                    </button>
                </div>

                <div id="bookRowsContainer">
                    @foreach($oldBukuRows as $idx => $oldItem)
                        <div class="book-item-row" data-index="{{ $idx }}">
                            <div class="book-grid">
                                <div class="field" style="margin-bottom:0;">
                                    <label style="font-size:11.5px; margin-bottom:4px;">Pilih Judul Buku <span style="color:var(--danger)">*</span></label>
                                    <input type="hidden" class="book-id-input" name="buku[{{ $idx }}][id_buku]" value="{{ $oldItem['id_buku'] ?? '' }}">
                                    <div class="ac-wrapper">
                                        <div class="ac-input-wrap">
                                            <svg class="ac-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                            </svg>
                                            <input
                                                type="text"
                                                class="input ac-input book-search-input"
                                                placeholder="Ketik judul atau kode buku (mis. MTK-002)..."
                                                autocomplete="off"
                                                aria-label="Cari judul atau kode buku"
                                            >
                                            <button type="button" class="ac-clear-btn book-clear-btn" title="Hapus pilihan buku" aria-label="Hapus pilihan buku">&times;</button>
                                        </div>
                                        <div class="ac-dropdown book-suggestions" role="listbox" aria-label="Daftar saran buku"></div>
                                    </div>
                                    <div class="stock-indicator"></div>
                                </div>

                                <div class="field" style="margin-bottom:0;">
                                    <label style="font-size:11.5px; margin-bottom:4px;">Jumlah (Eks)</label>
                                    <input class="input book-qty" type="number" name="buku[{{ $idx }}][jumlah]"
                                           value="{{ $oldItem['jumlah'] ?? 1 }}" min="1" max="5" required>
                                </div>

                                <button type="button" class="btn-remove-row" title="Hapus baris" style="{{ count($oldBukuRows) > 1 ? 'display:flex;' : 'display:none;' }}">
                                    &times;
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="info-notice-box">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:var(--accent);flex-shrink:0;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div><strong>Info:</strong> Stok fisik buku di katalog akan otomatis berkurang setelah transaksi disimpan.</div>
                </div>

                <div class="form-actions" style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--border);">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 11px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Transaksi Peminjaman
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    const ANGGOTA_LIST = @json($anggotaData);
    const BUKU_LIST = @json($bukuData);

    const anggotaMap = new Map(ANGGOTA_LIST.map(item => [String(item.id), item]));
    const bukuMap = new Map(BUKU_LIST.map(item => [String(item.id), item]));

    let rowIndex = {{ count($oldBukuRows) }};

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setDueDays(days, btnElem = null) {
        document.querySelectorAll('.preset-pill').forEach(p => p.classList.remove('active'));
        if (btnElem) {
            btnElem.classList.add('active');
        }

        const tglPinjamVal = document.getElementById('tanggal_pinjam').value;
        if (!tglPinjamVal) return;

        const date = new Date(tglPinjamVal);
        date.setDate(date.getDate() + days);
        document.getElementById('batas_kembali').value = date.toISOString().split('T')[0];
    }

    function calcDueDate() {
        const defaultBtn = document.querySelectorAll('.preset-pill')[1] || null;
        setDueDays(7, defaultBtn);
    }

    // ── 1. SEARCHABLE ANGGOTA PEMINJAM ───────────────────────────────
    (() => {
        const hiddenInput = document.getElementById('id_anggota');
        const wrap = document.getElementById('anggotaAutocompleteWrap');
        const searchInput = document.getElementById('anggotaSearchInput');
        const dropdown = document.getElementById('anggotaSuggestions');
        const selectedCard = document.getElementById('anggotaSelectedCard');
        const avatarEl = document.getElementById('selectedMemberAvatar');
        const nameEl = document.getElementById('selectedMemberName');
        const metaEl = document.getElementById('selectedMemberMeta');
        const btnChange = document.getElementById('btnChangeAnggota');
        const clientErr = document.getElementById('anggotaClientError');

        let highlightedIdx = -1;
        let currentMatches = [];

        function renderMemberOptions(keyword) {
            const q = keyword.trim().toLowerCase();
            currentMatches = ANGGOTA_LIST.filter(agt => {
                if (!q) return true;
                return agt.nama.toLowerCase().includes(q)
                    || String(agt.nomor_induk).toLowerCase().includes(q)
                    || agt.kelas.toLowerCase().includes(q);
            }).slice(0, 12);

            highlightedIdx = -1;

            if (currentMatches.length === 0) {
                dropdown.innerHTML = '<div class="ac-empty">Anggota tidak ditemukan. Periksa nama atau nomor induk.</div>';
                dropdown.classList.add('open');
                return;
            }

            dropdown.innerHTML = currentMatches.map((agt, idx) => `
                <button type="button" class="ac-option" data-member-id="${agt.id}" data-idx="${idx}" role="option">
                    <div class="ac-option-main">
                        <div class="ac-option-title">${escapeHtml(agt.nama)}</div>
                        <div class="ac-option-sub">
                            <span class="ac-code-tag">${escapeHtml(agt.nomor_induk)}</span>
                            <span>${escapeHtml(agt.kelas)}</span>
                        </div>
                    </div>
                </button>
            `).join('');

            dropdown.classList.add('open');
        }

        function selectMember(memberId) {
            const member = anggotaMap.get(String(memberId));
            if (!member) return;

            hiddenInput.value = member.id;
            avatarEl.textContent = (member.nama || 'A').trim().charAt(0).toUpperCase();
            nameEl.textContent = member.nama;
            metaEl.textContent = `No. Induk: ${member.nomor_induk} · ${member.kelas}`;

            wrap.classList.add('is-hidden');
            selectedCard.classList.add('visible');
            dropdown.classList.remove('open');
            clientErr?.classList.add('is-hidden');
        }

        function clearMemberSelection() {
            hiddenInput.value = '';
            searchInput.value = '';
            selectedCard.classList.remove('visible');
            wrap.classList.remove('is-hidden');
            searchInput.focus();
            renderMemberOptions('');
        }

        searchInput.addEventListener('focus', () => renderMemberOptions(searchInput.value));
        searchInput.addEventListener('input', () => renderMemberOptions(searchInput.value));

        searchInput.addEventListener('keydown', e => {
            if (!dropdown.classList.contains('open')) return;
            const optionEls = dropdown.querySelectorAll('.ac-option');
            if (!optionEls.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightedIdx = (highlightedIdx + 1) % optionEls.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightedIdx = (highlightedIdx - 1 + optionEls.length) % optionEls.length;
            } else if (e.key === 'Enter' && highlightedIdx >= 0) {
                e.preventDefault();
                const chosen = currentMatches[highlightedIdx];
                if (chosen) selectMember(chosen.id);
                return;
            } else if (e.key === 'Escape') {
                dropdown.classList.remove('open');
                return;
            }

            optionEls.forEach((el, idx) => el.classList.toggle('is-highlighted', idx === highlightedIdx));
            optionEls[highlightedIdx]?.scrollIntoView({ block: 'nearest' });
        });

        dropdown.addEventListener('mousedown', e => {
            const option = e.target.closest('.ac-option');
            if (!option) return;
            e.preventDefault();
            selectMember(option.dataset.memberId);
        });

        btnChange.addEventListener('click', clearMemberSelection);

        document.addEventListener('click', e => {
            if (!wrap.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });

        // Preselect old/query anggota if available
        if (hiddenInput.value && anggotaMap.has(String(hiddenInput.value))) {
            selectMember(hiddenInput.value);
        }
    })();

    // ── 2. SEARCHABLE KOLEKSI BUKU (MULTI-ROW) ───────────────────────
    function getSelectedBookIdsExcept(currentRow) {
        const ids = new Set();
        document.querySelectorAll('#bookRowsContainer .book-item-row').forEach(row => {
            if (row === currentRow) return;
            const val = row.querySelector('.book-id-input')?.value;
            if (val) ids.add(String(val));
        });
        return ids;
    }

    function initBookAutocomplete(row) {
        const idInput = row.querySelector('.book-id-input');
        const searchInput = row.querySelector('.book-search-input');
        const clearBtn = row.querySelector('.book-clear-btn');
        const dropdown = row.querySelector('.book-suggestions');
        const qtyInput = row.querySelector('.book-qty');
        const stockIndicator = row.querySelector('.stock-indicator');

        let highlightedIdx = -1;

        function updateRowStockDisplay(book) {
            if (!book) {
                qtyInput.max = 5;
                stockIndicator.textContent = '';
                clearBtn.classList.remove('visible');
                return;
            }

            const maxBorrow = Math.min(book.stok, 5);
            qtyInput.max = Math.max(1, maxBorrow);
            if (parseInt(qtyInput.value || '1', 10) > maxBorrow && maxBorrow > 0) {
                qtyInput.value = maxBorrow;
            }

            stockIndicator.textContent = `Tersedia ${book.stok} eksemplar di rak`;
            stockIndicator.style.color = 'var(--success)';
            clearBtn.classList.add('visible');
        }

        function renderBookOptions(keyword) {
            const q = keyword.trim().toLowerCase();
            const pickedElsewhere = getSelectedBookIdsExcept(row);

            const matches = BUKU_LIST.filter(book => {
                if (!q) return true;
                return book.judul.toLowerCase().includes(q)
                    || book.kode.toLowerCase().includes(q)
                    || (book.penulis || '').toLowerCase().includes(q);
            }).slice(0, 14);

            highlightedIdx = -1;

            if (matches.length === 0) {
                dropdown.innerHTML = '<div class="ac-empty">Buku tidak ditemukan. Coba judul atau kode buku lain.</div>';
                dropdown.classList.add('open');
                return;
            }

            dropdown.innerHTML = matches.map(book => {
                const isOutOfStock = book.stok <= 0;
                const isDuplicate = pickedElsewhere.has(String(book.id));
                const isDisabled = isOutOfStock || isDuplicate;

                let badgeHtml = `<span class="ac-stock-badge ok">Tersedia: ${book.stok} eks</span>`;
                if (isOutOfStock) {
                    badgeHtml = '<span class="ac-stock-badge empty">Stok Habis</span>';
                } else if (isDuplicate) {
                    badgeHtml = '<span class="ac-stock-badge picked">Sudah Dipilih</span>';
                }

                return `
                    <button
                        type="button"
                        class="ac-option ${isDisabled ? 'is-disabled' : ''}"
                        data-book-id="${book.id}"
                        aria-disabled="${isDisabled ? 'true' : 'false'}"
                        role="option"
                    >
                        <div class="ac-option-main">
                            <div class="ac-option-title">${escapeHtml(book.judul)}</div>
                            <div class="ac-option-sub">
                                <span class="ac-code-tag">${escapeHtml(book.kode)}</span>
                                <span>${escapeHtml(book.penulis)}</span>
                            </div>
                        </div>
                        ${badgeHtml}
                    </button>
                `;
            }).join('');

            dropdown.classList.add('open');
        }

        function selectBook(bookId) {
            const book = bukuMap.get(String(bookId));
            if (!book || book.stok <= 0) return;

            if (getSelectedBookIdsExcept(row).has(String(book.id))) {
                return;
            }

            idInput.value = book.id;
            searchInput.value = `${book.kode} — ${book.judul}`;
            dropdown.classList.remove('open');
            updateRowStockDisplay(book);
        }

        function clearBookSelection() {
            idInput.value = '';
            searchInput.value = '';
            updateRowStockDisplay(null);
            searchInput.focus();
            renderBookOptions('');
        }

        searchInput.addEventListener('focus', () => {
            const query = idInput.value ? '' : searchInput.value;
            renderBookOptions(query);
        });

        searchInput.addEventListener('input', () => {
            if (idInput.value) {
                idInput.value = '';
                updateRowStockDisplay(null);
            }
            renderBookOptions(searchInput.value);
        });

        searchInput.addEventListener('keydown', e => {
            if (!dropdown.classList.contains('open')) return;
            const enabledOptions = Array.from(dropdown.querySelectorAll('.ac-option:not(.is-disabled)'));
            if (!enabledOptions.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightedIdx = (highlightedIdx + 1) % enabledOptions.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightedIdx = (highlightedIdx - 1 + enabledOptions.length) % enabledOptions.length;
            } else if (e.key === 'Enter' && highlightedIdx >= 0) {
                e.preventDefault();
                const chosen = enabledOptions[highlightedIdx];
                if (chosen) selectBook(chosen.dataset.bookId);
                return;
            } else if (e.key === 'Escape') {
                dropdown.classList.remove('open');
                return;
            }

            dropdown.querySelectorAll('.ac-option').forEach(el => el.classList.remove('is-highlighted'));
            enabledOptions[highlightedIdx]?.classList.add('is-highlighted');
            enabledOptions[highlightedIdx]?.scrollIntoView({ block: 'nearest' });
        });

        dropdown.addEventListener('mousedown', e => {
            const option = e.target.closest('.ac-option');
            if (!option || option.classList.contains('is-disabled')) {
                e.preventDefault();
                return;
            }
            e.preventDefault();
            selectBook(option.dataset.bookId);
        });

        clearBtn.addEventListener('click', clearBookSelection);

        qtyInput.addEventListener('change', () => {
            const max = parseInt(qtyInput.max || '5', 10);
            const val = parseInt(qtyInput.value || '1', 10);
            if (val > max) {
                alert(`Jumlah tidak boleh melebihi batas/stok tersedia (${max} eksemplar).`);
                qtyInput.value = max;
            } else if (val < 1) {
                qtyInput.value = 1;
            }
        });

        row.querySelector('.btn-remove-row')?.addEventListener('click', () => {
            row.remove();
            updateRemoveButtons();
        });

        document.addEventListener('click', e => {
            if (!row.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });

        // Restore pre-filled book value on validation error
        if (idInput.value && bukuMap.has(String(idInput.value))) {
            const book = bukuMap.get(String(idInput.value));
            searchInput.value = `${book.kode} — ${book.judul}`;
            updateRowStockDisplay(book);
        }
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('#bookRowsContainer .book-item-row');
        rows.forEach(r => {
            const btn = r.querySelector('.btn-remove-row');
            if (btn) {
                btn.style.display = rows.length > 1 ? 'flex' : 'none';
            }
        });
    }

    function addBookRow() {
        const container = document.getElementById('bookRowsContainer');
        const rows = container.querySelectorAll('.book-item-row');
        if (rows.length >= 5) {
            alert('Maksimal peminjaman dalam satu transaksi adalah 5 judul buku.');
            return;
        }

        const newRow = document.createElement('div');
        newRow.className = 'book-item-row';
        newRow.dataset.index = rowIndex;

        newRow.innerHTML = `
            <div class="book-grid">
                <div class="field" style="margin-bottom:0;">
                    <label style="font-size:11.5px; margin-bottom:4px;">Pilih Judul Buku <span style="color:var(--danger)">*</span></label>
                    <input type="hidden" class="book-id-input" name="buku[${rowIndex}][id_buku]" value="">
                    <div class="ac-wrapper">
                        <div class="ac-input-wrap">
                            <svg class="ac-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input
                                type="text"
                                class="input ac-input book-search-input"
                                placeholder="Ketik judul atau kode buku (mis. MTK-002)..."
                                autocomplete="off"
                                aria-label="Cari judul atau kode buku"
                            >
                            <button type="button" class="ac-clear-btn book-clear-btn" title="Hapus pilihan buku" aria-label="Hapus pilihan buku">&times;</button>
                        </div>
                        <div class="ac-dropdown book-suggestions" role="listbox" aria-label="Daftar saran buku"></div>
                    </div>
                    <div class="stock-indicator"></div>
                </div>

                <div class="field" style="margin-bottom:0;">
                    <label style="font-size:11.5px; margin-bottom:4px;">Jumlah (Eks)</label>
                    <input class="input book-qty" type="number" name="buku[${rowIndex}][jumlah]"
                           value="1" min="1" max="5" required>
                </div>

                <button type="button" class="btn-remove-row" title="Hapus baris">&times;</button>
            </div>
        `;

        container.appendChild(newRow);
        initBookAutocomplete(newRow);
        rowIndex++;
        updateRemoveButtons();
        newRow.querySelector('.book-search-input')?.focus();
    }

    // Initialize initial rows & Add Row button
    document.querySelectorAll('#bookRowsContainer .book-item-row').forEach(initBookAutocomplete);
    document.getElementById('btnAddBookRow')?.addEventListener('click', addBookRow);

    // Client-side validation on submit
    document.getElementById('formPinjam').addEventListener('submit', function(e) {
        const memberId = document.getElementById('id_anggota').value;
        if (!memberId) {
            e.preventDefault();
            document.getElementById('anggotaClientError')?.classList.remove('is-hidden');
            document.getElementById('anggotaSearchInput')?.focus();
            return;
        }

        const selectedBooks = [];
        const rows = document.querySelectorAll('#bookRowsContainer .book-item-row');
        for (const row of rows) {
            const bookInput = row.querySelector('.book-id-input');
            const searchInput = row.querySelector('.book-search-input');
            const val = bookInput?.value;

            if (!val) {
                e.preventDefault();
                alert('Silakan pilih judul buku dari daftar saran pada semua baris.');
                searchInput?.focus();
                return;
            }

            if (selectedBooks.includes(val)) {
                e.preventDefault();
                alert('Judul buku yang sama tidak boleh dipilih dua kali. Silakan sesuaikan jumlah eksemplar di baris yang sama.');
                searchInput?.focus();
                return;
            }

            selectedBooks.push(val);
        }
    });
</script>
@endpush

@endsection
