@extends('layouts.app')
@section('title', 'Pelanggan - Borcelle Coffee Shop')

@section('content')
  <div class="wrap page-heading">
    <h1>Pelanggan</h1>
    <p>Tambahkan pelanggan baru atau lihat daftar pelanggan yang sudah pernah bertransaksi.</p>
  </div>

  <div class="wrap layout">
    <section>
      <form method="POST" action="{{ route('pelanggan.store') }}" class="login-form">
        @csrf
        <label class="login-label" for="customerNameInput">Nama Pelanggan</label>
        <input type="text" id="customerNameInput" name="nama" class="login-input" placeholder="Nama pelanggan" required>

        <label class="login-label" for="customerPhone">No. Telepon (opsional)</label>
        <input type="text" id="customerPhone" name="telepon" class="login-input" placeholder="08xxxxxxxxxx">

        <button type="submit" class="login-btn">Simpan Pelanggan</button>
      </form>

      <table class="admin-table" style="margin-top:24px;">
        <thead>
          <tr><th>Nama</th><th>Telepon</th><th>Jumlah Transaksi</th></tr>
        </thead>
        <tbody>
          @forelse ($customers as $c)
            <tr>
              <td>{{ $c->nama }}</td>
              <td>{{ $c->telepon ?? '-' }}</td>
              <td>{{ $c->orders_count }}</td>
            </tr>
          @empty
            <tr><td colspan="3">Belum ada data pelanggan.</td></tr>
          @endforelse
        </tbody>
      </table>

      {{ $customers->links() }}
    </section>
  </div>
@endsection
