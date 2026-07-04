<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Layanan</h1>
            <p class="mt-2 text-slate-600">Berikut layanan yang kami sediakan.</p>
        </div>
        <a href="<?= base_url('/contact') ?>" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
            Konsultasi
        </a>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php if (empty($layanan)): ?>
            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-sm text-slate-600">
                Belum ada data layanan.
            </div>
        <?php else: ?>
            <?php foreach ($layanan as $item): ?>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-start gap-3">
                        <div class="mt-1 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 ring-1 ring-brand-100">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM3.75 6H7.5M10.5 12h9.75M10.5 12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM3.75 12H7.5M10.5 18h9.75M10.5 18a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM3.75 18H7.5" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-slate-900"><?= esc($item['nama_layanan'] ?? '') ?></h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= esc($item['deskripsi'] ?? '') ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
