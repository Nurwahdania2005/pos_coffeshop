<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama', 'deskripsi', 'harga', 'kategori', 'gambar', 'stok', 'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'harga' => 'integer',
        'stok' => 'integer',
    ];

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'menu_addon');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
