<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/galeri/update/' . $galeri['id']) ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('judul') ?? ($galeri['judul'] ?? '')) ?>" required>
                <?php if (isset($errors['judul'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['judul']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control"><?= esc(old('deskripsi') ?? ($galeri['deskripsi'] ?? '')) ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar (Upload)</label>
                <?php if (! empty($galeri['gambar'])): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('assets/uploads/' . $galeri['gambar']) ?>" class="img-thumbnail" style="max-height: 120px;" alt="Gambar">
                    </div>
                <?php endif; ?>
                <input type="file" name="gambar_file" class="form-control-file" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/galeri') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

