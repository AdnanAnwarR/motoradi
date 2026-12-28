<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi {{ $transaction->invoice_number }} — Adi Motor Semarang</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Semi+Condensed:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-text p-6 md:p-10 max-w-2xl mx-auto">
    @php use App\Support\Format; @endphp

    <div class="no-print mb-6 flex justify-end gap-2">
        <button onclick="window.print()" class="min-h-[44px] rounded-[8px] bg-primary px-5 text-[14px] font-medium text-white cursor-pointer">
            Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" class="min-h-[44px] rounded-[8px] border border-input-border px-4 text-[14px] font-medium text-text cursor-pointer">
            Tutup
        </button>
    </div>

    <div class="border-2 border-text p-6">
        <div class="flex items-start justify-between border-b-2 border-text pb-4">
            <div>
                <h1 class="font-display text-[28px] font-bold leading-none">ADI MOTOR SEMARANG</h1>
                <p class="mt-1 text-[13px] text-muted">Showroom Motor Bekas · Lamper Tengah, Semarang Selatan</p>
            </div>
            <div class="text-right">
                <p class="text-[12px] text-muted uppercase">Bukti Transaksi</p>
                <p class="font-display text-[18px] font-bold">{{ $transaction->invoice_number }}</p>
                <p class="text-[13px]">{{ Format::tanggal($transaction->transaction_date) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 py-4 border-b border-border text-[14px]">
            <div>
                <p class="text-[12px] uppercase text-muted font-semibold mb-1">Pembeli</p>
                <p class="font-semibold">{{ $transaction->buyer_name }}</p>
                <p>HP: {{ $transaction->buyer_phone }}</p>
                <p>KTP: {{ $transaction->buyer_ktp }}</p>
                <p class="text-[13px] text-muted">{{ $transaction->buyer_address }}</p>
            </div>
            <div>
                <p class="text-[12px] uppercase text-muted font-semibold mb-1">Unit Kendaraan</p>
                <p class="font-semibold">{{ $transaction->motor?->full_name }}</p>
                <p>Tahun {{ $transaction->motor?->year }} · {{ $transaction->motor?->color }}</p>
                <p class="font-display font-bold mt-1">{{ $transaction->motor?->plate_number }}</p>
                <p class="text-[12px] text-muted">No. Rangka: {{ $transaction->motor?->chassis_number }}</p>
                <p class="text-[12px] text-muted">No. Mesin: {{ $transaction->motor?->engine_number }}</p>
            </div>
        </div>

        <table class="w-full my-4 text-[14px]">
            <tr class="border-b border-border">
                <td class="py-2 text-muted">Metode Pembayaran</td>
                <td class="py-2 text-right font-semibold">{{ $transaction->payment_method_label }}</td>
            </tr>
            <tr class="border-b border-border">
                <td class="py-2 text-muted">Total Harga</td>
                <td class="py-2 text-right font-display text-[20px] font-bold tabular-nums">{{ Format::rupiah($transaction->total_price) }}</td>
            </tr>
            @if($transaction->payment_method === 'kredit')
                <tr class="border-b border-border">
                    <td class="py-2 text-muted">Uang Muka (DP)</td>
                    <td class="py-2 text-right font-semibold tabular-nums">{{ Format::rupiah($transaction->dp_amount) }}</td>
                </tr>
                <tr class="border-b border-border">
                    <td class="py-2 text-muted">Sisa Pembayaran</td>
                    <td class="py-2 text-right font-semibold tabular-nums">{{ Format::rupiah($transaction->remaining_amount) }}</td>
                </tr>
            @endif
        </table>

        <div class="grid grid-cols-2 gap-8 pt-10 text-center text-[13px]">
            <div>
                <p class="mb-14">Pembeli,</p>
                <p class="font-semibold border-t border-text pt-1 inline-block min-w-[160px]">{{ $transaction->buyer_name }}</p>
            </div>
            <div>
                <p class="mb-14">Adi Motor Semarang,</p>
                <p class="font-semibold border-t border-text pt-1 inline-block min-w-[160px]">{{ $transaction->processedBy?->name ?? 'Admin' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
