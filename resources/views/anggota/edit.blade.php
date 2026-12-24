@extends('layouts.admin')

@section('title', 'Edit Data Anggota')
@section('page-heading', 'Edit Data Anggota')
@section('page-description', 'Perbarui informasi identitas atau status keanggotaan perpustakaan.')

@section('content')
<section class="panel">
    <div style="margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border);">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--text);">Edit Data: {{ $anggota->nama }} ({{ $anggota->nomor_induk }})</h3>
        <p class="muted">Ubah informasi biodata, penempatan kelas, kontak, atau status aktif anggota.</p>
    </div>

    <form action="{{ route('anggota.update', $anggota) }}" method="POST">
        @csrf
        @method('PUT')
        @include('anggota._form', ['submitLabel' => 'Simpan Perubahan Data'])
    </form>
</section>
@endsection
