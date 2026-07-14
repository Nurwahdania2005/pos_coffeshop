@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
  <div class="wrap page-heading">
    <h1>Dashboard Admin</h1>
  </div>

  <div class="wrap stats-grid">
    <div class="stat-item"><span class="stat-number">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</span><span class="stat-label">Omzet Hari Ini</span></div>
    <div class="stat-item"><span class="stat-number">{{ $transaksiHariIni }}</span><span class="stat-label">Transaksi Hari Ini</span></div>
  </div>

  <div class="wrap layout" style="margin-top:24px;">
    <section>
      <h2 class="section-title">Menu Terlaris</h2>
      <table class="admin-table">
        <thead><tr><th>Menu</th><th>Total Terjual</th></tr></thead>
        <tbody>
          @forelse ($menuTerlaris as $m)
            <tr><td>{{ $m->nama_menu }}</td><td>{{ $m->total_qty }}</td></tr>
          @empty
            <tr><td colspan="2">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </section>

    <section>
      <h2 class="section-title">Transaksi Terbaru</h2>
      <table class="admin-table">
        <thead><tr><th>Kode</th><th>Kasir</th><th>Total</th></tr></thead>
        <tbody>
          @forelse ($orderTerbaru as $o)
            <tr><td><a href="{{ route('orders.receipt', $o) }}">{{ $o->kode }}</a></td><td>{{ $o->kasir->fullname }}</td><td>Rp {{ number_format($o->total, 0, ',', '.') }}</td></tr>
          @empty
            <tr><td colspan="3">Belum ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </section>
  </div>

  <div class="wrap" style="margin-top:24px;">
    <a href="{{ route('admin.menu.index') }}" class="hero-cta">Kelola Menu</a>
  </div>
@endsection
