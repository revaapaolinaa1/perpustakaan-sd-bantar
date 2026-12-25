@extends('layouts.admin')
@section('title', 'Edit Buku')
@section('page-heading', 'Edit Buku')
@section('page-description', 'Perbarui informasi buku yang dipilih.')
@section('content')
<section class="panel">
    <form action="{{ route('books.update', ['book' => $book ?? $buku]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('buku._form', ['submitLabel' => 'Simpan Perubahan'])
    </form>
</section>
@endsection
