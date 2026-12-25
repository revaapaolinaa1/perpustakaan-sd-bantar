@extends('layouts.admin')

@section('title', 'Proses Pengembalian Buku')
@section('page-heading', 'Proses Pengembalian Buku')
@section('page-description', 'Catat pengembalian buku, periksa kondisi buku fisik, dan hitung denda keterlambatan.')

@push('styles')
<style>
    .return-form-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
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
    .loan-summary-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: var(--radius-sm);
        padding: 16px;
        margin-top: 14px;
        font-size: 13px;
    }
    .book-return-item {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        margin-bottom: 14px;
    }
    .book-return-item:last-child {
        margin-bottom: 0;
    }
    .late-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        font-size: 12.5px;
        margin-top: 12px;
    }

    @media (max-width: 900px) {
        .return-form-grid { grid-template-columns: 1fr; }
    }

    /* ── SEARCHABLE LOAN COMBOBOX ───────────────────────── */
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
        width: 16px;
        height: 16px;
        color: var(--text-light);
        pointer-events: none;
    }
    .ac-input {
        padding-left: 36px !important;
        padding-right: 34px !important;
        background: var(--surface) !important;
    }
    .ac-clear-btn {
        position: absolute;
        right: 8px;
        width: 24px;
        height: 24px;
        border: none;
        border-radius: 50%;
        background: var(--bg);
        color: var(--text-muted);
        font-size: 15px;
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
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        max-height: 280px;
        overflow-y: auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        box-shadow: 0 14px 30px -8px rgba(15, 23, 42, 0.18);
        z-index: 45;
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
        align-items: flex-start;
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
    .ac-option.is-selected {
        background: #f0f7f4;
    }
    .ac-option-main {
        min-width: 0;
        flex: 1;
    }
    .ac-option-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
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
    }
    .ac-option-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ac-loan-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 99px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ac-loan-badge.normal {
        background: var(--info-bg);
        color: var(--info);
    }
    .ac-loan-badge.late {
        background: var(--danger-bg);
        color: var(--danger);
    }
    .ac-empty {
        padding: 16px 12px;
        text-align: center;
        font-size: 12.5px;
        color: var(--text-muted);
    }
</style>
@endpush

@section('content')

