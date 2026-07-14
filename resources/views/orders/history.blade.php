@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')
  <div class="wrap page-heading">
    <h1>Riwayat Transaksi</h1>
  </div>

  <div class="wrap">
    <table class="admin-table">
      <thead><tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @forelse ($orders as $o)
          <tr>
            <td>{{ $o->kode }}</td>
            <td>{{ $o->created_at->format('d M Y H:i') }}</td>
            <td>{{ $o->kasir->fullname }}</td>
            <td>{{ $o->customer->nama ?? 'Umum' }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{{ ucfirst($o->status) }}</td>
            <td><a href="{{ route('orders.receipt', $o) }}" class="link-arrow">Lihat struk</a></td>
          </tr>
        @empty
          <tr><td colspan="7">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>

    {{ $orders->links() }}
  </div>
@endsection
