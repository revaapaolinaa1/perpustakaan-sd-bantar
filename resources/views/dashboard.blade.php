@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas perpustakaan hari ini.')

@push('styles')
<style>
.welcome-banner {
    background: linear-gradient(135deg, #1E3A5F 0%, #173050 68%, #2D6A4F 100%);
    border-radius: var(--radius);
    padding: 16px 24px;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}
.welcome-banner::before {
    content: '';
    position: absolute;
    top: -45px;
    right: -35px;
    width: 170px;
    height: 170px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    pointer-events: none;
}
.welcome-text h2 {
    font-size: 18.5px;
    font-weight: 700;
    margin-bottom: 3px;
    line-height: 1.25;
}
.welcome-text p {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.80);
    line-height: 1.45;
}
.welcome-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 99px;
    background: rgba(255, 255, 255, 0.13);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 13px;
    font-weight: 600;
    color: #ffffff;
    white-space: nowrap;
    flex-shrink: 0;
}
.welcome-date-pill svg {
    width: 15px;
    height: 15px;
    opacity: 0.9;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}
.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px 18px;
    transition: box-shadow .2s, transform .2s;
}
.stat-card:hover {
    box-shadow: var(--shadow);
    transform: translateY(-1px);
}
.stat-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.stat-icon.blue   { background: #e8f0fa; }
.stat-icon.green  { background: #e6f4ec; }
.stat-icon.orange { background: #fff4e5; }
.stat-icon.red    { background: #feeceb; }
.stat-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 99px;
}
.stat-badge.ok    { background: var(--success-bg); color: var(--success); }
.stat-badge.warn  { background: var(--warning-bg); color: var(--warning); }
.stat-badge.alert { background: var(--danger-bg);  color: var(--danger); }
.stat-value {
    font-size: 26px;
    font-weight: 700;
    color: var(--text);
    line-height: 1;
    margin-bottom: 4px;
}
.stat-label { font-size: 13px; color: var(--text-muted); font-weight: 500; }
.stat-sub { font-size: 11.5px; color: var(--text-muted); margin-top: 5px; }

.bottom-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 18px;
    margin-bottom: 18px;
    align-items: start;
}
.col-left, .col-right {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 18px 12px;
    border-bottom: 1px solid var(--border);
}
.section-head h3 { font-size: 14.5px; font-weight: 600; color: var(--navy); }
.section-head a { font-size: 12px; font-weight: 600; color: #1E3A5F; text-decoration: none; }
.section-head a:hover { text-decoration: underline; }

.chart-area { padding: 16px 18px 18px; }
.chart-bars { display: flex; align-items: flex-end; gap: 10px; height: 112px; }
.chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 5px; height: 100%; }
.chart-count { font-size: 11px; font-weight: 600; color: var(--text-muted); line-height: 1; }
.chart-bar-wrap { flex: 1; display: flex; align-items: flex-end; width: 100%; }
.chart-bar {
    width: 100%;
    background: linear-gradient(180deg, #2D6A4F 0%, #1E3A5F 100%);
    border-radius: 5px 5px 0 0;
    min-height: 4px;
    opacity: 0.85;
    transition: opacity .15s;
}
.chart-bar:hover { opacity: 1; }
.chart-day { font-size: 11px; font-weight: 600; color: var(--text-muted); }

.activity-list { padding: 4px 18px 8px; }
.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    text-decoration: none;
    color: inherit;
    transition: background .15s;
}
.activity-item:last-child { border-bottom: none; }
.activity-dot {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
}
.activity-dot.borrow  { background: #e8f0fa; }
.activity-dot.return  { background: #e6f4ec; }
.activity-dot.overdue { background: #feeceb; }
.activity-info { flex: 1; min-width: 0; }
.activity-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.activity-sub {
    font-size: 12px;
    color: var(--text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.activity-meta-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
    flex-shrink: 0;
}
.activity-time { font-size: 11px; color: var(--text-light); white-space: nowrap; }

.popular-list { padding: 4px 18px 8px; }
.popular-item { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid var(--border); }
.popular-item:last-child { border-bottom: none; }
.popular-rank {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: var(--bg);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    flex-shrink: 0;
}
.popular-rank.top { background: #fff7ed; border-color: #fcd34d; color: #92400e; }
.popular-info { flex: 1; min-width: 0; }
.popular-title { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.popular-count { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }

.mini-empty { text-align: center; padding: 28px 16px; color: var(--text-muted); font-size: 13px; line-height: 1.5; }
.pg-footer { text-align: center; font-size: 12px; color: var(--text-light); margin-top: 4px; }

@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 860px) { .bottom-grid { grid-template-columns: 1fr; } }
@media (max-width: 640px) {
    .welcome-banner { flex-direction: column; align-items: flex-start; padding: 16px 18px; }
}
@media (max-width: 540px) { .stats-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

{{-- WELCOME BANNER (RINGKAS & SELARAS NAVY + HIJAU HUTAN) --}}
<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Selamat datang, {{ $pengguna->name ?? $pengguna->username }}!</h2>
        <p>Masuk sebagai <strong>{{ ucfirst($pengguna->role) }}</strong> &middot; Pantau sirkulasi, stok koleksi, dan keterlambatan pengembalian buku hari ini.</p>
    </div>
    <div class="welcome-date-pill" aria-label="Tanggal hari ini">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <span>{{ $tanggalHariIni }}</span>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon blue" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#1E3A5F;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            @if($totalJudulBuku > 0)
                <span class="stat-badge ok">Tersedia</span>
            @else
                <span class="stat-badge warn">Kosong</span>
            @endif
        </div>
        <div class="stat-value">{{ number_format($totalJudulBuku) }}</div>
        <div class="stat-label">Judul Buku</div>
        <div class="stat-sub">{{ number_format($totalEksemplar) }} eksemplar &middot; {{ number_format($totalTersedia) }} tersedia</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon green" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#2D6A4F;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            @if($totalAnggotaAktif > 0)
                <span class="stat-badge ok">Aktif</span>
            @else
                <span class="stat-badge warn">Belum ada</span>
            @endif
        </div>
        <div class="stat-value">{{ number_format($totalAnggotaAktif) }}</div>
        <div class="stat-label">Anggota Aktif</div>
        <div class="stat-sub">Terdaftar di perpustakaan</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon orange" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#d97706;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
            </div>
            @if($peminjamanBerjalan > 0)
                <span class="stat-badge warn">Berjalan</span>
            @else
                <span class="stat-badge ok">Tidak ada</span>
            @endif
        </div>
        <div class="stat-value">{{ number_format($peminjamanBerjalan) }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-sub">{{ $pengembalianHariIni }} dikembalikan hari ini</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-top">
            <div class="stat-icon red" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#dc2626;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            @if($terlambat > 0)
                <span class="stat-badge alert">Perhatian!</span>
            @else
                <span class="stat-badge ok">Aman</span>
            @endif
        </div>
        <div class="stat-value">{{ number_format($terlambat) }}</div>
        <div class="stat-label">Terlambat Dikembalikan</div>
        <div class="stat-sub">Melewati batas waktu pinjam</div>
    </div>

</div>

{{-- BOTTOM GRID --}}
<div class="bottom-grid">

    <div class="col-left">

        {{-- Grafik 7 Hari Terakhir (Bahasa Indonesia) --}}
        <div class="card">
            <div class="section-head">
                <h3>Grafik Peminjaman (7 Hari Terakhir)</h3>
            </div>
            <div class="chart-area">
                @php
                    $jumlahArr = collect($grafikData)->pluck('jumlah')->toArray();
                    $maxGrafik = !empty($jumlahArr) ? max(array_merge($jumlahArr, [1])) : 1;
                @endphp
                <div class="chart-bars">
                    @foreach($grafikData as $item)
                        @php $pct = $maxGrafik > 0 ? intval($item['jumlah'] / $maxGrafik * 100) : 0; @endphp
                        <div class="chart-col">
                            <span class="chart-count">{{ $item['jumlah'] }}</span>
                            <div class="chart-bar-wrap">
                                <div class="chart-bar" style="height:{{ ($pct < 5 ? 5 : $pct) }}%;" title="{{ $item['label'] }}: {{ $item['jumlah'] }} peminjaman"></div>
                            </div>
                            <span class="chart-day">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                @if(collect($grafikData)->sum('jumlah') == 0)
                    <p style="text-align:center;font-size:12px;margin-top:10px;color:var(--text-muted);">Belum ada peminjaman dalam 7 hari terakhir.</p>
                @endif
            </div>
        </div>

        {{-- Buku Paling Populer --}}
        <div class="card">
            <div class="section-head">
                <h3>Buku Paling Populer</h3>
                <a href="{{ route('buku.index') }}">Lihat semua &rarr;</a>
            </div>
            <div class="popular-list">
                @forelse($bukuPopuler as $i => $buku)
                    <div class="popular-item">
                        <div class="popular-rank {{ $i < 3 ? 'top' : '' }}">{{ $i + 1 }}</div>
                        <div class="popular-info">
                            <div class="popular-title">{{ $buku->judul }}</div>
                            <div class="popular-count">{{ $buku->detail_peminjaman_count }} kali dipinjam</div>
                        </div>
                    </div>
                @empty
                    <div class="mini-empty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:28px;height:28px;margin:0 auto 8px;display:block;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Belum ada data peminjaman buku.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <div class="col-right">

        {{-- Transaksi Peminjaman Terbaru (Pengganti Akses Cepat) --}}
        <div class="card">
            <div class="section-head">
                <h3>Transaksi Peminjaman Terbaru</h3>
                <a href="{{ route('peminjaman.index') }}">Lihat semua &rarr;</a>
            </div>
            <div class="activity-list">
                @forelse($aktivitasTerbaru as $pinjam)
                    @php
                        $isLate = $pinjam->status === 'terlambat'
                            || ($pinjam->status === 'dipinjam' && $pinjam->batas_kembali < \Carbon\Carbon::today());
                        $isReturned = $pinjam->status === 'dikembalikan';
                        $namaAnggota = $pinjam->anggota->nama ?? '—';
                        $firstDetail = $pinjam->detailPeminjaman->first();
                        $extraBooks = max(0, $pinjam->detailPeminjaman->count() - 1);
                        $judulBuku = $firstDetail ? ($firstDetail->buku->judul ?? 'Buku tidak ditemukan') : 'Transaksi buku';
                        if ($extraBooks > 0) {
                            $judulBuku .= " (+{$extraBooks} buku lain)";
                        }
                    @endphp
                    <a href="{{ route('peminjaman.show', $pinjam) }}" class="activity-item">
                        <div class="activity-dot {{ $isReturned ? 'return' : ($isLate ? 'overdue' : 'borrow') }}" aria-hidden="true">
                            @if($isReturned)
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:16px;height:16px;color:#2D6A4F;"><polyline points="20 6 9 17 4 12"/></svg>
                            @elseif($isLate)
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:#dc2626;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:#1E3A5F;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            @endif
                        </div>
                        <div class="activity-info">
                            <div class="activity-title">{{ $namaAnggota }}</div>
                            <div class="activity-sub" title="{{ $judulBuku }}">{{ $judulBuku }}</div>
                        </div>
                        <div class="activity-meta-right">
                            @if($isReturned)
                                <span class="badge badge-success">Dikembalikan</span>
                            @elseif($isLate)
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-info">Dipinjam</span>
                            @endif
                            <span class="activity-time">{{ $pinjam->tanggal_pinjam?->format('d/m/Y') ?? '—' }}</span>
                        </div>
                    </a>
                @empty
                    <div class="mini-empty">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:30px;height:30px;margin:0 auto 8px;display:block;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Belum ada transaksi peminjaman atau pengembalian buku.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>

<p class="pg-footer">&copy; {{ date('Y') }} Sistem Informasi Perpustakaan SD Negeri 1 Bantar</p>

@endsection
