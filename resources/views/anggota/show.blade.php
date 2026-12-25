@extends('layouts.admin')

@section('title', 'Detail Anggota: ' . $anggota->nama)
@section('page-heading', 'Detail Anggota Perpustakaan')
@section('page-description', 'Informasi profil dan riwayat transaksi peminjaman buku anggota perpustakaan.')

@push('styles')
<style>
    .member-profile-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    .profile-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        text-align: center;
    }
    .big-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--accent-light);
        color: var(--accent);
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border: 2px solid #bfdbfe;
    }
    .profile-name { font-size: 18px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
    .profile-badge { margin-bottom: 16px; }
    .profile-details {
        text-align: left;
        border-top: 1px solid var(--border);
        padding-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }
    .detail-label { color: var(--text-muted); font-size: 12px; }
    .detail-value { font-weight: 600; color: var(--text); }

    .loan-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .l-stat-box {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 14px 16px;
    }
    .l-stat-box .num { font-size: 20px; font-weight: 700; color: var(--text); }
    .l-stat-box .lbl { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }

    @media (max-width: 860px) {
        .member-profile-grid { grid-template-columns: 1fr; }
        .loan-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endpush

@section('content')

<div style="margin-bottom: 16px;">
    <a href="{{ route('anggota.index') }}" class="btn btn-light btn-sm">
        &larr; Kembali ke Daftar Anggota
    </a>
</div>

<div class="member-profile-grid">
    {{-- KARTU PROFIL --}}
    <div class="profile-card">
        <div class="big-avatar">
            {{ strtoupper(substr($anggota->nama, 0, 1)) }}
        </div>
        <div class="profile-name">{{ $anggota->nama }}</div>
        <div class="profile-badge">
            @if($anggota->tipe_anggota === 'siswa')
                <span class="badge badge-info">Siswa SDN 1 Bantar</span>
            @elseif($anggota->tipe_anggota === 'guru')
                <span class="badge badge-warning">Dewan Guru</span>
            @else
                <span class="badge badge-neutral">Staff / Karyawan</span>
            @endif
        </div>

        <div class="profile-details">
            <div class="detail-row">
                <span class="detail-label">Nomor Induk (NIS/NIP)</span>
                <span class="detail-value">{{ $anggota->nomor_induk }}</span>
            </div>
            @if($anggota->tipe_anggota === 'siswa')
                <div class="detail-row">
                    <span class="detail-label">Kelas Saat Ini</span>
                    <span class="detail-value badge badge-neutral">Kelas {{ $anggota->kelas ?? '—' }}</span>
                </div>
            @endif
            <div class="detail-row">
                <span class="detail-label">Kontak / No. HP</span>
                <span class="detail-value">{{ $anggota->no_hp ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status Keanggotaan</span>
                <span>
                    @if($anggota->status === 'aktif')
                        <span class="badge badge-success">● Aktif</span>
                    @else
                        <span class="badge badge-danger">○ Nonaktif</span>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Akun Portal</span>
                <span class="detail-value">
                    @if($anggota->pengguna)
                        <span class="badge badge-info">@<span>{{ $anggota->pengguna->username }}</span></span>
                    @else
                        <span class="muted">Belum dibuat</span>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Terdaftar Sejak</span>
                <span class="detail-value">{{ $anggota->created_at ? $anggota->created_at->translatedFormat('d M Y') : '—' }}</span>
            </div>
        </div>

        <div style="margin-top: 20px; display:flex; gap:8px;">
            <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-warning btn-sm" style="flex:1; justify-content:center;">
                Edit Biodata
            </a>
            @if($anggota->status === 'aktif')
                <a href="{{ route('peminjaman.create') }}?id_anggota={{ $anggota->id_anggota }}" class="btn btn-primary btn-sm" style="flex:1; justify-content:center; gap:6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    Pinjam Buku
                </a>
            @endif
        </div>
    </div>

    {{-- KONTEN KANAN: STATISTIK & RIWAYAT PINJAM --}}
    <div>
        {{-- STATS KECIL PINJAM --}}
        <div class="loan-stat-grid">
            <div class="l-stat-box">
                <div class="num">{{ $totalPinjam }}</div>
                <div class="lbl">Total Transaksi</div>
            </div>
            <div class="l-stat-box" style="border-left: 3px solid #3b82f6;">
                <div class="num" style="color: #2563eb;">{{ $sedangDipinjam }}</div>
                <div class="lbl">Sedang Dipinjam</div>
            </div>
            <div class="l-stat-box" style="border-left: 3px solid #ef4444;">
                <div class="num" style="color: #dc2626;">{{ $terlambat }}</div>
                <div class="lbl">Terlambat Kembali</div>
            </div>
            <div class="l-stat-box" style="border-left: 3px solid #10b981;">
                <div class="num" style="color: #059669;">{{ $selesai }}</div>
                <div class="lbl">Selesai / Kembali</div>
            </div>
        </div>

        {{-- TABEL RIWAYAT PEMINJAMAN --}}
        <section class="panel" style="margin-bottom: 0;">
            <div class="toolbar" style="margin-bottom: 12px;">
                <strong>Riwayat Peminjaman Buku</strong>
                <span class="muted">{{ $anggota->peminjaman->count() }} catatan transaksi</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Buku yang Dipinjam</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggota->peminjaman as $pinjam)
                            @php
                                $isOverdue = $pinjam->status === 'dipinjam' && $pinjam->batas_kembali < now()->startOfDay();
                            @endphp
                            <tr>
                                <td>
                                    <strong style="color: var(--accent);">#PMJ-{{ str_pad($pinjam->id_peminjaman, 5, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>{{ $pinjam->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>
                                    {{ $pinjam->batas_kembali->translatedFormat('d M Y') }}
                                    @if($isOverdue)
                                        <div style="color:var(--danger); font-size:11px; font-weight:600;">(Lewat waktu)</div>
                                    @endif
                                </td>
                                <td>
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        @foreach($pinjam->detailPeminjaman as $detail)
                                            <li style="margin-bottom: 4px; font-size: 12.5px;">
                                                <strong>{{ $detail->buku->judul ?? 'Buku dihapus' }}</strong>
                                                <span class="muted">({{ $detail->jumlah }} eks)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    @if($pinjam->status === 'dikembalikan')
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @elseif($pinjam->status === 'terlambat' || $isOverdue)
                                        <span class="badge badge-danger">Terlambat</span>
                                    @else
                                        <span class="badge badge-info">Dipinjam</span>
                                    @endif
                                </td>
                                <td style="font-size: 12px; color: var(--text-muted);">
                                    {{ $pinjam->petugas->name ?? $pinjam->petugas->username ?? 'Petugas' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state" style="padding: 28px 16px;">
                                        <div class="icon" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:36px;height:36px;color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        </div>
                                        <strong>Belum ada transaksi peminjaman</strong>
                                        <p>Anggota ini belum pernah meminjam buku dari perpustakaan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

@endsection
