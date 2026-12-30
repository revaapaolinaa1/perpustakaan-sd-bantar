@extends('layouts.admin')

@section('title', 'Proses Pengembalian Buku')
@section('page-heading', 'Proses Pengembalian Buku')
@section('page-description', 'Catat pengembalian buku, periksa kondisi buku fisik, dan hitung denda keterlambatan.')

@push('styles')
<style>
    .return-form-grid {
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        gap: 24px;
        align-items: start;
    }
    .page-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .page-action-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: var(--text-muted);
    }
    .active-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 99px;
        background: var(--info-bg);
        color: var(--info);
        font-size: 12px;
        font-weight: 700;
    }
    .active-count-pill.empty {
        background: var(--success-bg);
        color: var(--success);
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
        justify-content: space-between;
        gap: 8px;
    }
    .card-title-left {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* ── ACTIVE LOANS LIST CARDS ────────────────────────── */
    .active-list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 16px 0 10px;
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .active-loan-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        max-height: 410px;
        overflow-y: auto;
        padding-right: 2px;
    }
    .active-loan-item {
        display: block;
        width: 100%;
        text-align: left;
        text-decoration: none;
        background: #fafbfc;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 12px 13px;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease, transform 0.12s ease;
    }
    .active-loan-item:hover {
        background: var(--accent-light);
        border-color: var(--accent);
        transform: translateY(-1px);
    }
    .active-loan-item.is-selected {
        background: #f0f7f4;
        border-color: #16a34a;
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.12);
    }
    .ali-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 5px;
    }
    .ali-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 700;
        color: #1E3A5F;
        background: #eef3fa;
        padding: 2px 7px;
        border-radius: 5px;
    }
    .ali-name {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.3;
    }
    .ali-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .ali-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
        padding-top: 7px;
        border-top: 1px dashed #e2e8f0;
        font-size: 11.5px;
        color: var(--text-muted);
    }
    .ali-meta strong {
        color: var(--text);
    }
    .ali-badge {
        display: inline-flex;
        align-items: center;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 99px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .ali-badge.late {
        background: #fee2e2;
        color: #b91c1c;
    }
    .ali-badge.today {
        background: #fef3c7;
        color: #b45309;
    }
    .ali-badge.active {
        background: #e0f2fe;
        color: #0369a1;
    }
    .list-empty-box {
        text-align: center;
        padding: 28px 18px;
        border: 1px dashed #cbd5e1;
        border-radius: var(--radius-sm);
        background: #f8fafc;
        margin-top: 12px;
    }
    .list-empty-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 10px;
        border-radius: 12px;
        background: var(--success-bg);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .list-empty-box strong {
        display: block;
        font-size: 14px;
        color: var(--text);
        margin-bottom: 4px;
    }
    .list-empty-box p {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }
    .fine-policy-strip {
        margin-top: 16px;
        padding: 10px 13px;
        border-radius: var(--radius-sm);
        background: #faf8f5;
        border: 1px solid #e2dace;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 12px;
        color: #1E3A5F;
    }
    .fine-policy-strip .policy-left {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }
    .fine-policy-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16a34a;
        flex-shrink: 0;
    }

    /* ── GUIDE CARD (EMPTY RIGHT PANEL) ─────────────────── */
    .guide-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 4px;
    }
    .guide-card-sub {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-bottom: 18px;
    }
    .guide-steps {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .guide-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 14px;
        border-radius: var(--radius-sm);
        background: #faf8f5;
        border: 1px solid #e8e1d5;
    }
    .guide-step-num {
        width: 28px;
        height: 28px;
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
    .guide-step-body strong {
        display: block;
        font-size: 13.5px;
        color: var(--text);
        margin-bottom: 2px;
    }
    .guide-step-body span {
        display: block;
        font-size: 12.5px;
        color: var(--text-muted);
        line-height: 1.45;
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

<div class="page-action-bar">
    <div class="page-action-meta">
        @if($activeLoans->isEmpty())
            <span class="active-count-pill empty">● 0 Peminjaman Aktif</span>
        @else
            <span class="active-count-pill">● {{ $activeLoans->count() }} Peminjaman Aktif</span>
        @endif
        <span>Pilih transaksi di panel kiri untuk memproses pengembalian.</span>
    </div>
    <a href="{{ route('pengembalian.index') }}" class="btn btn-light btn-sm">
        &larr; Kembali ke Daftar Pengembalian
    </a>
</div>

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
                    <div class="card-title-left">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>1. Pilih Transaksi Peminjaman</span>
                    </div>
                </div>

                @php
                    $todayCarbon = \Carbon\Carbon::today();
                    $sortedActiveLoans = $activeLoans->sortBy(function ($loan) {
                        return $loan->batas_kembali ? $loan->batas_kembali->timestamp : PHP_INT_MAX;
                    })->values();

                    $loanOptionsPayload = $sortedActiveLoans->map(function ($loan) use ($todayCarbon) {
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

                        $batas = \Carbon\Carbon::parse($loan->batas_kembali)->startOfDay();
                        $isLoanLate = $todayCarbon->gt($batas);
                        $isDueToday = $todayCarbon->isSameDay($batas);
                        $lateDaysCount = $isLoanLate ? (int) abs($todayCarbon->diffInDays($batas)) : 0;

                        if ($isLoanLate) {
                            $statusKind = 'late';
                            $statusText = "Terlambat {$lateDaysCount} hari";
                        } elseif ($isDueToday) {
                            $statusKind = 'today';
                            $statusText = 'Jatuh Tempo Hari Ini';
                        } else {
                            $statusKind = 'active';
                            $statusText = 'Aktif';
                        }

                        return [
                            'id_peminjaman' => $loan->id_peminjaman,
                            'kode_transaksi' => $kodeTransaksi,
                            'nama_peminjam' => $namaPeminjam,
                            'nomor_induk' => $nomorInduk,
                            'tipe_kelas' => $tipeKelas,
                            'sisa_item' => $loan->detailPeminjaman->count(),
                            'buku_ringkas' => $judulBukuList->implode(', '),
                            'is_late' => $isLoanLate,
                            'status_kind' => $statusKind,
                            'status_text' => $statusText,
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
                        <div class="list-empty-box">
                            <div class="list-empty-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <strong>Semua buku sudah dikembalikan</strong>
                            <p>Tidak ada transaksi peminjaman aktif yang menunggu pengembalian saat ini.</p>
                            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                                + Catat Peminjaman Baru
                            </a>
                        </div>
                    @else
                        <div class="hint">Ketik kode transaksi, nama peminjam, NIS/NIP, atau judul buku, lalu klik kartu di bawah.</div>

                        <div class="active-list-header">
                            <span>Peminjaman Aktif</span>
                            <span id="activeListCountLabel">
                                Menampilkan {{ min($loanOptionsPayload->count(), 8) }} dari {{ $loanOptionsPayload->count() }}
                            </span>
                        </div>

                        <div class="active-loan-list" id="activeLoanList">
                            @foreach($loanOptionsPayload->take(8) as $item)
                                @php
                                    $isCardSelected = $selectedLoan && (int) $selectedLoan->id_peminjaman === (int) $item['id_peminjaman'];
                                @endphp
                                <a href="{{ $item['url'] }}" class="active-loan-item {{ $isCardSelected ? 'is-selected' : '' }}">
                                    <div class="ali-top">
                                        <span class="ali-code">#{{ $item['kode_transaksi'] }}</span>
                                        <span class="ali-badge {{ $item['status_kind'] }}">{{ $item['status_text'] }}</span>
                                    </div>
                                    <div class="ali-name">{{ $item['nama_peminjam'] }}</div>
                                    <div class="ali-sub">{{ $item['nomor_induk'] }} &middot; {{ $item['tipe_kelas'] }}</div>
                                    <div class="ali-meta">
                                        <span><strong>{{ $item['sisa_item'] }}</strong> buku</span>
                                        <span>&middot;</span>
                                        <span>Jatuh tempo: <strong>{{ $item['batas_kembali'] }}</strong></span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="fine-policy-strip">
                        <div class="policy-left">
                            <span class="fine-policy-dot" aria-hidden="true"></span>
                            <span>Kebijakan Denda: <strong>Aktif</strong></span>
                        </div>
                        <span>Tarif: <strong>Rp 500</strong> / hari / buku</span>
                    </div>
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
                <div class="form-card">
                    <div class="card-title">
                        <div class="card-title-left">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Panduan Proses Pengembalian</span>
                        </div>
                    </div>

                    <div class="guide-card-title">Siap Memproses Pengembalian Buku</div>
                    <p class="guide-card-sub">Ikuti 3 langkah singkat berikut untuk mencatat pengembalian dengan rapi:</p>

                    <div class="guide-steps">
                        <div class="guide-step">
                            <div class="guide-step-num">1</div>
                            <div class="guide-step-body">
                                <strong>Pilih transaksi peminjaman aktif</strong>
                                <span>Klik salah satu kartu peminjaman di panel kiri atau cari berdasarkan kode, nama siswa/guru, NIS/NIP, atau judul buku.</span>
                            </div>
                        </div>
                        <div class="guide-step">
                            <div class="guide-step-num">2</div>
                            <div class="guide-step-body">
                                <strong>Periksa buku &amp; kondisi fisik</strong>
                                <span>Pastikan judul dan jumlah eksemplar sesuai, lalu tentukan kondisi fisik buku (Baik, Rusak, atau Hilang).</span>
                            </div>
                        </div>
                        <div class="guide-step">
                            <div class="guide-step-num">3</div>
                            <div class="guide-step-body">
                                <strong>Cek denda &amp; simpan tanda terima</strong>
                                <span>Periksa perhitungan denda otomatis jika terlambat, lalu simpan untuk memperbarui stok dan mencetak bukti tanda terima.</span>
                            </div>
                        </div>
                    </div>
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
        const activeLoanListEl = document.getElementById('activeLoanList');
        const activeListCountLabel = document.getElementById('activeListCountLabel');
        const MAX_LIST_ITEMS = 8;

        if (!wrapper || !input || !dropdown) {
            return;
        }

        function renderActiveLoanCards(items) {
            if (!activeLoanListEl) return;

            const shown = items.slice(0, MAX_LIST_ITEMS);
            if (activeListCountLabel) {
                activeListCountLabel.textContent = items.length === 0
                    ? '0 hasil'
                    : `Menampilkan ${shown.length} dari ${items.length}`;
            }

            if (items.length === 0) {
                activeLoanListEl.innerHTML = '<div class="ac-empty" style="border:1px dashed var(--border); border-radius:var(--radius-sm);">Tidak ada transaksi aktif yang cocok dengan kata kunci.</div>';
                return;
            }

            activeLoanListEl.innerHTML = shown.map((item) => {
                const isSelected = Number(selectedLoanId) === Number(item.id_peminjaman);
                const badgeClass = item.status_kind || (item.is_late ? 'late' : 'active');
                const badgeText = item.status_text || (item.is_late ? 'Terlambat' : 'Aktif');

                return `
                    <a href="${escapeHtml(item.url)}" class="active-loan-item ${isSelected ? 'is-selected' : ''}">
                        <div class="ali-top">
                            <span class="ali-code">#${escapeHtml(item.kode_transaksi)}</span>
                            <span class="ali-badge ${escapeHtml(badgeClass)}">${escapeHtml(badgeText)}</span>
                        </div>
                        <div class="ali-name">${escapeHtml(item.nama_peminjam)}</div>
                        <div class="ali-sub">${escapeHtml(item.nomor_induk)} &middot; ${escapeHtml(item.tipe_kelas)}</div>
                        <div class="ali-meta">
                            <span><strong>${escapeHtml(item.sisa_item)}</strong> buku</span>
                            <span>&middot;</span>
                            <span>Jatuh tempo: <strong>${escapeHtml(item.batas_kembali)}</strong></span>
                        </div>
                    </a>
                `;
            }).join('');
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
            renderActiveLoanCards(filteredOptions);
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
            renderActiveLoanCards(filteredOptions);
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
