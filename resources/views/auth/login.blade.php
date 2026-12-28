<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — MotorDealer Adi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Semi+Condensed:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg text-text flex flex-col justify-center items-center px-4 py-8">
    <div class="w-full max-w-[420px]">
        <div class="overflow-hidden rounded-[12px] border border-border bg-surface">
            {{-- Header Navy --}}
            <div class="bg-navy px-6 py-6 text-white">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-primary font-display text-[22px] font-bold">
                        AM
                    </div>
                    <div>
                        <h1 class="font-display text-[24px] font-bold leading-tight">MotorDealer Adi</h1>
                        <p class="text-[13px] text-white/75">Showroom Adi Motor · Lamper Tengah, Semarang</p>
                    </div>
                </div>
            </div>

            {{-- Form Login --}}
            <div class="p-6">
                @if(session('success'))
                    <div role="status" class="mb-4 rounded-lg border border-ready/30 bg-ready-bg px-3.5 py-2.5 text-[14px] font-medium text-ready">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="mb-4 rounded-lg border border-danger/30 bg-red-50 px-3.5 py-2.5 text-[14px] font-medium text-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="mb-1.5 block text-[14px] font-medium text-text">Username</label>
                        <input id="username"
                               name="username"
                               type="text"
                               value="{{ old('username') }}"
                               autocomplete="username"
                               required
                               autofocus
                               class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text placeholder:text-muted/70">
                        @error('username')
                            <p class="mt-1.5 text-[13px] font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-[14px] font-medium text-text">Password</label>
                        <input id="password"
                               name="password"
                               type="password"
                               autocomplete="current-password"
                               required
                               class="h-[44px] w-full rounded-[8px] border border-input-border bg-surface px-3 text-[16px] text-text">
                        @error('password')
                            <p class="mt-1.5 text-[13px] font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-[14px] text-muted cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-input-border text-primary">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit"
                            class="flex h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-[14px] font-medium text-white hover:bg-primary-hover transition-colors duration-150 cursor-pointer">
                        Masuk ke Sistem
                    </button>
                </form>

                {{-- Info akun demo untuk pengujian --}}
                <div class="mt-6 rounded-lg border border-border bg-bg p-3.5 text-[13px] text-muted">
                    <p class="mb-1.5 font-medium text-text">Akun Demo:</p>
                    <div class="space-y-1 tabular-nums">
                        <p>Admin: <code class="rounded bg-surface px-1.5 py-0.5 border border-border text-text">admin</code> / <code class="rounded bg-surface px-1.5 py-0.5 border border-border text-text">admin123</code></p>
                        <p>Sales: <code class="rounded bg-surface px-1.5 py-0.5 border border-border text-text">budi</code> / <code class="rounded bg-surface px-1.5 py-0.5 border border-border text-text">sales123</code></p>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-4 text-center text-[13px] text-muted">
            Sistem Manajemen Showroom Motor Bekas · Adi Motor Semarang
        </p>
    </div>
</body>
</html>
