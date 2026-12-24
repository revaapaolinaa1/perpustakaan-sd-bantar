@extends('layouts.admin')

@section('title', 'Proses Pengembalian Buku')
@section('page-heading', 'Proses Pengembalian Buku')
@section('page-description', 'Catat pengembalian buku, periksa kondisi buku fisik, dan hitung denda keterlambatan.')

@push('styles')
<style>
    .return-form-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 24px;
    }
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 22px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 20px;
    }
    .card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .loan-summary-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: var(--radius-sm);
        padding: 16px;
        margin-top: 14px;
        font-size: 13px;
    }
    .book-return-item {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        margin-bottom: 14px;
    }
    .book-return-item:last-child {
        margin-bottom: 0;
    }
    .late-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        font-size: 12.5px;
        margin-top: 12px;
    }

    @media (max-width: 900px) {
        .return-form-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

@if($errors->any())
    <div class="flash error" style="margin-bottom: 20px;">
        <strong>Perhatian!</strong> Terjadi kesalahan dalam pemrosesan pengembalian:
        <ul style="margin-top: 6px; margin-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('pengembalian.store') }}" method="POST" id="formPengembalian">
    @csrf

    <div class="return-form-grid">
        {{-- KOLOM KIRI: PILIH TRANSAKSI & TANGGAL --}}
        <div>
            <div class="form-card">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>1. Pilih Transaksi Peminjaman</span>
                </div>

                <div class="field">
                    <label for="select_loan">Peminjaman Berjalan <span style="color:var(--danger)">*</span></label>
                    <select class="select" id="select_loan" onchange="onLoanSelectChange(this)">
                        <option value="">-- Pilih Transaksi Peminjaman yang Sedang Berjalan --</option>
                        @foreach($activeLoans as $loan)
                            @php
                                $sisaItem = $loan->detailPeminjaman->count();
                            @endphp
                            <option value="{{ $loan->id_peminjaman }}"
                                @selected($selectedLoan && $selectedLoan->id_peminjaman === $loan->id_peminjaman)
                                data-url="{{ route('pengembalian.create') }}?id_peminjaman={{ $loan->id_peminjaman }}">
                                #PMJ-{{ str_pad($loan->id_peminjaman, 5, '0', STR_PAD_LEFT) }} &mdash;
                                {{ $loan->anggota->nama ?? 'Anggota' }} ({{ $loan->anggota->nomor_induk ?? '-' }}) &mdash;
                                {{ $sisaItem }} buku belum kembali
                            </option>
                        @endforeach
                    </select>
                    <div class="hint">Hanya menampilkan transaksi yang masih memiliki buku yang belum dikembalikan.</div>
                </div>

                @if($selectedLoan)
                    @php
                        $today = \Carbon\Carbon::today();
                        $batas = \Carbon\Carbon::parse($selectedLoan->batas_kembali);
                        $isLate = $today->gt($batas);
                        $lateDays = $isLate ? $today->diffInDays($batas) : 0;
                    @endphp
                    <div class="loan-summary-box">
                        <div style="font-weight: 700; color: var(--navy); margin-bottom: 8px; font-size: 14px;">
                            Transaksi #PMJ-{{ str_pad($selectedLoan->id_peminjaman, 5, '0', STR_PAD_LEFT) }}
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Peminjam:</span>
                                <strong>{{ $selectedLoan->anggota->nama ?? '—' }} ({{ $selectedLoan->anggota->nomor_induk ?? '—' }})</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Tipe & Kelas:</span>
                                <span>{{ ucfirst($selectedLoan->anggota->tipe_anggota ?? '—') }} {{ $selectedLoan->anggota->kelas ? 'Kls ' . $selectedLoan->anggota->kelas : '' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Tanggal Pinjam:</span>
                                <span>{{ $selectedLoan->tanggal_pinjam->translatedFormat('d M Y') }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between;">
                                <span style="color:var(--text-muted)">Jatuh Tempo:</span>
                                <strong style="color: {{ $isLate ? 'var(--danger)' : 'var(--text)' }};">
                                    {{ $selectedLoan->batas_kembali->translatedFormat('d M Y') }}
                                </strong>
                            </div>
                        </div>

                        @if($isLate)
                            <div class="late-alert">
                                <strong>Terlambat {{ $lateDays }} Hari!</strong><br>
                                Melewati batas waktu pinjam ({{ $selectedLoan->batas_kembali->translatedFormat('d M Y') }}). Perhitungan denda otomatis: Rp 500 per hari / buku.
                            </div>
                        @else
                            <div style="margin-top: 10px; font-size: 12px; color: var(--success); font-weight: 600;">
                                Dikembalikan tepat waktu (bebas denda keterlambatan).
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            @if($selectedLoan)
                <div class="form-card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>2. Tanggal Pengembalian Aktual</span>
                    </div>
                    <div class="field">
                        <label for="tanggal_kembali">Tanggal Diterima Petugas <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="date" id="tanggal_kembali" name="tanggal_kembali"
                               value="{{ old('tanggal_kembali', $defaultTglKembali) }}" required onchange="recalculateLateFines()">
                        <div class="hint">Tanggal saat buku fisik diserahkan ke meja pelayanan perpustakaan.</div>
                    </div>
                </div>
            @endif
        </div>

        {{-- KOLOM KANAN: BUKU YANG DIKEMBALIKAN & KONDISI --}}
        <div>
            @if($selectedLoan)
                <input type="hidden" name="id_peminjaman" value="{{ $selectedLoan->id_peminjaman }}">

                <div class="form-card">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:var(--accent);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>3. Buku Fisik yang Dikembalikan & Kondisi</span>
                    </div>

                    @php
                        $unreturnedItems = $selectedLoan->detailPeminjaman->where('status_item', 'dipinjam');
                    @endphp

                    @forelse($unreturnedItems as $idx => $detail)
                        @php
                            $estDenda = $isLate ? ($lateDays * 500 * $detail->jumlah) : 0;
                        @endphp
                        <div class="book-return-item">
                            <input type="hidden" name="items[{{ $idx }}][id_detail]" value="{{ $detail->id_detail }}">

                            <div style="font-weight: 700; color: var(--text); font-size: 13.5px; margin-bottom: 4px;">
                                {{ $detail->buku->judul ?? 'Judul Buku' }}
                            </div>
                            <div class="muted" style="margin-bottom: 12px;">
                                Kode: <code>{{ $detail->buku->kode_buku ?? '—' }}</code> &middot; Jumlah: <strong>{{ $detail->jumlah }} eksemplar</strong>
                            </div>

                            <div class="form-grid">
                                <div class="field" style="margin-bottom: 0;">
                                    <label style="font-size: 11.5px;">Kondisi Buku Saat Ini <span style="color:var(--danger)">*</span></label>
                                    <select class="select" name="items[{{ $idx }}][kondisi_buku]" required>
                                        <option value="baik" selected>Baik (Stok kembali)</option>
                                        <option value="rusak">Rusak (Perlu perbaikan)</option>
                                        <option value="hilang">Hilang (Stok tidak kembali)</option>
                                    </select>
                                </div>

                                <div class="field" style="margin-bottom: 0;">
                                    <label style="font-size: 11.5px;">Denda Keterlambatan (Rp)</label>
                                    <input class="input denda-input" type="number" name="items[{{ $idx }}][denda]"
                                           value="{{ $estDenda }}" min="0" step="500">
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="padding: 20px;">
                            <strong>Semua buku pada transaksi ini sudah selesai dikembalikan!</strong>
                        </div>
                    @endforelse

                    <div style="margin-top: 16px; padding: 12px; background: #f0fdf4; border: 1px dashed #86efac; border-radius: var(--radius-sm); font-size: 12px; color: #166534; display: flex; align-items: flex-start; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:#166534;flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div><strong>Pembaruan Stok Otomatis:</strong> Buku berstatus Baik atau Rusak akan otomatis ditambahkan kembali ke stok tersedia perpustakaan. Pengembalian ganda dicegah secara ketat di backend.</div>
                    </div>

                    <div class="form-actions" style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
                        <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 11px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Konfirmasi & Simpan Pengembalian
                        </button>
                        <a href="{{ route('pengembalian.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </div>
            @else
                <div class="form-card" style="text-align: center; padding: 48px 24px;">
                    <div style="margin-bottom: 12px; color: var(--text-light); display: flex; justify-content: center;" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="width:38px;height:38px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </div>
                    <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 6px;">Pilih Transaksi Peminjaman</h3>
                    <p style="color: var(--text-muted); font-size: 13px; max-width: 320px; margin: 0 auto;">
                        Silakan pilih transaksi peminjaman aktif di sebelah kiri untuk melihat buku yang dipinjam dan memproses pengembaliannya.
                    </p>
                </div>
            @endif
        </div>
    </div>
</form>

@push('scripts')
<script>
    function onLoanSelectChange(select) {
        const selectedOption = select.options[select.selectedIndex];
        const url = selectedOption.getAttribute('data-url');
        if (url) {
            window.location.href = url;
        }
    }
</script>
@endpush

@endsection
