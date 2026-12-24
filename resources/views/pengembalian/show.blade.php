@extends('layouts.admin')

@section('title', 'Tanda Terima Pengembalian #PMJ-' . str_pad($pengembalian->detailPeminjaman?->peminjaman?->id_peminjaman ?? $pengembalian->id_pengembalian, 5, '0', STR_PAD_LEFT))
@section('page-heading', 'Tanda Terima Pengembalian')
@section('page-description', 'Bukti resmi transaksi pengembalian buku Perpustakaan SD Negeri 1 Bantar.')

@php
    $detail = $pengembalian->detailPeminjaman;
    $peminjaman = $detail?->peminjaman;
    $anggota = $peminjaman?->anggota;
    $buku = $detail?->buku;
    $denda = $pengembalian->denda;

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $formatIndo = static function ($date) use ($bulanIndo): string {
        if (! $date) {
            return '—';
        }
        $c = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);

        return sprintf('%02d %s %d', $c->day, $bulanIndo[$c->month], $c->year);
    };

    $noPeminjaman = '#PMJ-' . str_pad((string) ($peminjaman?->id_peminjaman ?? 0), 5, '0', STR_PAD_LEFT);
    $noPengembalian = '#RTN-' . str_pad((string) $pengembalian->id_pengembalian, 5, '0', STR_PAD_LEFT);

    $hariTerlambat = (int) ($denda?->hari_terlambat ?? 0);
    if ($hariTerlambat === 0 && $peminjaman?->batas_kembali && $pengembalian->tanggal_kembali) {
        $batas = $peminjaman->batas_kembali->copy()->startOfDay();
        $aktual = $pengembalian->tanggal_kembali->copy()->startOfDay();
        if ($aktual->gt($batas)) {
            $hariTerlambat = (int) abs($aktual->diffInDays($batas));
        }
    }

    $jumlahDenda = (float) ($denda?->jumlah_denda ?? 0);
    $isLate = $hariTerlambat > 0 || $jumlahDenda > 0;
    $petugasNama = $pengembalian->petugas->name ?? $pengembalian->petugas->username ?? 'Petugas Perpustakaan';
@endphp

