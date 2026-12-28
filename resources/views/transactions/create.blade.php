@extends('layouts.app')

@section('title', 'Catat Transaksi')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-4">
    <a href="{{ route('transactions.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-[14px] font-medium text-muted hover:text-text">
        <x-icon name="arrow-left" class="h-4 w-4" />
        <span>Kembali ke daftar transaksi</span>
    </a>
</div>

<div class="mb-6">
    <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Catat Transaksi Penjualan</h1>
    <p class="mt-0.5 text-[14px] text-muted">Status unit akan otomatis berubah menjadi Terjual setelah transaksi disimpan.</p>
</div>

@if($motors->isEmpty())
    <div class="rounded-[12px] border border-border bg-surface p-8 text-center">
        <p class="text-[16px] font-medium text-text">Tidak ada unit berstatus Ready atau Booked yang siap dijual.</p>
        <a href="{{ route('motors.create') }}" class="mt-4 inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover">
            Tambah unit baru
        </a>
    </div>
@else
<form method="POST" action="{{ route('transactions.store') }}" class="space-y-6 max-w-4xl" id="tx-form">
    @csrf

    {{-- 1. Unit --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">1. Unit & Sales</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="motor_id" class="mb-1.5 block text-[14px] font-medium text-text">Pilih Unit Motor <span class="text-danger">*</span></label>
                <select id="motor_id" name="motor_id" required
                        class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                    <option value="">-- Pilih unit motor --</option>
                    @foreach($motors as $m)
                        <option value="{{ $m->id }}"
                                data-price="{{ $m->sale_price }}"
                                data-sales="{{ $m->booked_by ?? '' }}"
                                @selected((string) old('motor_id', $selectedMotorId) === (string) $m->id)>
                            [{{ $m->status_label }}] {{ $m->full_name }} ({{ $m->year }}) — {{ $m->plate_number }} — {{ Format::rupiah($m->sale_price) }}
                        </option>
                    @endforeach
                </select>
                @error('motor_id')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sales_id" class="mb-1.5 block text-[14px] font-medium text-text">Sales Penanggung Jawab <span class="text-danger">*</span></label>
                <select id="sales_id" name="sales_id" required
                        class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                    <option value="">-- Pilih sales --</option>
                    @foreach($salesUsers as $u)
                        <option value="{{ $u->id }}" @selected((string) old('sales_id') === (string) $u->id)>
                            {{ $u->name }} ({{ $u->role_label }})
                        </option>
                    @endforeach
                </select>
                @error('sales_id')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="transaction_date" class="mb-1.5 block text-[14px] font-medium text-text">Tanggal Transaksi <span class="text-danger">*</span></label>
                <input id="transaction_date" name="transaction_date" type="date" required
                       value="{{ old('transaction_date', date('Y-m-d')) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                @error('transaction_date')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    {{-- 2. Pembeli --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">2. Data Pembeli</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="buyer_name" class="mb-1.5 block text-[14px] font-medium text-text">Nama Lengkap Pembeli <span class="text-danger">*</span></label>
                <input id="buyer_name" name="buyer_name" type="text" required value="{{ old('buyer_name') }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                @error('buyer_name')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="buyer_phone" class="mb-1.5 block text-[14px] font-medium text-text">No. HP Pembeli <span class="text-danger">*</span></label>
                <input id="buyer_phone" name="buyer_phone" type="tel" required value="{{ old('buyer_phone') }}"
                       placeholder="Contoh: 081234567890"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                @error('buyer_phone')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="buyer_ktp" class="mb-1.5 block text-[14px] font-medium text-text">No. KTP (16 digit) <span class="text-danger">*</span></label>
                <input id="buyer_ktp" name="buyer_ktp" type="text" inputmode="numeric" maxlength="16" required
                       value="{{ old('buyer_ktp') }}" placeholder="3374XXXXXXXXXXXX"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                @error('buyer_ktp')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="buyer_kk" class="mb-1.5 block text-[14px] font-medium text-text">No. KK (16 digit, opsional)</label>
                <input id="buyer_kk" name="buyer_kk" type="text" inputmode="numeric" maxlength="16"
                       value="{{ old('buyer_kk') }}" placeholder="3374XXXXXXXXXXXX"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                @error('buyer_kk')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="buyer_address" class="mb-1.5 block text-[14px] font-medium text-text">Alamat Pembeli (opsional)</label>
                <textarea id="buyer_address" name="buyer_address" rows="2"
                          class="w-full rounded-[8px] border border-input-border bg-surface px-3 py-2.5 text-[16px] text-text">{{ old('buyer_address') }}</textarea>
            </div>
        </div>
    </section>

    {{-- 3. Pembayaran --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">3. Pembayaran</h2>

        <div class="mb-4">
            <span class="mb-2 block text-[14px] font-medium text-text">Metode Pembayaran <span class="text-danger">*</span></span>
            <div class="grid grid-cols-2 gap-3 max-w-sm">
                <label class="flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:text-primary">
                    <input type="radio" name="payment_method" value="tunai" class="text-primary" @checked(old('payment_method', 'tunai') === 'tunai')>
                    <span>Tunai</span>
                </label>
                <label class="flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary/5 has-[:checked]:text-primary">
                    <input type="radio" name="payment_method" value="kredit" class="text-primary" @checked(old('payment_method') === 'kredit')>
                    <span>Kredit</span>
                </label>
            </div>
            @error('payment_method')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="total_price" class="mb-1.5 block text-[14px] font-medium text-text">Total Harga (Rp) <span class="text-danger">*</span></label>
                <input id="total_price" name="total_price" type="number" min="1" required
                       value="{{ old('total_price') }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] font-semibold text-text tabular-nums text-right">
                @error('total_price')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div id="dp-wrapper" class="{{ old('payment_method') === 'kredit' ? '' : 'hidden' }}">
                <label for="dp_amount" class="mb-1.5 block text-[14px] font-medium text-text">Uang Muka / DP (Rp)</label>
                <input id="dp_amount" name="dp_amount" type="number" min="0"
                       value="{{ old('dp_amount', 0) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums text-right">
                @error('dp_amount')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <span class="mb-1.5 block text-[14px] font-medium text-muted">Sisa Pembayaran</span>
                <div id="remaining-display" class="flex h-[44px] items-center justify-end rounded-[8px] border border-border bg-bg px-3 font-display text-[20px] font-bold text-text tabular-nums">
                    Rp0
                </div>
            </div>
        </div>

        <div class="mt-4">
            <label for="notes" class="mb-1.5 block text-[14px] font-medium text-text">Catatan Transaksi (opsional)</label>
            <textarea id="notes" name="notes" rows="2" placeholder="Misal: Lunas transfer BCA / tenor 24 bulan"
                      class="w-full rounded-[8px] border border-input-border bg-surface px-3 py-2.5 text-[16px] text-text">{{ old('notes') }}</textarea>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('transactions.index') }}"
           class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-input-border bg-surface px-5 text-[14px] font-medium text-text hover:bg-bg">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-[14px] font-medium text-white hover:bg-primary-hover cursor-pointer">
            Simpan transaksi
        </button>
    </div>
</form>

@push('scripts')
<script>
(function () {
    const motorSelect = document.getElementById('motor_id');
    const salesSelect = document.getElementById('sales_id');
    const totalInput = document.getElementById('total_price');
    const dpInput = document.getElementById('dp_amount');
    const dpWrapper = document.getElementById('dp-wrapper');
    const remainingDisplay = document.getElementById('remaining-display');
    const methodRadios = document.querySelectorAll('input[name="payment_method"]');

    function formatRupiah(num) {
        const val = Math.max(0, Math.round(Number(num) || 0));
        return 'Rp' + val.toLocaleString('id-ID');
    }

    function getMethod() {
        const checked = document.querySelector('input[name="payment_method"]:checked');
        return checked ? checked.value : 'tunai';
    }

    function recalc() {
        const method = getMethod();
        const total = Number(totalInput.value) || 0;
        const dp = method === 'kredit' ? (Number(dpInput.value) || 0) : total;
        const remaining = method === 'kredit' ? Math.max(0, total - dp) : 0;

        dpWrapper.classList.toggle('hidden', method !== 'kredit');
        remainingDisplay.textContent = formatRupiah(remaining);
    }

    motorSelect.addEventListener('change', function () {
        const opt = motorSelect.options[motorSelect.selectedIndex];
        if (!opt || !opt.value) return;
        const price = opt.getAttribute('data-price');
        const sales = opt.getAttribute('data-sales');
        if (price) totalInput.value = price;
        if (sales && salesSelect) salesSelect.value = sales;
        recalc();
    });

    // Inisialisasi saat reload dari old() atau motor_id query param
    if (motorSelect.value && !totalInput.value) {
        const opt = motorSelect.options[motorSelect.selectedIndex];
        if (opt && opt.getAttribute('data-price')) {
            totalInput.value = opt.getAttribute('data-price');
        }
        if (opt && opt.getAttribute('data-sales') && !salesSelect.value) {
            salesSelect.value = opt.getAttribute('data-sales');
        }
    }

    totalInput.addEventListener('input', recalc);
    dpInput.addEventListener('input', recalc);
    methodRadios.forEach(r => r.addEventListener('change', recalc));
    recalc();
})();
</script>
@endpush
@endif
@endsection
