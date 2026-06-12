<?php
namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RevenueExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Booking::where('payment_status', 'paid')
            ->select('booking_number', 'device_type', 'device_brand', 'service_cost', 'parts_cost', 'total_cost', 'created_at')
            ->latest()
            ->get();
    }
    
    public function headings(): array
    {
        return ['No Booking', 'Tipe Perangkat', 'Merk', 'Biaya Service', 'Biaya Sparepart', 'Total', 'Tanggal'];
    }
}
