<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <a href="<?= base_url('/galeri/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Galeri
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th style="width:120px;">Gambar</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($galeri)): ?>
                    <tr><td colspan="5" class="text-center text-muted p-4">Belum ada data galeri.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($galeri as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['judul'] ?? '') ?></td>
                            <td><?= esc($row['deskripsi'] ?? '') ?></td>
                            <td>
                                <?php if (! empty($row['gambar'])): ?>
                                    <img src="<?= base_url('assets/uploads/' . $row['gambar']) ?>" class="img-thumbnail" style="max-height:60px;" alt="Gambar">
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('/galeri/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('/galeri/delete/' . $row['id']) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

