<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#44369b">
    <title>Login | Perpustakaan SD Negeri 1 Bantar</title>
    <style>
        :root {
            --purple: #5142b8;
            --purple-dark: #342774;
            --ink: #24233a;
            --muted: #77778b;
            --line: #e3e3ee;
            --danger: #c43e53;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 30px;
            color: var(--ink); font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: radial-gradient(circle at 10% 10%, rgba(95, 77, 194, .10), transparent 30%), #f3f4fb;
        }
        button, input { font: inherit; }
        .login-shell {
            width: min(1020px, 100%); min-height: 610px; display: grid;
            grid-template-columns: .95fr 1.05fr; overflow: hidden; background: #fff;
            border-radius: 23px; box-shadow: 0 25px 75px rgba(41, 32, 97, .14);
        }
        .welcome-panel {
            position: relative; isolation: isolate; overflow: hidden; display: flex; flex-direction: column;
            padding: 39px 38px 27px; color: #fff;
            background: linear-gradient(145deg, #5b4bc5 0%, #45369b 56%, #302668 100%);
        }
        .welcome-panel::before, .welcome-panel::after {
            content: ""; position: absolute; z-index: -1; border: 1px solid rgba(255,255,255,.12); border-radius: 50%;
        }
        .welcome-panel::before { width: 340px; height: 340px; right: -205px; top: 110px; }
        .welcome-panel::after { width: 250px; height: 250px; right: -160px; top: 155px; }
        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-mark { width: 43px; height: 43px; flex: 0 0 43px; display: grid; place-items: center; border-radius: 13px; background: #fff; color: var(--purple); }
        .brand-mark svg { width: 24px; height: 24px; }
        .brand-name { font-size: 13px; font-weight: 750; letter-spacing: .15px; }
        .brand-subtitle { margin-top: 4px; color: rgba(255,255,255,.69); font-size: 10px; }
        .welcome-copy { margin: auto 0; padding: 45px 0 40px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: #ded9ff; font-size: 9px; font-weight: 750; letter-spacing: 1.7px; }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #aaf0cc; }
        h1 { max-width: 365px; margin: 19px 0 14px; font-size: clamp(28px, 3.1vw, 36px); line-height: 1.2; letter-spacing: -1.2px; }
        .welcome-description { max-width: 350px; margin: 0; color: rgba(255,255,255,.76); font-size: 12px; line-height: 1.85; }
        .features { display: grid; gap: 15px; list-style: none; margin: 28px 0 0; padding: 0; }
        .features li { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,.92); font-size: 11px; }
        .feature-check { width: 21px; height: 21px; display: grid; place-items: center; border-radius: 7px; background: rgba(255,255,255,.14); color: #c9ffe2; font-size: 12px; }
        .panel-footer { display: flex; justify-content: space-between; gap: 12px; color: rgba(255,255,255,.56); font-size: 10px; }
        .form-panel { display: grid; place-items: center; padding: 48px 58px; }
        .form-content { width: 100%; max-width: 365px; }
        .mobile-brand { display: none; }
        .form-kicker { color: var(--purple); font-size: 9px; font-weight: 800; letter-spacing: 1.65px; }
        h2 { margin: 11px 0 9px; font-size: 28px; letter-spacing: -.9px; line-height: 1.25; }
        .form-intro { margin: 0 0 29px; color: var(--muted); font-size: 12px; line-height: 1.7; }
        .error-box { margin: 0 0 19px; padding: 11px 13px; border: 1px solid #f4cbd2; border-radius: 9px; background: #fff5f6; color: var(--danger); font-size: 12px; }
        .error-box p { margin: 3px 0; }
        .field { margin-bottom: 19px; }
        .field label { display: block; margin-bottom: 8px; font-size: 12px; font-weight: 700; }
        .input-wrap { height: 48px; display: flex; align-items: center; gap: 10px; padding: 0 12px; border: 1px solid #dedee9; border-radius: 9px; background: #fff; transition: border-color .2s, box-shadow .2s; }
        .input-wrap:focus-within { border-color: var(--purple); box-shadow: 0 0 0 3px rgba(81,66,184,.10); }
        .input-icon { width: 17px; height: 17px; flex: 0 0 17px; color: #9998ae; }
        .input-wrap input { width: 100%; min-width: 0; height: 100%; padding: 0; border: 0; outline: 0; color: var(--ink); background: transparent; font-size: 12px; }
        .input-wrap input::placeholder { color: #a4a4b5; }
        .toggle-password { border: 0; padding: 5px 0 5px 4px; background: transparent; color: var(--purple); font-size: 10px; font-weight: 750; cursor: pointer; white-space: nowrap; }
        .form-options { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 2px 0 24px; font-size: 11px; }
        .remember { display: flex; align-items: center; gap: 7px; color: #69697d; }
        .remember input { width: 14px; height: 14px; margin: 0; accent-color: var(--purple); }
        .help-text { color: var(--purple); font-weight: 700; }
        .submit-button { width: 100%; min-height: 48px; display: flex; justify-content: center; align-items: center; gap: 10px; border: 0; border-radius: 9px; background: linear-gradient(100deg, #5948c4, #4535a2); color: #fff; font-size: 12px; font-weight: 750; cursor: pointer; box-shadow: 0 8px 18px rgba(77,61,174,.19); transition: transform .2s, box-shadow .2s; }
        .submit-button:hover { transform: translateY(-1px); box-shadow: 0 11px 23px rgba(77,61,174,.25); }
        .submit-button:focus-visible, .toggle-password:focus-visible { outline: 3px solid rgba(81,66,184,.28); outline-offset: 3px; }
        .submit-arrow { font-size: 17px; line-height: 1; }
        .security-note { display: flex; justify-content: center; align-items: center; gap: 7px; margin-top: 28px; color: #9292a5; font-size: 10px; line-height: 1.5; text-align: center; }
        .security-note svg { width: 15px; height: 15px; flex: 0 0 15px; color: var(--purple); }
        @media (max-width: 760px) {
            body { padding: 17px; }
            .login-shell { max-width: 470px; min-height: 0; grid-template-columns: 1fr; border-radius: 19px; }
            .welcome-panel { display: none; }
            .form-panel { padding: 32px 26px 27px; }
            .mobile-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 32px; font-size: 12px; font-weight: 750; }
            .mobile-brand .brand-mark { width: 36px; height: 36px; flex-basis: 36px; border-radius: 11px; color: #fff; background: var(--purple); }
            h2 { font-size: 25px; }
        }
        @media (max-width: 360px) { body { padding: 9px; } .form-panel { padding: 26px 18px 22px; } .form-options { font-size: 10px; } }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="welcome-panel" aria-label="Informasi perpustakaan">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8M8 11h8"/></svg>
                </div>
                <div>
                    <div class="brand-name">PERPUSTAKAAN</div>
                    <div class="brand-subtitle">SD Negeri 1 Bantar</div>
                </div>
            </div>

            <div class="welcome-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> SISTEM INFORMASI SEKOLAH</span>
                <h1>Pusat Informasi &amp; Pengelolaan Perpustakaan</h1>
                <p class="welcome-description">Kelola koleksi buku dan aktivitas perpustakaan sekolah dengan lebih mudah, rapi, dan terintegrasi.</p>
                <ul class="features">
                    <li><span class="feature-check">✓</span> Pengelolaan data buku dan kategori</li>
                    <li><span class="feature-check">✓</span> Pencatatan peminjaman dan pengembalian</li>
                    <li><span class="feature-check">✓</span> Panel khusus admin dan petugas</li>
                </ul>
            </div>

            <div class="panel-footer">
                <span>© {{ date('Y') }} Perpustakaan SD Negeri 1 Bantar</span>
                <span>Portal Perpustakaan</span>
            </div>
        </section>

        <section class="form-panel" aria-labelledby="login-title">
            <div class="form-content">
                <div class="mobile-brand">
                    <div class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8M8 11h8"/></svg>
                    </div>
                    <span>Perpustakaan SD Negeri 1 Bantar</span>
                </div>

                <div class="form-kicker">SELAMAT DATANG KEMBALI</div>
                <h2 id="login-title">Masuk ke Akun</h2>
                <p class="form-intro">Silakan masukkan username dan password untuk mengakses panel perpustakaan.</p>

                @if ($errors->any())
                    <div class="error-box" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.authenticate') }}">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" required autofocus>
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false">Lihat</button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember"><input type="checkbox" name="remember" value="1"> <span>Ingat saya</span></label>
                        <span class="help-text">Akses khusus petugas</span>
                    </div>

                    <button type="submit" class="submit-button"><span>Masuk ke Dashboard</span><span class="submit-arrow" aria-hidden="true">→</span></button>
                </form>

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Akses terbatas untuk admin dan petugas perpustakaan.</span>
                </div>
            </div>
        </section>
    </main>

    <script>
        const passwordField = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const showPassword = passwordField.type === 'password';
            passwordField.type = showPassword ? 'text' : 'password';
            togglePassword.textContent = showPassword ? 'Sembunyikan' : 'Lihat';
            togglePassword.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            togglePassword.setAttribute('aria-pressed', String(showPassword));
        });
    </script>
</body>
</html>
