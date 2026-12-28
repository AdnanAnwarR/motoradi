@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-5">
    <h1 class="font-display text-[24px] md:text-[30px] font-bold leading-[1.2] text-text">Log Aktivitas</h1>
    <p class="mt-0.5 text-[14px] text-muted">Catatan siapa, kapan, dan perubahan apa yang dilakukan di sistem.</p>
</div>

<form method="GET" action="{{ route('logs.index') }}" class="mb-5 grid grid-cols-1 gap-3 rounded-[12px] border border-border bg-surface p-4 md:grid-cols-12">
    <div class="md:col-span-5">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari keterangan aktivitas..."
               class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
    </div>
    <div class="md:col-span-3">
        <select name="user_id" class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
            <option value="">Semua pengguna</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }} ({{ $u->role_label }})</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <select name="action" class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[15px] text-text">
            <option value="">Semua aksi</option>
            @foreach($actions as $act)
                <option value="{{ $act }}" @selected(request('action') === $act)>{{ ucfirst(str_replace('_', ' ', $act)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <button type="submit" class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-4 text-[14px] font-medium text-text hover:bg-bg cursor-pointer">
            Filter
        </button>
    </div>
</form>

<div class="overflow-hidden rounded-[12px] border border-border bg-surface">
    @if($logs->isEmpty())
        <p class="px-5 py-10 text-center text-[14px] text-muted">Belum ada catatan aktivitas.</p>
    @else
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-bg text-[13px] font-medium text-muted">
                    <tr class="border-b border-border">
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-[14px]">
                    @foreach($logs as $log)
                        <tr class="h-[48px] hover:bg-bg/50">
                            <td class="px-4 py-3 text-muted whitespace-nowrap tabular-nums">{{ Format::tanggalWaktu($log->created_at) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-medium text-text">{{ $log->user?->name ?? 'Sistem' }}</span>
                                @if($log->user)
                                    <span class="text-[12px] text-muted">({{ $log->user->role_label }})</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="rounded bg-bg border border-border px-2 py-0.5 text-[12px] font-medium text-text">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-text">{{ $log->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <ul class="divide-y divide-border md:hidden">
            @foreach($logs as $log)
                <li class="p-4 text-[14px]">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="font-medium text-text">{{ $log->user?->name ?? 'Sistem' }}</span>
                        <span class="text-[12px] text-muted">{{ Format::tanggalWaktu($log->created_at) }}</span>
                    </div>
                    <p class="text-text">{{ $log->description }}</p>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="mt-5">
    {{ $logs->links() }}
</div>
@endsection
