<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    use HasFactory;

    // Izinkan field yang bisa diisi secara massal
   protected $fillable = [
    'product_id',
    'user_id',
    'warna',
    'bahan',
    'lebar_punggung',
    'keliling_badan',
    'panjang_pinggang',
    'keliling_pinggang',
    'keliling_pinggul',
    'panjang_baju',
    'panjang_tangan',
    'catatan', 
    'custom_image',
    'alamat',
    'payment_proof',
    'payment_method',
    'tipe_pengiriman',
    'delivery_option',
    'order_group_id',
    'price',
    'status',
    'tracking_number',
];

public function getDisplayImageAttribute()
{
    if ($this->product && $this->product->image) {
        return Storage::url($this->product->image);
    }

    if ($this->custom_image) {
        return Storage::url($this->custom_image);
    }

    return asset('images/default-kebaya.jpg');
}


public function group()
{
    return $this->belongsTo(OrderGroup::class, 'order_group_id');
}


    // (optional) relasi ke model Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // (optional) relasi ke model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalPriceAttribute()
{
    return $this->price ?? ($this->product->price ?? 0);
}

}
