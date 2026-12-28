<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Motor;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::with(['motor:id,brand,model,plate_number,year,color', 'sales:id,name']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('buyer_name', 'like', "%{$search}%")
                    ->orWhere('buyer_phone', 'like', "%{$search}%")
                    ->orWhereHas('motor', function ($mq) use ($search) {
                        $mq->where('plate_number', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('model', 'like', "%{$search}%");
                    });
            });
        }

        if ($method = $request->input('payment_method')) {
            if (in_array($method, ['tunai', 'kredit'], true)) {
                $query->where('payment_method', $method);
            }
        }

        $transactions = $query->latest('transaction_date')->latest('id')->paginate(15)->withQueryString();

        $summary = [
            'count' => Transaction::count(),
            'revenue' => (int) Transaction::sum('total_price'),
            'profit' => (int) Transaction::sum('gross_profit'),
        ];

        return view('transactions.index', compact('transactions', 'summary'));
    }

    public function create(Request $request): View
    {
        $motors = Motor::whereIn('status', ['ready', 'booked'])
            ->with('bookedBy:id,name')
            ->orderByRaw("CASE status WHEN 'booked' THEN 1 WHEN 'ready' THEN 2 END")
            ->orderBy('brand')
            ->get();

        $salesUsers = User::where('is_active', true)
            ->orderByRaw("CASE role WHEN 'sales' THEN 1 WHEN 'admin' THEN 2 WHEN 'pemilik' THEN 3 END")
            ->orderBy('name')
            ->get();

        $selectedMotorId = $request->integer('motor_id') ?: null;

        return view('transactions.create', compact('motors', 'salesUsers', 'selectedMotorId'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Bersihkan input angka dari karakter non-digit jika ada
        $request->merge([
            'total_price' => (int) preg_replace('/\D/', '', (string) $request->input('total_price')),
            'dp_amount' => (int) preg_replace('/\D/', '', (string) $request->input('dp_amount', '0')),
            'buyer_ktp' => preg_replace('/\D/', '', (string) $request->input('buyer_ktp')),
            'buyer_kk' => $request->filled('buyer_kk') ? preg_replace('/\D/', '', (string) $request->input('buyer_kk')) : null,
            'buyer_phone' => trim((string) $request->input('buyer_phone')),
        ]);

        $validated = $request->validate([
            'motor_id' => ['required', 'exists:motors,id'],
            'sales_id' => ['required', 'exists:users,id'],
            'buyer_name' => ['required', 'string', 'max:120'],
            'buyer_ktp' => ['required', 'digits:16'],
            'buyer_kk' => ['nullable', 'digits:16'],
            'buyer_phone' => ['required', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'buyer_address' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['tunai', 'kredit'])],
            'total_price' => ['required', 'integer', 'min:1'],
            'dp_amount' => ['nullable', 'integer', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'motor_id.required' => 'Pilih unit motor terlebih dahulu.',
            'sales_id.required' => 'Pilih sales yang menangani penjualan.',
            'buyer_name.required' => 'Nama pembeli wajib diisi.',
            'buyer_ktp.required' => 'No. KTP wajib diisi.',
            'buyer_ktp.digits' => 'No. KTP harus 16 digit.',
            'buyer_kk.digits' => 'No. KK harus 16 digit.',
            'buyer_phone.required' => 'No. HP pembeli wajib diisi.',
            'buyer_phone.regex' => 'Format No. HP Indonesia tidak valid (contoh: 081234567890).',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'total_price.required' => 'Total harga wajib diisi.',
            'total_price.min' => 'Total harga harus lebih dari 0.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        if ($validated['payment_method'] === 'kredit' && $validated['dp_amount'] >= $validated['total_price']) {
            return back()
                ->withInput()
                ->withErrors(['dp_amount' => 'Untuk kredit, DP harus lebih kecil dari total harga.']);
        }

        $transaction = DB::transaction(function () use ($validated) {
            $motor = Motor::where('id', $validated['motor_id'])
                ->lockForUpdate()
                ->first();

            if (! $motor || $motor->status === 'terjual') {
                return null;
            }

            $total = (int) $validated['total_price'];
            $dp = $validated['payment_method'] === 'kredit' ? (int) ($validated['dp_amount'] ?? 0) : $total;
            $remaining = $validated['payment_method'] === 'kredit' ? max(0, $total - $dp) : 0;
            $grossProfit = $total - ($motor->purchase_price + $motor->repair_cost);

            $txDate = Carbon::parse($validated['transaction_date']);
            $monthPrefix = 'INV-'.$txDate->format('Ym').'-';
            $lastSeq = Transaction::where('invoice_number', 'like', $monthPrefix.'%')->count() + 1;
            $invoiceNumber = $monthPrefix.str_pad((string) $lastSeq, 3, '0', STR_PAD_LEFT);
            while (Transaction::where('invoice_number', $invoiceNumber)->exists()) {
                $lastSeq++;
                $invoiceNumber = $monthPrefix.str_pad((string) $lastSeq, 3, '0', STR_PAD_LEFT);
            }

            $tx = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'motor_id' => $motor->id,
                'sales_id' => $validated['sales_id'],
                'processed_by' => Auth::id(),
                'buyer_name' => $validated['buyer_name'],
                'buyer_ktp' => $validated['buyer_ktp'],
                'buyer_kk' => $validated['buyer_kk'],
                'buyer_phone' => $validated['buyer_phone'],
                'buyer_address' => $validated['buyer_address'],
                'payment_method' => $validated['payment_method'],
                'total_price' => $total,
                'dp_amount' => $dp,
                'remaining_amount' => $remaining,
                'purchase_price_snapshot' => $motor->purchase_price,
                'repair_cost_snapshot' => $motor->repair_cost,
                'gross_profit' => $grossProfit,
                'transaction_date' => $txDate->toDateString(),
                'notes' => $validated['notes'],
            ]);

            $motor->update([
                'status' => 'terjual',
                'booked_by' => null,
                'booked_at' => null,
                'booking_notes' => null,
            ]);

            ActivityLog::record(
                'transaksi_baru',
                "Mencatat penjualan {$motor->full_name} ({$motor->plate_number}) kepada {$tx->buyer_name} ({$tx->payment_method_label}) senilai ".Format::rupiah($total).'.',
                $tx
            );

            return $tx;
        });

        if (! $transaction) {
            return back()
                ->withInput()
                ->with('error', 'Unit ini sudah terjual dan tidak dapat ditransaksikan lagi.');
        }

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan. Status unit berubah menjadi Terjual.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['motor', 'sales:id,name,phone', 'processedBy:id,name']);

        return view('transactions.show', compact('transaction'));
    }

    public function print(Transaction $transaction): View
    {
        $transaction->load(['motor', 'sales:id,name,phone', 'processedBy:id,name']);

        return view('transactions.print', compact('transaction'));
    }
}
