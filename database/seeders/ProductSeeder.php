<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create first user for sales attribution
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'nama_pengguna' => 'Admin Toko',
                'nama_toko' => 'Indo Frozen Jaya',
                'no_whatsapp' => '081234567890',
                'email' => 'admin@frozen.com',
                'username' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]);
        }

        // 100 Products matching Excel sheets
        // Format: [Nama Produk, Volume Penjualan (unit/bulan), Harga Jual (Rp)]
        $products = [
            ['AYAM UNGKEP UTUH FROZEN', 48, 95000],
            ['BELFOODS NUGGET CORNFLAKES 450GR', 80, 38000],
            ['BEEF SIRLOIN MELTIQUE 200GR', 70, 43000],
            ['FIESTA CHEESY LOVERS 400GR', 50, 49000],
            ['GOLDSTAR NUGGET STIK KEJU 500GR', 60, 40000],
            ['BELFOODS UENAK SOSIS AYAM 950GR (40)', 71, 33000],
            ['BARTOZ SOSIS MERAH COCKTAIL 500GR', 69, 31500],
            ['GOLDSTAR NUGGET AYAM ORI 500GR', 50, 41000],
            ['BELFOODS FAVORITE NUGGET ORI 500GR', 56, 35000],
            ['CHAMP NUGGET AYAM ORI 450GR', 60, 32500],
            ['AYAM UNGKEP FROZEN 1/2 EKOR', 32, 60000],
            ['BELFOODS UENAK NUGGET BENTUK S 1KG', 61, 31000],
            ['ASIMO SOSIS 1KG', 50, 37000],
            ['BELFOODS NUGGET SAFARI 450GR', 40, 42000],
            ['KANZLER CHEESE FRANKFURTER 360GR', 38, 43500],
            ['FIESTA KARAAGE 400GR', 40, 40000],
            ['AYAM FILLET PAHA TRIMING 1KG', 38, 41000],
            ['FIESTA SEAFOOD ODENG', 45, 30000],
            ['ASIMO SOSIS 500GR', 65, 20000],
            ['KANZLER CHEESE COCKTAIL 500GR', 27, 44500],
            ['GOLDSTAR SPICY CHICKEN WINGS 500GR', 24, 47000],
            ['CEKER PREMIUM 1KG', 38, 29000],
            ['CHAMP SOSIS SAPI 375GR', 33, 33000],
            ['HEMATO NUGGET 1KG', 31, 35000],
            ['FIESTA NUGGET DINO 400GR', 26, 40000],
            ['BELFOODS UENAK SOSIS AYAM 345GR', 60, 17000],
            ['CEDEA CARTOON 500GR', 21, 48500],
            ['CEDEA FISHROLL 500GR', 36, 27000],
            ['GOLDSTAR CHICKEN POKPOK 500GR', 22, 43000],
            ['BELFOODS UENAK NUGGET KOIN 500GR', 47, 19500],
            ['FIESTA POK-POK 400GR', 22, 41000],
            ['BELFOODS UENAK SOSIS AYAM 475GR', 42, 20000],
            ['BELFOODS NUGGET CERIA 500GR', 19, 43000],
            ['HEMATO SOSIS AYAM 500GR', 43, 18500],
            ['AYAM FILLET DADA 1KG', 14, 56000],
            ['FIESTA NUGGET STIK 400GR', 20, 38500],
            ['CEDEA DUMPLING SPICY CHICKEN 500GR', 24, 30500],
            ['BEEJAY SIOMAY 500GR', 28, 25000],
            ['AYAM FILLET DADA 500GR', 23, 29500],
            ['BELFOODS UENAK SOSIS AYAM 950GR (30)', 20, 33000],
            ['CHAMP NUGGET ORI 225GR', 36, 18000],
            ['HEMATO SOSIS SAPI 1KG', 18, 35000],
            ['BELFOODS UENAK NUGGET BENTUK S 500GR', 32, 19000],
            ['FIESTA NUGGET ZOO 400GR', 15, 38500],
            ['ASIMO NUGGET 450GR', 29, 18500],
            ['AKUMO NUGGET ORI 1KG', 12, 44000],
            ['FIESTA CRISPY NUGGET SHRIMP 450GR', 15, 35000],
            ['HEPPI SOSIS KEJU ISI 12', 18, 28500],
            ['BELFOODS NUGGET CERIA 170GR', 39, 13000],
            ['CEDEA CRABSTICK 1KG', 10, 50000],
            ['CEDEA EKOR UDANG 450GR', 13, 36500],
            ['BEEF TENDERLOIN MELTIQUE 150GR', 11, 43000],
            ['AYAM FILLET PAHA TRIMING 500GR', 20, 23000],
            ['AKUMO NUGGET ORI 500GR', 19, 24000],
            ['CEDEA DUMPLING KEJU 200GR', 28, 16000],
            ['CHAMP SOSIS AYAM 500GR', 17, 26000],
            ['CEDEA DUMPLING AYAM 500GR', 16, 27500],
            ['HEMATO NUGGET CRISPY 450GR', 13, 33000],
            ['HEMATO NUGGET MIX 500GR', 22, 19500],
            ['GP NUGGET LOVE', 40, 10500],
            ['FIESTA CRISPY CRUNCH 300GR', 16, 26000],
            ['HEMATO NUGGET ORI 500GR', 21, 19500],
            ['HEPPI SOSIS BAKAR ISI 12', 15, 26500],
            ['CEDEA DUO TWISTER 500GR', 14, 27000],
            ['CHAMP NUGGET CRISPY 225GR', 20, 18000],
            ['CEDEA CHIKUWA 500GR', 12, 29500],
            ['CHAMP NUGGET ALPHABET 450GR', 11, 32000],
            ['BERNARDI PATTIES CLASSIC ISI 6PCS', 17, 20500],
            ['HEPPI SOSIS AYAM COKLAT 1KG', 11, 31500],
            ['HEMATO SOSIS AYAM KOMBINASI 500GR', 18, 19000],
            ['BELFOODS UENAK SOSIS SAPI BAKAR ISI 12PCS', 13, 26000],
            ['CEKER TANPA TULANG PREMIUM 500GR', 12, 28000],
            ['BELFOODS CRISPY BURGER 315GR', 18, 18000],
            ['BELFOODS UENAK BASO MINI 500GR', 19, 16000],
            ['CEDEA KOREAN ODENG SPICY', 10, 30000],
            ['KANZLER SOSIS SINGLE HOT', 35, 8500],
            ['GP SOSMIE', 29, 10000],
            ['CEDEA DUMPLING AYAM 200GR', 17, 17000],
            ['KANZLER SINGLE BAKSO KEJU', 33, 8500],
            ['CEDEA DUMPLING KEJU 500GR', 10, 27500],
            ['CEDEA FLOWER TWISTER 500GR', 10, 27000],
            ['CEKER AYAM 400GR', 22, 12000],
            ['BELFOODS NUGGET FAVORITE ORI 170GR', 20, 13000],
            ['HANZEL SMOKEbeef 200GR', 10, 26000],
            ['BELFOODS UENAK SOSIS BAKAR JUMBO 500GR', 10, 25500],
            ['KANZLER SOSIS SINGLE GOCHUJANG', 30, 8500],
            ['KANZLER SOSIS SINGLE MINI ORI', 29, 8500],
            ['BARTOZ BEEF BURGER ISI 20', 21, 11500],
            ['KANZLER SOSIS SINGLE KEJU', 27, 8500],
            ['CHAMP SOSIS AYAM 375GR', 12, 19000],
            ['GP SIOMAY KRIUK', 18, 10500],
            ['GP SIOMAY TUSUK', 18, 10500],
            ['CEDEA CRABSTICK 250GR', 11, 17000],
            ['CEDEA CHIKUWA 250GR', 10, 18500],
            ['GP CIRENG KOIN', 16, 10500],
            ['BELFOODS SHOESTRING 175GR', 12, 13000],
            ['KANZLER SINGLE BAKSO ORI', 16, 8500],
            ['BELFOODS UENAK SOSIS AYAM 75GR', 20, 6500],
            ['GP NUGGET STIK ESKRIM', 11, 10500],
            ['GP NUGGET PAHA', 10, 10500]
        ];

        foreach ($products as $p) {
            $name = $p[0];
            $volumePerMonth = $p[1];
            $price = $p[2];

            // Create product in tb_produk
            $product = Product::create([
                'nama_produk' => $name,
                'harga_jual' => $price,
                'stok' => 100 // default stock
            ]);

            // Seed a sales record to equal exactly Volume * 12 (annual demand)
            // Dated 15 days ago so it falls within the last year
            Sale::create([
                'id_produk' => $product->id_produk,
                'id_pengguna' => $user->id_pengguna,
                'jumlah' => $volumePerMonth * 12,
                'tanggal' => Carbon::now()->subDays(15)->format('Y-m-d')
            ]);
        }
    }
}
