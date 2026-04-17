<?php
$page_title       = 'Layanan Kami - Service Laptop, Jaringan, CCTV & Website | Wicaksana Digital';
$page_description = 'Lengkap! Layanan Wicaksana Digital: service laptop & komputer, jual beli laptop kantor, IT borongan, instalasi jaringan, pemasangan CCTV, dan pembuatan website profesional.';
$page_canonical   = 'https://wicaksanadigital.com/layanan.php';
$page_keywords    = 'service laptop, service komputer, jual beli laptop bekas, instalasi jaringan wifi, pasang CCTV, pembuatan website murah, IT borongan perusahaan';
require_once 'includes/header.php';
require_once 'includes/nav.php';

$wa_base = 'https://wa.me/62895361262940?text=';

$services = [
    [
        'id'       => 'service',
        'icon_bg'  => 'bg-blue-100',
        'icon_color' => 'text-blue-700',
        'title'    => 'Service Laptop & Komputer',
        'subtitle' => 'Perbaikan Profesional, Bergaransi',
        'desc'     => 'Tim teknisi berpengalaman kami siap menangani berbagai kerusakan laptop dan komputer Anda — mulai dari masalah software hingga penggantian komponen hardware. Setiap perbaikan disertai garansi pengerjaan.',
        'items'    => [
            'Instal & reinstall Windows / Linux / macOS',
            'Ganti LCD, layar retak atau mati',
            'Servis keyboard, touchpad tidak berfungsi',
            'Ganti baterai & adaptor laptop',
            'Upgrade RAM & SSD (HDD ke SSD)',
            'Bersihkan pasta thermal, laptop overheat',
            'Perbaiki port USB, HDMI, charging',
            'Hapus virus, malware & spyware',
            'Backup & recovery data',
            'Servis komputer desktop & all-in-one',
        ],
        'price'    => 'Mulai Rp 50.000',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20tentang%20servis%20laptop%2Fkomputer.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
    ],
    [
        'id'       => 'jualbeli',
        'icon_bg'  => 'bg-amber-100',
        'icon_color' => 'text-amber-700',
        'title'    => 'Jual Beli Laptop Kantor',
        'subtitle' => 'Stok Lengkap, Harga Kompetitif',
        'desc'     => 'Kami menyediakan laptop bekas & baru berkualitas untuk kebutuhan kantor, bisnis, dan pendidikan. Setiap unit telah melalui pengecekan menyeluruh dan dilengkapi garansi toko.',
        'items'    => [
            'Laptop bekas kondisi terawat & bergaransi',
            'Laptop baru berbagai merek & spesifikasi',
            'Tersedia laptop gaming, office, & student',
            'Trade-in / tukar tambah laptop lama',
            'Beli laptop dalam jumlah banyak (B2B)',
            'Konsultasi spesifikasi sesuai kebutuhan',
            'Prosesor Intel Core i3 hingga i7, AMD Ryzen',
            'RAM mulai 4GB hingga 32GB',
            'Penyimpanan SSD 128GB hingga 1TB',
        ],
        'price'    => 'Mulai Rp 1.500.000',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20tanya%20stok%20laptop%20yang%20tersedia.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
    ],
    [
        'id'       => 'borongan',
        'icon_bg'  => 'bg-purple-100',
        'icon_color' => 'text-purple-700',
        'title'    => 'IT Borongan',
        'subtitle' => 'Solusi IT Menyeluruh untuk Bisnis',
        'desc'     => 'Paket IT borongan dirancang untuk perusahaan, sekolah, instansi pemerintah, dan kafe yang membutuhkan pengelolaan IT secara profesional dan terjadwal tanpa biaya kejutan.',
        'items'    => [
            'Maintenance & perawatan komputer rutin',
            'Pengadaan perangkat IT (laptop, PC, printer)',
            'Setup & konfigurasi sistem kantor',
            'Instalasi software bisnis & lisensi',
            'Backup data terjadwal & otomatis',
            'Helpdesk IT on-site & remote',
            'Kontrak bulanan / tahunan fleksibel',
            'Laporan kondisi perangkat berkala',
            'SLA (Service Level Agreement) tersedia',
        ],
        'price'    => 'Mulai Rp 500.000/bulan',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20tertarik%20dengan%20paket%20IT%20borongan%20untuk%20bisnis%20saya.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
    ],
    [
        'id'       => 'jaringan',
        'icon_bg'  => 'bg-green-100',
        'icon_color' => 'text-green-700',
        'title'    => 'Instalasi Jaringan',
        'subtitle' => 'WiFi, LAN & MikroTik Profesional',
        'desc'     => 'Membangun infrastruktur jaringan yang handal, cepat, dan stabil untuk rumah, kantor, warnet, hotel, dan sekolah. Kami juga melayani troubleshooting jaringan yang bermasalah.',
        'items'    => [
            'Instalasi WiFi rumah, kantor & warnet',
            'Kabel LAN Cat5e / Cat6 terstruktur',
            'Konfigurasi router & access point',
            'Setup MikroTik (hotspot, bandwidth management)',
            'VLAN & segmentasi jaringan kantor',
            'Repeater / extender WiFi',
            'Koneksi antar gedung (point-to-point)',
            'Troubleshooting jaringan lambat / putus',
            'Dokumentasi topologi jaringan',
        ],
        'price'    => 'Mulai Rp 200.000',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20instalasi%20jaringan.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>',
    ],
    [
        'id'       => 'cctv',
        'icon_bg'  => 'bg-red-100',
        'icon_color' => 'text-red-700',
        'title'    => 'Pemasangan CCTV',
        'subtitle' => 'Keamanan 24 Jam via Smartphone',
        'desc'     => 'Lindungi aset berharga Anda dengan sistem CCTV modern yang bisa dipantau dari mana saja. Kami menyediakan pemasangan untuk berbagai kebutuhan keamanan residensial dan komersial.',
        'items'    => [
            'CCTV indoor & outdoor resolusi HD/Full HD',
            'Pemasangan di rumah, toko & gudang',
            'CCTV kantor & area parkir',
            'Koneksi remote via smartphone (Android/iOS)',
            'DVR / NVR kapasitas 4, 8, 16 channel',
            'Night vision (infrared) & wide angle',
            'Penyimpanan lokal (HDD) & cloud',
            'Instalasi kabel rapi & tersembunyi',
            'Garansi perangkat & pemasangan',
        ],
        'price'    => 'Mulai Rp 800.000',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20pasang%20CCTV.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>',
    ],
    [
        'id'       => 'website',
        'icon_bg'  => 'bg-indigo-100',
        'icon_color' => 'text-indigo-700',
        'title'    => 'Pembuatan Website',
        'subtitle' => 'Profesional, SEO-Friendly & Mobile-Responsive',
        'desc'     => 'Wujudkan kehadiran digital bisnis Anda dengan website yang menarik, cepat, dan mudah ditemukan di Google. Kami menangani desain, pengembangan, domain, hosting, dan pemeliharaan.',
        'items'    => [
            'Company profile & profil bisnis',
            'Toko online (e-commerce) lengkap',
            'Landing page & halaman promosi',
            'Website sekolah, yayasan & organisasi',
            'Desain modern & mobile-responsive',
            'SEO on-page teroptimasi',
            'Pendaftaran domain (.com, .id, dll)',
            'Hosting cepat & SSL gratis (HTTPS)',
            'Pelatihan pengelolaan website',
            'Garansi revisi & maintenance 3 bulan',
        ],
        'price'    => 'Mulai Rp 500.000',
        'wa_msg'   => 'Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20pembuatan%20website.',
        'icon_path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
    ],
];
?>

