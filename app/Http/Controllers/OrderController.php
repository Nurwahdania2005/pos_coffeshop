<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'customer_nama' => ['nullable', 'string', 'max:255'],

            'tipe_pesanan' => [
                'required',
                Rule::in(['dine_in', 'take_away']),
            ],

            'nomor_meja' => [
                'nullable',
                'integer',
                'min:1',
                'max:20',
                'required_if:tipe_pesanan,dine_in',
            ],

            'metode_bayar' => [
                'required',
                Rule::in(['tunai', 'qris', 'kartu']),
            ],
        ]);

        $cart = Session::get(CartController::SESSION_KEY, []);

        if (empty($cart)) {
            return back()->withErrors([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        $totals = CartController::totals($cart);

        $order = DB::transaction(function () use ($request, $cart, $totals) {

            $customer = null;

            if ($request->filled('customer_nama')) {
                $customer = Customer::firstOrCreate([
                    'nama' => $request->customer_nama,
                ]);
            }

            $nomorMeja = $request->tipe_pesanan === 'dine_in'
                ? $request->nomor_meja
                : null;

            $order = Order::create([
                'kode' => 'ORD-' . now()->format('Ymd-His') . '-' . rand(10, 99),

                'customer_id' => $customer?->id,

                'user_id' => Auth::id(),

                'tipe_pesanan' => $request->tipe_pesanan,

                'nomor_meja' => $nomorMeja,

                'subtotal' => $totals['subtotal'],

                'pajak' => $totals['tax'],

                'total' => $totals['total'],

                'metode_bayar' => $request->metode_bayar,

                'status' => 'selesai',
            ]);

            foreach ($cart as $line) {
                $order->items()->create([
                    'menu_id' => $line['menu_id'],

                    'nama_menu' => $line['nama'],

                    'harga_satuan' => $line['harga'],

                    'qty' => $line['qty'],

                    'addons' => $line['addons'],
                ]);
            }

            return $order;
        });

        Session::forget(CartController::SESSION_KEY);

        return redirect()
            ->route('orders.receipt', $order)
            ->with('status', 'Checkout berhasil!');
    }

    public function receipt(Order $order)
    {
        $order->load(
            'items',
            'customer',
            'kasir'
        );

        return view(
            'orders.receipt',
            compact('order')
        );
    }

    public function history(Request $request)
    {
        $orders = Order::with(
            'customer',
            'kasir'
        )
            ->when(
                ! Auth::user()->isAdmin(),
                fn ($query) => $query->where(
                    'user_id',
                    Auth::id()
                )
            )
            ->latest()
            ->paginate(20);

        return view(
            'orders.history',
            compact('orders')
        );
    }
}