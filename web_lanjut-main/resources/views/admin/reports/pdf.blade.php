<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan ITSMS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
            color: #1a73e8;
        }
        h2 {
            text-align: center;
            font-size: 12px;
            font-weight: normal;
            margin-bottom: 30px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            font-size: 10px;
            color: #888;
        }
    </style>
</head>
<body>
    <h1>Laporan IT Service Management System (ITSMS)</h1>
    <h2>Tipe Laporan: {{ strtoupper($report_type) }} | Dicetak tanggal: {{ date('d-m-Y H:i') }}</h2>

    @if($report_type === 'revenue')
        <table>
            <thead>
                <tr>
                    <th>No Booking / Order</th>
                    <th>Perangkat / Transaksi</th>
                    <th>Tipe Layanan</th>
                    <th class="text-right">Biaya Service</th>
                    <th class="text-right">Biaya Sparepart</th>
                    <th class="text-right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach($bookings as $booking)
                    @php $grandTotal += $booking->total_cost; @endphp
                    <tr>
                        <td>{{ $booking->booking_number }}</td>
                        <td>{{ $booking->device_type }} ({{ $booking->device_brand }})</td>
                        <td>Perbaikan</td>
                        <td class="text-right">Rp {{ number_format($booking->service_cost, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($booking->parts_cost, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($booking->total_cost, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                @foreach($orders as $order)
                    @php $grandTotal += $order->total; @endphp
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>Pembelian Suku Cadang</td>
                        <td>Sparepart</td>
                        <td class="text-right">Rp 0</td>
                        <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr style="font-weight: bold; background-color: #f9f9f9;">
                    <td colspan="5" class="text-right">Total Pendapatan Bersih:</td>
                    <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @elseif($report_type === 'booking')
        <table>
            <thead>
                <tr>
                    <th>No Booking</th>
                    <th>Nama Customer</th>
                    <th>Perangkat</th>
                    <th>Kategori Layanan</th>
                    <th>Jadwal Service</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->booking_number }}</td>
                        <td>{{ $booking->customer->name ?? '-' }}</td>
                        <td>{{ $booking->device_type }} ({{ $booking->device_brand }})</td>
                        <td>{{ $booking->category->name ?? '-' }}</td>
                        <td>{{ date('d-m-Y', strtotime($booking->scheduled_date)) }}</td>
                        <td>{{ strtoupper($booking->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($report_type === 'technician')
        <table>
            <thead>
                <tr>
                    <th>Nama Teknisi</th>
                    <th>Spesialisasi</th>
                    <th>Status Kerja</th>
                    <th class="text-right">Total Service Selesai</th>
                    <th class="text-right">Rating Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($technicians as $tech)
                    <tr>
                        <td>{{ $tech->name }}</td>
                        <td>{{ implode(', ', $tech->technicianProfile->specializations ?? []) }}</td>
                        <td>{{ strtoupper($tech->technicianProfile->status ?? '-') }}</td>
                        <td class="text-right">{{ $tech->technicianProfile->total_jobs_done ?? 0 }}</td>
                        <td class="text-right">{{ number_format($tech->technicianProfile->rating_avg ?? 0.0, 1) }} / 5.0</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dokumen dicetak secara otomatis oleh sistem ITSMS.
    </div>
</body>
</html>
