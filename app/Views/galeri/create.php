<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/galeri/store') ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('judul') ?? '') ?>" required>
                <?php if (isset($errors['judul'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['judul']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control"><?= esc(old('deskripsi') ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar (Upload)</label>
                <input type="file" name="gambar_file" class="form-control-file" accept="image/*">
            </div>
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/galeri') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

