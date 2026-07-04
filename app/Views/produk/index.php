<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <a href="<?= base_url('/produk/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="text-center text-muted p-4">Belum ada produk.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($products as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="font-weight-bold"><?= esc($row['nama'] ?? '') ?></div>
                                <small class="text-muted"><?= esc(substr($row['deskripsi'] ?? '', 0, 50)) ?><?= strlen($row['deskripsi'] ?? '') > 50 ? '...' : '' ?></small>
                            </td>
                            <td><?= esc($row['kategori'] ?? '-') ?></td>
                            <td>Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.') ?></td>
                            <td><?= $row['stok'] ?? 0 ?></td>
                            <td>
                                <?php if (($row['status'] ?? '') === 'aktif'): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('/produk/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('/produk/delete/' . $row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
