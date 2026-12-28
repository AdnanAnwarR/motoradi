@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="mb-6">
    <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Pengaturan Showroom</h1>
    <p class="mt-0.5 text-[14px] text-muted">Atur batas stok minimum dan kelola akun pengguna.</p>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Pengaturan Umum --}}
    <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6 lg:col-span-5 h-fit">
        <h2 class="mb-4 font-display text-[20px] font-semibold text-text">Profil & Batas Stok</h2>
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="showroom_name" class="mb-1.5 block text-[14px] font-medium text-text">Nama Showroom</label>
                <input id="showroom_name" name="showroom_name" type="text" required
                       value="{{ old('showroom_name', $settings['showroom_name']) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
            </div>

            <div>
                <label for="showroom_address" class="mb-1.5 block text-[14px] font-medium text-text">Alamat Showroom</label>
                <input id="showroom_address" name="showroom_address" type="text" required
                       value="{{ old('showroom_address', $settings['showroom_address']) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
            </div>

            <div>
                <label for="showroom_phone" class="mb-1.5 block text-[14px] font-medium text-text">No. Telepon Showroom</label>
                <input id="showroom_phone" name="showroom_phone" type="text" required
                       value="{{ old('showroom_phone', $settings['showroom_phone']) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
            </div>

            <div>
                <label for="min_stock_threshold" class="mb-1.5 block text-[14px] font-medium text-text">Batas Stok Ready Minimum (unit)</label>
                <input id="min_stock_threshold" name="min_stock_threshold" type="number" min="0" max="100" required
                       value="{{ old('min_stock_threshold', $settings['min_stock_threshold']) }}"
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text tabular-nums">
                <p class="mt-1 text-[13px] text-muted">Banner peringatan akan muncul jika unit Ready ≤ angka ini.</p>
                @error('min_stock_threshold')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover cursor-pointer">
                Simpan pengaturan
            </button>
        </form>
    </section>

    {{-- Manajemen Pengguna --}}
    <div class="lg:col-span-7 space-y-6">
        <section class="overflow-hidden rounded-[12px] border border-border bg-surface">
            <div class="border-b border-border px-5 py-4">
                <h2 class="font-display text-[20px] font-semibold text-text">Daftar Pengguna</h2>
            </div>
            <div class="divide-y divide-border">
                @foreach($users as $u)
                    <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-semibold text-text">{{ $u->name }}</p>
                                <span class="rounded bg-bg border border-border px-2 py-0.5 text-[12px] font-medium text-text">{{ $u->role_label }}</span>
                                @if(! $u->is_active)
                                    <span class="rounded bg-sold-bg px-2 py-0.5 text-[12px] font-medium text-sold">Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-[13px] text-muted">Username: <span class="text-text font-medium">{{ $u->username }}</span> · {{ $u->phone ?: '-' }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('settings.users.password', $u) }}" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <input type="password" name="new_password" placeholder="Password baru" minlength="6" required
                                       class="h-[38px] w-36 rounded-[8px] border border-input-border bg-surface px-2.5 text-[14px] text-text">
                                <button type="submit" class="h-[38px] rounded-[8px] border border-input-border bg-surface px-3 text-[13px] font-medium text-text hover:bg-bg cursor-pointer">
                                    Ubah
                                </button>
                            </form>

                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('settings.users.toggle', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="h-[38px] rounded-[8px] border px-3 text-[13px] font-medium cursor-pointer {{ $u->is_active ? 'border-danger/40 text-danger hover:bg-red-50' : 'border-ready/40 text-ready hover:bg-ready-bg' }}">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-[12px] border border-border bg-surface p-5 md:p-6">
            <h2 class="mb-4 font-display text-[20px] font-semibold text-text">Tambah Pengguna Baru</h2>
            <form method="POST" action="{{ route('settings.users.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label for="u_name" class="mb-1.5 block text-[14px] font-medium text-text">Nama Lengkap <span class="text-danger">*</span></label>
                    <input id="u_name" name="name" type="text" required value="{{ old('name') }}"
                           class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                    @error('name')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="u_username" class="mb-1.5 block text-[14px] font-medium text-text">Username <span class="text-danger">*</span></label>
                    <input id="u_username" name="username" type="text" required value="{{ old('username') }}"
                           class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                    @error('username')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="u_role" class="mb-1.5 block text-[14px] font-medium text-text">Peran <span class="text-danger">*</span></label>
                    <select id="u_role" name="role" required class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                        <option value="sales">Sales</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div>
                    <label for="u_phone" class="mb-1.5 block text-[14px] font-medium text-text">No. HP</label>
                    <input id="u_phone" name="phone" type="tel" value="{{ old('phone') }}"
                           class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                </div>

                <div class="sm:col-span-2">
                    <label for="u_password" class="mb-1.5 block text-[14px] font-medium text-text">Password <span class="text-danger">*</span></label>
                    <input id="u_password" name="password" type="password" required minlength="6"
                           class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                    @error('password')<p class="mt-1 text-[13px] font-medium text-danger">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-primary bg-surface px-5 text-[14px] font-medium text-primary hover:bg-primary hover:text-white transition-colors duration-150 cursor-pointer">
                        Tambah pengguna
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
