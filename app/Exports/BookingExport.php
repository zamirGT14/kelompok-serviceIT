<?php
namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookingExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Booking::with(['customer', 'technician', 'category'])
            ->latest()
            ->get()
            ->map(function ($booking) {
                return [
                    'booking_number' => $booking->booking_number,
                    'customer_name' => $booking->customer->name ?? '-',
                    'technician_name' => $booking->technician->name ?? '-',
                    'category' => $booking->category->name ?? '-',
                    'device' => $booking->device_type . ' (' . $booking->device_brand . ')',
                    'status' => $booking->status,
                    'scheduled_date' => $booking->scheduled_date,
                ];
            });
    }
    
    public function headings(): array
    {
        return ['No Booking', 'Nama Customer', 'Nama Teknisi', 'Kategori', 'Perangkat', 'Status', 'Tanggal Jadwal'];
    }
}
