<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <?php if (! $profil): ?>
            <p class="text-muted mb-0">Data profil perusahaan belum tersedia. Jalankan seeder atau buat 1 data profil.</p>
        <?php else: ?>
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <?php if (! empty($profil['logo'])): ?>
                            <img src="<?= base_url('assets/uploads/' . $profil['logo']) ?>" class="img-fluid img-thumbnail" alt="Logo">
                        <?php else: ?>
                            <div class="text-muted">Logo belum diupload</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-9">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nama Perusahaan</dt>
                        <dd class="col-sm-8"><?= esc($profil['nama_perusahaan'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Deskripsi</dt>
                        <dd class="col-sm-8"><?= esc($profil['deskripsi'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Visi</dt>
                        <dd class="col-sm-8"><?= esc($profil['visi'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Misi</dt>
                        <dd class="col-sm-8"><?= esc($profil['misi'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Alamat</dt>
                        <dd class="col-sm-8"><?= esc($profil['alamat'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Telepon</dt>
                        <dd class="col-sm-8"><?= esc($profil['telepon'] ?? '-') ?></dd>

                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= esc($profil['email'] ?? '-') ?></dd>
                    </dl>
                </div>
            </div>

            <hr>
            <a href="<?= base_url('/profil-perusahaan/edit/' . $profil['id']) ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profil
            </a>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

