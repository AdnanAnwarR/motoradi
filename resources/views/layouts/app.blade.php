<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MotorDealer Adi') — Adi Motor Semarang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Semi+Condensed:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text antialiased">
@php
    $user = auth()->user();
    $canManage = $user?->canManage() ?? false;
    $isPemilik = $user?->isPemilik() ?? false;
    $readyCountGlobal = \App\Models\Motor::where('status', 'ready')->count();
    $minStockGlobal = \App\Models\Setting::minStockThreshold();
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar Desktop (240px) --}}
    <aside class="no-print sidebar-dark hidden lg:flex lg:w-[240px] lg:shrink-0 lg:flex-col bg-navy text-white fixed inset-y-0 left-0 z-30">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary text-white font-display font-bold text-lg">
                AM
            </div>
            <div class="min-w-0">
                <p class="font-display text-[18px] font-bold leading-tight tracking-tight truncate">MotorDealer Adi</p>
                <p class="text-[12px] text-white/65 truncate">Lamper Tengah, Semarang</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1" aria-label="Menu utama">
            @if($canManage)
                <a href="{{ route('dashboard') }}"
                   class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-icon name="layout-dashboard" class="h-5 w-5 shrink-0" />
                    <span>Dashboard</span>
                </a>
            @endif

            <a href="{{ route('motors.index') }}"
               class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('motors.*') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <x-icon name="bike" class="h-5 w-5 shrink-0" />
                <span>Katalog Stok</span>
                <span class="ml-auto rounded bg-white/15 px-1.5 py-0.5 text-[12px] font-medium tabular-nums">{{ $readyCountGlobal }}</span>
            </a>

            @if($canManage)
                <a href="{{ route('transactions.index') }}"
                   class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('transactions.*') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-icon name="receipt" class="h-5 w-5 shrink-0" />
                    <span>Transaksi</span>
                </a>

                <a href="{{ route('reports.index') }}"
                   class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('reports.*') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-icon name="bar-chart-3" class="h-5 w-5 shrink-0" />
                    <span>Laporan</span>
                </a>

                <a href="{{ route('logs.index') }}"
                   class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('logs.*') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-icon name="history" class="h-5 w-5 shrink-0" />
                    <span>Log Aktivitas</span>
                </a>
            @endif

            @if($canManage)
                <a href="{{ route('settings.index') }}"
                   class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('settings.*') ? 'bg-primary text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <x-icon name="settings" class="h-5 w-5 shrink-0" />
                    <span>Pengaturan</span>
                </a>
            @endif
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-[14px] font-semibold">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[14px] font-medium text-white truncate">{{ $user->name }}</p>
                    <p class="text-[12px] text-white/65 truncate">{{ $user->role_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full min-h-[44px] items-center justify-center gap-2 rounded-lg border border-white/20 px-3 text-[14px] font-medium text-white/90 hover:bg-white/10 transition-colors duration-150 cursor-pointer">
                    <x-icon name="log-out" class="h-4 w-4" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex min-w-0 flex-1 flex-col lg:pl-[240px]">
        {{-- Topbar Mobile / Tablet --}}
        <header class="no-print sticky top-0 z-20 flex h-14 items-center justify-between border-b border-border bg-navy px-4 text-white lg:hidden">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary font-display font-bold text-[15px]">
                    AM
                </div>
                <div class="min-w-0">
                    <p class="font-display text-[17px] font-bold leading-none truncate">MotorDealer Adi</p>
                    <p class="text-[12px] text-white/65 truncate">{{ $user->role_label }} · {{ $user->name }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg text-white/85 hover:bg-white/10 cursor-pointer"
                        title="Keluar" aria-label="Keluar">
                    <x-icon name="log-out" class="h-5 w-5" />
                </button>
            </form>
        </header>

        <main class="flex-1 px-4 py-5 pb-24 md:px-6 lg:px-8 lg:py-6 lg:pb-8 max-w-[1440px] w-full mx-auto">
            {{-- Flash Toast / Alert --}}
            @if(session('success'))
                <div id="flash-toast" role="status"
                     class="no-print mb-4 flex items-start gap-3 rounded-lg border border-ready/30 bg-ready-bg px-4 py-3 text-[14px] font-medium text-ready">
                    <x-icon name="check-circle" class="h-5 w-5 shrink-0 mt-0.5" />
                    <span class="flex-1">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="shrink-0 opacity-70 hover:opacity-100 cursor-pointer" aria-label="Tutup">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div role="alert"
                     class="no-print mb-4 flex items-start gap-3 rounded-lg border border-danger/30 bg-red-50 px-4 py-3 text-[14px] font-medium text-danger">
                    <x-icon name="alert-triangle" class="h-5 w-5 shrink-0 mt-0.5" />
                    <span class="flex-1">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="shrink-0 opacity-70 hover:opacity-100 cursor-pointer" aria-label="Tutup">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            @endif

            {{-- Banner stok menipis --}}
            @if($readyCountGlobal <= $minStockGlobal && (request()->routeIs('dashboard') || request()->routeIs('motors.index')))
                <div class="no-print mb-4 flex items-center gap-3 rounded-lg border border-booked/30 bg-booked-bg px-4 py-3 text-[14px] font-medium text-booked">
                    <x-icon name="alert-triangle" class="h-5 w-5 shrink-0" />
                    <span>Stok Ready tinggal <strong>{{ $readyCountGlobal }} unit</strong> (batas minimum: {{ $minStockGlobal }} unit).</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Navigasi Bawah HP / Tablet --}}
<nav class="no-print fixed bottom-0 inset-x-0 z-30 flex h-16 items-stretch border-t border-border bg-surface lg:hidden" aria-label="Navigasi bawah">
    <a href="{{ route('motors.index') }}"
       class="flex flex-1 flex-col items-center justify-center gap-0.5 text-[12px] font-medium {{ request()->routeIs('motors.*') ? 'text-primary' : 'text-muted' }}">
        <x-icon name="bike" class="h-5 w-5" />
        <span>Stok</span>
    </a>

    @if($canManage)
        <a href="{{ route('transactions.index') }}"
           class="flex flex-1 flex-col items-center justify-center gap-0.5 text-[12px] font-medium {{ request()->routeIs('transactions.*') ? 'text-primary' : 'text-muted' }}">
            <x-icon name="receipt" class="h-5 w-5" />
            <span>Jual</span>
        </a>
        <a href="{{ route('dashboard') }}"
           class="flex flex-1 flex-col items-center justify-center gap-0.5 text-[12px] font-medium {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-muted' }}">
            <x-icon name="layout-dashboard" class="h-5 w-5" />
            <span>Dashboard</span>
        </a>
        <a href="{{ route('reports.index') }}"
           class="flex flex-1 flex-col items-center justify-center gap-0.5 text-[12px] font-medium {{ request()->routeIs('reports.*') ? 'text-primary' : 'text-muted' }}">
            <x-icon name="bar-chart-3" class="h-5 w-5" />
            <span>Laporan</span>
        </a>
    @endif

    @if($canManage)
        <a href="{{ route('settings.index') }}"
           class="flex flex-1 flex-col items-center justify-center gap-0.5 text-[12px] font-medium {{ request()->routeIs('settings.*') ? 'text-primary' : 'text-muted' }}">
            <x-icon name="settings" class="h-5 w-5" />
            <span>Setelan</span>
        </a>
    @endif
</nav>

@stack('scripts')
</body>
</html>
