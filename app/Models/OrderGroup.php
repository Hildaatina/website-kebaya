<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'payment_method',
        'payment_proof',
        'ongkir',
        'pickup_date',
        'delivery_option',
        'alamat_id',
        'shipped_at',
        'tanggal_jadi',
    ];

    protected $casts = [
        'pickup_date' => 'datetime',
        'shipped_at' => 'datetime',
        'tanggal_jadi' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'order_group_id');
    }

    public function alamat()
{
    return $this->belongsTo(\App\Models\Address::class, 'alamat_id');
}

}
