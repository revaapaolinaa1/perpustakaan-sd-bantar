@extends('layouts.admin')

@section('title', 'Transaksi Peminjaman')
@section('page-heading', 'Transaksi Peminjaman Buku')
@section('page-description', 'Catat dan pantau sirkulasi peminjaman buku perpustakaan SD Negeri 1 Bantar.')

@push('styles')
<style>
    .loan-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .loan-stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: var(--shadow-sm);
    }
    .loan-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .loan-stat-icon.blue { background: #e0f2fe; color: #0284c7; }
    .loan-stat-icon.orange { background: #ffedd5; color: #ea580c; }
    .loan-stat-icon.red { background: #fee2e2; color: #dc2626; }
    .loan-stat-icon.green { background: #dcfce7; color: #16a34a; }
    .loan-stat-info .num { font-size: 22px; font-weight: 700; color: var(--text); line-height: 1.1; }
    .loan-stat-info .lbl { font-size: 12px; color: var(--text-muted); margin-top: 3px; }

    .btn-detail {
        background: var(--info-bg);
        color: var(--info);
        padding: 6px 12px;
    }

    @media (max-width: 900px) {
        .loan-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 540px) {
        .loan-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- STATISTIK PEMINJAMAN --}}
<div class="loan-stats">
    <div class="loan-stat-card">
        <div class="loan-stat-icon blue" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#2563eb;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="loan-stat-info">
            <div class="num">{{ number_format($totalTransaksi) }}</div>
            <div class="lbl">Total Transaksi</div>
        </div>
    </div>
    <div class="loan-stat-card">
        <div class="loan-stat-icon orange" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#d97706;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="loan-stat-info">
            <div class="num">{{ number_format($sedangDipinjam) }}</div>
            <div class="lbl">Sedang Berjalan</div>
        </div>
    </div>
    <div class="loan-stat-card">
        <div class="loan-stat-icon red" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#dc2626;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div class="loan-stat-info">
            <div class="num">{{ number_format($terlambatKembali) }}</div>
            <div class="lbl">Terlambat Kembali</div>
        </div>
    </div>
    <div class="loan-stat-card">
        <div class="loan-stat-icon green" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#059669;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="loan-stat-info">
            <div class="num">{{ number_format($sudahDikembalikan) }}</div>
            <div class="lbl">Sudah Dikembalikan</div>
        </div>
    </div>
</div>

<section class="panel">
    {{-- TOOLBAR ATAS --}}
    <div class="toolbar">
        <div>
            <strong>Daftar Sirkulasi Peminjaman</strong>
            <div class="muted">{{ $peminjamanList->total() }} catatan transaksi ditemukan</div>
        </div>
        <a class="btn btn-primary" href="{{ route('peminjaman.create') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Catat Peminjaman Baru
        </a>
    </div>

    {{-- FILTER & PENCARIAN --}}
    <form class="search-form" action="{{ route('peminjaman.index') }}" method="GET" style="margin-bottom: 20px;">
        <input class="input" type="search" name="q" value="{{ $search }}"
               placeholder="Cari No. Transaksi, nama anggota, NIS, atau judul buku..."
               style="max-width: 380px;" aria-label="Cari transaksi">

        <select class="select" name="status" style="max-width: 180px;" aria-label="Filter status transaksi">
            <option value="">Semua Status</option>
            <option value="dipinjam" @selected($statusDipilih === 'dipinjam')>Sedang Dipinjam</option>
            <option value="terlambat" @selected($statusDipilih === 'terlambat')>Terlambat</option>
            <option value="dikembalikan" @selected($statusDipilih === 'dikembalikan')>Dikembalikan</option>
        </select>

        <button class="btn btn-primary" type="submit">Filter</button>
        @if($search !== '' || $statusDipilih)
            <a class="btn btn-light" href="{{ route('peminjaman.index') }}">Reset</a>
        @endif
    </form>

    {{-- TABEL PEMINJAMAN --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 110px;">ID Transaksi</th>
                    <th>Peminjam (Anggota)</th>
                    <th>Buku yang Dipinjam</th>
                    <th>Tgl Pinjam / Batas</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanList as $pinjam)
                    @php
                        $isOverdue = $pinjam->status === 'terlambat' ||
                            ($pinjam->status === 'dipinjam' && $pinjam->batas_kembali < now()->startOfDay());
                        $totalBukuPinjam = $pinjam->detailPeminjaman->sum('jumlah');
                    @endphp
                    <tr>
                        <td>
                            <strong style="color: var(--accent); font-size: 13.5px;">
                                #PMJ-{{ str_pad($pinjam->id_peminjaman, 5, '0', STR_PAD_LEFT) }}
                            </strong>
                            <div class="muted">{{ $pinjam->created_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            @if($pinjam->anggota)
                                <a href="{{ route('anggota.show', $pinjam->anggota) }}"
                                   style="font-weight: 600; color: var(--text); text-decoration: none;">
                                    {{ $pinjam->anggota->nama }}
                                </a>
                                <div class="muted">
                                    {{ $pinjam->anggota->nomor_induk }}
                                    @if($pinjam->anggota->tipe_anggota === 'siswa' && $pinjam->anggota->kelas)
                                        &middot; Kls {{ $pinjam->anggota->kelas }}
                                    @endif
                                </div>
                            @else
                                <span class="muted">(Anggota tidak ditemukan)</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-size: 13px;">
                                @foreach($pinjam->detailPeminjaman as $detail)
                                    <div style="margin-bottom: 3px;">
                                        <strong>{{ $detail->buku->judul ?? 'Buku' }}</strong>
                                        <span class="muted">({{ $detail->jumlah }} eks)</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="muted" style="font-size: 11.5px;">Total: {{ $totalBukuPinjam }} eksemplar</div>
                        </td>
                        <td>
                            <div style="font-size: 12.5px;">
                                Pinjam: <strong>{{ $pinjam->tanggal_pinjam->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div style="font-size: 12.5px; margin-top: 2px;">
                                Batas: <strong>{{ $pinjam->batas_kembali->translatedFormat('d M Y') }}</strong>
                            </div>
                            @if($isOverdue && $pinjam->status !== 'dikembalikan')
                                <div style="color: var(--danger); font-size: 11px; font-weight: 700; margin-top: 2px;">
                                    Lewat Jatuh Tempo
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->status === 'dikembalikan')
                                <span class="badge badge-success">Dikembalikan</span>
                            @elseif($isOverdue)
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-info">Dipinjam</span>
                            @endif
                        </td>
                        <td style="font-size: 12.5px; color: var(--text-muted);">
                            {{ $pinjam->petugas->name ?? $pinjam->petugas->username ?? 'Petugas' }}
                        </td>
                        <td style="text-align: center;">
                            <a class="btn btn-detail btn-sm" href="{{ route('peminjaman.show', $pinjam) }}" title="Lihat detail transaksi">
                                Rincian
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:36px;height:36px;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <strong>Tidak ada transaksi peminjaman ditemukan</strong>
                                <p>Coba sesuaikan kata kunci pencarian atau catat peminjaman baru untuk siswa/guru.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peminjamanList->hasPages())
        <div class="pagination">
            {{ $peminjamanList->links() }}
        </div>
    @endif
</section>
@endsection
