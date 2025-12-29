<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'phone',
        'detail',
        'province',
        'city',
        'district',
        'postal_code',
        'is_primary',
    ];

    // 🔗 Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Relasi ke Order
    public function orders()
    {
        return $this->hasMany(Order::class, 'alamat_id');
    }

    // 🏠 Scope untuk alamat utama
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }
}
