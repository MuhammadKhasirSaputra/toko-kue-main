<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'product_id',
        'quantity',
        'total_price',
        'order_date',
        'pickup_date',
        'pickup_time',
        'status',
        'catatan',
    ];

    protected $casts = [
        'order_date'  => 'date',
        'pickup_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    // Status label & warna untuk badge
    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'  => 'Menunggu',
            'proses'   => 'Diproses',
            'siap'     => 'Siap Diambil',
            'selesai'  => 'Selesai',
            'batal'    => 'Dibatalkan',
            default    => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending'  => 'bg-yellow-50 text-yellow-700',
            'proses'   => 'bg-blue-50 text-blue-700',
            'siap'     => 'bg-green-50 text-green-700',
            'selesai'  => 'bg-gray-50 text-gray-600',
            'batal'    => 'bg-red-50 text-red-700',
            default    => 'bg-gray-50 text-gray-600',
        };
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
