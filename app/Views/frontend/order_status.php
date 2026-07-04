<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-4xl px-4 py-12">
        <div class="mb-6">
            <a href="<?= base_url('/products') ?>" class="inline-flex items-center text-sm text-slate-600 hover:text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Katalog
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h1 class="text-2xl font-bold text-slate-900">Status Order</h1>
                <p class="text-slate-600 mt-1">Kode Order: <span class="font-semibold text-slate-900"><?= esc($order['kode_order']) ?></span></p>
            </div>

            <div class="p-6">
                <!-- Status Timeline -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <?php 
                        $statuses = ['pending' => 'Pending', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
                        $currentStatus = $order['status'];
                        $statusIndex = array_search($currentStatus, array_keys($statuses));
                        if ($currentStatus === 'dibatalkan') $statusIndex = -1;
                        
                        $i = 0;
                        foreach ($statuses as $key => $label): 
                            $isActive = $i <= $statusIndex;
                            $isCurrent = $i === $statusIndex;
                        ?>
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center <?= $isActive ? ($isCurrent ? 'bg-brand-600 text-white' : 'bg-green-500 text-white') : 'bg-slate-200 text-slate-500' ?>">
                                    <?php if ($isActive && !$isCurrent): ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    <?php else: ?>
                                        <span class="text-sm font-medium"><?= $i + 1 ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="mt-2 text-xs font-medium <?= $isActive ? 'text-slate-900' : 'text-slate-500' ?>"><?= $label ?></span>
                            </div>
                            <?php if ($i < count($statuses) - 1): ?>
                                <div class="flex-1 h-0.5 mx-2 <?= $i < $statusIndex ? 'bg-green-500' : 'bg-slate-200' ?>"></div>
                            <?php endif; ?>
                        <?php $i++; endforeach; ?>
                    </div>

                    <?php if ($order['status'] === 'dibatalkan'): ?>
                        <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center gap-2 text-red-800">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                                <span class="font-semibold">Order Dibatalkan</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-slate-500 uppercase mb-3">Data Pemesan</h3>
                        <div class="space-y-1 text-sm">
                            <div class="text-slate-900 font-medium"><?= esc($order['nama_customer']) ?></div>
                            <div class="text-slate-600"><?= esc($order['email']) ?></div>
                            <div class="text-slate-600"><?= esc($order['telepon']) ?></div>
                            <div class="text-slate-600"><?= esc($order['alamat']) ?></div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-slate-500 uppercase mb-3">Ringkasan</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-600">Total Produk:</span>
                                <span class="text-slate-900"><?= count($order['details']) ?> item</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Total Harga:</span>
                                <span class="font-bold text-brand-700">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
                            </div>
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
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
