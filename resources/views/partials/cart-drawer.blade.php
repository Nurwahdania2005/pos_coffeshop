@php
    $cart = session('pos_cart', []);
    $totals = \App\Http\Controllers\CartController::totals($cart);
@endphp

<div class="cart-overlay" id="cartOverlay"></div>
<aside class="cart-drawer" id="cartDrawer">
  <div class="cart-head">
    <div>
      <h2>Pesanan Anda</h2>
      <p class="cart-customer">{{ session('pos_customer') ? 'Atas nama: '.session('pos_customer') : 'Nama pelanggan belum diisi' }}</p>
    </div>
    <button class="cart-close" id="cartClose" aria-label="Tutup keranjang">✕</button>
  </div>

  <div class="cart-items">
    @if (empty($cart))
      <p class="cart-empty">Belum ada pesanan. Yuk tambahkan menu favoritmu.</p>
    @else
      @foreach ($cart as $lineKey => $line)
        <div class="cart-line">
          <span class="cart-line-qty">{{ $line['qty'] }}x</span>
          <div class="cart-line-info">
            <div class="cart-line-name">
              <span>{{ $line['nama'] }}</span>
              <span class="cart-line-price">Rp {{ number_format($line['harga'] * $line['qty'], 0, ',', '.') }}</span>
            </div>
            @foreach ($line['addons'] as $addon)
              <div class="cart-line-addon">
                <span>+ {{ $addon['nama'] }}</span>
                <span>Rp {{ number_format($addon['harga'] * $line['qty'], 0, ',', '.') }}</span>
              </div>
            @endforeach
            <form method="POST" action="{{ route('cart.remove', $lineKey) }}" style="display:inline">
              @csrf @method('DELETE')
              <button type="submit" class="line-remove-btn">Hapus</button>
            </form>
          </div>
        </div>
      @endforeach
    @endif
  </div>

  <div class="cart-summary">
    <div class="summary-row"><span>Subtotal</span><span>Rp {{ number_format($totals['subtotal'], 0, ',', '.') }}</span></div>
    <div class="summary-row"><span>Pajak (10%)</span><span>Rp {{ number_format($totals['tax'], 0, ',', '.') }}</span></div>
    <div class="summary-row total-row"><span>Total</span><span>Rp {{ number_format($totals['total'], 0, ',', '.') }}</span></div>

    <form method="POST" action="{{ route('cart.clear') }}">
      @csrf @method('DELETE')
      <button type="submit" class="cart-clear-btn">Kosongkan Pesanan</button>
    </form>

    <form method="POST" action="{{ route('checkout') }}">
      @csrf
      <input type="text" name="customer_nama" placeholder="Nama pelanggan (opsional)" class="login-input" style="margin-bottom:8px;">
      <select name="metode_bayar" class="login-input" style="margin-bottom:8px;">
        <option value="tunai">Tunai</option>
        <option value="qris">QRIS</option>
        <option value="kartu">Kartu</option>
      </select>
      <button type="submit" class="checkout-btn" {{ empty($cart) ? 'disabled' : '' }}>Checkout</button>
    </form>
  </div>
</aside>

<script>
  document.getElementById('cartToggle')?.addEventListener('click', () => {
    document.getElementById('cartDrawer').classList.add('open');
    document.getElementById('cartOverlay').classList.add('show');
  });
  document.getElementById('cartClose')?.addEventListener('click', closeCartDrawer);
  document.getElementById('cartOverlay')?.addEventListener('click', closeCartDrawer);
  function closeCartDrawer() {
    document.getElementById('cartDrawer').classList.remove('open');
    document.getElementById('cartOverlay').classList.remove('show');
  }
</script>
