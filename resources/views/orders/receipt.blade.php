@extends('layouts.app')
@section('title', 'Struk - '.$order->kode)

@section('content')
  <div class="wrap page-heading">
    <h1>Struk Transaksi</h1>
    <p>Kode: {{ $order->kode }} &middot; {{ $order->created_at->format('d M Y H:i') }}</p>
  </div>

  <div class="wrap" style="max-width:520px;">
    <div class="receipt-card">
      <p><strong>Kasir:</strong> {{ $order->kasir->fullname }}</p>
      <p><strong>Pelanggan:</strong> {{ $order->customer->nama ?? 'Umum' }}</p>
      <p><strong>Metode Bayar:</strong> {{ strtoupper($order->metode_bayar) }}</p>

      <table class="admin-table" style="margin-top:16px;">
        <thead><tr><th>Item</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
          @foreach ($order->items as $item)
            <tr>
              <td>
                {{ $item->nama_menu }}
                @foreach ($item->addons ?? [] as $a)
                  <br><small>+ {{ $a['nama'] }}</small>
                @endforeach
              </td>
              <td>{{ $item->qty }}</td>
              <td>Rp {{ number_format($item->subtotal(), 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="cart-summary" style="margin-top:16px;">
        <div class="summary-row"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
        <div class="summary-row"><span>Pajak</span><span>Rp {{ number_format($order->pajak, 0, ',', '.') }}</span></div>
        <div class="summary-row total-row"><span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
      </div>

      <a href="{{ route('menu.index') }}" class="hero-cta" style="margin-top:16px;display:inline-block;">Pesan Lagi</a>
    </div>
  </div>
@endsection
