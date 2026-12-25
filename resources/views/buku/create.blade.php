@extends('layouts.admin')
@section('title', 'Tambah Buku')
@section('page-heading', 'Tambah Buku')
@section('page-description', 'Masukkan detail koleksi buku baru ke database perpustakaan.')
@section('content')
<section class="panel">
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('buku._form', ['submitLabel' => 'Simpan Buku'])
    </form>
</section>
@endsection
