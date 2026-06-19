@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-bold text-white tracking-wide">Main Dashboard</h2>
        <p class="text-stone-400 text-sm mt-1">Sistem Monitoring Suhu Real-time</p>
    </div>
    
    <div class="bg-[#1e1e1e] border border-stone-800/80 rounded-2xl px-6 py-4 flex items-center gap-4 shadow-xl">
        <div>
            <p class="text-[10px] text-stone-500 uppercase font-bold tracking-widest mb-0.5">Temperature</p>
            <h3 class="text-2xl font-black text-emerald-400"><span id="live-suhu-box">26.0</span><span class="text-lg font-normal">°C</span></h3>
        </div>
        <span class="w-3 h-3 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/50 animate-pulse"></span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-[#141414] border border-stone-800/60 p-6 rounded-2xl shadow-xl flex flex-col justify-between">
        <div class="flex items-center justify-between mb-6">
            <h4 class="text-sm font-bold text-white tracking-wide">Analisis Fluktuasi</h4>
            <span class="text-xs bg-emerald-950/80 text-emerald-400 border border-emerald-900/50 px-3 py-1 rounded-full flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Sensor Active
            </span>
        </div>
        <div class="h-64 w-full">
            <canvas id="demoChart"></canvas>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-[#141414] border border-stone-800/60 p-6 rounded-2xl shadow-xl">
            <h4 class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-4">Status</h4>
            <div class="space-y-3.5">
                <div id="status-aman" class="flex items-center justify-between p-2.5 rounded-xl border border-transparent transition duration-300">
                    <span class="flex items-center gap-2.5 text-sm text-stone-300">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aman
                    </span>
                    <span class="text-xs text-stone-500 font-mono bg-stone-900/80 px-2 py-0.5 rounded border border-stone-800/40">20°C - 30°C</span>
                </div>
                <div id="status-waspada" class="flex items-center justify-between p-2.5 rounded-xl border border-transparent transition duration-300">
                    <span class="flex items-center gap-2.5 text-sm text-stone-400">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Waspada
                    </span>
                    <span class="text-xs text-stone-600 font-mono">31°C - 40°C</span>
                </div>
                <div id="status-bahaya" class="flex items-center justify-between p-2.5 rounded-xl border border-transparent transition duration-300">
                    <span class="flex items-center gap-2.5 text-sm text-stone-400">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Bahaya
                    </span>
                    <span class="text-xs text-stone-600 font-mono">> 40°C / Api 🔥</span>
                </div>
            </div>
        </div>

        <div class="bg-[#141414] border border-stone-800/60 p-6 rounded-2xl shadow-xl">
            <h4 class="text-xs font-bold text-stone-400 uppercase tracking-widest text-center mb-4">Power Control</h4>
            <div class="bg-black/40 p-1.5 rounded-xl border border-stone-800 flex items-center justify-between gap-2">
                <button id="btn-on" class="w-1/2 bg-transparent text-stone-700 font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg transition duration-300">
                    ON
                </button>
                <button id="btn-off" class="w-1/2 bg-stone-800 text-stone-400 font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg border border-stone-700/50 transition duration-300">
                    OFF
                </button>
            </div>
        </div>
    </div>
</div>

<div class="bg-[#141414] border border-stone-800/60 rounded-2xl shadow-xl overflow-hidden">
    <div class="p-5 border-b border-stone-800 flex items-center gap-2">
        <span class="text-base">🔄</span>
        <h4 class="text-sm font-bold text-white tracking-wide">Riwayat Terbaru <span class="text-xs font-normal text-stone-500 ml-1.5">(Data Real-time)</span></h4>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-stone-800 text-[10px] font-bold text-stone-500 uppercase tracking-widest">
                    <th class="p-4 pl-6">Waktu</th>
                    <th class="p-4">Suhu</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 pr-6 text-right">Power</th>
                </tr>
            </thead>
            <tbody id="live-table-body" class="divide-y divide-stone-900 font-medium text-stone-300">
            </tbody>
        </table>
    </div>
</div>

<script>
    const ctx = document.getElementById('demoChart').getContext('2d');
    
    const gradient = ctx.createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
    gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    const demoChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [], 
            datasets: [{
                label: 'Suhu (°C)',
                data: [], 
                borderColor: '#10b981', 
                borderWidth: 3,
                pointBackgroundColor: '#10b981',
                pointHoverRadius: 6,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4 
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.03)' },
                    ticks: { color: '#78716c', font: { size: 10 } }
                },
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.03)' },
                    ticks: { color: '#78716c', font: { size: 10 } },
                    min: 0,   
                    max: 60  
                }
            }
        }
    });

    // --- PERBAIKAN UTAMA PADA STRUKTUR JAVASCRIPT FETCH ---
    function fetchIotRealtime() {
        // Menggunakan path URL relatif '/api/suhu' agar aman dari kendala caching route name bawaan Laravel
        fetch("/api/suhu")
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error! Status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                // Pengaman jika response kosong atau struktur tidak sesuai
                if (!data || data.suhu === undefined) return;

                // 1. Update kotak nilai suhu utama
                document.getElementById('live-suhu-box').innerText = Number(data.suhu).toFixed(1);

                // 2. Update status lampu indikator (Aman / Waspada / Bahaya)
                const boxAman = document.getElementById('status-aman');
                const boxWaspada = document.getElementById('status-waspada');
                const boxBahaya = document.getElementById('status-bahaya');

                boxAman.className = "flex items-center justify-between p-2.5 rounded-xl bg-[#1a1a1a]/20 opacity-30 transition duration-300";
                boxWaspada.className = "flex items-center justify-between p-2.5 rounded-xl bg-[#1a1a1a]/20 opacity-30 transition duration-300";
                boxBahaya.className = "flex items-center justify-between p-2.5 rounded-xl bg-[#1a1a1a]/20 opacity-30 transition duration-300";

                // Menyelaraskan teks huruf kapital dengan keluaran dari DashboardController::apiSuhu
                if (data.status === 'AMAN') {
                    boxAman.className = "flex items-center justify-between p-2.5 rounded-xl bg-emerald-950/40 border border-emerald-900/50 text-emerald-400 opacity-100 shadow-lg shadow-emerald-950/20 transition duration-300";
                } else if (data.status === 'WASPADA') {
                    boxWaspada.className = "flex items-center justify-between p-2.5 rounded-xl bg-amber-950/40 border border-amber-900/50 text-amber-400 opacity-100 shadow-lg shadow-amber-950/20 transition duration-300";
                } else if (data.status === 'BAHAYA') {
                    boxBahaya.className = "flex items-center justify-between p-2.5 rounded-xl bg-rose-950/40 border border-rose-900/50 text-rose-400 opacity-100 shadow-lg shadow-rose-950/20 animate-pulse transition duration-300";
                }

                // 3. Sinkronisasi visual tombol saklar relay pompa (AKTIF / OFF)
                const btnOn = document.getElementById('btn-on');
                const btnOff = document.getElementById('btn-off');

                if (data.pompa === 'AKTIF') {
                    btnOn.className = "w-1/2 bg-emerald-600 text-black font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg shadow-lg shadow-emerald-600/30 transition duration-300";
                    btnOff.className = "w-1/2 bg-transparent text-stone-700 font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg transition duration-300";
                } else {
                    btnOn.className = "w-1/2 bg-transparent text-stone-700 font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg transition duration-300";
                    btnOff.className = "w-1/2 bg-stone-800 text-stone-400 font-extrabold text-xs uppercase tracking-widest py-3 rounded-lg border border-stone-700/50 transition duration-300";
                }

                // 4. Update Chart dan append baris baru ke tabel jika mendeteksi data timestamp baru
                let labels = demoChart.data.labels;
                let dataSuhu = demoChart.data.datasets[0].data;

                if (labels.length === 0 || labels[labels.length - 1] !== data.waktu) {
                    
                    if (labels.length >= 7) {
                        labels.shift();
                        dataSuhu.shift();
                    }

                    labels.push(data.waktu);
                    dataSuhu.push(data.suhu);
                    demoChart.update();
                    
                    const tableBody = document.getElementById('live-table-body');
                    
                    let statusBadge = '';
                    if(data.status === 'AMAN') statusBadge = `<span class="bg-emerald-950/80 text-emerald-400 border border-emerald-900/50 px-2.5 py-0.5 rounded-full font-bold text-[10px]">AMAN</span>`;
                    if(data.status === 'WASPADA') statusBadge = `<span class="bg-amber-950/80 text-amber-400 border border-amber-900/50 px-2.5 py-0.5 rounded-full font-bold text-[10px]">WASPADA</span>`;
                    if(data.status === 'BAHAYA') statusBadge = `<span class="bg-rose-950/80 text-rose-400 border border-rose-900/50 px-2.5 py-0.5 rounded-full font-bold text-[10px]">BAHAYA ${data.sensor_api ? '🔥' : ''}</span>`;

                    let pompaText = data.pompa === 'AKTIF' ? `<span class="text-emerald-400 font-bold tracking-wider animate-pulse">AKTIF</span>` : `<span class="text-stone-600 font-bold tracking-wider">OFF</span>`;

                    let barisBaru = `
                        <tr class="hover:bg-stone-900/30 transition duration-300 border-b border-stone-900/50">
                            <td class="p-4 pl-6 text-stone-500 font-mono">${data.waktu}</td>
                            <td class="p-4 ${data.status === 'BAHAYA' ? 'text-rose-500 font-bold' : 'text-stone-300'}">${Number(data.suhu).toFixed(1)}°C</td>
                            <td class="p-4">${statusBadge}</td>
                            <td class="p-4 pr-6 text-right">${pompaText}</td>
                        </tr>
                    `;

                    tableBody.insertAdjacentHTML('afterbegin', barisBaru);

                    // Batasi jumlah baris riwayat di tabel agar tidak memanjang ke bawah (Maksimal 5 baris data)
                    if (tableBody.children.length > 5) {
                        tableBody.lastElementChild.remove();
                    }
                }
            })
            .catch(error => console.error('Gagal memuat data sinkronisasi IoT:', error));
    }

    // Eksekusi langsung saat pertama kali halaman dimuat oleh browser
    fetchIotRealtime();

    // Jalankan pooling data setiap 3 detik sekali
    setInterval(fetchIotRealtime, 3000);
</script>
@endsection