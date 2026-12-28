@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Laporan Showroom</h1>
        <p class="mt-0.5 text-[14px] text-muted">Pantau stok, penjualan, performa per sales, dan laba kotor.</p>
    </div>
    <a href="{{ route('reports.export', ['type' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
       class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover shrink-0">
        <x-icon name="download" class="h-4 w-4" />
        <span>Ekspor ke Excel</span>
    </a>
</div>

{{-- Tab Laporan --}}
<div class="mb-4 flex gap-2 overflow-x-auto pb-1">
    @foreach([
        'penjualan' => 'Penjualan & Laba Kotor',
        'sales' => 'Per Sales',
        'stok' => 'Stok Terkini',
    ] as $key => $label)
        <a href="{{ route('reports.index', ['tab' => $key, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
           class="inline-flex min-h-[44px] items-center rounded-[8px] border px-4 text-[14px] font-medium whitespace-nowrap {{ $tab === $key ? 'border-primary bg-primary text-white' : 'border-border bg-surface text-text hover:bg-bg' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if($tab !== 'stok')
    <form method="GET" action="{{ route('reports.index') }}" class="mb-5 flex flex-col gap-3 rounded-[12px] border border-border bg-surface p-4 sm:flex-row sm:items-end">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div>
            <label for="start_date" class="mb-1 block text-[13px] font-medium text-muted">Dari tanggal</label>
            <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                   class="h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
        </div>
        <div>
            <label for="end_date" class="mb-1 block text-[13px] font-medium text-muted">Sampai tanggal</label>
            <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                   class="h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
        </div>
        <button type="submit" class="inline-flex h-[44px] items-center justify-center rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg cursor-pointer">
            Tampilkan
        </button>
    </form>
@endif

@if($tab === 'penjualan')
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Unit Terjual</p>
            <p class="mt-1 font-display text-[28px] font-bold text-text tabular-nums">{{ $summary['units_sold'] }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Total Penjualan</p>
            <p class="mt-1 font-display text-[24px] font-bold text-text tabular-nums">{{ Format::rupiah($summary['total_revenue']) }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Total Modal</p>
            <p class="mt-1 font-display text-[24px] font-bold text-text tabular-nums">{{ Format::rupiah($summary['total_modal']) }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Laba Kotor</p>
            <p class="mt-1 font-display text-[24px] font-bold text-ready tabular-nums">{{ Format::rupiah($summary['gross_profit']) }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-[12px] border border-border bg-surface">
        @if($transactions->isEmpty())
            <p class="px-5 py-10 text-center text-[14px] text-muted">Tidak ada penjualan pada periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-bg text-[13px] font-medium text-muted">
                        <tr class="border-b border-border">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3">Sales</th>
                            <th class="px-4 py-3">Pembeli</th>
                            <th class="px-4 py-3 text-right">Harga Jual</th>
                            <th class="px-4 py-3 text-right">Modal</th>
                            <th class="px-4 py-3 text-right">Laba Kotor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border text-[14px]">
                        @foreach($transactions as $tx)
                            <tr class="h-[48px] hover:bg-bg/50">
                                <td class="px-4 py-3 text-muted whitespace-nowrap">{{ Format::tanggal($tx->transaction_date) }}</td>
                                <td class="px-4 py-3 font-medium text-text">{{ $tx->motor?->full_name }} <span class="text-[12px] text-muted">({{ $tx->motor?->plate_number }})</span></td>
                                <td class="px-4 py-3 text-muted">{{ $tx->sales?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-text">{{ $tx->buyer_name }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ Format::rupiah($tx->total_price) }}</td>
                                <td class="px-4 py-3 text-right text-muted tabular-nums whitespace-nowrap">{{ Format::rupiah($tx->purchase_price_snapshot + $tx->repair_cost_snapshot) }}</td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums whitespace-nowrap {{ $tx->gross_profit >= 0 ? 'text-ready' : 'text-danger' }}">{{ Format::rupiah($tx->gross_profit) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@elseif($tab === 'sales')
    <div class="overflow-hidden rounded-[12px] border border-border bg-surface">
        @if($salesPerformance->isEmpty())
            <p class="px-5 py-10 text-center text-[14px] text-muted">Belum ada penjualan pada periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-bg text-[13px] font-medium text-muted">
                        <tr class="border-b border-border">
                            <th class="px-5 py-3">Peringkat</th>
                            <th class="px-5 py-3">Nama Sales</th>
                            <th class="px-4 py-3 text-right">Unit Terjual</th>
                            <th class="px-4 py-3 text-right">Total Penjualan</th>
                            <th class="px-5 py-3 text-right">Total Laba Kotor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border text-[14px]">
                        @foreach($salesPerformance as $idx => $row)
                            <tr class="h-[48px] hover:bg-bg/50">
                                <td class="px-5 py-3 font-semibold text-text tabular-nums">#{{ $idx + 1 }}</td>
                                <td class="px-5 py-3 font-medium text-text">{{ $row->sales?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums">{{ $row->total_units }} unit</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap">{{ Format::rupiah($row->total_revenue) }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-ready tabular-nums whitespace-nowrap">{{ Format::rupiah($row->total_profit) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@else
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Stok Ready</p>
            <p class="mt-1 font-display text-[28px] font-bold text-ready tabular-nums">{{ $stockSummary['ready'] }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Stok Booked</p>
            <p class="mt-1 font-display text-[28px] font-bold text-booked tabular-nums">{{ $stockSummary['booked'] }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Nilai Jual Stok Ready</p>
            <p class="mt-1 font-display text-[22px] font-bold text-text tabular-nums">{{ Format::rupiah($stockSummary['nilai_stok_ready']) }}</p>
        </div>
        <div class="rounded-[12px] border border-border bg-surface p-4">
            <p class="text-[13px] text-muted">Modal Stok Aktif</p>
            <p class="mt-1 font-display text-[22px] font-bold text-text tabular-nums">{{ Format::rupiah($stockSummary['modal_stok_aktif']) }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-[12px] border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-bg text-[13px] font-medium text-muted">
                    <tr class="border-b border-border">
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">No. Polisi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Perbaikan</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-[14px]">
                    @foreach($stockMotors as $m)
                        <tr class="h-[48px] hover:bg-bg/50">
                            <td class="px-4 py-3 font-medium text-text">{{ $m->full_name }} ({{ $m->year }})</td>
                            <td class="px-4 py-3 text-text font-display font-semibold">{{ $m->plate_number }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$m->status" /></td>
                            <td class="px-4 py-3 text-right text-muted tabular-nums whitespace-nowrap">{{ Format::rupiah($m->purchase_price) }}</td>
                            <td class="px-4 py-3 text-right text-muted tabular-nums whitespace-nowrap">{{ Format::rupiah($m->repair_cost) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-text tabular-nums whitespace-nowrap">{{ Format::rupiah($m->sale_price) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
