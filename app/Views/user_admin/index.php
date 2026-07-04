<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <a href="<?= base_url('/user-admin/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-user-plus"></i> Tambah User
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" class="text-center text-muted p-4">Belum ada user admin.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($users as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['username'] ?? '') ?></td>
                            <td><?= esc($row['nama_lengkap'] ?? '') ?></td>
                            <td><?= esc($row['email'] ?? '-') ?></td>
                            <td><?= esc($row['role'] ?? '') ?></td>
                            <td>
                                <a href="<?= base_url('/user-admin/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('/user-admin/delete/' . $row['id']) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus user?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

