<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Perpustakaan SD Negeri 1 Bantar</title>
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#f4f7fb;color:#243047}.layout{display:flex;min-height:100vh}.sidebar{width:250px;flex-shrink:0;background:#173b70;color:#fff;padding:28px 18px}.brand{display:flex;align-items:center;gap:12px;margin-bottom:38px}.brand-icon{width:45px;height:45px;border-radius:12px;background:#fff;color:#173b70;display:grid;place-items:center;font-size:24px}.brand h2{font-size:16px;margin:0;line-height:1.5}.brand p{color:#d4e3fa;font-size:11px;margin:3px 0 0}.menu-title{color:#b9cce8;font-size:11px;text-transform:uppercase;letter-spacing:1px;margin:24px 12px 12px}.menu a{display:block;color:#e5edfa;text-decoration:none;padding:13px 14px;margin-bottom:7px;border-radius:9px;font-size:14px}.menu a:hover,.menu a.active{background:#2e5790;color:#fff}.sidebar-bottom{margin-top:35px;border-top:1px solid #45638c;padding-top:20px}.logout-button{width:100%;border:0;background:#244b80;color:#fff;padding:13px;border-radius:9px;font-size:14px;cursor:pointer}.main{flex:1;min-width:0;padding:30px}.topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:28px}.topbar h1{font-size:26px;margin:0 0 8px}.topbar p{margin:0;color:#778399;font-size:14px}.profile{background:#fff;border:1px solid #e6ebf2;padding:12px 16px;border-radius:12px;display:flex;align-items:center;gap:12px}.avatar{width:40px;height:40px;display:grid;place-items:center;border-radius:50%;background:#dce9ff;color:#173b70;font-weight:bold}.profile strong{font-size:13px}.profile small{display:block;margin-top:4px;color:#778399}.card{background:#fff;border:1px solid #e8edf4;border-radius:14px;padding:26px;max-width:900px}.card h2{font-size:20px;margin:0 0 10px}.card p{color:#778399;line-height:1.7;font-size:14px}.notice{margin-top:20px;padding:15px 17px;background:#f5f8fd;border:1px solid #e7edf6;border-radius:10px;color:#385780;font-size:13px;line-height:1.6}.back{display:inline-block;margin-top:20px;background:#2864bd;color:white;text-decoration:none;padding:12px 17px;border-radius:9px;font-size:13px;font-weight:bold}.back:hover{background:#1d4d88}@media(max-width:750px){.layout{flex-direction:column}.sidebar{width:100%;padding:20px}.brand{margin-bottom:20px}.main{padding:20px 15px}.topbar{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon" aria-hidden="true" style="display:flex;align-items:center;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:24px;height:24px;color:#173b70;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div><h2>Perpustakaan</h2><p>SD Negeri 1 Bantar</p></div>
        </div>
        <p class="menu-title">Menu Utama</p>
        <nav class="menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('buku.index') }}">Data Buku</a>
            <a href="{{ route('kategori.index') }}">Kategori Buku</a>
            <a href="{{ route('anggota.index') }}">Data Anggota</a>
            <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
            <a href="{{ route('pengembalian.index') }}">Pengembalian</a>
            <a href="{{ route('laporan.index') }}">Laporan</a>
        </nav>
        <p class="menu-title">Pengaturan</p>
        <nav class="menu"><a href="{{ route('akun.pengaturan') }}">Pengaturan Akun</a></nav>
        <div class="sidebar-bottom"><form action="{{ route('logout') }}" method="POST">@csrf<button class="logout-button" type="submit">Keluar dari Sistem</button></form></div>
    </aside>
    <main class="main">
        <header class="topbar"><div><h1>{{ $title }}</h1><p>{{ $description }}</p></div><div class="profile"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div></div></header>
        <section class="card"><h2>{{ $title }}</h2><p>{{ $description }}</p><div class="notice"><strong>Halaman berhasil dibuka.</strong><br>Menu dan navigasi sudah terhubung. Bagian pengelolaan data pada halaman ini belum dibuat; berikutnya kita bisa menambahkan tabel, formulir tambah/edit, dan fungsi simpan/hapus sesuai modul.</div><a class="back" href="{{ route('dashboard') }}">← Kembali ke Dashboard</a></section>
    </main>
</div>
</body>
</html>
