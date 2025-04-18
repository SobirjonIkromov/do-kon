<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // User modelini chaqiramiz

class Product extends Model
{
    use HasFactory;

    // Mass assignment uchun ruxsat berilgan ustunlar
    protected $fillable = [
        'name',
        'price',
        'description',
        'stock',
        'unit',
        'product_type',
        'image_url',
        'user_id'
    ];

    // User bilan bog'lanish (har bir mahsulot bitta foydalanuvchiga tegishli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}