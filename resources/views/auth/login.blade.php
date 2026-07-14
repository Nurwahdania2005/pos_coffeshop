<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Masuk - Borcelle Coffee Shop</title>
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

      <p class="eyebrow" style="text-align:center;">Selamat Datang</p>
      <h1 class="login-title">Masuk ke Akun Anda</h1>
      <p class="login-sub">Masuk menggunakan akun yang sudah kamu daftarkan.</p>

      @if (session('status'))
        <p class="login-success">{{ session('status') }}</p>
      @endif

      <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <label class="login-label" for="username">Username</label>
        <input type="text" id="username" name="username" class="login-input" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>

        <label class="login-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="login-input" placeholder="Masukkan password" required>

        @error('username')
          <p class="login-error">{{ $message }}</p>
        @enderror

        <button type="submit" class="login-btn">Masuk</button>
      </form>

      <p class="login-hint">Belum punya akun? <a href="{{ route('register') }}" class="login-link">Daftar di sini</a></p>
      <p class="login-hint" style="font-size:12px;opacity:.7;">Demo: admin/admin123 (role admin) &middot; kasir/kasir123 (role kasir)</p>
    </div>
  </main>
</body>
</html>
