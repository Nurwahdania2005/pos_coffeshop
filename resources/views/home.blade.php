@extends('layouts.app')
@section('title', 'Borcelle Coffee Shop')

@section('content')
  <section class="hero-modern" id="beranda">
    <img class="hero-modern-bg" src="https://images.pexels.com/photos/35134952/pexels-photo-35134952.jpeg?auto=compress&cs=tinysrgb&w=1400" alt="Interior Borcelle Coffee Shop">
    <div class="hero-modern-overlay"></div>
    <div class="wrap hero-modern-inner">
      <p class="eyebrow eyebrow-light">Sejak 2002</p>
      <h1>Selamat Datang di<br>Borcelle Coffee Shop</h1>
      <p>Nikmati kopi terbaik dengan variasi menu kompleks dan kustomisasi sesuai keinginan Anda.</p>
      <div class="hero-modern-actions">
        <a href="{{ route('menu.index') }}" class="hero-cta">Lihat Menu Lengkap</a>
        <a href="{{ route('tentang') }}" class="hero-cta hero-cta-outline">Tentang Kami</a>
      </div>
    </div>
  </section>

  <section class="stats-band">
    <div class="wrap stats-grid">
      <div class="stat-item"><span class="stat-number">20+</span><span class="stat-label">Tahun Berdiri</span></div>
      <div class="stat-item"><span class="stat-number">30+</span><span class="stat-label">Menu Pilihan</span></div>
      <div class="stat-item"><span class="stat-number">1000+</span><span class="stat-label">Pelanggan Puas</span></div>
      <div class="stat-item"><span class="stat-number">4.9</span><span class="stat-label">Rating Rata-rata</span></div>
    </div>
  </section>
@endsection
