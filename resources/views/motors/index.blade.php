@extends('layouts.app')

@section('title', 'Katalog Stok')

@section('content')
@php
    use App\Support\Format;
    $canManage = auth()->user()->canManage();
@endphp

<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Katalog Stok Motor</h1>
        <p class="mt-0.5 text-[14px] text-muted">Cek ketersediaan unit secara langsung sebelum menawarkan ke pembeli.</p>
    </div>

    @if($canManage)
        <a href="{{ route('motors.create') }}"
           class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover transition-colors duration-150 shrink-0">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah unit</span>
        </a>
    @endif
</div>

{{-- Tab Filter Status Cepat --}}
<div class="mb-4 flex gap-2 overflow-x-auto pb-1">
    @php
        $currentStatus = request('status', '');
        $statusTabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $counts['all']],
            ['key' => 'ready', 'label' => 'Ready', 'count' => $counts['ready']],
            ['key' => 'booked', 'label' => 'Booked', 'count' => $counts['booked']],
            ['key' => 'terjual', 'label' => 'Terjual', 'count' => $counts['terjual']],
        ];
    @endphp
    @foreach($statusTabs as $tab)
        <a href="{{ route('motors.index', array_merge(request()->except(['status', 'page']), $tab['key'] ? ['status' => $tab['key']] : [])) }}"
           class="inline-flex min-h-[44px] items-center gap-2 rounded-[8px] border px-3.5 text-[14px] font-medium whitespace-nowrap transition-colors duration-150 {{ $currentStatus === $tab['key'] ? 'border-primary bg-primary text-white' : 'border-border bg-surface text-text hover:bg-bg' }}">
            <span>{{ $tab['label'] }}</span>
            <span class="rounded px-1.5 py-0.5 text-[12px] tabular-nums {{ $currentStatus === $tab['key'] ? 'bg-white/20 text-white' : 'bg-bg text-muted' }}">
                {{ $tab['count'] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Pencarian & Filter --}}
<form method="GET" action="{{ route('motors.index') }}" class="mb-6 rounded-[12px] border border-border bg-surface p-4">
    @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif

    <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
        <div class="md:col-span-5">
            <label for="search-q" class="sr-only">Cari nomor polisi, nomor rangka, atau merek</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" />
                <input id="search-q"
                       type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nopol, nomor rangka, atau merek..."
                       class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface pl-10 pr-3 text-[16px] text-text placeholder:text-muted/75">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 md:col-span-5 md:grid-cols-3">
            <select name="brand" aria-label="Filter merek" class="h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
                <option value="">Semua merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                @endforeach
            </select>

            <select name="year" aria-label="Filter tahun" class="h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
                <option value="">Semua tahun</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
                @endforeach
            </select>

            <select name="sort" aria-label="Urutkan" class="col-span-2 md:col-span-1 h-[44px] rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
                <option value="status" @selected(request('sort', 'status') === 'status')>Status (Ready dulu)</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga termurah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                <option value="year_desc" @selected(request('sort') === 'year_desc')>Tahun terbaru</option>
                <option value="newest" @selected(request('sort') === 'newest')>Terbaru masuk</option>
            </select>
        </div>

        <div class="flex gap-2 md:col-span-2">
            <button type="submit"
                    class="flex h-[44px] flex-1 items-center justify-center gap-1.5 rounded-[8px] border border-input-border bg-surface px-3 text-[14px] font-medium text-text hover:bg-bg cursor-pointer">
                <x-icon name="filter" class="h-4 w-4" />
                <span>Terapkan</span>
            </button>
            @if(request()->hasAny(['q', 'brand', 'year', 'max_price', 'sort']))
                <a href="{{ route('motors.index', request('status') ? ['status' => request('status')] : []) }}"
                   class="flex h-[44px] items-center justify-center rounded-[8px] border border-border bg-bg px-3 text-[14px] font-medium text-muted hover:text-text"
                   title="Reset filter">
                    <x-icon name="x" class="h-4 w-4" />
                </a>
            @endif
        </div>
    </div>
