@extends('layouts.admin')

@section('title', 'Tambah Anggota Perpustakaan')
@section('page-heading', 'Tambah Anggota Perpustakaan')
@section('page-description', 'Daftarkan siswa, guru, atau staff baru ke sistem perpustakaan SD Negeri 1 Bantar.')

@section('content')
<section class="panel">
    <div style="margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid var(--border);">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--text);">Formulir Pendaftaran Anggota Baru</h3>
        <p class="muted">Pastikan nomor induk (NIS untuk Siswa, NIP untuk Guru/Staff) tidak tertukar dan berstatus aktif.</p>
    </div>

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        @include('anggota._form', ['submitLabel' => 'Daftarkan Anggota'])
    </form>
</section>
@endsection
