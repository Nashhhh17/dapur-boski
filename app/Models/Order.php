<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code', 
        'customer_name', 
        'whatsapp',        
        'address',         
        'event_date', 
        'event_time', 
        'service_type', 
        'payment_method', 
        'payment_status', 
        'order_status',    
        'total_price',     
        'notes'            
    ];

    /**
     * Relasi ke OrderItem
     * Satu Order bisa punya BANYAK Item (Menu)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}