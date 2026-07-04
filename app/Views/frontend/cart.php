<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-6xl px-4 py-12">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Keranjang Belanja</h1>
            <p class="mt-2 text-slate-600"><?= count($cart) ?> item di keranjang</p>
        </div>

        <?php if (empty($cart)): ?>
            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-12 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-900">Keranjang Kosong</h3>
                <p class="mt-2 text-slate-600">Belum ada produk di keranjang belanja Anda.</p>
                <a href="<?= base_url('/products') ?>" class="mt-6 inline-flex items-center rounded-md bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Lihat Produk
                </a>
            </div>
        <?php else: ?>
            <form action="<?= base_url('/cart/update') ?>" method="post">
                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        <?php foreach ($cart as $item): ?>
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex gap-4">
                                    <!-- Product Image Placeholder -->
                                    <div class="h-24 w-24 flex-shrink-0 rounded-lg bg-slate-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-slate-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                        </svg>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <div>
                                                <h3 class="font-semibold text-slate-900"><?= esc($item['nama']) ?></h3>
                                                <p class="mt-1 text-sm text-slate-600"><?= esc($item['kategori'] ?? 'Uncategorized') ?></p>
                                            </div>
                                            <a href="<?= base_url('/cart/remove/' . $item['id']) ?>" class="text-slate-400 hover:text-red-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </a>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <label for="jumlah-<?= $item['id'] ?>" class="text-sm text-slate-600">Jumlah:</label>
                                                <input 
                                                    type="number" 
                                                    id="jumlah-<?= $item['id'] ?>" 
                                                    name="jumlah[<?= $item['id'] ?>]" 
                                                    value="<?= $item['jumlah'] ?>" 
                                                    min="1" 
                                                    max="<?= $item['stok'] ?>"
                                                    class="w-20 rounded-md border border-slate-300 px-3 py-1.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                                                >
                                                <span class="text-sm text-slate-500">/ <?= $item['stok'] ?> tersedia</span>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-lg font-bold text-brand-700">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></p>
                                                <p class="text-sm text-slate-500">Rp <?= number_format($item['harga'], 0, ',', '.') ?> / item</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-semibold text-slate-900">Ringkasan Pesanan</h2>
                            
                            <div class="mt-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Subtotal</span>
                                    <span class="font-medium text-slate-900">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Ongkos Kirim</span>
                                    <span class="font-medium text-slate-900">Dihitung saat checkout</span>
                                </div>
                                <div class="border-t border-slate-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="font-semibold text-slate-900">Total</span>
                                        <span class="text-lg font-bold text-brand-700">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 space-y-3">
                                <button type="submit" class="w-full rounded-md bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-slate-300">
                                    Update Keranjang
                                </button>
                                <a href="<?= base_url('/order/create') ?>" class="block w-full rounded-md bg-brand-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-brand-700">
                                    Lanjut ke Pembayaran
                                </a>
                                <a href="<?= base_url('/cart/clear') ?>" class="block w-full rounded-md border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    Kosongkan Keranjang
                                </a>
                            </div>

                            <div class="mt-6 rounded-md bg-slate-50 p-4">
                                <div class="flex items-start gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-brand-600 mt-0.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-sm text-slate-600">
                                        <p class="font-medium text-slate-900">Pembayaran Aman</p>
                                        <p class="mt-1">Transaksi Anda dilindungi dengan enkripsi SSL dan payment gateway Midtrans.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
