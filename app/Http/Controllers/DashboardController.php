<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\LogIot; 

class DashboardController extends Controller
{
    // 1. Menampilkan Halaman Utama / Dashboard
    public function index() 
    { 
        $logs = LogIot::latest('id')->take(10)->get()->reverse();
        $latestLog = LogIot::latest('id')->first();

        return view('admin.dashboard', compact('logs', 'latestLog')); 
    }
    
    // 2. Menampilkan Halaman Peta Digital
    public function peta() 
    { 
        $dataIot = LogIot::latest('id')->first();

        $lat = $dataIot ? $dataIot->latitude : -7.9213;
        $lng = $dataIot ? $dataIot->longitude : 112.5992;
        $status = $dataIot ? $dataIot->sensor_api : 0; 

        return view('admin.peta', compact('lat', 'lng', 'status')); 
    }
    
    // 3. Menampilkan Halaman Log Aktivitas Perangkat & Admin (Tema Gelap)
    public function logs() 
    { 
        $logs = LogIot::latest('id')->take(50)->get();
        return view('admin.logs', compact('logs')); 
    }
    
    // 4. Menampilkan Halaman Tabel Laporan berkala
    public function laporan() 
    { 
        $logs = LogIot::latest('id')->get();
        return view('admin.laporan', compact('logs')); 
    }
    
    // 5. Menampilkan Halaman Profil Administrator
    public function profil() 
    { 
        return view('admin.profil'); 
    }

    // 6. Mengunduh / Menghasilkan dokumen format PDF
    public function eksporPdf() 
    { 
        $logs = LogIot::latest('id')->get();
        return view('admin.laporan_pdf', compact('logs')); 
    }

    // =========================================================================
    // 7. ENDPOINT API UTAMA: LOGIKA SINKRONISASI POMPA OTOMATIS & MANUAL
    // =========================================================================
    public function apiSuhu()
    {
        // Mengambil data terakhir menggunakan Eloquent agar konsisten
        $dataIot = LogIot::latest('id')->first(); 

        // Ambil status kontrol manual pompa dari sistem cache (defaultnya 'OFF')
        $statusPompaSistem = Cache::get('status_pompa_manual', 'OFF');

        if ($dataIot) {
            $status = 'AMAN';
            
            // Logika Otomatis: Jika sensor mendeteksi bahaya api atau suhu ekstrem
            if ($dataIot->sensor_api == 1 || $dataIot->suhu > 40) {
                $status = 'BAHAYA';
                $statusPompaSistem = 'AKTIF'; // Override otomatis menyala demi keamanan
                Cache::put('status_pompa_manual', 'AKTIF', now()->addMinutes(5));
            } elseif ($dataIot->suhu >= 31 && $dataIot->suhu <= 40) {
                $status = 'WASPADA';
            }

            return response()->json([
                'suhu'       => (float)$dataIot->suhu,
                'sensor_api' => (int)$dataIot->sensor_api,
                'status'     => $status,
                'pompa'      => $statusPompaSistem, // Mengikuti status sistem (Bisa diklik manual)
                'waktu'      => Carbon::parse($dataIot->created_at)->timezone('Asia/Jakarta')->format('H:i:s'),
                'tanggal'    => Carbon::parse($dataIot->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y')
            ]);
        }

        return response()->json([
            'suhu'       => 26.0, 
            'sensor_api' => 0,
            'status'     => 'AMAN',
            'pompa'      => $statusPompaSistem,
            'waktu'      => Carbon::now()->timezone('Asia/Jakarta')->format('H:i:s'),
            'tanggal'    => Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y')
        ]);
    }

    // =========================================================================
    // MODUL BARU: MENANGKAP KLIK DARI DASHBOARD WEB & BERBAGI DATA KE ARDUINO
    // =========================================================================
    public function kontrolPompa(Request $request)
    {
        $request->validate([
            'pompa' => 'required|in:AKTIF,OFF'
        ]);

        // Simpan status ke cache agar permanen dan dapat diakses dari API mana saja
        Cache::put('status_pompa_manual', $request->pompa, now()->addDays(7));

        return response()->json([
            'success' => true,
            'message' => 'Perintah saklar pompa berhasil disimpan: ' . $request->pompa
        ]);
    }

    // =========================================================================
    // 8. ENDPOINT RECEIVER: ARDUINO/ESP32 MENGIRIM DATA SENSOR KE SINI
    // =========================================================================
    public function kirimDataIot(Request $request)
    {
        $rawSuhu = $request->input('suhu', 26.0);
        $suhuDesimal = (float)$rawSuhu; 
        
        $sensorApi = (int)$request->input('sensor_api', 0);
        $latitude = (float)$request->input('latitude', -7.9213);
        $longitude = (float)$request->input('longitude', 112.5992);

        try {
            // --- MENGGUNAKAN MODEL ELOQUENT AGAR VALIDASI STRUKTUR DAN NAMA TABEL VALID ---
            $log = new LogIot();
            $log->suhu = $suhuDesimal;
            $log->sensor_api = $sensorApi;
            $log->latitude = $latitude;
            $log->longitude = $longitude;
            $log->save(); 

            // Ambil status pompa saat ini untuk diperintahkan langsung ke hardware ESP32
            $perintahPompaAlat = Cache::get('status_pompa_manual', 'OFF');

            return response()->json([
                'success' => true,
                'message' => 'Data IoT Berhasil Masuk!',
                'pompa'   => $perintahPompaAlat 
            ], 200);

        } catch (\Exception $e) {
            // --- JIKA DATABASE ERROR, RETURN 500 AGAR TERDETEKSI DI SERIAL MONITOR ---
            return response()->json([
                'success'   => false,
                'message'   => 'Gagal menyimpan data ke database!',
                'pompa'     => Cache::get('status_pompa_manual', 'OFF'),
                'error_log' => $e->getMessage()
            ], 500); 
        }
    }
}