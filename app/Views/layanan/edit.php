<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/layanan/update/' . $layanan['id']) ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control <?= isset($errors['nama_layanan']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('nama_layanan') ?? ($layanan['nama_layanan'] ?? '')) ?>" required>
                <?php if (isset($errors['nama_layanan'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['nama_layanan']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control"><?= esc(old('deskripsi') ?? ($layanan['deskripsi'] ?? '')) ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar (Upload)</label>
                <?php if (! empty($layanan['gambar'])): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('assets/uploads/' . $layanan['gambar']) ?>" class="img-thumbnail" style="max-height: 120px;" alt="Gambar">
                    </div>
                <?php endif; ?>
                <input type="file" name="gambar_file" class="form-control-file" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/layanan') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

