<?php
$page_title       = 'Tentang Kami - Wicaksana Digital | Toko IT Terpercaya & Bergaransi';
$page_description = 'Mengenal Wicaksana Digital: berawal dari service kecil-kecilan tahun 2023, kini telah dipercaya oleh 80+ pelanggan untuk service laptop, komputer, harddisk, jual beli perangkat, dan solusi IT lengkap.';
$page_canonical   = 'https://wicaksanadigital.com/tentang.php';
$page_keywords    = 'tentang wicaksana digital, profil toko IT, toko servis laptop terpercaya, mitra IT lokal';
require_once 'includes/header.php';
require_once 'includes/nav.php';

$milestones = [
    ['year' => '2023', 'title' => 'Awal Berdiri', 'desc' => 'Wicaksana Digital mulai dari service kecil-kecilan — menerima perbaikan laptop dan komputer dengan modal keterampilan dan semangat pelayanan terbaik.'],
    ['year' => '2024', 'title' => 'Jual Beli Laptop & Komputer', 'desc' => 'Layanan berkembang ke jual beli laptop dan komputer bekas maupun baru. Pelanggan mulai bertambah dari mulut ke mulut.'],
    ['year' => '2025', 'title' => 'Servis Lengkap & Elektronik', 'desc' => 'Memperluas jangkauan ke servis harddisk, peralatan elektronik, komponen laptop dan komputer. Layanan semakin lengkap dan terpercaya.'],
    ['year' => '2026', 'title' => '80+ Pelanggan Dipercaya', 'desc' => 'Alhamdulillah, Wicaksana Digital kini telah dipercaya oleh lebih dari 80 pelanggan setia dari berbagai kalangan — individu, UMKM, dan instansi.'],
];

$values = [
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'title' => 'Kejujuran',
        'desc'  => 'Kami menyampaikan diagnosa dan biaya secara transparan sebelum pengerjaan dimulai.',
        'bg'    => 'bg-blue-100 text-blue-700',
    ],
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'title' => 'Profesional',
        'desc'  => 'Teknisi kami berpengalaman dan terus memperbarui keahlian mengikuti perkembangan teknologi.',
        'bg'    => 'bg-amber-100 text-amber-700',
    ],
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
        'title' => 'Kepuasan Pelanggan',
        'desc'  => 'Kepuasan Anda adalah standar keberhasilan kami. Kami tidak berhenti sampai Anda puas.',
        'bg'    => 'bg-red-100 text-red-700',
    ],
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'title' => 'Kolaborasi',
        'desc'  => 'Kami tidak hanya servis — kami bermitra jangka panjang dengan klien untuk mendukung pertumbuhan bisnis mereka.',
        'bg'    => 'bg-green-100 text-green-700',
    ],
];

$team = [
    ['name' => 'Wicaksana', 'role' => 'Founder & Lead Technician', 'initials' => 'WK', 'desc' => 'Pendiri Wicaksana Digital sejak 2023. Ahli di bidang hardware laptop, komputer, harddisk, dan peralatan elektronik.'],
    ['name' => 'Teknisi IT', 'role' => 'Network & CCTV Specialist', 'initials' => 'TI', 'desc' => 'Spesialis instalasi jaringan MikroTik, WiFi enterprise, dan sistem keamanan CCTV.'],
    ['name' => 'Web Developer', 'role' => 'Frontend & Backend Developer', 'initials' => 'WD', 'desc' => 'Mengembangkan website company profile, toko online, dan landing page yang SEO-friendly.'],
];
?>

