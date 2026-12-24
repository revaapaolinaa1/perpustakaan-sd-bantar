@extends('layouts.admin')

@section('title', 'Laporan Perpustakaan')
@section('page-heading', 'Laporan Perpustakaan')
@section('page-description', 'Rekapitulasi data sirkulasi peminjaman, pengembalian, inventaris buku, dan keanggotaan.')

@php
    $reportTitles = [
        'peminjaman' => 'LAPORAN REKAPITULASI SIRKULASI PERPUSTAKAAN',
        'pengembalian' => 'LAPORAN PENGEMBALIAN & DENDA BUKU',
        'buku' => 'LAPORAN INVENTARIS KOLEKSI BUKU',
        'anggota' => 'LAPORAN DATA ANGGOTA PERPUSTAKAAN',
    ];
    $activeReportTitle = $reportTitles[$tab] ?? 'LAPORAN REKAPITULASI SIRKULASI PERPUSTAKAAN';
    $exportParams = array_merge(['tab' => $tab], request()->query());
@endphp

@push('styles')
<style>
    .page-body {
        background-color: #EFECE6;
    }

    /* ── KONTROL LAYAR (TABS, FILTER, TOMBOL AKSI) ─────────── */
    .report-controls-wrap {
        background: #FAF8F5;
        border: 1px solid #DED7C8;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px rgba(30, 58, 95, 0.05);
    }

    .report-controls-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px dashed #D5CFC4;
    }

    .report-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .report-tab-btn {
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 12.5px;
        color: #5C6672;
        background: #ffffff;
        border: 1px solid #DED7C8;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .report-tab-btn:hover {
        background: #F3EFE7;
        color: #1E3A5F;
        border-color: #1E3A5F;
    }

    .report-tab-btn.active {
        background: #1E3A5F;
        color: #ffffff;
        border-color: #1E3A5F;
    }

    .report-action-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-report-print {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 8px;
        border: none;
        background: #1E3A5F;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-report-print:hover {
        background: #142843;
    }

    .btn-report-csv {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 8px;
        border: 1px solid #B7DFC7;
        background: #E9F5EE;
        color: #1B5E3F;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .btn-report-csv:hover {
        background: #DCF0E4;
        border-color: #2D6A4F;
    }

    .report-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-group label {
        font-size: 11.5px;
        font-weight: 600;
        color: #5C6672;
    }

    .date-range-inline {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ── WADAH DOKUMEN LAPORAN RESMI (PRATINJAU & CETAK) ──── */
    .report-document-card {
        background: #FAF8F5;
        border: 3px double #1E3A5F;
        border-radius: 14px;
        box-shadow: 0 18px 40px -14px rgba(30, 58, 95, 0.18);
        overflow: hidden;
        color: #1F2937;
        margin-bottom: 24px;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .report-doc-header {
        background: linear-gradient(135deg, #1E3A5F 0%, #152B47 100%);
        color: #FAF8F5;
        padding: 22px 26px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 18px;
        flex-wrap: wrap;
        border-bottom: 3px solid #D97706;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .kop-instansi {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #FDE68A;
        margin-bottom: 3px;
    }

    .kop-sekolah {
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #ffffff;
        line-height: 1.2;
        margin: 0;
    }

    .kop-alamat {
        font-size: 11.5px;
        color: rgba(250, 248, 245, 0.82);
        margin-top: 4px;
    }

    .doc-title-block {
        text-align: right;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 10px;
        padding: 10px 14px;
        max-width: 440px;
    }

    .doc-title-text {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.03em;
        color: #ffffff;
        line-height: 1.3;
    }

    .doc-period-text {
        font-size: 11.5px;
        font-weight: 600;
        color: #FDE68A;
        margin-top: 4px;
    }

    .report-doc-body {
        padding: 22px 26px;
    }

    /* Ringkasan Rekapitulasi Bernuansa Krem/Navy Lembut */
    .report-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        background: #F3EFE7;
        border: 1px solid #CFC7B8;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .rep-stat-box {
        padding: 13px 16px;
        border-right: 1px dashed #CFC7B8;
        text-align: center;
    }

    .rep-stat-box:last-child {
        border-right: none;
    }

    .rep-stat-box .num {
        font-size: 20px;
        font-weight: 800;
        color: #1E3A5F;
        line-height: 1.15;
    }

    .rep-stat-box .num.is-accent-green { color: #1B5E3F; }
    .rep-stat-box .num.is-accent-amber { color: #92400E; }

    .rep-stat-box .lbl {
        font-size: 11.5px;
        font-weight: 600;
        color: #5C6672;
        margin-top: 3px;
    }

    /* Tabel Laporan Berkarakter */
    .report-table-wrap {
        overflow-x: auto;
        border: 1px solid #CFC7B8;
        border-radius: 10px;
        background: #FAF8F5;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .report-table thead th {
        background: #1E3A5F;
        color: #FAF8F5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 12px;
        border-bottom: 2px solid #D97706;
        border-right: 1px solid rgba(255, 255, 255, 0.14);
        text-align: left;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .report-table thead th:last-child {
        border-right: none;
    }

    .report-table tbody tr {
        background: #FAF8F5;
    }

    .report-table tbody tr:nth-child(even) {
        background: #F3EFE7;
    }

    .report-table tbody td {
        padding: 10px 12px;
        font-size: 12.5px;
        line-height: 1.45;
        color: #1F2937;
        border-bottom: 1px solid #E2DACE;
        border-right: 1px solid #EAE4D8;
        vertical-align: top;
    }

    .report-table tbody td:last-child {
        border-right: none;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .report-table .muted {
        color: #5C6672;
        font-size: 11.5px;
        margin-top: 2px;
    }

    /* Blok Tanda Tangan Resmi */
    .report-signatures {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 32px;
        margin-top: 28px;
        padding: 18px 18px 4px;
        border-top: 1px dashed #CFC7B8;
        page-break-inside: avoid;
    }

    .sig-box {
        width: 260px;
        text-align: center;
        font-size: 12px;
        line-height: 1.45;
        color: #374151;
    }

    .sig-role {
        font-weight: 600;
        color: #1E3A5F;
    }

    .sig-space {
        height: 60px;
    }

    .sig-name-line {
        font-weight: 700;
        color: #1F2937;
        border-top: 1px dotted #9CA3AF;
        display: inline-block;
        min-width: 190px;
        padding-top: 4px;
    }

    .sig-nip-line {
        font-size: 11.5px;
        color: #5C6672;
        margin-top: 2px;
    }

    .report-doc-footer {
        background: #F3EFE7;
        border-top: 1px solid #E2DACE;
        padding: 10px 24px;
        text-align: center;
        font-size: 11px;
        color: #5C6672;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    @media print {
        * {
            print-color-adjust: exact !important;
            -webkit-print-color-adjust: exact !important;
        }
        .sidebar, .topbar, .no-print, .report-controls-wrap, .pagination {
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
            font-size: 10.5px !important;
        }
        .report-document-card {
            box-shadow: none !important;
            margin: 0 !important;
            background: #FAF8F5 !important;
            border: 3px double #1E3A5F !important;
            border-radius: 10px !important;
        }
        .report-doc-header {
            background: #1E3A5F !important;
            color: #FAF8F5 !important;
            padding: 16px 20px !important;
        }
        .report-doc-body {
            padding: 16px 20px !important;
        }
        .report-summary-grid {
            background: #F3EFE7 !important;
            margin-bottom: 14px !important;
        }
        .rep-stat-box {
            padding: 8px 10px !important;
        }
        .rep-stat-box .num {
            font-size: 15px !important;
        }
        .rep-stat-box .lbl {
            font-size: 10px !important;
        }
        .report-table-wrap {
            overflow: visible !important;
        }
        .report-table {
            min-width: 0 !important;
            width: 100% !important;
        }
        .report-table thead th {
            background: #1E3A5F !important;
            color: #FAF8F5 !important;
            font-size: 9.5px !important;
            padding: 7px 8px !important;
        }
        .report-table tbody tr {
            background: #FAF8F5 !important;
        }
        .report-table tbody tr:nth-child(even) {
            background: #F3EFE7 !important;
        }
        .report-table tbody td {
            padding: 6px 8px !important;
            font-size: 10px !important;
            line-height: 1.38 !important;
            word-break: break-word;
        }
        .report-signatures {
            margin-top: 20px !important;
            padding: 14px 16px 2px !important;
        }
        .sig-space {
            height: 52px !important;
        }
        .report-doc-footer {
            background: #F3EFE7 !important;
            padding: 8px 18px !important;
            font-size: 10px !important;
        }
    }

    @media (max-width: 960px) {
        .report-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .rep-stat-box {
            border-bottom: 1px dashed #CFC7B8;
        }
        .doc-title-block {
            text-align: left;
            max-width: none;
            width: 100%;
        }
    }
    @media (max-width: 560px) {
        .report-summary-grid {
            grid-template-columns: 1fr;
        }
        .rep-stat-box {
            border-right: none;
        }
        .report-signatures {
            flex-direction: column;
            align-items: center;
        }
    }
</style>
@endpush

@section('content')

{{-- KONTROL FILTER, TABS, & TOMBOL CETAK (KHUSUS LAYAR) --}}
<div class="report-controls-wrap no-print">
    <div class="report-controls-top">
        <div class="report-tabs">
            <a href="{{ route('laporan.index', ['tab' => 'peminjaman']) }}" class="report-tab-btn {{ $tab === 'peminjaman' ? 'active' : '' }}">
                Laporan Sirkulasi (Peminjaman)
            </a>
            <a href="{{ route('laporan.index', ['tab' => 'pengembalian']) }}" class="report-tab-btn {{ $tab === 'pengembalian' ? 'active' : '' }}">
                Laporan Pengembalian
            </a>
            <a href="{{ route('laporan.index', ['tab' => 'buku']) }}" class="report-tab-btn {{ $tab === 'buku' ? 'active' : '' }}">
                Laporan Inventaris Koleksi Buku
            </a>
            <a href="{{ route('laporan.index', ['tab' => 'anggota']) }}" class="report-tab-btn {{ $tab === 'anggota' ? 'active' : '' }}">
                Laporan Data Anggota
            </a>
        </div>

        <div class="report-action-btns">
            <button type="button" class="btn-report-print" onclick="window.print()">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Laporan</span>
            </button>
            <a href="{{ route('laporan.export', $exportParams) }}" class="btn-report-csv">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <form class="report-filter-bar" action="{{ route('laporan.index') }}" method="GET">
        <div class="filter-group" style="min-width: 240px;">
            <label for="jenisLaporanSelect">Jenis Laporan</label>
            <select class="select" id="jenisLaporanSelect" name="tab" onchange="this.form.submit()">
                <option value="peminjaman" @selected($tab === 'peminjaman')>Laporan Sirkulasi (Peminjaman &amp; Pengembalian)</option>
                <option value="pengembalian" @selected($tab === 'pengembalian')>Laporan Detail Pengembalian &amp; Denda</option>
                <option value="buku" @selected($tab === 'buku')>Laporan Inventaris Koleksi Buku</option>
                <option value="anggota" @selected($tab === 'anggota')>Laporan Data Anggota</option>
            </select>
        </div>

        @if(in_array($tab, ['peminjaman', 'pengembalian']))
            <div class="filter-group">
                <label>Periode Tanggal</label>
                <div class="date-range-inline">
                    <input class="input" type="date" name="tgl_mulai" value="{{ $tglMulai }}" style="max-width:145px;">
                    <span style="color:var(--text-muted); font-size:12px;">s/d</span>
                    <input class="input" type="date" name="tgl_selesai" value="{{ $tglSelesai }}" style="max-width:145px;">
                </div>
            </div>
        @endif

        @if($tab === 'peminjaman')
            <div class="filter-group" style="min-width: 165px;">
                <label for="filterStatus">Status Transaksi</label>
                <select class="select" id="filterStatus" name="status">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" @selected($statusPeminjaman === 'dipinjam')>Sedang Dipinjam</option>
                    <option value="terlambat" @selected($statusPeminjaman === 'terlambat')>Terlambat</option>
                    <option value="dikembalikan" @selected($statusPeminjaman === 'dikembalikan')>Dikembalikan</option>
                </select>
            </div>
        @elseif($tab === 'pengembalian')
            <div class="filter-group" style="min-width: 160px;">
                <label for="filterKondisi">Kondisi Buku</label>
                <select class="select" id="filterKondisi" name="kondisi">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" @selected($kondisiKembali === 'baik')>Kondisi Baik</option>
                    <option value="rusak" @selected($kondisiKembali === 'rusak')>Kondisi Rusak</option>
                    <option value="hilang" @selected($kondisiKembali === 'hilang')>Kondisi Hilang</option>
                </select>
            </div>
        @elseif($tab === 'buku')
            <div class="filter-group" style="min-width: 195px;">
                <label for="filterKategori">Kategori Koleksi</label>
                <select class="select" id="filterKategori" name="kategori">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_kategori }}" @selected((string) $idKategori === (string) $cat->id_kategori)>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
        @elseif($tab === 'anggota')
            <div class="filter-group" style="min-width: 160px;">
                <label for="filterTipe">Tipe Anggota</label>
                <select class="select" id="filterTipe" name="tipe">
                    <option value="">Semua Tipe</option>
                    <option value="siswa" @selected($tipeAnggota === 'siswa')>Siswa</option>
                    <option value="guru" @selected($tipeAnggota === 'guru')>Guru</option>
                    <option value="staff" @selected($tipeAnggota === 'staff')>Staff</option>
                </select>
            </div>
        @endif

        <div style="display:flex; gap:8px;">
            <button class="btn btn-primary" type="submit">Terapkan Filter</button>
            <a class="btn btn-light" href="{{ route('laporan.index', ['tab' => $tab]) }}">Reset</a>
        </div>
    </form>
</div>

{{-- WADAH DOKUMEN LAPORAN RESMI (SENADA DENGAN STRUK PENGEMBALIAN) --}}
<article class="report-document-card" aria-label="Dokumen Laporan Resmi Perpustakaan">
    {{-- HEADER BIRU NAVY --}}
    <header class="report-doc-header">
        <div>
            <div class="kop-instansi">PEMERINTAH KABUPATEN BANYUMAS &bull; DINAS PENDIDIKAN</div>
            <h2 class="kop-sekolah">PERPUSTAKAAN SD NEGERI 1 BANTAR</h2>
            <div class="kop-alamat">Jl. Raya Bantar, Kec. Jatilawang, Kab. Banyumas</div>
        </div>
        <div class="doc-title-block">
            <div class="doc-title-text">{{ $activeReportTitle }}</div>
            <div class="doc-period-text">
                @if(in_array($tab, ['peminjaman', 'pengembalian']))
                    Periode: {{ $periodeMulaiId }} s/d {{ $periodeSelesaiId }}
                @else
                    Per Tanggal: {{ $tanggalCetakId }}
                @endif
            </div>
        </div>
    </header>

    <div class="report-doc-body">
        {{-- BARIS RINGKASAN REKAPITULASI KREM/NAVY LEMBUT --}}
        @if($tab === 'peminjaman')
            <div class="report-summary-grid">
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['total'] ?? 0) }}</div>
                    <div class="lbl">Total Transaksi</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['dipinjam'] ?? 0) }}</div>
                    <div class="lbl">Sedang Berjalan</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-amber">{{ number_format($summary['terlambat'] ?? 0) }}</div>
                    <div class="lbl">Terlambat Kembali</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-green">{{ number_format($summary['dikembalikan'] ?? 0) }}</div>
                    <div class="lbl">Selesai Dikembalikan</div>
                </div>
            </div>
        @elseif($tab === 'pengembalian')
            <div class="report-summary-grid">
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['total'] ?? 0) }}</div>
                    <div class="lbl">Total Buku Kembali</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-green">{{ number_format($summary['baik'] ?? 0) }}</div>
                    <div class="lbl">Kondisi Baik</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-amber">{{ number_format($summary['rusak'] ?? 0) }}</div>
                    <div class="lbl">Rusak / Hilang: {{ $summary['hilang'] ?? 0 }}</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num">Rp {{ number_format($summary['denda'] ?? 0, 0, ',', '.') }}</div>
                    <div class="lbl">Total Penerimaan Denda</div>
                </div>
            </div>
        @elseif($tab === 'buku')
            <div class="report-summary-grid">
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['total_judul'] ?? 0) }}</div>
                    <div class="lbl">Total Judul Buku</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['total_eksemplar'] ?? 0) }}</div>
                    <div class="lbl">Total Eksemplar Fisik</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-green">{{ number_format($summary['total_tersedia'] ?? 0) }}</div>
                    <div class="lbl">Sisa Stok Tersedia</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-amber">{{ number_format($summary['total_dipinjam'] ?? 0) }}</div>
                    <div class="lbl">Sedang Dipinjam</div>
                </div>
            </div>
        @elseif($tab === 'anggota')
            <div class="report-summary-grid">
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['total'] ?? 0) }}</div>
                    <div class="lbl">Total Anggota Terdaftar</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['siswa'] ?? 0) }}</div>
                    <div class="lbl">Anggota Siswa</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num">{{ number_format($summary['guru_staff'] ?? 0) }}</div>
                    <div class="lbl">Dewan Guru &amp; Staff</div>
                </div>
                <div class="rep-stat-box">
                    <div class="num is-accent-green">{{ number_format($summary['aktif'] ?? 0) }}</div>
                    <div class="lbl">Anggota Aktif</div>
                </div>
            </div>
        @endif

        {{-- TABEL DATA LAPORAN --}}
        <div class="report-table-wrap">
            @if($tab === 'peminjaman')
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:38px;">No.</th>
                            <th>ID Transaksi</th>
                            <th>Nama Peminjam</th>
                            <th>Buku Dipinjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataPeminjaman as $row)
                            @php
                                $returnDates = $row->detailPeminjaman
                                    ->map(fn ($dt) => $dt->pengembalian?->tanggal_kembali)
                                    ->filter()
                                    ->sortDesc();
                                $latestReturn = $returnDates->first();
                                $tglDikembalikanText = $latestReturn
                                    ? $latestReturn->format('d/m/Y') . ($row->status !== 'dikembalikan' ? ' (Sebagian)' : '')
                                    : '—';
                            @endphp
                            <tr>
                                <td>{{ $dataPeminjaman->firstItem() + $loop->index }}</td>
                                <td><strong>#PMJ-{{ str_pad($row->id_peminjaman, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>
                                    <div><strong>{{ $row->anggota->nama ?? '—' }}</strong></div>
                                    <div class="muted">{{ $row->anggota->nomor_induk ?? '—' }} ({{ ucfirst($row->anggota->tipe_anggota ?? '—') }})</div>
                                </td>
                                <td>
                                    @foreach($row->detailPeminjaman as $dt)
                                        <div>{{ $dt->buku->judul ?? '—' }} ({{ $dt->jumlah }} eks)</div>
                                    @endforeach
                                </td>
                                <td>{{ $row->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>{{ $row->batas_kembali->format('d/m/Y') }}</td>
                                <td>{{ $tglDikembalikanText }}</td>
                                <td>
                                    @if($row->status === 'dikembalikan')
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @elseif($row->status === 'terlambat')
                                        <span class="badge badge-danger">Terlambat</span>
                                    @else
                                        <span class="badge badge-info">Dipinjam</span>
                                    @endif
                                </td>
                                <td class="muted">{{ $row->petugas->name ?? $row->petugas->username ?? 'Petugas' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9"><div class="empty-state">Tidak ada data peminjaman untuk periode ini.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>

            @elseif($tab === 'pengembalian')
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:38px;">No.</th>
                            <th>ID Kembali</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tgl Kembali</th>
                            <th>Kondisi Buku</th>
                            <th>Denda Keterlambatan</th>
                            <th>Petugas Penerima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataPengembalian as $row)
                            @php
                                $dt = $row->detailPeminjaman;
                                $pmj = $dt?->peminjaman;
                            @endphp
                            <tr>
                                <td>{{ $dataPengembalian->firstItem() + $loop->index }}</td>
                                <td><strong>#RTN-{{ str_pad($row->id_pengembalian, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>
                                    <div><strong>{{ $pmj?->anggota?->nama ?? '—' }}</strong></div>
                                    <div class="muted">{{ $pmj?->anggota?->nomor_induk ?? '—' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $dt?->buku?->judul ?? '—' }}</strong>
                                    <div class="muted">{{ $dt?->buku?->kode_buku ?? '—' }} ({{ $dt->jumlah ?? 1 }} eks)</div>
                                </td>
                                <td>{{ $row->tanggal_kembali->format('d/m/Y') }}</td>
                                <td>
                                    @if($row->kondisi_buku === 'baik')
                                        <span class="badge badge-success">Baik</span>
                                    @elseif($row->kondisi_buku === 'rusak')
                                        <span class="badge badge-warning">Rusak</span>
                                    @else
                                        <span class="badge badge-danger">Hilang</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->denda && $row->denda->jumlah_denda > 0)
                                        <strong style="color:var(--danger)">Rp {{ number_format($row->denda->jumlah_denda, 0, ',', '.') }}</strong>
                                        <div class="muted">({{ $row->denda->hari_terlambat }} hari)</div>
                                    @else
                                        <span style="color:var(--success)">Rp 0 (Tepat waktu)</span>
                                    @endif
                                </td>
                                <td class="muted">{{ $row->petugas->name ?? $row->petugas->username ?? 'Petugas' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="empty-state">Tidak ada data pengembalian untuk periode ini.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>

            @elseif($tab === 'buku')
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:38px;">No.</th>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Pengarang</th>
                            <th style="text-align:center;">Tahun</th>
                            <th style="text-align:center;">Total Eksemplar</th>
                            <th style="text-align:center;">Sisa Stok Tersedia</th>
                            <th style="text-align:center;">Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataBuku as $row)
                            @php $dipinjam = max(0, $row->jumlah_total - $row->jumlah_tersedia); @endphp
                            <tr>
                                <td>{{ $dataBuku->firstItem() + $loop->index }}</td>
                                <td><code>{{ $row->kode_buku }}</code></td>
                                <td><strong>{{ $row->judul }}</strong></td>
                                <td>{{ $row->kategori->nama_kategori ?? '—' }}</td>
                                <td>
                                    <div>{{ $row->penulis }}</div>
                                    @if($row->penerbit)
                                        <div class="muted">{{ $row->penerbit }}</div>
                                    @endif
                                </td>
                                <td style="text-align:center;">{{ $row->tahun_terbit ?? '—' }}</td>
                                <td style="text-align:center;">{{ $row->jumlah_total }}</td>
                                <td style="text-align:center;"><span class="badge badge-success">{{ $row->jumlah_tersedia }}</span></td>
                                <td style="text-align:center;"><span class="badge badge-neutral">{{ $dipinjam }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="9"><div class="empty-state">Tidak ada koleksi buku ditemukan.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>

            @elseif($tab === 'anggota')
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width:38px;">No.</th>
                            <th>Nomor Induk</th>
                            <th>Nama Anggota</th>
                            <th>Tipe Anggota</th>
                            <th>Kelas</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th style="text-align:center;">Riwayat Pinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataAnggota as $row)
                            <tr>
                                <td>{{ $dataAnggota->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $row->nomor_induk }}</strong></td>
                                <td><strong>{{ $row->nama }}</strong></td>
                                <td>{{ ucfirst($row->tipe_anggota) }}</td>
                                <td>{{ $row->kelas ?? '—' }}</td>
                                <td>{{ $row->no_hp ?? '—' }}</td>
                                <td>
                                    @if($row->status === 'aktif')
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-neutral">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align:center;"><strong>{{ $row->peminjaman_count }}</strong> transaksi</td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="empty-state">Tidak ada data anggota ditemukan.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @php
            $activePaginator = match ($tab) {
                'pengembalian' => $dataPengembalian,
                'buku' => $dataBuku,
                'anggota' => $dataAnggota,
                default => $dataPeminjaman,
            };
        @endphp
        @if($activePaginator && $activePaginator->hasPages())
            <div class="pagination no-print">{{ $activePaginator->links() }}</div>
        @endif

        {{-- BLOK TANDA TANGAN RESMI --}}
        <div class="report-signatures">
            <div class="sig-box">
                <div>Mengetahui,</div>
                <div class="sig-role">Kepala SD Negeri 1 Bantar</div>
                <div class="sig-space"></div>
                <div class="sig-name-line">&nbsp;</div>
                <div class="sig-nip-line">NIP. ..........................................</div>
            </div>
            <div class="sig-box">
                <div>Bantar, {{ $tanggalCetakId }}</div>
                <div class="sig-role">Pengelola Perpustakaan</div>
                <div class="sig-space"></div>
                <div class="sig-name-line">{{ auth()->user()->name ?? auth()->user()->username ?? '........................................' }}</div>
                <div class="sig-nip-line">NIP. ..........................................</div>
            </div>
        </div>
    </div>

    <footer class="report-doc-footer">
        Dokumen Rekapitulasi Resmi &bull; Sistem Informasi Perpustakaan SD Negeri 1 Bantar
    </footer>
</article>

@endsection
