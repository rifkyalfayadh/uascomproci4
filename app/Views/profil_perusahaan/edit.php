<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/profil-perusahaan/update/' . $profil['id']) ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control <?= isset($errors['nama_perusahaan']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('nama_perusahaan') ?? ($profil['nama_perusahaan'] ?? '')) ?>" required>
                <?php if (isset($errors['nama_perusahaan'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['nama_perusahaan']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Logo (Upload)</label>
                <?php if (! empty($profil['logo'])): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('assets/uploads/' . $profil['logo']) ?>" alt="Logo" class="img-thumbnail" style="max-height: 120px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="logo_file" class="form-control-file" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti logo.</small>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control"><?= esc(old('deskripsi') ?? ($profil['deskripsi'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label>Visi</label>
                <textarea name="visi" rows="2" class="form-control"><?= esc(old('visi') ?? ($profil['visi'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label>Misi</label>
                <textarea name="misi" rows="3" class="form-control"><?= esc(old('misi') ?? ($profil['misi'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="2" class="form-control"><?= esc(old('alamat') ?? ($profil['alamat'] ?? '')) ?></textarea>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= esc(old('telepon') ?? ($profil['telepon'] ?? '')) ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('email') ?? ($profil['email'] ?? '')) ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/profil-perusahaan') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

