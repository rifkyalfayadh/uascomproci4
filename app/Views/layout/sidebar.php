<?php
$path = '/' . trim(service('uri')->getPath(), '/');
$isActive = static fn (string $prefix) => str_starts_with($path, $prefix) ? 'active' : '';
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('/dashboard') ?>" class="brand-link">
        <span class="brand-text font-weight-light">Admin Dashboard</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= base_url('/dashboard') ?>" class="nav-link <?= $isActive('/dashboard') ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/profil-perusahaan') ?>" class="nav-link <?= $isActive('/profil-perusahaan') ?>">
                        <i class="nav-icon fas fa-building"></i>
                        <p>Profil Perusahaan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/layanan') ?>" class="nav-link <?= $isActive('/layanan') ?>">
                        <i class="nav-icon fas fa-concierge-bell"></i>
                        <p>Layanan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/galeri') ?>" class="nav-link <?= $isActive('/galeri') ?>">
                        <i class="nav-icon fas fa-images"></i>
                        <p>Galeri</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/kontak-pesan') ?>" class="nav-link <?= $isActive('/kontak-pesan') ?>">
                        <i class="nav-icon fas fa-inbox"></i>
                        <p>Pesan Kontak</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/user-admin') ?>" class="nav-link <?= $isActive('/user-admin') ?>">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>User Admin</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/produk') ?>" class="nav-link <?= $isActive('/produk') ?>">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Produk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('/order-masuk') ?>" class="nav-link <?= $isActive('/order-masuk') ?>">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Order Masuk</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

