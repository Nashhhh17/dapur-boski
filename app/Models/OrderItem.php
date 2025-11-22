<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items'; // Pastikan nama tabel benar

    protected $fillable = [
        'order_id',
        'menu_name',
        'qty',
        'price',
        'line_total',
        'note'
    ];

    // Kebalikan relasi: Satu Item milik Satu Order
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}