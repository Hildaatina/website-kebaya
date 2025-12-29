<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Address;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        Address::create([
            'user_id' => 1,
            'label' => 'Alamat Utama',
            'recipient_name' => 'Clement Hermawan',
            'phone' => '081234567890',
            'detail' => 'Jl. Mawar No. 12, Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'district' => 'Kebayoran Baru',
            'postal_code' => '12190',
            'is_primary' => true,
        ]);
    }
}
