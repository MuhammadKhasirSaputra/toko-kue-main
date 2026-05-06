<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'product_id',
        'customer_name',
        'quantity',
        'total_price',
        'sale_date',
        // ✅ TAMBAHAN: field yang sebelumnya tidak ada di fillable
        'payment_method',
        'payment_status',
        'midtrans_order_id',
        'snap_token',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'sale_date'   => 'datetime', // ← ganti dari 'date' ke 'datetime' agar created_at bisa dipakai juga
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}