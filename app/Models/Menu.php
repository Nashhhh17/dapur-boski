<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'code', 
        'category', 
        'price', 
        'description', 
        'image', 
        'nutrition_file', // Untuk file nilai gizi (PDF/Image)
        'status'
    ];
}
