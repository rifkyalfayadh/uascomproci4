<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-4xl px-4 py-12">
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-8 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-green-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mb-2">Pesanan Berhasil Dibuat!</h1>
                <p class="text-slate-600">Terima kasih telah melakukan pemesanan. Kami akan segera memproses pesanan Anda.</p>
            </div>

            <div class="border-t border-slate-200 p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 uppercase mb-3">Informasi Order</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-600">Kode Order:</span>
                                <span class="font-semibold text-slate-900"><?= esc($order['kode_order']) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Tanggal:</span>
                                <span class="text-slate-900"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Status:</span>
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium <?= $order['status'] === 'pending' ? 'bg-yellow-50 text-yellow-700' : 'bg-green-50 text-green-700' ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-slate-500 uppercase mb-3">Data Pemesan</h3>
                        <div class="space-y-1 text-sm">
                            <div class="text-slate-900 font-medium"><?= esc($order['nama_customer']) ?></div>
                            <div class="text-slate-600"><?= esc($order['email']) ?></div>
                            <div class="text-slate-600"><?= esc($order['telepon']) ?></div>
                            <div class="text-slate-600"><?= esc($order['alamat']) ?></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-200">
                    <h3 class="text-sm font-medium text-slate-500 uppercase mb-3">Detail Produk</h3>
                    <div class="space-y-3">
                        <?php foreach ($order['details'] as $detail): ?>
                            <div class="flex justify-between items-center py-2 border-b border-slate-100 last:border-0">
                                <div>
                                    <div class="font-medium text-slate-900"><?= esc($detail['nama_produk']) ?></div>
                                    <div class="text-sm text-slate-600">Rp <?= number_format($detail['harga'], 0, ',', '.') ?> x <?= $detail['jumlah'] ?></div>
                                </div>
                                <div class="font-semibold text-slate-900">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-slate-900">Total</span>
                            <span class="text-2xl font-bold text-brand-700">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <?php if (!empty($order['catatan'])): ?>
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <h3 class="text-sm font-medium text-slate-500 uppercase mb-2">Catatan</h3>
                        <p class="text-sm text-slate-600"><?= nl2br(esc($order['catatan'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-slate-50 p-6 border-t border-slate-200">
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="<?= base_url('/order/status/' . $order['kode_order']) ?>" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-6 py-3 text-base font-semibold text-white hover:bg-brand-700">
                        Cek Status Order
                    </a>
                    <a href="<?= base_url('/products') ?>" class="inline-flex items-center justify-center rounded-md bg-white border border-slate-300 px-6 py-3 text-base font-semibold text-slate-700 hover:bg-slate-50">
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
