@extends('layouts.admin')

@section('title', 'Edit Kategori Buku')
@section('page-heading', 'Edit Kategori Buku')
@section('page-description', 'Perbarui nama klasifikasi kategori buku perpustakaan.')

@section('content')
<section class="panel" style="max-width: 600px;">
    <form action="{{ route('kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field" style="margin-bottom: 20px;">
            <label for="nama_kategori">Nama Kategori <span style="color:var(--danger)">*</span></label>
            <input class="input" type="text" id="nama_kategori" name="nama_kategori"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   required maxlength="100">
            <div class="hint">Saat ini kategori ini digunakan oleh {{ $kategori->buku_count ?? $kategori->buku()->count() }} buku.</div>
            @error('nama_kategori')
                <div class="err">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</section>
@endsection
