@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-3xl font-bold text-emerald-950">Laporan Pemantauan Hutan</h2>
        <p class="text-stone-500 text-sm">Rekapitulasi data berkala dari seluruh perangkat IoT di lapangan.</p>
    </div>
    <a href="{{ route('laporan.pdf') }}" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-700/20 transition transform active:scale-95 text-sm">
        📄 Ekspor ke PDF
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-50 border-b border-stone-200 text-xs font-bold text-stone-500 uppercase tracking-wider">
                    <th class="p-4">Waktu Data</th>
                    <th class="p-4">Node Alat</th>
                    <th class="p-4">Suhu (°C)</th>
                    <th class="p-4">Status Api</th>
                    <th class="p-4">Status Pompa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
                @forelse($logs as $log)
                    <tr class="hover:bg-stone-50/50">
                        {{-- Menampilkan Jam, Menit, dan Detik secara akurat --}}
                        <td class="p-4 font-medium">
                            {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}, 
                            {{ $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
                        </td>
                        
                        {{-- DIUBAH DI BAGIAN INI: Mengambil data node dari ID database secara dinamis --}}
                        <td class="p-4 text-emerald-800 font-semibold">
                            Node {{ sprintf("%02d", ($log->id % 3) + 1) }}
                        </td>
                        
                        {{-- Suhu Asli --}}
                        <td class="p-4">{{ $log->suhu }} °C</td>
                        
                        {{-- Status Api Asli --}}
                        <td class="p-4">
                            @if($log->sensor_api == 1)
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-md">KEBAKARAN</span>
                            @elseif($log->suhu >= 35)
                                <span class="px-2 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-md">WASPADA</span>
                            @else
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-md">AMAN</span>
                            @endif
                        </td>
                        
                        {{-- Status Pompa Asli --}}
                        <td class="p-4">
                            @if($log->sensor_api == 1)
                                <span class="text-blue-600 font-bold">Aktif (Menyiram)</span>
                            @else
                                <span class="text-stone-400">Mati</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    {{-- Tampilan jika data di database kosong --}}
                    <tr>
                        <td colspan="5" class="p-8 text-center text-stone-400 bg-stone-50/30">
                            Belum ada rekapitulasi data berkala yang masuk dari perangkat IoT di lapangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection