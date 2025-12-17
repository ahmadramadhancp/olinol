<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dwh\FactSales;
use App\Models\Dwh\FactInventory;
use App\Models\Dwh\FactProductPerformance;
use App\Models\Dwh\DimTime;
use Illuminate\Support\Facades\DB;

class DashboardDwhController extends Controller
{
    public function index()
    {
        // --- 1. FACT SALES: Ringkasan Penjualan ---
        $totalRevenue = FactSales::sum('total_amount');
        $totalTransactions = FactSales::count();
        
        // Grafik Tren Penjualan (Per Bulan)
        // Kita join ke dim_time untuk dapat nama bulan/tahun
        $salesTrend = FactSales::join('dim_time', 'fact_sales.sk_time', '=', 'dim_time.sk_time')
            ->select(
                DB::raw("CONCAT(dim_time.year, '-', dim_time.month) as period"),
                DB::raw('SUM(fact_sales.total_amount) as total')
            )
            ->groupBy('dim_time.year', 'dim_time.month')
            ->orderBy('dim_time.year', 'asc')
            ->orderBy('dim_time.month', 'asc')
            ->limit(12) // 12 Bulan terakhir
            ->get();

        // Metode Pembayaran Terpopuler
        $paymentStats = FactSales::join('dim_payment_method', 'fact_sales.sk_payment_method', '=', 'dim_payment_method.sk_payment_method')
            ->select('dim_payment_method.payment_method_name', DB::raw('COUNT(*) as count'))
            ->groupBy('dim_payment_method.payment_method_name')
            ->get();

        // --- 2. FACT PRODUCT PERFORMANCE: Produk Terbaik ---
        // Top 5 Produk berdasarkan Profit Margin Tertinggi (Rata-rata)
        // Catatan: Sesuaikan nama kolom 'profit_margin' atau 'total_profit' dengan tabel fakta Anda
        $topProducts = FactProductPerformance::join('dim_product', 'fact_product_performance.sk_product', '=', 'dim_product.sk_product')
            ->select(
                'dim_product.product_name',
                'fact_product_performance.quantity_sold',
                'fact_product_performance.total_sales',
                // Jika kolom profit belum ada, kita hitung manual: (Sales - Cost)
                // DB::raw('(fact_product_performance.total_sales - fact_product_performance.total_cost) as profit') 
            )
            ->orderBy('fact_product_performance.total_sales', 'desc')
            ->limit(5)
            ->get();

        // --- 3. FACT INVENTORY: Nilai Aset ---
        // Kita ambil snapshot terakhir (sk_time terbesar) untuk melihat stok SAAT INI
        $latestTime = FactInventory::max('sk_time');
        
        // Asumsi kolom: stock_quantity dan stock_value
        $totalStockValue = FactInventory::where('sk_time', $latestTime)
            ->sum('stock_value'); 

        $totalItemsInStock = FactInventory::where('sk_time', $latestTime)
            ->sum('stock_quantity');

        return view('dashboard_dwh', compact(
            'totalRevenue', 
            'totalTransactions', 
            'salesTrend', 
            'paymentStats',
            'topProducts',
            'totalStockValue',
            'totalItemsInStock'
        ));
    }
}