<main id="main-content">

    <!-- ====== PAGE HEADER ====== -->
    <section class="hero-gradient pt-12 pb-16 relative overflow-hidden" aria-labelledby="page-heading">
        <div class="absolute inset-0 opacity-5 pointer-events-none" aria-hidden="true">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
        </div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 text-center">
            <nav aria-label="Breadcrumb" class="mb-4">
                <ol class="inline-flex items-center gap-2 text-blue-200 text-xs">
                    <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                    <li aria-hidden="true"><span class="mx-1">/</span></li>
                    <li class="text-white font-medium" aria-current="page">Layanan</li>
                </ol>
            </nav>
            <h1 id="page-heading" class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
                Layanan Kami
            </h1>
            <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base">
                Solusi teknologi lengkap untuk individu, UMKM, dan perusahaan — semua dalam satu tempat.
            </p>
        </div>
        <div class="wave-bottom" aria-hidden="true">
            <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,32 C360,0 1080,64 1440,32 L1440,48 L0,48 Z" fill="#f9fafb"/>
            </svg>
        </div>
    </section>

    <!-- ====== QUICK NAV ====== -->
    <section class="bg-gray-50 py-6 border-b border-gray-200 sticky top-16 z-40" aria-label="Navigasi layanan cepat">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex flex-wrap gap-2 justify-center">
                <?php foreach ($services as $svc): ?>
                <a href="#<?= $svc['id'] ?>"
                   class="text-xs sm:text-sm font-medium px-3 py-1.5 bg-white border border-gray-200 text-gray-600 hover:border-primary-700 hover:text-primary-700 rounded-full transition-all duration-150">
                    <?= $svc['title'] ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====== SERVICES DETAIL ====== -->
    <div class="bg-gray-50 pb-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 space-y-12">
            <?php foreach ($services as $i => $svc): ?>
            <article id="<?= $svc['id'] ?>" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 scroll-mt-32" data-reveal itemscope itemtype="https://schema.org/Service">
                <div class="grid md:grid-cols-5">
                    <!-- Left: Icon + Title -->
                    <div class="md:col-span-2 p-8 flex flex-col justify-start <?= $svc['icon_bg'] ?>/30 border-b md:border-b-0 md:border-r border-gray-100">
                        <div class="w-14 h-14 <?= $svc['icon_bg'] ?> <?= $svc['icon_color'] ?> rounded-2xl flex items-center justify-center mb-4 flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <?= $svc['icon_path'] ?>
                            </svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-gray-900 mb-1" itemprop="name"><?= $svc['title'] ?></h2>
                        <p class="text-sm font-semibold <?= $svc['icon_color'] ?> mb-3"><?= $svc['subtitle'] ?></p>
                        <p class="text-gray-500 text-sm leading-relaxed mb-6" itemprop="description"><?= $svc['desc'] ?></p>

                        <!-- Price tag -->
                        <div class="inline-flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 mb-6 w-fit">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            <span class="text-sm font-bold text-gray-800"><?= $svc['price'] ?></span>
                        </div>

                        <a href="<?= $wa_base . $svc['wa_msg'] ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors duration-200 w-fit">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Tanya Sekarang
                        </a>
                    </div>

                    <!-- Right: Features list -->
                    <div class="md:col-span-3 p-8">
                        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-4">Yang Kami Tangani</h3>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2" role="list">
                            <?php foreach ($svc['items'] as $item): ?>
                            <li class="flex items-start gap-2.5 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <?= $item ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ====== CTA BOTTOM ====== -->
    <section class="hero-gradient py-14" aria-labelledby="cta-heading">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 text-center" data-reveal>
            <h2 id="cta-heading" class="text-2xl sm:text-3xl font-extrabold text-white mb-3">
                Tidak yakin butuh layanan apa?
            </h2>
            <p class="text-blue-100 text-sm sm:text-base mb-7">
                Ceritakan masalah Anda dan kami akan rekomendasikan solusi terbaik — gratis!
            </p>
            <a href="https://wa.me/62895361262940?text=Halo%20Wicaksana%20Digital%2C%20saya%20ingin%20konsultasi%20solusi%20IT."
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-7 py-3.5 rounded-full transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Konsultasi Gratis via WhatsApp
            </a>
        </div>
    </section>

</main>

<!-- JSON-LD: Service Schema -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ItemList",
    "name": "Layanan Wicaksana Digital",
    "url": "https://wicaksanadigital.com/layanan.php",
    "itemListElement": [
        <?php foreach ($services as $i => $svc): ?>
        {
            "@type": "ListItem",
            "position": <?= $i + 1 ?>,
            "item": {
                "@type": "Service",
                "name": "<?= addslashes($svc['title']) ?>",
                "description": "<?= addslashes($svc['desc']) ?>",
                "provider": {
                    "@type": "LocalBusiness",
                    "name": "Wicaksana Digital"
                },
                "offers": {
                    "@type": "Offer",
                    "priceCurrency": "IDR",
                    "price": "<?= preg_replace('/[^0-9]/', '', $svc['price']) ?>"
                }
            }
        }<?= $i < count($services) - 1 ? ',' : '' ?>
        <?php endforeach; ?>
    ]
}
</script>

<?php require_once 'includes/footer.php'; ?>
