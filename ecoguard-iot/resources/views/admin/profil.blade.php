@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-emerald-950">Profil Pengguna</h2>
    <p class="text-stone-500 text-sm">Manajemen informasi akun administrator EcoGuard.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-200/60 text-center flex flex-col items-center">
        <div class="w-24 h-24 bg-emerald-100 text-emerald-800 text-3xl font-bold rounded-full flex items-center justify-center border-4 border-emerald-50 mb-4">
            A
        </div>
        <h3 class="text-xl font-bold text-stone-800">{{ Auth::user()->name ?? 'Admin EcoGuard' }}</h3>
        <p class="text-xs bg-emerald-100 text-emerald-800 font-semibold px-3 py-1 rounded-full mt-1.5 uppercase tracking-wider">Super Administrator</p>
        
        <div class="w-full border-t border-stone-100 my-4 pt-4 text-left space-y-2 text-xs text-stone-500">
            <p><strong>Terdaftar sejak:</strong> 2026</p>
            <p><strong>Akses Sistem:</strong> Penuh (Read/Write)</p>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-stone-200/60">
        <h4 class="text-md font-bold text-emerald-950 mb-4 pb-2 border-b border-stone-100">Detail Informasi Akun</h4>
        
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-1">Nama Lengkap</label>
                <input type="text" readonly value="{{ Auth::user()->name ?? 'Admin EcoGuard' }}" class="w-full px-4 py-2 bg-stone-50 border border-stone-200 rounded-xl text-stone-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-1">Alamat Email</label>
                <input type="email" readonly value="{{ Auth::user()->email ?? 'admin@ecoguard.com' }}" class="w-full px-4 py-2 bg-stone-50 border border-stone-200 rounded-xl text-stone-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-1">Status Perangkat Terhubung</label>
                <div class="p-3 bg-emerald-50/50 text-emerald-800 border border-emerald-100 rounded-xl text-sm font-medium">
                    🟢 Semua sistem API IoT dikonfigurasi dengan enkripsi token aktif.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection