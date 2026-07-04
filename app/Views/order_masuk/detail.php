<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Order <?= esc($order['kode_order']) ?></h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Data Customer</h5>
                        <table class="table table-borderless table-sm">
                            <tr><td width="100">Nama</td><td>: <?= esc($order['nama_customer']) ?></td></tr>
                            <tr><td>Email</td><td>: <?= esc($order['email']) ?></td></tr>
                            <tr><td>Telepon</td><td>: <?= esc($order['telepon']) ?></td></tr>
                            <tr><td>Alamat</td><td>: <?= esc($order['alamat']) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Informasi Order</h5>
                        <table class="table table-borderless table-sm">
                            <tr><td width="100">Kode</td><td>: <?= esc($order['kode_order']) ?></td></tr>
                            <tr><td>Tanggal</td><td>: <?= date('d M Y H:i', strtotime($order['created_at'])) ?></td></tr>
                            <tr><td>Status</td><td>:
                                <?php
                                $statusClass = [
                                    'pending' => 'badge-warning',
                                    'diproses' => 'badge-info',
                                    'dikirim' => 'badge-primary',
                                    'selesai' => 'badge-success',
                                    'dibatalkan' => 'badge-danger',
                                ][$order['status']] ?? 'badge-secondary';
                                ?>
                                <span class="badge <?= $statusClass ?>"><?= ucfirst($order['status']) ?></span>
                            </td></tr>
                        </table>
                    </div>
                </div>

                <h5>Produk yang Dipesan</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($order['details'] as $detail): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($detail['nama_produk']) ?></td>
                                <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                                <td><?= $detail['jumlah'] ?></td>
                                <td>Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-light">
                            <th colspan="4" class="text-right">Total</th>
                            <th>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>

                <?php if (!empty($order['catatan'])): ?>
                    <div class="mt-4">
                        <h5>Catatan</h5>
                        <div class="p-3 bg-light rounded"><?= nl2br(esc($order['catatan'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('/order-masuk') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update Status</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/order-masuk/update-status/' . $order['id']) ?>" method="post">
                    <div class="form-group">
                        <label>Status Order</label>
                        <select name="status" class="form-control">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="diproses" <?= $order['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="dikirim" <?= $order['status'] === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                            <option value="selesai" <?= $order['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="dibatalkan" <?= $order['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
