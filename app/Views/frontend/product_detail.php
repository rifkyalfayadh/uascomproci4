<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-6xl px-4 py-12">
        <div class="mb-6">
            <a href="<?= base_url('/products') ?>" class="inline-flex items-center text-sm text-slate-600 hover:text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Katalog
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="grid md:grid-cols-2 gap-0">
                <div class="bg-slate-100 min-h-[300px] md:min-h-[400px] flex items-center justify-center">
                    <div class="text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-700">
                            <?= esc($product['kategori'] ?? 'Uncategorized') ?>
                        </span>
                        <?php if ($product['stok'] > 0): ?>
                            <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-700">
                                Stok Tersedia: <?= $product['stok'] ?>
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-sm font-medium text-red-700">
                                Stok Habis
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= esc($product['nama']) ?></h1>
                    
                    <div class="text-3xl font-bold text-brand-700 mb-6">Rp <?= number_format($product['harga'], 0, ',', '.') ?></div>
                    
                    <div class="prose prose-slate mb-8">
                        <h3 class="text-lg font-semibold text-slate-900 mb-2">Deskripsi Produk</h3>
                        <p class="text-slate-600"><?= nl2br(esc($product['deskripsi'] ?? 'Tidak ada deskripsi')) ?></p>
                    </div>

                    <?php if ($product['stok'] > 0): ?>
                        <div class="space-y-4">
                            <form action="<?= base_url('/cart/add/' . $product['id']) ?>" method="post" class="flex gap-4">
                                <div class="flex-1">
                                    <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-2">Jumlah</label>
                                    <input 
                                        type="number" 
                                        id="jumlah" 
                                        name="jumlah" 
                                        value="1" 
                                        min="1" 
                                        max="<?= $product['stok'] ?>"
                                        class="w-full rounded-md border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                                    >
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-slate-700 mb-2">&nbsp;</label>
                                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-brand-600 px-6 py-2.5 text-base font-semibold text-white hover:bg-brand-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                        </svg>
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                            <a href="<?= base_url('/order/create/' . $product['id']) ?>" class="block text-center text-sm font-semibold text-brand-700 hover:text-brand-600">
                                Atau pesan langsung →
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="rounded-md bg-slate-100 p-4 text-center text-slate-600">
                            Produk ini sedang tidak tersedia
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
