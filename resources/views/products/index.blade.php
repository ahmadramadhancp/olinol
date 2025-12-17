<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-6">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Kelola Produk
            </h2>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-emerald-500/20 border border-emerald-400/30 text-white px-4 py-3 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-500/20 border border-red-400/30 text-white px-4 py-3 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Search and Filter -->
            <div class="bg-gradient-to-br from-gray-700 via-gray-800 to-gray-900 backdrop-blur-sm rounded-xl shadow-xl border border-gray-600/40 p-6 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="relative flex-1">
                        <input type="text" id="searchInput" placeholder="Cari produk..." class="w-full bg-gray-600 border border-gray-500 text-white placeholder-gray-400 rounded-lg px-4 py-2.5 pl-10 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <div class="flex items-center gap-4">
                        <select class="bg-gray-600 border border-gray-500 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" id="categoryFilter">
                            <option value="">Semua Kategori</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select class="bg-gray-600 border border-gray-500 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all" id="stockFilter">
                            <option value="">Semua Stok</option>
                            <option value="low">Stok Menipis</option>
                            <option value="available">Stok Tersedia</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products List -->
            @if($products->count() > 0)
                <div class="overflow-x-auto rounded-lg border border-gray-600/40">
                    <table class="w-full">
                        <thead class="bg-gray-600/30">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Stok</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-white uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-600/30">
                            @foreach($products as $index => $product)
                                <tr class="hover:bg-gray-600/20 transition-colors duration-150"
                                    data-stock-status="{{ $product->stock <= $product->minimum_stock ? 'low' : 'available' }}">
                                    <!-- Number -->
                                    <td class="px-4 py-3 text-sm font-medium text-white">{{ $products->firstItem() + $index }}</td>

                                    <!-- Product Name & Code -->
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-medium text-white">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            <span class="font-mono bg-gray-700/50 px-1.5 py-0.5 rounded">{{ $product->code }}</span>
                                        </div>
                                    </td>

                                    <!-- Category -->
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-500/20 text-white border border-purple-400/30">
                                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                                        </span>
                                    </td>

                                    <!-- Stock -->
                                    <td class="px-4 py-3 text-sm">
                                        <span class="font-semibold text-white">{{ $product->stock }}</span>
                                        <span class="text-gray-400">/{{ $product->minimum_stock }}</span>
                                    </td>

                                    <!-- Price -->
                                    <td class="px-4 py-3 text-sm font-semibold text-white">
                                        Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                    </td>

                                    <!-- Status Badge -->
                                    <td class="px-4 py-3 text-sm">
                                        @if($product->stock <= $product->minimum_stock)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/20 text-white border border-red-400/30">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                Menipis
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/20 text-white border border-emerald-400/30">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Aman
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button" 
                                                    onclick="openRestockModal{{ $product->id }}()"
                                                    class="inline-flex items-center px-3 py-1.5 bg-emerald-500/20 hover:bg-emerald-500/30 text-white font-medium rounded-lg transition-all duration-200 border border-emerald-400/30 text-sm">
                                                <i class="bi bi-plus-circle mr-1"></i> Restok
                                            </button>
                                            <a href="{{ route('products.edit', $product) }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-blue-500/20 hover:bg-blue-500/30 text-white font-medium rounded-lg transition-all duration-200 border border-blue-400/30 text-sm">
                                                <i class="bi bi-pencil mr-1"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline-block" id="deleteForm{{ $product->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        onclick="deleteProduct{{ $product->id }}()"
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 text-white font-medium rounded-lg transition-all duration-200 border border-red-400/30 text-sm">
                                                    <i class="bi bi-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <script>
                                function deleteProduct{{ $product->id }}() {
                                    if (confirm('Apakah Anda yakin ingin menghapus produk ini?\n\nProduk: {{ str_replace("'", "\\'", $product->name) }}\n\nProduk yang dihapus tidak dapat dikembalikan!')) {
                                        document.getElementById('deleteForm{{ $product->id }}').submit();
                                    }
                                }
                                </script>
                                
                                <!-- Restock Modal -->
                                <div id="restockModal{{ $product->id }}" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
                                    <div class="bg-gradient-to-br from-gray-700 via-gray-800 to-gray-900 rounded-2xl shadow-2xl border border-gray-600/40 max-w-md w-full transform transition-all">
                                        <!-- Header -->
                                        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4 rounded-t-2xl">
                                            <div class="flex items-center justify-between">
                                                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                    </svg>
                                                    Restok Produk
                                                </h3>
                                                <button type="button" onclick="closeRestockModal{{ $product->id }}()" class="text-white hover:text-gray-200 transition-colors">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Body -->
                                        <form id="restockForm{{ $product->id }}" method="POST" action="{{ route('products.update', $product) }}" class="p-6 space-y-4">
                                            @csrf
                                            @method('PUT')
                                            
                                            <!-- Product Info -->
                                            <div class="bg-gray-700/50 rounded-lg p-4 border border-gray-600/40">
                                                <p class="text-gray-300 text-sm mb-1">Produk</p>
                                                <p class="text-white font-bold text-lg">{{ $product->name }}</p>
                                                <div class="mt-2 flex items-center gap-4 text-sm">
                                                    <div>
                                                        <span class="text-gray-400">Stok Saat Ini:</span>
                                                        <span class="text-white font-semibold ml-1" id="currentStock{{ $product->id }}">{{ $product->stock }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-gray-400">Min. Stok:</span>
                                                        <span class="text-white font-semibold ml-1">{{ $product->minimum_stock }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Hidden fields to preserve other data -->
                                            <input type="hidden" name="name" value="{{ $product->name }}">
                                            <input type="hidden" name="code" value="{{ $product->code }}">
                                            <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                                            <input type="hidden" name="supplier_id" value="{{ $product->supplier_id }}">
                                            <input type="hidden" name="buy_price" value="{{ $product->buy_price }}">
                                            <input type="hidden" name="sell_price" value="{{ $product->sell_price }}">
                                            <input type="hidden" name="minimum_stock" value="{{ $product->minimum_stock }}">
                                            <input type="hidden" name="description" value="{{ $product->description }}">
                                            
                                            <!-- Restock Amount -->
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-200 mb-2">Jumlah Restok</label>
                                                <input type="number" 
                                                       name="restock_amount" 
                                                       id="restockAmount{{ $product->id }}"
                                                       min="1" 
                                                       value="10"
                                                       required
                                                       oninput="updateNewStock{{ $product->id }}()"
                                                       class="w-full bg-gray-600 border-2 border-gray-500 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-lg font-semibold">
                                            </div>
                                            
                                            <!-- New Stock Preview -->
                                            <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-lg p-4">
                                                <p class="text-gray-300 text-sm mb-1">Stok Setelah Restok</p>
                                                <p class="text-emerald-400 font-bold text-2xl" id="newStock{{ $product->id }}">{{ $product->stock + 10 }}</p>
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="flex gap-3 pt-2">
                                                <button type="button" 
                                                        onclick="closeRestockModal{{ $product->id }}()"
                                                        class="flex-1 px-4 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all font-medium">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                        class="flex-1 px-4 py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white rounded-lg transition-all font-semibold shadow-lg hover:shadow-xl">
                                                    Konfirmasi Restok
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                
                                <script>
                                function openRestockModal{{ $product->id }}() {
                                    document.getElementById('restockModal{{ $product->id }}').classList.remove('hidden');
                                    document.getElementById('restockModal{{ $product->id }}').classList.add('flex');
                                    document.body.style.overflow = 'hidden';
                                }
                                
                                function closeRestockModal{{ $product->id }}() {
                                    document.getElementById('restockModal{{ $product->id }}').classList.add('hidden');
                                    document.getElementById('restockModal{{ $product->id }}').classList.remove('flex');
                                    document.body.style.overflow = 'auto';
                                }
                                
                                function updateNewStock{{ $product->id }}() {
                                    const currentStock = {{ $product->stock }};
                                    const restockAmount = parseInt(document.getElementById('restockAmount{{ $product->id }}').value) || 0;
                                    const newStock = currentStock + restockAmount;
                                    document.getElementById('newStock{{ $product->id }}').textContent = newStock;
                                }
                                
                                // Close modal when clicking outside
                                document.getElementById('restockModal{{ $product->id }}').addEventListener('click', function(e) {
                                    if (e.target === this) {
                                        closeRestockModal{{ $product->id }}();
                                    }
                                });
                                </script>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="bg-gradient-to-br from-gray-700 via-gray-800 to-gray-900 rounded-xl shadow-lg border border-gray-600/40 py-16">
                    <div class="flex flex-col items-center justify-center">
                        <svg class="w-24 h-24 text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"></path>
                        </svg>
                        <p class="text-gray-300 text-xl font-medium mb-2">Belum ada produk</p>
                        <p class="text-gray-400 mb-6">Mulai tambahkan produk untuk mengelola inventory</p>
                        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Tambah Produk Pertama
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        // Simple search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr[data-stock-status]');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // Filter functionality
        document.getElementById('categoryFilter').addEventListener('change', function() {
            filterProducts();
        });

        document.getElementById('stockFilter').addEventListener('change', function() {
            filterProducts();
        });

        function filterProducts() {
            const categoryFilter = document.getElementById('categoryFilter').value.toLowerCase();
            const stockFilter = document.getElementById('stockFilter').value;
            const rows = document.querySelectorAll('tbody tr[data-stock-status]');
            
            rows.forEach(row => {
                let showRow = true;
                const rowText = row.textContent.toLowerCase();
                const stockStatus = row.getAttribute('data-stock-status');
                
                // Category filter
                if (categoryFilter) {
                    if (!rowText.includes(categoryFilter)) {
                        showRow = false;
                    }
                }
                
                // Stock filter
                if (stockFilter && showRow) {
                    if (stockFilter === 'low' && stockStatus !== 'low') {
                        showRow = false;
                    } else if (stockFilter === 'available' && stockStatus !== 'available') {
                        showRow = false;
                    }
                }
                
                row.style.display = showRow ? '' : 'none';
            });
        }
    </script>
    @endpush
</x-app-layout>