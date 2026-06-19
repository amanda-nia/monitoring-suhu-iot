<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EcoGuard IoT</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 flex items-center justify-center h-screen px-4">

    <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl w-full max-w-md border border-emerald-500/20">
        <div class="text-center mb-8">
            <span class="text-5xl inline-block">🌲</span>
            <h2 class="text-2xl font-bold text-emerald-950 mt-2">EcoGuard IoT</h2>
            <p class="text-sm text-emerald-700/80">Sistem Monitor Kebakaran Hutan Otomatis</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm mb-4 border border-red-200">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf <div>
                <label class="block text-emerald-950 text-sm font-semibold mb-1.5">Email Admin</label>
                <input type="email" 
                       name="email"
                       required
                       value="{{ old('email') }}"
                       placeholder="admin@ecoguard.com" 
                       class="w-full px-4 py-2.5 border border-emerald-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-transparent transition text-stone-800 bg-white">
            </div>
            
            <div>
                <label class="block text-emerald-950 text-sm font-semibold mb-1.5">Password</label>
                <input type="password" 
                       name="password"
                       required
                       placeholder="••••••••" 
                       class="w-full px-4 py-2.5 border border-emerald-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-transparent transition text-stone-800 bg-white">
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl shadow-lg shadow-emerald-600/30 transition transform active:scale-95 cursor-pointer text-center block">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-8 text-center text-xs text-emerald-800/60">
            &copy; 2026 EcoGuard Project. All rights reserved.
        </div>
    </div>

</body>
</html>