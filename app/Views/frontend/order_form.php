<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>

<style>
@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes pulse-soft {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.animate-slide-up {
    animation: slide-up 0.6s ease-out forwards;
    opacity: 0;
}

.animate-slide-up:nth-child(1) { animation-delay: 0.05s; }
.animate-slide-up:nth-child(2) { animation-delay: 0.1s; }
.animate-slide-up:nth-child(3) { animation-delay: 0.15s; }

.animate-fade-in {
    animation: fade-in 0.8s ease-out forwards;
    opacity: 0;
}

.form-input {
    transition: all 0.3s ease;
}

.form-input:focus {
    box-shadow: 0 0 0 3px rgba(15, 59, 94, 0.1);
    border-color: #0F3B5E;
}

.form-input:hover {
    border-color: #1A6B8A;
}

.form-label {
    transition: all 0.3s ease;
}

.form-group {
    position: relative;
}

.form-group:focus-within .form-label {
    color: #0F3B5E;
}

/* Card hover effect */
.summary-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.summary-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}

/* Order item animation */
.order-item {
    transition: all 0.3s ease;
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
}

.order-item:last-child {
    border-bottom: none;
}

.order-item:hover {
    background: #f8fafc;
    padding-left: 8px;
    border-radius: 8px;
}

/* Loading shimmer effect */
.shimmer-loading {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}

/* Radio and Checkbox styles */
.custom-radio {
    appearance: none;
    width: 18px;
    height: 18px;
    border: 2px solid #e2e8f0;
    border-radius: 50%;
    transition: all 0.2s ease;
    position: relative;
}

.custom-radio:checked {
    border-color: #0F3B5E;
    background: #0F3B5E;
}

.custom-radio:checked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 6px;
    height: 6px;
    background: white;
    border-radius: 50%;
}

/* Success animation */
@keyframes checkmark {
    0% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); opacity: 1; }
}

/* Floating label */
.floating-label {
    position: relative;
}

.floating-label input,
.floating-label textarea {
    padding-top: 24px;
}

.floating-label label {
    position: absolute;
    top: 12px;
    left: 12px;
    transition: all 0.2s ease;
    color: #94a3b8;
    pointer-events: none;
}

.floating-label input:focus + label,
.floating-label input:not(:placeholder-shown) + label,
.floating-label textarea:focus + label,
.floating-label textarea:not(:placeholder-shown) + label {
    top: 6px;
    font-size: 10px;
    color: #0F3B5E;
    font-weight: 600;
}
</style>