<main id="main-content">

    <!-- ====== PAGE HEADER ====== -->
    <section class="hero-gradient pt-12 pb-16 relative overflow-hidden" aria-labelledby="page-heading">
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 text-center">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="inline-flex items-center gap-2 text-blue-200 text-xs">
                    <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                    <li aria-hidden="true"><span class="mx-1">/</span></li>
                    <li class="text-white font-medium" aria-current="page">Tentang Kami</li>
                </ol>
            </nav>
            <h1 id="page-heading" class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
                Tentang Wicaksana Digital
            </h1>
            <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">
                Berawal dari service kecil-kecilan sejak 2023, kini dipercaya 80+ pelanggan.
            </p>
        </div>
        <div class="wave-bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,32 C360,0 1080,64 1440,32 L1440,48 L0,48 Z" fill="#ffffff"/>
            </svg>
        </div>
    </section>

    <!-- ====== ABOUT INTRO ====== -->
    <section class="py-16 md:py-20 bg-white" aria-labelledby="about-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div data-reveal>
                    <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Siapa Kami</span>
                    <h2 id="about-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2 mb-5">
                        Toko IT Lokal yang Tumbuh Bersama Komunitas
                    </h2>
                    <div class="space-y-4 text-gray-600 text-sm sm:text-base leading-relaxed">
                        <p>
                            <strong class="text-gray-900">Wicaksana Digital</strong> berdiri sejak 2023, berawal dari
                            service kecil-kecilan dengan tekad memberikan pelayanan yang jujur dan berkualitas.
                            Apa yang dimulai dari garasi kini telah berkembang menjadi toko IT kepercayaan banyak pelanggan.
                        </p>
                        <p>
                            Dari servis laptop, komputer, dan harddisk — hingga jual beli perangkat bekas berkualitas
                            dan solusi peralatan elektronik lainnya. Kami terus berkembang sesuai kebutuhan pelanggan.
                        </p>
                        <p>
                            Di tahun 2026 ini, lebih dari <strong class="text-primary-700">80 pelanggan</strong> telah
                            mempercayakan kebutuhan IT mereka kepada kami. Kepercayaan itu adalah motivasi terbesar kami
                            untuk terus meningkatkan kualitas layanan.
                        </p>
                    </div>
                </div>

                <!-- Stats grid -->
                <div class="grid grid-cols-2 gap-4" data-reveal>
                    <div class="bg-primary-50 rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold text-primary-700 mb-1">80+</div>
                        <div class="text-sm font-medium text-gray-600">Pelanggan Dipercaya</div>
                    </div>
                    <div class="bg-amber-50 rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold text-amber-600 mb-1">2023</div>
                        <div class="text-sm font-medium text-gray-600">Tahun Berdiri</div>
                    </div>
                    <div class="bg-green-50 rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold text-green-700 mb-1">3+</div>
                        <div class="text-sm font-medium text-gray-600">Tahun Pengalaman</div>
                    </div>
                    <div class="bg-purple-50 rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold text-purple-700 mb-1">100%</div>
                        <div class="text-sm font-medium text-gray-600">Komitmen Pelayanan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== VISI & MISI ====== -->
    <section class="py-16 bg-gray-50" aria-labelledby="visi-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-primary-700 rounded-2xl p-8 text-white" data-reveal>
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h2 id="visi-heading" class="text-xl font-extrabold mb-3">Visi Kami</h2>
                    <p class="text-blue-100 leading-relaxed text-sm sm:text-base">
                        Menjadi mitra teknologi pilihan utama bagi individu, UMKM, dan perusahaan — dikenal karena
                        kejujuran, keandalan, dan inovasi dalam setiap layanan yang kami berikan.
                    </p>
                </div>
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-reveal>
                    <div class="w-12 h-12 bg-accent-500/10 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-extrabold text-gray-900 mb-3">Misi Kami</h2>
                    <ul class="space-y-2 text-sm text-gray-600" role="list">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Memberikan layanan IT berkualitas dengan harga yang terjangkau dan transparan
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Terus meningkatkan kompetensi tim agar selalu menghadirkan solusi terkini
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Membangun hubungan jangka panjang dengan pelanggan berbasis kepercayaan
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Mendukung digitalisasi usaha lokal melalui solusi teknologi yang tepat guna
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== VALUES ====== -->
    <section class="py-16 bg-white" aria-labelledby="values-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12" data-reveal>
                <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Nilai-Nilai Kami</span>
                <h2 id="values-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">
                    Yang Menjadi Landasan Kami
                </h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($values as $i => $val): ?>
                <div class="text-center p-6 rounded-2xl border border-gray-100 bg-gray-50 hover:shadow-md transition-shadow duration-200" data-reveal data-delay="<?= $i * 100 ?>">
                    <div class="w-12 h-12 <?= $val['bg'] ?> rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <?= $val['icon'] ?>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2"><?= $val['title'] ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?= $val['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== TIMELINE ====== -->
    <section class="py-16 bg-gray-50" aria-labelledby="timeline-heading">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12" data-reveal>
                <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Perjalanan Kami</span>
                <h2 id="timeline-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">
                    Perjalanan Wicaksana Digital (2023–2026)
                </h2>
            </div>
            <ol class="relative border-l-2 border-primary-200 pl-6 space-y-8" role="list">
                <?php foreach ($milestones as $i => $m): ?>
                <li class="relative" data-reveal data-delay="<?= $i * 100 ?>">
                    <span class="absolute -left-[1.875rem] w-8 h-8 bg-primary-700 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-md" aria-hidden="true">
                        <?= substr($m['year'], 2) ?>
                    </span>
                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm ml-2">
                        <time class="text-xs font-bold text-primary-700 uppercase tracking-widest"><?= $m['year'] ?></time>
                        <h3 class="font-bold text-gray-900 mt-1 mb-1"><?= $m['title'] ?></h3>
                        <p class="text-gray-500 text-sm"><?= $m['desc'] ?></p>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- ====== TEAM SECTION ====== -->
    <section class="py-16 bg-white" aria-labelledby="team-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12" data-reveal>
                <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Tim Kami</span>
                <h2 id="team-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2 mb-3">
                    Orang-Orang di Balik Wicaksana Digital
                </h2>
                <p class="text-gray-500 max-w-md mx-auto text-sm sm:text-base">
                    Tim kami terdiri dari teknisi berpengalaman yang berdedikasi memberikan hasil terbaik.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <?php foreach ($team as $i => $member): ?>
                <div class="text-center p-7 bg-gray-50 rounded-2xl border border-gray-100 hover:shadow-md transition-shadow duration-200" data-reveal data-delay="<?= $i * 120 ?>">
                    <div class="w-16 h-16 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center text-xl font-extrabold mx-auto mb-4" aria-hidden="true">
                        <?= $member['initials'] ?>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base mb-0.5"><?= $member['name'] ?></h3>
                    <p class="text-primary-700 text-xs font-semibold mb-3"><?= $member['role'] ?></p>
                    <p class="text-gray-500 text-sm leading-relaxed"><?= $member['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== CTA ====== -->
    <section class="hero-gradient py-14" aria-labelledby="cta-heading">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 text-center" data-reveal>
            <h2 id="cta-heading" class="text-2xl sm:text-3xl font-extrabold text-white mb-3">
                Siap bekerja sama dengan kami?
            </h2>
            <p class="text-blue-100 text-sm sm:text-base mb-7">
                Hubungi kami sekarang untuk konsultasi gratis dan penawaran terbaik.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20bekerja%20sama."
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-7 py-3.5 rounded-full transition-all duration-200 shadow-lg">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Hubungi via WhatsApp
                </a>
                <a href="/layanan.php"
                   class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold px-7 py-3.5 rounded-full border border-white/30 transition-all duration-200">
                    Lihat Layanan Kami
                </a>
            </div>
        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>
