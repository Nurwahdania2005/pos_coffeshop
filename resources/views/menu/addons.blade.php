@extends('layouts.app')
@section('title', 'Add-ons - Borcelle Coffee Shop')

@section('content')
  <div class="wrap page-heading">
    <h1>Add-ons</h1>
    <p>Daftar tambahan yang bisa kamu pilih untuk melengkapi minuman/makananmu.</p>
  </div>

  <div class="wrap">
    <div class="addon-grid">
      @foreach ($addonEntries as $addon)
        <div class="addon-card">
          <h3>{{ $addon['nama'] }}</h3>
          <div class="addon-price">+Rp {{ number_format($addon['harga'], 0, ',', '.') }}</div>
          <p class="addon-applies">Tersedia untuk:</p>
          <ul class="addon-menu-list">
            @foreach ($addon['menus'] as $m)
              <li>{{ $m }}</li>
            @endforeach
          </ul>
        </div>
      @endforeach
    </div>
  </div>
@endsection
