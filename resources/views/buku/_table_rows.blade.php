@forelse ($books as $book)
    <tr data-kategori-id="{{ $book->id_kategori }}">
        <td>{{ $books->firstItem() + $loop->index }}</td>
        <td>
            <div class="book-title">{{ $book->judul }}</div>
            <div class="muted">{{ $book->kode_buku }}@if($book->penerbit) · {{ $book->penerbit }}@endif</div>
        </td>
        <td>{{ $book->kategori?->nama_kategori ?? 'Tanpa kategori' }}</td>
        <td>{{ $book->penulis }}</td>
        <td>{{ $book->tahun_terbit ?? '—' }}</td>
        <td>
            <span class="stock {{ $book->jumlah_tersedia < 1 ? 'empty' : '' }}">
                {{ $book->jumlah_tersedia }} / {{ $book->jumlah_total }} tersedia
            </span>
        </td>
        <td>
            <div class="actions">
                <a class="btn btn-edit" href="{{ route('books.edit', $book) }}">Edit</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku {{ addslashes($book->judul) }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" type="submit">Hapus</button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7">
            <div class="empty-state">
                <strong>Belum ada data buku</strong>
                Coba ubah kata pencarian atau pilih kategori lain.
            </div>
        </td>
    </tr>
@endforelse

