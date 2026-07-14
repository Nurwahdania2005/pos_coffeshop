<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $query = Menu::aktif()->with('addons')->orderBy('nama');
        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $menus = $query->get();
        $kategoriList = Menu::aktif()->distinct()->pluck('kategori');

        return view('menu.index', compact('menus', 'kategori', 'kategoriList'));
    }

    public function addons()
    {
        $menus = Menu::aktif()->with('addons')->get();

        // Kelompokkan per addon, mirip tampilan addons.html asli
        $addonMap = [];
        foreach ($menus as $menu) {
            foreach ($menu->addons as $addon) {
                $addonMap[$addon->id]['nama'] = $addon->nama;
                $addonMap[$addon->id]['harga'] = $addon->harga;
                $addonMap[$addon->id]['menus'][] = $menu->nama;
            }
        }

        return view('menu.addons', ['addonEntries' => $addonMap]);
    }
}