@if($errors->any())
    <div class="flash error" style="margin-bottom: 20px;">
        <strong>Perhatian!</strong> Terjadi kesalahan dalam pemrosesan pengembalian:
        <ul style="margin-top: 6px; margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pengembalian.store') }}" method="POST" id="formPengembalian">
    @csrf

    <div class="return-form-grid">
        {{-- KOLOM KIRI: PILIH TRANSAKSI & TANGGAL --}}
        <div>
            <div class="form-card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>1. Pilih Transaksi Peminjaman</span>
                </div>

                @php
                    $loanOptionsPayload = $activeLoans->map(function ($loan) {
                        $kodeTransaksi = 'PMJ-' . str_pad((string) $loan->id_peminjaman, 5, '0', STR_PAD_LEFT);
                        $namaPeminjam = $loan->anggota->nama ?? 'Anggota';
                        $nomorInduk = $loan->anggota->nomor_induk ?? '-';
                        $tipeAnggota = ucfirst($loan->anggota->tipe_anggota ?? '-');
                        $kelas = $loan->anggota?->kelas ? 'Kls ' . $loan->anggota->kelas : '';
                        $tipeKelas = trim($tipeAnggota . ($kelas !== '' ? ' · ' . $kelas : ''));
                        $judulBukuList = $loan->detailPeminjaman
                            ->map(fn ($detail) => $detail->buku->judul ?? 'Buku')
                            ->filter()
                            ->values();
                        $kodeBukuList = $loan->detailPeminjaman
                            ->map(fn ($detail) => $detail->buku->kode_buku ?? '')
                            ->filter()
                            ->values();
                        $isLoanLate = \Carbon\Carbon::today()->gt($loan->batas_kembali);

                        return [
                            'id_peminjaman' => $loan->id_peminjaman,
                            'kode_transaksi' => $kodeTransaksi,
                            'nama_peminjam' => $namaPeminjam,
                            'nomor_induk' => $nomorInduk,
                            'tipe_kelas' => $tipeKelas,
                            'sisa_item' => $loan->detailPeminjaman->count(),
                            'buku_ringkas' => $judulBukuList->implode(', '),
                            'is_late' => $isLoanLate,
                            'batas_kembali' => $loan->batas_kembali->translatedFormat('d M Y'),
                            'label' => "#{$kodeTransaksi} — {$namaPeminjam} ({$nomorInduk})",
                            'search_blob' => strtolower(implode(' ', [
                                '#' . $kodeTransaksi,
                                $kodeTransaksi,
                                (string) $loan->id_peminjaman,
                                $namaPeminjam,
                                $nomorInduk,
                                $tipeKelas,
                                $judulBukuList->implode(' '),
                                $kodeBukuList->implode(' '),
                            ])),
                            'url' => route('pengembalian.create', ['id_peminjaman' => $loan->id_peminjaman]),
                        ];
                    })->values();

                    $selectedLoanLabel = $selectedLoan
                        ? ('#PMJ-' . str_pad((string) $selectedLoan->id_peminjaman, 5, '0', STR_PAD_LEFT) . ' — ' . ($selectedLoan->anggota->nama ?? 'Anggota') . ' (' . ($selectedLoan->anggota->nomor_induk ?? '-') . ')')
                        : '';
                @endphp

                <div class="field">
                    <label for="loan_search_input">Peminjaman Berjalan <span style="color:var(--danger)">*</span></label>
                    <input type="hidden" id="selected_loan_sync" value="{{ $selectedLoan->id_peminjaman ?? '' }}">
                    <div class="ac-wrapper" id="loanCombobox">
                        <div class="ac-input-wrap">
                            <svg class="ac-search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <input
                                type="text"
                                id="loan_search_input"
                                class="input ac-input"
                                value="{{ $selectedLoanLabel }}"
                                placeholder="{{ $activeLoans->isEmpty() ? 'Belum ada transaksi peminjaman yang sedang berjalan' : 'Ketik kode (PMJ-00009), nama peminjam, NIS/NIP, atau judul buku...' }}"
                                autocomplete="off"
                                role="combobox"
                                aria-autocomplete="list"
                                aria-expanded="false"
                                aria-controls="loan_dropdown"
                                @disabled($activeLoans->isEmpty())
                            >
                            <button
                                type="button"
                                id="loan_clear_btn"
                                class="ac-clear-btn {{ $selectedLoanLabel !== '' ? 'visible' : '' }}"
                                title="Bersihkan pilihan"
                                aria-label="Bersihkan pilihan"
                            >&times;</button>
                        </div>
                        <div id="loan_dropdown" class="ac-dropdown" role="listbox" aria-label="Daftar peminjaman berjalan"></div>
                    </div>

                    @if($activeLoans->isEmpty())
                        <div class="hint" style="color: var(--warning);">Saat ini tidak ada transaksi peminjaman berjalan yang perlu dikembalikan.</div>
                    @else
                        <div class="hint">Ketik kode transaksi, nama peminjam, NIS/NIP, atau judul buku, lalu klik atau tekan Enter.</div>
                    @endif
                </div>

                @if($selectedLoan)
                    @php
                        $today = \Carbon\Carbon::today();
                        $batas = \Carbon\Carbon::parse($selectedLoan->batas_kembali);
                        $isLate = $today->gt($batas);
                        $lateDays = $isLate ? $today->diffInDays($batas) : 0;
                    @endphp
                    <div class="loan-summary-box">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom: 8px;">
                            <div style="font-weight: 700; color: var(--navy); font-size: 14px;">
                                Transaksi #PMJ-{{ str_pad($selectedLoan->id_peminjaman, 5, '0', STR_PAD_LEFT) }}
                            </div>
                            <a href="{{ route('pengembalian.create') }}" style="font-size: 12px; font-weight: 600; color: var(--danger); text-decoration: none;">
                                Bersihkan Pilihan
                            </a>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Peminjam:</span>
                                <strong>{{ $selectedLoan->anggota->nama ?? '—' }} ({{ $selectedLoan->anggota->nomor_induk ?? '—' }})</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Tipe & Kelas:</span>
                                <span>{{ ucfirst($selectedLoan->anggota->tipe_anggota ?? '—') }} {{ $selectedLoan->anggota->kelas ? 'Kls ' . $selectedLoan->anggota->kelas : '' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Tanggal Pinjam:</span>
                                <span>{{ $selectedLoan->tanggal_pinjam->translatedFormat('d M Y') }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Jatuh Tempo:</span>
                                <strong style="color: {{ $isLate ? 'var(--danger)' : 'var(--text)' }};">
                                    {{ $selectedLoan->batas_kembali->translatedFormat('d M Y') }}
                                </strong>
                            </div>
                        </div>

                        @if($isLate)
                            <div class="late-alert">
                                <strong>Terlambat {{ $lateDays }} Hari!</strong><br>
                                Melewati batas waktu pinjam ({{ $selectedLoan->batas_kembali->translatedFormat('d M Y') }}). Perhitungan denda otomatis: Rp 500 per hari / buku.
                            </div>
                        @else
                            <div style="margin-top: 10px; font-size: 12px; color: var(--success); font-weight: 600;">
                                Dikembalikan tepat waktu (bebas denda keterlambatan).
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            @if($selectedLoan)
                <div class="form-card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>2. Tanggal Pengembalian Aktual</span>
                    </div>
                    <div class="field">
                        <label for="tanggal_kembali">Tanggal Diterima Petugas <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="date" id="tanggal_kembali" name="tanggal_kembali"
                               value="{{ old('tanggal_kembali', $defaultTglKembali) }}" required onchange="recalculateLateFines()">
                        <div class="hint">Tanggal saat buku fisik diserahkan ke meja pelayanan perpustakaan.</div>
                    </div>
                </div>
            @endif
        </div>

        {{-- KOLOM KANAN: BUKU YANG DIKEMBALIKAN & KONDISI --}}
        <div>
            @if($selectedLoan)
                <input type="hidden" name="id_peminjaman" value="{{ $selectedLoan->id_peminjaman }}">

                <div class="form-card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>3. Buku Fisik yang Dikembalikan & Kondisi</span>
                    </div>

                    @php
                        $unreturnedItems = $selectedLoan->detailPeminjaman->where('status_item', 'dipinjam');
                    @endphp

                    @forelse($unreturnedItems as $idx => $detail)
                        @php
                            $estDenda = $isLate ? ($lateDays * 500 * $detail->jumlah) : 0;
                        @endphp
                        <div class="book-return-item">
                            <input type="hidden" name="items[{{ $idx }}][id_detail]" value="{{ $detail->id_detail }}">

                            <div style="font-weight: 700; color: var(--text); font-size: 13.5px; margin-bottom: 4px;">
                                {{ $detail->buku->judul ?? 'Judul Buku' }}
                            </div>
                            <div class="muted" style="margin-bottom: 12px;">
                                Kode: <code>{{ $detail->buku->kode_buku ?? '—' }}</code> &middot; Jumlah: <strong>{{ $detail->jumlah }} eksemplar</strong>
                            </div>

                            <div class="form-grid">
                                <div class="field" style="margin-bottom: 0;">
                                    <label style="font-size: 11.5px;">Kondisi Buku Saat Ini <span style="color:var(--danger)">*</span></label>
                                    <select class="select" name="items[{{ $idx }}][kondisi_buku]" required>
                                        <option value="baik" selected>Baik (Stok kembali)</option>
                                        <option value="rusak">Rusak (Perlu perbaikan)</option>
                                        <option value="hilang">Hilang (Stok tidak kembali)</option>
                                    </select>
                                </div>

                                <div class="field" style="margin-bottom: 0;">
                                    <label style="font-size: 11.5px;">Denda Keterlambatan (Rp)</label>
                                    <input class="input denda-input" type="number" name="items[{{ $idx }}][denda]"
                                           value="{{ $estDenda }}" min="0" step="500">
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="padding: 20px;">
                            <strong>Semua buku pada transaksi ini sudah selesai dikembalikan!</strong>
                        </div>
                    @endforelse

                    <div style="margin-top: 16px; padding: 12px; background: #f0fdf4; border: 1px dashed #86efac; border-radius: var(--radius-sm); font-size: 12px; color: #166534; display: flex; align-items: flex-start; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:#166534;flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div><strong>Pembaruan Stok Otomatis:</strong> Buku berstatus Baik atau Rusak akan otomatis ditambahkan kembali ke stok tersedia perpustakaan. Pengembalian ganda dicegah secara ketat di backend.</div>
                    </div>

                    <div class="form-actions" style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
                        <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 11px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Konfirmasi & Simpan Pengembalian
                        </button>
                        <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </div>
            @else
                <div class="form-card" style="text-align: center; padding: 48px 24px;">
                    <div style="margin-bottom: 12px; color: var(--text-light); display: flex; justify-content: center;" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:38px;height:38px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </div>
                    <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 6px;">Pilih Transaksi Peminjaman</h3>
                    <p style="color: var(--text-muted); font-size: 13px; max-width: 320px; margin: 0 auto;">
                        Silakan pilih transaksi peminjaman aktif di sebelah kiri untuk melihat buku yang dipinjam dan memproses pengembaliannya.
                    </p>
                </div>
            @endif
        </div>
    </div>
</form>

@push('scripts')
<script>
    (() => {
        const loanOptions = @json($loanOptionsPayload);
        const resetUrl = @json(route('pengembalian.create'));
        const selectedLoanId = @json($selectedLoan?->id_peminjaman);
        const selectedLoanLabel = @json($selectedLoanLabel);

        const wrapper = document.getElementById('loanCombobox');
        const input = document.getElementById('loan_search_input');
        const clearBtn = document.getElementById('loan_clear_btn');
        const dropdown = document.getElementById('loan_dropdown');
        const syncInput = document.getElementById('selected_loan_sync');

        if (!wrapper || !input || !dropdown) {
            return;
        }

        let filteredOptions = [...loanOptions];
        let highlightedIndex = -1;

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text == null ? '' : String(text);
            return div.innerHTML;
        }

        function syncClearButton() {
            if (!clearBtn) return;
            const hasValue = input.value.trim() !== '' || Boolean(selectedLoanId);
            clearBtn.classList.toggle('visible', hasValue);
        }

        function openDropdown() {
            if (loanOptions.length === 0) return;
            dropdown.classList.add('open');
            input.setAttribute('aria-expanded', 'true');
        }

        function closeDropdown() {
            dropdown.classList.remove('open');
            input.setAttribute('aria-expanded', 'false');
            highlightedIndex = -1;
        }

        function filterLoans(rawQuery) {
            const query = (rawQuery || '').trim().toLowerCase();
            if (query === '' || (selectedLoanLabel && rawQuery === selectedLoanLabel)) {
                return [...loanOptions];
            }
            const terms = query.split(/\s+/).filter(Boolean);
            return loanOptions.filter((item) => terms.every((term) => item.search_blob.includes(term)));
        }

        function selectLoan(item) {
            if (!item || !item.url) return;
            input.value = item.label;
            if (syncInput) {
                syncInput.value = item.id_peminjaman;
            }
            closeDropdown();
            window.location.href = item.url;
        }

        function renderOptions() {
            if (loanOptions.length === 0) {
                dropdown.innerHTML = '<div class="ac-empty">Belum ada transaksi peminjaman berjalan.</div>';
                return;
            }

            if (filteredOptions.length === 0) {
                dropdown.innerHTML = '<div class="ac-empty">Tidak ada transaksi yang cocok dengan kata kunci tersebut.</div>';
                return;
            }

            dropdown.innerHTML = filteredOptions.map((item, idx) => {
                const isSelected = Number(selectedLoanId) === Number(item.id_peminjaman);
                const isHighlighted = idx === highlightedIndex;
                const badgeClass = item.is_late ? 'late' : 'normal';
                const badgeText = item.is_late
                    ? `Terlambat · ${item.sisa_item} buku`
                    : `${item.sisa_item} buku dipinjam`;

                return `
                    <button
                        type="button"
                        class="ac-option ${isSelected ? 'is-selected' : ''} ${isHighlighted ? 'is-highlighted' : ''}"
                        role="option"
                        aria-selected="${isSelected ? 'true' : 'false'}"
                        data-index="${idx}"
                    >
                        <div class="ac-option-main">
                            <div class="ac-option-title">
                                <span class="ac-code-tag">#${escapeHtml(item.kode_transaksi)}</span>
                                <span>${escapeHtml(item.nama_peminjam)}</span>
                            </div>
                            <div class="ac-option-sub">
                                ${escapeHtml(item.nomor_induk)} (${escapeHtml(item.tipe_kelas)}) &middot; Buku: ${escapeHtml(item.buku_ringkas || '-')}
                            </div>
                        </div>
                        <span class="ac-loan-badge ${badgeClass}">${escapeHtml(badgeText)}</span>
                    </button>
                `;
            }).join('');

            if (highlightedIndex >= 0) {
                const activeEl = dropdown.querySelector(`.ac-option[data-index="${highlightedIndex}"]`);
                activeEl?.scrollIntoView({ block: 'nearest' });
            }
        }

        input.addEventListener('focus', () => {
            filteredOptions = filterLoans(input.value);
            highlightedIndex = filteredOptions.length > 0 ? 0 : -1;
            renderOptions();
            openDropdown();
        });

        input.addEventListener('click', () => {
            filteredOptions = filterLoans(input.value);
            renderOptions();
            openDropdown();
        });

        input.addEventListener('input', () => {
            syncClearButton();
            filteredOptions = filterLoans(input.value);
            highlightedIndex = filteredOptions.length > 0 ? 0 : -1;
            renderOptions();
            openDropdown();
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!dropdown.classList.contains('open')) {
                    filteredOptions = filterLoans(input.value);
                }
                if (filteredOptions.length > 0) {
                    highlightedIndex = (highlightedIndex + 1) % filteredOptions.length;
                    renderOptions();
                    openDropdown();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (filteredOptions.length > 0) {
                    highlightedIndex = highlightedIndex <= 0 ? filteredOptions.length - 1 : highlightedIndex - 1;
                    renderOptions();
                    openDropdown();
                }
            } else if (e.key === 'Enter') {
                if (dropdown.classList.contains('open')) {
                    e.preventDefault();
                    const picked = filteredOptions[highlightedIndex >= 0 ? highlightedIndex : 0];
                    if (picked) {
                        selectLoan(picked);
                    }
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });

        dropdown.addEventListener('mousedown', (e) => {
            const optionBtn = e.target.closest('.ac-option[data-index]');
            if (optionBtn) {
                e.preventDefault();
                const idx = Number(optionBtn.dataset.index);
                selectLoan(filteredOptions[idx]);
            }
        });

        clearBtn?.addEventListener('click', () => {
            if (selectedLoanId && input.value.trim() === selectedLoanLabel.trim()) {
                window.location.href = resetUrl;
                return;
            }
            if (selectedLoanId && input.value.trim() === '') {
                window.location.href = resetUrl;
                return;
            }
            input.value = '';
            if (syncInput && !selectedLoanId) {
                syncInput.value = '';
            }
            syncClearButton();
            filteredOptions = [...loanOptions];
            highlightedIndex = filteredOptions.length > 0 ? 0 : -1;
            renderOptions();
            openDropdown();
            input.focus();
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        syncClearButton();
    })();
</script>
@endpush

@endsection