@push('styles')
<style>
    .page-body {
        background-color: #EFECE6;
    }

    .receipt-toolbar {
        max-width: 530px;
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
        padding: 9px 18px;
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

    /* ── KARTU STRUK / TANDA TERIMA RESMI ──────────────────── */
    .receipt-card {
        max-width: 530px;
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

    .receipt-header {
        background: linear-gradient(135deg, #1E3A5F 0%, #152B47 100%);
        color: #FAF8F5;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        border-bottom: 3px solid #D97706;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .receipt-brand-title {
        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #ffffff;
        line-height: 1.25;
        margin: 0;
    }

    .receipt-brand-sub {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #FDE68A;
        margin-top: 4px;
    }

    .receipt-brand-addr {
        font-size: 11px;
        color: rgba(250, 248, 245, 0.78);
        margin-top: 4px;
    }

    .receipt-tx-badge {
        text-align: right;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 9px;
        padding: 7px 11px;
        flex-shrink: 0;
    }

    .receipt-tx-label {
        font-size: 9.5px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: rgba(250, 248, 245, 0.75);
    }

    .receipt-tx-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 14px;
        font-weight: 800;
        color: #ffffff;
        margin-top: 2px;
    }

    .receipt-tx-rtn {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        color: #E2EEFB;
        margin-top: 2px;
    }

    .receipt-body {
        padding: 20px 24px 18px;
    }

    /* Prominent Status Banner */
    .receipt-status-banner {
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-align: center;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .receipt-status-banner.on-time {
        background: #E9F5EE;
        border: 1px solid #9BD3B2;
        color: #1B5E3F;
    }

    .receipt-status-banner.is-late {
        background: #FEF3C7;
        border: 1px solid #F59E0B;
        color: #92400E;
    }

    .receipt-status-banner svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Dashed Kuitansi Rows */
    .receipt-rows {
        border-top: 1px dashed #CFC7B8;
    }

    .receipt-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 11px 0;
        border-bottom: 1px dashed #CFC7B8;
        font-size: 12.5px;
    }

    .receipt-row-label {
        color: #5C6672;
        font-weight: 600;
        flex: 0 0 155px;
    }

    .receipt-row-value {
        text-align: right;
        color: #1E3A5F;
        font-weight: 700;
        flex: 1;
        min-width: 0;
        word-break: break-word;
    }

    .receipt-row-sub {
        font-size: 11.5px;
        font-weight: 500;
        color: #5C6672;
        margin-top: 2px;
    }

    .condition-pill {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 3px;
    }
    .condition-pill.baik   { background: #E9F5EE; color: #1B5E3F; }
    .condition-pill.rusak  { background: #FEF3C7; color: #92400E; }
    .condition-pill.hilang { background: #FEE2E2; color: #991B1B; }

    /* Signature Block inside Card */
    .receipt-signatures {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 20px;
        padding-top: 14px;
        text-align: center;
        font-size: 11.5px;
        color: #374151;
    }

    .sig-role {
        font-weight: 600;
        color: #1E3A5F;
    }

    .sig-gap {
        height: 48px;
    }

    .sig-line {
        font-weight: 700;
        color: #1F2937;
        border-top: 1px dotted #9CA3AF;
        display: inline-block;
        min-width: 145px;
        padding-top: 4px;
    }

    /* Footer Literacy Note */
    .receipt-footer-note {
        background: #F3EFE7;
        border-top: 1px solid #E2DACE;
        padding: 11px 22px;
        text-align: center;
        font-size: 11px;
        font-style: italic;
        color: #5C6672;
        line-height: 1.5;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    @page {
        size: A4 portrait;
        margin: 14mm;
    }

    @media print {
        * {
            print-color-adjust: exact !important;
            -webkit-print-color-adjust: exact !important;
        }
        .sidebar, .topbar, .no-print {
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
        .receipt-card {
            width: 100% !important;
            max-width: 520px !important;
            margin: 0 auto !important;
            box-shadow: none !important;
            background: #FAF8F5 !important;
            border: 3px double #1E3A5F !important;
        }
        .receipt-header {
            background: #1E3A5F !important;
            color: #FAF8F5 !important;
        }
        .receipt-status-banner.on-time {
            background: #E9F5EE !important;
            color: #1B5E3F !important;
        }
        .receipt-status-banner.is-late {
            background: #FEF3C7 !important;
            color: #92400E !important;
        }
        .receipt-footer-note {
            background: #F3EFE7 !important;
        }
    }

    @media (max-width: 520px) {
        .receipt-header {
            flex-direction: column;
        }
        .receipt-tx-badge {
            text-align: left;
        }
        .receipt-row {
            flex-direction: column;
            gap: 3px;
        }
        .receipt-row-label {
            flex: none;
        }
        .receipt-row-value {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="receipt-toolbar no-print">
    <a href="{{ route('pengembalian.index') }}" class="btn-receipt-back">
        &larr; Kembali ke Pengembalian
    </a>
    <button type="button" class="btn-receipt-print" onclick="window.print()">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        <span>Cetak Tanda Terima</span>
    </button>
</div>

<article class="receipt-card" aria-label="Bukti Tanda Terima Pengembalian Buku">
    {{-- HEADER NAVY --}}
    <header class="receipt-header">
        <div>
            <h2 class="receipt-brand-title">PERPUSTAKAAN SD NEGERI 1 BANTAR</h2>
            <div class="receipt-brand-sub">BUKTI TANDA TERIMA PENGEMBALIAN BUKU</div>
            <div class="receipt-brand-addr">Jl. Raya Bantar, Kec. Jatilawang, Kab. Banyumas</div>
        </div>
        <div class="receipt-tx-badge">
            <div class="receipt-tx-label">No. Transaksi</div>
            <div class="receipt-tx-num">{{ $noPeminjaman }}</div>
            <div class="receipt-tx-rtn">{{ $noPengembalian }}</div>
        </div>
    </header>

    <div class="receipt-body">
        {{-- STATUS BADGE MENONJOL --}}
        @if($isLate)
            <div class="receipt-status-banner is-late">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>
                    TERLAMBAT {{ $hariTerlambat }} HARI
                    @if($jumlahDenda > 0)
                        &bull; DENDA RP {{ number_format($jumlahDenda, 0, ',', '.') }} ({{ strtoupper($denda->status_bayar ?? 'LUNAS') }})
                    @endif
                </span>
            </div>
        @else
            <div class="receipt-status-banner on-time">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span>LUNAS / DIKEMBALIKAN TEPAT WAKTU</span>
            </div>
        @endif

        {{-- BARIS DETAIL TRANSAKSI BERSEKAT GARIS PUTUS-PUTUS --}}
        <div class="receipt-rows">
            <div class="receipt-row">
                <span class="receipt-row-label">Peminjam</span>
                <div class="receipt-row-value">
                    <div>{{ $anggota->nama ?? '—' }}</div>
                    <div class="receipt-row-sub">
                        {{ $anggota->nomor_induk ?? '—' }} &middot;
                        {{ ucfirst($anggota->tipe_anggota ?? 'Anggota') }}{{ $anggota?->kelas ? ' · Kelas ' . $anggota->kelas : '' }}
                    </div>
                </div>
            </div>

            <div class="receipt-row">
                <span class="receipt-row-label">Buku Dikembalikan</span>
                <div class="receipt-row-value">
                    <div>{{ $buku->judul ?? '(Buku)' }}</div>
                    <div class="receipt-row-sub">
                        Kode: <strong>{{ $buku->kode_buku ?? '—' }}</strong> &middot; {{ $detail->jumlah ?? 1 }} Eksemplar
                    </div>
                    <div>
                        <span class="condition-pill {{ $pengembalian->kondisi_buku }}">
                            Kondisi: {{ ucfirst($pengembalian->kondisi_buku) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="receipt-row">
                <span class="receipt-row-label">Tanggal Pinjam &amp; Jatuh Tempo</span>
                <div class="receipt-row-value">
                    <div>Pinjam: {{ $formatIndo($peminjaman?->tanggal_pinjam) }}</div>
                    <div class="receipt-row-sub">Batas Kembali: {{ $formatIndo($peminjaman?->batas_kembali) }}</div>
                </div>
            </div>

            <div class="receipt-row">
                <span class="receipt-row-label">Tgl Aktual Kembali &amp; Denda</span>
                <div class="receipt-row-value">
                    <div>{{ $formatIndo($pengembalian->tanggal_kembali) }}</div>
                    <div class="receipt-row-sub" style="color: {{ $jumlahDenda > 0 ? '#92400E' : '#1B5E3F' }}; font-weight: 600;">
                        @if($jumlahDenda > 0)
                            Terlambat {{ $hariTerlambat }} hari &middot; Denda Rp {{ number_format($jumlahDenda, 0, ',', '.') }} ({{ ucfirst($denda->status_bayar ?? 'lunas') }})
                        @elseif($hariTerlambat > 0)
                            Terlambat {{ $hariTerlambat }} hari &middot; Bebas Denda (Rp 0)
                        @else
                            Tepat waktu &middot; Bebas Denda (Rp 0)
                        @endif
                    </div>
                </div>
            </div>

            <div class="receipt-row" style="border-bottom: none;">
                <span class="receipt-row-label">Petugas yang Melayani</span>
                <div class="receipt-row-value">{{ $petugasNama }}</div>
            </div>
        </div>

        {{-- BLOK TANDA TANGAN RINGKAS --}}
        <div class="receipt-signatures">
            <div>
                <div class="sig-role">Peminjam,</div>
                <div class="sig-gap"></div>
                <div class="sig-line">{{ $anggota->nama ?? '....................' }}</div>
            </div>
            <div>
                <div class="sig-role">Petugas Perpustakaan,</div>
                <div class="sig-gap"></div>
                <div class="sig-line">{{ $petugasNama }}</div>
            </div>
        </div>
    </div>

    <footer class="receipt-footer-note">
        &ldquo;Satu buku yang dikembalikan tepat waktu membuka kesempatan membaca bagi teman lainnya.&rdquo; &mdash; Terima kasih telah menjaga koleksi Perpustakaan SDN 1 Bantar.
    </footer>
</article>

@endsection
