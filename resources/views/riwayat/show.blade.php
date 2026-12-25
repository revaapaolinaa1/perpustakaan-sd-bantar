@extends(in_array(auth()->user()?->role, ['guru', 'siswa'], true) ? 'layouts.portal' : 'layouts.admin')

@section('title', 'Rincian Peminjaman #PMJ-' . str_pad((string) $peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT))
@section('page-heading', 'Rincian Peminjaman')
@section('page-description', 'Detail buku yang dipinjam.')

@push('styles')
<style>
    .detail-wrap {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .detail-card {
        background: #FFFFFF;
        border: 1px solid #E8E1D5;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 6px 20px -8px rgba(30, 58, 95, 0.07);
    }

    .detail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .detail-code {
        font-family: 'Nunito', 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 19px;
        font-weight: 800;
        color: #1E3A5F;
    }

    .detail-sub {
        font-size: 13px;
        color: #64748B;
        margin-top: 2px;
    }

    .date-pills {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .date-box {
        background: #FAF8F5;
        border: 1px solid #EAE4D8;
        border-radius: 14px;
        padding: 13px 16px;
    }

    .date-box span {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
    }

    .date-box strong {
        display: block;
        font-size: 15px;
        font-weight: 700;
        color: #1E3A5F;
        margin-top: 3px;
    }

    .detail-table-wrap {
        overflow-x: auto;
        border: 1px solid #EFECE6;
        border-radius: 14px;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 520px;
    }

    .detail-table th {
        text-align: left;
        padding: 12px 15px;
        background: #FAF8F5;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748B;
        border-bottom: 1px solid #EAE4D8;
    }

    .detail-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #F3EFE8;
        font-size: 14px;
        color: #1E293B;
    }

    .detail-table tbody tr:last-child td {
        border-bottom: none;
    }

    @media (max-width: 640px) {
        .date-pills { grid-template-columns: 1fr; }
        .detail-card { padding: 16px; }
    }
</style>
@endpush

@section('content')
<div class="detail-wrap">
    <div>
        <a href="{{ route('riwayat.index') }}" class="btn btn-light btn-sm">&larr; Kembali</a>
    </div>

    <section class="detail-card">
        <div class="detail-head">
            <div>
                <div class="detail-code">#PMJ-{{ str_pad((string) $peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="detail-sub">{{ $peminjaman->anggota->nama ?? '—' }}</div>
            </div>
            @if($peminjaman->status === 'dikembalikan')
                <span class="badge badge-success">Dikembalikan</span>
            @elseif($isOverdue)
                <span class="badge badge-danger">Terlambat ({{ $hariTerlambat }} hari)</span>
            @else
                <span class="badge badge-info">Dipinjam</span>
            @endif
        </div>

        <div class="date-pills">
            <div class="date-box">
                <span>Tanggal Pinjam</span>
                <strong>{{ $peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</strong>
            </div>
            <div class="date-box">
                <span>Jatuh Tempo</span>
                <strong>{{ $peminjaman->batas_kembali->translatedFormat('d M Y') }}</strong>
            </div>
        </div>

        <div class="detail-table-wrap">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Kode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tgl Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->detailPeminjaman as $detail)
                        <tr>
                            <td><strong>{{ $detail->buku->judul ?? 'Buku' }}</strong></td>
                            <td><code>{{ $detail->buku->kode_buku ?? '—' }}</code></td>
                            <td>{{ $detail->jumlah }} eks</td>
                            <td>
                                @if($detail->status_item === 'dikembalikan')
                                    <span class="badge badge-success">Dikembalikan</span>
                                @else
                                    <span class="badge badge-info">Dipinjam</span>
                                @endif
                            </td>
                            <td>{{ $detail->pengembalian?->tanggal_kembali?->translatedFormat('d M Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
