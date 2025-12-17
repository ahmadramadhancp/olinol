<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Menggunakan Model DWH
use App\Models\Dwh\FactSales;
use App\Models\Dwh\FactInventory;
use App\Models\Dwh\FactProductPerformance;
use App\Models\Dwh\DimTime;
use App\Models\Dwh\DimProduct;
use App\Models\Dwh\DimCashier;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. FILTER PERIODE (Tetap Dipertahankan) ---
        $period = $request->get('period', 'today');
        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'this_year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'custom':
                if ($request->start_date && $request->end_date) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                }
                break;
        }

        // Format tanggal untuk query ke DimTime (Asumsi kolom full_date format Y-m-d)
        $startStr = $startDate->format('Y-m-d');
        $endStr = $endDate->format('Y-m-d');

        // --- 2. MENGAMBIL DATA DARI DWH ---

        // A. FACT SALES (Penjualan & Transaksi)
        // Join ke DimTime untuk filter berdasarkan tanggal
        $salesQuery = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$startStr, $endStr]);

        $salesToday = $salesQuery->sum('fact_sales.total_amount');
        $transactionsTodayCount = $salesQuery->count();

        // B. FACT PRODUCT PERFORMANCE (Keuntungan & Produk Terlaris)
        // Join ke DimTime juga
        $perfQuery = FactProductPerformance::join('dim_time', 'fact_product_performance.sk_time', '=', 'dim_time.sk_time')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$startStr, $endStr]);

        // Asumsi kolom 'total_profit' ada. Jika tidak, ganti dengan (total_sales - total_cost)
        $profitToday = $perfQuery->sum('fact_product_performance.total_profit');

        // Top 5 Produk
        $topSellingProducts = FactProductPerformance::join('dim_time', 'fact_product_performance.sk_time', '=', 'dim_time.sk_time')
            ->join('dim_product', 'fact_product_performance.sk_product', '=', 'dim_product.sk_product')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$startStr, $endStr])
            ->select(
                'dim_product.product_name',
                DB::raw('SUM(fact_product_performance.total_sold) as total_sold'),
                DB::raw('SUM(fact_product_performance.total_revenue) as total_sales')
            )
            ->groupBy('dim_product.product_name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get()
            ->map(function($item) {
                // Mapping agar sesuai dengan struktur view yang lama (product->name)
                $item->product = (object) ['name' => $item->product_name];
                return $item;
            });

        // Top Cashiers
        $topCashiers = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->join('dim_cashier', 'fact_sales.sk_cashier', '=', 'dim_cashier.sk_cashier')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$startStr, $endStr])
            ->select(
                'dim_cashier.cashier_name',
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(fact_sales.total_amount) as total_sales')
            )
            ->groupBy('dim_cashier.cashier_name')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        // C. FACT INVENTORY (Stok Menipis & Nilai Aset)
        // Inventory adalah Snapshot. Kita ambil data TERBARU (Hari ini/Terakhir ETL jalan), 
        // BUKAN dijumlahkan selama periode filter.
        
        // Cari tanggal terakhir data inventory masuk (berdasarkan full_date di DimTime)
        $latestDate = FactInventory::join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->max('dim_time.full_date');
        
        $inventoryQuery = FactInventory::join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->where('dim_time.full_date', $latestDate);
        
        // Stok Menipis (Misal di bawah 10)
        $lowStockProductsCount = $inventoryQuery->where('fact_inventory.quantity_on_hand', '<=', 10)->count();
        
        // List Stok Menipis (untuk view)
        $lowStockProductsList = FactInventory::join('dim_product', 'fact_inventory.sk_product', '=', 'dim_product.sk_product')
            ->join('dim_time', 'fact_inventory.sk_time', '=', 'dim_time.sk_time')
            ->where('dim_time.full_date', $latestDate)
            ->where('fact_inventory.quantity_on_hand', '<=', 10)
            ->select('dim_product.product_name as name', 'fact_inventory.quantity_on_hand as stock', 'dim_product.source_product_id as id')
            ->get();

        // Total Produk & Supplier (Ambil dari Dimensi)
        $totalProducts = DimProduct::count();
        // $totalSuppliers = DimSupplier::count(); // Jika ada DimSupplier
        $totalSuppliers = 0; // Placeholder jika belum ada

        // D. GRAFIK PENJUALAN
        // Tentukan rentang tanggal khusus untuk grafik
        $chartStartDate = $startDate->copy();
        $chartEndDate = $endDate->copy();
        
        // Note: Logic 7 hari untuk 'today' dihapus agar sesuai request (satu hari di tengah)

        $chartStartStr = $chartStartDate->format('Y-m-d');
        $chartEndStr = $chartEndDate->format('Y-m-d');

        // Grafik harian untuk periode chart
        $salesDataChart = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$chartStartStr, $chartEndStr])
            ->select(DB::raw('DATE(dim_time.full_date) as full_date'), DB::raw('SUM(fact_sales.total_amount) as total'))
            ->groupBy(DB::raw('DATE(dim_time.full_date)'))
            ->orderBy(DB::raw('DATE(dim_time.full_date)'))
            ->get();

        // Grafik Profit harian
        $profitDataChart = FactProductPerformance::join('dim_time', 'fact_product_performance.sk_time', '=', 'dim_time.sk_time')
            ->whereRaw('DATE(dim_time.full_date) BETWEEN ? AND ?', [$chartStartStr, $chartEndStr])
            ->select(DB::raw('DATE(dim_time.full_date) as full_date'), DB::raw('SUM(fact_product_performance.total_profit) as total'))
            ->groupBy(DB::raw('DATE(dim_time.full_date)'))
            ->orderBy(DB::raw('DATE(dim_time.full_date)'))
            ->get();

        $chartLabels = [];
        $finalSalesValues = [];
        $finalProfitValues = [];
        
        // Cek apakah rentang hanya 1 hari
        $daysDiff = $chartStartDate->diffInDays($chartEndDate);
        $isSingleDay = $daysDiff == 0;

        if ($isSingleDay) {
            // Jika 1 hari, tambahkan padding kosong kiri-kanan agar titik berada di tengah
            $dateLabel = $chartStartDate->format('d M');
            $chartLabels = ['', $dateLabel, ''];
            
            $salesVal = 0;
            $profitVal = 0;

            // Ambil data (jika ada)
            if ($salesDataChart->isNotEmpty()) {
                $salesVal = $salesDataChart->first()->total;
            }
            if ($profitDataChart->isNotEmpty()) {
                $profitVal = $profitDataChart->first()->total;
            }

            // Data dengan padding 0 agar terbentuk grafik (gunung)
            $finalSalesValues = [0, $salesVal, 0];
            $finalProfitValues = [0, $profitVal, 0];

        } else {
            // Jika lebih dari 1 hari, generate tanggal berurutan
            $tempSales = [];
            $tempProfit = [];
            
            $currentDate = $chartStartDate->copy();
            while ($currentDate <= $chartEndDate) {
                $dateStr = $currentDate->format('Y-m-d');
                $labelStr = $currentDate->format('d M');
                $chartLabels[] = $labelStr;
                $tempSales[$dateStr] = 0;
                $tempProfit[$dateStr] = 0;
                $currentDate->addDay();
            }
            
            foreach ($salesDataChart as $data) {
                $dateKey = Carbon::parse($data->full_date)->format('Y-m-d');
                if (isset($tempSales[$dateKey])) {
                    $tempSales[$dateKey] = $data->total;
                }
            }

            foreach ($profitDataChart as $data) {
                $dateKey = Carbon::parse($data->full_date)->format('Y-m-d');
                if (isset($tempProfit[$dateKey])) {
                    $tempProfit[$dateKey] = $data->total;
                }
            }

            $finalSalesValues = array_values($tempSales);
            $finalProfitValues = array_values($tempProfit);
        }

        // Kirim semua data ke view dengan struktur variabel $stats yang SAMA
        $stats = [
            'salesToday' => $salesToday,
            'profitToday' => $profitToday,
            'transactionsTodayCount' => $transactionsTodayCount,
            'totalProducts' => $totalProducts,
            'lowStockProductsCount' => $lowStockProductsCount,
            'lowStockProductsList' => $lowStockProductsList,
            'totalSuppliers' => $totalSuppliers,
            'topSellingProducts' => $topSellingProducts,
            'topCashiers' => $topCashiers,
            'salesChartData' => json_encode([
                'labels' => $chartLabels, 
                'sales' => $finalSalesValues,
                'profit' => $finalProfitValues
            ]),
        ];

        return view('dashboard', compact('stats'));
    }
}
