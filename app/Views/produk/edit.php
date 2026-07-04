<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/produk/update/' . $product['id']) ?>" method="post">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('nama') ?? ($product['nama'] ?? '')) ?>" required>
                <?php if (isset($errors['nama'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['nama']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>"><?= esc(old('deskripsi') ?? ($product['deskripsi'] ?? '')) ?></textarea>
                <?php if (isset($errors['deskripsi'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['deskripsi']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                            value="<?= esc(old('harga') ?? ($product['harga'] ?? '')) ?>" required min="0">
                        <?php if (isset($errors['harga'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['harga']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                            value="<?= esc(old('stok') ?? ($product['stok'] ?? '')) ?>" required min="0">
                        <?php if (isset($errors['stok'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>"
                            value="<?= esc(old('kategori') ?? ($product['kategori'] ?? '')) ?>" placeholder="Mis: Elektronik, Aksesoris">
                        <?php if (isset($errors['kategori'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['kategori']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control <?= isset($errors['status']) ? 'is-invalid' : '' ?>">
                            <option value="aktif" <?= (old('status') ?? ($product['status'] ?? 'aktif')) === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= (old('status') ?? ($product['status'] ?? '')) === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['status']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/produk') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
