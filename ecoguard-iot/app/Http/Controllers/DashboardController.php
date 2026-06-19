<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\LogIot; // Memakai model LogIot yang valid sesuai folder Anda

class DashboardController extends Controller
{
    // 1. Menampilkan Halaman Utama / Dashboard (DIPERBAIKI: Mengambil data untuk Grafik & Ringkasan)
    public function index() 
    { 
        // Mengambil 10 data terbaru untuk keperluan grafik linear dinamis di dashboard
        $logs = LogIot::latest('id')->take(10)->get()->reverse();
        
        // Mengambil 1 data paling terakhir untuk kotak indikator suhu saat ini
        $latestLog = LogIot::latest('id')->first();

        return view('admin.dashboard', compact('logs', 'latestLog')); 
    }
    
    // 2. Menampilkan Halaman Peta Digital
    public function peta() 
    { 
        // Ambil 1 data koordinat paling terbaru dari database
        $dataIot = LogIot::latest('id')->first();

        // Jika database masih kosong, gunakan koordinat default hutan Malang
        $lat = $dataIot ? $dataIot->latitude : -7.9213;
        $lng = $dataIot ? $dataIot->longitude : 112.5992;
        $status = $dataIot ? $dataIot->sensor_api : 0; 

        return view('admin.peta', compact('lat', 'lng', 'status')); 
    }
    
    // 3. Menampilkan Halaman Log Aktivitas Perangkat & Admin (Tema Gelap)
    public function logs() 
    { 
        // Mengambil 50 data log aktivitas sensor terbaru dari database
        $logs = LogIot::latest('id')->take(50)->get();

        // Mengirimkan variabel $logs ke file resources/views/admin/logs.blade.php
        return view('admin.logs', compact('logs')); 
    }
    
    // 4. Menampilkan Halaman Tabel Laporan berkala (DIPERBAIKI: Mengirim Data Nyata ke Tabel Terang)
    public function laporan() 
    { 
        // Mengambil seluruh data rekaman dari database agar tabel tidak statis lagi
        $logs = LogIot::latest('id')->get();

        return view('admin.laporan', compact('logs')); 
    }
    
    // 5. Menampilkan Halaman Profil Administrator
    public function profil() 
    { 
        return view('admin.profil'); 
    }

    // 6. Mengunduh / Menghasilkan dokumen format PDF (DIPERBAIKI: Solusi Mengatasi Error 500)
    public function eksporPdf() 
    { 
        // Mengambil seluruh data dari database untuk dioper ke kertas cetak PDF
        $logs = LogIot::latest('id')->get();

        return view('admin.laporan_pdf', compact('logs')); 
    }

    // 7. Endpoint API Utama yang dipanggil oleh JavaScript Dashboard
    public function apiSuhu()
    {
        $dataIot = LogIot::latest('id')->first(); 

        if ($dataIot) {
            $status = 'AMAN';
            if ($dataIot->sensor_api == 1 || $dataIot->suhu > 40) {
                $status = 'BAHAYA';
            } elseif ($dataIot->suhu >= 31 && $dataIot->suhu <= 40) {
                $status = 'WASPADA';
            }

            return response()->json([
                'suhu'       => (float)$dataIot->suhu,
                'sensor_api' => (int)$dataIot->sensor_api,
                'status'     => $status,
                'pompa'      => ($dataIot->sensor_api == 1 || $dataIot->suhu > 40) ? 'AKTIF' : 'OFF',
                'waktu'      => Carbon::parse($dataIot->created_at)->timezone('Asia/Jakarta')->format('H:i:s'),
                'tanggal'    => Carbon::parse($dataIot->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y')
            ]);
        }

        return response()->json([
            'suhu'       => 26.0,
            'sensor_api' => 0,
            'status'     => 'AMAN',
            'pompa'      => 'OFF',
            'waktu'      => Carbon::now()->timezone('Asia/Jakarta')->format('H:i:s'),
            'tanggal'    => Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y')
        ]);
    }

    // =========================================================================
    // 8. ENDPOINT API UNTUK MENERIMA KIRIMAN DATA DARI ESP32 
    // =========================================================================
    public function kirimDataIot(Request $request)
    {
        $request->validate([
            'suhu'       => 'required',
            'sensor_api' => 'required',
            'latitude'   => 'required',
            'longitude'  => 'required',
        ]);

        try {
            // Panggil langsung nama modelnya secara bersih
            $log = LogIot::create([
                'suhu'       => (float)$request->suhu,
                'sensor_api' => (int)$request->sensor_api,
                'latitude'   => (float)$request->latitude,
                'longitude'  => (float)$request->longitude,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data IoT Berhasil Disimpan ke Database EcoGuard!',
                'data'    => $log
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan ke database.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}