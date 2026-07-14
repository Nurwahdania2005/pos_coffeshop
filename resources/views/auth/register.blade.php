<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Daftar Akun - Borcelle Coffee Shop</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
  <main class="login-page">
    <div class="login-card">
      <a href="{{ route('home') }}" class="brand login-brand">
        <img src="{{ asset('images/logo.svg') }}" alt="Logo Borcelle Coffee Shop" class="brand-logo">
        <span class="brand-name">Borcelle Coffee Shop</span>
      </a>

      <p class="eyebrow" style="text-align:center;">Pengguna Baru</p>
      <h1 class="login-title">Buat Akun Baru</h1>
      <p class="login-sub">Daftar untuk mulai menggunakan sistem kasir Borcelle Coffee Shop. Akun baru otomatis berperan sebagai kasir.</p>

      <form method="POST" action="{{ route('register') }}" class="login-form">
        @csrf
        <label class="login-label" for="fullname">Nama Lengkap</label>
        <input type="text" id="fullname" name="fullname" class="login-input" value="{{ old('fullname') }}" required>

        <label class="login-label" for="username">Username</label>
        <input type="text" id="username" name="username" class="login-input" value="{{ old('username') }}" required>

        <label class="login-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="login-input" required>

        <label class="login-label" for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="login-input" required>

        @if ($errors->any())
          <p class="login-error">{{ $errors->first() }}</p>
        @endif

        <button type="submit" class="login-btn">Daftar</button>
      </form>

      <p class="login-hint">Sudah punya akun? <a href="{{ route('login') }}" class="login-link">Masuk di sini</a></p>
    </div>
  </main>
</body>
</html>
