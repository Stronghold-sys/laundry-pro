<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Login - Laundry Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: radial-gradient(circle at top right, #1E6FDB, #0f172a);
            min-height: screen;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        h1 { font-family: 'Plus Jakarta Sans', sans-serif; }
        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #1E6FDB;
            box-shadow: 0 0 20px rgba(30, 111, 219, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center p-6 min-h-screen">
    <div class="w-full max-w-md animate__animated animate__zoomIn">
        <div class="glass rounded-[3rem] p-10 md:p-12 shadow-2xl relative overflow-hidden">
            <!-- Decorative Light -->
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-primary/20 rounded-full blur-3xl"></div>
            
            <div class="text-center relative z-10">
                <div class="w-20 h-20 bg-primary rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-primary/50 rotate-12 animate__animated animate__pulse animate__infinite">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tighter mb-2">LAUNDRY PRO</h1>
                <p class="text-slate-400 text-sm font-medium mb-10">Executive Administration Access</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-6 relative z-10">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Identity Access</label>
                    <input type="email" name="email" required class="input-glass w-full px-6 py-4 rounded-2xl outline-none transition duration-300 font-medium placeholder:text-slate-600" placeholder="admin@laundry.com">
                    @error('email') <p class="text-red-400 text-xs mt-2 ml-1 font-bold">{{ $message }}</p> @enderror
                </div>
                
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Security Key</label>
                    <input type="password" name="password" required class="input-glass w-full px-6 py-4 rounded-2xl outline-none transition duration-300 font-medium placeholder:text-slate-600" placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-700 bg-slate-800 text-primary focus:ring-primary">
                        <span class="text-xs text-slate-400 group-hover:text-white transition">Keep me logged in</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-bold text-lg shadow-2xl shadow-primary/30 hover:bg-blue-500 transition-all transform hover:-translate-y-1 active:scale-95 duration-300">
                    Authorize Access
                </button>
            </form>

            <div class="mt-10 text-center relative z-10">
                <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-primary transition-all font-bold tracking-widest flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    BACK TO TERMINAL
                </a>
            </div>
        </div>
        
        <p class="text-center mt-8 text-slate-600 text-[10px] font-bold uppercase tracking-[0.3em]">Encrypted System v2.0</p>
    </div>
</body>
</html>
