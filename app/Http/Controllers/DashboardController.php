<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Motor;
use App\Models\Setting;
use App\Models\Transaction;
use App\Support\Format;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth()->toDateString();
        $endOfMonth = $now->copy()->endOfMonth()->toDateString();

        $totalReady = Motor::where('status', 'ready')->count();
        $totalBooked = Motor::where('status', 'booked')->count();
        $totalSold = Motor::where('status', 'terjual')->count();
        $totalStockActive = $totalReady + $totalBooked;

        $minStock = Setting::minStockThreshold();
        $isLowStock = $totalReady <= $minStock;

        $soldThisMonthQuery = Transaction::whereBetween('transaction_date', [$startOfMonth, $endOfMonth]);
        $soldThisMonthCount = (clone $soldThisMonthQuery)->count();
        $revenueThisMonth = (int) (clone $soldThisMonthQuery)->sum('total_price');
        $profitThisMonth = (int) (clone $soldThisMonthQuery)->sum('gross_profit');

        // Sales terbaik bulan ini (atau keseluruhan jika bulan ini kosong)
        $topSales = Transaction::select('sales_id', DB::raw('COUNT(*) as total_units'), DB::raw('SUM(total_price) as total_omzet'))
            ->whereNotNull('sales_id')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->groupBy('sales_id')
            ->orderByDesc('total_units')
            ->orderByDesc('total_omzet')
            ->with('sales:id,name,username')
            ->first();

        $topSalesScope = 'bulan ini';
        if (! $topSales) {
            $topSales = Transaction::select('sales_id', DB::raw('COUNT(*) as total_units'), DB::raw('SUM(total_price) as total_omzet'))
                ->whereNotNull('sales_id')
                ->groupBy('sales_id')
                ->orderByDesc('total_units')
                ->orderByDesc('total_omzet')
                ->with('sales:id,name,username')
                ->first();
            $topSalesScope = 'total';
        }

        // Grafik penjualan 6 bulan terakhir
        $chartLabels = [];
        $chartUnits = [];
        $chartProfits = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $mStart = $month->copy()->startOfMonth()->toDateString();
            $mEnd = $month->copy()->endOfMonth()->toDateString();

            $row = Transaction::select(
                DB::raw('COUNT(*) as units'),
                DB::raw('COALESCE(SUM(gross_profit), 0) as profit')
            )
                ->whereBetween('transaction_date', [$mStart, $mEnd])
                ->first();

            $chartLabels[] = Format::bulanSingkat((int) $month->format('n')).' '.$month->format('y');
            $chartUnits[] = (int) ($row->units ?? 0);
            $chartProfits[] = (int) ($row->profit ?? 0);
        }

        $maxChartUnits = max(1, max($chartUnits));

        // Unit booked terbaru
        $recentBooked = Motor::where('status', 'booked')
            ->with('bookedBy:id,name')
            ->latest('booked_at')
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['motor:id,brand,model,plate_number,year', 'sales:id,name'])
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        // Log aktivitas terbaru
        $recentLogs = ActivityLog::with('user:id,name,role')
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'totalReady',
            'totalBooked',
            'totalSold',
            'totalStockActive',
            'minStock',
            'isLowStock',
            'soldThisMonthCount',
            'revenueThisMonth',
            'profitThisMonth',
            'topSales',
            'topSalesScope',
            'chartLabels',
            'chartUnits',
            'chartProfits',
            'maxChartUnits',
            'recentBooked',
            'recentTransactions',
            'recentLogs'
        ));
    }
}
