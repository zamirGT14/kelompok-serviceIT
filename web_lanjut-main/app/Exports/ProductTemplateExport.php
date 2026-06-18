<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductTemplateExport implements FromArray, WithHeadings
{
    /**
     * Return a sample row of data.
     */
    public function array(): array
    {
        return [
            [
                'RAM-DDR4-8GB',
                'Corsair DDR4 8GB Sodimm',
                'RAM Laptop',
                '280000',
                '350000',
                '15',
                '3',
                '50',
                'RAM Laptop DDR4 2666MHz merk Corsair Sodimm'
            ]
        ];
    }

    /**
     * Define Excel header columns.
     */
    public function headings(): array
    {
        return [
            'SKU',
            'Nama Produk',
            'Kategori',
            'Harga Modal',
            'Harga Jual',
            'Stok',
            'Batas Min Stok',
            'Berat Gram',
            'Deskripsi'
        ];
    }
}
