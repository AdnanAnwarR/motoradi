@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Dashboard Showroom</h1>
        <p class="mt-0.5 text-[14px] text-muted">Ringkasan stok, penjualan, dan performa tim Adi Motor.</p>
    </div>
    <a href="{{ route('transactions.create') }}"
       class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover transition-colors duration-150 shrink-0">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Catat Transaksi</span>
    </a>
</div>

{{-- Kartu Statistik Utama --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
    <div class="rounded-[12px] border border-border bg-surface p-5">
        <div class="flex items-center justify-between">
            <span class="text-[14px] font-medium text-muted">Total Stok Aktif</span>
            <x-icon name="bike" class="h-5 w-5 text-muted" />
        </div>
        <p class="mt-2 font-display text-[30px] md:text-[36px] font-bold leading-[1.1] text-text tabular-nums">
            {{ $totalStockActive }}
        </p>
        <div class="mt-2 flex items-center gap-2 text-[13px] text-muted">
            <span class="inline-flex items-center gap-1 rounded bg-ready-bg px-1.5 py-0.5 font-medium text-ready tabular-nums">{{ $totalReady }} Ready</span>
            <span class="inline-flex items-center gap-1 rounded bg-booked-bg px-1.5 py-0.5 font-medium text-booked tabular-nums">{{ $totalBooked }} Booked</span>
        </div>
    </div>

    <div class="rounded-[12px] border border-border bg-surface p-5">
        <div class="flex items-center justify-between">
            <span class="text-[14px] font-medium text-muted">Terjual Bulan Ini</span>
            <x-icon name="receipt" class="h-5 w-5 text-muted" />
        </div>
        <p class="mt-2 font-display text-[30px] md:text-[36px] font-bold leading-[1.1] text-text tabular-nums">
            {{ $soldThisMonthCount }} <span class="text-[18px] font-semibold text-muted">unit</span>
        </p>
        <p class="mt-2 text-[13px] text-muted tabular-nums">
            Omzet: <span class="font-medium text-text">{{ Format::rupiah($revenueThisMonth) }}</span>
        </p>
    </div>

    <div class="rounded-[12px] border border-border bg-surface p-5">
        <div class="flex items-center justify-between">
            <span class="text-[14px] font-medium text-muted">Laba Kotor Bulan Ini</span>
            <x-icon name="bar-chart-3" class="h-5 w-5 text-muted" />
        </div>
        <p class="mt-2 font-display text-[26px] md:text-[30px] font-bold leading-[1.15] text-text tabular-nums">
            {{ Format::rupiah($profitThisMonth) }}
        </p>
        <p class="mt-2 text-[13px] text-muted tabular-nums">
            Total terjual: <span class="font-medium text-text">{{ $totalSold }} unit</span>
        </p>
    </div>

    <div class="rounded-[12px] border border-border bg-surface p-5">
        <div class="flex items-center justify-between">
            <span class="text-[14px] font-medium text-muted">Sales Terbaik</span>
            <x-icon name="trophy" class="h-5 w-5 text-muted" />
        </div>
        @if($topSales && $topSales->sales)
            <p class="mt-2 font-display text-[24px] font-bold leading-[1.2] text-text truncate">
                {{ $topSales->sales->name }}
            </p>
            <p class="mt-2 text-[13px] text-muted tabular-nums">
                {{ $topSales->total_units }} unit ({{ $topSalesScope }}) · {{ Format::rupiah($topSales->total_omzet) }}
            </p>
        @else
            <p class="mt-2 font-display text-[22px] font-bold text-muted">Belum ada</p>
            <p class="mt-2 text-[13px] text-muted">Belum ada data penjualan.</p>
        @endif
    </div>
</div>

{{-- Grafik Penjualan 6 Bulan + Unit Booked --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
    <section class="rounded-[12px] border border-border bg-surface p-5 lg:col-span-2">
        <div class="mb-5 flex items-center justify-between gap-2">
            <div>
                <h2 class="font-display text-[20px] md:text-[22px] font-semibold leading-[1.3] text-text">Penjualan 6 Bulan Terakhir</h2>
                <p class="text-[13px] text-muted">Jumlah unit motor terjual per bulan.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="text-[14px] font-medium text-primary hover:text-primary-hover whitespace-nowrap">
                Lihat laporan
            </a>
        </div>

        <div class="flex h-52 items-end gap-3 sm:gap-5 border-b border-border pb-3 pt-4">
            @foreach($chartLabels as $idx => $label)
                @php
                    $units = $chartUnits[$idx];
                    $heightPercent = $units > 0 ? max(12, round(($units / $maxChartUnits) * 100)) : 4;
                @endphp
                <div class="flex flex-1 flex-col items-center justify-end h-full">
                    <span class="mb-1.5 text-[13px] font-semibold text-text tabular-nums">{{ $units }}</span>
                    <div class="w-full max-w-[56px] rounded-t-[6px] transition-all duration-150 {{ $units > 0 ? 'bg-primary' : 'bg-border' }}"
                         style="height: {{ $heightPercent }}%"
                         title="{{ $label }}: {{ $units }} unit · Laba {{ Format::rupiah($chartProfits[$idx]) }}">
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex gap-3 sm:gap-5">
            @foreach($chartLabels as $label)
                <div class="flex-1 text-center text-[13px] font-medium text-muted">{{ $label }}</div>
            @endforeach
        </div>
    </section>

    <section class="rounded-[12px] border border-border bg-surface p-5">
        <div class="mb-4 flex items-center justify-between gap-2">
            <h2 class="font-display text-[20px] md:text-[22px] font-semibold leading-[1.3] text-text">Sedang Dibooking</h2>
            <a href="{{ route('motors.index', ['status' => 'booked']) }}" class="text-[14px] font-medium text-primary hover:text-primary-hover">
                Semua
            </a>
        </div>

        @if($recentBooked->isEmpty())
            <p class="py-8 text-center text-[14px] text-muted">Tidak ada unit yang sedang dibooking.</p>
        @else
            <ul class="divide-y divide-border">
                @foreach($recentBooked as $motor)
                    <li class="py-3 first:pt-0 last:pb-0">
                        <a href="{{ route('motors.show', $motor) }}" class="block group">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[15px] font-semibold text-text group-hover:text-primary truncate">{{ $motor->full_name }}</p>
                                    <p class="mt-0.5 text-[13px] text-muted">
                                        Oleh: <span class="font-medium text-text">{{ $motor->bookedBy?->name ?? '-' }}</span>
                                    </p>
                                </div>
                                <x-status-badge status="booked" />
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <x-plate :number="$motor->plate_number" class="text-[13px] px-2 py-0" />
                                <span class="text-[13px] text-muted">{{ Format::tanggalWaktu($motor->booked_at) }}</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>

{{-- Transaksi Terbaru & Aktivitas --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <section class="rounded-[12px] border border-border bg-surface lg:col-span-2 overflow-hidden">
        <div class="flex items-center justify-between border-b border-border px-5 py-4">
            <h2 class="font-display text-[20px] md:text-[22px] font-semibold leading-[1.3] text-text">Transaksi Terbaru</h2>
            <a href="{{ route('transactions.index') }}" class="text-[14px] font-medium text-primary hover:text-primary-hover">
                Lihat semua
            </a>
        </div>

        @if($recentTransactions->isEmpty())
            <p class="px-5 py-10 text-center text-[14px] text-muted">Belum ada transaksi tercatat.</p>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-bg text-[13px] font-medium text-muted">
                        <tr class="border-b border-border">
                            <th class="px-5 py-3">Unit</th>
                            <th class="px-4 py-3">Sales</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border text-[14px]">
                        @foreach($recentTransactions as $tx)
                            <tr class="h-[48px] hover:bg-bg/50">
                                <td class="px-5 py-3">
                                    <a href="{{ route('transactions.show', $tx) }}" class="font-medium text-text hover:text-primary">
                                        {{ $tx->motor?->full_name ?? '-' }}
                                    </a>
                                    <span class="ml-1.5 text-[13px] text-muted">{{ $tx->motor?->plate_number }}</span>
                                </td>
                                <td class="px-4 py-3 text-muted">{{ $tx->sales?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-muted whitespace-nowrap">{{ Format::tanggal($tx->transaction_date) }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-text tabular-nums whitespace-nowrap">{{ Format::rupiah($tx->total_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <ul class="divide-y divide-border md:hidden">
                @foreach($recentTransactions as $tx)
                    <li class="px-4 py-3">
                        <a href="{{ route('transactions.show', $tx) }}" class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-medium text-text truncate">{{ $tx->motor?->full_name ?? '-' }}</p>
                                <p class="text-[13px] text-muted">{{ $tx->motor?->plate_number }} · {{ $tx->sales?->name ?? '-' }}</p>
                                <p class="text-[13px] text-muted">{{ Format::tanggal($tx->transaction_date) }}</p>
                            </div>
                            <span class="font-semibold text-text tabular-nums whitespace-nowrap">{{ Format::rupiah($tx->total_price) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="rounded-[12px] border border-border bg-surface overflow-hidden">
        <div class="flex items-center justify-between border-b border-border px-5 py-4">
            <h2 class="font-display text-[20px] md:text-[22px] font-semibold leading-[1.3] text-text">Aktivitas Terbaru</h2>
            <a href="{{ route('logs.index') }}" class="text-[14px] font-medium text-primary hover:text-primary-hover">
                Semua
            </a>
        </div>
        <ul class="divide-y divide-border">
            @forelse($recentLogs as $log)
                <li class="px-5 py-3 text-[13px]">
                    <p class="text-text leading-[1.45]">{{ $log->description }}</p>
                    <p class="mt-1 text-muted">
                        <span class="font-medium">{{ $log->user?->name ?? 'Sistem' }}</span> · {{ Format::tanggalWaktu($log->created_at) }}
                    </p>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-[14px] text-muted">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
