<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OptiStok Intelligence</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body{font-family:'Inter',sans-serif;background:#0a0a0f;color:#e2e8f0;}

        /* Dark Glass Card */
        .dark-card{background:rgba(255,255,255,0.03);border-radius:20px;border:1px solid rgba(255,255,255,0.06);
            transition:all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);backdrop-filter:blur(12px);}
        .dark-card:hover{border-color:rgba(139,92,246,0.2);box-shadow:0 0 30px rgba(139,92,246,0.08);}

        /* Kinetic Card (lifts on hover) */
        .kinetic-card{background:rgba(255,255,255,0.03);border-radius:20px;border:1px solid rgba(255,255,255,0.06);
            transition:all 0.4s cubic-bezier(0.175,0.885,0.32,1.275);backdrop-filter:blur(12px);}
        .kinetic-card:hover{transform:translateY(-6px);border-color:rgba(139,92,246,0.3);
            box-shadow:0 20px 40px rgba(0,0,0,0.4),0 0 40px rgba(139,92,246,0.1);}

        /* Input */
        .input-dark{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:12px;
            padding:0.7rem 1rem;width:100%;color:#e2e8f0;outline:none;transition:all 0.3s;font-size:0.9rem;}
        .input-dark:focus{border-color:rgba(139,92,246,0.6);box-shadow:0 0 0 3px rgba(139,92,246,0.15);background:rgba(255,255,255,0.08);}
        .input-dark::placeholder{color:rgba(148,163,184,0.4);}
        select.input-dark option { background-color: #0f172a; color: #e2e8f0; }

        /* Buttons */
        .btn-glow{background:linear-gradient(135deg,#7c3aed,#2563eb);color:#fff;border-radius:12px;padding:0.6rem 1.5rem;
            font-weight:600;display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;
            box-shadow:0 4px 15px rgba(124,58,237,0.3);transition:all 0.3s;border:none;cursor:pointer;}
        .btn-glow:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(124,58,237,0.5);}
        .btn-ghost{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:12px;
            padding:0.6rem 1.5rem;font-weight:500;color:#94a3b8;display:inline-flex;align-items:center;justify-content:center;
            transition:all 0.3s;cursor:pointer;}
        .btn-ghost:hover{background:rgba(255,255,255,0.08);color:#e2e8f0;border-color:rgba(255,255,255,0.15);}

        /* Sidebar */
        .sidebar-link{display:flex;align-items:center;gap:0.75rem;padding:0.75rem 1rem;border-radius:12px;
            color:#64748b;font-weight:500;transition:all 0.3s;position:relative;overflow:hidden;}
        .sidebar-link:hover{color:#c4b5fd;background:rgba(139,92,246,0.08);}
        .sidebar-link.active{color:#fff;background:linear-gradient(135deg,rgba(124,58,237,0.3),rgba(37,99,235,0.2));
            border:1px solid rgba(139,92,246,0.2);box-shadow:0 0 20px rgba(139,92,246,0.1);}
        .sidebar-link.active svg{color:#a78bfa;}

        /* Table */
        .dark-table th{background:rgba(255,255,255,0.03);color:#64748b;font-size:0.7rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;}
        .dark-table td{border-top:1px solid rgba(255,255,255,0.04);color:#cbd5e1;}
        .dark-table tbody tr{transition:background 0.2s;}
        .dark-table tbody tr:hover{background:rgba(139,92,246,0.05);}

        /* Scrollbar */
        ::-webkit-scrollbar{width:6px;height:6px;}
        ::-webkit-scrollbar-track{background:transparent;}
        ::-webkit-scrollbar-thumb{background:rgba(139,92,246,0.3);border-radius:3px;}
    </style>
</head>
<body class="flex h-screen overflow-hidden antialiased">

    <!-- Subtle background gradient -->
    <div class="fixed inset-0 z-0" style="background:radial-gradient(ellipse 70% 50% at 70% 0%,rgba(120,40,200,0.1),transparent),radial-gradient(ellipse 50% 40% at 0% 100%,rgba(29,78,216,0.08),transparent);"></div>

    <!-- Sidebar -->
    <aside class="w-72 hidden md:flex flex-col h-full z-20 relative border-r border-white/[0.04]" style="background:rgba(10,10,20,0.9);backdrop-filter:blur(20px);">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-white/[0.04]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-violet-600/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-white">OptiStok</h1>
                    <p class="text-[10px] text-violet-400 font-medium tracking-wider uppercase">Intelligence Engine</p>
                </div>
            </div>
        </div>
        
        <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-1">
            <p class="px-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest mb-3">Ringkasan</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>
            
            <p class="px-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest mt-8 mb-3">Transaksi</p>
            <a href="{{ route('kasir.index') }}" class="sidebar-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Kasir (POS)
            </a>

            <p class="px-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest mt-8 mb-3">Basis Data</p>
            <a href="{{ route('barang.index') }}" class="sidebar-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Master Barang
            </a>
            <a href="{{ route('penjualan.index') }}" class="sidebar-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Penjualan
            </a>
            
            <p class="px-3 text-[10px] font-bold text-gray-600 uppercase tracking-widest mt-8 mb-3">Kecerdasan</p>
            <a href="{{ route('fuzzy.index') }}" class="sidebar-link {{ request()->routeIs('fuzzy.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                Kalkulator Tsukamoto
            </a>
            <a href="{{ route('setting.index') }}" class="sidebar-link {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                Pengaturan Engine
            </a>
        </nav>

        <!-- User -->
        <div class="p-4 border-t border-white/[0.04]">
            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-white/[0.03] transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-violet-600 to-fuchsia-600 flex items-center justify-center text-white font-semibold text-sm shadow-lg shadow-violet-600/20">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-300">{{ Auth::user()->username }}</p>
                        <p class="text-[10px] text-gray-600 font-medium">Administrator</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-400 transition-colors p-1.5 rounded-lg hover:bg-red-500/10" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full relative overflow-hidden z-10">
        <!-- Header -->
        <header class="h-16 flex items-center justify-between px-6 z-10 border-b border-white/[0.04]" style="background:rgba(10,10,20,0.6);backdrop-filter:blur(12px);">
            <h2 class="text-xl font-bold tracking-tight text-white">@yield('header_title', 'Dashboard')</h2>
            <div class="flex items-center gap-4">
                <div class="flex items-center px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></div>
                    <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-wider">Online</span>
                </div>
                <div class="px-3 py-1.5 rounded-lg bg-white/[0.04] border border-white/[0.06] text-xs font-medium text-gray-500">
                    {{ date('d M, Y') }}
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
            @if(session('success'))
            <div class="mb-6 dark-card overflow-hidden border-l-4 border-l-emerald-500" x-data="{show:true}" x-show="show" x-transition.duration.300ms>
                <div class="p-4 flex items-center justify-between">
                    <div class="flex items-center text-emerald-400 font-medium text-sm">
                        <div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center mr-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ session('success') }}
                    </div>
                    <button @click="show=false" class="text-gray-600 hover:text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>
            @endif
            @if(session('error') || $errors->any())
            <div class="mb-6 dark-card overflow-hidden border-l-4 border-l-red-500" x-data="{show:true}" x-show="show" x-transition.duration.300ms>
                <div class="p-4 flex items-start justify-between">
                    <div class="flex items-start text-red-400 text-sm">
                        <div class="w-8 h-8 rounded-full bg-red-500/10 flex items-center justify-center mr-3 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            @if(session('error'))<p>{{ session('error') }}</p>@endif
                            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    </div>
                    <button @click="show=false" class="text-gray-600 hover:text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
