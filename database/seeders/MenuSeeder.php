<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Es Kopi Susu', 'deskripsi' => 'Kopi susu dengan rasa seimbang dan nikmat.', 'harga' => 18000, 'kategori' => 'Kopi', 'gambar' => 'https://images.pexels.com/photos/10320332/pexels-photo-10320332.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Extra Shot', 3000]]],
            ['nama' => 'Cappuccino', 'deskripsi' => 'Perpaduan espresso dengan susu berbusa.', 'harga' => 22000, 'kategori' => 'Kopi', 'gambar' => 'https://images.pexels.com/photos/186860/pexels-photo-186860.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Extra Shot', 3000]]],
            ['nama' => 'Es Latte', 'deskripsi' => 'Espresso dengan susu dingin yang lembut.', 'harga' => 20000, 'kategori' => 'Kopi', 'gambar' => 'https://images.pexels.com/photos/302896/pexels-photo-302896.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Extra Shot', 3000]]],
            ['nama' => 'Chocolate', 'deskripsi' => 'Minuman cokelat manis dan creamy.', 'harga' => 20000, 'kategori' => 'Non Kopi', 'gambar' => 'https://images.pexels.com/photos/2074130/pexels-photo-2074130.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Whipped Cream', 4000]]],
            ['nama' => 'Matcha Latte', 'deskripsi' => 'Latte dengan matcha premium.', 'harga' => 23000, 'kategori' => 'Non Kopi', 'gambar' => 'https://images.pexels.com/photos/5946970/pexels-photo-5946970.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Oat Milk', 5000]]],
            ['nama' => 'Croissant', 'deskripsi' => 'Croissant renyah dengan mentega.', 'harga' => 15000, 'kategori' => 'Snack', 'gambar' => 'https://images.pexels.com/photos/19296861/pexels-photo-19296861.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => []],
            ['nama' => 'Chicken Sandwich', 'deskripsi' => 'Sandwich ayam dengan sayuran segar.', 'harga' => 25000, 'kategori' => 'Makanan', 'gambar' => 'https://images.pexels.com/photos/1600711/pexels-photo-1600711.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Extra Cheese', 4000]]],
            ['nama' => 'French Fries', 'deskripsi' => 'Kentang goreng renyah dan gurih.', 'harga' => 15000, 'kategori' => 'Snack', 'gambar' => 'https://images.pexels.com/photos/1583884/pexels-photo-1583884.jpeg?auto=compress&cs=tinysrgb&w=500', 'addons' => [['Cheese Sauce', 3000]]],
        ];

        foreach ($data as $row) {
            $menu = Menu::create([
                'nama' => $row['nama'],
                'deskripsi' => $row['deskripsi'],
                'harga' => $row['harga'],
                'kategori' => $row['kategori'],
                'gambar' => $row['gambar'],
                'stok' => 50,
                'aktif' => true,
            ]);

            foreach ($row['addons'] as [$namaAddon, $hargaAddon]) {
                $addon = Addon::firstOrCreate(['nama' => $namaAddon], ['harga' => $hargaAddon]);
                $menu->addons()->syncWithoutDetaching([$addon->id]);
            }
        }
    }
}