<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'kode',
        'customer_id',
        'user_id',
        'tipe_pesanan',
        'nomor_meja',
        'subtotal',
        'pajak',
        'total',
        'metode_bayar',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}