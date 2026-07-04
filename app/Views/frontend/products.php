<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse-soft {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-slide-up {
    animation: slide-up 0.6s ease-out forwards;
    opacity: 0;
}

.animate-slide-up:nth-child(1) { animation-delay: 0.05s; }
.animate-slide-up:nth-child(2) { animation-delay: 0.1s; }
.animate-slide-up:nth-child(3) { animation-delay: 0.15s; }
.animate-slide-up:nth-child(4) { animation-delay: 0.2s; }
.animate-slide-up:nth-child(5) { animation-delay: 0.25s; }
.animate-slide-up:nth-child(6) { animation-delay: 0.3s; }

.product-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-image {
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.gradient-shimmer {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}

.badge-pulse {
    animation: pulse-soft 2s ease-in-out infinite;
}

.price-tag {
    background: linear-gradient(135deg, #0F3B5E, #1A6B8A);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Filter Button Styles */
.filter-btn {
    transition: all 0.3s ease;
}

.filter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(15, 59, 94, 0.15);
}

.filter-btn.active {
    background: #0F3B5E;
    color: white;
    border-color: #0F3B5E;
}

/* Search Bar */
.search-input {
    transition: all 0.3s ease;
}

.search-input:focus {
    box-shadow: 0 0 0 3px rgba(15, 59, 94, 0.1);
    border-color: #0F3B5E;
}

/* Empty State */
.empty-state-icon {
    animation: float 3s ease-in-out infinite;
}

/* View toggle */
.view-btn {
    transition: all 0.3s ease;
}

.view-btn.active {
    background: #0F3B5E;
    color: white;
}
</style>

<div class="min-h-screen bg-gradient-to-b from-slate-50 via-white to-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16">
        
        <!-- Header Section -->
        <div class="text-center mb-8 sm:mb-12 animate-slide-up">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/80 backdrop-blur-sm px-3 py-1.5 text-xs font-semibold text-brand-700 ring-1 ring-slate-200 shadow-sm mb-4">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-600 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                </span>
                KATALOG PRODUK
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-slate-900">
                <span class="bg-gradient-to-r from-brand-600 to-brand-800 bg-clip-text text-transparent">
                    Temukan Produk
                </span>
                <br class="sm:hidden">
                <span class="text-slate-800">Terbaik Kami</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
                Koleksi produk unggulan yang dirancang untuk memenuhi kebutuhan bisnis Anda
            </p>
        </div>

        <!-- Filter & Search Section -->
        <div class="flex flex-col sm:flex-row gap-4 mb-8 animate-slide-up" style="animation-delay: 0.05s;">
            <!-- Search Bar -->
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           id="searchProduct"
                           placeholder="Cari produk..." 
                           class="search-input w-full rounded-xl border-slate-200 pl-10 pr-4 py-3 bg-white/80 backdrop-blur-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all">
                </div>
            </div>
            
            <!-- Category Filter -->
            <div class="flex gap-2 overflow-x-auto pb-2 sm:pb-0 scrollbar-hide">
                <button class="filter-btn active px-4 py-2 rounded-xl text-sm font-medium bg-brand-600 text-white border border-brand-600 whitespace-nowrap">
                    Semua
                </button>
                <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-slate-700 border border-slate-200 hover:border-brand-300 whitespace-nowrap">
                    Digital
                </button>
                <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-slate-700 border border-slate-200 hover:border-brand-300 whitespace-nowrap">
                    IT Services
                </button>
                <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-slate-700 border border-slate-200 hover:border-brand-300 whitespace-nowrap">
                    Software
                </button>
                <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium bg-white text-slate-700 border border-slate-200 hover:border-brand-300 whitespace-nowrap">
                    Hardware
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <?php if (empty($products)): ?>
            <div class="text-center py-16 sm:py-20">
                <div class="empty-state-icon">
                    <svg class="w-24 h-24 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="mt-6 text-xl font-semibold text-slate-900">Belum Ada Produk</h3>
                <p class="mt-2 text-slate-500">Produk akan segera hadir. Pantau terus website kami!</p>
            </div>
        <?php else: ?>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <?php foreach ($products as $index => $product): ?>
                    <div class="product-card group bg-white rounded-2xl overflow-hidden ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 animate-slide-up" 
                         style="animation-delay: <?= ($index % 4) * 0.05 + 0.1 ?>s"
                         data-category="<?= strtolower(esc($product['kategori'] ?? 'uncategorized')) ?>">
                        
                        <!-- Product Image -->
                        <div class="relative bg-gradient-to-br from-slate-50 to-brand-50/30 h-52 overflow-hidden">
                            <div class="product-image w-full h-full flex items-center justify-center">
                                <?php if (!empty($product['gambar'])): ?>
                                    <img src="<?= base_url('assets/uploads/' . $product['gambar']) ?>" 
                                         alt="<?= esc($product['nama']) ?>" 
                                         class="w-full h-full object-cover">
                                <?php else: ?>
                                    <svg class="w-20 h-20 text-slate-300 group-hover:text-brand-400 transition-colors duration-300" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                                              d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Badge -->
                            <?php if ($product['stok'] > 0 && $product['stok'] <= 5): ?>
                                <span class="badge-pulse absolute top-3 right-3 inline-flex items-center rounded-full bg-yellow-50 px-2.5 py-1 text-xs font-medium text-yellow-700 ring-1 ring-yellow-600/20">
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-1.5"></span>
                                    Stok Terbatas
                                </span>
                            <?php elseif ($product['stok'] > 0): ?>
                                <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700 ring-1 ring-green-600/20">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                                    Tersedia
                                </span>
                            <?php else: ?>
                                <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-red-600/20">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5"></span>
                                    Habis
                                </span>
                            <?php endif; ?>
                            
                            <!-- Quick View Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                <a href="<?= base_url('/product/' . $product['id']) ?>" 
                                   class="inline-flex items-center gap-2 bg-white/90 backdrop-blur-sm text-slate-900 px-4 py-2 rounded-lg text-sm font-medium hover:bg-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-2 flex-wrap">
                                <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 ring-1 ring-brand-100">
                                    <?= esc($product['kategori'] ?? 'Uncategorized') ?>
                                </span>
                                <?php if ($product['stok'] > 0): ?>
                                    <span class="text-xs text-slate-500">
                                        Stok: <?= $product['stok'] ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="text-base font-semibold text-slate-900 group-hover:text-brand-700 transition-colors line-clamp-1">
                                <?= esc($product['nama']) ?>
                            </h3>
                            
                            <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                                <?= esc($product['deskripsi'] ?? 'Tidak ada deskripsi') ?>
                            </p>
                            
                            <div class="mt-4 flex items-center justify-between pt-4 border-t border-slate-100">
                                <div>
                                    <span class="text-xs text-slate-500">Harga</span>
                                    <span class="block text-lg font-bold price-tag">
                                        Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                    </span>
                                </div>
                                
                                <?php if ($product['stok'] > 0): ?>
                                    <a href="<?= base_url('/order/create/' . $product['id']) ?>" 
                                       class="group/btn inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                        Pesan
                                        <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </a>
                                <?php else: ?>
                                    <button disabled 
                                            class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-medium text-slate-400 cursor-not-allowed">
                                        Habis
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination / Load More -->
            <?php if (count($products) > 8): ?>
                <div class="mt-12 text-center animate-slide-up" style="animation-delay: 0.3s;">
                    <button class="inline-flex items-center gap-2 px-6 py-3 bg-white text-brand-700 font-semibold rounded-xl ring-1 ring-slate-200 hover:ring-brand-300 hover:shadow-md transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Muat Lebih Banyak
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// Simple search functionality
document.getElementById('searchProduct')?.addEventListener('keyup', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const name = product.querySelector('h3')?.textContent?.toLowerCase() || '';
        const desc = product.querySelector('p')?.textContent?.toLowerCase() || '';
        
        if (name.includes(searchTerm) || desc.includes(searchTerm)) {
            product.style.display = '';
        } else {
            product.style.display = 'none';
        }
    });
});

// Category filter
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const category = this.textContent.toLowerCase();
        const products = document.querySelectorAll('.product-card');
        
        products.forEach(product => {
            const productCategory = product.dataset.category || '';
            if (category === 'semua' || productCategory.includes(category) || productCategory === category) {
                product.style.display = '';
            } else {
                product.style.display = 'none';
            }
        });
    });
});

// View counter animation
document.addEventListener('DOMContentLoaded', function() {
    const products = document.querySelectorAll('.product-card');
    console.log(`Menampilkan ${products.length} produk`);
});
</script>

<?= $this->endSection() ?>