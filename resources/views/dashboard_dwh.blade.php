<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Executive Dashboard (DWH)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- ROW 1: KPI CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Card 1: Total Revenue -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium">Total Omset Penjualan</div>
                    <div class="text-3xl font-bold text-gray-800 mt-2">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ $totalTransactions }} Transaksi Total</div>
                </div>

                <!-- Card 2: Inventory Value -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium">Nilai Aset Stok (Saat Ini)</div>
                    <div class="text-3xl font-bold text-gray-800 mt-2">
                        Rp {{ number_format($totalStockValue, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ number_format($totalItemsInStock) }} Unit Barang</div>
                </div>

                <!-- Card 3: Top Product Sales -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm font-medium">Produk Terlaris (Top 1)</div>
                    <div class="text-xl font-bold text-gray-800 mt-2 truncate">
                        {{ $topProducts->first()->product_name ?? 'Belum ada data' }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">
                        Terjual: {{ $topProducts->first()->quantity_sold ?? 0 }} Unit
                    </div>
                </div>
            </div>

            <!-- ROW 2: CHARTS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Chart: Sales Trend -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Tren Penjualan Bulanan</h3>
                    <div class="relative h-64">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>

                <!-- Chart: Payment Methods -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Metode Pembayaran</h3>
                    <div class="relative h-64">
                        <canvas id="paymentChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- ROW 3: DATA TABLE -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Top 5 Produk (Berdasarkan Total Penjualan)</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Terjual (Qty)</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Omset</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($topProducts as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $product->product_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                                    {{ number_format($product->quantity_sold) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                                    Rp {{ number_format($product->total_sales, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // --- DATA PREPARATION ---
        const salesData = @json($salesTrend);
        const paymentData = @json($paymentStats);

        // --- CHART 1: SALES TREND (LINE) ---
        const ctxSales = document.getElementById('salesTrendChart').getContext('2d');
        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: salesData.map(item => item.period),
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: salesData.map(item => item.total),
                    borderColor: 'rgb(59, 130, 246)', // Blue-500
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // --- CHART 2: PAYMENT METHODS (DOUGHNUT) ---
        const ctxPayment = document.getElementById('paymentChart').getContext('2d');
        new Chart(ctxPayment, {
            type: 'doughnut',
            data: {
                labels: paymentData.map(item => item.payment_method_name),
                datasets: [{
                    data: paymentData.map(item => item.count),
                    backgroundColor: [
                        'rgb(16, 185, 129)', // Green
                        'rgb(245, 158, 11)', // Amber
                        'rgb(59, 130, 246)', // Blue
                        'rgb(239, 68, 68)',  // Red
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</x-app-layout>
