<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    /**
     * Modelos.
     * app\Models\Subscription.php
     */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'description',
        'image', // Añadir el campo image
    ];
}
