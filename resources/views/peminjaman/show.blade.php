@extends('layouts.admin')

@section('title', 'Bukti Tanda Terima Peminjaman #PMJ-' . str_pad($peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT))
@section('page-heading', 'Rincian Transaksi Peminjaman')
@section('page-description', 'Bukti tanda terima dan rincian peminjaman koleksi buku Perpustakaan SD Negeri 1 Bantar.')

@php
    $hariIndo = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $formatHariTanggalIndo = static function ($date) use ($hariIndo, $bulanIndo): string {
        if (! $date) {
            return '—';
        }
        $c = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);

        return sprintf('%s, %02d %s %d', $hariIndo[$c->dayOfWeekIso], $c->day, $bulanIndo[$c->month], $c->year);
    };

    $formatTanggalWaktuIndo = static function ($date) use ($bulanIndo): string {
        if (! $date) {
            return '—';
        }
        $c = ($date instanceof \Carbon\Carbon ? $date->copy() : \Carbon\Carbon::parse($date))->timezone('Asia/Jakarta');

        return sprintf('%02d %s %d, %s WIB', $c->day, $bulanIndo[$c->month], $c->year, $c->format('H:i'));
    };

    $kodeTransaksi = '#PMJ-' . str_pad((string) $peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT);
    $anggota = $peminjaman->anggota;
    $petugasNama = $peminjaman->petugas->name ?? $peminjaman->petugas->username ?? 'Petugas Perpustakaan';
    $totalEksemplar = (int) $peminjaman->detailPeminjaman->sum('jumlah');
@endphp

