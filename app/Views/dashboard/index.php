<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= esc($jumlah_layanan) ?></h3>
                <p>Layanan</p>
            </div>
            <div class="icon"><i class="fas fa-concierge-bell"></i></div>
            <a href="<?= base_url('/layanan') ?>" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= esc($jumlah_galeri) ?></h3>
                <p>Galeri</p>
            </div>
            <div class="icon"><i class="fas fa-images"></i></div>
            <a href="<?= base_url('/galeri') ?>" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= esc($jumlah_pesan) ?></h3>
                <p>Pesan Kontak</p>
            </div>
            <div class="icon"><i class="fas fa-inbox"></i></div>
            <a href="<?= base_url('/kontak-pesan') ?>" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= esc($jumlah_user) ?></h3>
                <p>User Admin</p>
            </div>
            <div class="icon"><i class="fas fa-users-cog"></i></div>
            <a href="<?= base_url('/user-admin') ?>" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

