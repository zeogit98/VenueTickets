<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'model',
        'price',
        'description',
        'image_url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
