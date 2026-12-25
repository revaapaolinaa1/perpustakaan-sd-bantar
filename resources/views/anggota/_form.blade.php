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

@php
    $linkedUser = $anggota->pengguna ?? null;
    $hasLinkedAccount = $linkedUser !== null;
    $createAccountChecked = (bool) old('buat_akun', $errors->has('account_username') || $errors->has('account_email') || $errors->has('account_password'));
    $showAccountInputs = $hasLinkedAccount || $createAccountChecked;
@endphp

<div style="margin-top: 24px; padding: 18px 20px; border: 1px solid #cbd5e1; border-radius: 10px; background: #f8fafc;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom: 10px;">
        <div>
            <div style="font-weight:700; color:#1E3A5F; font-size:14.5px;">Akun Login Portal Perpustakaan (Guru / Siswa)</div>
            <div style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">
                Pendaftaran mandiri dinonaktifkan. Akun Guru dan Siswa dikelola langsung oleh Admin/Petugas.
            </div>
        </div>
        @if($hasLinkedAccount)
            <span class="badge {{ $linkedUser->status === 'aktif' ? 'badge-success' : 'badge-neutral' }}">
                Akun Terhubung: @<span>{{ $linkedUser->username }}</span> ({{ strtoupper($linkedUser->role) }})
            </span>
        @endif
    </div>

    <div id="staff_account_notice" style="display:none; font-size:12.5px; color:#92400e; background:#fef3c7; border:1px solid #fde68a; padding:10px 12px; border-radius:8px;">
        Anggota bertipe <strong>Staff / Karyawan</strong> tidak memiliki akses akun portal Guru/Siswa.
    </div>

    <div id="portal_account_wrapper">
        @if(! $hasLinkedAccount)
            <label style="display:inline-flex; align-items:center; gap:9px; font-size:13.5px; font-weight:600; color:var(--text); cursor:pointer; margin-top:4px;">
                <input type="checkbox" id="buat_akun" name="buat_akun" value="1"
                       @checked($createAccountChecked)
                       onchange="togglePortalAccountFields()"
                       style="width:16px; height:16px; accent-color:#1E3A5F;">
                Buatkan akun login portal perpustakaan untuk anggota ini
            </label>
            @error('buat_akun') <div class="err" style="margin-top:6px;">{{ $message }}</div> @enderror
        @endif

        <div id="portal_account_fields" class="form-grid" style="margin-top: 14px; display: {{ $showAccountInputs ? 'grid' : 'none' }};">
            <div class="field">
                <label for="account_username">Username Login (NIS / NIP)</label>
                <input class="input" type="text" id="account_username" name="account_username"
                       value="{{ old('account_username', $linkedUser->username ?? '') }}"
                       placeholder="Kosongkan untuk otomatis memakai NIS/NIP"
                       maxlength="50" autocomplete="off">
                <div class="hint">Dipakai saat login. Jika dikosongkan saat membuat akun baru, otomatis memakai Nomor Induk.</div>
                @error('account_username') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="account_email">Email Akun (Opsional)</label>
                <input class="input" type="email" id="account_email" name="account_email"
                       value="{{ old('account_email', $linkedUser->email ?? '') }}"
                       placeholder="contoh@sdn1bantar.sch.id"
                       maxlength="255" autocomplete="off">
                <div class="hint">Opsional. Dapat juga digunakan untuk login di halaman masuk.</div>
                @error('account_email') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="field" style="grid-column: 1 / -1;">
                <label for="account_password">
                    @if($hasLinkedAccount)
                        Reset Password Akun (Opsional)
                    @else
                        Password Awal Akun <span id="account_password_req" style="color:var(--danger)">*</span>
                    @endif
                </label>
                <input class="input" type="password" id="account_password" name="account_password"
                       placeholder="{{ $hasLinkedAccount ? 'Kosongkan jika tidak ingin mengubah password saat ini' : 'Minimal 6 karakter untuk login pertama' }}"
                       autocomplete="new-password">
                <div class="hint">
                    @if($hasLinkedAccount)
                        Isi minimal 6 karakter hanya jika Admin/Petugas ingin mereset password pengguna ini.
                    @else
                        Password akan dienkripsi aman (Bcrypt) saat disimpan.
                    @endif
                </div>
                @error('account_password') <div class="err">{{ $message }}</div> @enderror
            </div>
        </div>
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
    const hasLinkedAccount = @json($hasLinkedAccount);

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
        togglePortalAccountFields();
    }

    function togglePortalAccountFields() {
        const tipe = document.getElementById('tipe_anggota').value;
        const wrapper = document.getElementById('portal_account_wrapper');
        const staffNotice = document.getElementById('staff_account_notice');
        const checkbox = document.getElementById('buat_akun');
        const fields = document.getElementById('portal_account_fields');
        const passwordInput = document.getElementById('account_password');
        const isStaff = tipe === 'staff';

        if (isStaff && !hasLinkedAccount) {
            wrapper.style.display = 'none';
            staffNotice.style.display = 'block';
            if (checkbox) checkbox.checked = false;
        } else {
            wrapper.style.display = 'block';
            staffNotice.style.display = 'none';
        }

        const active = hasLinkedAccount || (checkbox && checkbox.checked && !isStaff);
        if (fields) {
            fields.style.display = active ? 'grid' : 'none';
            fields.querySelectorAll('input').forEach(function (el) {
                el.disabled = !active;
            });
        }
        if (passwordInput && !hasLinkedAccount) {
            passwordInput.required = active;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleKelasField();
    });
</script>
