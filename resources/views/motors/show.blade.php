@extends('layouts.app')

@section('title', $motor->full_name)

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-4">
    <a href="{{ route('motors.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-[14px] font-medium text-muted hover:text-text">
        <x-icon name="arrow-left" class="h-4 w-4" />
        <span>Kembali ke katalog stok</span>
    </a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Kolom Kiri: Foto & Aksi --}}
    <div class="lg:col-span-5 space-y-4">
        <div class="overflow-hidden rounded-[12px] border border-border bg-surface">
            <div class="relative aspect-[4/3] w-full bg-bg">
                @if($motor->photo_url)
                    <img src="{{ $motor->photo_url }}"
                         alt="{{ $motor->full_name }}"
                         class="h-full w-full object-cover {{ $motor->status === 'terjual' ? 'grayscale opacity-75' : '' }}">
                @else
                    <div class="flex h-full w-full flex-col items-center justify-center gap-2 text-muted">
                        <x-icon name="bike" class="h-16 w-16 stroke-[1.5]" />
                        <span class="text-[14px] font-medium">Belum ada foto unit</span>
                    </div>
                @endif
                <div class="absolute right-3 top-3">
                    <x-status-badge :status="$motor->status" />
                </div>
            </div>

            <div class="p-5">
                <h1 class="font-display text-[24px] md:text-[28px] font-bold leading-[1.2] text-text">{{ $motor->full_name }}</h1>
                <p class="mt-1 text-[15px] text-muted">{{ $motor->year }} · {{ $motor->color }}</p>

                <div class="mt-3">
                    <x-plate :number="$motor->plate_number" />
                </div>

                <div class="mt-4 border-t border-border pt-4">
                    <p class="text-[13px] text-muted">Harga Jual</p>
                    <p class="font-display text-[28px] md:text-[32px] font-bold leading-[1.15] text-text tabular-nums">
                        {{ Format::rupiah($motor->sale_price) }}
                    </p>
                </div>

                {{-- Tombol Aksi sesuai status & peran --}}
                <div class="mt-5 space-y-2.5">
                    @if($motor->status === 'ready')
                        <form method="POST" action="{{ route('motors.book', $motor) }}" class="space-y-2">
                            @csrf
                            <div>
                                <label for="booking_notes" class="mb-1 block text-[13px] font-medium text-muted">Catatan booking (opsional)</label>
                                <input id="booking_notes" name="booking_notes" type="text"
                                       placeholder="Misal: Pembeli cek unit sore ini"
                                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                            </div>
                            <button type="submit"
                                    class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover transition-colors duration-150 cursor-pointer">
                                Booking unit
                            </button>
                        </form>
                    @elseif($motor->status === 'booked')
                        <div class="rounded-lg border border-booked/30 bg-booked-bg p-3.5 text-[14px] text-booked">
                            <p class="font-semibold">Unit sedang dibooking</p>
                            <p class="mt-0.5">Oleh: <strong>{{ $motor->bookedBy?->name ?? '-' }}</strong></p>
                            <p class="text-[13px]">Waktu: {{ Format::tanggalWaktu($motor->booked_at) }}</p>
                            @if($motor->booking_notes)
                                <p class="mt-1 text-[13px]">Catatan: {{ $motor->booking_notes }}</p>
                            @endif
                        </div>

                        @if($canManage)
                            <a href="{{ route('transactions.create', ['motor_id' => $motor->id]) }}"
                               class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover">
                                Proses ke transaksi
                            </a>
                            <form method="POST" action="{{ route('motors.cancel-booking', $motor) }}"
                                  onsubmit="return confirm('Batalkan booking unit ini dan kembalikan status menjadi Ready?');">
                                @csrf
                                <button type="submit"
                                        class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg cursor-pointer">
                                    Batalkan booking
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="rounded-lg border border-sold/20 bg-sold-bg p-3.5 text-[14px] text-sold">
                            <p class="font-semibold">Unit sudah terjual</p>
                            @if($canManage && $motor->transaction)
                                <p class="mt-1 text-[13px]">Invoice: {{ $motor->transaction->invoice_number }} ({{ Format::tanggal($motor->transaction->transaction_date) }})</p>
                                <a href="{{ route('transactions.show', $motor->transaction) }}" class="mt-2 inline-block font-medium text-primary hover:underline">
                                    Lihat detail transaksi
                                </a>
                            @endif
                        </div>
                    @endif

                    @if($canManage && $motor->status === 'ready')
                        <a href="{{ route('transactions.create', ['motor_id' => $motor->id]) }}"
                           class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg">
                            Jual unit ini
                        </a>
                    @endif

                    @if($canManage)
                        <div class="flex gap-2 pt-2 border-t border-border">
                            <a href="{{ route('motors.edit', $motor) }}"
                               class="flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-[8px] border border-input-border bg-surface px-3 text-[14px] font-medium text-text hover:bg-bg">
                                <x-icon name="pencil" class="h-4 w-4" />
                                <span>Ubah unit</span>
                            </a>
                            @if(! $motor->transaction)
                                <form method="POST" action="{{ route('motors.destroy', $motor) }}" class="flex-1"
                                      onsubmit="return confirm('Hapus unit {{ addslashes($motor->full_name) }} secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-[8px] bg-danger px-3 text-[14px] font-medium text-white hover:opacity-90 cursor-pointer">
                                        <x-icon name="trash-2" class="h-4 w-4" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Spesifikasi, Surat, Harga Internal (Admin/Pemilik), Riwayat --}}
    <div class="lg:col-span-7 space-y-5">
        <section class="rounded-[12px] border border-border bg-surface p-5">
            <h2 class="mb-4 font-display text-[20px] md:text-[22px] font-semibold text-text">Identitas Motor</h2>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2 text-[14px]">
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Merek</dt>
                    <dd class="font-medium text-text">{{ $motor->brand }}</dd>
                </div>
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Tipe / Model</dt>
                    <dd class="font-medium text-text">{{ $motor->model }}</dd>
                </div>
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Tahun</dt>
                    <dd class="font-medium text-text tabular-nums">{{ $motor->year }}</dd>
                </div>
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Warna</dt>
                    <dd class="font-medium text-text">{{ $motor->color }}</dd>
                </div>
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Nomor Polisi</dt>
                    <dd class="font-medium text-text">{{ $motor->plate_number }}</dd>
                </div>
                <div class="border-b border-border pb-2.5">
                    <dt class="text-muted">Kilometer</dt>
                    <dd class="font-medium text-text tabular-nums">{{ $motor->mileage ? number_format($motor->mileage, 0, ',', '.').' km' : '-' }}</dd>
                </div>
                <div class="border-b border-border pb-2.5 sm:col-span-2">
                    <dt class="text-muted">Nomor Rangka</dt>
                    <dd class="font-medium text-text font-mono text-[14px] break-all">{{ $motor->chassis_number }}</dd>
                </div>
                <div class="border-b border-border pb-2.5 sm:col-span-2">
                    <dt class="text-muted">Nomor Mesin</dt>
                    <dd class="font-medium text-text font-mono text-[14px] break-all">{{ $motor->engine_number }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-[12px] border border-border bg-surface p-5">
            <h2 class="mb-4 font-display text-[20px] md:text-[22px] font-semibold text-text">Surat dan Kelengkapan</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 text-[14px]">
                @foreach([
                    ['label' => 'STNK', 'ok' => $motor->has_stnk],
                    ['label' => 'BPKB', 'ok' => $motor->has_bpkb],
                    ['label' => 'Faktur', 'ok' => $motor->has_faktur],
                    ['label' => 'Kunci Serep', 'ok' => $motor->has_spare_key],
                ] as $doc)
                    <div class="flex items-center gap-2 rounded-lg border border-border px-3 py-2.5 {{ $doc['ok'] ? 'bg-surface' : 'bg-bg text-muted' }}">
                        @if($doc['ok'])
                            <x-icon name="check-circle" class="h-4 w-4 text-ready shrink-0" />
                            <span class="font-medium text-text">{{ $doc['label'] }}</span>
                        @else
                            <x-icon name="x" class="h-4 w-4 text-muted shrink-0" />
                            <span>{{ $doc['label'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 text-[14px]">
                <div>
                    <p class="text-muted">Pajak Berlaku Hingga</p>
                    <p class="font-medium text-text">{{ Format::tanggal($motor->tax_expiry_date) }}</p>
                </div>
                <div>
                    <p class="text-muted">Catatan Kondisi</p>
                    <p class="text-text">{{ $motor->condition_notes ?: '-' }}</p>
                </div>
            </div>
        </section>

        {{-- Harga Internal: HANYA Pemilik dan Admin (disembunyikan dari Sales) --}}
        @if($canManage)
            <section class="rounded-[12px] border border-border bg-surface p-5">
                <div class="mb-3 flex items-center gap-2">
                    <x-icon name="shield" class="h-5 w-5 text-muted" />
                    <h2 class="font-display text-[20px] md:text-[22px] font-semibold text-text">Rincian Harga Internal</h2>
                </div>
                <p class="mb-4 text-[13px] text-muted">Hanya terlihat oleh Pemilik dan Admin.</p>

                <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4 text-[14px]">
                    <div>
                        <dt class="text-muted">Harga Beli</dt>
                        <dd class="mt-0.5 font-semibold text-text tabular-nums">{{ Format::rupiah($motor->purchase_price) }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Biaya Perbaikan</dt>
                        <dd class="mt-0.5 font-semibold text-text tabular-nums">{{ Format::rupiah($motor->repair_cost) }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Total Modal</dt>
                        <dd class="mt-0.5 font-semibold text-text tabular-nums">{{ Format::rupiah($motor->total_modal) }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Estimasi Laba</dt>
                        <dd class="mt-0.5 font-bold tabular-nums {{ $motor->estimated_profit >= 0 ? 'text-ready' : 'text-danger' }}">
                            {{ Format::rupiah($motor->estimated_profit) }}
                        </dd>
                    </div>
                </dl>
            </section>
        @endif

        <section class="rounded-[12px] border border-border bg-surface p-5">
            <h2 class="mb-4 font-display text-[20px] md:text-[22px] font-semibold text-text">Riwayat Unit</h2>
            @if($motor->activityLogs->isEmpty())
                <p class="text-[14px] text-muted">Belum ada catatan aktivitas untuk unit ini.</p>
            @else
                <ul class="divide-y divide-border text-[14px]">
                    @foreach($motor->activityLogs as $log)
                        <li class="py-3 first:pt-0 last:pb-0">
                            <p class="text-text">{{ $log->description }}</p>
                            <p class="mt-0.5 text-[13px] text-muted">
                                {{ $log->user?->name ?? 'Sistem' }} · {{ Format::tanggalWaktu($log->created_at) }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection
