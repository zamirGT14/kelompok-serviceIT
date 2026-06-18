<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(IndoRegionSeeder::class);

        // 1. Seed Super Admin
        $superAdmin = User::factory()->superAdmin()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Seed Admin
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Operasional',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 3. Seed Technicians & Profiles
        $tech1 = User::factory()->technician()->create([
            'name' => 'Budi Teknisi',
            'email' => 'tech1@example.com',
            'password' => bcrypt('password'),
        ]);
        $tech1->technicianProfile()->create([
            'specializations' => ['laptop', 'pc'],
            'status' => 'available',
            'bio' => 'Spesialis perbaikan mainboard laptop dan rakit PC.',
        ]);

        $tech2 = User::factory()->technician()->create([
            'name' => 'Andi Teknisi',
            'email' => 'tech2@example.com',
            'password' => bcrypt('password'),
        ]);
        $tech2->technicianProfile()->create([
            'specializations' => ['printer', 'networking'],
            'status' => 'available',
            'bio' => 'Ahli printer laserjet/inkjet dan instalasi jaringan kantor.',
        ]);

        // 4. Seed Customers & Profiles
        $cust1 = User::factory()->customer()->create([
            'name' => 'Rafly Customer',
            'email' => 'customer1@example.com',
            'password' => bcrypt('password'),
        ]);
        $cust1->customerProfile()->create([
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Jakarta',
            'district' => 'Menteng',
            'postal_code' => '10310',
        ]);

        $cust2 = User::factory()->customer()->create([
            'name' => 'Siti Customer',
            'email' => 'customer2@example.com',
            'password' => bcrypt('password'),
        ]);
        $cust2->customerProfile()->create([
            'address' => 'Jl. Sudirman No. 45',
            'city' => 'Bandung',
            'district' => 'Coblong',
            'postal_code' => '40135',
        ]);

        // 5. Seed Service Categories & Services
        $cat1 = \App\Models\ServiceCategory::create([
            'name' => 'Laptop Repair',
            'slug' => 'laptop-repair',
            'description' => 'Layanan perbaikan laptop hardware & software',
            'icon' => 'laptop',
            'price_estimate_min' => 100000,
            'price_estimate_max' => 1500000,
            'is_active' => true,
        ]);

        $cat1->services()->create([
            'name' => 'Ganti LCD Laptop',
            'description' => 'Penggantian layar LCD pecah atau bergaris',
            'price' => 750000,
            'duration_estimate_minutes' => 60,
        ]);

        $cat1->services()->create([
            'name' => 'Install Ulang OS',
            'description' => 'Instalasi Windows/Linux bersih dengan driver lengkap',
            'price' => 150000,
            'duration_estimate_minutes' => 90,
        ]);

        $cat2 = \App\Models\ServiceCategory::create([
            'name' => 'Printer Service',
            'slug' => 'printer-service',
            'description' => 'Servis printer inkjet dan laserjet',
            'icon' => 'printer',
            'price_estimate_min' => 50000,
            'price_estimate_max' => 500000,
            'is_active' => true,
        ]);

        $cat2->services()->create([
            'name' => 'Bersihkan Print Head',
            'description' => 'Pembersihan head mampet atau hasil print putus-putus',
            'price' => 75000,
            'duration_estimate_minutes' => 30,
        ]);

        // 6. Seed Product Categories & Products
        $pcat = \App\Models\ProductCategory::create([
            'name' => 'RAM Laptop',
            'slug' => 'ram-laptop',
            'description' => 'Memory spareparts untuk upgrade/penggantian laptop',
            'is_active' => true,
        ]);

        $pcat->products()->create([
            'sku' => 'RAM-DDR4-8GB',
            'name' => 'Corsair DDR4 8GB Sodimm',
            'slug' => 'corsair-ddr4-8gb-sodimm',
            'description' => 'RAM laptop DDR4 2666MHz merk Corsair',
            'price' => 350000,
            'cost_price' => 280000,
            'stock' => 15,
            'stock_min_threshold' => 3,
            'weight_gram' => 50,
            'is_active' => true,
        ]);

        $pcat->products()->create([
            'sku' => 'SSD-SATA-512GB',
            'name' => 'V-GeN SSD SATA III 512GB',
            'slug' => 'v-gen-ssd-sata-iii-512gb',
            'description' => 'Solid State Drive SATA III 2.5 inch',
            'price' => 450000,
            'cost_price' => 380000,
            'stock' => 10,
            'stock_min_threshold' => 2,
            'weight_gram' => 80,
            'is_active' => true,
        ]);

        // 7. Seed Settings
        \App\Models\Setting::create([
            'key' => 'company_name',
            'value' => 'ITSMS Servisan IT',
            'group' => 'general',
            'type' => 'string',
            'description' => 'Nama perusahaan/sistem',
        ]);
        \App\Models\Setting::create([
            'key' => 'whatsapp_api_token',
            'value' => 'FONNTE_DUMMY_TOKEN_123',
            'group' => 'integration',
            'type' => 'string',
            'description' => 'Fonnte WhatsApp API Gateway Token',
        ]);
    }
}
