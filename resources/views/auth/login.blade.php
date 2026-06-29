<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — OptiStok Intelligence</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0f;
            color: #e2e8f0;
            overflow: hidden;
            min-height: 100vh;
        }

        /* Animated gradient background */
        .hero-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: radial-gradient(ellipse 80% 60% at 50% -20%, rgba(120,40,200,0.3), transparent),
                        radial-gradient(ellipse 60% 50% at 80% 50%, rgba(29,78,216,0.2), transparent),
                        radial-gradient(ellipse 50% 40% at 20% 80%, rgba(219,39,119,0.15), transparent),
                        #0a0a0f;
        }

        /* Grid pattern */
        .grid-pattern {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.03;
            background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), 
                        inset 0 0 0 1px rgba(255, 255, 255, 0.02);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .glass-card:hover {
            border-color: rgba(139, 92, 246, 0.2);
            box-shadow: 0 30px 60px rgba(139, 92, 246, 0.08), 
                        0 20px 50px rgba(0, 0, 0, 0.4);
        }

        /* Glow styling */
        .glow-input:focus {
            border-color: rgba(139, 92, 246, 0.6);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
            background: rgba(255, 255, 255, 0.05) !important;
        }

        /* Particles */
        .particles {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(168,85,247,0.4);
            border-radius: 50%;
            animation: floatUp var(--dur) linear infinite;
            left: var(--x);
            bottom: -10px;
            animation-delay: var(--delay);
        }
        @keyframes floatUp {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-110vh) scale(0); opacity: 0; }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen px-4">
    <div class="hero-bg"></div>
    <div class="grid-pattern"></div>

    <!-- Particles -->
    <div class="particles">
        @for($i = 0; $i < 15; $i++)
        <div class="particle" style="--x:{{ rand(0,100) }}%; --dur:{{ rand(10,25) }}s; --delay:{{ $i * 0.7 }}s; width:{{ rand(2,4) }}px; height:{{ rand(2,4) }}px;"></div>
        @endfor
    </div>

    <div class="relative z-10 w-full max-w-md">
        <!-- Back Button -->
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-300 transition-colors mb-6 group">
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>

        <!-- Login Card -->
        <div class="glass-card p-8 md:p-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-600 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-violet-600/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-white">OptiStok</h1>
                    <p class="text-[10px] text-violet-400 font-medium tracking-wider uppercase">Authentication Gate</p>
                </div>
            </div>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-white mb-2">Selamat Datang Kembali</h2>
                <p class="text-sm text-gray-400">Masuk untuk mengelola inventaris cerdas Anda.</p>
            </div>

            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-sm text-red-400 flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider" style="margin-bottom: 10px;">Username</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6b7280; pointer-events: none; display: flex; align-items: center;">
                            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </span>
                        <input type="text" name="username" required value="{{ old('username') }}" 
                               class="glow-input"
                               style="padding: 14px 16px 14px 44px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; width: 100%; color: #e2e8f0; font-size: 0.875rem; outline: none; transition: all 0.3s;"
                               placeholder="admin" autofocus>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider" style="margin-bottom: 10px;">Password</label>
                    <div style="position: relative;" x-data="{ show: false }">
                        <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6b7280; pointer-events: none; display: flex; align-items: center;">
                            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </span>
                        <input :type="show ? 'text' : 'password'" name="password" required
                               class="glow-input"
                               style="padding: 14px 44px 14px 44px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; width: 100%; color: #e2e8f0; font-size: 0.875rem; outline: none; transition: all 0.3s;"
                               placeholder="••••••••">
                        <button type="button" @click="show = !show" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #6b7280; display: flex; align-items: center; padding: 0;" onmouseover="this.style.color='#d1d5db'" onmouseout="this.style.color='#6b7280'">
                            <!-- eye icon -->
                            <svg x-show="!show" style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <!-- eye-off icon -->
                            <svg x-show="show" style="width: 18px; height: 18px; display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full py-3 px-4 bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-violet-600/25 hover:shadow-violet-600/40 hover:-translate-y-0.5 transition-all text-sm cursor-pointer mt-2">
                    Masuk
                </button>
            </form>
        </div>
        
        <p class="text-center mt-8 text-[11px] text-gray-600">&copy; {{ date('Y') }} OptiStok Intelligence &mdash; Proyek Penelitian Logika Fuzzy</p>
    </div>

    <!-- Import AlpineJS for the password toggle -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>