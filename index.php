<?php
$page_title       = 'Wicaksana Digital - Service Laptop, Komputer & Solusi IT Terpercaya';
$page_description = 'Wicaksana Digital: service laptop & komputer, jual beli laptop kantor, instalasi jaringan, pemasangan CCTV, IT borongan, dan pembuatan website. Bergaransi, harga terjangkau.';
$page_canonical   = 'https://wicaksanadigital.com/';
require_once 'includes/header.php';
require_once 'includes/nav.php';

$wa_url = 'https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20layanan%20Anda.';

$services = [
    [
        'id'    => 'service',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'title' => 'Service Laptop & Komputer',
        'desc'  => 'Perbaikan hardware & software, ganti LCD, keyboard, baterai, RAM, SSD, hingga reinstall OS. Cepat, tepat, bergaransi.',
        'color' => 'bg-blue-50 text-blue-700',
        'badge' => 'Paling Populer',
    ],
    [
        'id'    => 'jualbeli',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'title' => 'Jual Beli Laptop Kantor',
        'desc'  => 'Beli & jual laptop bekas/baru berkualitas untuk kebutuhan kantor & bisnis. Stok lengkap, harga kompetitif, garansi unit.',
        'color' => 'bg-amber-50 text-amber-700',
        'badge' => '',
    ],
    [
        'id'    => 'borongan',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
        'title' => 'IT Borongan',
        'desc'  => 'Solusi IT menyeluruh untuk perusahaan, sekolah, & instansi: pengadaan perangkat, setup sistem, maintenance rutin berkala.',
        'color' => 'bg-purple-50 text-purple-700',
        'badge' => '',
    ],
    [
        'id'    => 'jaringan',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>',
        'title' => 'Instalasi Jaringan',
        'desc'  => 'Pasang WiFi, LAN, MikroTik, untuk rumah, kantor, & warnet. Desain topologi jaringan yang stabil dan cepat.',
        'color' => 'bg-green-50 text-green-700',
        'badge' => '',
    ],
    [
        'id'    => 'cctv',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>',
        'title' => 'Pemasangan CCTV',
        'desc'  => 'Instalasi CCTV indoor/outdoor untuk keamanan rumah, toko, kantor, & gudang. Remote viewing 24 jam via smartphone.',
        'color' => 'bg-red-50 text-red-700',
        'badge' => '',
    ],
    [
        'id'    => 'website',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
        'title' => 'Pembuatan Website',
        'desc'  => 'Website company profile, toko online, & landing page profesional. SEO-friendly, mobile-responsive, domain & hosting included.',
        'color' => 'bg-indigo-50 text-indigo-700',
        'badge' => '',
    ],
];

$stats = [
    ['number' => '80+',  'label' => 'Pelanggan Dipercaya'],
    ['number' => '2023', 'label' => 'Tahun Berdiri'],
    ['number' => '3+',   'label' => 'Tahun Pengalaman'],
    ['number' => '100%', 'label' => 'Komitmen Pelayanan'],
];

$features = [
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'title' => 'Bergaransi & Terpercaya',
        'desc'  => 'Setiap layanan kami disertai garansi kerja. Kepuasan pelanggan adalah prioritas utama kami.',
        'color' => 'text-blue-700 bg-blue-100',
    ],
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'title' => 'Pengerjaan Cepat',
        'desc'  => 'Kebanyakan servis selesai dalam 1–3 hari kerja. Untuk kasus darurat, tersedia layanan ekspres.',
        'color' => 'text-amber-700 bg-amber-100',
    ],
    [
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'title' => 'Harga Transparan',
        'desc'  => 'Biaya disampaikan di awal sebelum pengerjaan. Tidak ada biaya tersembunyi. Konsultasi gratis.',
        'color' => 'text-green-700 bg-green-100',
    ],
];

