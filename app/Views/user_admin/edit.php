<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $errors = $errors ?? []; ?>
<div class="card">
    <div class="card-body">
        <form action="<?= base_url('/user-admin/update/' . $user['id']) ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('username') ?? ($user['username'] ?? '')) ?>" required>
                <?php if (isset($errors['username'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['username']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Password (Opsional)</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                <?php endif; ?>
                <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control <?= isset($errors['nama_lengkap']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('nama_lengkap') ?? ($user['nama_lengkap'] ?? '')) ?>" required>
                <?php if (isset($errors['nama_lengkap'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['nama_lengkap']) ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Email (Untuk Login Google)</label>
                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= esc(old('email') ?? ($user['email'] ?? '')) ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                <?php endif; ?>
                <small class="text-muted">Email ini digunakan untuk login dengan Google.</small>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="admin" <?= (old('role') ?? ($user['role'] ?? 'admin')) === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('/user-admin') ?>" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

