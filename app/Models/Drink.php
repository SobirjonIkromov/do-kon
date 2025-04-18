<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    use HasFactory;

    // Mass assignmentga ruxsat beriladigan maydonlar
    protected $fillable = [
        'name',
        'price',
        'description',
    ];
}
