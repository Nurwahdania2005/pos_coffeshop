@extends('layouts.app')
@section('title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')

@section('content')
  <div class="wrap page-heading">
    <h1>{{ $menu->exists ? 'Edit Menu' : 'Tambah Menu' }}</h1>
  </div>

  <div class="wrap" style="max-width:520px;">
    <form method="POST" action="{{ $menu->exists ? route('admin.menu.update', $menu) : route('admin.menu.store') }}" class="login-form">
      @csrf
      @if ($menu->exists) @method('PUT') @endif

      <label class="login-label">Nama Menu</label>
      <input type="text" name="nama" class="login-input" value="{{ old('nama', $menu->nama) }}" required>

      <label class="login-label">Deskripsi</label>
      <input type="text" name="deskripsi" class="login-input" value="{{ old('deskripsi', $menu->deskripsi) }}">

      <label class="login-label">Harga (Rp)</label>
      <input type="number" name="harga" class="login-input" value="{{ old('harga', $menu->harga) }}" min="0" required>

      <label class="login-label">Kategori</label>
      <input type="text" name="kategori" class="login-input" value="{{ old('kategori', $menu->kategori) }}" placeholder="Kopi / Non Kopi / Makanan / Snack" required>

      <label class="login-label">URL Gambar</label>
      <input type="text" name="gambar" class="login-input" value="{{ old('gambar', $menu->gambar) }}">

      <label class="login-label">Stok</label>
      <input type="number" name="stok" class="login-input" value="{{ old('stok', $menu->stok ?? 0) }}" min="0" required>

      <label class="addon-check">
        <input type="checkbox" name="aktif" value="1" {{ old('aktif', $menu->aktif ?? true) ? 'checked' : '' }}>
        Aktif (tampil di menu)
      </label>

      <label class="login-label">Add-ons</label>
      @foreach ($addons as $addon)
        <label class="addon-check">
          <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" {{ $menu->exists && $menu->addons->contains($addon->id) ? 'checked' : '' }}>
          {{ $addon->nama }} (+Rp {{ number_format($addon->harga, 0, ',', '.') }})
        </label>
      @endforeach

      @if ($errors->any())
        <p class="login-error">{{ $errors->first() }}</p>
      @endif

      <button type="submit" class="login-btn">Simpan</button>
    </form>
  </div>
@endsection