@push('styles')
<style>
    .page-body {
        background-color: #EFECE6;
    }

    .actions-bar {
        max-width: 760px;
        margin: 0 auto 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-receipt-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 15px;
        border-radius: 9px;
        background: #FAF8F5;
        border: 1px solid #D8D1C5;
        color: #1E3A5F;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .btn-receipt-back:hover {
        background: #ffffff;
        border-color: #1E3A5F;
    }

    .btn-receipt-print {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 9px;
        border: none;
        background: #1E3A5F;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 16px -4px rgba(30, 58, 95, 0.35);
        transition: all 0.15s ease;
    }
    .btn-receipt-print:hover {
        background: #142843;
        transform: translateY(-1px);
    }

    /* ── KARTU BUKTI PEMINJAMAN (SENADA STRUK PENGEMBALIAN) ── */
    .loan-receipt-card {
        max-width: 760px;
        margin: 0 auto 24px;
        background: #FAF8F5;
        border: 3px double #1E3A5F;
        border-radius: 14px;
        box-shadow: 0 18px 40px -14px rgba(30, 58, 95, 0.22);
        overflow: hidden;
        color: #1F2937;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-receipt-header {
        background: linear-gradient(135deg, #1E3A5F 0%, #152B47 100%);
        color: #FAF8F5;
        padding: 20px 26px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        border-bottom: 3px solid #D97706;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-brand-title {
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #ffffff;
        line-height: 1.25;
        margin: 0;
    }

    .loan-brand-sub {
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #FDE68A;
        margin-top: 4px;
    }

    .loan-brand-addr {
        font-size: 11px;
        color: rgba(250, 248, 245, 0.8);
        margin-top: 4px;
    }

    .loan-tx-badge {
        text-align: right;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 10px;
        padding: 8px 13px;
        flex-shrink: 0;
    }

    .loan-tx-label {
        font-size: 9.5px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: rgba(250, 248, 245, 0.76);
    }

    .loan-tx-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 16px;
        font-weight: 800;
        color: #ffffff;
        margin-top: 2px;
    }

    .loan-tx-date {
        font-size: 11px;
        color: #E2EEFB;
        margin-top: 3px;
    }

    .loan-receipt-body {
        padding: 20px 26px;
    }

    /* Status Banner */
    .loan-status-banner {
        border-radius: 10px;
        padding: 11px 15px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 12.5px;
        font-weight: 600;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-status-banner.ok {
        background: #E9F5EE;
        border: 1px solid #9BD3B2;
        color: #1B5E3F;
    }

    .loan-status-banner.late {
        background: #FEE2E2;
        border: 1px solid #FCA5A5;
        color: #991B1B;
    }

    .loan-status-banner.active {
        background: #E8F0FA;
        border: 1px solid #B6CCE8;
        color: #1E3A5F;
    }

    /* Metadata Boxes */
    .loan-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .loan-meta-box {
        background: #F3EFE7;
        border: 1px solid #D5CFC4;
        border-radius: 10px;
        padding: 13px 16px;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-meta-heading {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #1E3A5F;
        padding-bottom: 7px;
        margin-bottom: 8px;
        border-bottom: 1px dashed #CFC7B8;
    }

    .loan-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        padding: 4px 0;
        font-size: 12.5px;
    }

    .loan-meta-row .lbl {
        color: #5C6672;
        font-size: 12px;
        flex-shrink: 0;
    }

    .loan-meta-row .val {
        font-weight: 700;
        color: #1E3A5F;
        text-align: right;
    }

    .loan-items-title {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #1E3A5F;
        margin-bottom: 10px;
    }

    /* Tabel Daftar Buku Bernuansa Navy/Krem */
    .loan-table-wrap {
        overflow-x: auto;
        border: 1px solid #CFC7B8;
        border-radius: 10px;
        background: #FAF8F5;
    }

    .loan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 520px;
    }

    .loan-table thead th {
        background: #1E3A5F;
        color: #FAF8F5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 9px 11px;
        border-bottom: 2px solid #D97706;
        border-right: 1px solid rgba(255, 255, 255, 0.14);
        text-align: left;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-table thead th:last-child {
        border-right: none;
    }

    .loan-table tbody tr {
        background: #FAF8F5;
    }

    .loan-table tbody tr:nth-child(even) {
        background: #F3EFE7;
    }

    .loan-table tbody td {
        padding: 9px 11px;
        font-size: 12.5px;
        color: #1F2937;
        border-bottom: 1px solid #E2DACE;
        border-right: 1px solid #EAE4D8;
        vertical-align: top;
    }

    .loan-table tbody td:last-child {
        border-right: none;
    }

    .loan-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Blok Tanda Tangan Ringkas */
    .loan-signatures {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px dashed #CFC7B8;
        text-align: center;
        font-size: 12px;
        color: #374151;
        page-break-inside: avoid;
    }

    .sig-role {
        font-weight: 600;
        color: #1E3A5F;
    }

    .sig-space {
        height: 52px;
    }

    .sig-line {
        font-weight: 700;
        color: #1F2937;
        border-top: 1px dotted #9CA3AF;
        display: inline-block;
        min-width: 170px;
        padding-top: 4px;
    }

    /* Catatan Pengingat Batas Waktu */
    .loan-footer-note {
        background: #F3EFE7;
        border-top: 1px solid #E2DACE;
        padding: 12px 24px;
        text-align: center;
        font-size: 11.5px;
        color: #5C6672;
        line-height: 1.5;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .loan-footer-note strong {
        color: #1E3A5F;
    }

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    @media print {
        * {
            print-color-adjust: exact !important;
            -webkit-print-color-adjust: exact !important;
        }
        .sidebar, .topbar, .actions-bar, .no-print, .flash {
            display: none !important;
        }
        .app-layout {
            display: block !important;
        }
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .page-body {
            padding: 0 !important;
            background: #ffffff !important;
        }
        body {
            background: #ffffff !important;
            margin: 0 !important;
        }
        .loan-receipt-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 auto !important;
            box-shadow: none !important;
            background: #FAF8F5 !important;
            border: 3px double #1E3A5F !important;
        }
        .loan-receipt-header {
            background: #1E3A5F !important;
            color: #FAF8F5 !important;
        }
        .loan-status-banner.ok {
            background: #E9F5EE !important;
            color: #1B5E3F !important;
        }
        .loan-status-banner.late {
            background: #FEE2E2 !important;
            color: #991B1B !important;
        }
        .loan-status-banner.active {
            background: #E8F0FA !important;
            color: #1E3A5F !important;
        }
        .loan-meta-box {
            background: #F3EFE7 !important;
        }
        .loan-table-wrap {
            overflow: visible !important;
        }
        .loan-table {
            min-width: 0 !important;
            width: 100% !important;
        }
        .loan-table thead th {
            background: #1E3A5F !important;
            color: #FAF8F5 !important;
            font-size: 10px !important;
            padding: 7px 9px !important;
        }
        .loan-table tbody tr {
            background: #FAF8F5 !important;
        }
        .loan-table tbody tr:nth-child(even) {
            background: #F3EFE7 !important;
        }
        .loan-table tbody td {
            padding: 7px 9px !important;
            font-size: 11px !important;
        }
        .loan-footer-note {
            background: #F3EFE7 !important;
        }
    }

    @media (max-width: 720px) {
        .loan-meta-grid {
            grid-template-columns: 1fr;
        }
        .loan-receipt-header {
            flex-direction: column;
        }
        .loan-tx-badge {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="actions-bar no-print">
    <a href="{{ route('peminjaman.index') }}" class="btn-receipt-back">
        &larr; Kembali ke Daftar Peminjaman
    </a>
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        @if($peminjaman->status !== 'dikembalikan')
            <a href="{{ route('pengembalian.create', ['id_peminjaman' => $peminjaman->id_peminjaman]) }}" class="btn btn-success btn-sm">
                Proses Pengembalian
            </a>
        @endif
        <button type="button" class="btn-receipt-print" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak Bukti Pinjam</span>
        </button>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-light btn-sm">
            Catat Peminjaman Baru
        </a>
    </div>
</div>

<article class="loan-receipt-card" aria-label="PERPUSTAKAAN SD NEGERI 1 BANTAR — BUKTI TANDA TERIMA PEMINJAMAN BUKU">
    {{-- HEADER NAVY --}}
    <header class="loan-receipt-header">
        <div>
            <h2 class="loan-brand-title">PERPUSTAKAAN SD NEGERI 1 BANTAR</h2>
            <div class="loan-brand-sub">BUKTI TANDA TERIMA PEMINJAMAN BUKU</div>
            <div class="loan-brand-addr">Jl. Raya Bantar, Kec. Jatilawang, Kab. Banyumas</div>
        </div>
        <div class="loan-tx-badge">
            <div class="loan-tx-label">No. Transaksi</div>
            <div class="loan-tx-num">{{ $kodeTransaksi }}</div>
            <div class="loan-tx-date">Dicatat: {{ $formatTanggalWaktuIndo($peminjaman->created_at) }}</div>
        </div>
    </header>

    <div class="loan-receipt-body">
        {{-- STATUS BANNER --}}
        @if($peminjaman->status === 'dikembalikan')
            <div class="loan-status-banner ok">
                <span><strong>Status Transaksi: Selesai</strong> &mdash; Seluruh buku telah dikembalikan ke perpustakaan.</span>
                <span class="badge badge-success">DIKEMBALIKAN</span>
            </div>
        @elseif($isOverdue || $peminjaman->status === 'terlambat')
            <div class="loan-status-banner late">
                <span><strong>Status Transaksi: Terlambat</strong> &mdash; Melewati batas waktu pengembalian {{ $hariTerlambat }} hari.</span>
                <span class="badge badge-danger">TERLAMBAT</span>
            </div>
        @else
            <div class="loan-status-banner active">
                <span><strong>Status Transaksi: Aktif Dipinjam</strong> &mdash; Sisa waktu pengembalian {{ max(0, $sisaHari) }} hari lagi.</span>
                <span class="badge badge-info">BERJALAN</span>
            </div>
        @endif

        {{-- IDENTITAS PEMINJAM & JADWAL --}}
        <div class="loan-meta-grid">
            <div class="loan-meta-box">
                <div class="loan-meta-heading">Identitas Peminjam</div>
                <div class="loan-meta-row">
                    <span class="lbl">Nama Lengkap</span>
                    <span class="val">
                        @if($anggota)
                            <a href="{{ route('anggota.show', $anggota) }}" style="color:#1E3A5F; text-decoration:none;">
                                {{ $anggota->nama }}
                            </a>
                        @else
                            &mdash;
                        @endif
                    </span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Nomor Induk (NIS/NIP)</span>
                    <span class="val">{{ $anggota->nomor_induk ?? '—' }}</span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Tipe / Kelas</span>
                    <span class="val">
                        {{ ucfirst($anggota->tipe_anggota ?? '—') }}
                        @if($anggota?->tipe_anggota === 'siswa' && $anggota?->kelas)
                            (Kelas {{ $anggota->kelas }})
                        @endif
                    </span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Kontak</span>
                    <span class="val">{{ $anggota->no_hp ?? '—' }}</span>
                </div>
            </div>

            <div class="loan-meta-box">
                <div class="loan-meta-heading">Jadwal &amp; Petugas Pelayanan</div>
                <div class="loan-meta-row">
                    <span class="lbl">Tanggal Peminjaman</span>
                    <span class="val">{{ $formatHariTanggalIndo($peminjaman->tanggal_pinjam) }}</span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Batas Pengembalian</span>
                    <span class="val" style="color: {{ $isOverdue ? '#991B1B' : '#1E3A5F' }};">
                        {{ $formatHariTanggalIndo($peminjaman->batas_kembali) }}
                    </span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Petugas yang Melayani</span>
                    <span class="val">{{ $petugasNama }}</span>
                </div>
                <div class="loan-meta-row">
                    <span class="lbl">Total Eksemplar</span>
                    <span class="val">{{ $totalEksemplar }} Buku</span>
                </div>
            </div>
        </div>

        {{-- DAFTAR KOLEKSI BUKU YANG DIPINJAM --}}
        <div class="loan-items-title">Daftar Koleksi Buku yang Dipinjam</div>
        <div class="loan-table-wrap">
            <table class="loan-table">
                <thead>
                    <tr>
                        <th style="width: 44px;">No.</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th style="text-align: center; width: 92px;">Jumlah</th>
                        <th style="text-align: center; width: 120px;">Status Item</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->detailPeminjaman as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><code>{{ $detail->buku->kode_buku ?? '—' }}</code></td>
                            <td>
                                <strong style="color: #1E3A5F;">{{ $detail->buku->judul ?? '(Buku telah dihapus)' }}</strong>
                                <div class="muted">Penulis: {{ $detail->buku->penulis ?? '—' }}</div>
                            </td>
                            <td>{{ $detail->buku->kategori->nama_kategori ?? 'Umum' }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ $detail->jumlah }} eks</td>
                            <td style="text-align: center;">
                                @if($detail->status_item === 'dikembalikan')
                                    <span class="badge badge-success">Dikembalikan</span>
                                @else
                                    <span class="badge badge-info">Dipinjam</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- BLOK TANDA TANGAN RINGKAS --}}
        <div class="loan-signatures">
            <div>
                <div class="sig-role">Peminjam,</div>
                <div class="sig-space"></div>
                <div class="sig-line">{{ $anggota->nama ?? '....................' }}</div>
            </div>
            <div>
                <div class="sig-role">Petugas Perpustakaan,</div>
                <div class="sig-space"></div>
                <div class="sig-line">{{ $petugasNama }}</div>
            </div>
        </div>
    </div>

    <footer class="loan-footer-note">
        <strong>Pengingat Pengembalian:</strong> Harap mengembalikan buku paling lambat pada
        <strong>{{ $formatHariTanggalIndo($peminjaman->batas_kembali) }}</strong> agar teman lainnya dapat ikut membaca.
        Terima kasih telah merawat koleksi Perpustakaan SDN 1 Bantar.
    </footer>
</article>

@endsection
