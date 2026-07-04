<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Order Masuk</span>
        <div>
            <a href="<?= base_url('/order-masuk') ?>" class="btn btn-sm btn-outline-secondary <?= !$filter_status ? 'active' : '' ?>">Semua</a>
            <a href="<?= base_url('/order-masuk?status=pending') ?>" class="btn btn-sm btn-outline-warning <?= $filter_status === 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="<?= base_url('/order-masuk?status=diproses') ?>" class="btn btn-sm btn-outline-info <?= $filter_status === 'diproses' ? 'active' : '' ?>">Diproses</a>
            <a href="<?= base_url('/order-masuk?status=dikirim') ?>" class="btn btn-sm btn-outline-primary <?= $filter_status === 'dikirim' ? 'active' : '' ?>">Dikirim</a>
            <a href="<?= base_url('/order-masuk?status=selesai') ?>" class="btn btn-sm btn-outline-success <?= $filter_status === 'selesai' ? 'active' : '' ?>">Selesai</a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kode Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="6" class="text-center text-muted p-4">Belum ada order.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $row): ?>
                        <tr>
                            <td><span class="font-weight-bold"><?= esc($row['kode_order'] ?? '') ?></span></td>
                            <td>
                                <div class="font-weight-bold"><?= esc($row['nama_customer'] ?? '') ?></div>
                                <small class="text-muted"><?= esc($row['telepon'] ?? '') ?></small>
                            </td>
                            <td>Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.') ?></td>
                            <td>
                                <?php
                                $statusClass = [
                                    'pending' => 'badge-warning',
                                    'diproses' => 'badge-info',
                                    'dikirim' => 'badge-primary',
                                    'selesai' => 'badge-success',
                                    'dibatalkan' => 'badge-danger',
                                ][$row['status'] ?? 'pending'] ?? 'badge-secondary';
                                ?>
                                <span class="badge <?= $statusClass ?>"><?= ucfirst($row['status'] ?? 'pending') ?></span>
                            </td>
                            <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                            <td>
                                <a href="<?= base_url('/order-masuk/detail/' . $row['id']) ?>" class="btn btn-info btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
