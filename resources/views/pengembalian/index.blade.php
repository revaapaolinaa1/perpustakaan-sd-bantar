@extends('layouts.admin')

@section('title', 'Sirkulasi Pengembalian')
@section('page-heading', 'Pengembalian Buku')
@section('page-description', 'Catat pengembalian buku, periksa kondisi fisik, dan hitung denda keterlambatan secara otomatis.')

@push('styles')
<style>
    .return-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .r-stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: var(--shadow-sm);
    }
    .r-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .r-stat-icon.green { background: #dcfce7; color: #16a34a; }
    .r-stat-icon.blue  { background: #e0f2fe; color: #0284c7; }
    .r-stat-icon.amber { background: #fef3c7; color: #d97706; }
    .r-stat-icon.red   { background: #fee2e2; color: #dc2626; }
    .r-stat-icon.purple{ background: #f3e8ff; color: #7e22ce; }
    .r-stat-info .num { font-size: 20px; font-weight: 700; color: var(--text); line-height: 1.1; }
    .r-stat-info .lbl { font-size: 11.5px; color: var(--text-muted); margin-top: 3px; }

    @media (max-width: 1024px) {
        .return-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .return-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- STATISTIK PENGEMBALIAN --}}
<div class="return-stats">
    <div class="r-stat-card">
        <div class="r-stat-icon green" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#059669;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
        </div>
        <div class="r-stat-info">
            <div class="num">{{ number_format($totalPengembalian) }}</div>
            <div class="lbl">Buku Kembali</div>
        </div>
    </div>
    <div class="r-stat-card">
        <div class="r-stat-icon blue" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#2563eb;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="r-stat-info">
            <div class="num">{{ number_format($kondisiBaik) }}</div>
            <div class="lbl">Kondisi Baik</div>
        </div>
    </div>
    <div class="r-stat-card">
        <div class="r-stat-icon amber" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#d97706;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div class="r-stat-info">
            <div class="num">{{ number_format($kondisiRusak) }}</div>
            <div class="lbl">Kondisi Rusak</div>
        </div>
    </div>
    <div class="r-stat-card">
        <div class="r-stat-icon red" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#dc2626;"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div class="r-stat-info">
            <div class="num">{{ number_format($kondisiHilang) }}</div>
            <div class="lbl">Kondisi Hilang</div>
        </div>
    </div>
    <div class="r-stat-card">
        <div class="r-stat-icon purple" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#7c3aed;"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        </div>
        <div class="r-stat-info">
            <div class="num">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            <div class="lbl">Total Denda</div>
        </div>
    </div>
</div>

<section class="panel">
    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div>
            <strong>Daftar Riwayat Pengembalian</strong>
            <div class="muted">{{ $pengembalianList->total() }} catatan pengembalian buku</div>
        </div>
        <a class="btn btn-primary" href="{{ route('pengembalian.create') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
            Proses Pengembalian Baru
        </a>
    </div>

    {{-- FILTER & SEARCH --}}
    <form class="search-form" action="{{ route('pengembalian.index') }}" method="GET" style="margin-bottom: 20px;">
        <input class="input" type="search" name="q" value="{{ $search }}"
               placeholder="Cari peminjam, NIS, judul buku..."
               style="max-width: 260px;" aria-label="Cari pengembalian">

        <select class="select" name="kondisi" style="max-width: 160px;" aria-label="Filter kondisi">
            <option value="">Semua Kondisi</option>
            <option value="baik" @selected($kondisi === 'baik')>Kondisi Baik</option>
            <option value="rusak" @selected($kondisi === 'rusak')>Kondisi Rusak</option>
            <option value="hilang" @selected($kondisi === 'hilang')>Kondisi Hilang</option>
        </select>

        <div style="display:flex; align-items:center; gap:6px;">
            <input class="input" type="date" name="tgl_mulai" value="{{ $tglMulai }}" style="max-width:140px;" title="Dari Tanggal">
            <span style="color:var(--text-muted); font-size:12px;">s/d</span>
            <input class="input" type="date" name="tgl_selesai" value="{{ $tglSelesai }}" style="max-width:140px;" title="Sampai Tanggal">
        </div>

        <button class="btn btn-primary" type="submit">Filter</button>
        @if($search !== '' || $kondisi || $tglMulai || $tglSelesai)
            <a class="btn btn-light" href="{{ route('pengembalian.index') }}">Reset</a>
        @endif
    </form>

    {{-- TABEL PENGEMBALIAN --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Peminjam (Anggota)</th>
                    <th>Buku yang Dikembalikan</th>
                    <th>Tanggal Kembali</th>
                    <th>Kondisi Buku</th>
                    <th>Denda / Keterlambatan</th>
                    <th>Petugas Penerima</th>
                    <th style="width: 80px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalianList as $return)
                    @php
                        $detail = $return->detailPeminjaman;
                        $peminjaman = $detail?->peminjaman;
                        $anggota = $peminjaman?->anggota;
                        $buku = $detail?->buku;
                    @endphp
                    <tr>
                        <td>{{ $pengembalianList->firstItem() + $loop->index }}</td>
                        <td>
                            @if($anggota)
                                <a href="{{ route('anggota.show', $anggota) }}" style="font-weight:600; color:var(--text); text-decoration:none;">
                                    {{ $anggota->nama }}
                                </a>
                                <div class="muted">
                                    {{ $anggota->nomor_induk }} &middot;
                                    {{ ucfirst($anggota->tipe_anggota) }} {{ $anggota->kelas ? 'Kls ' . $anggota->kelas : '' }}
                                </div>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td>
                            <strong style="color: var(--text);">{{ $buku->judul ?? '(Buku)' }}</strong>
                            <div class="muted">
                                {{ $buku->kode_buku ?? '—' }} &middot; {{ $detail->jumlah ?? 1 }} eksemplar
                            </div>
                        </td>
                        <td>
                            <strong>{{ $return->tanggal_kembali->translatedFormat('d M Y') }}</strong>
                            @if($peminjaman)
                                <div class="muted" style="font-size:11.5px;">
                                    Jatuh tempo: {{ $peminjaman->batas_kembali->translatedFormat('d M Y') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($return->kondisi_buku === 'baik')
                                <span class="badge badge-success">Baik</span>
                            @elseif($return->kondisi_buku === 'rusak')
                                <span class="badge badge-warning">Rusak</span>
                            @else
                                <span class="badge badge-danger">Hilang</span>
                            @endif
                        </td>
                        <td>
                            @if($return->denda && $return->denda->jumlah_denda > 0)
                                <div style="color:var(--danger); font-weight:700; font-size:13px;">
                                    Rp {{ number_format($return->denda->jumlah_denda, 0, ',', '.') }}
                                </div>
                                <div class="muted" style="font-size:11px;">
                                    Terlambat {{ $return->denda->hari_terlambat }} hari
                                    &middot; <span class="badge badge-success" style="font-size:10px; padding:1px 6px;">Lunas</span>
                                </div>
                            @else
                                <span class="badge badge-neutral" style="color:var(--success);">Tepat Waktu (Rp 0)</span>
                            @endif
                        </td>
                        <td style="font-size: 12.5px; color: var(--text-muted);">
                            {{ $return->petugas->name ?? $return->petugas->username ?? 'Petugas' }}
                        </td>
                        <td style="text-align: center;">
                            <a class="btn btn-light btn-sm" href="{{ route('pengembalian.show', $return) }}" title="Lihat tanda terima pengembalian">
                                Bukti
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:36px;height:36px;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                </div>
                                <strong>Belum ada transaksi pengembalian</strong>
                                <p>Gunakan tombol "Proses Pengembalian Baru" untuk memproses buku yang dikembalikan siswa atau guru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengembalianList->hasPages())
        <div class="pagination">
            {{ $pengembalianList->links() }}
        </div>
    @endif
</section>
@endsection
