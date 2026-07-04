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
            <div class="p-8 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-100 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-brand-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mb-2">Pembayaran Order <?= esc($order['kode_order']) ?></h1>
                <p class="text-slate-600 mb-6">Total: <span class="font-bold text-brand-700">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span></p>
                
                <div class="bg-slate-50 rounded-lg p-4 mb-6 text-left">
                    <div class="text-sm text-slate-600">
                        <div class="font-semibold text-slate-900 mb-2">Detail Pembayaran:</div>
                        <div>Kode Order: <span class="font-medium"><?= esc($order['kode_order']) ?></span></div>
                        <div>Nama: <span class="font-medium"><?= esc($order['nama_customer']) ?></span></div>
                        <div>Email: <span class="font-medium"><?= esc($order['email']) ?></span></div>
                    </div>
                </div>

                <div id="payment-button" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-8 py-3 text-base font-semibold text-white hover:bg-brand-700 cursor-pointer">
                    Bayar Sekarang
                </div>
                
                <p class="mt-4 text-sm text-slate-500">Anda akan diarahkan ke halaman pembayaran Midtrans</p>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"
  src="<?= $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>"
  data-client-key="<?= esc($clientKey) ?>"></script>

<script type="text/javascript">
  const snapToken = '<?= esc($snapToken) ?>';
  const paymentButton = document.getElementById('payment-button');
  
  paymentButton.addEventListener('click', function() {
    window.snap.pay(snapToken, {
      onSuccess: function(result) {
        window.location.href = '<?= base_url('/payment/finish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onPending: function(result) {
        window.location.href = '<?= base_url('/payment/finish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onError: function(result) {
        window.location.href = '<?= base_url('/payment/error') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onClose: function() {
        window.location.href = '<?= base_url('/payment/unfinish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      }
    });
  });
</script>
<?= $this->endSection() ?>
