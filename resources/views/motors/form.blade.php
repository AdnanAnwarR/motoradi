@extends('layouts.app')

@section('title', $isEdit ? 'Ubah Unit' : 'Tambah Unit')

@section('content')
<div class="mb-4">
    <a href="{{ $isEdit ? route('motors.show', $motor) : route('motors.index') }}"
       class="inline-flex min-h-[44px] items-center gap-1.5 text-[14px] font-medium text-muted hover:text-text">
        <x-icon name="arrow-left" class="h-4 w-4" />
        <span>Kembali</span>
    </a>
</div>

<div class="mb-6">
    <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">
        {{ $isEdit ? 'Ubah Data Unit' : 'Tambah Unit Baru' }}
    </h1>
    <p class="mt-0.5 text-[14px] text-muted">Isi data motor secara lengkap untuk memudahkan pengecekan stok oleh sales.</p>
</div>

<form method="POST"
      action="{{ $isEdit ? route('motors.update', $motor) : route('motors.store') }}"
      enctype="multipart/form-data"
      class="space-y-6 max-w-4xl">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- 1. Identitas motor --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">1. Identitas Motor</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="brand" class="mb-1.5 block text-[14px] font-medium text-text">Merek <span class="text-danger">*</span></label>
                <input id="brand" name="brand" type="text" value="{{ old('brand', $motor->brand) }}" required
                       placeholder="Contoh: Honda"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                @error('brand')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="model" class="mb-1.5 block text-[14px] font-medium text-text">Tipe / Model <span class="text-danger">*</span></label>
                <input id="model" name="model" type="text" value="{{ old('model', $motor->model) }}" required
                       placeholder="Contoh: Vario 125 CBS-ISS"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                @error('model')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="year" class="mb-1.5 block text-[14px] font-medium text-text">Tahun <span class="text-danger">*</span></label>
                <input id="year" name="year" type="number" min="1990" max="{{ date('Y') + 1 }}" value="{{ old('year', $motor->year) }}" required
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                @error('year')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="color" class="mb-1.5 block text-[14px] font-medium text-text">Warna <span class="text-danger">*</span></label>
                <input id="color" name="color" type="text" value="{{ old('color', $motor->color) }}" required
                       placeholder="Contoh: Hitam Doff"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                @error('color')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="plate_number" class="mb-1.5 block text-[14px] font-medium text-text">Nomor Polisi <span class="text-danger">*</span></label>
                <input id="plate_number" name="plate_number" type="text" value="{{ old('plate_number', $motor->plate_number) }}" required
                       placeholder="Contoh: H 4321 XX"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] uppercase font-display font-semibold tracking-[0.04em] text-text">
                @error('plate_number')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="mileage" class="mb-1.5 block text-[14px] font-medium text-text">Kilometer (opsional)</label>
                <input id="mileage" name="mileage" type="number" min="0" value="{{ old('mileage', $motor->mileage) }}"
                       placeholder="Contoh: 14500"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                @error('mileage')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="chassis_number" class="mb-1.5 block text-[14px] font-medium text-text">Nomor Rangka <span class="text-danger">*</span></label>
                <input id="chassis_number" name="chassis_number" type="text" value="{{ old('chassis_number', $motor->chassis_number) }}" required
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] uppercase text-text">
                @error('chassis_number')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="engine_number" class="mb-1.5 block text-[14px] font-medium text-text">Nomor Mesin <span class="text-danger">*</span></label>
                <input id="engine_number" name="engine_number" type="text" value="{{ old('engine_number', $motor->engine_number) }}" required
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] uppercase text-text">
                @error('engine_number')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            @if($isEdit && ! $motor->transaction)
                <div>
                    <label for="status" class="mb-1.5 block text-[14px] font-medium text-text">Status Unit</label>
                    <select id="status" name="status" class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                        <option value="ready" @selected(old('status', $motor->status) === 'ready')>Ready</option>
                        <option value="booked" @selected(old('status', $motor->status) === 'booked')>Booked</option>
                        <option value="terjual" @selected(old('status', $motor->status) === 'terjual')>Terjual</option>
                    </select>
                </div>
            @endif
        </div>
    </section>

    {{-- 2. Surat dan kelengkapan --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">2. Surat dan Kelengkapan</h2>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 mb-4">
            @foreach([
                ['name' => 'has_stnk', 'label' => 'STNK ada', 'checked' => old('has_stnk', $motor->has_stnk)],
                ['name' => 'has_bpkb', 'label' => 'BPKB ada', 'checked' => old('has_bpkb', $motor->has_bpkb)],
                ['name' => 'has_faktur', 'label' => 'Faktur ada', 'checked' => old('has_faktur', $motor->has_faktur)],
                ['name' => 'has_spare_key', 'label' => 'Kunci serep', 'checked' => old('has_spare_key', $motor->has_spare_key)],
            ] as $chk)
                <label class="flex min-h-[44px] items-center gap-2.5 rounded-[8px] border border-border bg-bg px-3 text-[14px] font-medium text-text cursor-pointer select-none">
                    <input type="checkbox" name="{{ $chk['name'] }}" value="1" @checked($chk['checked'])
                           class="h-4 w-4 rounded border-input-border text-primary">
                    <span>{{ $chk['label'] }}</span>
                </label>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="tax_expiry_date" class="mb-1.5 block text-[14px] font-medium text-text">Pajak Berlaku Hingga</label>
                <input id="tax_expiry_date" name="tax_expiry_date" type="date"
                       value="{{ old('tax_expiry_date', $motor->tax_expiry_date?->format('Y-m-d')) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
            </div>

            <div class="sm:col-span-2">
                <label for="condition_notes" class="mb-1.5 block text-[14px] font-medium text-text">Catatan Kondisi</label>
                <textarea id="condition_notes" name="condition_notes" rows="3"
                          placeholder="Catat kondisi bodi, mesin, ban, atau servis terakhir..."
                          class="w-full rounded-[8px] border border-input-border bg-surface px-3 py-2.5 text-[16px] text-text">{{ old('condition_notes', $motor->condition_notes) }}</textarea>
            </div>
        </div>
    </section>

    {{-- 3. Harga --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-1 font-display text-[20px] font-semibold text-text">3. Harga</h2>
        <p class="mb-4 text-[13px] text-muted">Harga beli dan biaya perbaikan tidak akan ditampilkan ke Sales.</p>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="purchase_price" class="mb-1.5 block text-[14px] font-medium text-text">Harga Beli (Rp) <span class="text-danger">*</span></label>
                <input id="purchase_price" name="purchase_price" type="number" min="0" value="{{ old('purchase_price', $motor->purchase_price) }}" required
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums text-right">
                @error('purchase_price')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="repair_cost" class="mb-1.5 block text-[14px] font-medium text-text">Biaya Perbaikan (Rp)</label>
                <input id="repair_cost" name="repair_cost" type="number" min="0" value="{{ old('repair_cost', $motor->repair_cost ?? 0) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums text-right">
                @error('repair_cost')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sale_price" class="mb-1.5 block text-[14px] font-medium text-text">Harga Jual (Rp) <span class="text-danger">*</span></label>
                <input id="sale_price" name="sale_price" type="number" min="1" value="{{ old('sale_price', $motor->sale_price) }}" required
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] font-semibold text-text tabular-nums text-right">
                @error('sale_price')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    {{-- 4. Foto --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">4. Foto Unit</h2>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            @if($motor->photo_url)
                <img src="{{ $motor->photo_url }}" alt="Foto saat ini" class="h-28 w-36 rounded-lg border border-border object-cover shrink-0">
            @endif
            <div class="flex-1">
                <label for="photo" class="mb-1.5 block text-[14px] font-medium text-text">Unggah Foto (JPG, PNG, WebP — maks. 3 MB)</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full rounded-[8px] border border-input-border bg-surface px-3 py-2 text-[14px] text-text">
                @error('photo')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ $isEdit ? route('motors.show', $motor) : route('motors.index') }}"
           class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-input-border bg-surface px-5 text-[14px] font-medium text-text hover:bg-bg">
            Batal
        </a>
        <button type="submit"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-[14px] font-medium text-white hover:bg-primary-hover cursor-pointer">
            {{ $isEdit ? 'Simpan perubahan' : 'Simpan unit' }}
        </button>
    </div>
</form>
@endsection
