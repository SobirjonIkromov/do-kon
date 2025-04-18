<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_name',   // Foydalanuvchi ismi
        'text',         // Xabar matni
        'created_at',   // Xabar yuborilgan vaqt
        'chat_id',
        'is_read',
        'file_type',
        'file_path',
        'caption',
    ];
}
