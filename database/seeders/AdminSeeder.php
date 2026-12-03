<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@futsal.test'], [
            'name' => 'Admin',
            'phone' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'budi@mail.com'], [
            'name' => 'Budi',
            'phone' => '081200000001',
            'password' => Hash::make('budi123'),
            'role' => 'user',
        ]);

        $fields = [
            ['Lapangan A', 'vinyl', 100000, 'Indoor ber-AC, kapasitas 10 pemain.'],
            ['Lapangan B', 'rumput sintetis', 120000, 'Rumput premium dengan lampu LED.'],
            ['Lapangan C', 'interlock', 80000, 'Lantai interlock, harga ekonomis.'],
        ];

        foreach ($fields as [$name, $type, $price, $description]) {
            Field::firstOrCreate(['name' => $name], [
                'type' => $type,
                'price_per_hour' => $price,
                'description' => $description,
                'is_active' => true,
            ]);
        }
    }
}
