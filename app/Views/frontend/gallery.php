<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Galeri</h1>
            <p class="mt-2 text-slate-600">Portfolio, project, dan dokumentasi kegiatan.</p>
        </div>
        <a href="<?= base_url('/contact') ?>" class="text-sm font-semibold text-brand-700 hover:text-brand-600">Punya proyek? Hubungi kami →</a>
    </div>

    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php if (empty($galeri)): ?>
            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-sm text-slate-600">
                Belum ada data galeri.
            </div>
        <?php else: ?>
            <?php foreach ($galeri as $item): ?>
                <div class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md">
                    <?php if (! empty($item['gambar'])): ?>
                        <img src="<?= base_url('assets/uploads/' . $item['gambar']) ?>" class="h-52 w-full object-cover" alt="Gambar">
                    <?php else: ?>
                        <div class="h-52 w-full bg-gradient-to-br from-brand-50 to-white"></div>
                    <?php endif; ?>
                    <div class="p-5">
                        <h2 class="text-sm font-semibold text-slate-900"><?= esc($item['judul'] ?? '') ?></h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600"><?= esc($item['deskripsi'] ?? '') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
