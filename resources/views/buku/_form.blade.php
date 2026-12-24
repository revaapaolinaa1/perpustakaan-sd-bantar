<div class="form-grid">
    <div class="field">
        <label for="kode_buku">Kode Buku <span style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="kode_buku" name="kode_buku"
               value="{{ old('kode_buku', $buku->kode_buku ?? '') }}"
               placeholder="Contoh: BK-001, IPA-4A" required maxlength="20">
        <div class="hint">Kode inventaris unik buku perpustakaan.</div>
        @error('kode_buku') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="id_kategori">Kategori Buku <span style="color:var(--danger)">*</span></label>
        <select class="select" id="id_kategori" name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id_kategori }}"
                    @selected(old('id_kategori', $buku->id_kategori ?? '') == $category->id_kategori)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
        <div class="hint">Pilih klasifikasi buku yang sesuai.</div>
        @error('id_kategori') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field field-full">
        <label for="judul">Judul Buku <span style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="judul" name="judul"
               value="{{ old('judul', $buku->judul ?? '') }}"
               placeholder="Judul lengkap buku" required maxlength="255">
        @error('judul') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="penulis">Penulis / Pengarang <span style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="penulis" name="penulis"
               value="{{ old('penulis', $buku->penulis ?? '') }}"
               placeholder="Nama penulis atau penyusun" required maxlength="255">
        @error('penulis') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="penerbit">Penerbit</label>
        <input class="input" type="text" id="penerbit" name="penerbit"
               value="{{ old('penerbit', $buku->penerbit ?? '') }}"
               placeholder="Nama penerbit buku (opsional)" maxlength="255">
        @error('penerbit') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="tahun_terbit">Tahun Terbit</label>
        <input class="input" type="number" id="tahun_terbit" name="tahun_terbit"
               value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}"
               placeholder="{{ date('Y') }}" min="1900" max="{{ date('Y') + 1 }}">
        @error('tahun_terbit') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="jumlah_total">Jumlah Eksemplar (Total Stok) <span style="color:var(--danger)">*</span></label>
        <input class="input" type="number" id="jumlah_total" name="jumlah_total"
               value="{{ old('jumlah_total', $buku->jumlah_total ?? 1) }}"
               min="1" max="65535" required>
        @if(isset($buku))
            <div class="hint">Saat ini {{ $buku->jumlah_tersedia }} eksemplar tersedia dari {{ $buku->jumlah_total }} total.</div>
        @else
            <div class="hint">Jumlah buku fisik yang masuk ke koleksi.</div>
        @endif
        @error('jumlah_total') <div class="err">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions" style="margin-top:24px; padding-top:16px; border-top:1px solid var(--border);">
    <button class="btn btn-primary" type="submit">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ $submitLabel ?? 'Simpan Data' }}
    </button>
    <a href="{{ route('books.index') }}" class="btn btn-light">Batal</a>
</div>
