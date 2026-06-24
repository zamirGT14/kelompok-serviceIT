<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PrinterServicesSeeder extends Seeder
{
    public function run(): void
    {
        // Cari kategori Printer (slug: printer-service)
        $printer = ServiceCategory::where('slug', 'printer-service')->first();

        if (!$printer) {
            $printer = ServiceCategory::create([
                'name'              => 'Printer Service',
                'slug'              => 'printer-service',
                'description'       => 'Servis printer inkjet dan laserjet semua merk',
                'icon'              => 'printer',
                'price_estimate_min'=> 50000,
                'price_estimate_max'=> 500000,
                'is_active'         => true,
            ]);
        }

        // Hapus service lama (opsional, bisa di-comment jika tidak ingin reset)
        $printer->services()->delete();

        // Tambah 10 layanan printer sesuai permintaan
        $services = [
            ['name' => 'Paper Jam',              'description' => 'Penanganan kertas macet atau tersangkut di dalam printer'],
            ['name' => 'Tinta Tidak Keluar',     'description' => 'Perbaikan head tersumbat sehingga tinta tidak keluar saat mencetak'],
            ['name' => 'Cetakan Bergaris',        'description' => 'Perbaikan hasil cetakan yang bergaris, putus-putus, atau tidak rata'],
            ['name' => 'Printer Tidak Terdeteksi','description' => 'Mengatasi printer yang tidak muncul/terdeteksi di komputer atau laptop'],
            ['name' => 'Lampu Indikator Error',   'description' => 'Diagnosa dan perbaikan lampu indikator error atau berkedip abnormal'],
            ['name' => 'Suara Berisik',           'description' => 'Perbaikan printer yang mengeluarkan suara keras, gesekan, atau deritan abnormal'],
            ['name' => 'Cetakan Miring',          'description' => 'Kalibrasi dan perbaikan hasil cetakan yang miring atau tidak sejajar'],
            ['name' => 'Printer Tidak Mau Menyala','description'=> 'Perbaikan printer yang tidak menyala, tombol power tidak merespons'],
            ['name' => 'Warna Tidak Sesuai',      'description' => 'Kalibrasi warna dan perbaikan hasil cetak yang tidak sesuai warna aslinya'],
            ['name' => 'Overheating',             'description' => 'Penanganan printer yang terlalu panas saat digunakan atau cepat panas'],
        ];

        foreach ($services as $i => $svc) {
            $printer->services()->create([
                'name'                      => $svc['name'],
                'description'               => $svc['description'],
                'price'                     => 0, // harga ditentukan teknisi setelah diagnosa
                'duration_estimate_minutes' => 60,
                'is_active'                 => true,
            ]);
        }

        $this->command->info('✅ Printer services seeded: ' . count($services) . ' layanan ditambahkan.');
    }
}
