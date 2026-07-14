<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = ['nama', 'harga'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_addon');
    }
}
