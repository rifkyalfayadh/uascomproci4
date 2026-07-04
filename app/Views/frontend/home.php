<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>

<style>
/* Animasi tambahan */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse-glow {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-slide-up {
    animation: slide-up 0.6s ease-out forwards;
}

.animate-slide-up:nth-child(2) { animation-delay: 0.1s; }
.animate-slide-up:nth-child(3) { animation-delay: 0.2s; }
.animate-slide-up:nth-child(4) { animation-delay: 0.3s; }

.hover-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hover-lift:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}

.hover-scale {
    transition: transform 0.3s ease;
}

.hover-scale:hover {
    transform: scale(1.05);
}

.glass-effect {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.gradient-text {
    background: linear-gradient(135deg, #0F3B5E, #1A6B8A);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.card-hover {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.12);
}

/* Responsive improvements */
@media (max-width: 640px) {
    .hero-title {
        font-size: 2rem !important;
    }
}

/* Styling untuk statistik */
.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #0F3B5E;
}

@media (min-width: 768px) {
    .stat-number {
        font-size: 2.5rem;
    }
}
</style>

<!-- Hero Section dengan Background Pattern -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-brand-50">
    <!-- Decorative elements -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-200 rounded-full mix-blend-multiply filter blur-xl animate-float"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-xl animate-float" style="animation-delay: 1.5s;"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-teal-200 rounded-full mix-blend-multiply filter blur-xl animate-float" style="animation-delay: 3s;"></div>
    </div>
    
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
        <div class="grid gap-8 lg:gap-12 lg:grid-cols-12 lg:items-center">
            <!-- Left Content -->
            <div class="lg:col-span-7 animate-slide-up">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/80 backdrop-blur-sm px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-600 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                    </span>
                    Digital Agency & IT Services
                </div>
                
                <h1 class="hero-title mt-6 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 leading-tight">
                    <span class="gradient-text"><?= esc($profil['nama_perusahaan'] ?? 'PT Maju Jaya Digital') ?></span>
                </h1>
                
                <p class="mt-4 text-base sm:text-lg leading-relaxed text-slate-600 max-w-2xl">
                    <?= esc($profil['deskripsi'] ?? 'Perusahaan bergerak di bidang layanan digital dan teknologi informasi.') ?>
                </p>
                
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="<?= base_url('/services') ?>" class="group inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-brand-600 to-brand-700 px-6 py-3.5 text-sm font-semibold text-white shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                        Lihat Layanan
                        <svg class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="<?= base_url('/contact') ?>" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:ring-brand-300 hover:bg-brand-50 transition-all duration-300">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>

                <!-- Statistik Cepat -->
                <div class="mt-10 grid grid-cols-3 gap-4">
                    <div class="rounded-xl bg-white/80 backdrop-blur-sm p-4 shadow-sm ring-1 ring-slate-200 hover:shadow-md transition-all">
                        <div class="text-xs font-semibold text-slate-500">Pengalaman</div>
                        <div class="stat-number">5+</div>
                        <div class="text-xs text-slate-500">Tahun</div>
                    </div>
                    <div class="rounded-xl bg-white/80 backdrop-blur-sm p-4 shadow-sm ring-1 ring-slate-200 hover:shadow-md transition-all">
                        <div class="text-xs font-semibold text-slate-500">Proyek</div>
                        <div class="stat-number">100+</div>
                        <div class="text-xs text-slate-500">Selesai</div>
                    </div>
                    <div class="rounded-xl bg-white/80 backdrop-blur-sm p-4 shadow-sm ring-1 ring-slate-200 hover:shadow-md transition-all">
                        <div class="text-xs font-semibold text-slate-500">Klien</div>
                        <div class="stat-number">50+</div>
                        <div class="text-xs text-slate-500">Mempercayai</div>
                    </div>
                </div>
            </div>

            <!-- Right Card -->
            <div class="lg:col-span-5 animate-slide-up" style="animation-delay: 0.2s;">
                <div class="glass-effect rounded-2xl p-6 sm:p-8 shadow-xl ring-1 ring-slate-200/50">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-white text-xl font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900">Tentang Kami</div>
                            <div class="text-xs text-slate-500">Visi & Misi</div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                                <span class="w-1 h-4 bg-brand-500 rounded-full"></span>
                                Visi
                            </h4>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 pl-3">
                                <?= esc($profil['visi'] ?? 'Menjadi perusahaan digital terpercaya dan inovatif.') ?>
                            </p>
                        </div>
                        
                        <div>
                            <h4 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                                <span class="w-1 h-4 bg-brand-500 rounded-full"></span>
                                Misi
                            </h4>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 pl-3">
                                <?= esc($profil['misi'] ?? 'Memberikan layanan terbaik, membangun solusi modern, dan meningkatkan kepuasan pelanggan.') ?>
                            </p>
                        </div>

                        <!-- Kontak Cepat -->
                        <div class="rounded-xl bg-gradient-to-br from-slate-50 to-brand-50 p-4 border border-brand-100/50">
                            <h4 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                Kontak Cepat
                            </h4>
                            <div class="mt-2 space-y-1.5 text-sm">
                                <div class="flex items-center gap-2 text-slate-600">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <?= esc($profil['telepon'] ?? '-') ?>
                                </div>
                                <div class="flex items-center gap-2 text-slate-600">
                                    <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <?= esc($profil['email'] ?? '-') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Section -->
<section class="py-16 sm:py-20 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                    <span class="w-8 h-0.5 bg-brand-600"></span>
                    LAYANAN KAMI
                </div>
                <h2 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Solusi Digital Terbaik</h2>
                <p class="mt-1 text-slate-600">Apa yang bisa kami bantu untuk bisnis Anda</p>
            </div>
            <a href="<?= base_url('/services') ?>" class="group inline-flex items-center text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                Semua layanan
                <svg class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php if (empty($layanan)): ?>
                <div class="col-span-full rounded-xl border-2 border-dashed border-slate-200 p-12 text-center text-slate-500">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Belum ada data layanan.
                </div>
            <?php else: ?>
                <?php foreach ($layanan as $index => $item): ?>
                    <div class="group card-hover rounded-2xl bg-white p-6 ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 animate-slide-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center text-brand-700 group-hover:scale-110 transition-transform duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-semibold text-slate-900 group-hover:text-brand-700 transition-colors">
                                    <?= esc($item['nama_layanan'] ?? '') ?>
                                </h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                    <?= esc($item['deskripsi'] ?? '') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan Section -->
<section class="py-16 sm:py-20 bg-gradient-to-b from-slate-50 to-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                    <span class="w-8 h-0.5 bg-brand-600"></span>
                    PRODUK UNGGULAN
                </div>
                <h2 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Produk Terbaik Kami</h2>
                <p class="mt-1 text-slate-600">Berbagai produk terbaik yang kami tawarkan</p>
            </div>
            <a href="<?= base_url('/products') ?>" class="group inline-flex items-center text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                Semua produk
                <svg class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php if (empty($products)): ?>
                <div class="col-span-full rounded-xl border-2 border-dashed border-slate-200 p-12 text-center text-slate-500">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Belum ada data produk.
                </div>
            <?php else: ?>
                <?php foreach (array_slice($products, 0, 4) as $index => $item): ?>
                    <div class="group card-hover rounded-2xl bg-white ring-1 ring-slate-200 overflow-hidden transition-all duration-300 animate-slide-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                        <div class="relative h-48 bg-gradient-to-br from-slate-100 to-brand-50 flex items-center justify-center overflow-hidden">
                            <div class="text-slate-400 group-hover:scale-110 transition-transform duration-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                            </div>
                            <?php if ($item['stok'] > 0 && $item['stok'] <= 5): ?>
                                <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-yellow-50 px-2 py-0.5 text-xs font-medium text-yellow-700 ring-1 ring-yellow-600/20">
                                    Stok Terbatas
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3 flex-wrap">
                                <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-700 ring-1 ring-brand-100">
                                    <?= esc($item['kategori'] ?? 'Uncategorized') ?>
                                </span>
                                <?php if ($item['stok'] > 0): ?>
                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-green-100">
                                        ✓ Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-red-100">
                                        ✕ Habis
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h3 class="text-sm font-semibold text-slate-900 group-hover:text-brand-700 transition-colors">
                                <?= esc($item['nama'] ?? '') ?>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-2">
                                <?= esc($item['deskripsi'] ?? '') ?>
                            </p>
                            <div class="mt-4 flex items-center justify-between pt-4 border-t border-slate-100">
                                <span class="text-lg font-bold text-brand-700">Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?></span>
                                <a href="<?= base_url('/order/create/' . $item['id']) ?>" class="group/btn inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                                    Order
                                    <svg class="w-4 h-4 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Galeri Section -->
<section class="py-16 sm:py-20 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                    <span class="w-8 h-0.5 bg-brand-600"></span>
                    GALERI
                </div>
                <h2 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Portofolio Kami</h2>
                <p class="mt-1 text-slate-600">Beberapa hasil pekerjaan dan aktivitas tim</p>
            </div>
            <a href="<?= base_url('/gallery') ?>" class="group inline-flex items-center text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                Lihat galeri
                <svg class="w-4 h-4 ml-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php if (empty($galeri)): ?>
                <div class="col-span-full rounded-xl border-2 border-dashed border-slate-200 p-12 text-center text-slate-500">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Belum ada data galeri.
                </div>
            <?php else: ?>
                <?php foreach ($galeri as $index => $item): ?>
                    <div class="group card-hover rounded-2xl bg-white ring-1 ring-slate-200 overflow-hidden transition-all duration-300 animate-slide-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                        <?php if (! empty($item['gambar'])): ?>
                            <div class="h-56 overflow-hidden">
                                <img src="<?= base_url('assets/uploads/' . $item['gambar']) ?>" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                                     alt="<?= esc($item['judul'] ?? 'Gambar') ?>">
                            </div>
                        <?php else: ?>
                            <div class="h-56 bg-gradient-to-br from-brand-50 to-slate-100 flex items-center justify-center">
                                <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="p-5">
                            <h3 class="text-sm font-semibold text-slate-900 group-hover:text-brand-700 transition-colors">
                                <?= esc($item['judul'] ?? '') ?>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-2">
                                <?= esc($item['deskripsi'] ?? '') ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>