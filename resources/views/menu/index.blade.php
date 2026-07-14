@extends('layouts.app')

@section('title', 'Menu - Borcelle Coffee Shop')

@section('content')

<div class="wrap page-heading">
    <h1>Kasir & Pemesanan</h1>
    <p>Pilih menu, tambahkan ke keranjang, lalu proses pembayaran.</p>
</div>

@php
    $cart = session(\App\Http\Controllers\CartController::SESSION_KEY, []);
    $totals = \App\Http\Controllers\CartController::totals($cart);
@endphp

<div class="wrap pos-layout">

    {{-- =========================
         BAGIAN KIRI
         KATEGORI
    ========================== --}}

    <aside class="sidebar">

        <p class="sidebar-title">
            Kategori
        </p>

        <div class="cat-list">

            <a
                href="{{ route('menu.index') }}"
                class="cat-btn {{ $kategori === 'Semua' ? 'active' : '' }}"
            >
                Semua
            </a>

            @foreach ($kategoriList as $kat)

                <a
                    href="{{ route('menu.index', ['kategori' => $kat]) }}"
                    class="cat-btn {{ $kategori === $kat ? 'active' : '' }}"
                >
                    {{ $kat }}
                </a>

            @endforeach

        </div>

    </aside>


    {{-- =========================
         BAGIAN TENGAH
         DAFTAR MENU
    ========================== --}}

    <section class="menu-section">

        @if (session('status'))

            <div class="pos-alert-success">
                {{ session('status') }}
            </div>

        @endif


        @if ($errors->any())

            <div class="pos-alert-error">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        <div class="menu-grid">

            @forelse ($menus as $item)

                <article class="menu-card">

                    <img
                        class="menu-card-img"
                        src="{{ $item->gambar }}"
                        alt="{{ $item->nama }}"
                    >

                    <div class="menu-card-body">

                        <h3>
                            {{ $item->nama }}
                        </h3>

                        <p class="desc">
                            {{ $item->deskripsi }}
                        </p>

                        <div class="price">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>


                        <form
                            method="POST"
                            action="{{ route('cart.add') }}"
                            class="menu-add-form"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="menu_id"
                                value="{{ $item->id }}"
                            >


                            @if ($item->addons->count())

                                <div class="addon-title">
                                    Add-on
                                </div>

                                <div class="addon-check-list">

                                    @foreach ($item->addons as $addon)

                                        <label class="addon-check">

                                            <input
                                                type="checkbox"
                                                name="addon_ids[]"
                                                value="{{ $addon->id }}"
                                            >

                                            <span>

                                                {{ $addon->nama }}

                                                <small>
                                                    +Rp {{ number_format($addon->harga, 0, ',', '.') }}
                                                </small>

                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                            @endif


                            <button
                                type="submit"
                                class="add-btn"
                            >
                                + Tambah ke Keranjang
                            </button>

                        </form>

                    </div>

                </article>

            @empty

                <div class="empty-menu">

                    <h3>
                        Menu tidak ditemukan
                    </h3>

                    <p>
                        Belum ada menu pada kategori ini.
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    {{-- =========================
         BAGIAN KANAN
         CART
    ========================== --}}

    <aside class="cart-panel">

        <div class="cart-header">

            <div>

                <h2>
                    Keranjang
                </h2>

                <p>
                    {{ count($cart) }} jenis item
                </p>

            </div>


            @if (!empty($cart))

                <form
                    method="POST"
                    action="{{ route('cart.clear') }}"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="clear-cart-btn"
                    >
                        Kosongkan
                    </button>

                </form>

            @endif

        </div>


        @if (empty($cart))

            <div class="empty-cart">

                <div class="empty-cart-icon">
                    🛒
                </div>

                <h3>
                    Keranjang kosong
                </h3>

                <p>
                    Tambahkan menu untuk mulai membuat pesanan.
                </p>

            </div>

        @else

            <div class="cart-items">

                @foreach ($cart as $lineKey => $line)

                    @php

                        $addonTotal = collect($line['addons'])
                            ->sum('harga');

                        $hargaSatuan =
                            $line['harga']
                            + $addonTotal;

                        $lineTotal =
                            $hargaSatuan
                            * $line['qty'];

                    @endphp


                    <div class="cart-item">

                        <div class="cart-item-top">

                            <div>

                                <h4>
                                    {{ $line['nama'] }}
                                </h4>

                                <span class="cart-item-price">

                                    Rp {{ number_format($hargaSatuan, 0, ',', '.') }}

                                </span>

                            </div>


                            <form
                                method="POST"
                                action="{{ route('cart.remove', $lineKey) }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="remove-cart-btn"
                                    title="Hapus"
                                >
                                    ×
                                </button>

                            </form>

                        </div>


                        @if (!empty($line['addons']))

                            <div class="cart-addon-list">

                                @foreach ($line['addons'] as $addon)

                                    <span>

                                        + {{ $addon['nama'] }}

                                    </span>

                                @endforeach

                            </div>

                        @endif


                        <div class="cart-item-bottom">

                            <form
                                method="POST"
                                action="{{ route('cart.updateQty', $lineKey) }}"
                                class="qty-form"
                            >

                                @csrf
                                @method('PATCH')

                                <label>
                                    Qty
                                </label>

                                <input
                                    type="number"
                                    name="qty"
                                    min="1"
                                    max="99"
                                    value="{{ $line['qty'] }}"
                                >

                                <button type="submit">
                                    Update
                                </button>

                            </form>


                            <strong>

                                Rp {{ number_format($lineTotal, 0, ',', '.') }}

                            </strong>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- =========================
                 TOTAL
            ========================== --}}

            <div class="cart-summary">

                <div>

                    <span>
                        Subtotal
                    </span>

                    <span>
                        Rp {{ number_format($totals['subtotal'], 0, ',', '.') }}
                    </span>

                </div>


                <div>

                    <span>
                        Pajak 10%
                    </span>

                    <span>
                        Rp {{ number_format($totals['tax'], 0, ',', '.') }}
                    </span>

                </div>


                <div class="cart-total">

                    <span>
                        Total
                    </span>

                    <span>
                        Rp {{ number_format($totals['total'], 0, ',', '.') }}
                    </span>

                </div>

            </div>


            {{-- =========================
                 CHECKOUT
            ========================== --}}

            <form
                method="POST"
                action="{{ route('checkout') }}"
                class="checkout-form"
                id="checkoutForm"
            >

                @csrf


                <div class="checkout-section">

                    <label class="checkout-label">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        name="customer_nama"
                        class="checkout-input"
                        value="{{ old('customer_nama') }}"
                        placeholder="Opsional"
                    >

                </div>


                <div class="checkout-section">

                    <label class="checkout-label">
                        Tipe Pesanan
                    </label>


                    <div class="order-type-options">

                        <label class="order-type-card">

                            <input
                                type="radio"
                                name="tipe_pesanan"
                                value="dine_in"
                                {{ old('tipe_pesanan', 'dine_in') === 'dine_in' ? 'checked' : '' }}
                            >

                            <span>
                                🍽️ Dine In
                            </span>

                        </label>


                        <label class="order-type-card">

                            <input
                                type="radio"
                                name="tipe_pesanan"
                                value="take_away"
                                {{ old('tipe_pesanan') === 'take_away' ? 'checked' : '' }}
                            >

                            <span>
                                🛍️ Take Away
                            </span>

                        </label>

                    </div>

                </div>


                <div
                    class="checkout-section"
                    id="tableSection"
                >

                    <label class="checkout-label">
                        Pilih Nomor Meja
                    </label>

                    <select
                        name="nomor_meja"
                        class="checkout-select"
                        id="nomorMeja"
                    >

                        <option value="">
                            -- Pilih Meja --
                        </option>


                        @for ($meja = 1; $meja <= 20; $meja++)

                            <option
                                value="{{ $meja }}"
                                {{ old('nomor_meja') == $meja ? 'selected' : '' }}
                            >

                                Meja {{ $meja }}

                            </option>

                        @endfor

                    </select>

                </div>


                <div class="checkout-section">

                    <label class="checkout-label">
                        Metode Pembayaran
                    </label>


                    <div class="payment-options">

                        <label class="payment-card">

                            <input
                                type="radio"
                                name="metode_bayar"
                                value="tunai"
                                {{ old('metode_bayar', 'tunai') === 'tunai' ? 'checked' : '' }}
                            >

                            <span>
                                💵 Tunai
                            </span>

                        </label>


                        <label class="payment-card">

                            <input
                                type="radio"
                                name="metode_bayar"
                                value="qris"
                                {{ old('metode_bayar') === 'qris' ? 'checked' : '' }}
                            >

                            <span>
                                📱 QRIS
                            </span>

                        </label>


                        <label class="payment-card">

                            <input
                                type="radio"
                                name="metode_bayar"
                                value="kartu"
                                {{ old('metode_bayar') === 'kartu' ? 'checked' : '' }}
                            >

                            <span>
                                💳 Kartu
                            </span>

                        </label>

                    </div>

                </div>


                <button
                    type="submit"
                    class="checkout-btn"
                >

                    Bayar

                    <span>

                        Rp {{ number_format($totals['total'], 0, ',', '.') }}

                    </span>

                </button>

            </form>

        @endif

    </aside>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const typeInputs =
        document.querySelectorAll(
            'input[name="tipe_pesanan"]'
        );

    const tableSection =
        document.getElementById('tableSection');

    const nomorMeja =
        document.getElementById('nomorMeja');


    function updateOrderType() {

        const selected =
            document.querySelector(
                'input[name="tipe_pesanan"]:checked'
            );


        if (!selected) {
            return;
        }


        if (selected.value === 'dine_in') {

            tableSection.style.display = 'block';

            nomorMeja.required = true;

        } else {

            tableSection.style.display = 'none';

            nomorMeja.required = false;

            nomorMeja.value = '';

        }

    }


    typeInputs.forEach(function (input) {

        input.addEventListener(
            'change',
            updateOrderType
        );

    });


    updateOrderType();

});

</script>

@endpush