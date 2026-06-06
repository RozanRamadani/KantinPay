<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = Vendor::query()->updateOrCreate(
            ['email' => 'vendor@kantin.test'],
            [
                'code' => 'VND-001',
                'name' => 'Kantin Nusantara',
                'password' => 'vendor123',
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['vendor_id' => $vendor->id, 'name' => 'Nasi Ayam Crispy'],
            [
                'description' => 'Nasi hangat dengan ayam crispy dan sambal khas.',
                'price' => 22000,
                'image_url' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=500&auto=format&fit=crop',
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['vendor_id' => $vendor->id, 'name' => 'Mie Goreng Komplit'],
            [
                'description' => 'Mie goreng sayur, telur, dan bakso.',
                'price' => 18000,
                'image_url' => 'https://images.unsplash.com/photo-1680675494363-75bbf9838a09?fm=jpg',
                'is_active' => true,
            ]
        );

        Menu::query()->updateOrCreate(
            ['vendor_id' => $vendor->id, 'name' => 'Es Teh Manis'],
            [
                'description' => 'Minuman segar pendamping makan siang.',
                'price' => 5000,
                'image_url' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=500&auto=format&fit=crop',
                'is_active' => true,
            ]
        );
    }
}
