<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes pulse-soft {
    0%, 100% { opacity: 0.6; }
    50% { opacity: 1; }
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}

.animate-slide-up {
    animation: slide-up 0.6s ease-out forwards;
}

.animate-slide-up:nth-child(2) { animation-delay: 0.1s; }
.animate-slide-up:nth-child(3) { animation-delay: 0.2s; }
.animate-slide-up:nth-child(4) { animation-delay: 0.3s; }

.hover-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}

.glass-effect {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.gradient-text {
    background: linear-gradient(135deg, #0F3B5E, #1A6B8A);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.icon-wrapper {
    transition: all 0.3s ease;
}

.icon-wrapper:hover {
    transform: scale(1.1) rotate(5deg);
}

.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px -8px rgba(0, 0, 0, 0.1);
}

.image-overlay {
    background: linear-gradient(135deg, rgba(15, 59, 94, 0.7), rgba(26, 107, 138, 0.3));
}

/* Timeline styles */
.timeline-dot {
    position: relative;
}

.timeline-dot::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 100%;
    width: 2px;
    height: 40px;
    background: linear-gradient(to bottom, #1A6B8A, transparent);
    transform: translateX(-50%);
}

.timeline-item:last-child .timeline-dot::after {
    display: none;
}
</style>

<!-- Hero Section dengan Background -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-brand-50">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="animate-slide-up">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/80 backdrop-blur-sm px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-600 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-600"></span>
                    </span>
                    Tentang Kami
                </div>
                
                <h1 class="mt-6 text-4xl sm:text-5xl font-bold tracking-tight text-slate-900 leading-tight">
                    <span class="gradient-text">Kenali Lebih Dekat</span><br>
                    Perusahaan Kami
                </h1>
                
                <p class="mt-4 text-lg leading-relaxed text-slate-600">
                    <?= esc($profil['deskripsi'] ?? 'Kami adalah perusahaan digital yang berkomitmen memberikan solusi terbaik untuk pertumbuhan bisnis Anda.') ?>
                </p>
                
                <!-- Quick Stats -->
                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="stat-card rounded-xl bg-white/80 backdrop-blur-sm p-4 ring-1 ring-slate-200">
                        <div class="text-2xl font-bold text-brand-700">5+</div>
                        <div class="text-xs text-slate-500">Tahun Pengalaman</div>
                    </div>
                    <div class="stat-card rounded-xl bg-white/80 backdrop-blur-sm p-4 ring-1 ring-slate-200">
                        <div class="text-2xl font-bold text-brand-700">100+</div>
                        <div class="text-xs text-slate-500">Proyek Selesai</div>
                    </div>
                    <div class="stat-card rounded-xl bg-white/80 backdrop-blur-sm p-4 ring-1 ring-slate-200">
                        <div class="text-2xl font-bold text-brand-700">50+</div>
                        <div class="text-xs text-slate-500">Klien Puas</div>
                    </div>
                </div>
            </div>
            
            <!-- Right - Image/Illustration -->
            <div class="animate-slide-up" style="animation-delay: 0.2s;">
                <div class="relative">
                    <!-- Main Image -->
                    <div class="rounded-2xl overflow-hidden shadow-2xl ring-1 ring-slate-200/50">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&h=600&fit=crop" 
                             alt="Tim Kami" 
                             class="w-full h-80 sm:h-96 object-cover">
                        <div class="absolute inset-0 image-overlay flex items-center justify-center">
                            <div class="text-center text-white">
                                <svg class="w-16 h-16 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-sm font-medium">Tim Profesional & Berpengalaman</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-4 -right-4 bg-white rounded-xl shadow-lg p-4 ring-1 ring-slate-200 animate-float">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-slate-900">100% Terpercaya</div>
                                <div class="text-xs text-slate-500">Kepuasan Klien</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi Section -->
<section class="py-16 sm:py-20 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                <span class="w-8 h-0.5 bg-brand-600"></span>
                VISI & MISI
            </div>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
                Tujuan & Komitmen Kami
            </h2>
            <p class="mt-3 text-slate-600">Berikut adalah visi dan misi yang menjadi pedoman kami dalam memberikan layanan terbaik</p>
        </div>
        
        <div class="grid gap-6 md:grid-cols-2">
            <!-- Visi Card -->
            <div class="group hover-lift rounded-2xl bg-gradient-to-br from-brand-50 to-white p-8 ring-1 ring-brand-100 transition-all duration-300 animate-slide-up">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center shadow-lg shadow-brand-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-brand-700 transition-colors">Visi</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            <?= esc($profil['visi'] ?? 'Menjadi perusahaan digital terpercaya dan inovatif yang mampu memberikan solusi teknologi terbaik untuk mendukung pertumbuhan bisnis di era digital.') ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Misi Card -->
            <div class="group hover-lift rounded-2xl bg-gradient-to-br from-blue-50 to-white p-8 ring-1 ring-blue-100 transition-all duration-300 animate-slide-up" style="animation-delay: 0.1s;">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-700 transition-colors">Misi</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            <?= esc($profil['misi'] ?? 'Memberikan layanan terbaik, membangun solusi modern, dan meningkatkan kepuasan pelanggan melalui inovasi teknologi yang berkelanjutan.') ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai Perusahaan -->
<section class="py-16 sm:py-20 bg-gradient-to-b from-slate-50 to-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                <span class="w-8 h-0.5 bg-brand-600"></span>
                NILAI KAMI
            </div>
            <h2 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
                Prinsip yang Kami Pegang
            </h2>
            <p class="mt-3 text-slate-600">Nilai-nilai yang menjadi dasar dalam setiap langkah dan keputusan kami</p>
        </div>
        
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="group text-center p-6 rounded-2xl bg-white ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 hover:shadow-xl animate-slide-up">
                <div class="icon-wrapper w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Integritas</h3>
                <p class="mt-2 text-xs text-slate-600">Kami menjunjung tinggi kejujuran dan etika dalam setiap pekerjaan</p>
            </div>
            
            <div class="group text-center p-6 rounded-2xl bg-white ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 hover:shadow-xl animate-slide-up" style="animation-delay: 0.1s;">
                <div class="icon-wrapper w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Inovasi</h3>
                <p class="mt-2 text-xs text-slate-600">Selalu berinovasi untuk memberikan solusi terbaik dan terkini</p>
            </div>
            
            <div class="group text-center p-6 rounded-2xl bg-white ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 hover:shadow-xl animate-slide-up" style="animation-delay: 0.2s;">
                <div class="icon-wrapper w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Kolaborasi</h3>
                <p class="mt-2 text-xs text-slate-600">Bekerja sama dengan tim dan klien untuk mencapai hasil terbaik</p>
            </div>
            
            <div class="group text-center p-6 rounded-2xl bg-white ring-1 ring-slate-200 hover:ring-brand-300 transition-all duration-300 hover:shadow-xl animate-slide-up" style="animation-delay: 0.3s;">
                <div class="icon-wrapper w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-slate-900">Kualitas</h3>
                <p class="mt-2 text-xs text-slate-600">Memberikan hasil terbaik dengan standar kualitas tinggi</p>
            </div>
        </div>
    </div>
</section>

<!-- Informasi Perusahaan dengan Image Gallery -->
<section class="py-16 sm:py-20 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <!-- Left - Image Gallery -->
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&h=300&fit=crop" 
                             alt="Kantor" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400&h=300&fit=crop" 
                             alt="Tim" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                        <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?w=400&h=300&fit=crop" 
                             alt="Meeting" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400&h=300&fit=crop" 
                             alt="Workspace" 
                             class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
                <div class="text-center">
                    <p class="text-sm text-slate-500">Suasana kerja yang profesional dan nyaman</p>
                </div>
            </div>
            
            <!-- Right - Company Info -->
            <div class="space-y-6">
                <div>
                    <div class="inline-flex items-center gap-2 text-sm font-semibold text-brand-600">
                        <span class="w-8 h-0.5 bg-brand-600"></span>
                        INFORMASI
                    </div>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                        Data Perusahaan
                    </h2>
                    <p class="mt-2 text-slate-600">Informasi lengkap tentang perusahaan kami</p>
                </div>
                
                <div class="grid gap-4">
                    <div class="group flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors duration-300">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-slate-500">Alamat</div>
                            <div class="text-sm text-slate-900 font-medium"><?= esc($profil['alamat'] ?? 'Jl. Contoh No. 123, Jakarta') ?></div>
                        </div>
                    </div>
                    
                    <div class="group flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors duration-300">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-slate-500">Telepon</div>
                            <div class="text-sm text-slate-900 font-medium"><?= esc($profil['telepon'] ?? '+62 812-3456-7890') ?></div>
                        </div>
                    </div>
                    
                    <div class="group flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors duration-300">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-slate-500">Email</div>
                            <div class="text-sm text-slate-900 font-medium"><?= esc($profil['email'] ?? 'info@perusahaan.com') ?></div>
                        </div>
                    </div>
                    
                    <div class="group flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors duration-300">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-slate-500">Website</div>
                            <div class="text-sm text-slate-900 font-medium"><?= esc(base_url('/')) ?></div>
                        </div>
                    </div>
                </div>
                
                <!-- CTA Button -->
                <a href="<?= base_url('/contact') ?>" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-brand-600 to-brand-700 text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                    Hubungi Kami
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>