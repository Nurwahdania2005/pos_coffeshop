<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'menu_id', 'nama_menu', 'harga_satuan', 'qty', 'addons',
    ];

    protected $casts = [
        'addons' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function subtotalAddons(): int
    {
        return collect($this->addons ?? [])->sum('harga');
    }

    public function subtotal(): int
    {
        return ($this->harga_satuan + $this->subtotalAddons()) * $this->qty;
    }
}
