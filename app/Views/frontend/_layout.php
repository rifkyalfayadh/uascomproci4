<?php
$profil = $profil ?? null;
$companyName = $profil['nama_perusahaan'] ?? 'PT Maju Jaya Digital';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Company Profile') ?> - <?= esc($companyName) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-white text-slate-900 antialiased">
<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-50 text-red-800 border-b border-red-100">
        <div class="mx-auto max-w-6xl px-4 py-3 text-sm"><?= esc(session()->getFlashdata('error')) ?></div>
    </div>
<?php endif; ?>
<?php if (($db_ok ?? true) === false): ?>
    <div class="bg-amber-50 text-amber-900 border-b border-amber-100">
        <div class="mx-auto max-w-6xl px-4 py-3 text-sm">
            Database belum terhubung. Buat file <code class="font-mono bg-amber-100 px-1 rounded">.env</code> dan isi konfigurasi database, lalu jalankan migrate/seed.
        </div>
    </div>
<?php endif; ?>
<?php $path = '/' . trim(service('uri')->getPath(), '/'); ?>
<header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex h-16 items-center justify-between">
            <a class="flex items-center gap-2 font-semibold tracking-tight" href="<?= base_url('/') ?>">
                <?php if (! empty($profil['logo'])): ?>
                    <img src="<?= base_url('assets/uploads/' . $profil['logo']) ?>" alt="Logo" class="h-7 w-7 rounded">
                <?php else: ?>
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded bg-brand-100 text-brand-700 text-xs">MJ</span>
                <?php endif; ?>
                <span class="text-slate-900"><?= esc($companyName) ?></span>
            </a>

            <nav class="hidden md:flex items-center gap-1">
                <?php
                $link = static function (string $href, string $label) use ($path) {
                    $active = $path === $href || ($href !== '/' && str_starts_with($path, $href));
                    $base = 'px-3 py-2 rounded-md text-sm font-medium transition';
                    $cls = $active ? $base . ' bg-brand-50 text-brand-700' : $base . ' text-slate-600 hover:text-slate-900 hover:bg-slate-50';
                    return '<a class="' . $cls . '" href="' . base_url($href) . '">' . esc($label) . '</a>';
                };
                ?>
                <?= $link('/home', 'Home') ?>
                <?= $link('/about', 'About') ?>
                <?= $link('/services', 'Services') ?>
                <?= $link('/products', 'Products') ?>
                <?= $link('/gallery', 'Gallery') ?>
                <?= $link('/contact', 'Contact') ?>
                <a class="ml-2 inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 relative"
                   href="<?= base_url('/cart') ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                    <?php $cartCount = count(session()->get('cart') ?? []); ?>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-[10px] font-bold text-white"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <a class="ml-2 inline-flex items-center rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white hover:bg-brand-700"
                   href="<?= base_url('/login') ?>">Admin</a>
            </nav>

            <button id="mobileMenuBtn" class="md:hidden inline-flex items-center justify-center rounded-md p-2 text-slate-700 hover:bg-slate-100"
                type="button" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>
        </div>
    </div>
    <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-3 flex flex-col gap-1">
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= ($path === '/' || $path === '/home') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/home') ?>">Home</a>
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= str_starts_with($path, '/about') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/about') ?>">About</a>
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= str_starts_with($path, '/services') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/services') ?>">Services</a>
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= str_starts_with($path, '/products') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/products') ?>">Products</a>
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= str_starts_with($path, '/gallery') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/gallery') ?>">Gallery</a>
            <a class="px-3 py-2 rounded-md text-sm font-medium <?= str_starts_with($path, '/contact') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' ?>" href="<?= base_url('/contact') ?>">Contact</a>
            <a class="mt-2 inline-flex items-center justify-center rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white hover:bg-brand-700"
               href="<?= base_url('/login') ?>">Admin</a>
        </div>
    </div>
</header>

<?= $this->renderSection('content') ?>

<footer class="mt-16 border-t border-slate-200 bg-slate-50">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <div class="font-semibold"><?= esc($companyName) ?></div>
                <div class="mt-2 text-sm text-slate-600"><?= esc($profil['deskripsi'] ?? 'Company profile website.') ?></div>
            </div>
            <div class="text-sm text-slate-600">
                <div class="font-semibold text-slate-900">Kontak</div>
                <div class="mt-2 space-y-1">
                    <div><?= esc($profil['alamat'] ?? '-') ?></div>
                    <div><?= esc($profil['telepon'] ?? '-') ?></div>
                    <div><?= esc($profil['email'] ?? '-') ?></div>
                </div>
            </div>
            <div class="text-sm text-slate-600 md:text-right">
                <div class="font-semibold text-slate-900">Navigasi</div>
                <div class="mt-2 flex flex-col md:items-end gap-1">
                    <a class="hover:text-slate-900" href="<?= base_url('/home') ?>">Home</a>
                    <a class="hover:text-slate-900" href="<?= base_url('/about') ?>">About</a>
                    <a class="hover:text-slate-900" href="<?= base_url('/services') ?>">Services</a>
                    <a class="hover:text-slate-900" href="<?= base_url('/products') ?>">Products</a>
                    <a class="hover:text-slate-900" href="<?= base_url('/gallery') ?>">Gallery</a>
                    <a class="hover:text-slate-900" href="<?= base_url('/contact') ?>">Contact</a>
                </div>
            </div>
        </div>
        <div class="mt-10 flex flex-col gap-2 border-t border-slate-200 pt-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
            <div>© <?= date('Y') ?> <?= esc($companyName) ?></div>
            <div>Built with CodeIgniter 4</div>
        </div>
    </div>
</footer>

<script>
    const btn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    }
</script>
</body>
</html>
