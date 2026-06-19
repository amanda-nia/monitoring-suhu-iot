<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoGuard IoT - Admin Panel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#0a0a0a] text-stone-200 min-h-screen font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-[#0e0e0e] border-r border-stone-900 p-6 flex flex-col justify-between hidden md:flex">
            <div>
                <div class="flex items-center gap-3 mb-8 p-3 rounded-xl bg-stone-900/40 border border-stone-800/30">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-black font-black text-lg shadow-lg shadow-emerald-500/20">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white tracking-wide uppercase">{{ Auth::user()->name }}</h3>
                        <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest mt-0.5">Admin Panel</p>
                    </div>
                </div>

                <nav class="space-y-1.5">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition {{ Request::is('dashboard') ? 'bg-emerald-950/60 text-emerald-400 border border-emerald-900/50' : 'text-stone-400 hover:bg-stone-900/50 hover:text-stone-200' }}">
                        <span class="text-base">📊</span> Dashboard
                    </a>
                    <a href="{{ route('logs') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition {{ Request::is('logs') ? 'bg-emerald-950/60 text-emerald-400 border border-emerald-900/50' : 'text-stone-400 hover:bg-stone-900/50 hover:text-stone-200' }}">
                        <span class="text-base">📜</span> Log Activity
                    </a>
                    <a href="{{ route('peta') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition {{ Request::is('peta') ? 'bg-emerald-950/60 text-emerald-400 border border-emerald-900/50' : 'text-stone-400 hover:bg-stone-900/50 hover:text-stone-200' }}">
                        <span class="text-base">📍</span> Map
                    </a>
                </nav>
            </div>

            <a href="{{ route('logout') }}" class="flex items-center justify-center gap-2 border border-stone-800 hover:border-red-900/50 hover:bg-red-950/20 text-stone-400 hover:text-red-400 px-4 py-3 rounded-xl text-xs font-bold tracking-widest uppercase transition">
                🚪 Logout
            </a>
        </aside>

        <main class="flex-1 overflow-y-auto bg-[#0a0a0a] p-6 md:p-8">
            @yield('content')
        </main>

    </div>

</body>
</html>