<div class="min-h-screen bg-gradient-to-b from-slate-50 via-white to-slate-50 py-8 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Progress Steps -->
        <div class="max-w-3xl mx-auto mb-8 animate-slide-up">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="flex items-center">
                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-600 text-white text-sm font-bold">1</span>
                        <span class="ml-2 text-sm font-medium text-brand-600">Keranjang</span>
                    </div>
                    <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="flex items-center gap-2">
                    <span class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-600 text-white text-sm font-bold">2</span>
                    <span class="text-sm font-medium text-brand-600">Pemesanan</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 text-slate-500 text-sm font-bold">3</span>
                    <span class="text-sm font-medium text-slate-400">Pembayaran</span>
                </div>
            </div>
            <!-- Progress Bar -->
            <div class="mt-4 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-brand-600 to-brand-800 rounded-full w-2/3"></div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mb-6 animate-slide-up">
            <a href="<?= base_url('/cart') ?>" class="group inline-flex items-center gap-2 text-sm text-slate-600 hover:text-brand-700 transition-colors duration-300">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Keranjang
            </a>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Order Form -->
            <div class="lg:col-span-2 animate-slide-up" style="animation-delay: 0.05s;">
                <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-200 overflow-hidden hover:ring-brand-300 transition-all duration-300">
                    <!-- Header -->
                    <div class="p-6 sm:p-8 border-b border-slate-200 bg-gradient-to-r from-brand-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center shadow-lg shadow-brand-200">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-slate-900">Form Pemesanan</h1>
                                <p class="text-slate-600 text-sm">Lengkapi data di bawah ini untuk melakukan pemesanan</p>
                            </div>
                        </div>
                    </div>

                    <form action="<?= base_url('/order/store') ?>" method="post" class="p-6 sm:p-8">
                        <?= csrf_field() ?>
                        
                        <!-- Data Customer -->
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-slate-900 mb-6 flex items-center gap-2">
                                <span class="w-1 h-5 bg-brand-500 rounded-full"></span>
                                Data Pemesan
                            </h2>
                            
                            <div class="grid gap-6 md:grid-cols-2">
                                <!-- Nama Lengkap -->
                                <div class="floating-label">
                                    <input type="text" 
                                           id="nama_customer" 
                                           name="nama_customer" 
                                           placeholder=" "
                                           value="<?= esc(old('nama_customer') ?? '') ?>" 
                                           required 
                                           class="form-input w-full rounded-xl border-slate-200 bg-slate-50/50 px-4 py-3 focus:bg-white transition-all duration-300 <?= isset($errors['nama_customer']) ? 'border-red-500 ring-1 ring-red-500' : 'focus:ring-2 focus:ring-brand-500' ?>">
                                    <label for="nama_customer" class="form-label text-sm font-medium text-slate-500">Nama Lengkap</label>
                                    <?php if (isset($errors['nama_customer'])): ?>
                                        <p class="text-red-600 text-sm mt-1.5 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <?= $errors['nama_customer'] ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Email -->
                                <div class="floating-label">
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           placeholder=" "
                                           value="<?= esc(old('email') ?? '') ?>" 
                                           required 
                                           class="form-input w-full rounded-xl border-slate-200 bg-slate-50/50 px-4 py-3 focus:bg-white transition-all duration-300 <?= isset($errors['email']) ? 'border-red-500 ring-1 ring-red-500' : 'focus:ring-2 focus:ring-brand-500' ?>">
                                    <label for="email" class="form-label text-sm font-medium text-slate-500">Email</label>
                                    <?php if (isset($errors['email'])): ?>
                                        <p class="text-red-600 text-sm mt-1.5 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <?= $errors['email'] ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Telepon -->
                                <div class="floating-label md:col-span-2">
                                    <input type="tel" 
                                           id="telepon" 
                                           name="telepon" 
                                           placeholder=" "
                                           value="<?= esc(old('telepon') ?? '') ?>" 
                                           required 
                                           class="form-input w-full rounded-xl border-slate-200 bg-slate-50/50 px-4 py-3 focus:bg-white transition-all duration-300 <?= isset($errors['telepon']) ? 'border-red-500 ring-1 ring-red-500' : 'focus:ring-2 focus:ring-brand-500' ?>">
                                    <label for="telepon" class="form-label text-sm font-medium text-slate-500">Nomor Telepon</label>
                                    <?php if (isset($errors['telepon'])): ?>
                                        <p class="text-red-600 text-sm mt-1.5 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <?= $errors['telepon'] ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Alamat -->
                                <div class="floating-label md:col-span-2">
                                    <textarea id="alamat" 
                                              name="alamat" 
                                              rows="3" 
                                              placeholder=" "
                                              required 
                                              class="form-input w-full rounded-xl border-slate-200 bg-slate-50/50 px-4 py-3 focus:bg-white transition-all duration-300 <?= isset($errors['alamat']) ? 'border-red-500 ring-1 ring-red-500' : 'focus:ring-2 focus:ring-brand-500' ?>"><?= esc(old('alamat') ?? '') ?></textarea>
                                    <label for="alamat" class="form-label text-sm font-medium text-slate-500">Alamat Pengiriman</label>
                                    <?php if (isset($errors['alamat'])): ?>
                                        <p class="text-red-600 text-sm mt-1.5 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <?= $errors['alamat'] ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Catatan -->
                                <div class="floating-label md:col-span-2">
                                    <textarea id="catatan" 
                                              name="catatan" 
                                              rows="2" 
                                              placeholder=" "
                                              class="form-input w-full rounded-xl border-slate-200 bg-slate-50/50 px-4 py-3 focus:bg-white transition-all duration-300 focus:ring-2 focus:ring-brand-500"><?= esc(old('catatan') ?? '') ?></textarea>
                                    <label for="catatan" class="form-label text-sm font-medium text-slate-500">Catatan (Opsional)</label>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-1 h-5 bg-brand-500 rounded-full"></span>
                                Metode Pembayaran
                            </h2>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="relative flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 hover:border-brand-300 transition-all duration-300 hover:bg-brand-50/30">
                                    <input type="radio" name="payment_method" value="midtrans" checked class="custom-radio flex-shrink-0">
                                    <div>
                                        <div class="font-medium text-slate-900">Midtrans</div>
                                        <div class="text-xs text-slate-500">Bank Transfer, QRIS, E-Wallet</div>
                                    </div>
                                    <div class="ml-auto">
                                        <img src="https://cdn.iconscout.com/icon/free/png-256/midtrans-282579.png" alt="Midtrans" class="h-6 w-auto opacity-50">
                                    </div>
                                </label>
                                <label class="relative flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 hover:border-brand-300 transition-all duration-300 hover:bg-brand-50/30">
                                    <input type="radio" name="payment_method" value="transfer" class="custom-radio flex-shrink-0">
                                    <div>
                                        <div class="font-medium text-slate-900">Transfer Bank</div>
                                        <div class="text-xs text-slate-500">BCA, Mandiri, BNI, BRI</div>
                                    </div>
                                    <div class="ml-auto">
                                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-slate-200">
                            <a href="<?= base_url('/cart') ?>" class="text-slate-600 hover:text-slate-900 transition-colors duration-300">
                                Batal
                            </a>
                            <button type="submit" class="group inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-8 py-3.5 text-base font-semibold text-white shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                <span>Lanjut ke Pembayaran</span>
                                <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1 animate-slide-up" style="animation-delay: 0.1s;">
                <div class="summary-card bg-white rounded-2xl shadow-sm ring-1 ring-slate-200 overflow-hidden sticky top-6">
                    <!-- Header -->
                    <div class="p-6 bg-gradient-to-r from-brand-50 to-white border-b border-slate-200">
                        <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Ringkasan Pesanan
                        </h2>
                    </div>

                    <!-- Items -->
                    <div class="p-6">
                        <div class="space-y-1 max-h-72 overflow-y-auto custom-scrollbar">
                            <?php foreach ($cart as $item): ?>
                                <div class="order-item flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-brand-50 flex items-center justify-center text-brand-600 text-xs font-bold">
                                        <?= $item['jumlah'] ?>x
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-slate-900 truncate"><?= esc($item['nama']) ?></div>
                                        <div class="text-xs text-slate-500">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-900">
                                        Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="p-6 bg-slate-50">
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600">Subtotal</span>
                                <span class="font-medium text-slate-900">Rp <?= number_format($total, 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600">Ongkos Kirim</span>
                                <span class="font-medium text-slate-900 text-sm text-brand-600">Dihitung saat checkout</span>
                            </div>
                            <div class="border-t border-slate-200 pt-3 mt-2">
                                <div class="flex justify-between items-center">
                                    <span class="font-semibold text-slate-900">Total</span>
                                    <span class="text-2xl font-bold bg-gradient-to-r from-brand-600 to-brand-800 bg-clip-text text-transparent">
                                        Rp <?= number_format($total, 0, ',', '.') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Security Badge -->
                        <div class="mt-6 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-900">Pembayaran Aman</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Transaksi dilindungi enkripsi SSL 256-bit</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Scrollbar -->
<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<?= $this->endSection() ?>