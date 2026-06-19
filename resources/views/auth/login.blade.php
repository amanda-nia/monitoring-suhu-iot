<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - EcoGuard IoT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#2D4030] h-screen w-screen overflow-hidden flex m-0 p-0 font-sans">

    <div class="w-1/2 h-full hidden md:block">
        <img src="{{ asset('storage/forest.jpg') }}" alt="Forest" class="w-full h-full object-cover">
    </div>

    <div class="w-full md:w-1/2 h-full flex items-center justify-center bg-[#2D4030] px-6">
        
        <div class="bg-[#3D5240] p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-[#4D6350]/30 flex flex-col items-center">
            
            <div class="flex flex-col items-center space-y-2 mb-8">
                <span class="bg-[#1C241E] text-white font-medium px-6 py-1.5 rounded-full text-sm shadow-inner">
                    Login
                </span>
                <span class="bg-[#8A9A86]/40 text-[#D1DCD0] font-medium px-5 py-1 rounded-full text-xs tracking-wide">
                    Petugas
                </span>
            </div>

            @if($errors->any())
                <div class="w-full bg-red-900/40 text-red-200 p-3 rounded-xl text-sm mb-4 border border-red-500/30 text-center">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="w-full space-y-5">
                @csrf 
                
                <div class="space-y-1.5">
                    <label class="block text-[#D1DCD0] text-sm font-medium pl-1">Email</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-[#A1B2A1]">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="email" 
                               name="email"
                               required
                               value="{{ old('email') }}"
                               placeholder="Masukkan email" 
                               class="w-full pl-11 pr-4 py-3 bg-[#536856] border border-[#647C67]/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00B074]/50 focus:border-transparent transition text-white placeholder-[#A1B2A1]/70 shadow-inner text-sm">
                    </div>
                </div>
                
                <div class="space-y-1.5">
                    <label class="block text-[#D1DCD0] text-sm font-medium pl-1">Password</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-[#A1B2A1]">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" 
                               name="password"
                               required
                               placeholder="Masukkan password" 
                               class="w-full pl-11 pr-12 py-3 bg-[#536856] border border-[#647C67]/50 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00B074]/50 focus:border-transparent transition text-white placeholder-[#A1B2A1]/70 shadow-inner text-sm">
                        <button type="button" class="absolute right-4 text-[#A1B2A1] hover:text-white transition">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-[#00B074] hover:bg-[#009662] text-white font-semibold py-3 rounded-full shadow-lg shadow-[#00B074]/20 transition transform active:scale-[0.98] cursor-pointer text-center block text-sm tracking-wide">
                        Login
                    </button>
                </div>
            </form>

            <div class="mt-8 flex flex-col items-center space-y-2 text-center">
                <div class="flex items-center space-x-1.5 text-[#00FF9D] font-medium text-xs bg-[#243326]/60 px-4 py-1.5 rounded-full">
                    <span>🌡️</span>
                    <span>Suhu saat ini: 26°C • Aman</span>
                </div>
                <p class="text-[11px] text-[#A1B2A1]/60 tracking-wider uppercase font-medium pt-1">
                    Forest Monitoring System
                </p>
            </div>

        </div>
    </div>

</body>
</html>