<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $addons = Addon::orderBy('nama')->get();

        return view('admin.menu.form', ['menu' => new Menu, 'addons' => $addons]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $menu = Menu::create($data);
        $menu->addons()->sync($request->input('addon_ids', []));

        return redirect()->route('admin.menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $addons = Addon::orderBy('nama')->get();

        return view('admin.menu.form', compact('menu', 'addons'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);

        $menu->update($data);
        $menu->addons()->sync($request->input('addon_ids', []));

        return redirect()->route('admin.menu.index')->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('status', 'Menu berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'kategori' => ['required', 'string', 'max:100'],
            'gambar' => ['nullable', 'url'],
            'stok' => ['required', 'integer', 'min:0'],
            'aktif' => ['sometimes', 'boolean'],
        ]);
    }
}
