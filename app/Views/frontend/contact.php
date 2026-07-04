<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="max-w-3xl">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Kontak</h1>
        <p class="mt-2 text-slate-600">Kirim pesan untuk konsultasi atau pertanyaan.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mt-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800 ring-1 ring-emerald-100">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="mt-10 grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="text-sm font-semibold text-slate-900">Informasi</div>
                <div class="mt-4 space-y-4 text-sm text-slate-700">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Alamat</div>
                        <div class="mt-1"><?= esc($profil['alamat'] ?? '-') ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Telepon</div>
                        <div class="mt-1"><?= esc($profil['telepon'] ?? '-') ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Email</div>
                        <div class="mt-1"><?= esc($profil['email'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 ring-1 ring-slate-200">
                    Jam kerja: Senin–Jumat, 09.00–17.00
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <?php $errors = $errors ?? []; $old = $old ?? []; ?>
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="text-sm font-semibold text-slate-900">Form Pesan</div>
                <form action="<?= base_url('/contact') ?>" method="post" class="mt-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama</label>
                        <input type="text" name="nama"
                            class="mt-2 w-full rounded-md border px-3 py-2 text-sm outline-none ring-0 focus:border-brand-600 focus:ring-2 focus:ring-brand-100 <?= isset($errors['nama']) ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-300' ?>"
                            value="<?= esc($old['nama'] ?? (old('nama') ?? '')) ?>" required>
                        <?php if (isset($errors['nama'])): ?>
                            <div class="mt-1 text-xs text-red-600"><?= esc($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email"
                            class="mt-2 w-full rounded-md border px-3 py-2 text-sm outline-none ring-0 focus:border-brand-600 focus:ring-2 focus:ring-brand-100 <?= isset($errors['email']) ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-300' ?>"
                            value="<?= esc($old['email'] ?? (old('email') ?? '')) ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="mt-1 text-xs text-red-600"><?= esc($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Pesan</label>
                        <textarea name="pesan" rows="6"
                            class="mt-2 w-full rounded-md border px-3 py-2 text-sm outline-none ring-0 focus:border-brand-600 focus:ring-2 focus:ring-brand-100 <?= isset($errors['pesan']) ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-300' ?>"
                            required><?= esc($old['pesan'] ?? (old('pesan') ?? '')) ?></textarea>
                        <?php if (isset($errors['pesan'])): ?>
                            <div class="mt-1 text-xs text-red-600"><?= esc($errors['pesan']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-xs text-slate-500">Kami akan membalas secepat mungkin.</div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                            Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
