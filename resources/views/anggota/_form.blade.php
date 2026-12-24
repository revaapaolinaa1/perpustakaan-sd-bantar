<div class="form-grid">
    <div class="field">
        <label for="nomor_induk">Nomor Induk (NIS / NIP) <span style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="nomor_induk" name="nomor_induk"
               value="{{ old('nomor_induk', $anggota->nomor_induk ?? '') }}"
               placeholder="Contoh: 2024001 untuk NIS, 1985... untuk NIP"
               required maxlength="20">
        <div class="hint">Nomor unik identitas siswa, guru, atau staff sekolah.</div>
        @error('nomor_induk') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="nama" name="nama"
               value="{{ old('nama', $anggota->nama ?? '') }}"
               placeholder="Nama lengkap anggota"
               required maxlength="255">
        @error('nama') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="tipe_anggota">Tipe Anggota <span style="color:var(--danger)">*</span></label>
        <select class="select" id="tipe_anggota" name="tipe_anggota" required onchange="toggleKelasField()">
            <option value="">-- Pilih Tipe Anggota --</option>
            <option value="siswa" @selected(old('tipe_anggota', $anggota->tipe_anggota ?? 'siswa') === 'siswa')>Siswa</option>
            <option value="guru" @selected(old('tipe_anggota', $anggota->tipe_anggota ?? '') === 'guru')>Guru</option>
            <option value="staff" @selected(old('tipe_anggota', $anggota->tipe_anggota ?? '') === 'staff')>Staff / Karyawan</option>
        </select>
        @error('tipe_anggota') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field" id="wrap_kelas">
        <label for="kelas">Kelas <span id="kelas_req" style="color:var(--danger)">*</span></label>
        <input class="input" type="text" id="kelas" name="kelas"
               value="{{ old('kelas', $anggota->kelas ?? '') }}"
               placeholder="Contoh: 1A, 2B, 4, 6C" maxlength="10">
        <div class="hint">Khusus untuk anggota bertipe Siswa. Kosongkan jika Guru/Staff.</div>
        @error('kelas') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="no_hp">Nomor HP / WhatsApp</label>
        <input class="input" type="text" id="no_hp" name="no_hp"
               value="{{ old('no_hp', $anggota->no_hp ?? '') }}"
               placeholder="Contoh: 081234567890 (opsional)" maxlength="20">
        <div class="hint">Nomor kontak aktif orang tua / wali / guru.</div>
        @error('no_hp') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="status">Status Keanggotaan <span style="color:var(--danger)">*</span></label>
        <select class="select" id="status" name="status" required>
            <option value="aktif" @selected(old('status', $anggota->status ?? 'aktif') === 'aktif')>Aktif (Bisa Pinjam Buku)</option>
            <option value="nonaktif" @selected(old('status', $anggota->status ?? '') === 'nonaktif')>Nonaktif (Lulus / Tidak Aktif)</option>
        </select>
        <div class="hint">Anggota nonaktif tidak diperbolehkan melakukan peminjaman baru.</div>
        @error('status') <div class="err">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions" style="margin-top:24px; padding-top:16px; border-top:1px solid var(--border);">
    <button class="btn btn-primary" type="submit">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ $submitLabel ?? 'Simpan Anggota' }}
    </button>
    <a href="{{ route('anggota.index') }}" class="btn btn-light">Batal</a>
</div>

<script>
    function toggleKelasField() {
        const tipe = document.getElementById('tipe_anggota').value;
        const wrap = document.getElementById('wrap_kelas');
        const req = document.getElementById('kelas_req');
        const input = document.getElementById('kelas');
        if (tipe === 'siswa') {
            wrap.style.opacity = '1';
            input.disabled = false;
            if (req) req.style.display = 'inline';
        } else {
            wrap.style.opacity = '0.5';
            input.disabled = true;
            input.value = '';
            if (req) req.style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleKelasField);
</script>
