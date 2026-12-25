@extends('layouts.admin')

@section('title', 'Pengaturan Akun & Akses')
@section('page-heading', 'Pengaturan Akun & Hak Akses')
@section('page-description', 'Kelola informasi profil pribadi, kata sandi, dan perizinan hak akses pengguna sistem.')

@push('styles')
<style>
    .account-layout {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }
    .user-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        text-align: center;
    }
    .user-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a3a5c 0%, #3b7dd8 100%);
        color: #fff;
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        box-shadow: 0 4px 10px rgba(59, 125, 216, 0.25);
    }
    .user-name { font-size: 17px; font-weight: 700; color: var(--text); }
    .user-username { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 100;
        padding: 16px;
    }
    .modal-backdrop.active { display: flex; }
    .modal-box {
        background: var(--surface);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 500px;
        overflow: hidden;
        animation: modalIn .2s ease-out;
    }
    .modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
    }
    .modal-close {
        background: none; border: none; font-size: 20px; color: var(--text-muted); cursor: pointer; padding: 4px 8px;
    }
    .modal-body { padding: 22px; }
    .modal-foot {
        padding: 16px 22px; background: var(--bg); border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px;
    }

    @media (max-width: 900px) {
        .account-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- GRID PROFIL PRIBADI --}}
<div class="account-layout">
    {{-- KARTU PROFIL KIRI --}}
    <div class="user-card">
        <div class="user-avatar">
            {{ strtoupper(substr($user->name ?? $user->username, 0, 1)) }}
        </div>
        <div class="user-name">{{ $user->name ?? $user->username }}</div>
        <div class="user-username">&#64;{{ $user->username }}</div>

        <div style="margin: 12px 0 16px;">
            @if($user->role === 'admin')
                <span class="badge badge-success" style="font-size:12px; padding:4px 12px;">Administrator Sistem</span>
            @else
                <span class="badge badge-info" style="font-size:12px; padding:4px 12px;">Petugas Perpustakaan</span>
            @endif
        </div>

        <div style="text-align:left; border-top:1px solid var(--border); padding-top:16px; font-size:12.5px; display:flex; flex-direction:column; gap:8px;">
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--text-muted)">Email:</span>
                <span style="font-weight:600">{{ $user->email ?? '—' }}</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--text-muted)">Status Akun:</span>
                <span class="badge badge-success" style="font-size:11px;">Aktif</span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--text-muted)">Terdaftar Sejak:</span>
                <span>{{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '—' }}</span>
            </div>
        </div>
    </div>

    {{-- FORMULIR UPDATE PROFIL & GANTI PASSWORD --}}
    <div>
        {{-- UPDATE PROFIL --}}
        <section class="panel" style="margin-bottom: 20px;">
            <div style="margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--border);">
                <strong style="font-size: 14px; color: var(--text);">Informasi Profil Saya</strong>
                <div class="muted">Perbarui nama tampilan dan alamat email akun Anda.</div>
            </div>

            <form action="{{ route('akun.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label for="prof_name">Nama Lengkap</label>
                        <input class="input" type="text" id="prof_name" name="name"
                               value="{{ old('name', $user->name) }}" placeholder="Nama lengkap Anda">
                        @error('name') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="prof_email">Alamat Email</label>
                        <input class="input" type="email" id="prof_email" name="email"
                               value="{{ old('email', $user->email) }}" placeholder="nama@perpustakaan-bantar.sch.id">
                        @error('email') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan Profil</button>
                </div>
            </form>
        </section>

        {{-- GANTI KATA SANDI --}}
        <section class="panel">
            <div style="margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--border);">
                <strong style="font-size: 14px; color: var(--text);">Keamanan & Ganti Kata Sandi</strong>
                <div class="muted">Gunakan kata sandi yang aman dengan kombinasi huruf dan angka.</div>
            </div>

            <form action="{{ route('akun.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="curr_pass">Kata Sandi Saat Ini <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="password" id="curr_pass" name="current_password" required placeholder="Masukkan kata sandi lama">
                        @error('current_password') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="new_pass">Kata Sandi Baru <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="password" id="new_pass" name="password" required placeholder="Minimal 6 karakter">
                        @error('password') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="new_pass_confirm">Konfirmasi Kata Sandi Baru <span style="color:var(--danger)">*</span></label>
                        <input class="input" type="password" id="new_pass_confirm" name="password_confirmation" required placeholder="Ulangi kata sandi baru">
                    </div>
                </div>

                <div style="margin-top: 14px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary btn-sm">Perbarui Kata Sandi</button>
                </div>
            </form>
        </section>
    </div>
</div>

