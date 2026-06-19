<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemantauan Hutan - EcoGuard IoT</title>
    <style>
        body { font-family: sans-serif; color: #292524; background-color: #fff; padding: 15px; }
        .header { margin-bottom: 25px; border-bottom: 2px solid #e7e5e4; padding-bottom: 15px; }
        h2 { color: #064e3b; margin: 0; font-size: 24px; }
        p.subtitle { color: #78716c; font-size: 12px; margin: 5px 0 0 0; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f5f5f4; color: #78716c; font-size: 11px; font-weight: bold; padding: 12px 10px; text-transform: uppercase; text-align: left; border-bottom: 1px solid #e7e5e4; }
        td { padding: 12px 10px; border-bottom: 1px solid #f5f5f4; font-size: 12px; color: #44403c; }
        
        .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .badge-safe { background-color: #d1fae5; color: #065f46; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        
        .text-active { color: #2563eb; font-weight: bold; }
        .text-muted { color: #a8a29e; }
        .node-text { color: #065f46; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Pemantauan Hutan</h2>
        <p class="subtitle">Rekapitulasi data berkala dari seluruh perangkat IoT di lapangan.</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Waktu Data</th>
                <th>Node Alat</th>
                <th>Suhu (°C)</th>
                <th>Status Api</th>
                <th>Status Pompa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    {{-- PERBAIKAN: Format waktu dipisah menggunakan format penanggalan & format jam-menit-detik murni agar tidak mengunci kembar --}}
                    <td>
                        {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}, 
                        {{ $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
                    </td>
                    <td class="node-text">Node 01</td>
                    <td style="font-weight: 500;">{{ $log->suhu }} °C</td>
                    <td>
                        @if($log->sensor_api == 1)
                            <span class="badge badge-danger">KEBAKARAN</span>
                        @elseif($log->suhu >= 35)
                            <span class="badge badge-warning">WASPADA</span>
                        @else
                            <span class="badge badge-safe">AMAN</span>
                        @endif
                    </td>
                    <td>
                        @if($log->sensor_api == 1)
                            <span class="text-active">Aktif (Menyiram)</span>
                        @else
                            <span class="text-muted">Mati</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #a8a29e; padding: 40px;">
                        Belum ada rekapitulasi data berkala dari perangkat IoT di lapangan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
<script>
        // Otomatis membuka jendela cetak/simpan PDF saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
</body>
</html>