$testimonials = [
    [
        'name'   => 'Budi Santoso',
        'role'   => 'Pemilik Toko Sembako',
        'text'   => 'Laptop kantor saya bermasalah dan langsung dibawa ke Wicaksana Digital. Selesai dalam 2 hari dan hasilnya memuaskan. Harganya juga sesuai yang disepakati di awal. Sangat recommended!',
        'rating' => 5,
        'avatar' => 'BS',
    ],
    [
        'name'   => 'Rina Kusuma',
        'role'   => 'Guru SDN 01',
        'text'   => 'Kami minta pasang jaringan LAN di sekolah. Pengerjaannya rapi dan cepat. Tim Wicaksana Digital sangat profesional dan ramah. Terima kasih sudah membantu sekolah kami.',
        'rating' => 5,
        'avatar' => 'RK',
    ],
    [
        'name'   => 'Agus Prasetyo',
        'role'   => 'Manager Operasional CV Maju',
        'text'   => 'Sudah langganan IT borongan selama 2 tahun. Perawatan komputer kantor kami selalu terjadwal dan responsif kalau ada masalah mendadak. Harga paket juga sangat worth it.',
        'rating' => 5,
        'avatar' => 'AP',
    ],
];
?>

<main id="main-content">

    <!-- ====== HERO SECTION ====== -->
    <section class="hero-gradient relative overflow-hidden" aria-labelledby="hero-heading">
        <!-- Decorative circles -->
        <div class="absolute top-0 right-0 w-72 h-72 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2" aria-hidden="true"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white opacity-5 rounded-full translate-y-1/2 -translate-x-1/3" aria-hidden="true"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 md:py-28">
            <div class="max-w-3xl">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-white/10 text-white/90 text-xs font-semibold px-3 py-1.5 rounded-full mb-5 animate-fade-in">
                    <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                    Toko IT Terpercaya & Bergaransi
                </div>

                <h1 id="hero-heading" class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white leading-tight mb-5 animate-fade-in-up">
                    Solusi Lengkap<br>
                    <span class="text-accent-400">Teknologi Anda</span>
                </h1>

                <p class="text-blue-100 text-base sm:text-lg leading-relaxed mb-8 max-w-xl animate-fade-in-up delay-100">
                    Dari service laptop hingga pembuatan website — kami hadir sebagai mitra teknologi
                    terpercaya untuk kebutuhan personal maupun bisnis Anda.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 animate-fade-in-up delay-200">
                    <a href="<?= $wa_url ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-3.5 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl text-sm sm:text-base">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Konsultasi Gratis via WA
                    </a>
                    <a href="/layanan.php"
                       class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-3.5 rounded-full border border-white/30 transition-all duration-200 text-sm sm:text-base">
                        Lihat Semua Layanan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Wave divider -->
        <div class="wave-bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,32 C360,0 1080,64 1440,32 L1440,48 L0,48 Z" fill="#ffffff"/>
            </svg>
        </div>
    </section>

    <!-- ====== STATS SECTION ====== -->
    <section class="bg-primary-700 py-10" aria-label="Statistik Wicaksana Digital">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php foreach ($stats as $i => $stat): ?>
                <div class="stat-card rounded-xl px-4 py-5 text-center" data-reveal data-delay="<?= $i * 100 ?>">
                    <div class="text-3xl font-extrabold text-white mb-1"><?= $stat['number'] ?></div>
                    <div class="text-blue-200 text-sm font-medium"><?= $stat['label'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== SERVICES SECTION ====== -->
    <section class="py-16 md:py-20 bg-gray-50" aria-labelledby="services-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12" data-reveal>
                <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Apa yang Kami Tawarkan</span>
                <h2 id="services-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2 mb-3">
                    Layanan Unggulan Kami
                </h2>
                <p class="text-gray-500 max-w-lg mx-auto text-sm sm:text-base">
                    Solusi teknologi lengkap dari servis perangkat hingga infrastruktur digital bisnis Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($services as $i => $svc): ?>
                <article class="service-card bg-white rounded-2xl p-6 border border-gray-100 relative" data-reveal data-delay="<?= $i * 80 ?>">
                    <?php if ($svc['badge']): ?>
                    <span class="absolute top-4 right-4 bg-primary-700 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                        <?= $svc['badge'] ?>
                    </span>
                    <?php endif; ?>
                    <div class="w-12 h-12 <?= $svc['color'] ?> rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <?= $svc['icon'] ?>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-2"><?= $svc['title'] ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4"><?= $svc['desc'] ?></p>
                    <a href="/layanan.php#<?= $svc['id'] ?>"
                       class="inline-flex items-center gap-1 text-primary-700 text-sm font-semibold hover:gap-2 transition-all duration-200">
                        Selengkapnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== WHY US SECTION ====== -->
    <section class="py-16 md:py-20 bg-white" aria-labelledby="whyus-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div data-reveal>
                    <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Kenapa Kami?</span>
                    <h2 id="whyus-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2 mb-4">
                        Wicaksana Digital —<br>Mitra IT yang Bisa Anda Andalkan
                    </h2>
                    <p class="text-gray-500 text-sm sm:text-base leading-relaxed mb-8">
                        Berdiri sejak 2023 dari service kecil-kecilan, kini Wicaksana Digital telah dipercaya
                        oleh 80+ pelanggan. Kami hadir dengan kejujuran, keahlian nyata, dan harga yang
                        transparan — tidak ada biaya tersembunyi.
                    </p>
                    <a href="/tentang.php"
                       class="inline-flex items-center gap-2 bg-primary-700 hover:bg-primary-800 text-white font-semibold px-5 py-3 rounded-full text-sm transition-colors duration-200">
                        Kenali Kami Lebih Lanjut
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="space-y-4">
                    <?php foreach ($features as $i => $feat): ?>
                    <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-2xl" data-reveal data-delay="<?= $i * 120 ?>">
                        <div class="w-11 h-11 <?= $feat['color'] ?> rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <?= $feat['icon'] ?>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm mb-1"><?= $feat['title'] ?></h3>
                            <p class="text-gray-500 text-sm leading-relaxed"><?= $feat['desc'] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== TESTIMONIALS SECTION ====== -->
    <section class="py-16 md:py-20 bg-gray-50" aria-labelledby="testimonials-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-12" data-reveal>
                <span class="text-primary-700 font-semibold text-sm uppercase tracking-widest">Kata Mereka</span>
                <h2 id="testimonials-heading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2 mb-3">
                    Testimoni Pelanggan Kami
                </h2>
                <p class="text-gray-500 max-w-md mx-auto text-sm sm:text-base">
                    Kepercayaan pelanggan adalah kebanggaan terbesar kami.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php foreach ($testimonials as $i => $t): ?>
                <div class="testimonial-card bg-white rounded-2xl p-6 border border-gray-100 shadow-sm pt-10" data-reveal data-delay="<?= $i * 100 ?>">
                    <!-- Stars -->
                    <div class="flex gap-0.5 mb-3" aria-label="Rating <?= $t['rating'] ?> dari 5">
                        <?php for ($s = 0; $s < $t['rating']; $s++): ?>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-5 italic">"<?= $t['text'] ?>"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0" aria-hidden="true">
                            <?= $t['avatar'] ?>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 text-sm"><?= $t['name'] ?></div>
                            <div class="text-gray-400 text-xs"><?= $t['role'] ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== CTA SECTION ====== -->
    <section class="hero-gradient py-16 md:py-20 relative overflow-hidden" aria-labelledby="cta-heading">
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <div class="absolute top-4 left-10 w-32 h-32 bg-white rounded-full"></div>
            <div class="absolute bottom-4 right-10 w-48 h-48 bg-white rounded-full"></div>
        </div>
        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 text-center" data-reveal>
            <h2 id="cta-heading" class="text-2xl sm:text-3xl font-extrabold text-white mb-4">
                Ada masalah dengan perangkat Anda?
            </h2>
            <p class="text-blue-100 text-sm sm:text-base mb-8 max-w-md mx-auto">
                Konsultasikan sekarang — gratis! Tim kami siap membantu Anda menemukan solusi terbaik.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="<?= $wa_url ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-7 py-3.5 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Chat WhatsApp Sekarang
                </a>
                <a href="/kontak.php"
                   class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold px-7 py-3.5 rounded-full border border-white/30 transition-all duration-200">
                    Lihat Kontak Lengkap
                </a>
            </div>
        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>