{{-- BAGIAN KHUSUS ADMINISTRATOR: MANAJEMEN PENGGUNA SISTEM --}}
@if($user->role === 'admin' && isset($usersList))
    <section class="panel">
        <div class="toolbar">
            <div>
                <strong style="font-size: 15px;">Manajemen Akun Pengguna Sistem (Admin & Petugas)</strong>
                <div class="muted">Hanya dapat diakses oleh Administrator untuk mengelola akun operator perpustakaan.</div>
            </div>
            <button type="button" class="btn btn-primary" onclick="openAddUserModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Tambah Pengguna Baru
            </button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Pengguna / Username</th>
                        <th>Peran (Role)</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th style="width: 140px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usersList as $i => $u)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong style="color:var(--text);">{{ $u->name ?? $u->username }}</strong>
                                <div class="muted">&#64;{{ $u->username }}</div>
                            </td>
                            <td>
                                @if($u->role === 'admin')
                                    <span class="badge badge-success">Admin</span>
                                @elseif($u->role === 'petugas')
                                    <span class="badge badge-info">Petugas</span>
                                @elseif($u->role === 'guru')
                                    <span class="badge badge-warning">Guru</span>
                                @else
                                    <span class="badge badge-neutral">Siswa</span>
                                @endif
                            </td>
                            <td>{{ $u->email ?? '—' }}</td>
                            <td>
                                @if($u->status === 'aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="muted">{{ $u->created_at ? $u->created_at->format('d/m/Y') : '—' }}</td>
                            <td style="text-align: center;">
                                <div class="actions" style="justify-content: center;">
                                    <button type="button" class="btn btn-edit btn-sm"
                                            onclick="openEditUserModal({{ $u->id }}, '{{ addslashes($u->username) }}', '{{ addslashes($u->name ?? '') }}', '{{ addslashes($u->email ?? '') }}', '{{ $u->role }}', '{{ $u->status }}')">
                                        Edit
                                    </button>

                                    @if($u->id === auth()->id())
                                        <button type="button" class="btn btn-delete btn-sm" style="opacity:0.4; cursor:not-allowed;" title="Tidak dapat menghapus akun Anda sendiri" disabled>
                                            Hapus
                                        </button>
                                    @else
                                        <form action="{{ route('akun.user.destroy', $u) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($u->username) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL TAMBAH USER --}}
    <div id="modalAddUser" class="modal-backdrop">
        <div class="modal-box">
            <form action="{{ route('akun.user.store') }}" method="POST">
                @csrf
                <div class="modal-head">
                    <h3 style="font-size:15px; font-weight:700;">Tambah Akun Pengguna Baru</h3>
                    <button type="button" class="modal-close" onclick="closeAddUserModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field">
                            <label for="add_username">Username <span style="color:var(--danger)">*</span></label>
                            <input class="input" type="text" id="add_username" name="username" required maxlength="50" placeholder="Contoh: petugas2">
                        </div>

                        <div class="field">
                            <label for="add_role">Peran (Role) <span style="color:var(--danger)">*</span></label>
                            <select class="select" id="add_role" name="role" required>
                                <option value="petugas" selected>Petugas Perpustakaan</option>
                                <option value="admin">Administrator</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>

                        <div class="field field-full">
                            <label for="add_name">Nama Lengkap</label>
                            <input class="input" type="text" id="add_name" name="name" placeholder="Nama operator">
                        </div>

                        <div class="field field-full">
                            <label for="add_email">Alamat Email</label>
                            <input class="input" type="email" id="add_email" name="email" placeholder="email@sdn1bantar.sch.id">
                        </div>

                        <div class="field">
                            <label for="add_pass">Kata Sandi <span style="color:var(--danger)">*</span></label>
                            <input class="input" type="password" id="add_pass" name="password" required minlength="6" placeholder="Minimal 6 karakter">
                        </div>

                        <div class="field">
                            <label for="add_status">Status Akun <span style="color:var(--danger)">*</span></label>
                            <select class="select" id="add_status" name="status" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-light" onclick="closeAddUserModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT USER --}}
    <div id="modalEditUser" class="modal-backdrop">
        <div class="modal-box">
            <form id="formEditUser" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-head">
                    <h3 style="font-size:15px; font-weight:700;">Edit Akun Pengguna</h3>
                    <button type="button" class="modal-close" onclick="closeEditUserModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field field-full">
                            <label>Username</label>
                            <input class="input" type="text" id="edit_username" disabled style="background:#f1f5f9; cursor:not-allowed;">
                        </div>

                        <div class="field field-full">
                            <label for="edit_name">Nama Lengkap</label>
                            <input class="input" type="text" id="edit_name" name="name">
                        </div>

                        <div class="field field-full">
                            <label for="edit_email">Alamat Email</label>
                            <input class="input" type="email" id="edit_email" name="email">
                        </div>

                        <div class="field">
                            <label for="edit_role">Peran (Role)</label>
                            <select class="select" id="edit_role" name="role" required>
                                <option value="petugas">Petugas</option>
                                <option value="admin">Administrator</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="edit_status">Status</label>
                            <select class="select" id="edit_status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <div class="field field-full">
                            <label for="edit_pass">Reset Kata Sandi (Opsional)</label>
                            <input class="input" type="password" id="edit_pass" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-light" onclick="closeEditUserModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openAddUserModal() {
            document.getElementById('modalAddUser').classList.add('active');
        }
        function closeAddUserModal() {
            document.getElementById('modalAddUser').classList.remove('active');
        }

        function openEditUserModal(id, username, name, email, role, status) {
            const form = document.getElementById('formEditUser');
            form.action = "{{ url('pengaturan-akun/users') }}/" + id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_pass').value = '';
            document.getElementById('modalEditUser').classList.add('active');
        }
        function closeEditUserModal() {
            document.getElementById('modalEditUser').classList.remove('active');
        }
    </script>
    @endpush
@endif

@endsection
