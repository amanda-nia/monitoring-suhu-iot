@extends('layouts.admin')

@section('content')
<div class="min-h-screen text-stone-300 p-2">
    
    {{-- HEADER SECTION --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Log Activity</h2>
            <p class="text-stone-500 text-xs mt-1">Riwayat rekaman suhu seluruh sensor</p>
        </div>
        <div>
            <a href="{{ route('laporan.pdf') }}" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition shadow-lg shadow-emerald-500/10">
                <span class="text-sm">📄</span> EXPORT PDF
            </a>
        </div>
    </div>

    {{-- CARD STATS SECTION --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        {{-- TOTAL RECORDS --}}
        <div class="bg-[#141416] border border-stone-800/60 rounded-2xl p-5 flex flex-col justify-between min-h-[110px]">
            <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider">Total Records</span>
            <div class="flex items-baseline gap-2 mt-2">
                <span class="text-3xl font-bold text-white">{{ number_format($logs->count() ?? 0) }}</span>
                <span class="text-[11px] text-emerald-500 font-medium">+12 Today</span>
            </div>
        </div>

        {{-- HIGHEST TEMP --}}
        <div class="bg-[#141416] border border-stone-800/60 rounded-2xl p-5 flex flex-col justify-between min-h-[110px]">
            <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider">Highest Temp</span>
            <div class="mt-2">
                <span class="text-3xl font-bold text-red-500">{{ $logs->max('suhu') ?? '0' }}°C</span>
            </div>
        </div>

        {{-- AVERAGE TEMP --}}
        <div class="bg-[#141416] border border-stone-800/60 rounded-2xl p-5 flex flex-col justify-between min-h-[110px]">
            <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider">Average Temp</span>
            <div class="mt-2">
                <span class="text-3xl font-bold text-emerald-400">{{ round($logs->avg('suhu'), 1) ?? '0' }}°C</span>
            </div>
        </div>
    </div>

    {{-- TABLE CONTAINER --}}
    <div class="bg-[#141416] border border-stone-800/60 rounded-2xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-800/80 text-[10px] font-bold text-stone-500 uppercase tracking-wider bg-[#18181c]/30">
                        <th class="py-4 px-6">Tanggal & Hari</th>
                        <th class="py-4 px-6">Waktu</th>
                        <th class="py-4 px-6">Suhu</th>
                        <th class="py-4 px-6">Status Api</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-800/50 text-xs">
                    @forelse($logs as $log)
                        <tr class="hover:bg-[#18181c]/40 transition duration-150">
                            {{-- TANGGAL & HARI --}}
                            <td class="py-4 px-6 text-stone-300 font-medium">
                                {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d/m/Y l') }}
                            </td>
                            
                            {{-- WAKTU --}}
                            <td class="py-4 px-6 text-stone-400 font-mono">
                                {{ $log->created_at->timezone('Asia/Jakarta')->format('H:i:s') }}
                            </td>
                            
                            {{-- SUHU DENGAN KONDISI WARNA INDIKATOR (FIXED @elseif) --}}
                            <td class="py-4 px-6 font-bold">
                                @if($log->sensor_api == 1)
                                    <span class="text-red-500">{{ $log->suhu }}°C</span>
                                @elseif($log->suhu >= 35)
                                    <span class="text-amber-500">{{ $log->suhu }}°C</span>
                                @else
                                    <span class="text-white">{{ $log->suhu }}°C</span>
                                @endif
                            </td>
                            
                            {{-- STATUS API BADGE (FIXED @elseif) --}}
                            <td class="py-4 px-6">
                                @if($log->sensor_api == 1)
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase tracking-wider bg-red-950/80 text-red-400 border border-red-900/60 px-2.5 py-1 rounded-full">
                                        <span class="w-1 h-1 rounded-full bg-red-400"></span> 🔥 Bahaya
                                    </span>
                                @elseif($log->suhu >= 35)
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase tracking-wider bg-amber-950/80 text-amber-400 border border-amber-900/60 px-2.5 py-1 rounded-full">
                                        <span class="w-1 h-1 rounded-full bg-amber-400"></span> ⚠️ Waspada
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase tracking-wider bg-emerald-950/60 text-emerald-400 border border-emerald-900/40 px-2.5 py-1 rounded-full">
                                        <span class="w-1 h-1 rounded-full bg-emerald-400"></span>  Aman
                                    </span>
                                @endif
                            </td>
                            
                            {{-- AKSI BUTTON (TIGA TITIK) --}}
                            <td class="py-4 px-6 text-center">
                                <button class="text-stone-600 hover:text-stone-300 transition p-1 rounded-lg hover:bg-stone-800/40">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        {{-- JIKA DATA KOSONG --}}
                        <tr>
                            <td colspan="5" class="py-12 text-center text-stone-500">
                                <span class="block text-xl mb-2">📡</span>
                                Belum ada riwayat perekaman data sensor dari perangkat keras.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection