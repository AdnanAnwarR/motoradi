<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Transaction;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'penjualan');
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $txQuery = Transaction::with(['motor:id,brand,model,plate_number,year', 'sales:id,name'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $transactions = (clone $txQuery)->latest('transaction_date')->get();

        $summary = [
            'units_sold' => $transactions->count(),
            'total_revenue' => (int) $transactions->sum('total_price'),
            'total_modal' => (int) $transactions->sum(fn ($t) => $t->purchase_price_snapshot + $t->repair_cost_snapshot),
            'gross_profit' => (int) $transactions->sum('gross_profit'),
        ];

        $salesPerformance = Transaction::select(
            'sales_id',
            DB::raw('COUNT(*) as total_units'),
            DB::raw('SUM(total_price) as total_revenue'),
            DB::raw('SUM(gross_profit) as total_profit')
        )
            ->whereNotNull('sales_id')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('sales_id')
            ->orderByDesc('total_units')
            ->orderByDesc('total_revenue')
            ->with('sales:id,name,phone')
            ->get();

        $stockMotors = Motor::orderByRaw("CASE status WHEN 'ready' THEN 1 WHEN 'booked' THEN 2 WHEN 'terjual' THEN 3 ELSE 4 END")
            ->latest()
            ->get();

        $stockSummary = [
            'ready' => $stockMotors->where('status', 'ready')->count(),
            'booked' => $stockMotors->where('status', 'booked')->count(),
            'terjual' => $stockMotors->where('status', 'terjual')->count(),
            'nilai_stok_ready' => (int) $stockMotors->where('status', 'ready')->sum('sale_price'),
            'modal_stok_aktif' => (int) $stockMotors->whereIn('status', ['ready', 'booked'])->sum(fn ($m) => $m->purchase_price + $m->repair_cost),
        ];

        return view('reports.index', compact(
            'tab',
            'startDate',
            'endDate',
            'transactions',
            'summary',
            'salesPerformance',
            'stockMotors',
            'stockSummary'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'penjualan');
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $filename = match ($type) {
            'stok' => 'laporan-stok-adimotor-'.date('Ymd').'.csv',
            'sales' => 'laporan-per-sales-adimotor-'.$startDate.'-sd-'.$endDate.'.csv',
            default => 'laporan-penjualan-adimotor-'.$startDate.'-sd-'.$endDate.'.csv',
        };

        return response()->streamDownload(function () use ($type, $startDate, $endDate) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Microsoft Excel membaca karakter dengan benar
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($type === 'stok') {
                fputcsv($handle, ['Merek', 'Tipe', 'Tahun', 'Warna', 'No. Polisi', 'No. Rangka', 'No. Mesin', 'Status', 'Harga Beli', 'Biaya Perbaikan', 'Harga Jual', 'Estimasi Laba']);
                foreach (Motor::orderBy('status')->orderBy('brand')->get() as $m) {
                    fputcsv($handle, [
                        $m->brand,
                        $m->model,
                        $m->year,
                        $m->color,
                        $m->plate_number,
                        $m->chassis_number,
                        $m->engine_number,
                        $m->status_label,
                        $m->purchase_price,
                        $m->repair_cost,
                        $m->sale_price,
                        $m->estimated_profit,
                    ]);
                }
            } elseif ($type === 'sales') {
                fputcsv($handle, ['Nama Sales', 'Periode', 'Unit Terjual', 'Total Penjualan (Rp)', 'Total Laba Kotor (Rp)']);
                $rows = Transaction::select(
                    'sales_id',
                    DB::raw('COUNT(*) as total_units'),
                    DB::raw('SUM(total_price) as total_revenue'),
                    DB::raw('SUM(gross_profit) as total_profit')
                )
                    ->whereNotNull('sales_id')
                    ->whereBetween('transaction_date', [$startDate, $endDate])
                    ->groupBy('sales_id')
                    ->orderByDesc('total_units')
                    ->with('sales:id,name')
                    ->get();

                foreach ($rows as $r) {
                    fputcsv($handle, [
                        $r->sales?->name ?? '-',
                        Format::tanggal($startDate).' - '.Format::tanggal($endDate),
                        $r->total_units,
                        $r->total_revenue,
                        $r->total_profit,
                    ]);
                }
            } else {
                fputcsv($handle, ['No. Invoice', 'Tanggal', 'Unit', 'No. Polisi', 'Sales', 'Pembeli', 'No. HP', 'Pembayaran', 'Total (Rp)', 'DP (Rp)', 'Sisa (Rp)', 'Modal (Rp)', 'Laba Kotor (Rp)']);
                $rows = Transaction::with(['motor:id,brand,model,plate_number', 'sales:id,name'])
                    ->whereBetween('transaction_date', [$startDate, $endDate])
                    ->latest('transaction_date')
                    ->get();

                foreach ($rows as $t) {
                    fputcsv($handle, [
                        $t->invoice_number,
                        $t->transaction_date?->format('Y-m-d'),
                        $t->motor?->full_name ?? '-',
                        $t->motor?->plate_number ?? '-',
                        $t->sales?->name ?? '-',
                        $t->buyer_name,
                        $t->buyer_phone,
                        $t->payment_method_label,
                        $t->total_price,
                        $t->dp_amount,
                        $t->remaining_amount,
                        $t->purchase_price_snapshot + $t->repair_cost_snapshot,
                        $t->gross_profit,
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
