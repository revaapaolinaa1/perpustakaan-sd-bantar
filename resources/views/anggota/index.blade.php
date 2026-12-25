@extends('layouts.admin')

@section('title', 'Data Anggota Perpustakaan')
@section('page-heading', 'Data Anggota Perpustakaan')
@section('page-description', 'Kelola informasi siswa, guru, dan staff yang terdaftar sebagai anggota perpustakaan SDN 1 Bantar.')

@push('styles')
<style>
    .member-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }
    .m-stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: var(--shadow-sm);
    }
    .m-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .m-stat-icon.blue { background: #e0f2fe; color: #0284c7; }
    .m-stat-icon.indigo { background: #e0e7ff; color: #4338ca; }
    .m-stat-icon.purple { background: #f3e8ff; color: #7e22ce; }
    .m-stat-icon.emerald { background: #d1fae5; color: #059669; }
    .m-stat-info .num { font-size: 22px; font-weight: 700; color: var(--text); line-height: 1.1; }
    .m-stat-info .lbl { font-size: 12px; color: var(--text-muted); margin-top: 3px; }

    .btn-detail {
        background: var(--info-bg);
        color: var(--info);
        padding: 6px 10px;
    }

    @media (max-width: 900px) {
        .member-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 540px) {
        .member-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- STATISTIK ANGGOTA --}}
<div class="member-stats">
    <div class="m-stat-card">
        <div class="m-stat-icon blue" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#2563eb;"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div class="m-stat-info">
            <div class="num">{{ number_format($totalAnggota) }}</div>
            <div class="lbl">Total Anggota</div>
        </div>
    </div>
    <div class="m-stat-card">
        <div class="m-stat-icon indigo" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#4f46e5;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
        </div>
        <div class="m-stat-info">
            <div class="num">{{ number_format($totalSiswa) }}</div>
            <div class="lbl">Siswa / Siswi</div>
        </div>
    </div>
    <div class="m-stat-card">
        <div class="m-stat-icon purple" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#7c3aed;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <div class="m-stat-info">
            <div class="num">{{ number_format($totalGuruStaff) }}</div>
            <div class="lbl">Guru & Staff</div>
        </div>
    </div>
    <div class="m-stat-card">
        <div class="m-stat-icon emerald" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;color:#059669;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="m-stat-info">
            <div class="num">{{ number_format($totalAktif) }}</div>
            <div class="lbl">Anggota Aktif</div>
        </div>
    </div>
</div>

<section class="panel">
    {{-- TOOLBAR ATAS --}}
    <div class="toolbar">
        <div>
            <strong>Daftar Anggota Perpustakaan</strong>
            <div class="muted">{{ $anggotaList->total() }} anggota terdaftar</div>
        </div>
        <a class="btn btn-primary" href="{{ route('anggota.create') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Tambah Anggota Baru
        </a>
    </div>

    {{-- FILTER & SEARCH --}}
    <form class="search-form" action="{{ route('anggota.index') }}" method="GET" style="margin-bottom: 20px;">
        <input class="input" type="search" name="q" value="{{ $search }}"
               placeholder="Cari NIS, NIP, nama, atau kelas..."
               style="max-width: 300px;" aria-label="Cari anggota">

        <select class="select" name="tipe" style="max-width: 170px;" aria-label="Filter tipe anggota">
            <option value="">Semua Tipe</option>
            <option value="siswa" @selected($tipeDipilih === 'siswa')>Siswa</option>
            <option value="guru" @selected($tipeDipilih === 'guru')>Guru</option>
            <option value="staff" @selected($tipeDipilih === 'staff')>Staff</option>
        </select>

        <select class="select" name="status" style="max-width: 160px;" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($statusDipilih === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($statusDipilih === 'nonaktif')>Nonaktif</option>
        </select>

        <button class="btn btn-primary" type="submit">Filter</button>
        @if($search !== '' || $tipeDipilih || $statusDipilih)
            <a class="btn btn-light" href="{{ route('anggota.index') }}">Reset</a>
        @endif
    </form>

    {{-- TABEL ANGGOTA --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Nomor Induk / Nama Anggota</th>
                    <th>Tipe & Kelas</th>
                    <th>No. HP / Kontak</th>
                    <th>Status</th>
                    <th>Riwayat Pinjam</th>
                    <th style="width: 190px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotaList as $anggota)
                    <tr>
                        <td>{{ $anggotaList->firstItem() + $loop->index }}</td>
                        <td>
                            <div style="font-weight: 600; color: var(--text);">{{ $anggota->nama }}</div>
                            <div class="muted">
                                @if($anggota->tipe_anggota === 'siswa')
                                    NIS: <strong>{{ $anggota->nomor_induk }}</strong>
                                @else
                                    NIP/ID: <strong>{{ $anggota->nomor_induk }}</strong>
                                @endif
                                @if($anggota->pengguna)
                                    · <span style="color:#1E3A5F; font-weight:600;">Akun: @<span>{{ $anggota->pengguna->username }}</span></span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($anggota->tipe_anggota === 'siswa')
                                <span class="badge badge-info" style="font-weight: 600;">Siswa @if($anggota->kelas) · Kls {{ $anggota->kelas }} @endif</span>
                            @elseif($anggota->tipe_anggota === 'guru')
                                <span class="badge badge-warning" style="font-weight: 600;">Guru</span>
                            @else
                                <span class="badge badge-neutral" style="font-weight: 600;">Staff</span>
                            @endif
                        </td>
                        <td style="font-size: 12.5px; color: var(--text);">
                            {{ $anggota->no_hp ?? '—' }}
                        </td>
                        <td>
                            @if($anggota->status === 'aktif')
                                <span class="badge badge-success">● Aktif</span>
                            @else
                                <span class="badge badge-neutral" style="color: var(--text-light);">○ Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            @if($anggota->peminjaman_count > 0)
                                <a href="{{ route('anggota.show', $anggota) }}" class="badge badge-info" style="text-decoration:none;">
                                    {{ $anggota->peminjaman_count }} Transaksi
                                </a>
                            @else
                                <span class="badge badge-neutral">Belum pernah pinjam</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div class="actions" style="justify-content: center;">
                                <a class="btn btn-detail btn-sm" href="{{ route('anggota.show', $anggota) }}" title="Lihat detail & riwayat pinjam">
                                    Detail
                                </a>
                                <a class="btn btn-edit btn-sm" href="{{ route('anggota.edit', $anggota) }}" title="Edit data anggota">
                                    Edit
                                </a>

                                @if($anggota->peminjaman_count > 0)
                                    <button type="button"
                                            class="btn btn-delete btn-sm"
                                            style="opacity: 0.6; cursor: not-allowed;"
                                            title="Anggota memiliki {{ $anggota->peminjaman_count }} riwayat peminjaman dan tidak dapat dihapus."
                                            onclick="alert('Anggota \'{{ addslashes($anggota->nama) }}\' tidak dapat dihapus karena memiliki {{ $anggota->peminjaman_count }} riwayat transaksi peminjaman. Silakan ubah status menjadi Nonaktif jika sudah tidak aktif.')">
                                        Hapus
                                    </button>
                                @else
                                    <form action="{{ route('anggota.destroy', $anggota) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota \'{{ addslashes($anggota->nama) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-delete btn-sm" type="submit" title="Hapus anggota">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="icon">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.4;"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </div>
                                <strong>Belum ada data anggota perpustakaan</strong>
                                <p>Coba ubah kata kunci pencarian atau daftarkan anggota baru sekarang.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($anggotaList->hasPages())
        <div class="pagination">
            {{ $anggotaList->links() }}
        </div>
    @endif
</section>
@endsection
