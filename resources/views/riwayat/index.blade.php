@extends(in_array(auth()->user()?->role, ['guru', 'siswa'], true) ? 'layouts.portal' : 'layouts.admin')

@section('title', 'Riwayat Transaksi')
@section('page-heading', $isStaff ? 'Riwayat Transaksi' : 'Riwayat Transaksi Saya')
@section('page-description', 'Daftar peminjaman dan pengembalian buku.')

@push('styles')
<style>
    .riwayat-wrap {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 18px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(30, 58, 95, 0.04);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .summary-icon.blue { background: #E0F2FE; color: #0369A1; }
    .summary-icon.green { background: #E6F4EC; color: #1B5E3F; }
    .summary-icon.red { background: #FEE2E2; color: #B91C1C; }

    .summary-num {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #1E3A5F;
        line-height: 1.1;
    }

    .summary-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748B;
        margin-top: 2px;
    }

    .riwayat-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 6px 20px -8px rgba(30, 58, 95, 0.07);
    }

    .riwayat-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .riwayat-title {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #1E3A5F;
    }

    .riwayat-filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .riwayat-input {
        height: 40px;
        padding: 0 14px;
        border-radius: 11px;
        border: 1.5px solid #DFD7C8;
        background: #FAF8F5;
        font-family: inherit;
        font-size: 13.5px;
        color: #1E293B;
        min-width: 220px;
    }

    .riwayat-input:focus {
        outline: none;
        background: #FFFFFF;
        border-color: #1E3A5F;
    }

    .riwayat-select {
        height: 40px;
        padding: 0 12px;
        border-radius: 11px;
        border: 1.5px solid #DFD7C8;
        background: #FAF8F5;
        font-family: inherit;
        font-size: 13.5px;
        color: #1E293B;
    }

    .riwayat-table-wrap {
        overflow-x: auto;
        border: 1px solid #EFECE6;
        border-radius: 14px;
    }

    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .riwayat-table th {
        text-align: left;
        padding: 13px 16px;
        background: #FAF8F5;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748B;
        border-bottom: 1px solid #EAE4D8;
    }

    .riwayat-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #F3EFE8;
        font-size: 14px;
        vertical-align: middle;
        color: #1E293B;
    }

    .riwayat-table tbody tr:last-child td {
        border-bottom: none;
    }

    .riwayat-table tbody tr:hover {
        background: #FCFBF9;
    }

    .book-item-line {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        color: #1E3A5F;
    }

    .book-item-line + .book-item-line {
        margin-top: 6px;
    }

    .book-qty-pill {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748B;
        background: #FAF8F5;
        border: 1px solid #EAE4D8;
        padding: 1px 7px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    .borrower-sub {
        font-size: 12px;
        color: #64748B;
        margin-top: 4px;
    }

    .detail-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        border-radius: 10px;
        background: #F1EDE5;
        color: #1E3A5F;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s ease;
    }

    .detail-link-btn:hover {
        background: #E2DACB;
    }

    .riwayat-empty {
        text-align: center;
        padding: 46px 20px;
    }

    .riwayat-empty-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #FAF8F5;
        color: #1E3A5F;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .riwayat-empty p {
        font-size: 14.5px;
        font-weight: 600;
        color: #64748B;
    }

    @media (max-width: 780px) {
        .summary-cards { grid-template-columns: 1fr; gap: 12px; }
        .riwayat-card { padding: 16px; }
        .riwayat-input { width: 100%; }
    }
</style>
@endpush

@section('content')
<div class="riwayat-wrap">
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-icon blue" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <div class="summary-num">{{ number_format($sedangDipinjam) }}</div>
                <div class="summary-label">Sedang Dipinjam</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="summary-num" style="color:#1B5E3F;">{{ number_format($sudahDikembalikan) }}</div>
                <div class="summary-label">Sudah Dikembalikan</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon red" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="summary-num" style="color:#B91C1C;">{{ number_format($terlambat) }}</div>
                <div class="summary-label">Terlambat</div>
            </div>
        </div>
    </div>

    <section class="riwayat-card">
        <div class="riwayat-toolbar">
            <h1 class="riwayat-title">
                {{ $isStaff ? 'Riwayat Peminjaman Anggota' : 'Daftar Peminjaman Saya' }}
            </h1>

            <form class="riwayat-filter-form" action="{{ route('riwayat.index') }}" method="GET">
                <input
                    class="riwayat-input"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul buku..."
                    aria-label="Cari riwayat"
                >
                <select class="riwayat-select" name="status" onchange="this.form.submit()" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" @selected($statusDipilih === 'dipinjam')>Dipinjam</option>
                    <option value="dikembalikan" @selected($statusDipilih === 'dikembalikan')>Dikembalikan</option>
                    <option value="terlambat" @selected($statusDipilih === 'terlambat')>Terlambat</option>
                </select>
                <button class="btn btn-primary btn-sm" type="submit" style="height:40px; padding:0 16px;">Cari</button>
                @if($search !== '' || $statusDipilih)
                    <a class="btn btn-light btn-sm" href="{{ route('riwayat.index') }}" style="height:40px; padding:0 14px;">Reset</a>
                @endif
            </form>
        </div>

        @if($riwayatList->isEmpty())
            <div class="riwayat-empty">
                <div class="riwayat-empty-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p>Belum ada riwayat peminjaman buku.</p>
            </div>
        @else
            <div class="riwayat-table-wrap">
                <table class="riwayat-table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th style="text-align: right;">Rincian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatList as $loan)
                            @php
                                $isLate = $loan->status === 'terlambat'
                                    || ($loan->status === 'dipinjam' && $loan->batas_kembali < \Carbon\Carbon::today());
                            @endphp
                            <tr>
                                <td>
                                    @foreach($loan->detailPeminjaman as $detail)
                                        <div class="book-item-line">
                                            <span>{{ $detail->buku->judul ?? 'Buku' }}</span>
                                            <span class="book-qty-pill">{{ $detail->jumlah }} eks</span>
                                        </div>
                                    @endforeach
                                    @if($isStaff)
                                        <div class="borrower-sub">{{ $loan->anggota->nama ?? '—' }}</div>
                                    @endif
                                </td>
                                <td>{{ $loan->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $loan->batas_kembali->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($loan->status === 'dikembalikan')
                                        <span class="badge badge-success">Dikembalikan</span>
                                    @elseif($isLate)
                                        <span class="badge badge-danger">Terlambat</span>
                                    @else
                                        <span class="badge badge-info">Dipinjam</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <a class="detail-link-btn" href="{{ route('riwayat.show', $loan) }}">
                                        <span>Lihat</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($riwayatList->hasPages())
            <div class="pagination">{{ $riwayatList->links() }}</div>
        @endif
    </section>
</div>
@endsection
