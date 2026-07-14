@extends('layouts.app')
@section('title', 'Kelola Menu - Admin')

@section('content')
  <div class="wrap page-heading">
    <h1>Kelola Menu</h1>
    <a href="{{ route('admin.menu.create') }}" class="hero-cta">+ Tambah Menu</a>
  </div>

  <div class="wrap">
    <table class="admin-table">
      <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aktif</th><th></th></tr></thead>
      <tbody>
        @foreach ($menus as $m)
          <tr>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->kategori }}</td>
            <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
            <td>{{ $m->stok }}</td>
            <td>{{ $m->aktif ? 'Ya' : 'Tidak' }}</td>
            <td>
              <a href="{{ route('admin.menu.edit', $m) }}" class="link-arrow">Edit</a>
              <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" style="display:inline" onsubmit="return confirm('Hapus menu ini?');">
                @csrf @method('DELETE')
                <button type="submit" class="line-remove-btn">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
