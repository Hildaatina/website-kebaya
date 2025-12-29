<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi mass-assignment (create / update)
     */
    protected $fillable = [
        'name',
        'price',
        'description',
        'image',
    ];

    /**
     * (Opsional) Relasi ke Order
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
