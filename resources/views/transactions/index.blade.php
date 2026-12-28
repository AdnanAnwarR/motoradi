@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Transaksi Penjualan</h1>
        <p class="mt-0.5 text-[14px] text-muted">Daftar penjualan unit motor secara tunai maupun kredit.</p>
    </div>
    <a href="{{ route('transactions.create') }}"
       class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover shrink-0">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Catat transaksi</span>
    </a>
</div>

{{-- Ringkasan --}}
<div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <div class="rounded-[12px] border border-border bg-surface p-4">
        <p class="text-[13px] font-medium text-muted">Total Transaksi</p>
        <p class="mt-1 font-display text-[26px] font-bold text-text tabular-nums">{{ $summary['count'] }} unit</p>
    </div>
    <div class="rounded-[12px] border border-border bg-surface p-4">
        <p class="text-[13px] font-medium text-muted">Total Penjualan</p>
        <p class="mt-1 font-display text-[26px] font-bold text-text tabular-nums">{{ Format::rupiah($summary['revenue']) }}</p>
    </div>
    <div class="rounded-[12px] border border-border bg-surface p-4">
        <p class="text-[13px] font-medium text-muted">Total Laba Kotor</p>
        <p class="mt-1 font-display text-[26px] font-bold text-ready tabular-nums">{{ Format::rupiah($summary['profit']) }}</p>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('transactions.index') }}" class="mb-5 flex flex-col gap-3 rounded-[12px] border border-border bg-surface p-4 sm:flex-row">
    <div class="relative flex-1">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. invoice, nama pembeli, atau nopol..."
               class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface pl-10 pr-3 text-[16px] text-text">
    </div>
    <select name="payment_method" aria-label="Metode pembayaran" class="h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
        <option value="">Semua metode</option>
        <option value="tunai" @selected(request('payment_method') === 'tunai')>Tunai</option>
        <option value="kredit" @selected(request('payment_method') === 'kredit')>Kredit</option>
    </select>
    <button type="submit" class="inline-flex h-[44px] items-center justify-center rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg cursor-pointer">
        Filter
    </button>
</form>

{{-- Tabel Desktop / Kartu Mobile --}}
<div class="overflow-hidden rounded-[12px] border border-border bg-surface">
    @if($transactions->isEmpty())
        <div class="px-6 py-12 text-center text-[14px] text-muted">
            Belum ada transaksi yang sesuai.
        </div>
    @else
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-bg text-[13px] font-medium text-muted">
                    <tr class="border-b border-border">
                        <th class="px-4 py-3">No. Invoice</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Unit</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Sales</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Laba Kotor</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-[14px]">
                    @foreach($transactions as $tx)
                        <tr class="h-[48px] hover:bg-bg/50">
                            <td class="px-4 py-3 font-medium text-text whitespace-nowrap">{{ $tx->invoice_number }}</td>
                            <td class="px-4 py-3 text-muted whitespace-nowrap">{{ Format::tanggal($tx->transaction_date) }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-text">{{ $tx->motor?->full_name ?? '-' }}</p>
                                <p class="text-[12px] text-muted">{{ $tx->motor?->plate_number }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-text">{{ $tx->buyer_name }}</p>
                                <p class="text-[12px] text-muted">{{ $tx->buyer_phone }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $tx->sales?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded bg-bg px-2 py-0.5 text-[13px] font-medium text-text border border-border">
                                    {{ $tx->payment_method_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-text tabular-nums whitespace-nowrap">{{ Format::rupiah($tx->total_price) }}</td>
                            <td class="px-4 py-3 text-right font-medium tabular-nums whitespace-nowrap {{ $tx->gross_profit >= 0 ? 'text-ready' : 'text-danger' }}">{{ Format::rupiah($tx->gross_profit) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('transactions.show', $tx) }}" class="font-medium text-primary hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <ul class="divide-y divide-border md:hidden">
            @foreach($transactions as $tx)
                <li class="p-4">
                    <a href="{{ route('transactions.show', $tx) }}" class="block space-y-1.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[15px] font-semibold text-text">{{ $tx->motor?->full_name ?? '-' }}</p>
                                <p class="text-[13px] text-muted">{{ $tx->invoice_number }} · {{ Format::tanggal($tx->transaction_date) }}</p>
                            </div>
                            <span class="rounded bg-bg px-2 py-0.5 text-[12px] font-medium border border-border">{{ $tx->payment_method_label }}</span>
                        </div>
                        <p class="text-[14px] text-text">Pembeli: {{ $tx->buyer_name }} · Sales: {{ $tx->sales?->name ?? '-' }}</p>
                        <div class="flex items-center justify-between pt-1">
                            <span class="font-display text-[18px] font-bold text-text tabular-nums">{{ Format::rupiah($tx->total_price) }}</span>
                            <span class="text-[13px] font-medium text-ready tabular-nums">Laba {{ Format::rupiah($tx->gross_profit) }}</span>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="mt-5">
    {{ $transactions->links() }}
</div>
@endsection
