@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-white tracking-wide">Peta Digital Titik Api</h2>
    <p class="text-stone-400 text-sm mt-1">Lokasi sebaran sensor IoT di area UB Forest secara geografis.</p>
</div>

<div class="bg-[#141414] p-4 rounded-2xl shadow-xl border border-stone-800/60">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <div id="map" class="h-[520px] w-full rounded-xl z-0"></div>
</div>

<style>
    .leaflet-popup-content-wrapper {
        background: #1e1e1e !important;
        color: #e7e5e4 !important;
        border: 1px solid #2e2e2e;
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5) !important;
    }
    .leaflet-popup-tip {
        background: #1e1e1e !important;
    }
    .leaflet-container a.leaflet-popup-close-button {
        color: #a8a29e !important;
        padding: 8px 8px 0 0 !important;
    }
    /* Efek animasi berkedip (pulsing) khusus saat terdeteksi kebakaran */
    @keyframes pulse-red {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.6; }
        100% { transform: scale(1); opacity: 1; }
    }
    .fire-pulse {
        animation: pulse-red 1.5s infinite ease-in-out;
    }
</style>

<script>
    // 1. Ambil data dari database melalui variabel controller Laravel
    // Jika GPS belum dapat sinyal (null/0), fallback otomatis ke titik tengah UB Forest (-7.825227, 112.584348)
    const rawLat = {{ $latestLog->latitude ?? 0 }};
    const rawLng = {{ $latestLog->longitude ?? 0 }};
    
    const lat = (rawLat === 0) ? -7.825227 : rawLat;
    const lng = (rawLng === 0) ? 112.584348 : rawLng;
    
    const statusApi = {{ $latestLog->sensor_api ?? 0 }}; // 1 = Kebakaran, 0 = Aman
    const suhu = "{{ $latestLog->suhu ?? '26.0' }}°C";

    // 2. Inisialisasi peta ke lokasi koordinat aktif
    const map = L.map('map').setView([lat, lng], 15);

    // 3. Tile Layer Dark Mode
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 20,
        attribution: '© OpenStreetMap contributors © CARTO'
    }).addTo(map);

    // 4. LOGIKA PENENTUAN WARNA TITIK MARKER (Merah jika Api, Hijau jika Aman)
    let markerColor = '#10b981'; // Default Hijau (Emerald-500)
    let markerClass = '';
    let statusText = '<span class="text-emerald-400 font-bold bg-emerald-950/50 px-1.5 py-0.5 rounded border border-emerald-900/40">Aman</span>';

    if (statusApi === 1) {
        markerColor = '#ef4444'; // Merah (Red-500) jika kebakaran
        markerClass = 'fire-pulse';
        statusText = '<span class="text-red-400 font-bold bg-red-950/50 px-1.5 py-0.5 rounded border border-red-900/40">🔥 Kebakaran</span>';
    }

    // 5. Menggunakan CircleMarker agar bentuknya bulatan modern cyberpunk (bukan pin ikon jadul)
    const iotMarker = L.circleMarker([lat, lng], {
        radius: 12,                  // Ukuran bulatan titik
        fillColor: markerColor,
        color: markerColor,          // Warna garis tepi
        weight: 3,
        opacity: 0.8,
        fillOpacity: 0.4,
        className: markerClass       // Masukkan efek berkedip kalau status api
    }).addTo(map);
    
    // 6. Desain Popup Konten Dinamis
    iotMarker.bindPopup(`
        <div class="p-1 font-sans">
            <h3 class="font-bold ${statusApi === 1 ? 'text-red-400' : 'text-emerald-400'} text-sm mb-1">Node Sensor 01 - UB Forest</h3>
            <div class="space-y-1 text-xs text-stone-300 mt-2">
                <p>Status: ${statusText}</p>
                <p class="mt-1">Suhu Udara: <span class="font-mono text-white font-bold">${suhu}</span></p>
                <p>Koordinat: <span class="font-mono text-stone-500">${lat.toFixed(6)}, ${lng.toFixed(6)}</span></p>
            </div>
        </div>
    `).openPopup();
</script>
@endsection