</form>

{{-- Grid Kartu Unit: 1 (HP), 2 (tablet), 3-4 (desktop) --}}
@if($motors->isEmpty())
    <div class="rounded-[12px] border border-border bg-surface px-6 py-14 text-center">
        <x-icon name="bike" class="mx-auto h-10 w-10 text-muted/60" />
        <p class="mt-3 text-[16px] font-medium text-text">
            @if(request()->hasAny(['q', 'status', 'brand', 'year']))
                Tidak ada unit yang cocok dengan pencarian Anda.
            @else
                Belum ada unit. Tambahkan unit pertama.
            @endif
        </p>
        @if($canManage && ! request()->hasAny(['q', 'status', 'brand', 'year']))
            <a href="{{ route('motors.create') }}"
               class="mt-4 inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah unit pertama</span>
            </a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
        @foreach($motors as $motor)
            <article class="flex flex-col overflow-hidden rounded-[12px] border border-border bg-surface">
                {{-- Foto 4:3 + Status Badge --}}
                <a href="{{ route('motors.show', $motor) }}" class="relative block aspect-[4/3] w-full overflow-hidden bg-bg">
                    @if($motor->photo_url)
                        <img src="{{ $motor->photo_url }}"
                             alt="{{ $motor->full_name }}"
                             loading="lazy"
                             class="h-full w-full object-cover {{ $motor->status === 'terjual' ? 'grayscale opacity-75' : '' }}">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center gap-2 text-muted {{ $motor->status === 'terjual' ? 'grayscale opacity-70' : '' }}">
                            <x-icon name="bike" class="h-12 w-12 stroke-[1.5]" />
                            <span class="text-[13px] font-medium">{{ $motor->brand }}</span>
                        </div>
                    @endif

                    <div class="absolute right-2.5 top-2.5">
                        <x-status-badge :status="$motor->status" />
                    </div>
                </a>

                {{-- Isi Kartu --}}
                <div class="flex flex-1 flex-col p-4">
                    <a href="{{ route('motors.show', $motor) }}" class="hover:text-primary transition-colors duration-150">
                        <h3 class="text-[18px] font-semibold leading-[1.3] text-text">{{ $motor->full_name }}</h3>
                    </a>
                    <p class="mt-0.5 text-[14px] text-muted">{{ $motor->year }}, {{ $motor->color }}</p>

                    <div class="mt-3">
                        <x-plate :number="$motor->plate_number" />
                    </div>

                    <p class="mt-3 font-display text-[20px] md:text-[22px] font-bold leading-[1.2] text-text tabular-nums">
                        {{ Format::rupiah($motor->sale_price) }}
                    </p>

                    @if($motor->status === 'booked' && $motor->bookedBy)
                        <p class="mt-1 text-[13px] text-muted truncate">
                            Dibooking: <span class="font-medium text-text">{{ $motor->bookedBy->name }}</span>
                        </p>
                    @endif

                    <div class="mt-auto pt-4">
                        @if($motor->status === 'ready')
                            <form method="POST" action="{{ route('motors.book', $motor) }}"
                                  onsubmit="return confirm('Booking unit {{ addslashes($motor->full_name) }} ({{ $motor->plate_number }}) sekarang?');">
                                @csrf
                                <button type="submit"
                                        class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-primary bg-surface px-4 text-[14px] font-medium text-primary hover:bg-primary hover:text-white transition-colors duration-150 cursor-pointer">
                                    Booking unit
                                </button>
                            </form>
                        @elseif($motor->status === 'booked')
                            <button type="button" disabled
                                    class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-border bg-bg px-4 text-[14px] font-medium text-muted cursor-not-allowed">
                                Sudah dibooking
                            </button>
                        @else
                            <a href="{{ route('motors.show', $motor) }}"
                               class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-border bg-surface px-4 text-[14px] font-medium text-muted hover:text-text">
                                Lihat detail
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $motors->links() }}
    </div>
@endif
@endsection
