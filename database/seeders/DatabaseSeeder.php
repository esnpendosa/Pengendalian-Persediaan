<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Services\InventoryService;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::create([
            'nama_pengguna' => 'Admin Toko',
            'nama_toko' => 'Indo Frozen Jaya',
            'no_whatsapp' => '081234567890',
            'email' => 'admin@frozen.com',
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->call(ProductSeeder::class);

        // Run initial analysis
        (new InventoryService())->performAnalysis();
    }
}
