<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    const SESSION_KEY = 'pos_cart';

    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'addon_ids' => ['array'],
            'addon_ids.*' => ['exists:addons,id'],
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $addons = Addon::whereIn('id', $request->input('addon_ids', []))->get();

        $cart = Session::get(self::SESSION_KEY, []);

        // Cari baris yang sama persis (menu + kombinasi addon)
        $addonKey = $addons->pluck('id')->sort()->implode(',');
        $lineKey = $menu->id.'|'.$addonKey;

        if (isset($cart[$lineKey])) {
            $cart[$lineKey]['qty'] += 1;
        } else {
            $cart[$lineKey] = [
                'menu_id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'addons' => $addons->map(fn ($a) => ['id' => $a->id, 'nama' => $a->nama, 'harga' => $a->harga])->toArray(),
                'qty' => 1,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);

        return back()->with('status', 'Ditambahkan ke keranjang.');
    }

    public function remove(Request $request, string $lineKey)
    {
        $cart = Session::get(self::SESSION_KEY, []);
        unset($cart[$lineKey]);
        Session::put(self::SESSION_KEY, $cart);

        return back();
    }

    public function updateQty(Request $request, string $lineKey)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart = Session::get(self::SESSION_KEY, []);
        if (isset($cart[$lineKey])) {
            $cart[$lineKey]['qty'] = (int) $request->qty;
        }
        Session::put(self::SESSION_KEY, $cart);

        return back();
    }

    public function clear()
    {
        Session::forget(self::SESSION_KEY);

        return back();
    }

    public static function totals(array $cart): array
    {
        $subtotal = 0;
        foreach ($cart as $line) {
            $addonTotal = array_sum(array_column($line['addons'], 'harga'));
            $subtotal += ($line['harga'] + $addonTotal) * $line['qty'];
        }
        $tax = (int) round($subtotal * 0.10);

        return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax];
    }
}
