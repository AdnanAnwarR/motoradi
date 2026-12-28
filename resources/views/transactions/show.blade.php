@extends('layouts.app')

@section('title', 'Detail Transaksi '.$transaction->invoice_number)

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <a href="{{ route('transactions.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-[14px] font-medium text-muted hover:text-text">
        <x-icon name="arrow-left" class="h-4 w-4" />
        <span>Kembali ke transaksi</span>
    </a>
    <a href="{{ route('transactions.print', $transaction) }}" target="_blank"
       class="inline-flex min-h-[44px] items-center gap-2 rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg">
        <x-icon name="printer" class="h-4 w-4" />
        <span>Cetak bukti transaksi</span>
    </a>
</div>

<div class="max-w-3xl space-y-5">
    <div class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border pb-4">
            <div>
                <p class="text-[13px] text-muted">No. Invoice</p>
                <h1 class="font-display text-[26px] font-bold text-text">{{ $transaction->invoice_number }}</h1>
                <p class="text-[14px] text-muted">Tanggal: {{ Format::tanggal($transaction->transaction_date) }}</p>
            </div>
            <span class="rounded bg-sold-bg px-3 py-1 text-[13px] font-medium text-sold">
                {{ $transaction->payment_method_label }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 pt-5 sm:grid-cols-2 text-[14px]">
            <div>
                <h2 class="mb-2 font-semibold text-text">Data Unit</h2>
                <p class="font-medium text-text">{{ $transaction->motor?->full_name ?? '-' }}</p>
                <p class="text-muted">{{ $transaction->motor?->year }} · {{ $transaction->motor?->color }}</p>
                @if($transaction->motor)
                    <div class="mt-2"><x-plate :number="$transaction->motor->plate_number" /></div>
                    <p class="mt-2 text-[13px] text-muted">No. Rangka: {{ $transaction->motor->chassis_number }}</p>
                    <p class="text-[13px] text-muted">No. Mesin: {{ $transaction->motor->engine_number }}</p>
                @endif
            </div>

            <div>
                <h2 class="mb-2 font-semibold text-text">Data Pembeli</h2>
                <p class="font-medium text-text">{{ $transaction->buyer_name }}</p>
                <p class="text-muted">No. HP: {{ $transaction->buyer_phone }}</p>
                <p class="text-muted">No. KTP: {{ $transaction->buyer_ktp }}</p>
                @if($transaction->buyer_kk)
                    <p class="text-muted">No. KK: {{ $transaction->buyer_kk }}</p>
                @endif
                <p class="text-muted mt-1">{{ $transaction->buyer_address ?: '-' }}</p>
            </div>
        </div>

        <div class="mt-6 border-t border-border pt-5">
            <dl class="space-y-2 text-[15px]">
                <div class="flex justify-between">
                    <dt class="text-muted">Total Harga</dt>
                    <dd class="font-display text-[20px] font-bold text-text tabular-nums">{{ Format::rupiah($transaction->total_price) }}</dd>
                </div>
                @if($transaction->payment_method === 'kredit')
                    <div class="flex justify-between">
                        <dt class="text-muted">DP Dibayar</dt>
                        <dd class="font-medium text-text tabular-nums">{{ Format::rupiah($transaction->dp_amount) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Sisa Pembayaran</dt>
                        <dd class="font-semibold text-text tabular-nums">{{ Format::rupiah($transaction->remaining_amount) }}</dd>
                    </div>
                @endif
                <div class="flex justify-between border-t border-border pt-2 text-[14px]">
                    <dt class="text-muted">Modal Unit (Beli + Perbaikan)</dt>
                    <dd class="text-muted tabular-nums">{{ Format::rupiah($transaction->purchase_price_snapshot + $transaction->repair_cost_snapshot) }}</dd>
                </div>
                <div class="flex justify-between text-[14px]">
                    <dt class="font-medium text-text">Laba Kotor</dt>
                    <dd class="font-bold tabular-nums {{ $transaction->gross_profit >= 0 ? 'text-ready' : 'text-danger' }}">{{ Format::rupiah($transaction->gross_profit) }}</dd>
                </div>
            </dl>
        </div>

        <div class="mt-5 border-t border-border pt-4 flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-muted">
            <span>Sales: <strong class="text-text">{{ $transaction->sales?->name ?? '-' }}</strong></span>
            <span>Diproses oleh: <strong class="text-text">{{ $transaction->processedBy?->name ?? '-' }}</strong></span>
            @if($transaction->notes)
                <span>Catatan: <strong class="text-text">{{ $transaction->notes }}</strong></span>
            @endif
        </div>
    </div>
</div>
@endsection
