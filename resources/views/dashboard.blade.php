<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Dashboard Overview</h1>
                <p class="text-gray-300 mt-1 text-sm">Ringkasan Performa Bisnis & Inventaris</p>
            </div>
            <div class="text-right">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-gray-800 border border-gray-700 shadow-sm">
                    <div class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></div>
                    <p class="text-xs text-gray-300">Data per: {{ now()->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        
        <!-- FILTER SECTION -->
        <div class="bg-gray-900/40 backdrop-blur-xl rounded-3xl shadow-2xl p-6 animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="rounded-2xl">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="period" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Filter Periode</label>
                        <div class="relative group">
                            <select name="period" id="period" class="w-full pl-4 pr-10 py-3 border border-gray-700/50 bg-gray-800 text-white rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none transition-all cursor-pointer hover:bg-gray-700" onchange="toggleCustomDate()">
                                <option value="today" {{ request('period', 'today') == 'today' ? 'selected' : '' }} class="bg-gray-800 text-white">Hari Ini</option>
                                <option value="this_week" {{ request('period') == 'this_week' ? 'selected' : '' }} class="bg-gray-800 text-white">Minggu Ini</option>
                                <option value="this_month" {{ request('period') == 'this_month' ? 'selected' : '' }} class="bg-gray-800 text-white">Bulan Ini</option>
                                <option value="last_month" {{ request('period') == 'last_month' ? 'selected' : '' }} class="bg-gray-800 text-white">Bulan Lalu</option>
                                <option value="this_year" {{ request('period') == 'this_year' ? 'selected' : '' }} class="bg-gray-800 text-white">Tahun Ini</option>
                                <option value="custom" {{ request('period') == 'custom' ? 'selected' : '' }} class="bg-gray-800 text-white">Periode Kustom</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none group-hover:text-blue-400 transition-colors">
                                <i class="bi bi-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div id="customDateRange" class="flex gap-3" style="{{ request('period') == 'custom' ? '' : 'display: none;' }}">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Dari</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-3 border border-gray-700/50 bg-gray-800 text-white rounded-2xl focus:ring-blue-500 focus:border-blue-500 transition-all hover:bg-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Sampai</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-3 border border-gray-700/50 bg-gray-800 text-white rounded-2xl focus:ring-blue-500 focus:border-blue-500 transition-all hover:bg-gray-700">
                        </div>
                    </div>
                    
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white rounded-xl transition-all shadow-lg shadow-blue-500/20 font-bold flex items-center transform hover:-translate-y-0.5 active:translate-y-0">
                        <i class="bi bi-funnel-fill mr-2 text-sm"></i>Terapkan
                    </button>
                </form>
            </div>
        </div>

        <!-- KEY METRICS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Sales Card -->
            <div class="bg-gradient-to-br from-blue-500/50 to-blue-700/70 p-6 rounded-2xl border-2 border-blue-400/60 shadow-lg shadow-blue-400/30 relative overflow-hidden group hover:border-blue-300 hover:shadow-blue-300/40 transition-all duration-300">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-400/15 rounded-full blur-2xl group-hover:bg-blue-400/25 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-currency-dollar text-6xl text-blue-300"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Total Penjualan</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">Rp {{ number_format($stats['salesToday'], 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center text-xs text-blue-400 relative z-10">
                    <i class="bi bi-graph-up mr-1"></i> Gross Revenue
                </div>
            </div>

            <!-- Profit Card -->
            <div class="bg-gradient-to-br from-emerald-600/40 to-emerald-900/60 p-6 rounded-2xl border-2 border-emerald-500/50 shadow-lg shadow-emerald-500/20 relative overflow-hidden group hover:border-emerald-400 hover:shadow-emerald-400/30 transition-all duration-300">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-wallet2 text-6xl text-emerald-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Total Profit</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">Rp {{ number_format($stats['profitToday'], 0, ',', '.') }}</p>
                <div class="mt-2 flex items-center text-xs text-emerald-600 dark:text-emerald-300 relative z-10">
                    <i class="bi bi-check-circle mr-1"></i> Net Profit
                </div>
            </div>

            <!-- Transactions Card -->
            <div class="bg-gradient-to-br from-purple-600/40 to-purple-900/60 p-6 rounded-2xl border-2 border-purple-500/50 shadow-lg shadow-purple-500/20 relative overflow-hidden group hover:border-purple-400 hover:shadow-purple-400/30 transition-all duration-300">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-receipt text-6xl text-purple-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Transaksi</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">{{ $stats['transactionsTodayCount'] }}</p>
                <div class="mt-2 flex items-center text-xs text-purple-600 dark:text-purple-300 relative z-10">
                    <i class="bi bi-ticket-perforated mr-1"></i> Struk Tercetak
                </div>
            </div>

            <!-- Inventory Card -->
            <div class="bg-gradient-to-br from-red-600/40 to-red-900/60 p-6 rounded-2xl border-2 border-red-500/50 shadow-lg shadow-red-500/20 relative overflow-hidden group hover:border-red-400 hover:shadow-red-400/30 transition-all duration-300">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="bi bi-box-seam text-6xl text-red-400"></i>
                </div>
                <p class="text-gray-300 text-xs uppercase tracking-wider font-medium relative z-10">Stok Menipis</p>
                <p class="text-2xl font-bold text-white mt-2 relative z-10">{{ $stats['lowStockProductsCount'] }} <span class="text-sm font-normal text-gray-400">/ {{ $stats['totalProducts'] }} SKU</span></p>
                <div class="mt-2 flex items-center text-xs text-red-600 dark:text-red-300 relative z-10">
                    <i class="bi bi-exclamation-triangle mr-1"></i> Perlu Restock
                </div>
            </div>
        </div>

        <!-- MAIN CHARTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Sales Trend Chart -->
            <div class="lg:col-span-2 bg-gradient-to-br from-indigo-700/60 to-gray-700 p-6 rounded-2xl border-2 border-indigo-400/60 shadow-xl shadow-indigo-400/20">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white font-bold text-lg">Tren Penjualan</h3>
                    <span class="text-xs text-indigo-200 bg-indigo-500/30 px-3 py-1 rounded-full font-medium border border-indigo-400/40">Grafik Harian</span>
                </div>
                <div class="w-full" style="height: 450px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <!-- Right Column: Top Products & Top Cashiers -->
            <div class="flex flex-col gap-6">
                <!-- Top Products List -->
                <div class="bg-gradient-to-br from-cyan-900/50 to-gray-700 p-6 rounded-2xl border-2 border-cyan-500/50 shadow-xl shadow-cyan-500/10">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-white font-bold text-lg">Top Produk</h3>
                        <span class="text-xs text-cyan-200 bg-cyan-500/20 px-3 py-1 rounded-full font-medium border border-cyan-500/30">By Revenue</span>
                    </div>
                    <div class="overflow-y-auto pr-2" style="max-height: 280px;">
                        <div class="space-y-3">
                            @forelse($stats['topSellingProducts'] as $index => $item)
                                <div class="flex items-center justify-between p-3 bg-gray-700/70 rounded-xl hover:bg-cyan-500/20 hover:border-cyan-400/50 transition-all duration-300 group border border-gray-600">
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold text-white shadow-lg {{ $index == 0 ? 'bg-gradient-to-br from-yellow-400 to-yellow-600' : ($index == 1 ? 'bg-gradient-to-br from-gray-400 to-gray-500' : ($index == 2 ? 'bg-gradient-to-br from-orange-400 to-orange-600' : 'bg-gray-700 text-gray-400')) }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-white text-sm font-medium truncate max-w-[150px] group-hover:text-cyan-300 transition-colors" title="{{ $item->product->name ?? 'Unknown' }}">
                                                {{ $item->product->name ?? 'Unknown' }}
                                            </p>
                                            <p class="text-gray-300 text-xs mt-0.5">
                                                {{ number_format($item->total_sold ?? 0, 0, ',', '.') }} Terjual
                                            </p>
                                        </div>
                                    </div>
                                    <p class="text-white font-bold text-sm whitespace-nowrap">
                                        Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-400 text-sm">
                                    Belum ada data penjualan
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Top Cashiers List -->
                <div class="bg-gradient-to-br from-fuchsia-900/50 to-gray-700 p-6 rounded-2xl border-2 border-fuchsia-500/50 shadow-xl shadow-fuchsia-500/10">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-white font-bold text-lg">Top Kasir</h3>
                        <span class="text-xs text-fuchsia-200 bg-fuchsia-500/20 px-3 py-1 rounded-full font-medium border border-fuchsia-500/30">By Revenue</span>
                    </div>
                    <div class="overflow-y-auto pr-2" style="max-height: 280px;">
                        <div class="space-y-3">
                            @forelse($stats['topCashiers'] as $index => $item)
                                <div class="flex items-center justify-between p-3 bg-gray-700/70 rounded-xl hover:bg-fuchsia-500/20 hover:border-fuchsia-400/50 transition-all duration-300 group border border-gray-600">
                                    <div class="flex items-center gap-3">
                                        <div class="w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold text-white shadow-lg {{ $index == 0 ? 'bg-gradient-to-br from-yellow-400 to-yellow-600' : ($index == 1 ? 'bg-gradient-to-br from-gray-400 to-gray-500' : ($index == 2 ? 'bg-gradient-to-br from-orange-400 to-orange-600' : 'bg-gray-700 text-gray-400')) }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-white text-sm font-medium truncate max-w-[150px] group-hover:text-fuchsia-300 transition-colors">
                                                {{ $item->cashier_name }}
                                            </p>
                                            <p class="text-gray-300 text-xs mt-0.5">
                                                {{ $item->total_transactions }} Transaksi
                                            </p>
                                        </div>
                                    </div>
                                    <p class="text-white font-bold text-sm whitespace-nowrap">
                                        Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                                    </p>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-400 text-sm">
                                    Belum ada data kasir
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- INVENTORY & ALERTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Inventory Status -->
            <div class="bg-gradient-to-br from-teal-900/50 to-gray-700 p-6 rounded-2xl border-2 border-teal-500/50 shadow-xl shadow-teal-500/10">
                <h3 class="text-white font-bold text-lg mb-6">Status Inventaris</h3>
                <div class="flex items-center justify-center h-48 relative">
                    <canvas id="inventoryChart"></canvas>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4 text-center">
                    <div class="p-3 bg-gray-700/70 rounded-xl border-2 border-green-500/50 shadow-lg shadow-green-500/20 hover:border-green-400/70 transition-all">
                        <p class="text-xs text-green-200 font-medium">Stok Aman</p>
                        <p class="text-lg font-bold text-green-400">{{ $stats['totalProducts'] - $stats['lowStockProductsCount'] }}</p>
                    </div>
                    <div class="p-3 bg-gray-700/70 rounded-xl border-2 border-red-500/50 shadow-lg shadow-red-500/20 hover:border-red-400/70 transition-all">
                        <p class="text-xs text-red-200 font-medium">Stok Menipis</p>
                        <p class="text-lg font-bold text-red-400">{{ $stats['lowStockProductsCount'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Low Stock List -->
            <div class="lg:col-span-2 bg-gradient-to-br from-orange-900/50 to-gray-700 rounded-2xl border-2 border-orange-500/50 shadow-xl shadow-orange-500/10 overflow-hidden">
                <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                    <h3 class="text-white font-bold text-lg">Peringatan Stok Menipis</h3>
                    <span class="text-xs bg-red-500/20 text-red-200 px-3 py-1 rounded-full border border-red-500/30 animate-pulse">Segera Restock</span>
                </div>
                <div class="overflow-x-auto overflow-y-auto" style="max-height: 350px;">
                    <table class="w-full text-left">
                        <thead class="bg-gray-700 text-gray-300 text-xs uppercase sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-3 font-medium">Produk</th>
                                <th class="px-6 py-3 font-medium">Sisa Stok</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @forelse($stats['lowStockProductsList'] as $product)
                                <tr class="hover:bg-orange-500/20 hover:border-l-4 hover:border-l-orange-400 transition-all duration-300">
                                    <td class="px-6 py-4">
                                        <p class="text-white text-sm font-medium">{{ $product->name }}</p>
                                        <p class="text-gray-400 text-xs">ID: {{ $product->id }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-red-400 font-bold text-sm">{{ $product->stock }} Unit</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="w-24 h-1.5 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-red-500" style="width: {{ min(($product->stock / 10) * 100, 100) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button onclick="showRestockModal('{{ $product->id }}', '{{ $product->name }}')" class="text-xs bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-500 hover:to-orange-600 text-white px-3 py-1.5 rounded-lg transition-all shadow-md hover:shadow-orange-500/30 border border-orange-500/50">
                                            Restock
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 text-sm">
                                        <i class="bi bi-check-circle text-2xl mb-2 block text-green-500/50"></i>
                                        Semua stok aman terkendali
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggleCustomDate() {
            const period = document.getElementById('period').value;
            const customDateRange = document.getElementById('customDateRange');
            if (period === 'custom') {
                customDateRange.style.display = 'flex';
            } else {
                customDateRange.style.display = 'none';
            }
        }

        // --- 1. SALES CHART (Line) ---
        const ctxSales = document.getElementById('salesChart').getContext('2d');
        const salesData = {!! $stats['salesChartData'] !!};
        
        // Check if we have a single data point (with padding)
        const isSinglePoint = salesData.labels.length === 3 && salesData.labels[0] === '' && salesData.labels[2] === '';

        const gradientSales = ctxSales.createLinearGradient(0, 0, 0, 400);
        gradientSales.addColorStop(0, 'rgba(59, 130, 246, 0.5)');
        gradientSales.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

        const gradientProfit = ctxSales.createLinearGradient(0, 0, 0, 400);
        gradientProfit.addColorStop(0, 'rgba(16, 185, 129, 0.5)');
        gradientProfit.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(ctxSales, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [
                    {
                        label: 'Penjualan',
                        data: salesData.sales,
                        borderColor: '#3b82f6',
                        backgroundColor: gradientSales,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: (ctx) => {
                            if (isSinglePoint) {
                                return ctx.chart.data.labels[ctx.dataIndex] === '' ? 0 : 6;
                            }
                            return 0;
                        },
                        pointHoverRadius: (ctx) => {
                            if (isSinglePoint) {
                                return ctx.chart.data.labels[ctx.dataIndex] === '' ? 0 : 8;
                            }
                            return 6;
                        },
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        spanGaps: false
                    },
                    {
                        label: 'Profit',
                        data: salesData.profit,
                        borderColor: '#10b981',
                        backgroundColor: gradientProfit,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: (ctx) => {
                            if (isSinglePoint) {
                                return ctx.chart.data.labels[ctx.dataIndex] === '' ? 0 : 6;
                            }
                            return 0;
                        },
                        pointHoverRadius: (ctx) => {
                            if (isSinglePoint) {
                                return ctx.chart.data.labels[ctx.dataIndex] === '' ? 0 : 8;
                            }
                            return 6;
                        },
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        spanGaps: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: false,
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleColor: '#9ca3af',
                        bodyColor: '#fff',
                        borderColor: 'rgba(75, 85, 99, 0.5)',
                        borderWidth: 1,
                        filter: function(tooltipItem) {
                            return tooltipItem.label !== '';
                        },
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '20%',
                        grid: { color: 'rgba(156, 163, 175, 0.1)', drawBorder: false },
                        ticks: { color: '#9ca3af', font: { size: 10 }, callback: function(value) {
                            if(value >= 1000000) return (value/1000000) + 'jt';
                            if(value >= 1000) return (value/1000) + 'rb';
                            return value;
                        }}
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af', font: { size: 10 }, maxRotation: 0 }
                    }
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false }
            }
        });

        // --- 3. INVENTORY CHART (Doughnut) ---
        const ctxInv = document.getElementById('inventoryChart').getContext('2d');
        const totalProducts = {{ $stats['totalProducts'] }};
        const lowStock = {{ $stats['lowStockProductsCount'] }};
        const safeStock = totalProducts - lowStock;

        new Chart(ctxInv, {
            type: 'doughnut',
            data: {
                labels: ['Aman', 'Menipis'],
                datasets: [{
                    data: [safeStock, lowStock],
                    backgroundColor: ['#22c55e', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' Item';
                            }
                        }
                    }
                }
            }
        });

        function showRestockModal(id, name) {
            alert('Fitur Restock untuk ' + name + ' (ID: ' + id + ') akan diarahkan ke modul Pembelian.');
        }
    </script>

    <style>
        /* Custom Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(31, 41, 55, 0.5);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.6), rgba(147, 51, 234, 0.6));
            border-radius: 10px;
            border: 2px solid rgba(31, 41, 55, 0.5);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, rgba(59, 130, 246, 0.8), rgba(147, 51, 234, 0.8));
        }
        
        /* Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(59, 130, 246, 0.6) rgba(31, 41, 55, 0.5);
        }
    </style>
</x-app-layout>








