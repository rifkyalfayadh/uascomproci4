<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesan)): ?>
                    <tr><td colspan="5" class="text-center text-muted p-4">Belum ada pesan masuk.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($pesan as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['nama'] ?? '') ?></td>
                            <td><?= esc($row['email'] ?? '') ?></td>
                            <td><?= esc($row['pesan'] ?? '') ?></td>
                            <td>
                                <a href="<?= base_url('/kontak-pesan/delete/' . $row['id']) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus pesan?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

